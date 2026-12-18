<?php

use App\Models\ServicePackage;
use App\Services\BookingInquiryService;
use App\Services\CurrencyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::post('/booking/whatsapp-url', function (Request $request, BookingInquiryService $bookingService) {
    $validated = $request->validate([
        'package_id' => ['required', 'integer', 'exists:service_packages,id'],
        'preferred_date' => ['nullable', 'date', 'after_or_equal:today'],
        'addons' => ['nullable', 'array', 'max:30'],
        'addons.*.id' => ['required', 'integer'],
        'addons.*.quantity' => ['nullable', 'integer', 'min:1', 'max:100'],
        'notes' => ['nullable', 'string', 'max:500'],
        'currency' => ['nullable', 'string', 'max:16'],
        'locale' => ['nullable', 'string', 'in:ar,en,tr'],
    ]);

    $package = ServicePackage::with(['service', 'activeAddons'])->findOrFail($validated['package_id']);

    $inquiry = $bookingService->buildInquiry(
        package: $package,
        selectedAddons: $validated['addons'] ?? [],
        preferredDate: $validated['preferred_date'] ?? null,
        notes: $validated['notes'] ?? null,
        currency: $validated['currency'] ?? null,
        locale: $validated['locale'] ?? app()->getLocale(),
    );

    return response()->json($inquiry);
})->middleware('throttle:60,1')->name('booking.whatsapp-url');

Route::post('/currency', function (Request $request, CurrencyService $currencyService) {
    $requested = $request->input('currency');

    if (! is_string($requested) || ! $currencyService->isValidCurrency($requested)) {
        return response()->json([
            'currency' => $currencyService->resolveCurrency(null),
            'message' => 'Invalid or unavailable currency.',
        ], 422);
    }

    $cookie = cookie(
        CurrencyService::COOKIE_NAME,
        $requested,
        CurrencyService::COOKIE_MINUTES,
        '/',
        null,
        $request->isSecure(),
        false,
        false,
        'lax'
    );

    if ($request->expectsJson()) {
        return response()->json(['currency' => $requested])->withCookie($cookie);
    }

    return back()->withCookie($cookie);
})->middleware('throttle:60,1')->name('currency.switch');

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
], function () {

    Route::get('/', function () {
        return view('pages.home');
    })->name('home');

    Route::get('/services', function () {
        return view('pages.services.index');
    })->name('services.index');

    Route::get('/services/{slug}', function ($slug) {
        $service = \App\Models\Service::where('is_active', true)
            ->where(function ($query) use ($slug) {
                $query->where('slug->' . app()->getLocale(), $slug)
                    ->orWhere('slug->en', $slug);
            })
            ->firstOrFail();
        return view('pages.services.show', compact('service'));
    })->name('services.show');

    Route::get('/gallery', function () {
        return view('pages.gallery');
    })->name('gallery');

    Route::get('/pricing', function () {
        return view('pages.pricing');
    })->name('pricing');

    Route::get('/about', function () {
        return view('pages.about');
    })->name('about');

    Route::get('/contact', function () {
        return view('pages.contact');
    })->name('contact');

    Route::post('/contact', function (\Illuminate\Http\Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required_without:email|nullable|string|max:20',
            'email' => 'required_without:phone|nullable|email|max:255',
            'service_id' => 'nullable|exists:services,id',
            'event_date' => 'nullable|date|after_or_equal:today',
            'message' => 'required|string|max:5000',
        ]);
        
        \App\Models\ContactMessage::create($validated);
        return back()->with('success', __('messages.contact_success'));
    })->middleware('throttle:5,1')->name('contact.submit');
});

<?php

use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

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
        $service = \App\Models\Service::where('slug->' . app()->getLocale(), $slug)
            ->orWhere('slug->en', $slug)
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
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'service_id' => 'nullable|exists:services,id',
            'event_date' => 'nullable|date',
            'message' => 'required|string',
        ]);
        
        \App\Models\ContactMessage::create($validated);
        return back()->with('success', __('messages.contact_success'));
    })->name('contact.submit');
});

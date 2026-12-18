@php $faqs = \App\Models\Faq::orderBy('sort_order')->get(); @endphp
@if($faqs->isNotEmpty())
<section class="container-editorial max-w-3xl section-spacing">
    <h2 class="heading-section mb-6">{{ __('messages.faqs') }}</h2>
    @foreach($faqs as $faq)
        <details class="border-t border-white/10">
            <summary class="cursor-pointer py-4">{{ $faq->question }}</summary>
            <p class="pb-5 text-gray-300">{{ $faq->answer }}</p>
        </details>
    @endforeach
</section>
@endif

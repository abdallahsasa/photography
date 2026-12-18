@php
    $today = now('Asia/Damascus')->format('md');
    $festive = $today >= '1201' || $today <= '0107';
    $newYear = $today >= '1227' || $today <= '0107';
@endphp
@if(config('app.christmas_effect', true) && $festive)
    <div class="holiday-sky absolute inset-x-0 top-0 h-[40%] overflow-hidden pointer-events-none" aria-hidden="true">
        <svg class="absolute top-0 left-[4%] w-20 md:w-28" viewBox="0 0 80 114" fill="none" stroke="#f6da92">
            <g class="holiday-pendant">
                <path d="M24 0V55" stroke-width=".8"/>
                <rect x="21" y="55" width="6" height="5" rx="1" fill="#eed090"/>
                <circle cx="24" cy="79" r="19" fill="#20180e" fill-opacity=".26"/>
                <path d="M24 60Q6 79 24 98Q42 79 24 60M5 79Q24 91 43 79M5 79Q24 67 43 79" stroke-width=".9"/>
            </g>
            <path d="M59 0V26" stroke-width=".8"/>
            <path d="M59 26l3 11 10 3-10 3-3 11-3-11-10-3 10-3z" fill="#ffe5a0"/>
        </svg>
        <svg class="absolute top-0 right-[5%] w-14 md:w-20" viewBox="0 0 60 112" fill="none" stroke="#ffe2a1">
            <path d="M30 0V51" stroke-width=".8"/>
            <g class="holiday-star" transform="translate(30 76)">
                @for($ray = 0; $ray < 8; $ray++)
                    <path transform="rotate({{ 45*$ray }})" d="M0 -7V-24M-4 -18L0 -14L4 -18" stroke-linecap="round"/>
                @endfor
                <circle r="4" fill="#fff3cf"/>
            </g>
        </svg>
        @for($i=0; $i<22; $i++)
            <i class="holiday-speck" style="left:{{ (17*$i+3)%100 }}%;animation-delay:{{ ($i%8)*.16 }}s"></i>
        @endfor
        @if($newYear)
            @foreach([20,76] as $position)
                <div class="holiday-burst" style="left:{{ $position }}%;animation-delay:{{ $loop->index+0.4 }}s">
                    @for($i=0; $i<16; $i++)
                        <i style="transform:rotate({{ $i*22.5 }}deg) translateY({{ $i%2 ? 28 : 42 }}px)"></i>
                    @endfor
                </div>
            @endforeach
        @endif
    </div>
@endif

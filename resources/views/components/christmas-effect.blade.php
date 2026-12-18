@if(config('app.christmas_effect', true))
    @php
        $flakes = [
            ['left' => '4%',  'size' => '4px', 'delay' => '0s',    'dur' => '12s', 'gold' => false, 'opacity' => '0.45'],
            ['left' => '11%', 'size' => '6px', 'delay' => '-3s',   'dur' => '15s', 'gold' => true,  'opacity' => '0.55'],
            ['left' => '18%', 'size' => '3px', 'delay' => '-7s',   'dur' => '11s', 'gold' => false, 'opacity' => '0.35'],
            ['left' => '25%', 'size' => '5px', 'delay' => '-1.5s', 'dur' => '14s', 'gold' => true,  'opacity' => '0.50'],
            ['left' => '32%', 'size' => '4px', 'delay' => '-5s',   'dur' => '13s', 'gold' => false, 'opacity' => '0.40'],
            ['left' => '39%', 'size' => '7px', 'delay' => '-9s',   'dur' => '17s', 'gold' => true,  'opacity' => '0.45'],
            ['left' => '46%', 'size' => '3px', 'delay' => '-2s',   'dur' => '10s', 'gold' => false, 'opacity' => '0.40'],
            ['left' => '53%', 'size' => '5px', 'delay' => '-6s',   'dur' => '14s', 'gold' => true,  'opacity' => '0.55'],
            ['left' => '60%', 'size' => '4px', 'delay' => '-4s',   'dur' => '12s', 'gold' => false, 'opacity' => '0.38'],
            ['left' => '67%', 'size' => '6px', 'delay' => '-8s',   'dur' => '16s', 'gold' => true,  'opacity' => '0.50'],
            ['left' => '74%', 'size' => '3px', 'delay' => '-1s',   'dur' => '11s', 'gold' => false, 'opacity' => '0.40'],
            ['left' => '81%', 'size' => '5px', 'delay' => '-10s',  'dur' => '15s', 'gold' => true,  'opacity' => '0.50'],
            ['left' => '88%', 'size' => '4px', 'delay' => '-3.5s', 'dur' => '13s', 'gold' => false, 'opacity' => '0.42'],
            ['left' => '94%', 'size' => '6px', 'delay' => '-6.5s', 'dur' => '16s', 'gold' => true,  'opacity' => '0.48'],
        ];
    @endphp

    <div class="christmas-snow-layer pointer-events-none fixed inset-0 z-30 overflow-hidden" aria-hidden="true">
        @foreach($flakes as $flake)
            <span
                class="christmas-flake {{ $flake['gold'] ? 'christmas-flake--gold' : 'christmas-flake--white' }}"
                style="left: {{ $flake['left'] }}; width: {{ $flake['size'] }}; height: {{ $flake['size'] }}; animation-delay: {{ $flake['delay'] }}; animation-duration: {{ $flake['dur'] }}; opacity: {{ $flake['opacity'] }};"
            ></span>
        @endforeach
    </div>
@endif

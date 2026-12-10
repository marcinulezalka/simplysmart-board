{{-- Schemat przepływu landingu (izometryczny SVG): pięć etapów $flow połączonych animowanymi ścieżkami. Etap to przycisk
(role="button", Enter/Spacja) z opisem w `data-lp-detail`, który resources/js/landing.js wstawia do [data-lp-flow-detail].
Pozycje węzłów stałe dla pięciu etapów; nazwa etapu „tokens” to krótka lista pakietów ($packagesShort, np. „5k / 10k / 15k zł”). --}}
@php
    $nodes = [
        ['x' => 210, 'y' => 250, 'top' => 'dark', 'mark' => 'screen'],
        ['x' => 390, 'y' => 160, 'top' => 'lime', 'mark' => 'RBH'],
        ['x' => 690, 'y' => 150, 'top' => 'dark', 'mark' => 'cube'],
        ['x' => 650, 'y' => 310, 'top' => 'dark', 'mark' => 'ring'],
        ['x' => 880, 'y' => 385, 'top' => 'lime', 'mark' => 'SLA'],
    ];
    $paths = ['M210 250 L390 160 L530 230 L690 150', 'M690 150 L830 220 L650 310', 'M650 310 L470 400 L660 495 L880 385'];
@endphp
<svg class="lp-flow__art" viewBox="0 0 1120 520" fill="none">
    <defs>
        <linearGradient id="lp-iso-lime" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#c8fa14" />
            <stop offset="100%" stop-color="#87bd00" />
        </linearGradient>
        <linearGradient id="lp-iso-dark" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#1a221e" />
            <stop offset="100%" stop-color="#0b0e0c" />
        </linearGradient>
    </defs>
    <g class="lp-flow__grid" aria-hidden="true">
        <line x1="120" y1="260" x2="560" y2="40" /><line x1="260" y1="330" x2="700" y2="110" />
        <line x1="400" y1="400" x2="840" y2="180" /><line x1="540" y1="470" x2="980" y2="250" />
        <line x1="120" y1="260" x2="560" y2="480" /><line x1="280" y1="180" x2="720" y2="400" />
        <line x1="440" y1="100" x2="880" y2="320" /><line x1="600" y1="20" x2="1040" y2="240" />
    </g>
    @foreach ($paths as $path)
        <path class="lp-flow__track" d="{{ $path }}" aria-hidden="true" />
        <path class="lp-flow__line" d="{{ $path }}" aria-hidden="true" />
    @endforeach
    @foreach ($flow as $index => $key)
        @php($node = $nodes[$index] ?? $nodes[array_key_last($nodes)])
        @php($x = $node['x'])
        @php($y = $node['y'])
        <g class="lp-flow__node" role="button" tabindex="0" aria-pressed="{{ $index === 0 ? 'true' : 'false' }}" data-lp-detail="{{ text('board::landing.flow.' . $key . '.detail', ['packages' => $packagesText]) }}">
            <title>{{ text('board::landing.flow.' . $key . '.label') }}</title>
            <polygon points="{{ $x - 60 }},{{ $y }} {{ $x }},{{ $y - 30 }} {{ $x + 60 }},{{ $y }} {{ $x }},{{ $y + 30 }}" fill="url(#lp-iso-{{ $node['top'] }})" @class(['lp-flow__top', 'lp-flow__top--lime' => $node['top'] === 'lime']) />
            <polygon points="{{ $x - 60 }},{{ $y }} {{ $x }},{{ $y + 30 }} {{ $x }},{{ $y + 46 }} {{ $x - 60 }},{{ $y + 16 }}" fill="{{ $node['top'] === 'lime' ? '#5e8200' : '#101512' }}" />
            <polygon points="{{ $x }},{{ $y + 30 }} {{ $x + 60 }},{{ $y }} {{ $x + 60 }},{{ $y + 16 }} {{ $x }},{{ $y + 46 }}" fill="{{ $node['top'] === 'lime' ? '#3b5200' : '#090c0a' }}" />
            @if ($node['mark'] === 'screen')
                <polygon points="{{ $x - 32 }},{{ $y - 25 }} {{ $x + 14 }},{{ $y - 48 }} {{ $x + 42 }},{{ $y - 34 }} {{ $x - 4 }},{{ $y - 11 }}" fill="#151c18" stroke="#b8e600" stroke-width="1.6" />
            @elseif ($node['mark'] === 'cube')
                <polygon points="{{ $x - 20 }},{{ $y - 18 }} {{ $x }},{{ $y - 28 }} {{ $x + 20 }},{{ $y - 18 }} {{ $x }},{{ $y - 8 }}" fill="#b8e600" />
                <polygon points="{{ $x - 20 }},{{ $y - 18 }} {{ $x }},{{ $y - 8 }} {{ $x }},{{ $y + 8 }} {{ $x - 20 }},{{ $y - 2 }}" fill="#7ca800" />
                <polygon points="{{ $x }},{{ $y - 8 }} {{ $x + 20 }},{{ $y - 18 }} {{ $x + 20 }},{{ $y - 2 }} {{ $x }},{{ $y + 8 }}" fill="#4d6900" />
            @elseif ($node['mark'] === 'ring')
                <circle cx="{{ $x }}" cy="{{ $y }}" r="10" fill="rgba(184,230,0,0.2)" stroke="#b8e600" stroke-width="2" />
            @else
                <text class="lp-flow__mark" x="{{ $x }}" y="{{ $y + 4 }}" text-anchor="middle">{{ $node['mark'] }}</text>
            @endif
            <text class="lp-flow__label" x="{{ $x }}" y="{{ $y - 60 }}" text-anchor="middle">{{ sprintf('%02d', $index + 1) }} • {{ mb_strtoupper(text('board::landing.flow.' . $key . '.label')) }}</text>
            <text class="lp-flow__name" x="{{ $x }}" y="{{ $y + 66 }}" text-anchor="middle">{{ text('board::landing.flow.' . $key . '.name', ['packages' => text('board::landing.amount', ['amount' => $packagesShort])]) }}</text>
        </g>
    @endforeach
</svg>

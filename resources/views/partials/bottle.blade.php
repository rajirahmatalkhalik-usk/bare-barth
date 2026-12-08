{{--
    Botol parfum BARE BARTH (SVG) — gaya foto studio: kaca bening silinder, tutup hitam doff,
    cairan berwarna sesuai tema, label krem bertuliskan "bare barth".
    Parameter: $theme (wajib), $name & $number (opsional, dicetak kecil di label)
--}}
@php
    $t = strtolower($theme ?? 'sage');

    // Warna cairan parfum: light (tengah tersinari), mid, dark (tepi silinder)
    $palettes = [
        'sage'     => ['light' => '#B5A962', 'mid' => '#7E7631', 'dark' => '#3F3A12'],
        'teal'     => ['light' => '#7FA79C', 'mid' => '#3E6B65', 'dark' => '#17302C'],
        'amber'    => ['light' => '#E0A15A', 'mid' => '#B0642A', 'dark' => '#5A2A0D'],
        'orange'   => ['light' => '#E0A15A', 'mid' => '#B0642A', 'dark' => '#5A2A0D'],
        'obsidian' => ['light' => '#7A746B', 'mid' => '#3B3732', 'dark' => '#141210'],
        'emerald'  => ['light' => '#78AE84', 'mid' => '#2E6948', 'dark' => '#0E2A1D'],
        'bronze'   => ['light' => '#D2B47E', 'mid' => '#96773F', 'dark' => '#463416'],
        'burgundy' => ['light' => '#B5545F', 'mid' => '#6C1E2B', 'dark' => '#2E0A12'],
        'rosewood' => ['light' => '#D88C8C', 'mid' => '#9B4A4F', 'dark' => '#4A1A1E'],
        'chestnut' => ['light' => '#B88A68', 'mid' => '#6E4A33', 'dark' => '#2E1E14'],
        'sapphire' => ['light' => '#7E9BD0', 'mid' => '#2F538F', 'dark' => '#0E2245'],
        'charcoal' => ['light' => '#C9C3B6', 'mid' => '#9C968A', 'dark' => '#55514A'],
        'plum'     => ['light' => '#A87AA8', 'mid' => '#5B2A5B', 'dark' => '#250F25'],
        'caramel'  => ['light' => '#F0C27A', 'mid' => '#C78A3E', 'dark' => '#6B4115'],
        'forest'   => ['light' => '#8DB26A', 'mid' => '#4E7A2C', 'dark' => '#1F3510'],
    ];

    $c = $palettes[$t] ?? $palettes['sage'];
    $uid = 'bb' . substr(md5($t . uniqid('', true)), 0, 8);
    $labelName = isset($name) ? \Illuminate\Support\Str::upper($name) : null;
@endphp

<svg class="glass-bottle w-48 h-64" viewBox="0 0 200 320" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="{{ __('bare barth perfume bottle') }}{{ $labelName ? ' ' . $labelName : '' }}">
    <defs>
        {{-- Cairan: gelap di tepi, terang di tengah (efek silinder) --}}
        <linearGradient id="juice-{{ $uid }}" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0"    stop-color="{{ $c['dark'] }}"/>
            <stop offset="0.12" stop-color="{{ $c['mid'] }}"/>
            <stop offset="0.42" stop-color="{{ $c['light'] }}" stop-opacity="0.85"/>
            <stop offset="0.62" stop-color="{{ $c['mid'] }}"/>
            <stop offset="0.9"  stop-color="{{ $c['mid'] }}"/>
            <stop offset="1"    stop-color="{{ $c['dark'] }}"/>
        </linearGradient>
        {{-- Kedalaman cairan: sedikit lebih gelap di bawah --}}
        <linearGradient id="juiceDepth-{{ $uid }}" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0"   stop-color="#FFFFFF" stop-opacity="0.12"/>
            <stop offset="0.6" stop-color="#000000" stop-opacity="0"/>
            <stop offset="1"   stop-color="#000000" stop-opacity="0.22"/>
        </linearGradient>
        {{-- Kaca bening (dasar tebal & bahu) --}}
        <linearGradient id="glass-{{ $uid }}" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0"    stop-color="#FFFFFF" stop-opacity="0.55"/>
            <stop offset="0.12" stop-color="#FFFFFF" stop-opacity="0.18"/>
            <stop offset="0.5"  stop-color="#FFFFFF" stop-opacity="0.08"/>
            <stop offset="0.88" stop-color="#FFFFFF" stop-opacity="0.2"/>
            <stop offset="1"    stop-color="#FFFFFF" stop-opacity="0.5"/>
        </linearGradient>
        {{-- Pembiasan warna cairan di dasar kaca --}}
        <linearGradient id="base-{{ $uid }}" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0"   stop-color="{{ $c['mid'] }}" stop-opacity="0.35"/>
            <stop offset="0.5" stop-color="{{ $c['light'] }}" stop-opacity="0.12"/>
            <stop offset="1"   stop-color="#FFFFFF" stop-opacity="0.35"/>
        </linearGradient>
        {{-- Label krem dengan bayangan silinder --}}
        <linearGradient id="label-{{ $uid }}" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0"    stop-color="#D9D3C6"/>
            <stop offset="0.1"  stop-color="#EEE9DE"/>
            <stop offset="0.45" stop-color="#F7F3EB"/>
            <stop offset="0.85" stop-color="#ECE7DC"/>
            <stop offset="1"    stop-color="#CFC8BA"/>
        </linearGradient>
        {{-- Tutup hitam doff --}}
        <linearGradient id="cap-{{ $uid }}" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0"    stop-color="#050505"/>
            <stop offset="0.22" stop-color="#2A2A2A"/>
            <stop offset="0.4"  stop-color="#1A1A1A"/>
            <stop offset="0.85" stop-color="#0B0B0B"/>
            <stop offset="1"    stop-color="#000000"/>
        </linearGradient>
        <linearGradient id="capTop-{{ $uid }}" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#3A3A3A"/>
            <stop offset="1" stop-color="#151515"/>
        </linearGradient>
        <filter id="soft-{{ $uid }}" x="-50%" y="-50%" width="200%" height="200%">
            <feGaussianBlur stdDeviation="4"/>
        </filter>
        <filter id="softer-{{ $uid }}" x="-50%" y="-50%" width="200%" height="200%">
            <feGaussianBlur stdDeviation="1.2"/>
        </filter>
        <clipPath id="body-{{ $uid }}">
            <path d="M 36 140 Q 36 120 56 120 L 144 120 Q 164 120 164 140 L 164 292 Q 164 300 156 300 L 44 300 Q 36 300 36 292 Z"/>
        </clipPath>
    </defs>

    {{-- ===== BAYANGAN LANTAI (cahaya dari kanan → bayangan ke kiri) ===== --}}
    <ellipse cx="88" cy="302" rx="82" ry="6" fill="#000000" opacity="0.28" filter="url(#soft-{{ $uid }})"/>
    <ellipse cx="100" cy="300" rx="62" ry="3" fill="#000000" opacity="0.35" filter="url(#softer-{{ $uid }})"/>
    {{-- Kilau warna (caustic) di lantai --}}
    <ellipse cx="74" cy="303" rx="30" ry="4" fill="{{ $c['light'] }}" opacity="0.35" filter="url(#soft-{{ $uid }})"/>

    {{-- ===== BADAN BOTOL ===== --}}
    <g clip-path="url(#body-{{ $uid }})">
        {{-- Kaca bening dasar --}}
        <rect x="36" y="120" width="128" height="180" fill="url(#glass-{{ $uid }})"/>
        {{-- Cairan --}}
        <rect x="39" y="134" width="122" height="140" fill="url(#juice-{{ $uid }})" opacity="0.92"/>
        <rect x="39" y="134" width="122" height="140" fill="url(#juiceDepth-{{ $uid }})"/>
        {{-- Permukaan cairan (meniskus) --}}
        <rect x="39" y="133" width="122" height="2.5" fill="{{ $c['light'] }}" opacity="0.55"/>
        {{-- Dasar kaca tebal dengan pembiasan --}}
        <rect x="36" y="274" width="128" height="26" fill="url(#base-{{ $uid }})"/>
        <rect x="42" y="275" width="116" height="1.2" fill="#FFFFFF" opacity="0.45"/>
        <rect x="36" y="296" width="128" height="4" fill="#FFFFFF" opacity="0.25"/>
    </g>

    {{-- ===== LABEL ===== --}}
    <rect x="36" y="176" width="128" height="72" fill="url(#label-{{ $uid }})"/>
    <rect x="36" y="176" width="128" height="0.6" fill="#000000" opacity="0.08"/>
    <rect x="36" y="247.4" width="128" height="0.6" fill="#000000" opacity="0.1"/>
    <text x="100" y="{{ $labelName ? 211 : 216 }}" text-anchor="middle" font-family="'Cormorant Garamond', 'EB Garamond', Georgia, 'Times New Roman', serif" font-size="17" font-weight="500" fill="#1A1A1A" letter-spacing="0.2">bare barth</text>
    @if($labelName)
        <text x="100" y="225" text-anchor="middle" font-family="Inter, Arial, sans-serif" font-size="4.6" font-weight="600" fill="#1A1A1A" fill-opacity="0.75" letter-spacing="1.4">{{ $labelName }}</text>
        <text x="100" y="233" text-anchor="middle" font-family="Inter, Arial, sans-serif" font-size="3.6" fill="#1A1A1A" fill-opacity="0.5" letter-spacing="1">{{ isset($number) ? 'N°' . $number . ' · ' : '' }}EAU DE PARFUM · 100 ML</text>
    @endif

    {{-- ===== PANTULAN CAHAYA PADA KACA ===== --}}
    <g clip-path="url(#body-{{ $uid }})">
        <rect x="44" y="128" width="7" height="166" rx="3.5" fill="#FFFFFF" opacity="0.22" filter="url(#softer-{{ $uid }})"/>
        <rect x="153" y="128" width="3" height="166" rx="1.5" fill="#FFFFFF" opacity="0.16" filter="url(#softer-{{ $uid }})"/>
    </g>
    {{-- Kontur kaca --}}
    <path d="M 36 140 Q 36 120 56 120 L 144 120 Q 164 120 164 140 L 164 292 Q 164 300 156 300 L 44 300 Q 36 300 36 292 Z"
          fill="none" stroke="#FFFFFF" stroke-opacity="0.45" stroke-width="1"/>
    <path d="M 36 140 Q 36 120 56 120 L 144 120 Q 164 120 164 140"
          fill="none" stroke="#FFFFFF" stroke-opacity="0.7" stroke-width="1.2"/>

    {{-- ===== LEHER / KRAH ===== --}}
    <rect x="80" y="108" width="40" height="13" fill="url(#glass-{{ $uid }})"/>
    <rect x="80" y="108" width="40" height="13" fill="none" stroke="#FFFFFF" stroke-opacity="0.5" stroke-width="0.8"/>
    <rect x="84" y="110" width="32" height="9" fill="#C9C4B8" opacity="0.55"/>
    <rect x="96" y="111" width="1.2" height="10" fill="#8A857C" opacity="0.6"/>

    {{-- ===== TUTUP ===== --}}
    <rect x="69" y="40" width="62" height="70" rx="2" fill="url(#cap-{{ $uid }})"/>
    <rect x="69" y="40" width="62" height="5" rx="2" fill="url(#capTop-{{ $uid }})"/>
    <rect x="80" y="46" width="3" height="60" fill="#FFFFFF" opacity="0.07"/>
    <rect x="69" y="105" width="62" height="5" fill="#000000" opacity="0.5"/>
</svg>

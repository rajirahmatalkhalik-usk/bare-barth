@extends('layouts.store')

@section('title', 'Essences')

@php
    $essences = [
        ['mineral', '01. MINERAL', 'https://i.pinimg.com/736x/a6/fb/e0/a6fbe0a48788faf8317adef73f3a9335.jpg', 'Minerals', true, 'Memberikan dasar yang kuat dan tahan lama. Catatan mineral menghadirkan nuansa sejuk, bersih, dan sedikit asin.'],
        ['woody', '02. WOOD & BARK', 'https://i.pinimg.com/736x/53/c4/39/53c439a5f33bd205ed1bd792762369ff.jpg', 'Wood', false, 'Jantung dari koleksi kami. Diekstraksi dari pohon cedar, vetiver, dan cendana. Memberikan kehangatan dan struktur maskulin.'],
        ['amber', '03. WARM AMBER', 'https://i.pinimg.com/736x/53/56/1c/53561c88c7e0846fbba0152dd25f7394.jpg', 'Amber', false, 'Resin kuno yang memberikan aroma manis, balsamic, dan sensual. Amber bertindak sebagai jembatan yang menyatukan seluruh elemen.'],
        ['floral', '04. FLORAL', 'https://i.pinimg.com/736x/9a/06/82/9a0682d5102194c573fb7403e4926747.jpg', 'Floral', false, 'Bunga mawar, melati, dan ylang-ylang dipanen pada pagi hari untuk menangkap aroma paling segar dan romantis.'],
        ['spicy', '05. SPICE', 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?q=80&w=1000&auto=format&fit=crop', 'Spice', false, 'Kayu manis, cengkih, dan kapulaga. Rempah-rempah ini menambahkan kehangatan yang menggoda dan sentuhan pedas sensual.'],
        ['citrus', '06. CITRUS', 'https://images.unsplash.com/photo-1557800636-894a64c1696f?q=80&w=1000&auto=format&fit=crop', 'Citrus', false, 'Bergamot, lemon, dan jeruk purut. Aroma yang cerah dan menyegarkan, memberikan energi positif pada top notes.'],
        ['musk', '07. MUSK & RESIN', 'https://i.pinimg.com/1200x/0f/5f/dd/0f5fdd87c43153ad2ce8acecd27bc68a.jpg', 'Musk', false, 'Memberikan aroma yang lembut, hangat, dan sensual. Sering digunakan sebagai base notes untuk ketahanan ekstra.'],
    ];
@endphp

@section('content')
    <section class="relative h-[55svh] md:h-[70vh] min-h-[360px] w-full overflow-hidden bg-stone-900 flex items-center justify-center">
        <img src="https://images.unsplash.com/photo-1615529182904-14819c35db37?q=80&w=2000&auto=format&fit=crop" alt="Essences" class="absolute inset-0 w-full h-full object-cover opacity-40 grayscale hero-bg">
        <div class="absolute inset-0 bg-black/30"></div>
        <div class="relative z-10 text-center px-4 w-full">
            <p class="text-[10px] sm:text-xs tracking-[0.4em] uppercase font-bold text-white/60 mb-6 reveal-letter" style="animation-delay: 0.2s;">The Raw Materials</p>
            <h1 id="essences-title" class="text-5xl sm:text-7xl md:text-8xl lg:text-9xl font-extrabold text-[#DDE0D8] uppercase tracking-tighter drop-shadow-2xl flex justify-center flex-wrap font-display"></h1>
            <div class="gold-line mt-6"></div>
        </div>
    </section>

    <section class="max-w-4xl mx-auto px-6 py-16 md:py-24 text-center">
        <h2 class="text-xl sm:text-2xl md:text-4xl font-light italic leading-relaxed text-black/80 mb-8 font-display" data-aos="fade-up">"Scent is the invisible architecture of memory."</h2>
        <p class="text-sm md:text-base text-gray-600 leading-loose text-left sm:text-justify" data-aos="fade-up" data-aos-delay="200">
            Di BARE BARTH, kami percaya bahwa parfum yang hebat dimulai dari bahan baku yang luar biasa. Kami menjelajahi hutan, menggali mineral, dan memanen resin untuk menemukan bahan-bahan paling murni.
        </p>
    </section>

    <section class="max-w-[1400px] mx-auto px-4 sm:px-6 md:px-12 pb-20 md:pb-32">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10 lg:gap-12 items-start">
            @foreach($essences as [$family, $title, $img, $alt, $grayscale, $desc])
                <div class="group essence-card" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 150 }}">
                    <div class="overflow-hidden rounded-xl h-[320px] sm:h-[380px] lg:h-[450px] mb-5 md:mb-6 shadow-lg relative bg-stone-200">
                        <img src="{{ $img }}" alt="{{ $alt }}" loading="lazy" class="w-full h-full object-cover essence-img {{ $grayscale ? 'grayscale' : '' }}">
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold mb-2 font-display">{{ $title }}</h3>
                    <p class="text-xs text-gray-500 leading-relaxed mb-4">{{ $desc }}</p>
                    <a href="{{ route('shop', ['family' => [$family]]) }}" class="inline-block border-b border-black pb-0.5 text-[10px] uppercase tracking-widest font-bold hover:opacity-50 transition">Shop {{ \App\Models\Product::FAMILIES[$family] }} <i class="fa-solid fa-arrow-right ml-1"></i></a>
                </div>
            @endforeach
        </div>
    </section>
@endsection

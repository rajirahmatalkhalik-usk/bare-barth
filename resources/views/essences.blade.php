@extends('layouts.store')

@section('title', __('Essences'))

@php
    $essences = [
        ['mineral', __('01. MINERAL'), 'https://i.pinimg.com/736x/a6/fb/e0/a6fbe0a48788faf8317adef73f3a9335.jpg', 'Minerals', true, __('Provides a strong, long-lasting foundation. Mineral notes bring a cool, clean and slightly salty nuance.')],
        ['woody', __('02. WOOD & BARK'), 'https://i.pinimg.com/736x/53/c4/39/53c439a5f33bd205ed1bd792762369ff.jpg', 'Wood', false, __('The heart of our collection. Extracted from cedar, vetiver and sandalwood, it brings warmth and a masculine structure.')],
        ['amber', __('03. WARM AMBER'), 'https://i.pinimg.com/736x/53/56/1c/53561c88c7e0846fbba0152dd25f7394.jpg', 'Amber', false, __('An ancient resin with a sweet, balsamic and sensual aroma. Amber acts as the bridge that unites every element.')],
        ['floral', __('04. FLORAL'), 'https://i.pinimg.com/736x/9a/06/82/9a0682d5102194c573fb7403e4926747.jpg', 'Floral', false, __('Rose, jasmine and ylang-ylang are harvested in the morning to capture their freshest, most romantic aroma.')],
        ['spicy', __('05. SPICE'), 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?q=80&w=1000&auto=format&fit=crop', 'Spice', false, __('Cinnamon, clove and cardamom. These spices add a seductive warmth and a sensual, spicy touch.')],
        ['citrus', __('06. CITRUS'), 'https://images.unsplash.com/photo-1557800636-894a64c1696f?q=80&w=1000&auto=format&fit=crop', 'Citrus', false, __('Bergamot, lemon and kaffir lime. A bright, refreshing aroma that brings positive energy to the top notes.')],
        ['musk', __('07. MUSK & RESIN'), 'https://i.pinimg.com/1200x/0f/5f/dd/0f5fdd87c43153ad2ce8acecd27bc68a.jpg', 'Musk', false, __('Soft, warm and sensual. Often used as base notes for extra longevity.')],
    ];
@endphp

@section('content')
    <section class="relative h-[55svh] md:h-[70vh] min-h-[360px] w-full overflow-hidden bg-stone-900 flex items-center justify-center">
        <img src="https://images.unsplash.com/photo-1615529182904-14819c35db37?q=80&w=2000&auto=format&fit=crop" alt="{{ __('Essences') }}" class="absolute inset-0 w-full h-full object-cover opacity-40 grayscale hero-bg">
        <div class="absolute inset-0 bg-black/30"></div>
        <div class="relative z-10 text-center px-4 w-full">
            <p class="text-[10px] sm:text-xs tracking-[0.4em] uppercase font-bold text-white/60 mb-6 reveal-letter" style="animation-delay: 0.2s;">{{ __('The Raw Materials') }}</p>
            <h1 id="essences-title" class="text-5xl sm:text-7xl md:text-8xl lg:text-9xl font-extrabold text-[#DDE0D8] uppercase tracking-tighter drop-shadow-2xl flex justify-center flex-wrap font-display"></h1>
            <div class="gold-line mt-6"></div>
        </div>
    </section>

    <section class="max-w-4xl mx-auto px-6 py-16 md:py-24 text-center">
        <h2 class="text-xl sm:text-2xl md:text-4xl font-light italic leading-relaxed text-black/80 mb-8 font-display" data-aos="fade-up">"{{ __('Scent is the invisible architecture of memory.') }}"</h2>
        <p class="text-sm md:text-base text-gray-600 leading-loose text-left sm:text-justify" data-aos="fade-up" data-aos-delay="200">
            {{ __('At BARE BARTH, we believe great perfume begins with extraordinary raw materials. We explore forests, mine minerals and harvest resins to find the purest ingredients.') }}
        </p>
    </section>

    <section class="max-w-[1400px] mx-auto px-4 sm:px-6 md:px-12 pb-20 md:pb-32">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10 lg:gap-12 items-start">
            @foreach($essences as [$family, $title, $img, $alt, $grayscale, $desc])
                <div class="group essence-card" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 150 }}">
                    <div class="overflow-hidden rounded-xl h-[320px] sm:h-[380px] lg:h-[450px] mb-5 md:mb-6 shadow-lg relative bg-stone-200">
                        <img src="{{ $img }}" alt="{{ __($alt) }}" loading="lazy" class="w-full h-full object-cover essence-img {{ $grayscale ? 'grayscale' : '' }}">
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold mb-2 font-display">{{ $title }}</h3>
                    <p class="text-xs text-gray-500 leading-relaxed mb-4">{{ $desc }}</p>
                    <a href="{{ route('shop', ['family' => [$family]]) }}" class="inline-block border-b border-black pb-0.5 text-[10px] uppercase tracking-widest font-bold hover:opacity-50 transition">{{ __('Shop :family', ['family' => __(\App\Models\Product::FAMILIES[$family])]) }} <i class="fa-solid fa-arrow-right ml-1"></i></a>
                </div>
            @endforeach
        </div>
    </section>
@endsection

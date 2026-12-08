@extends('layouts.store')

@section('title', __('Luxury Perfumes'))

@section('content')
    {{-- HERO --}}
    <section class="relative w-full flex flex-col md:flex-row overflow-hidden bg-[#1A1A1A] md:h-[calc(100svh-72px)] md:min-h-[560px]">
        <div class="w-full md:w-1/2 h-[55svh] md:h-full relative" data-aos="fade-right" data-aos-duration="1500">
            <img src="https://images.unsplash.com/photo-1509631179647-0177331693ae?q=80&w=2000&auto=format&fit=crop" alt="BARE BARTH Model" class="w-full h-full object-cover object-[center_25%] opacity-90 grayscale-[20%] brightness-75">
        </div>
        <div class="w-full md:w-1/2 md:h-full flex flex-col justify-center gap-10 px-6 sm:px-10 md:pl-20 md:pr-10 py-14 md:py-0 bg-[#1A1A1A] relative" data-aos="fade-left" data-aos-duration="1500">
            <h1 id="typewriter-hero-title" class="text-[2.6rem] leading-[0.9] sm:text-5xl md:text-6xl xl:text-7xl font-extrabold text-[#DDE0D8] tracking-tighter uppercase font-display min-h-[9.5rem] sm:min-h-[11rem] md:min-h-[13.5rem] xl:min-h-[16.5rem]"></h1>
            <div class="md:absolute md:bottom-16 md:right-20 max-w-xs md:text-right">
                <p id="typewriter-hero" class="text-[10px] tracking-[0.25em] uppercase font-medium text-white/60 mb-6 min-h-[2.5rem]"></p>
                <a href="#shop" class="inline-block border-b border-white/30 text-white pb-1 text-[10px] uppercase tracking-[0.2em] font-bold hover:opacity-50 transition">{{ __('Explore Collection') }}</a>
            </div>
        </div>
    </section>

    {{-- TRUST BAR --}}
    <section class="border-b border-black/10 bg-[#DDE0D8]">
        <div class="max-w-[1800px] mx-auto grid grid-cols-2 lg:grid-cols-4 gap-px bg-black/10">
            @foreach([
                ['fa-truck-fast', __('Free Shipping'), __('Over Rp :amount million', ['amount' => number_format(\App\Support\Shipping::FREE_THRESHOLD / 1000000, 0)])],
                ['fa-certificate', __('100% Authentic'), __('Straight from the atelier')],
                ['fa-shield-halved', __('Secure Payment'), __('Processed by Midtrans')],
                ['fa-gift', __('Luxury Packaging'), __('Gift-ready')],
            ] as [$icon, $title, $desc])
                <div class="flex items-center gap-3 px-4 sm:px-6 md:px-12 lg:px-8 py-5 md:py-6 bg-[#DDE0D8]">
                    <i class="fa-solid {{ $icon }} text-lg text-black/70 shrink-0"></i>
                    <div class="min-w-0">
                        <p class="text-[10px] sm:text-xs font-bold uppercase tracking-widest font-display">{{ $title }}</p>
                        <p class="text-[10px] sm:text-xs text-black/50 truncate">{{ $desc }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- FEATURED --}}
    <section id="shop" class="max-w-[1800px] mx-auto px-4 sm:px-6 md:px-12 py-16 md:py-24">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between border-b border-black/10 pb-6 mb-10 md:mb-12 gap-4" data-aos="fade-up">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight font-display">{{ __('BEST SELLERS') }}</h2>
                <p class="text-xs text-black/60 tracking-wider uppercase mt-1">{{ __('Our most loved botanical compositions') }}</p>
            </div>
            <a href="{{ route('shop') }}" class="self-start sm:self-auto text-[10px] uppercase font-bold tracking-widest border border-black px-6 py-2.5 hover:bg-black hover:text-white transition">{{ __('View All Products') }}</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-14 lg:gap-x-12">
            @forelse($products as $product)
                @include('partials.product-card', ['product' => $product, 'showQuote' => true])
            @empty
                <div class="col-span-full text-center py-10">
                    <p class="text-lg font-bold">{{ __('No products in the database yet.') }}</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- SHOP BY SCENT FAMILY --}}
    @php
        $familyImages = [
            'woody'   => 'https://i.pinimg.com/736x/53/c4/39/53c439a5f33bd205ed1bd792762369ff.jpg',
            'amber'   => 'https://i.pinimg.com/736x/53/56/1c/53561c88c7e0846fbba0152dd25f7394.jpg',
            'floral'  => 'https://i.pinimg.com/736x/9a/06/82/9a0682d5102194c573fb7403e4926747.jpg',
            'citrus'  => 'https://images.unsplash.com/photo-1557800636-894a64c1696f?q=80&w=800&auto=format&fit=crop',
            'mineral' => 'https://i.pinimg.com/736x/a6/fb/e0/a6fbe0a48788faf8317adef73f3a9335.jpg',
            'spicy'   => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?q=80&w=800&auto=format&fit=crop',
            'musk'    => 'https://i.pinimg.com/1200x/0f/5f/dd/0f5fdd87c43153ad2ce8acecd27bc68a.jpg',
        ];
    @endphp
    <section class="bg-[#1A1A1A] text-[#DDE0D8] py-16 md:py-24">
        <div class="max-w-[1800px] mx-auto px-4 sm:px-6 md:px-12">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10" data-aos="fade-up">
                <div>
                    <p class="text-[10px] uppercase tracking-[0.3em] text-white/40 mb-2">{{ __('Find your signature') }}</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight font-display">{{ __('SHOP BY SCENT FAMILY') }}</h2>
                </div>
                <a href="{{ route('essences') }}" class="self-start sm:self-auto text-[10px] uppercase font-bold tracking-widest border-b border-white/40 pb-1 hover:opacity-60 transition">{{ __('About Our Ingredients') }}</a>
            </div>

            <div class="flex lg:grid lg:grid-cols-7 gap-3 md:gap-4 overflow-x-auto snap-x snap-mandatory -mx-4 px-4 sm:mx-0 sm:px-0 pb-2 [scrollbar-width:none]">
                @foreach(\App\Models\Product::FAMILIES as $key => $label)
                    <a href="{{ route('shop', ['family' => [$key]]) }}" class="group relative shrink-0 w-[42%] sm:w-[28%] lg:w-auto aspect-[3/4] rounded-xl overflow-hidden snap-start" data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}">
                        <img src="{{ $familyImages[$key] }}" alt="{{ __($label) }}" loading="lazy" class="absolute inset-0 w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-105 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/10 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-4">
                            <p class="font-display font-bold uppercase tracking-widest text-sm">{{ __($label) }}</p>
                            <p class="text-[10px] text-white/60">{{ trans_choice(':count perfume|:count perfumes', $families[$key] ?? 0) }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- QUOTE --}}
    <section class="py-16 md:py-24 px-6 text-center bg-[#DDE0D8] border-t border-black/10" data-aos="zoom-in">
        <i class="fa-solid fa-quote-left text-4xl text-black/10 mb-6"></i>
        <h3 class="text-xl sm:text-2xl md:text-4xl font-light italic text-black/80 max-w-4xl mx-auto leading-relaxed font-display">
            "{{ __('A daily gesture that reconnects the body with the landscape it once belonged to.') }}"
        </h3>
        <p class="text-[10px] uppercase tracking-[0.3em] text-black/50 mt-8 font-display">— {{ __('The BARE BARTH Atelier') }}</p>
    </section>
@endsection

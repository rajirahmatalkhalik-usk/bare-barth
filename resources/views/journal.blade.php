@extends('layouts.store')

@section('title', __('Journal'))

@php
    $entries = [
        [4, __('March 5, 2026'), __('The Rose, Reimagined'), 'https://images.unsplash.com/photo-1501686962565-1350ab98237f?q=80&w=800&auto=format&fit=crop', __('Thousands of petals for a single drop of oil: why the oldest flower in perfumery still feels new.')],
        [2, __('February 28, 2026'), __('Mineral Notes in Modern Perfumery'), 'https://images.unsplash.com/photo-1615529182904-14819c35db37?q=80&w=800&auto=format&fit=crop', __('Exploring the contrast between earthy, grounded minerals and the bright, green luminosity of nature.')],
        [3, __('February 15, 2026'), __('The Psychology of Scent Memory'), 'https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?q=80&w=800&auto=format&fit=crop', __('How the olfactory bulb connects directly to the limbic system, making scent the most powerful trigger of memory.')],
    ];
@endphp

@section('content')
    <section class="max-w-[1400px] mx-auto px-6 pt-16 md:pt-24 pb-12 md:pb-16 text-center" data-aos="fade-up">
        <h1 id="journal-title" class="text-5xl sm:text-7xl md:text-8xl font-extrabold uppercase tracking-tighter mb-4 flex justify-center flex-wrap font-display min-h-[1em]"></h1>
        <p class="text-[10px] sm:text-xs md:text-sm tracking-[0.3em] uppercase font-bold text-gray-500">{{ __('Stories, Science & The Art of Scent') }}</p>
    </section>

    <section class="max-w-[1400px] mx-auto px-4 sm:px-6 md:px-12 pb-16 md:pb-24">
        <a href="{{ route('journal.article', 1) }}" class="bg-[#1A1A1A] text-white rounded-xl overflow-hidden grid grid-cols-1 lg:grid-cols-2 shadow-2xl group" data-aos="fade-up">
            <div class="h-[260px] sm:h-[360px] lg:h-auto lg:min-h-[460px] overflow-hidden">
                <img src="https://i.pinimg.com/736x/d0/9d/b1/d09db174bf0ad9ab3bcd58600cb042db.jpg" alt="{{ __('Featured Article') }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-1000 ease-out">
            </div>
            <div class="p-6 sm:p-10 md:p-16 flex flex-col justify-center">
                <span class="text-[10px] uppercase tracking-[0.3em] text-gray-400 mb-4">{{ __('Featured Story') }}</span>
                <h2 class="text-2xl sm:text-3xl md:text-5xl font-bold mb-4 md:mb-6 leading-tight font-display">{{ __('The Art of Slow Distillation') }}</h2>
                <p class="text-sm md:text-base text-gray-300 leading-relaxed mb-8">{{ __('Perfume is not simply a blend of alcohol and oil. It is an architectural structure built from top notes, heart notes and base notes.') }}</p>
                <span class="inline-block border-b border-white pb-1 text-xs uppercase tracking-widest font-bold group-hover:opacity-50 transition w-max">{{ __('Read The Article') }} <i class="fa-solid fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform inline-block"></i></span>
            </div>
        </a>
    </section>

    <section class="max-w-[1400px] mx-auto px-4 sm:px-6 md:px-12 pb-20 md:pb-32">
        <div class="border-b border-black/10 pb-4 mb-8 md:mb-12">
            <h2 class="text-xl md:text-2xl font-bold uppercase font-display">{{ __('Latest Entries') }}</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach($entries as [$id, $date, $title, $img, $excerpt])
                <a href="{{ route('journal.article', $id) }}" class="group block" data-aos="fade-up" data-aos-delay="{{ $loop->index * 150 }}">
                    <div class="overflow-hidden rounded-lg h-[240px] sm:h-[300px] lg:h-[350px] mb-5 md:mb-6">
                        <img src="{{ $img }}" alt="{{ $title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-700 ease-out">
                    </div>
                    <p class="text-[10px] uppercase tracking-widest text-gray-500 mb-2">{{ $date }}</p>
                    <h3 class="text-lg md:text-xl font-bold mb-3 leading-snug group-hover:text-gray-600 transition font-display">{{ $title }}</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ $excerpt }}</p>
                </a>
            @endforeach
        </div>
    </section>

    <section class="bg-[#1A1A1A] py-16 md:py-24 text-center px-6">
        <i class="fa-solid fa-quote-left text-4xl text-white/20 mb-6"></i>
        <h3 class="text-xl sm:text-2xl md:text-4xl font-light italic text-white max-w-4xl mx-auto leading-relaxed font-display" data-aos="zoom-in">"{{ __('Journalism is the art of translating the invisible world of scent into words.') }}"</h3>
        <p class="text-[10px] uppercase tracking-[0.3em] text-white/50 mt-8 font-display">— {{ __('The BARE BARTH Editorial Team') }}</p>
    </section>
@endsection

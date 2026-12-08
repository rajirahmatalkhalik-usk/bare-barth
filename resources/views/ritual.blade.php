@extends('layouts.store')

@section('title', __('Ritual'))
@section('body-class', 'bg-[#1A1A1A] text-[#DDE0D8]')

@php
    $steps = [
        ['fa-location-dot', __('1. Pulse Points'), __('Spray onto your pulse points: wrists, neck, behind the ears and the inside of the elbows. Here, blood vessels sit close to the skin and radiate natural warmth that helps diffuse the scent optimally.')],
        ['fa-spa', __('2. Moisturized Skin'), __('Moisturized skin holds fragrance far longer than dry skin. Before spraying, apply an unscented moisturizer or a little petroleum jelly to the area.')],
        ['fa-wand-magic-sparkles', __('3. Spray from a Distance'), __('Hold the bottle about 15-20 cm from your skin and spray evenly. For a softer scent, spray into the air and walk through the mist.')],
    ];
    $taboos = [
        [__('Do Not Rub'), __('This is the most common mistake. Rubbing your wrists after spraying "breaks" the fragrance molecules and makes the top notes evaporate faster. Let the perfume settle and dry on its own.')],
        [__('Do Not Spray on Silk'), __('The alcohol in perfume can damage delicate fibers and leave permanent yellow stains. If you want the scent on your clothes, spray the inner lining or a hidden part of the fabric.')],
        [__('Do Not Store It in the Bathroom'), __('Extreme changes in temperature and humidity in the bathroom can damage the perfume\'s chemical structure. Keep the bottle somewhere cool, dry and away from direct sunlight (such as in its box).')],
        [__('Do Not Overapply'), __('The human nose adapts to smells quickly, so you may not notice you have applied too much. Two or three sprays are more than enough for your day.')],
    ];
@endphp

@section('content')
    <section class="relative h-[50svh] md:h-[60vh] min-h-[320px] w-full overflow-hidden flex items-center justify-center">
        <img src="https://i.pinimg.com/1200x/73/59/f2/7359f2e4708ba69a6765073ee94ee815.jpg" alt="{{ __('Ritual') }}" class="absolute inset-0 w-full h-full object-cover opacity-30 grayscale">
        <div class="relative z-10 text-center px-4" data-aos="fade-up">
            <p class="text-[10px] sm:text-xs tracking-[0.3em] uppercase font-bold text-white/50 mb-4">{{ __('The Daily Practice') }}</p>
            <h1 id="ritual-title" class="text-5xl sm:text-7xl md:text-8xl font-extrabold text-[#DDE0D8] uppercase tracking-tighter drop-shadow-xl font-display">{{ __('RITUAL') }}</h1>
        </div>
    </section>

    <section class="max-w-4xl mx-auto px-6 py-16 md:py-24 text-center">
        <h2 class="text-xl sm:text-2xl md:text-4xl font-light italic leading-relaxed text-white/90 mb-8 font-display" data-aos="fade-up">"{{ __('Applying fragrance is not a step, it is a mindful pause.') }}"</h2>
        <p class="text-sm md:text-base text-gray-400 leading-loose text-left sm:text-justify md:columns-2 gap-10" data-aos="fade-up" data-aos-delay="200">
            {{ __('Perfume is not merely an accessory but an atmosphere. How you apply it determines how long the scent lasts and how it interacts with your body chemistry. To get the most out of a BARE BARTH composition, follow the ritual guide below.') }}
        </p>
    </section>

    <section class="max-w-[1400px] mx-auto px-4 sm:px-6 md:px-12 pb-16 md:pb-24">
        <h3 class="text-xl sm:text-2xl md:text-3xl font-bold uppercase mb-8 md:mb-12 border-b border-white/20 pb-4 text-white font-display" data-aos="fade-right">{{ __('The Art of Application') }}</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-10">
            @foreach($steps as [$icon, $title, $desc])
                <div class="p-6 md:p-8 border border-white/10 rounded-lg hover:bg-white/5 transition" data-aos="fade-up" data-aos-delay="{{ $loop->index * 150 }}">
                    <i class="fa-solid {{ $icon }} text-3xl mb-6 text-white/40"></i>
                    <h4 class="text-lg md:text-xl font-bold mb-4 text-white">{{ $title }}</h4>
                    <p class="text-sm text-gray-400 leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="max-w-[1400px] mx-auto px-4 sm:px-6 md:px-12 pb-20 md:pb-32">
        <h3 class="text-xl sm:text-2xl md:text-3xl font-bold uppercase mb-8 md:mb-12 border-b border-white/20 pb-4 text-white font-display" data-aos="fade-right">{{ __('The Taboos') }}</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-10">
            @foreach($taboos as [$title, $desc])
                <div class="flex items-start gap-4 md:gap-6" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 2) * 150 }}">
                    <div class="text-red-500 text-2xl mt-0.5 shrink-0"><i class="fa-solid fa-xmark"></i></div>
                    <div>
                        <h4 class="text-base md:text-lg font-bold mb-2 text-white">{{ $title }}</h4>
                        <p class="text-sm text-gray-400 leading-relaxed">{{ $desc }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-[#DDE0D8] py-16 md:py-24 text-center px-6">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-[#1A1A1A] uppercase mb-8 font-display" data-aos="fade-up">{{ __('Begin Your Ritual') }}</h2>
        <a href="{{ route('home') }}#shop" class="inline-block bg-black text-white px-10 py-4 text-[10px] uppercase tracking-[0.2em] font-bold hover:bg-stone-800 transition" data-aos="fade-up" data-aos-delay="200">{{ __('Choose Your Scent') }}</a>
    </section>
@endsection

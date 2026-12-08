@extends('layouts.store')

@section('title', __('Origin'))
@section('body-class', 'bg-[#E8EAE3] text-[#1A1A1A]')

@php
    $origins = [
        [__('01. Grasse, France'), __('The Floral Heart'), 'https://i.pinimg.com/1200x/62/c9/d2/62c9d27e07b5e67c8d7a8eecbb354176.jpg', __('Known as the perfume capital of the world. We partner with family estates in the Grasse highlands to harvest rose and jasmine at dawn.')],
        [__('02. Sulawesi, Indonesia'), __('The Woody Base'), 'https://i.pinimg.com/1200x/12/96/12/12961246526d02aeee784811b331ac3d.jpg', __('Deep in the tropical rainforest we find the finest vetiver and sandalwood. These roots are harvested sustainably.')],
        [__('03. Madagascar'), __('The Vanilla Island'), 'https://i.pinimg.com/736x/b6/43/7a/b6437a15ae15cca4f64580fd4de3a1d5.jpg', __('An isolated island that is home to Vanilla planifolia and clove. Its unique microclimate yields vanilla with a richer aromatic profile.')],
        [__('04. Tuscany, Italy'), __('The Citrus Grove'), 'https://i.pinimg.com/1200x/38/c4/37/38c437b95c42c351c9d3b64a4456f6fe.jpg', __('The sunny hills of Tuscany give us the finest bergamot and lemon, harvested in the morning to capture their citrus freshness.')],
        [__('05. Tamil Nadu, India'), __('The Sacred Woods'), 'https://i.pinimg.com/736x/30/b1/85/30b18583eff2aebc78fb84b58d08a4f9.jpg', __('The source of the world\'s most sacred sandalwood, harvested with traditional rituals once the trees are decades old.')],
        [__('06. Atlas Mountains, Morocco'), __('The Resin & Spice'), 'https://i.pinimg.com/1200x/7a/3a/0e/7a3a0eac0197aecc5fa9a3a4220d0579.jpg', __('At the foot of the Atlas Mountains we harvest labdanum and myrrh. These resins give a warm, oriental, balsamic aroma.')],
        [__('07. Sri Lanka'), __('The Spice Island'), 'https://i.pinimg.com/1200x/97/d2/71/97d271548ecc8d0750d5cf53160e6f9c.jpg', __('Renowned for the finest cinnamon. We use genuine Ceylon cinnamon bark with its sweet, delicate aroma.')],
        [__('08. Nile Delta, Egypt'), __('The Ancient Floral'), 'https://i.pinimg.com/736x/7a/e0/54/7ae054d59b22834044e42b587c99f23c.jpg', __('The Nile valley has been a source of jasmine and lotus for thousands of years. They are harvested at night, when their scent is strongest.')],
        [__('09. Amazon, Brazil'), __('The Green Heart'), 'https://i.pinimg.com/736x/ff/50/aa/ff50aaf8b673e14764dbfd402a58e36a.jpg', __('The Amazon rainforest is the lungs of the world and a source of many exotic raw materials. We use its rosewood and tonka beans.')],
        [__('10. Tasmania, Australia'), __('The Clean Air'), 'https://i.pinimg.com/1200x/9f/c1/39/9fc139aa6396d4a063eccdc66c7f2882.jpg', __('Tasmania\'s clean air and rich soil produce lavender and boronia of exceptional quality.')],
    ];
@endphp

@section('content')
    <section class="relative h-[55svh] md:h-[70vh] min-h-[360px] w-full overflow-hidden flex items-end pb-12 md:pb-16">
        <img src="https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?q=80&w=2000&auto=format&fit=crop" alt="{{ __('Botanical Origins') }}" class="absolute inset-0 w-full h-full object-cover mix-blend-multiply opacity-60 bg-earth">
        <div class="absolute inset-0 bg-gradient-to-t from-[#E8EAE3] via-[#E8EAE3]/20 to-transparent"></div>
        <div class="relative z-10 w-full text-center px-4" data-aos="fade-up">
            <p class="text-[10px] sm:text-xs tracking-[0.3em] uppercase font-bold text-black/60 mb-4 reveal-letter" style="animation-delay: 0.2s;">{{ __('From The Earth') }}</p>
            <h1 id="origin-title" class="text-5xl sm:text-7xl md:text-8xl font-extrabold text-[#1A1A1A] uppercase tracking-tighter drop-shadow-md font-display">{{ __('ORIGIN') }}</h1>
        </div>
    </section>

    <section class="max-w-4xl mx-auto px-6 py-16 md:py-24 text-center">
        <h2 class="text-xl sm:text-2xl md:text-4xl font-light italic leading-relaxed text-black/80 mb-8 font-display" data-aos="fade-up">"{{ __('Rooted in the earth, distilled with patience.') }}"</h2>
        <p class="text-sm md:text-base text-gray-700 leading-loose text-left sm:text-justify" data-aos="fade-up" data-aos-delay="200">
            {{ __('We do not simply create perfume; we harvest nature. Every bottle of BARE BARTH begins with a journey to the far corners of the world, working with local farmers and distillers to source the purest raw materials.') }}
        </p>
    </section>

    <section class="max-w-[1400px] mx-auto px-4 sm:px-6 md:px-12 pb-20 md:pb-32">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-16 items-start">
            @foreach($origins as [$title, $tag, $img, $desc])
                <div class="group origin-card {{ $loop->even ? 'md:mt-24' : '' }}" data-aos="fade-up" data-aos-delay="{{ $loop->even ? 150 : 0 }}">
                    <div class="overflow-hidden rounded-lg h-[320px] sm:h-[420px] md:h-[500px] mb-5 md:mb-6">
                        <img src="{{ $img }}" alt="{{ $title }}" loading="lazy" class="w-full h-full object-cover origin-img">
                    </div>
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-baseline gap-1 border-b border-black/10 pb-2 mb-4">
                        <h3 class="text-xl md:text-2xl font-bold uppercase font-display">{{ $title }}</h3>
                        <span class="text-[10px] sm:text-xs tracking-widest uppercase font-bold text-gray-500">{{ $tag }}</span>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-[#1A1A1A] py-16 md:py-24 text-center px-6">
        <i class="fa-solid fa-quote-left text-4xl text-white/20 mb-6"></i>
        <h3 class="text-xl sm:text-2xl md:text-4xl font-light italic text-white max-w-4xl mx-auto leading-relaxed font-display" data-aos="zoom-in">"{{ __('We don\'t just take from the earth. We listen to it, respect it, and preserve it for generations to come.') }}"</h3>
        <p class="text-[10px] uppercase tracking-[0.3em] text-white/50 mt-8 font-display">— {{ __('Sustainability Pledge') }}</p>
    </section>
@endsection

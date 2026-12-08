@extends('layouts.store')

@php
    $articles = [
        '1' => [
            'title' => __('The Art of Slow Distillation'),
            'date' => __('March 12, 2026'),
            'image' => 'https://i.pinimg.com/736x/d0/9d/b1/d09db174bf0ad9ab3bcd58600cb042db.jpg',
            'content' => __('In a fast-moving world, BARE BARTH chooses a different path: slow distillation. This method is not only about preserving quality but about honoring the processes of nature. We let time do its work, extracting essential oils drop by drop so that every fragile aroma molecule stays intact. The result is perfume with a depth, complexity and soul that modern industrial processes cannot imitate.')
        ],
        '2' => [
            'title' => __('Mineral Notes in Modern Perfumery'),
            'date' => __('February 28, 2026'),
            'image' => 'https://images.unsplash.com/photo-1615529182904-14819c35db37?q=80&w=2000&auto=format&fit=crop',
            'content' => __('Why are the scents of stone, earth and metal so captivating? Mineral notes feel cool and clean, yet deeply grounded. In modern perfumery they are often used to contrast sweet florals or warm woods, creating the illusion of a scent drawn from a harsh but beautiful landscape—a rocky shore or a snowy mountain. At BARE BARTH, we explore the boundary between nature and science through these mineral notes.'),
            'bridge' => __('One of the clearest expressions of this exploration is SALT GARDEN. Sea salt and lemon open with a cool, clean impression, then sage and rosemary evoke a rocky garden swept by the sea breeze. Ambrette and driftwood in the base keep everything warm on the skin, so the mineral side feels calming rather than sharp. For those who prefer a darker mineral character, DEEP CANOPY pairs mineral musk with cedarwood and vetiver, like a wet forest after the rain.'),
            'product' => 'SALT GARDEN',
            'product_label' => __('Minerals in a Bottle'),
            'cta' => ['label' => __('Explore the Mineral Collection'), 'family' => 'mineral'],
        ],
        '3' => [
            'title' => __('The Psychology of Scent Memory'),
            'date' => __('February 15, 2026'),
            'image' => 'https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?q=80&w=2000&auto=format&fit=crop',
            'content' => __('Smell is the sense most closely linked to the brain\'s centers of memory (the hippocampus) and emotion (the amygdala). That is why a particular scent can instantly carry us back in time—to a grandmother\'s house, a first embrace or an unforgettable holiday. Understanding the psychology of scent is key to composing perfume. We do not just create fragrances; we create memory anchors you will carry for a lifetime.'),
            'bridge' => __('The scents that most powerfully evoke memories are often the simplest: clean fabric, warm skin or flowers in a corner of the house. That is the inspiration behind WHITE CASHMERE. Pear and soft aldehydes open like freshly washed linen, jasmine and iris bring a familiar warmth, and cashmeran and white musk leave a trail that stays close to the skin. Wear it consistently at important moments and let it become a marker of your own memories.'),
            'product' => 'WHITE CASHMERE',
            'product_label' => __('A Scent to Remember'),
            'cta' => ['label' => __('Explore the Musk Collection'), 'family' => 'musk'],
        ],
        '4' => [
            'title' => __('The Rose, Reimagined'),
            'date' => __('March 5, 2026'),
            'image' => 'https://images.unsplash.com/photo-1501686962565-1350ab98237f?q=80&w=2000&auto=format&fit=crop',
            'content' => __('No flower appears more often in the history of perfume than the rose. From the scented oils of Persian nobility to the modern bottles on our dressing tables, the rose has always been at the heart of countless fragrances. Yet precisely because it is so familiar, the rose is often misunderstood as sweet, old-fashioned and "too feminine". At BARE BARTH, we want to present the rose from a different angle.'),
            'body' => [
                ['heading' => __('Thousands of petals for a drop of oil'), 'text' => __('It takes roughly three to five tonnes of rose petals to produce one kilogram of pure rose oil. The petals are hand-picked in the morning, before the sun evaporates their aromatic oils. The two most prized varieties are Rosa damascena, grown in the valleys of Bulgaria and Turkey, and Rosa centifolia from Grasse, France. This slow, delicate process makes natural rose one of the most expensive ingredients in perfumery.')],
                ['heading' => __('The two faces of the rose'), 'text' => __('Rose is extracted in two ways that produce different characters. Rose otto is obtained by steam distillation; it smells fresh, bright, slightly spicy, even a little lemony. Rose absolute is extracted with solvents, giving a denser, warmer, honeyed aroma. Perfumers choose between the two, or blend them, depending on the story they want to tell.')],
                ['heading' => __('A grounded rose'), 'text' => __('For us, the rose is most beautiful when it does not stand alone. We pair it with contrasting ingredients: fresh lychee and pink pepper in the opening, soft peony at the heart, then warm sandalwood and white musk as the foundation. The result is a rose that feels like dusk—soft, calm and a little mysterious—rather than just a bouquet.')],
                ['heading' => __('How to wear rose'), 'text' => __('Rose belongs to no single gender. Spray it on the pulse points of your wrists and neck, then let it develop on the skin without rubbing. In warm tropical air, rose blooms faster and sits closer to the skin. For the evening, layer it with something woody or amber for a deeper impression.')],
            ],
            'product' => 'ROSE DUSK',
            'cta' => ['label' => __('Explore the Floral Collection'), 'family' => 'floral'],
        ],
    ];
    $article = $articles[$id] ?? $articles['1'];
    $featuredProduct = isset($article['product'])
        ? \App\Models\Product::where('name', $article['product'])->first()
        : null;
@endphp

@section('title', $article['title'])

@section('content')
    <article class="max-w-3xl mx-auto py-12 md:py-20 px-5 sm:px-6">
        <a href="{{ route('journal') }}" class="text-[10px] uppercase tracking-widest font-bold text-gray-500 hover:text-black mb-8 inline-flex items-center gap-2 transition">
            <i class="fa-solid fa-arrow-left"></i> {{ __('Back to Journal') }}
        </a>

        <div class="text-center mb-10 md:mb-12" data-aos="fade-up">
            <p class="text-[10px] uppercase tracking-[0.3em] font-bold text-gray-500 mb-4">{{ $article['date'] }}</p>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold leading-tight mb-6 font-display">{{ $article['title'] }}</h1>
            <div class="w-16 h-1 bg-black mx-auto"></div>
        </div>

        <div class="rounded-xl overflow-hidden mb-10 md:mb-12" data-aos="zoom-in">
            <img src="{{ $article['image'] }}" alt="{{ $article['title'] }}" class="w-full max-h-[70vh] object-cover">
        </div>

        <div class="text-base text-gray-700 leading-loose sm:text-justify" data-aos="fade-up">
            <p class="mb-6 first-letter:text-5xl first-letter:font-bold first-letter:float-left first-letter:mr-2 first-letter:mt-1 first-letter:font-display">{{ $article['content'] }}</p>
            @isset($article['body'])
                @foreach($article['body'] as $section)
                    <h2 class="text-xl sm:text-2xl font-bold text-black font-display mt-10 mb-4 leading-snug">{{ $section['heading'] }}</h2>
                    <p class="mb-6">{{ $section['text'] }}</p>
                @endforeach
            @else
            @isset($article['bridge'])
                <p class="mb-6">{{ $article['bridge'] }}</p>
            @endisset
            <p class="mb-6">{{ __('We believe perfume is a living art. It changes over time, interacts with your skin chemistry and leaves a unique trail. That is why every bottle of BARE BARTH is designed not only to be enjoyed when sprayed, but to become part of your journey.') }}</p>
            <p>{{ __('Keep following our journal to explore the world of scent, the science behind perfume and the stories behind every drop of essence we create.') }}</p>
            @endisset
        </div>

        @if($featuredProduct || isset($article['cta']))
            <div class="mt-12 md:mt-16 bg-white/60 border border-black/10 rounded-xl p-5 sm:p-6 flex flex-col sm:flex-row items-center gap-5 sm:gap-6" data-aos="fade-up">
                @if($featuredProduct)
                    <a href="{{ route('product.detail', $featuredProduct->id) }}" class="product-stage rounded-lg w-32 h-40 shrink-0 flex items-center justify-center [&_svg]:w-24 [&_svg]:h-32">
                        @include('partials.bottle', ['theme' => $featuredProduct->theme, 'name' => $featuredProduct->name, 'number' => $featuredProduct->number])
                    </a>
                    <div class="flex-1 text-center sm:text-left">
                        <p class="text-[10px] uppercase tracking-[0.3em] font-bold text-gray-500 mb-2">{{ $article['product_label'] ?? __('From This Article') }}</p>
                        <h3 class="text-xl font-bold font-display mb-1">{{ $featuredProduct->name }}</h3>
                        @if($featuredProduct->hasNotes())
                            <p class="text-xs text-gray-600 mb-2">{{ collect([$featuredProduct->top_notes, $featuredProduct->heart_notes, $featuredProduct->base_notes])->filter()->implode(' · ') }}</p>
                        @endif
                        <p class="text-sm font-bold mb-4">Rp {{ number_format($featuredProduct->price, 0, ',', '.') }}</p>
                        <div class="flex flex-wrap justify-center sm:justify-start gap-3">
                            <a href="{{ route('product.detail', $featuredProduct->id) }}" class="bg-black text-white px-5 py-3 text-[10px] uppercase tracking-widest font-bold hover:bg-gray-800 transition">{{ __('View Product') }}</a>
                            @isset($article['cta'])
                                <a href="{{ route('shop', ['family' => [$article['cta']['family']]]) }}" class="border border-black px-5 py-3 text-[10px] uppercase tracking-widest font-bold hover:bg-black hover:text-white transition">{{ $article['cta']['label'] }}</a>
                            @endisset
                        </div>
                    </div>
                @else
                    <a href="{{ route('shop', ['family' => [$article['cta']['family']]]) }}" class="mx-auto border border-black px-5 py-3 text-[10px] uppercase tracking-widest font-bold hover:bg-black hover:text-white transition">{{ $article['cta']['label'] }}</a>
                @endif
            </div>
        @endif

        <div class="border-t border-black/10 mt-12 md:mt-16 pt-8 flex flex-col sm:flex-row gap-4 justify-between items-center">
            <p class="text-xs text-gray-500 font-bold uppercase tracking-widest">{{ __('Share this article') }}</p>
            <div class="flex gap-3">
                <a href="#" aria-label="Twitter" class="w-10 h-10 border border-black rounded-full flex items-center justify-center hover:bg-black hover:text-white transition"><i class="fa-brands fa-twitter"></i></a>
                <a href="#" aria-label="Instagram" class="w-10 h-10 border border-black rounded-full flex items-center justify-center hover:bg-black hover:text-white transition"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" aria-label="Facebook" class="w-10 h-10 border border-black rounded-full flex items-center justify-center hover:bg-black hover:text-white transition"><i class="fa-brands fa-facebook-f"></i></a>
            </div>
        </div>
    </article>
@endsection

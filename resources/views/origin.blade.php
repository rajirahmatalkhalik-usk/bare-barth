@extends('layouts.store')

@section('title', 'Origin')
@section('body-class', 'bg-[#E8EAE3] text-[#1A1A1A]')

@php
    $origins = [
        ['01. Grasse, France', 'The Floral Heart', 'https://i.pinimg.com/1200x/62/c9/d2/62c9d27e07b5e67c8d7a8eecbb354176.jpg', 'Dikenal sebagai ibu kota parfum dunia. Kami bekerja sama dengan perkebunan keluarga di dataran tinggi Grasse untuk memanen bunga mawar dan melati pada fajar.'],
        ['02. Sulawesi, Indonesia', 'The Woody Base', 'https://i.pinimg.com/1200x/12/96/12/12961246526d02aeee784811b331ac3d.jpg', 'Di kedalaman hutan hujan tropis, kami menemukan Vetiver dan Cendana dengan kualitas terbaik. Akar-akar ini dipanen secara berkelanjutan.'],
        ['03. Madagascar', 'The Vanilla Island', 'https://i.pinimg.com/736x/b6/43/7a/b6437a15ae15cca4f64580fd4de3a1d5.jpg', 'Pulau terisolasi yang menjadi rumah bagi Vanilla planifolia dan Cengkih. Iklim mikro yang unik menghasilkan vanila dengan profil aroma yang lebih kaya.'],
        ['04. Tuscany, Italy', 'The Citrus Grove', 'https://i.pinimg.com/1200x/38/c4/37/38c437b95c42c351c9d3b64a4456f6fe.jpg', 'Perbukitan Tuscany yang cerah memberikan jeruk bergamot dan lemon dengan kualitas terbaik. Dipanen di pagi hari untuk menangkap kesegaran sitrus.'],
        ['05. Tamil Nadu, India', 'The Sacred Woods', 'https://i.pinimg.com/736x/30/b1/85/30b18583eff2aebc78fb84b58d08a4f9.jpg', 'Sumber dari kayu cendana (Sandalwood) paling suci di dunia. Dipanen dengan ritual tradisional setelah pohon berusia puluhan tahun.'],
        ['06. Atlas Mountains, Morocco', 'The Resin & Spice', 'https://i.pinimg.com/1200x/7a/3a/0e/7a3a0eac0197aecc5fa9a3a4220d0579.jpg', 'Di kaki pegunungan Atlas, kami memanen Labdanum dan Myrrh. Resin-resin ini memberikan aroma balsamic yang hangat dan oriental.'],
        ['07. Sri Lanka', 'The Spice Island', 'https://i.pinimg.com/1200x/97/d2/71/97d271548ecc8d0750d5cf53160e6f9c.jpg', 'Dikenal sebagai penghasil kayu manis (Cinnamon) terbaik. Kami menggunakan kulit kayu manis asli Ceylon yang memiliki aroma manis dan halus.'],
        ['08. Nile Delta, Egypt', 'The Ancient Floral', 'https://i.pinimg.com/736x/7a/e0/54/7ae054d59b22834044e42b587c99f23c.jpg', 'Lembah Sungai Nil telah menjadi sumber bunga Jasmine dan Lotus selama ribuan tahun. Dipanen pada malam hari saat aromanya paling kuat.'],
        ['09. Amazon, Brazil', 'The Green Heart', 'https://i.pinimg.com/736x/ff/50/aa/ff50aaf8b673e14764dbfd402a58e36a.jpg', 'Hutan hujan Amazon adalah paru-paru dunia dan sumber dari berbagai macam bahan baku eksotis. Kami memanfaatkan kayu Rosewood dan biji Tonka.'],
        ['10. Tasmania, Australia', 'The Clean Air', 'https://i.pinimg.com/1200x/9f/c1/39/9fc139aa6396d4a063eccdc66c7f2882.jpg', 'Udara yang bersih dan tanah yang kaya di Tasmania menghasilkan Lavender dan Boronia dengan kualitas luar biasa.'],
    ];
@endphp

@section('content')
    <section class="relative h-[55svh] md:h-[70vh] min-h-[360px] w-full overflow-hidden flex items-end pb-12 md:pb-16">
        <img src="https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?q=80&w=2000&auto=format&fit=crop" alt="Botanical Origins" class="absolute inset-0 w-full h-full object-cover mix-blend-multiply opacity-60 bg-earth">
        <div class="absolute inset-0 bg-gradient-to-t from-[#E8EAE3] via-[#E8EAE3]/20 to-transparent"></div>
        <div class="relative z-10 w-full text-center px-4" data-aos="fade-up">
            <p class="text-[10px] sm:text-xs tracking-[0.3em] uppercase font-bold text-black/60 mb-4 reveal-letter" style="animation-delay: 0.2s;">From The Earth</p>
            <h1 id="origin-title" class="text-5xl sm:text-7xl md:text-8xl font-extrabold text-[#1A1A1A] uppercase tracking-tighter drop-shadow-md font-display">ORIGIN</h1>
        </div>
    </section>

    <section class="max-w-4xl mx-auto px-6 py-16 md:py-24 text-center">
        <h2 class="text-xl sm:text-2xl md:text-4xl font-light italic leading-relaxed text-black/80 mb-8 font-display" data-aos="fade-up">"Rooted in the earth, distilled with patience."</h2>
        <p class="text-sm md:text-base text-gray-700 leading-loose text-left sm:text-justify" data-aos="fade-up" data-aos-delay="200">
            Kami tidak sekadar menciptakan parfum; kami memanen alam. Setiap botol BARE BARTH dimulai dari perjalanan ke pelosok dunia, bekerja sama dengan para petani dan penyuling lokal untuk mendapatkan bahan baku paling murni.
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
        <h3 class="text-xl sm:text-2xl md:text-4xl font-light italic text-white max-w-4xl mx-auto leading-relaxed font-display" data-aos="zoom-in">"We don't just take from the earth. We listen to it, respect it, and preserve it for generations to come."</h3>
        <p class="text-[10px] uppercase tracking-[0.3em] text-white/50 mt-8 font-display">— Sustainability Pledge</p>
    </section>
@endsection

@extends('layouts.store')

@section('title', 'Ritual')
@section('body-class', 'bg-[#1A1A1A] text-[#DDE0D8]')

@php
    $steps = [
        ['fa-location-dot', '1. Pulse Points', 'Semprotkan pada titik-titik nadi Anda: pergelangan tangan, leher, belakang telinga, dan lipatan siku. Di area ini, pembuluh darah berada dekat dengan permukaan kulit dan memancarkan panas alami yang membantu menyebarkan aroma secara optimal.'],
        ['fa-spa', '2. Moisturized Skin', 'Kulit yang lembap menahan aroma jauh lebih lama daripada kulit kering. Sebelum menyemprotkan parfum, gunakan pelembap tanpa pewarna atau oleskan sedikit petroleum jelly pada area yang akan disemprot.'],
        ['fa-wand-magic-sparkles', '3. Spray from a Distance', 'Jaga jarak sekitar 15-20 cm dari kulit saat menyemprotkan. Semprotkan secara merata. Untuk aroma yang lebih lembut, Anda bisa menyemprotkannya ke udara lalu berjalan melewati kabut parfum tersebut.'],
    ];
    $taboos = [
        ['Jangan Digosok (Do Not Rub)', 'Ini adalah kesalahan paling umum. Menggosok pergelangan tangan setelah menyemprotkan parfum akan "memecah" molekul parfum dan mempercepat penguapan top notes. Biarkan parfum meresap dan mengering dengan sendirinya.'],
        ['Jangan Disemprotkan ke Pakaian Berbahan Sutra', 'Kandungan alkohol dalam parfum dapat merusak serat kain yang halus dan meninggalkan noda kuning permanen. Jika ingin aroma menempel di pakaian, semprotkan pada lapisan dalam atau bagian kain yang tidak terlihat.'],
        ['Jangan Menyimpan di Kamar Mandi', 'Perubahan suhu dan kelembapan yang ekstrem di kamar mandi dapat merusak struktur kimia parfum. Simpan botol di tempat yang sejuk, kering, dan jauh dari sinar matahari langsung (seperti di dalam kotaknya).'],
        ['Jangan Menggunakan Terlalu Banyak', 'Hidung manusia cepat beradaptasi dengan bau. Anda mungkin tidak menyadari sudah menggunakan terlalu banyak parfum. Cukup 2-3 semprotan sudah lebih dari cukup untuk menemani aktivitas harian Anda.'],
    ];
@endphp

@section('content')
    <section class="relative h-[50svh] md:h-[60vh] min-h-[320px] w-full overflow-hidden flex items-center justify-center">
        <img src="https://i.pinimg.com/1200x/73/59/f2/7359f2e4708ba69a6765073ee94ee815.jpg" alt="Ritual" class="absolute inset-0 w-full h-full object-cover opacity-30 grayscale">
        <div class="relative z-10 text-center px-4" data-aos="fade-up">
            <p class="text-[10px] sm:text-xs tracking-[0.3em] uppercase font-bold text-white/50 mb-4">The Daily Practice</p>
            <h1 id="ritual-title" class="text-5xl sm:text-7xl md:text-8xl font-extrabold text-[#DDE0D8] uppercase tracking-tighter drop-shadow-xl font-display">RITUAL</h1>
        </div>
    </section>

    <section class="max-w-4xl mx-auto px-6 py-16 md:py-24 text-center">
        <h2 class="text-xl sm:text-2xl md:text-4xl font-light italic leading-relaxed text-white/90 mb-8 font-display" data-aos="fade-up">"Applying fragrance is not a step, it is a mindful pause."</h2>
        <p class="text-sm md:text-base text-gray-400 leading-loose text-left sm:text-justify md:columns-2 gap-10" data-aos="fade-up" data-aos-delay="200">
            Parfum bukanlah sekadar aksesori, melainkan sebuah atmosfer. Cara Anda mengaplikasikannya akan menentukan seberapa lama aroma tersebut bertahan dan bagaimana ia berinteraksi dengan kimia tubuh Anda. Untuk mendapatkan hasil maksimal dari komposisi BARE BARTH, ikuti panduan ritual di bawah ini.
        </p>
    </section>

    <section class="max-w-[1400px] mx-auto px-4 sm:px-6 md:px-12 pb-16 md:pb-24">
        <h3 class="text-xl sm:text-2xl md:text-3xl font-bold uppercase mb-8 md:mb-12 border-b border-white/20 pb-4 text-white font-display" data-aos="fade-right">The Art of Application</h3>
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
        <h3 class="text-xl sm:text-2xl md:text-3xl font-bold uppercase mb-8 md:mb-12 border-b border-white/20 pb-4 text-white font-display" data-aos="fade-right">The Taboos</h3>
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
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-[#1A1A1A] uppercase mb-8 font-display" data-aos="fade-up">Begin Your Ritual</h2>
        <a href="{{ route('home') }}#shop" class="inline-block bg-black text-white px-10 py-4 text-[10px] uppercase tracking-[0.2em] font-bold hover:bg-stone-800 transition" data-aos="fade-up" data-aos-delay="200">Choose Your Scent</a>
    </section>
@endsection

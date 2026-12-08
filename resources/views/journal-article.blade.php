@extends('layouts.store')

@php
    $articles = [
        '1' => [
            'title' => 'The Art of Slow Distillation',
            'date' => 'March 12, 2026',
            'image' => 'https://i.pinimg.com/736x/d0/9d/b1/d09db174bf0ad9ab3bcd58600cb042db.jpg',
            'content' => 'Dalam dunia yang bergerak cepat, BARE BARTH memilih jalan yang berbeda: penyulingan lambat. Metode ini bukan hanya tentang mempertahankan kualitas, tetapi juga menghormati proses alam. Kami membiarkan waktu bekerja, mengekstraksi minyak esensial setetes demi setetes, memastikan bahwa setiap molekul aroma yang rapuh tetap utuh. Hasilnya adalah parfum yang memiliki kedalaman, kompleksitas, dan jiwa yang tidak bisa ditiru oleh proses industri modern.'
        ],
        '2' => [
            'title' => 'Mineral Notes in Modern Perfumery',
            'date' => 'February 28, 2026',
            'image' => 'https://images.unsplash.com/photo-1615529182904-14819c35db37?q=80&w=2000&auto=format&fit=crop',
            'content' => 'Mengapa aroma batu, tanah, dan logam begitu memikat? Catatan mineral menghadirkan nuansa yang dingin, bersih, namun sangat membumi. Dalam parfum modern, mineral notes sering digunakan untuk memberikan kontras dengan aroma bunga yang manis atau kayu yang hangat. Ini menciptakan ilusi aroma yang seolah-olah berasal dari lanskap yang keras namun indah—seperti pantai berbatu atau pegunungan bersalju. Di BARE BARTH, kami mengeksplorasi batas antara alam dan sains melalui catatan mineral ini.',
            'bridge' => 'Salah satu wujud paling jelas dari eksplorasi ini adalah SALT GARDEN. Garam laut dan lemon membuka aroma dengan kesan dingin dan bersih, lalu sage serta rosemary menghadirkan nuansa taman berbatu yang tersapu angin laut. Ambrette dan driftwood di bagian dasar menjaga semuanya tetap hangat di kulit, sehingga sisi mineralnya terasa menenangkan, bukan tajam. Bagi yang menyukai mineral dengan karakter lebih gelap, DEEP CANOPY memadukan musk mineral dengan cedarwood dan vetiver, seperti aroma hutan basah setelah hujan.',
            'product' => 'SALT GARDEN',
            'product_label' => 'Mineral dalam Botol',
            'cta' => ['label' => 'Jelajahi Koleksi Mineral', 'family' => 'mineral'],
        ],
        '3' => [
            'title' => 'The Psychology of Scent Memory',
            'date' => 'February 15, 2026',
            'image' => 'https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?q=80&w=2000&auto=format&fit=crop',
            'content' => 'Bau adalah indera yang paling dekat dengan pusat memori di otak (hippocampus) dan emosi (amygdala). Inilah mengapa mencium aroma tertentu bisa langsung membawa kita kembali ke masa lalu—ke rumah nenek, ke pelukan pertama, atau ke liburan yang tak terlupakan. Memahami psikologi aroma adalah kunci dalam meracik parfum. Kami tidak hanya menciptakan wewangian; kami menciptakan jangkar memori yang akan Anda bawa seumur hidup.',
            'bridge' => 'Aroma yang paling kuat membangkitkan kenangan sering kali justru yang paling sederhana: wangi kain bersih, kulit yang hangat, atau bunga di sudut rumah. Itulah inspirasi di balik WHITE CASHMERE. Pir dan aldehyde yang lembut membuka aroma seperti linen yang baru dicuci, melati dan iris menghadirkan kehangatan yang akrab, lalu cashmeran dan white musk meninggalkan jejak yang menempel dekat di kulit. Kenakan secara konsisten pada momen-momen penting, dan biarkan aroma ini menjadi penanda kenangan Anda sendiri.',
            'product' => 'WHITE CASHMERE',
            'product_label' => 'Aroma untuk Dikenang',
            'cta' => ['label' => 'Jelajahi Koleksi Musk', 'family' => 'musk'],
        ],
        '4' => [
            'title' => 'The Rose, Reimagined',
            'date' => 'March 5, 2026',
            'image' => 'https://images.unsplash.com/photo-1501686962565-1350ab98237f?q=80&w=2000&auto=format&fit=crop',
            'content' => 'Tidak ada bunga yang lebih sering hadir dalam sejarah parfum selain mawar. Dari minyak wangi para bangsawan Persia hingga botol-botol modern di meja rias, mawar selalu menjadi jantung dari begitu banyak wewangian. Namun justru karena begitu akrab, mawar sering disalahpahami sebagai aroma yang manis, kuno, dan "terlalu feminin". Di BARE BARTH, kami ingin menghadirkan mawar dari sudut yang berbeda.',
            'body' => [
                ['heading' => 'Ribuan kelopak untuk setetes minyak', 'text' => 'Dibutuhkan sekitar tiga hingga lima ton kelopak mawar untuk menghasilkan satu kilogram minyak mawar murni. Kelopak dipetik dengan tangan pada pagi hari, sebelum matahari menguapkan minyak aromatiknya. Dua varietas paling dihargai adalah Rosa damascena, yang tumbuh di lembah-lembah Bulgaria dan Turki, serta Rosa centifolia dari Grasse, Prancis. Proses yang lambat dan rapuh inilah yang membuat mawar alami menjadi salah satu bahan termahal di dunia parfum.'],
                ['heading' => 'Dua wajah mawar', 'text' => 'Mawar diekstraksi dengan dua cara yang menghasilkan karakter berbeda. Rose otto diperoleh melalui penyulingan uap. Aromanya segar, terang, sedikit pedas, bahkan ada sentuhan lemon. Rose absolute diekstraksi dengan pelarut, menghasilkan aroma yang lebih pekat, hangat, dan bernuansa madu. Perfumer memilih di antara keduanya, atau memadukannya, tergantung pada cerita yang ingin disampaikan.'],
                ['heading' => 'Mawar yang membumi', 'text' => 'Bagi kami, mawar paling indah ketika ia tidak berdiri sendiri. Kami memasangkannya dengan bahan yang memberi kontras: kesegaran lychee dan pink pepper di bagian pembuka, peony yang lembut di jantung aroma, lalu sandalwood dan white musk yang hangat sebagai fondasi. Hasilnya adalah mawar yang terasa seperti senja—lembut, tenang, dan sedikit misterius—bukan sekadar buket bunga.'],
                ['heading' => 'Cara mengenakan mawar', 'text' => 'Mawar bukan milik satu gender. Semprotkan di titik nadi pada pergelangan tangan dan leher, lalu biarkan ia berkembang di kulit tanpa digosok. Pada udara tropis yang hangat, aroma mawar akan mekar lebih cepat dan terasa lebih dekat dengan kulit. Untuk malam hari, pasangkan dengan lapisan woody atau amber untuk kesan yang lebih dalam.'],
            ],
            'product' => 'ROSE DUSK',
            'cta' => ['label' => 'Jelajahi Koleksi Floral', 'family' => 'floral'],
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
            <i class="fa-solid fa-arrow-left"></i> Back to Journal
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
            <p class="mb-6">Kami percaya bahwa parfum adalah seni yang hidup. Ia berubah seiring waktu, berinteraksi dengan kimia kulit Anda, dan menciptakan jejak yang unik. Itulah mengapa setiap botol BARE BARTH dirancang bukan hanya untuk dinikmati saat disemprotkan, tetapi untuk menjadi bagian dari perjalanan Anda.</p>
            <p>Terus ikuti jurnal kami untuk menjelajahi lebih dalam dunia aroma, sains di balik parfum, dan kisah-kisah di balik setiap tetes esensi yang kami ciptakan.</p>
            @endisset
        </div>

        @if($featuredProduct || isset($article['cta']))
            <div class="mt-12 md:mt-16 bg-white/60 border border-black/10 rounded-xl p-5 sm:p-6 flex flex-col sm:flex-row items-center gap-5 sm:gap-6" data-aos="fade-up">
                @if($featuredProduct)
                    <a href="{{ route('product.detail', $featuredProduct->id) }}" class="product-stage rounded-lg w-32 h-40 shrink-0 flex items-center justify-center [&_svg]:w-24 [&_svg]:h-32">
                        @include('partials.bottle', ['theme' => $featuredProduct->theme, 'name' => $featuredProduct->name, 'number' => $featuredProduct->number])
                    </a>
                    <div class="flex-1 text-center sm:text-left">
                        <p class="text-[10px] uppercase tracking-[0.3em] font-bold text-gray-500 mb-2">{{ $article['product_label'] ?? 'Dari Artikel Ini' }}</p>
                        <h3 class="text-xl font-bold font-display mb-1">{{ $featuredProduct->name }}</h3>
                        @if($featuredProduct->hasNotes())
                            <p class="text-xs text-gray-600 mb-2">{{ collect([$featuredProduct->top_notes, $featuredProduct->heart_notes, $featuredProduct->base_notes])->filter()->implode(' · ') }}</p>
                        @endif
                        <p class="text-sm font-bold mb-4">Rp {{ number_format($featuredProduct->price, 0, ',', '.') }}</p>
                        <div class="flex flex-wrap justify-center sm:justify-start gap-3">
                            <a href="{{ route('product.detail', $featuredProduct->id) }}" class="bg-black text-white px-5 py-3 text-[10px] uppercase tracking-widest font-bold hover:bg-gray-800 transition">Lihat Produk</a>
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
            <p class="text-xs text-gray-500 font-bold uppercase tracking-widest">Share this article</p>
            <div class="flex gap-3">
                <a href="#" aria-label="Twitter" class="w-10 h-10 border border-black rounded-full flex items-center justify-center hover:bg-black hover:text-white transition"><i class="fa-brands fa-twitter"></i></a>
                <a href="#" aria-label="Instagram" class="w-10 h-10 border border-black rounded-full flex items-center justify-center hover:bg-black hover:text-white transition"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" aria-label="Facebook" class="w-10 h-10 border border-black rounded-full flex items-center justify-center hover:bg-black hover:text-white transition"><i class="fa-brands fa-facebook-f"></i></a>
            </div>
        </div>
    </article>
@endsection

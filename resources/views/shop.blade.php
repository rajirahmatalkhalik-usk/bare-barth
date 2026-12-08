@extends('layouts.store')

@section('title', __('Shop'))

@push('head')
    <style>
        #typewriter-text::after { content: "|"; animation: blink 0.7s infinite; margin-left: 5px; font-weight: 300; }
        @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }
    </style>
@endpush

@php
    $sortOptions = [
        'featured' => __('Recommended'), 'bestseller' => __('Best Selling'), 'newest' => __('Newest'),
        'price_asc' => __('Price: Low to High'), 'price_desc' => __('Price: High to Low'), 'rating' => __('Top Rated'),
    ];
    $priceRanges = [
        ['label' => __('Under Rp 1M'), 'min' => null, 'max' => 999999],
        ['label' => __('Rp 1M – 1.5M'), 'min' => 1000000, 'max' => 1500000],
        ['label' => __('Over Rp 1.5M'), 'min' => 1500001, 'max' => null],
    ];
    // Hapus satu filter dari query string untuk tombol "x" pada chip
    $without = function (string $key, $value = null) {
        $query = request()->except(['page', $key]);
        if ($value !== null && $key === 'family') {
            $query['family'] = array_values(array_diff(request('family', []), [$value]));
        }
        if ($key === 'price') unset($query['min'], $query['max']);
        return route('shop', $query);
    };
@endphp

@section('content')
    <header class="max-w-[1800px] mx-auto px-4 sm:px-6 md:px-12 pt-12 pb-8 md:pt-20 md:pb-12 text-center">
        <h1 id="typewriter-text" class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tighter uppercase min-h-[48px] md:min-h-[60px] font-display"></h1>
        <p class="text-xs text-black/60 tracking-wider uppercase mt-4">{{ __('Explore our full botanical collection') }}</p>

        <form action="{{ route('shop') }}" method="GET" class="max-w-xl mx-auto mt-8 flex items-center border-b border-black/30 focus-within:border-black transition">
            @foreach(request()->except(['q', 'page']) as $key => $value)
                @if(is_array($value))
                    @foreach($value as $v)<input type="hidden" name="{{ $key }}[]" value="{{ $v }}">@endforeach
                @else
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endif
            @endforeach
            <i class="fa-solid fa-magnifying-glass text-black/40 text-sm"></i>
            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('Search perfume names or notes (e.g. vanilla, cedar)...') }}" class="flex-1 bg-transparent px-3 py-3 text-base sm:text-sm focus:outline-none placeholder:text-black/40">
            <button type="submit" class="text-[10px] uppercase tracking-widest font-bold px-2 py-2 hover:opacity-60">{{ __('Search') }}</button>
        </form>
    </header>

    <section class="max-w-[1800px] mx-auto px-4 sm:px-6 md:px-12 pb-20 md:pb-24">
        {{-- TOOLBAR --}}
        <div class="flex flex-wrap items-center justify-between gap-3 border-y border-black/10 py-3 mb-6">
            <button type="button" onclick="toggleFilters(true)" class="inline-flex items-center gap-2 text-[10px] uppercase tracking-widest font-bold border border-black px-4 py-2.5 hover:bg-black hover:text-white transition">
                <i class="fa-solid fa-sliders"></i> {{ __('Filter') }}
                @if($activeFilterCount)<span class="bg-black text-white rounded-full w-5 h-5 flex items-center justify-center text-[9px]">{{ $activeFilterCount }}</span>@endif
            </button>

            <p class="order-3 sm:order-none w-full sm:w-auto text-xs text-black/50">{{ trans_choice(':count product|:count products', $products->total()) }}</p>

            <form action="{{ route('shop') }}" method="GET" class="flex items-center gap-2">
                @foreach(request()->except(['sort', 'page']) as $key => $value)
                    @if(is_array($value))
                        @foreach($value as $v)<input type="hidden" name="{{ $key }}[]" value="{{ $v }}">@endforeach
                    @else
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endif
                @endforeach
                <label for="sort" class="text-[10px] uppercase tracking-widest text-black/50 hidden sm:block">{{ __('Sort by') }}</label>
                <select id="sort" name="sort" onchange="this.form.submit()" class="bg-transparent border border-black/20 rounded px-3 py-2 text-xs font-semibold focus:outline-none focus:border-black">
                    @foreach($sortOptions as $value => $label)
                        <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        {{-- CHIP FILTER AKTIF --}}
        @if($activeFilterCount || filled($filters['q'] ?? null))
            <div class="flex flex-wrap items-center gap-2 mb-8">
                @if(filled($filters['q'] ?? null))
                    <a href="{{ $without('q') }}" class="inline-flex items-center gap-2 bg-black text-white text-[10px] uppercase tracking-widest font-bold px-3 py-1.5 rounded-full">"{{ $filters['q'] }}" <i class="fa-solid fa-xmark"></i></a>
                @endif
                @foreach($selectedFamilies as $family)
                    <a href="{{ $without('family', $family) }}" class="inline-flex items-center gap-2 bg-black text-white text-[10px] uppercase tracking-widest font-bold px-3 py-1.5 rounded-full">{{ __(\App\Models\Product::FAMILIES[$family]) }} <i class="fa-solid fa-xmark"></i></a>
                @endforeach
                @if(filled($filters['gender'] ?? null))
                    <a href="{{ $without('gender') }}" class="inline-flex items-center gap-2 bg-black text-white text-[10px] uppercase tracking-widest font-bold px-3 py-1.5 rounded-full">{{ __($filters['gender']) }} <i class="fa-solid fa-xmark"></i></a>
                @endif
                @if(isset($filters['min']) || isset($filters['max']))
                    <a href="{{ $without('price') }}" class="inline-flex items-center gap-2 bg-black text-white text-[10px] uppercase tracking-widest font-bold px-3 py-1.5 rounded-full">
                        Rp {{ number_format($filters['min'] ?? 0, 0, ',', '.') }} – {{ isset($filters['max']) ? 'Rp ' . number_format($filters['max'], 0, ',', '.') : '∞' }} <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
                @if($filters['in_stock'] ?? false)
                    <a href="{{ $without('in_stock') }}" class="inline-flex items-center gap-2 bg-black text-white text-[10px] uppercase tracking-widest font-bold px-3 py-1.5 rounded-full">{{ __('In stock') }} <i class="fa-solid fa-xmark"></i></a>
                @endif
                <a href="{{ route('shop') }}" class="text-[10px] uppercase tracking-widest font-bold text-black/50 hover:text-black underline underline-offset-4 ml-1">{{ __('Clear all') }}</a>
            </div>
        @endif

        {{-- GRID PRODUK --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-14 lg:gap-x-12">
            @forelse($products as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <div class="col-span-full text-center py-16">
                    <i class="fa-solid fa-wind text-4xl text-black/15 mb-4"></i>
                    <p class="text-lg font-bold font-display uppercase">{{ __('No matching perfumes') }}</p>
                    <p class="text-sm text-black/50 mt-2 mb-6">{{ __('Try a different keyword or remove some filters.') }}</p>
                    <a href="{{ route('shop') }}" class="inline-block border border-black px-6 py-2.5 text-[10px] uppercase tracking-widest font-bold hover:bg-black hover:text-white transition">{{ __('View All Products') }}</a>
                </div>
            @endforelse
        </div>

        {{-- PAGINATION --}}
        @if($products->hasPages())
            <nav class="flex items-center justify-center gap-2 mt-16" aria-label="{{ __('Pagination') }}">
                @if($products->onFirstPage())
                    <span class="w-10 h-10 flex items-center justify-center border border-black/10 text-black/20"><i class="fa-solid fa-chevron-left text-xs"></i></span>
                @else
                    <a href="{{ $products->previousPageUrl() }}" class="w-10 h-10 flex items-center justify-center border border-black hover:bg-black hover:text-white transition" aria-label="{{ __('Previous') }}"><i class="fa-solid fa-chevron-left text-xs"></i></a>
                @endif
                @foreach($products->getUrlRange(max(1, $products->currentPage() - 2), min($products->lastPage(), $products->currentPage() + 2)) as $page => $url)
                    <a href="{{ $url }}" class="w-10 h-10 flex items-center justify-center text-xs font-bold font-display {{ $page === $products->currentPage() ? 'bg-black text-white' : 'border border-black/20 hover:border-black' }}">{{ $page }}</a>
                @endforeach
                @if($products->hasMorePages())
                    <a href="{{ $products->nextPageUrl() }}" class="w-10 h-10 flex items-center justify-center border border-black hover:bg-black hover:text-white transition" aria-label="{{ __('Next') }}"><i class="fa-solid fa-chevron-right text-xs"></i></a>
                @else
                    <span class="w-10 h-10 flex items-center justify-center border border-black/10 text-black/20"><i class="fa-solid fa-chevron-right text-xs"></i></span>
                @endif
            </nav>
        @endif
    </section>

    {{-- PANEL FILTER --}}
    <div id="filter-drawer" class="fixed inset-0 z-[60] pointer-events-none">
        <div id="filter-backdrop" onclick="toggleFilters(false)" class="absolute inset-0 bg-black/50 opacity-0 transition-opacity duration-300"></div>
        <form id="filter-panel" action="{{ route('shop') }}" method="GET" class="absolute top-0 left-0 h-full w-full sm:max-w-sm bg-[#DDE0D8] shadow-2xl flex flex-col -translate-x-full transition-transform duration-300">
            @if(filled($filters['q'] ?? null))<input type="hidden" name="q" value="{{ $filters['q'] }}">@endif
            <input type="hidden" name="sort" value="{{ $sort }}">

            <div class="h-16 px-5 sm:px-6 flex items-center justify-between border-b border-black/10 shrink-0">
                <h3 class="font-display font-bold tracking-widest">{{ __('FILTER') }}</h3>
                <button type="button" onclick="toggleFilters(false)" aria-label="{{ __('Close filters') }}" class="w-10 h-10 -mr-2 flex items-center justify-center text-lg hover:opacity-50"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <div class="flex-1 overflow-y-auto px-5 sm:px-6 py-6 space-y-8">
                <fieldset>
                    <legend class="text-[10px] font-bold uppercase tracking-[0.25em] text-black/50 mb-3">{{ __('Scent Family') }}</legend>
                    <div class="flex flex-wrap gap-2">
                        @foreach(\App\Models\Product::FAMILIES as $key => $label)
                            <label class="cursor-pointer">
                                <input type="checkbox" name="family[]" value="{{ $key }}" class="peer sr-only" @checked(in_array($key, $selectedFamilies))>
                                <span class="inline-block border border-black/30 px-3 py-2 text-[10px] uppercase tracking-widest font-bold peer-checked:bg-black peer-checked:text-white peer-checked:border-black transition">{{ __($label) }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <fieldset>
                    <legend class="text-[10px] font-bold uppercase tracking-[0.25em] text-black/50 mb-3">{{ __('For') }}</legend>
                    <div class="grid grid-cols-4 gap-2">
                        @foreach(['' => __('All'), 'Male' => __('Male'), 'Female' => __('Female'), 'Unisex' => __('Unisex')] as $value => $label)
                            <label class="cursor-pointer">
                                <input type="radio" name="gender" value="{{ $value }}" class="peer sr-only" @checked(($filters['gender'] ?? '') === $value)>
                                <span class="block text-center border border-black/30 py-2 text-[10px] uppercase tracking-widest font-bold peer-checked:bg-black peer-checked:text-white peer-checked:border-black transition">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <fieldset>
                    <legend class="text-[10px] font-bold uppercase tracking-[0.25em] text-black/50 mb-3">{{ __('Price') }}</legend>
                    <div class="space-y-2 mb-4">
                        @foreach($priceRanges as $range)
                            <button type="button" onclick="setPrice({{ $range['min'] ?? 'null' }}, {{ $range['max'] ?? 'null' }})" class="w-full text-left text-sm px-3 py-2 border border-black/15 hover:border-black transition">{{ $range['label'] }}</button>
                        @endforeach
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="block">
                            <span class="text-[10px] uppercase tracking-widest text-black/50">Min (Rp)</span>
                            <input type="number" min="0" step="50000" name="min" id="price-min" value="{{ $filters['min'] ?? '' }}" class="w-full bg-transparent border-b border-black/30 py-2 text-base sm:text-sm focus:outline-none focus:border-black">
                        </label>
                        <label class="block">
                            <span class="text-[10px] uppercase tracking-widest text-black/50">Max (Rp)</span>
                            <input type="number" min="0" step="50000" name="max" id="price-max" value="{{ $filters['max'] ?? '' }}" class="w-full bg-transparent border-b border-black/30 py-2 text-base sm:text-sm focus:outline-none focus:border-black">
                        </label>
                    </div>
                </fieldset>

                <label class="flex items-center justify-between gap-4 cursor-pointer">
                    <span class="text-sm font-semibold">{{ __('In stock only') }}</span>
                    <input type="checkbox" name="in_stock" value="1" class="w-5 h-5 accent-black" @checked($filters['in_stock'] ?? false)>
                </label>
            </div>

            <div class="p-5 sm:p-6 border-t border-black/10 grid grid-cols-2 gap-3 shrink-0">
                <a href="{{ route('shop', array_filter(['q' => $filters['q'] ?? null, 'sort' => $sort])) }}" class="text-center border border-black py-3 text-[10px] uppercase tracking-widest font-bold hover:bg-black/5 transition">{{ __('Reset') }}</a>
                <button type="submit" class="bg-black text-white py-3 text-[10px] uppercase tracking-widest font-bold hover:bg-stone-800 transition">{{ __('Apply') }}</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function toggleFilters(open) {
            document.getElementById('filter-drawer').classList.toggle('pointer-events-none', !open);
            document.getElementById('filter-panel').classList.toggle('-translate-x-full', !open);
            document.getElementById('filter-backdrop').classList.toggle('opacity-0', !open);
            document.body.classList.toggle('overflow-hidden', open);
        }
        function setPrice(min, max) {
            document.getElementById('price-min').value = min ?? '';
            document.getElementById('price-max').value = max ?? '';
        }
        // Jangan kirim field kosong supaya URL tetap rapi
        document.getElementById('filter-panel').addEventListener('submit', function () {
            this.querySelectorAll('input').forEach(input => {
                if ((input.type === 'number' || input.type === 'radio' && input.checked) && input.value === '') input.disabled = true;
            });
        });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') toggleFilters(false); });
    </script>
@endpush

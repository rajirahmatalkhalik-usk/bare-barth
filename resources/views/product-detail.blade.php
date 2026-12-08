@extends('layouts.store')

@section('title', $product->name)

@php
    $inStock = $product->stock > 0;
    $lowStock = $inStock && $product->stock <= \App\Models\Product::LOW_STOCK;
    $isFavorite = in_array($product->id, $favoriteIds ?? []);
    $reviewCount = $reviews->count();
    $payload = [
        'id' => $product->id, 'name' => $product->name, 'price' => (int) $product->price, 'stock' => (int) $product->stock,
        'theme' => $product->theme, 'number' => $product->number, 'description' => $product->description,
    ];
@endphp

@section('content')
    <section class="max-w-[1400px] mx-auto px-4 sm:px-6 md:px-12 py-8 md:py-16">
        {{-- BREADCRUMB --}}
        <nav class="text-[10px] uppercase tracking-widest font-bold text-black/40 mb-6 md:mb-10 flex flex-wrap items-center gap-2" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-black transition">{{ __('Home') }}</a><span>/</span>
            <a href="{{ route('shop') }}" class="hover:text-black transition">{{ __('Shop') }}</a><span>/</span>
            <a href="{{ route('shop', ['family' => [$product->category]]) }}" class="hover:text-black transition">{{ __($product->familyLabel()) }}</a><span>/</span>
            <span class="text-black">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 lg:gap-16 items-start">
            {{-- GAMBAR BOTOL --}}
            <div class="product-stage rounded-2xl p-8 md:p-12 flex items-center justify-center h-[360px] sm:h-[460px] md:h-[600px] [&_svg]:w-56 [&_svg]:h-[300px] sm:[&_svg]:w-64 sm:[&_svg]:h-[340px] md:[&_svg]:w-80 md:[&_svg]:h-[420px] shadow-sm border border-black/5 md:sticky md:top-28 relative" data-aos="fade-right">
                <div class="absolute top-4 left-4 flex flex-col items-start gap-1.5">
                    @if(! $inStock)
                        <span class="bg-white/90 text-black text-[9px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-full">{{ __('Sold Out') }}</span>
                    @elseif(($product->sold ?? 0) >= 3)
                        <span class="bg-black text-white text-[9px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-full">{{ __('Best Seller') }}</span>
                    @elseif($product->is_featured)
                        <span class="bg-black text-white text-[9px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-full">{{ __('Signature') }}</span>
                    @endif
                </div>
                <button type="button" aria-label="{{ __('Favorites') }}" onclick="toggleFavorite({{ $product->id }}, this)" class="absolute top-4 right-4 w-11 h-11 bg-white/80 backdrop-blur rounded-full flex items-center justify-center hover:scale-110 transition shadow-sm">
                    <i class="{{ $isFavorite ? 'fa-solid text-red-500' : 'fa-regular text-gray-400' }} fa-heart text-lg"></i>
                </button>
                @include('partials.bottle', ['theme' => $product->theme, 'name' => $product->name, 'number' => $product->number])
            </div>

            {{-- INFO PRODUK --}}
            <div data-aos="fade-left">
                <div class="flex flex-wrap items-center gap-2 text-xs tracking-widest text-gray-500 mb-2 font-display uppercase">
                    <span>{{ $product->number }}</span><span>-</span><span>{{ __($product->gender) }}</span><span>·</span><span>{{ __($product->familyLabel()) }}</span><span>·</span><span>EDP 100ML</span>
                </div>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tighter uppercase mb-4 font-display">{{ $product->name }}</h1>

                <div class="flex flex-wrap items-center gap-x-5 gap-y-2 mb-5 text-sm">
                    <a href="#reviews" class="flex items-center gap-1 hover:opacity-70">
                        <span class="text-yellow-500 text-lg">★</span>
                        @if($reviewCount)
                            <span class="font-bold">{{ number_format($avgRating, 1) }}</span>
                            <span class="text-gray-500 underline underline-offset-4">({{ trans_choice(':count review|:count reviews', $reviewCount) }})</span>
                        @else
                            <span class="text-gray-500">{{ __('No reviews yet') }}</span>
                        @endif
                    </a>
                    @if(($product->sold ?? 0) > 0)
                        <span class="text-gray-500">{{ __(':count sold', ['count' => $product->sold]) }}</span>
                    @endif
                </div>

                <p class="text-2xl md:text-3xl font-bold mb-6">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                <p class="text-sm text-gray-600 leading-relaxed mb-8">{{ $product->description }}</p>

                {{-- NOTES PYRAMID --}}
                @if($product->hasNotes())
                    <div class="grid grid-cols-3 border border-black/10 rounded-xl overflow-hidden mb-8 bg-white/40">
                        @foreach([__('Top Notes') => $product->top_notes, __('Heart Notes') => $product->heart_notes, __('Base Notes') => $product->base_notes] as $label => $notes)
                            <div class="p-3 sm:p-4 {{ $loop->last ? '' : 'border-r border-black/10' }}">
                                <p class="text-[9px] font-bold uppercase tracking-[0.25em] text-black/40 mb-1.5">{{ $label }}</p>
                                <p class="text-xs sm:text-sm font-semibold leading-snug">{{ $notes ?: '—' }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- STOK + JUMLAH + AKSI --}}
                @if($inStock)
                    <p class="text-xs mb-3 {{ $lowStock ? 'text-red-600 font-bold' : 'text-gray-500' }}">
                        <i class="fa-solid {{ $lowStock ? 'fa-fire' : 'fa-box' }} mr-1"></i>
                        {{ $lowStock ? __('Only :count left — get yours soon', ['count' => $product->stock]) : __(':count in stock', ['count' => $product->stock]) }}
                    </p>
                    <form action="{{ route('checkout.direct', $product->id) }}" method="GET" class="flex flex-col sm:flex-row gap-3 mb-4">
                        <div class="flex items-center border border-black rounded h-[52px] shrink-0 self-start sm:self-auto">
                            <button type="button" onclick="stepQty(-1)" aria-label="{{ __('Decrease') }}" class="w-12 h-full flex items-center justify-center hover:bg-black/5">-</button>
                            <input type="number" id="qty" name="qty" value="1" min="1" max="{{ $product->stock }}" class="w-12 h-full text-center bg-transparent font-bold focus:outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none" aria-label="{{ __('Quantity') }}">
                            <button type="button" onclick="stepQty(1)" aria-label="{{ __('Increase') }}" class="w-12 h-full flex items-center justify-center hover:bg-black/5">+</button>
                        </div>
                        <button type="button" onclick="addToCart(@js($payload), document.getElementById('qty').value)" class="flex-1 border border-black py-4 text-xs uppercase tracking-[0.2em] font-bold hover:bg-black hover:text-white transition rounded">{{ __('Add to Cart') }}</button>
                        <button type="submit" class="flex-1 bg-[#1A1A1A] text-white py-4 text-xs uppercase tracking-[0.2em] font-bold hover:bg-gray-800 transition text-center rounded">{{ __('Buy Now') }}</button>
                    </form>
                @else
                    <button disabled class="w-full bg-gray-300 text-gray-500 py-4 text-xs uppercase tracking-[0.2em] font-bold cursor-not-allowed rounded mb-4">{{ __('Out of Stock') }}</button>
                    <p class="text-xs text-gray-500 mb-4">{{ __('Save to') }} <button type="button" onclick="toggleFavorite({{ $product->id }}, this)" class="underline font-bold">{{ __('favorites') }}</button> {{ __('so it is easy to find when it is back in stock.') }}</p>
                @endif

                {{-- KEUNGGULAN --}}
                <div class="grid grid-cols-3 gap-2 text-center py-5 border-y border-black/10 mb-6">
                    <div><i class="fa-solid fa-truck-fast text-black/60 mb-1"></i><p class="text-[10px] uppercase tracking-widest font-bold">{{ __('Free Shipping') }}</p><p class="text-[10px] text-black/50">{{ __('min. Rp :amount million', ['amount' => number_format(\App\Support\Shipping::FREE_THRESHOLD / 1000000, 0)]) }}</p></div>
                    <div><i class="fa-solid fa-certificate text-black/60 mb-1"></i><p class="text-[10px] uppercase tracking-widest font-bold">{{ __('Authentic') }}</p><p class="text-[10px] text-black/50">{{ __('100% Guaranteed') }}</p></div>
                    <div><i class="fa-solid fa-shield-halved text-black/60 mb-1"></i><p class="text-[10px] uppercase tracking-widest font-bold">{{ __('Secure') }}</p><p class="text-[10px] text-black/50">{{ __('via Midtrans') }}</p></div>
                </div>

                {{-- AKORDEON --}}
                <div class="divide-y divide-black/10 border-b border-black/10">
                    <details class="group py-4" open>
                        <summary class="flex items-center justify-between cursor-pointer list-none text-xs uppercase tracking-widest font-bold">{{ __('How to Use') }} <i class="fa-solid fa-plus text-[10px] group-open:rotate-45 transition"></i></summary>
                        <p class="text-sm text-gray-600 leading-relaxed mt-3">{{ __('Spray 2–3 times on pulse points (wrists, neck, behind the ears) from 15–20 cm away. Do not rub.') }} <a href="{{ route('ritual') }}" class="underline font-semibold">{{ __('Read the full ritual guide') }}</a>.</p>
                    </details>
                    <details class="group py-4">
                        <summary class="flex items-center justify-between cursor-pointer list-none text-xs uppercase tracking-widest font-bold">{{ __('Shipping & Returns') }} <i class="fa-solid fa-plus text-[10px] group-open:rotate-45 transition"></i></summary>
                        <ul class="text-sm text-gray-600 leading-relaxed mt-3 list-disc pl-5 space-y-1">
                            <li>{{ __('Ships within 24 hours after payment is verified.') }}</li>
                            <li>{{ __('Free shipping on orders over Rp :amount', ['amount' => number_format(\App\Support\Shipping::FREE_THRESHOLD, 0, ',', '.')]) }}.</li>
                            <li>{{ __('Bottle broken or damaged in transit? We will replace it with proof from an unboxing video.') }}</li>
                        </ul>
                    </details>
                    <details class="group py-4">
                        <summary class="flex items-center justify-between cursor-pointer list-none text-xs uppercase tracking-widest font-bold">{{ __('Product Details') }} <i class="fa-solid fa-plus text-[10px] group-open:rotate-45 transition"></i></summary>
                        <dl class="text-sm mt-3 grid grid-cols-2 gap-y-1.5">
                            <dt class="text-gray-500">{{ __('Concentration') }}</dt><dd>Eau de Parfum</dd>
                            <dt class="text-gray-500">{{ __('Volume') }}</dt><dd>100 ml</dd>
                            <dt class="text-gray-500">{{ __('Scent Family') }}</dt><dd>{{ __($product->familyLabel()) }}</dd>
                            <dt class="text-gray-500">{{ __('For') }}</dt><dd>{{ __($product->gender) }}</dd>
                        </dl>
                    </details>
                </div>
            </div>
        </div>
    </section>

    {{-- ULASAN --}}
    <section id="reviews" class="max-w-[1400px] mx-auto px-4 sm:px-6 md:px-12 pb-16 md:pb-24 scroll-mt-28">
        <h2 class="text-xl md:text-2xl font-bold uppercase mb-6 md:mb-8 border-b border-black/10 pb-4 font-display">{{ __('Customer Reviews') }}</h2>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-12 items-start">
            {{-- RINGKASAN & FORM --}}
            <div class="space-y-6 lg:sticky lg:top-28">
                <div class="bg-white rounded-xl border border-black/5 p-5 md:p-6">
                    <div class="flex items-end gap-3 mb-4">
                        <p class="text-5xl font-extrabold font-display leading-none">{{ $reviewCount ? number_format($avgRating, 1) : '–' }}</p>
                        <div class="pb-1">
                            <p class="text-yellow-500 tracking-wider">@for($i = 1; $i <= 5; $i++){{ $i <= round($avgRating ?? 0) ? '★' : '☆' }}@endfor</p>
                            <p class="text-xs text-gray-500">{{ trans_choice(':count review|:count reviews', $reviewCount) }}</p>
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        @foreach($distribution as $star => $count)
                            <div class="flex items-center gap-2 text-xs">
                                <span class="w-6 text-gray-500">{{ $star }}★</span>
                                <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden"><div class="h-full bg-black" style="width: {{ $reviewCount ? round($count / $reviewCount * 100) : 0 }}%"></div></div>
                                <span class="w-6 text-right text-gray-500">{{ $count }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                @auth
                    @if($hasReviewed)
                        <p class="text-sm text-gray-500 bg-white/60 rounded-xl p-4 border border-black/5"><i class="fa-solid fa-circle-check text-green-600 mr-1"></i> {{ __('Thank you, you have already reviewed this product.') }}</p>
                    @else
                        <form action="{{ route('review.store', $product->id) }}" method="POST" enctype="multipart/form-data" class="bg-white/60 rounded-xl p-5 md:p-6 border border-black/5">
                            @csrf
                            <h3 class="font-display text-lg font-bold mb-4">{{ __('Write a Review') }}</h3>
                            <div class="mb-5">
                                <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Rating') }}</label>
                                <div class="flex gap-2 text-3xl cursor-pointer" id="star-rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa-regular fa-star text-gray-300 transition duration-200" data-value="{{ $i }}"></i>
                                    @endfor
                                </div>
                                <input type="hidden" name="rating" id="rating-value" required>
                            </div>
                            <div class="mb-4">
                                <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Comment') }}</label>
                                <textarea name="comment" rows="3" maxlength="1000" placeholder="{{ __('Tell us about your experience...') }}" class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:border-black text-base sm:text-sm bg-white"></textarea>
                            </div>
                            <div class="mb-5">
                                <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">{{ __('Photo (Optional)') }}</label>
                                <input type="file" name="image" accept="image/*" class="w-full text-sm border border-gray-300 p-2 rounded bg-white file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-bold file:bg-black file:text-white">
                            </div>
                            <button type="submit" class="w-full bg-black text-white py-3 text-[10px] uppercase tracking-widest font-bold rounded hover:bg-gray-800 transition">{{ __('Submit Review') }}</button>
                        </form>
                    @endif
                @else
                    <p class="text-sm text-gray-600 bg-white/60 rounded-xl p-4 border border-black/5"><a href="{{ route('login') }}" class="font-bold underline">{{ __('Log in') }}</a> {{ __('to write a review.') }}</p>
                @endauth
            </div>

            {{-- DAFTAR ULASAN --}}
            <div class="lg:col-span-2 space-y-4">
                @forelse($reviews as $review)
                    <div class="bg-white p-5 md:p-6 rounded-xl shadow-sm border border-black/5">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center font-bold text-gray-500 shrink-0">
                                    {{ strtoupper(substr($review->user->name ?? 'A', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-bold text-sm">
                                        {{ $review->user->name ?? __('Anonymous') }}
                                        @if(in_array($review->user_id, $verifiedUserIds))
                                            <span class="ml-1 text-[9px] font-bold uppercase tracking-wider text-green-700 bg-green-50 border border-green-200 px-1.5 py-0.5 rounded align-middle"><i class="fa-solid fa-check"></i> {{ __('Verified Purchase') }}</span>
                                        @endif
                                    </p>
                                    <p class="text-[10px] text-gray-400">{{ $review->created_at->translatedFormat('d M Y') }}</p>
                                </div>
                            </div>
                            <div class="text-yellow-500 tracking-wider">@for($i = 1; $i <= 5; $i++){{ $i <= $review->rating ? '★' : '☆' }}@endfor</div>
                        </div>
                        <p class="text-sm text-gray-600 leading-relaxed mt-3">{{ $review->comment ?? __('No comment.') }}</p>
                        @if($review->image)
                            <a href="{{ asset('storage/'.$review->image) }}" target="_blank" class="inline-block mt-4">
                                <img src="{{ asset('storage/'.$review->image) }}" alt="{{ __('Review photo') }}" loading="lazy" class="w-28 h-28 sm:w-32 sm:h-32 object-cover rounded-lg border border-gray-200 shadow-sm hover:scale-105 transition">
                            </a>
                        @endif
                    </div>
                @empty
                    <div class="text-center text-gray-500 py-12 bg-white/50 rounded-xl border border-black/5">{{ __('No reviews for this product yet. Be the first!') }}</div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- PRODUK TERKAIT --}}
    @if($related->isNotEmpty())
        <section class="border-t border-black/10">
            <div class="max-w-[1800px] mx-auto px-4 sm:px-6 md:px-12 py-16 md:py-24">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                    <div>
                        <p class="text-[10px] uppercase tracking-[0.3em] text-black/40 mb-2">{{ __('You may also like') }}</p>
                        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight font-display">{{ __('PAIRS WELL WITH') }}</h2>
                    </div>
                    <a href="{{ route('shop', ['family' => [$product->category]]) }}" class="self-start sm:self-auto text-[10px] uppercase font-bold tracking-widest border border-black px-6 py-2.5 hover:bg-black hover:text-white transition">{{ __('View :family', ['family' => __($product->familyLabel())]) }}</a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-14 lg:gap-x-12">
                    @foreach($related as $item)
                        @include('partials.product-card', ['product' => $item])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@push('scripts')
    <script>
        function stepQty(delta) {
            const input = document.getElementById('qty');
            const max = Number(input.max) || 99;
            input.value = Math.min(max, Math.max(1, (Number(input.value) || 1) + delta));
        }
    </script>
@endpush

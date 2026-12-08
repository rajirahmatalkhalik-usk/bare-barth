{{-- Kartu produk — dipakai di Home, Shop & produk terkait. Parameter: $product, $showQuote (opsional) --}}
@php
    $reviewCount = $product->reviews_count ?? $product->reviews()->count();
    $avgRating   = $product->rating_avg ?? ($reviewCount ? $product->reviews()->avg('rating') : null);
    $inStock     = $product->stock > 0;
    $lowStock    = $inStock && $product->stock <= \App\Models\Product::LOW_STOCK;
    $isFavorite  = in_array($product->id, $favoriteIds ?? []);
    $payload     = [
        'id' => $product->id, 'name' => $product->name, 'price' => (int) $product->price, 'stock' => (int) $product->stock,
        'theme' => $product->theme, 'number' => $product->number, 'description' => $product->description,
        'top_notes' => $product->top_notes, 'heart_notes' => $product->heart_notes, 'base_notes' => $product->base_notes,
    ];
@endphp

<article class="group flex flex-col justify-between h-full lg:border-r lg:border-black/10 lg:pr-8 lg:[&:nth-child(3n)]:border-r-0 lg:[&:nth-child(3n)]:pr-0"
         data-aos="fade-up" data-aos-delay="{{ (($loop->index ?? 0) % 3) * 150 }}">
    <div>
        <div class="flex flex-wrap justify-between items-center gap-2 text-xs tracking-widest text-black/60 font-semibold mb-4 md:mb-6 font-display">
            <span>{{ $product->number }} - <span class="uppercase text-[9px]">{{ __($product->gender) }}</span> · <span class="uppercase text-[9px]">{{ __($product->familyLabel()) }}</span></span>
            <span class="text-[10px] uppercase border border-black/20 px-2 py-0.5 rounded-full whitespace-nowrap">EDP 100ML</span>
        </div>

        <div class="product-card product-stage rounded-xl p-6 md:p-8 mb-6 md:mb-8 flex items-center justify-center h-[300px] sm:h-[340px] lg:h-[380px] relative overflow-hidden cursor-pointer"
             onclick="openModal(this, @js($payload))">
            {{-- BADGE --}}
            <div class="absolute top-3 left-3 md:top-4 md:left-4 z-20 flex flex-col items-start gap-1.5">
                @if(! $inStock)
                    <span class="bg-white/90 text-black text-[9px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-full">{{ __('Sold Out') }}</span>
                @elseif(($product->sold ?? 0) >= 3)
                    <span class="bg-black text-white text-[9px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-full">{{ __('Best Seller') }}</span>
                @elseif($product->is_featured)
                    <span class="bg-black text-white text-[9px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-full">{{ __('Signature') }}</span>
                @endif
                @if($lowStock)
                    <span class="bg-red-600 text-white text-[9px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-full">{{ __(':count left', ['count' => $product->stock]) }}</span>
                @endif
            </div>

            <button type="button" aria-label="{{ $isFavorite ? __('Remove from favorites') : __('Add to favorites') }}" aria-pressed="{{ $isFavorite ? 'true' : 'false' }}" onclick="event.stopPropagation(); toggleFavorite({{ $product->id }}, this)"
                    class="absolute top-3 right-3 md:top-4 md:right-4 z-20 w-10 h-10 bg-white/80 backdrop-blur rounded-full flex items-center justify-center hover:text-red-500 hover:scale-110 transition shadow-sm">
                <i class="{{ $isFavorite ? 'fa-solid text-red-500' : 'fa-regular text-gray-400' }} fa-heart text-lg"></i>
            </button>

            @include('partials.bottle', ['theme' => $product->theme, 'name' => $product->name, 'number' => $product->number])

            <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity hidden md:flex items-center justify-center">
                <span class="bg-white text-black text-xs tracking-widest px-4 py-2 uppercase font-bold shadow-lg font-display">{{ __('Quick View') }}</span>
            </div>
        </div>

        <div class="flex justify-between items-baseline gap-3 mb-2">
            <h3 class="font-bold text-lg tracking-wider font-display"><a href="{{ route('product.detail', $product->id) }}" class="hover:opacity-60 transition">{{ $product->name }}</a></h3>
            <span class="font-bold text-base whitespace-nowrap">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
        </div>

        <div class="text-xs text-gray-500 mb-3 flex items-center gap-1">
            @if($reviewCount)
                <span class="text-yellow-500 text-sm">★</span>
                <span class="font-bold text-black">{{ number_format($avgRating, 1) }}</span>
                <span>({{ trans_choice(':count review|:count reviews', $reviewCount) }})</span>
            @else
                <span class="text-black/40">{{ __('No reviews yet') }}</span>
            @endif
            @if(($product->sold ?? 0) > 0)
                <span class="text-black/30 mx-1">|</span><span>{{ __(':count sold', ['count' => $product->sold]) }}</span>
            @endif
        </div>

        @if($product->hasNotes())
            <p class="text-[11px] text-black/60 mb-3"><span class="uppercase tracking-widest text-[9px] font-bold text-black/40 mr-1">{{ __('Notes') }}</span>{{ collect([$product->top_notes, $product->heart_notes, $product->base_notes])->filter()->implode(' · ') }}</p>
        @endif

        @if($showQuote ?? false)
            @php $quote = $product->reviews()->whereNotNull('comment')->latest()->with('user')->first(); @endphp
            @if($quote)
                <div class="text-[10px] text-gray-500 italic mb-4 border-l-2 border-gray-300 pl-2">
                    "{{ \Illuminate\Support\Str::limit($quote->comment, 90) }}" - {{ $quote->user->name ?? __('Customer') }}
                </div>
            @endif
        @endif

        <p class="text-xs text-black/60 leading-relaxed font-light mb-6 line-clamp-3">{{ $product->description }}</p>
    </div>

    @if($inStock)
        <div class="flex flex-col gap-2 mt-2">
            <a href="{{ route('checkout.direct', $product->id) }}" class="w-full bg-[#1A1A1A] text-white py-3 text-xs tracking-[0.2em] uppercase hover:bg-gray-800 transition duration-300 font-semibold text-center font-display">{{ __('Buy Now') }}</a>
            <div class="flex items-stretch gap-2">
                <button type="button" onclick="addToCart(@js($payload), 1)" class="flex-1 border border-black py-3 text-xs tracking-[0.15em] sm:tracking-[0.2em] uppercase hover:bg-black hover:text-white transition duration-300 font-semibold font-display">{{ __('Add to Cart') }}</button>
                <a href="{{ route('product.detail', $product->id) }}" class="px-5 border border-black py-3 text-xs tracking-[0.15em] sm:tracking-[0.2em] uppercase hover:bg-black hover:text-white transition duration-300 font-semibold flex items-center justify-center font-display">{{ __('Details') }}</a>
            </div>
        </div>
    @else
        <div class="flex items-stretch gap-2 mt-2">
            <button disabled class="flex-1 border border-gray-400 text-gray-400 py-3 text-xs tracking-[0.2em] uppercase cursor-not-allowed bg-gray-200 font-display">{{ __('Out of Stock') }}</button>
            <a href="{{ route('product.detail', $product->id) }}" class="px-5 border border-black py-3 text-xs tracking-[0.2em] uppercase hover:bg-black hover:text-white transition flex items-center font-display">{{ __('Details') }}</a>
        </div>
    @endif
</article>

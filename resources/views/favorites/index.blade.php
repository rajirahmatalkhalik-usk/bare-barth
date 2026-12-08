@extends('layouts.store')

@section('title', __('My Favorites'))

@section('content')
    <div class="max-w-[1200px] mx-auto w-full px-4 sm:px-6 md:px-12 py-10 md:py-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold uppercase tracking-tight font-display">{{ __('My Favorites') }}</h1>
                <p class="text-sm text-gray-500 mt-1">{{ __('Products you saved to buy later.') }}</p>
            </div>
            <a href="{{ route('shop') }}" class="self-start sm:self-auto text-xs font-bold uppercase tracking-widest border border-black px-6 py-2.5 hover:bg-black hover:text-white transition">{{ __('Continue Shopping') }}</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            @forelse($favorites as $fav)
                <div class="bg-white rounded-xl shadow-sm border border-black/5 p-5 md:p-6 flex flex-col justify-between">
                    <div>
                        <div class="h-56 product-stage rounded-lg flex items-center justify-center mb-5 relative overflow-hidden [&_svg]:h-48">
                            @include('partials.bottle', ['theme' => $fav->product->theme, 'name' => $fav->product->name, 'number' => $fav->product->number])
                            <button type="button" aria-label="{{ __('Remove from favorites') }}" onclick="toggleFavorite({{ $fav->product->id }}, this)" class="absolute top-3 right-3 w-9 h-9 bg-white/80 backdrop-blur rounded-full flex items-center justify-center text-red-500 hover:scale-110 transition shadow-sm">
                                <i class="fa-solid fa-heart"></i>
                            </button>
                        </div>
                        <h3 class="font-bold text-lg mb-1 font-display">{{ $fav->product->name }}</h3>
                        <p class="font-bold text-gray-600 mb-6">Rp {{ number_format($fav->product->price, 0, ',', '.') }}</p>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('product.detail', $fav->product->id) }}" class="flex-1 text-center bg-black text-white py-3 rounded text-[10px] uppercase tracking-widest font-bold hover:bg-gray-800 transition">{{ __('View Details') }}</a>
                        <a href="{{ route('checkout.direct', $fav->product->id) }}" class="flex-1 text-center border border-black py-3 rounded text-[10px] uppercase tracking-widest font-bold hover:bg-black hover:text-white transition">{{ __('Buy') }}</a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 md:py-20 px-6 bg-white rounded-xl border border-black/5">
                    <i class="fa-regular fa-heart text-5xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 font-bold">{{ __('No favorite products yet.') }}</p>
                    <p class="text-sm text-gray-400 mt-2">{{ __('Tap the heart icon on a product to save it here.') }}</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection

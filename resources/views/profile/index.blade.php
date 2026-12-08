@extends('layouts.store')

@section('title', __('My Profile'))

@section('content')
    <div class="max-w-4xl mx-auto w-full px-4 sm:px-6 md:px-12 py-10 md:py-16">

        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold uppercase tracking-tight font-display">{{ __('My Profile') }}</h1>
                <p class="text-sm text-gray-500 mt-1">{{ __('Manage your account information, address and security.') }}</p>
            </div>
            <a href="{{ route('user.orders') }}" class="self-start sm:self-auto bg-black text-white px-6 py-3 rounded-lg text-xs font-bold uppercase tracking-widest hover:bg-gray-800 transition">
                {{ __('My Orders') }}
            </a>
        </div>


        <div class="bg-white rounded-2xl shadow-sm border border-black/5 p-5 sm:p-8 md:p-10">
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf

                <!-- INFO PRIBADI -->
                <h3 class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-4 border-b pb-2">{{ __('1. Personal Information') }}</h3>

                <div class="mb-4">
                    <label class="block text-[10px] uppercase tracking-widest text-gray-700 mb-1 font-bold font-display">{{ __('Full Name') }}</label>
                    <input type="text" name="name" value="{{ $user->name }}" required class="w-full border-b border-black/20 bg-transparent py-2 focus:outline-none focus:border-black transition font-sans text-base sm:text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
                    <div>
                        <label class="block text-[10px] uppercase tracking-widest text-gray-700 mb-1 font-bold font-display">{{ __('Email') }}</label>
                        <input type="email" name="email" value="{{ $user->email }}" required class="w-full border-b border-black/20 bg-transparent py-2 focus:outline-none focus:border-black transition font-sans text-base sm:text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-widest text-gray-700 mb-1 font-bold font-display">{{ __('Phone Number') }}</label>
                        <input type="text" name="phone" value="{{ $user->phone ?? '' }}" placeholder="0812xxxx" class="w-full border-b border-black/20 bg-transparent py-2 focus:outline-none focus:border-black transition font-sans text-base sm:text-sm">
                    </div>
                </div>

                <!-- ALAMAT PENGIRIMAN -->
                <h3 class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-4 border-b pb-2 mt-8">{{ __('2. Shipping Address') }}</h3>

                <div class="space-y-4 mb-8">
                    <div>
                        <label class="block text-[10px] uppercase tracking-widest text-gray-700 mb-1 font-bold font-display">{{ __('Street Address (Street, House No., RT/RW)') }}</label>
                        <input type="text" name="street_address" value="{{ $user->full_address ?? '' }}" placeholder="{{ __('e.g. Jl. Ibrahin No. 12, RT 01/RW 02') }}" class="w-full border-b border-black/20 bg-transparent py-2 focus:outline-none focus:border-black transition font-sans text-base sm:text-sm">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-gray-700 mb-1 font-bold font-display">{{ __('City / Regency') }}</label>
                            <input type="text" name="city" value="{{ $user->city ?? '' }}" placeholder="{{ __('e.g. Bandung') }}" class="w-full border-b border-black/20 bg-transparent py-2 focus:outline-none focus:border-black transition font-sans text-base sm:text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-gray-700 mb-1 font-bold font-display">{{ __('Postal Code') }}</label>
                            <input type="text" name="postal_code" value="{{ $user->postal_code ?? '' }}" placeholder="{{ __('e.g. 40115') }}" class="w-full border-b border-black/20 bg-transparent py-2 focus:outline-none focus:border-black transition font-sans text-base sm:text-sm">
                        </div>
                    </div>
                </div>

                <!-- GANTI PASSWORD -->
                <h3 class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-4 border-b pb-2 mt-8">{{ __('3. Security (Optional)') }}</h3>
                <p class="text-xs text-gray-500 mb-4">{{ __('Leave blank if you do not want to change your password.') }}</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
                    <div>
                        <label class="block text-[10px] uppercase tracking-widest text-gray-700 mb-1 font-bold font-display">{{ __('New Password') }}</label>
                        <input type="password" name="password" placeholder="••••••••" class="w-full border-b border-black/20 bg-transparent py-2 focus:outline-none focus:border-black transition font-sans text-base sm:text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-widest text-gray-700 mb-1 font-bold font-display">{{ __('Confirm Password') }}</label>
                        <input type="password" name="password_confirmation" placeholder="••••••••" class="w-full border-b border-black/20 bg-transparent py-2 focus:outline-none focus:border-black transition font-sans text-base sm:text-sm">
                    </div>
                </div>

                <div class="flex sm:justify-end">
                    <button type="submit" class="w-full sm:w-auto bg-black text-white px-8 py-3 rounded-lg text-xs font-bold uppercase tracking-widest hover:bg-gray-800 transition shadow-lg shadow-black/10">
                        {{ __('Save Changes') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

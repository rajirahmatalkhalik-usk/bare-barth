@extends('admin.layouts.app')

@section('title', 'Voucher')
@section('page-title', 'Voucher & Promo')

@php
    $field = 'w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:border-black text-base sm:text-sm';
    $label = 'block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1.5';
@endphp

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
        {{-- FORM --}}
        <form action="{{ route('admin.vouchers.store') }}" method="POST" class="bg-white border border-gray-200 rounded-xl p-5 sm:p-6 space-y-4 xl:sticky xl:top-28">
            @csrf
            <h2 class="font-bold text-sm uppercase tracking-wider text-gray-700 border-b pb-3">Buat Voucher</h2>
            @if($errors->any())
                <ul class="text-xs text-red-600 list-disc pl-4">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            @endif
            <div>
                <label class="{{ $label }}" for="code">Kode</label>
                <input id="code" name="code" value="{{ old('code') }}" required maxlength="30" placeholder="BAREFIRST" class="{{ $field }} uppercase tracking-widest">
            </div>
            <div>
                <label class="{{ $label }}" for="description">Deskripsi (opsional)</label>
                <input id="description" name="description" value="{{ old('description') }}" placeholder="Diskon pelanggan baru" class="{{ $field }}">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="{{ $label }}" for="type">Jenis</label>
                    <select id="type" name="type" class="{{ $field }} bg-white">
                        <option value="percent" @selected(old('type') === 'percent')>Persen (%)</option>
                        <option value="fixed" @selected(old('type') === 'fixed')>Nominal (Rp)</option>
                    </select>
                </div>
                <div>
                    <label class="{{ $label }}" for="value">Nilai</label>
                    <input id="value" type="number" min="1" name="value" value="{{ old('value') }}" required class="{{ $field }}">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="{{ $label }}" for="min_purchase">Min. Belanja</label>
                    <input id="min_purchase" type="number" min="0" step="1000" name="min_purchase" value="{{ old('min_purchase') }}" placeholder="0" class="{{ $field }}">
                </div>
                <div>
                    <label class="{{ $label }}" for="max_discount">Maks. Diskon</label>
                    <input id="max_discount" type="number" min="1" step="1000" name="max_discount" value="{{ old('max_discount') }}" placeholder="Tanpa batas" class="{{ $field }}">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="{{ $label }}" for="usage_limit">Kuota</label>
                    <input id="usage_limit" type="number" min="1" name="usage_limit" value="{{ old('usage_limit') }}" placeholder="Tanpa batas" class="{{ $field }}">
                </div>
                <div>
                    <label class="{{ $label }}" for="expires_at">Berlaku s/d</label>
                    <input id="expires_at" type="date" name="expires_at" value="{{ old('expires_at') }}" class="{{ $field }}">
                </div>
            </div>
            <button class="w-full bg-black text-white py-3 rounded-lg text-xs font-bold uppercase tracking-wider hover:bg-gray-800 transition">Simpan Voucher</button>
        </form>

        {{-- DAFTAR --}}
        <div class="xl:col-span-2 space-y-3">
            @forelse($vouchers as $voucher)
                @php
                    $expired = $voucher->expires_at && $voucher->expires_at->isPast();
                    $exhausted = $voucher->usage_limit && $voucher->used_count >= $voucher->usage_limit;
                    $live = $voucher->is_active && ! $expired && ! $exhausted;
                @endphp
                <div class="bg-white border {{ $live ? 'border-gray-200' : 'border-gray-200 opacity-60' }} rounded-xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center gap-4">
                    <div class="flex items-center gap-4 flex-1 min-w-0">
                        <div class="shrink-0 w-20 h-16 rounded-lg bg-black text-white flex flex-col items-center justify-center border-2 border-dashed border-white/30">
                            <span class="font-display font-extrabold text-lg leading-none">{{ $voucher->type === 'percent' ? $voucher->value . '%' : number_format($voucher->value / 1000, 0) . 'K' }}</span>
                            <span class="text-[8px] uppercase tracking-widest text-white/60">off</span>
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold tracking-widest">{{ $voucher->code }}
                                <span class="ml-1 text-[9px] font-bold uppercase tracking-wider px-1.5 py-0.5 rounded {{ $live ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ $live ? 'Aktif' : ($expired ? 'Kedaluwarsa' : ($exhausted ? 'Habis' : 'Nonaktif')) }}</span>
                            </p>
                            @if($voucher->description)<p class="text-xs text-gray-600 truncate">{{ $voucher->description }}</p>@endif
                            <p class="text-[11px] text-gray-500 mt-0.5">
                                Min. Rp {{ number_format($voucher->min_purchase, 0, ',', '.') }}
                                @if($voucher->max_discount) · Maks. Rp {{ number_format($voucher->max_discount, 0, ',', '.') }} @endif
                                · Dipakai {{ $voucher->used_count }}{{ $voucher->usage_limit ? '/' . $voucher->usage_limit : '' }}
                                @if($voucher->expires_at) · s/d {{ $voucher->expires_at->format('d M Y') }} @endif
                            </p>
                        </div>
                    </div>
                    <div class="flex gap-2 shrink-0">
                        <form action="{{ route('admin.vouchers.toggle', $voucher->id) }}" method="POST">
                            @csrf
                            <button class="px-3 py-2 rounded-lg text-xs font-bold border border-gray-200 hover:border-black">{{ $voucher->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                        </form>
                        <form action="{{ route('admin.vouchers.destroy', $voucher->id) }}" method="POST" onsubmit="return confirm('Hapus voucher {{ $voucher->code }}?');">
                            @csrf
                            @method('DELETE')
                            <button aria-label="Hapus" class="w-9 h-9 rounded-lg text-red-600 hover:bg-red-50 flex items-center justify-center"><i class="fa-regular fa-trash-can"></i></button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-white border border-dashed border-gray-300 rounded-xl p-10 text-center text-gray-500">
                    <i class="fa-solid fa-ticket text-3xl text-gray-300 mb-3"></i>
                    <p class="text-sm">Belum ada voucher. Buat voucher pertama Anda di samping.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection

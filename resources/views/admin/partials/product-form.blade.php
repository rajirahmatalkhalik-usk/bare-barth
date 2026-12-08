{{-- Form produk (tambah & edit). Parameter: $product, $action, $submitLabel --}}
@php
    $field = 'w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-1 focus:ring-black focus:border-black text-base sm:text-sm';
    $label = 'block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2';
    // Warna yang memiliki palet botol di partials/bottle.blade.php
    $themes = [
        'sage' => '#A1B39E', 'teal' => '#3E6B65', 'amber' => '#B25E38', 'obsidian' => '#3D4040', 'emerald' => '#2E6948',
        'bronze' => '#8C7853', 'burgundy' => '#6C1E2B', 'rosewood' => '#65000B', 'chestnut' => '#5C4033', 'sapphire' => '#154487',
        'charcoal' => '#36454F', 'plum' => '#4B1E4B', 'caramel' => '#AF6E4D', 'forest' => '#228B22',
    ];
@endphp

<form action="{{ $action }}" method="POST" class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
    @csrf

    <div class="xl:col-span-2 space-y-6">
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg px-4 py-3">
                <ul class="list-disc pl-5 space-y-0.5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="bg-white border border-gray-200 rounded-xl p-5 sm:p-6 space-y-5">
            <h2 class="font-bold text-sm uppercase tracking-wider text-gray-700 border-b pb-3">Informasi Dasar</h2>
            <div>
                <label class="{{ $label }}" for="name">Nama Produk</label>
                <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required class="{{ $field }}">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label class="{{ $label }}" for="number">Nomor</label>
                    <input id="number" type="text" name="number" value="{{ old('number', $product->number) }}" placeholder="011" required class="{{ $field }}">
                </div>
                <div>
                    <label class="{{ $label }}" for="gender">Untuk</label>
                    <select id="gender" name="gender" class="{{ $field }} bg-white">
                        @foreach(['Unisex', 'Male', 'Female'] as $g)
                            <option value="{{ $g }}" @selected(old('gender', $product->gender) === $g)>{{ $g }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="{{ $label }}" for="category">Scent Family</label>
                    <select id="category" name="category" class="{{ $field }} bg-white">
                        @foreach(\App\Models\Product::FAMILIES as $key => $familyLabel)
                            <option value="{{ $key }}" @selected(old('category', $product->category) === $key)>{{ $familyLabel }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="{{ $label }}" for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="4" required class="{{ $field }}">{{ old('description', $product->description) }}</textarea>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5 sm:p-6 space-y-5">
            <h2 class="font-bold text-sm uppercase tracking-wider text-gray-700 border-b pb-3">Notes Pyramid</h2>
            <p class="text-xs text-gray-500 -mt-2">Pisahkan dengan koma. Notes juga bisa dicari pelanggan di halaman Shop.</p>
            @foreach(['top_notes' => 'Top Notes', 'heart_notes' => 'Heart Notes', 'base_notes' => 'Base Notes'] as $name => $notesLabel)
                <div>
                    <label class="{{ $label }}" for="{{ $name }}">{{ $notesLabel }}</label>
                    <input id="{{ $name }}" type="text" name="{{ $name }}" value="{{ old($name, $product->$name) }}" class="{{ $field }}">
                </div>
            @endforeach
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5 sm:p-6">
            <h2 class="font-bold text-sm uppercase tracking-wider text-gray-700 border-b pb-3 mb-5">Warna Botol</h2>
            <div class="grid grid-cols-4 sm:grid-cols-7 gap-x-2 gap-y-4">
                @foreach($themes as $name => $color)
                    <label class="cursor-pointer group flex flex-col items-center">
                        <input type="radio" name="theme" value="{{ $name }}" class="peer sr-only" @checked(old('theme', $product->theme ?? 'sage') === $name) required>
                        <div class="w-10 h-10 md:w-12 md:h-12 rounded-full border-2 border-gray-300 peer-checked:border-black peer-checked:ring-2 peer-checked:ring-offset-2 peer-checked:ring-black transition-all shadow-sm" style="background-color: {{ $color }};"></div>
                        <span class="block text-center text-[9px] font-bold text-gray-500 uppercase tracking-wider mt-2 group-hover:text-black peer-checked:text-black">{{ $name }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    <div class="space-y-6 xl:sticky xl:top-28">
        <div class="bg-white border border-gray-200 rounded-xl p-5 sm:p-6 space-y-5">
            <h2 class="font-bold text-sm uppercase tracking-wider text-gray-700 border-b pb-3">Harga & Stok</h2>
            <div>
                <label class="{{ $label }}" for="price">Harga (Rp)</label>
                <input id="price" type="number" min="0" step="1000" name="price" value="{{ old('price', $product->price) }}" required class="{{ $field }}">
            </div>
            <div>
                <label class="{{ $label }}" for="stock">Stok</label>
                <input id="stock" type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required class="{{ $field }}">
                <p class="text-[11px] text-gray-500 mt-1">Peringatan stok menipis muncul saat stok ≤ {{ \App\Models\Product::LOW_STOCK }}.</p>
            </div>
            <label class="flex items-start gap-3 cursor-pointer p-3 rounded-lg border border-gray-200 hover:border-black transition">
                <input type="checkbox" name="is_featured" value="1" class="w-5 h-5 accent-black mt-0.5" @checked(old('is_featured', $product->is_featured))>
                <span>
                    <span class="block text-sm font-bold">Signature / Unggulan</span>
                    <span class="block text-xs text-gray-500">Diprioritaskan di beranda dan urutan "Rekomendasi".</span>
                </span>
            </label>
        </div>

        <button type="submit" class="bg-black text-white px-8 py-4 rounded-lg text-xs font-bold uppercase tracking-wider hover:bg-gray-800 transition w-full">{{ $submitLabel }}</button>
        <a href="{{ route('admin.products') }}" class="block text-center text-xs font-bold text-gray-500 hover:text-black">Batal</a>
    </div>
</form>

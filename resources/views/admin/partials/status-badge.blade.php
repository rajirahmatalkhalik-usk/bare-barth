{{-- Badge status pesanan (admin). Parameter: $status --}}
@php
    $map = [
        'success'   => ['Lunas', 'bg-green-100 text-green-800'],
        'pending'   => ['Menunggu', 'bg-yellow-100 text-yellow-800'],
        'shipped'   => ['Dikirim', 'bg-blue-100 text-blue-800'],
        'completed' => ['Selesai', 'bg-gray-100 text-gray-800'],
    ];
    [$label, $classes] = $map[$status] ?? ['Gagal', 'bg-red-100 text-red-800'];
@endphp
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap {{ $classes }}">{{ $label }}</span>

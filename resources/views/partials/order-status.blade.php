{{-- Badge status pesanan (sisi pelanggan). Parameter: $status --}}
@php
    $map = [
        'pending'    => ['Menunggu Pembayaran', 'bg-yellow-100 text-yellow-700'],
        'paid'       => ['Diproses (Dibayar)', 'bg-green-100 text-green-700'],
        'success'    => ['Lunas / Diproses', 'bg-green-100 text-green-700'],
        'processing' => ['Dikemas', 'bg-orange-100 text-orange-700'],
        'shipped'    => ['Dikirim', 'bg-blue-100 text-blue-700'],
        'completed'  => ['Selesai', 'bg-gray-800 text-white'],
        'failed'     => ['Gagal / Batal', 'bg-red-100 text-red-700'],
    ];
    [$label, $classes] = $map[$status] ?? [ucfirst($status), 'bg-gray-100 text-gray-700'];
@endphp
<span class="inline-block {{ $classes }} px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap">{{ $label }}</span>

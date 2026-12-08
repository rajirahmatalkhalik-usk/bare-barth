{{-- Badge status pesanan (sisi pelanggan). Parameter: $status --}}
@php
    $map = [
        'pending'    => [__('Awaiting Payment'), 'bg-yellow-100 text-yellow-700'],
        'paid'       => [__('Processing (Paid)'), 'bg-green-100 text-green-700'],
        'success'    => [__('Paid / Processing'), 'bg-green-100 text-green-700'],
        'processing' => [__('Packing'), 'bg-orange-100 text-orange-700'],
        'shipped'    => [__('Shipped'), 'bg-blue-100 text-blue-700'],
        'completed'  => [__('Completed'), 'bg-gray-800 text-white'],
        'failed'     => [__('Failed / Cancelled'), 'bg-red-100 text-red-700'],
    ];
    [$label, $classes] = $map[$status] ?? [ucfirst($status), 'bg-gray-100 text-gray-700'];
@endphp
<span class="inline-block {{ $classes }} px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap">{{ $label }}</span>

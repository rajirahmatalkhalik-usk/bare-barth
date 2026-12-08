<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | Admin BARE BARTH</title>

    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%231A1A1A'/><text x='50' y='50' font-size='60' font-family='Syne, sans-serif' font-weight='800' fill='%23DDE0D8' text-anchor='middle' dominant-baseline='central'>B</text></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Syne', 'sans-serif'] } } } }</script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Syne:wght@400;500;700;800&family=Cormorant+Garamond:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @keyframes modalPop {
            0% { transform: scale(0.95); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
        .product-stage { background: radial-gradient(ellipse 80% 60% at 50% 38%, #F3F0EB 0%, rgba(243,240,235,0) 70%), linear-gradient(180deg, #ECE8E2 0%, #E3DFD8 72%, #D9D4CC 100%); }
        .animate-modal-pop { animation: modalPop 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) forwards; }
    </style>
    @stack('head')
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900 min-h-screen">

    @php
        $menu = [
            ['label' => 'Menu'],
            ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'fa-border-all', 'label' => 'Dashboard'],
            ['route' => 'admin.orders', 'match' => 'admin.orders*', 'icon' => 'fa-receipt', 'label' => 'Pesanan'],
            ['route' => 'admin.users', 'match' => 'admin.users', 'icon' => 'fa-user', 'label' => 'Pengguna'],
            ['route' => 'admin.reports', 'match' => 'admin.reports', 'icon' => 'fa-chart-line', 'label' => 'Laporan'],
            ['label' => 'Katalog'],
            ['route' => 'admin.products', 'match' => ['admin.products', 'admin.product.edit'], 'icon' => 'fa-box', 'label' => 'Produk'],
            ['route' => 'admin.product.create', 'match' => 'admin.product.create', 'icon' => 'fa-plus', 'label' => 'Tambah Produk'],
            ['route' => 'admin.vouchers', 'match' => 'admin.vouchers', 'icon' => 'fa-ticket', 'label' => 'Voucher'],
        ];
    @endphp

    {{-- OVERLAY (MOBILE) --}}
    <div id="sidebar-backdrop" onclick="toggleSidebar(false)" class="fixed inset-0 z-30 bg-black/50 opacity-0 pointer-events-none transition-opacity duration-300 lg:hidden"></div>

    {{-- SIDEBAR --}}
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-gray-200 flex flex-col -translate-x-full lg:translate-x-0 transition-transform duration-300">
        <div class="h-16 lg:h-20 flex items-center justify-between px-6 lg:px-8 border-b border-gray-100">
            <a href="{{ route('admin.dashboard') }}" class="font-display font-extrabold text-xl tracking-widest text-black">BARE BARTH</a>
            <button type="button" onclick="toggleSidebar(false)" aria-label="Tutup menu" class="lg:hidden w-9 h-9 -mr-2 flex items-center justify-center text-gray-500 hover:text-black">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            @foreach($menu as $item)
                @isset($item['route'])
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm transition-colors {{ $active ? 'bg-gray-100 text-black font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-black font-medium' }}">
                        <i class="fa-solid {{ $item['icon'] }} w-5 text-center"></i> {{ $item['label'] }}
                    </a>
                @else
                    <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest {{ $loop->first ? '' : 'pt-6' }} mb-3">{{ $item['label'] }}</p>
                @endisset
            @endforeach
        </nav>

        <div class="p-4 border-t border-gray-100 space-y-2">
            <a href="{{ route('home') }}" class="flex items-center justify-center gap-2 w-full px-4 py-3 bg-white border border-gray-200 rounded-lg text-sm font-semibold text-gray-600 hover:bg-gray-50 hover:text-black transition">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat Toko
            </a>
            <button type="button" onclick="openLogoutModal()" class="sm:hidden flex items-center justify-center gap-2 w-full px-4 py-3 rounded-lg text-sm font-semibold text-red-600 hover:bg-red-50 transition">
                <i class="fa-solid fa-power-off"></i> Logout
            </button>
        </div>
    </aside>

    {{-- KONTEN --}}
    <div class="lg:pl-64 min-h-screen flex flex-col">
        <header class="h-16 lg:h-20 bg-white/95 backdrop-blur border-b border-gray-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4 sticky top-0 z-20">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleSidebar(true)" aria-label="Buka menu" class="lg:hidden w-10 h-10 -ml-2 flex items-center justify-center text-gray-700 hover:text-black">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
                <h1 class="text-lg lg:text-xl font-bold text-black font-display truncate">@yield('page-title')</h1>
            </div>

            <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                <span class="text-sm font-medium text-gray-500 hidden md:block">{{ Auth::user()->name ?? 'Admin' }}</span>
                <div class="w-9 h-9 rounded-full bg-black text-white flex items-center justify-center font-bold text-sm">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="w-px h-6 bg-gray-300 hidden sm:block"></div>
                <button type="button" onclick="openLogoutModal()" class="hidden sm:block text-xs font-bold text-gray-500 hover:text-red-600 transition uppercase tracking-wider">
                    Logout
                </button>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-700 text-sm font-medium rounded-lg px-4 py-3 flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 text-sm font-medium rounded-lg px-4 py-3 flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- MODAL LOGOUT --}}
    <div id="logout-modal" class="fixed inset-0 z-[9999] bg-black/60 backdrop-blur-sm hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl w-full max-w-sm shadow-2xl p-6 sm:p-8 text-center animate-modal-pop relative">
            <div class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fa-solid fa-power-off text-2xl text-red-500"></i>
            </div>
            <h2 class="text-xl font-bold text-black mb-2 font-display">Konfirmasi Logout</h2>
            <p class="text-sm text-gray-500 mb-8 leading-relaxed">Apakah Anda yakin ingin keluar dari halaman Admin?</p>

            <div class="flex gap-3">
                <button type="button" onclick="closeLogoutModal()" class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-lg text-xs font-bold uppercase tracking-widest hover:bg-gray-200 transition">Batal</button>
                <form action="{{ route('logout') }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full bg-black text-white py-3 rounded-lg text-xs font-bold uppercase tracking-widest hover:bg-red-600 transition">Ya, Keluar</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar(open) {
            document.getElementById('sidebar').classList.toggle('-translate-x-full', !open);
            const backdrop = document.getElementById('sidebar-backdrop');
            backdrop.classList.toggle('opacity-0', !open);
            backdrop.classList.toggle('pointer-events-none', !open);
            document.body.classList.toggle('overflow-hidden', open);
        }
        function openLogoutModal() {
            toggleSidebar(false);
            const modal = document.getElementById('logout-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeLogoutModal() {
            const modal = document.getElementById('logout-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        document.getElementById('logout-modal').addEventListener('click', function (e) {
            if (e.target === this) closeLogoutModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { closeLogoutModal(); toggleSidebar(false); }
        });
    </script>
    @stack('scripts')
</body>
</html>

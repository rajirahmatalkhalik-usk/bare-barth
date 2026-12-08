@extends('admin.layouts.app')

@section('title', 'Pengguna')
@section('page-title', 'Pengguna')

@section('content')
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        @if($users->isEmpty())
            <p class="px-6 py-8 text-center text-gray-500 text-sm">Belum ada pengguna.</p>
        @else
            {{-- MOBILE --}}
            <ul class="divide-y divide-gray-100 md:hidden">
                @foreach($users as $user)
                    <li class="p-4 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center font-bold shrink-0">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-black truncate">{{ $user->name }}
                                <span class="ml-1 text-[9px] font-bold {{ $user->role == 'admin' ? 'text-black border-black' : 'text-gray-500 border-gray-300' }} border px-1.5 py-0.5 rounded uppercase tracking-wider align-middle">{{ $user->role == 'admin' ? 'Admin' : 'Customer' }}</span>
                            </p>
                            <p class="text-xs text-gray-500 truncate">{{ $user->email }}</p>
                            <p class="text-[10px] text-gray-400 mt-0.5">#{{ $user->id }} · Daftar {{ $user->created_at->format('d M Y') }} · {{ $user->orders_count }} pesanan</p>
                        </div>
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini?');" class="shrink-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" aria-label="Hapus {{ $user->name }}" class="w-10 h-10 rounded-lg text-red-600 hover:bg-red-50 flex items-center justify-center"><i class="fa-regular fa-trash-can"></i></button>
                        </form>
                    </li>
                @endforeach
            </ul>

            {{-- DESKTOP --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="bg-gray-50 text-[10px] uppercase tracking-widest text-gray-500 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 font-bold">ID</th>
                            <th class="px-6 py-4 font-bold">Nama</th>
                            <th class="px-6 py-4 font-bold">Email</th>
                            <th class="px-6 py-4 font-bold">Role</th>
                            <th class="px-6 py-4 font-bold">Pesanan</th>
                            <th class="px-6 py-4 font-bold">Tanggal Daftar</th>
                            <th class="px-6 py-4 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($users as $user)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-semibold text-black">#{{ $user->id }}</td>
                                <td class="px-6 py-4 font-semibold text-black">{{ $user->name }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $user->email }}</td>
                                <td class="px-6 py-4">
                                    @if($user->role == 'admin')
                                        <span class="text-[10px] font-bold text-black border border-black px-2 py-0.5 rounded uppercase tracking-wider">Admin</span>
                                    @else
                                        <span class="text-[10px] font-bold text-gray-500 border border-gray-300 px-2 py-0.5 rounded uppercase tracking-wider">Customer</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ $user->orders_count }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

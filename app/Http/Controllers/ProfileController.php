<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // Menampilkan halaman profil
    public function index()
    {
        // Ambil data user yang sedang login
        $user = Auth::user();
        return view('profile.index', compact('user'));
    }

    // Memperbarui data profil (Nama, Email, Phone, Alamat, Password)
    public function update(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'phone' => 'nullable|string|max:20',
            'street_address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
        ]);

        // 2. Update Data User
        $user = Auth::user();
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'full_address' => $request->street_address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
        ]);

        // 3. Update Password (Jika diisi)
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:6|confirmed'
            ]);

            $user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        return back()->with('success', __('Profile updated successfully!'));
    }

    // Menampilkan daftar semua pesanan pembeli
    public function orders()
    {
        $orders = Order::where('user_id', Auth::id())->withCount('items')->with('items')->latest()->get();
        return view('profile.orders', compact('orders'));
    }

    // Menampilkan detail satu pesanan (Tempat form Upload Bukti)
    public function orderDetail($id)
    {
        $order = Order::where('user_id', Auth::id())->with(['user', 'items.product'])->findOrFail($id);
        return view('profile.order-detail', compact('order'));
    }

    // Membatalkan pesanan yang belum dibayar (stok dikembalikan)
    public function cancelOrder($id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        if ($order->status !== 'pending') {
            return back()->with('error', __('Only orders awaiting payment can be cancelled.'));
        }

        $order->transitionTo('failed');
        return back()->with('success', __('Order #:id has been cancelled.', ['id' => $order->id]));
    }

    // Menandai pesanan selesai
    public function completeOrder($id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        if ($order->status == 'shipped') {
            $order->update(['status' => 'completed']);
            return back()->with('success', __('Order completed. Thank you!'));
        }

        return back()->with('error', __('This order cannot be completed yet.'));
    }
}

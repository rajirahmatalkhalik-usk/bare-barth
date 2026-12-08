<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Support\UserCart;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            $this->mergeGuestCart($request);

            // Kembali ke halaman yang dituju sebelum diminta login (mis. checkout)
            return redirect()->intended('/');
        }

        return back()->with('error', __('Incorrect email or password.'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'user'
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $this->mergeGuestCart($request);

        return redirect()->intended('/');
    }

    /** Pindahkan isi keranjang tamu (dari browser) ke keranjang akun yang baru login. */
    private function mergeGuestCart(Request $request): void
    {
        $items = json_decode((string) $request->input('guest_cart'), true);
        if (is_array($items) && $items) {
            UserCart::merge(Auth::user(), $items);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}

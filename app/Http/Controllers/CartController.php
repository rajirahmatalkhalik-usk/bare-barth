<?php

namespace App\Http\Controllers;

use App\Support\UserCart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /** Isi keranjang akun yang sedang login. */
    public function index(Request $request)
    {
        return response()->json(['items' => UserCart::items($request->user())]);
    }

    /** Simpan seluruh isi keranjang (dipanggil setiap kali keranjang berubah). */
    public function sync(Request $request)
    {
        $request->validate([
            'items' => 'present|array|max:100',
            'items.*.product_id' => 'required|integer',
            'items.*.qty' => 'required|integer|min:1|max:999',
        ]);

        UserCart::replace($request->user(), $request->input('items', []));

        return response()->json(['items' => UserCart::items($request->user())]);
    }
}

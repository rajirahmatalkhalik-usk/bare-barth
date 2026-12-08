<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Support\CartPricing;
use App\Support\Shipping;
use App\Support\UserCart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function index(Request $request)
    {
        // "Beli Sekarang" melewati keranjang: produk + jumlah dari URL
        $directItem = null;
        if ($request->filled('product_id')) {
            $product = Product::find($request->product_id);
            if ($product) {
                $directItem = [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'stock' => $product->stock,
                    'theme' => $product->theme,
                    'qty' => max(1, min((int) $request->input('qty', 1), max(1, $product->stock))),
                ];
            }
        }

        return view('checkout.index', [
            'directItem' => $directItem,
            'cartItems' => UserCart::items(Auth::user()),
            'user' => Auth::user(),
            'shipping' => Shipping::config(),
        ]);
    }

    public function directCheckout(Request $request, $id)
    {
        return redirect()->route('checkout', ['product_id' => $id, 'qty' => $request->input('qty', 1)]);
    }

    /** AJAX: hitung ulang ringkasan (validasi stok & voucher) tanpa membuat pesanan. */
    public function quote(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'city' => 'nullable|string|max:100',
            'courier' => 'nullable|string',
            'voucher_code' => 'nullable|string|max:50',
        ]);

        $cart = CartPricing::lines($request->input('items', []));
        $voucher = CartPricing::voucher($request->voucher_code, $cart['subtotal']);
        $afterDiscount = $cart['subtotal'] - $voucher['discount'];
        $shippingCost = $request->filled('city') && $request->filled('courier')
            ? Shipping::cost($request->city, $request->courier, $afterDiscount)
            : null;

        return response()->json([
            'items' => array_map(fn ($line) => [
                'id' => $line['product']->id,
                'title' => $line['product']->name,
                'number' => $line['product']->number,
                'price' => (int) $line['product']->price,
                'stock' => (int) $line['product']->stock,
                'theme' => $line['product']->theme,
                'qty' => $line['qty'],
            ], $cart['lines']),
            'subtotal' => $cart['subtotal'],
            'discount' => $voucher['discount'],
            'voucher' => $voucher['voucher'] ? [
                'code' => $voucher['voucher']->code,
                'label' => $voucher['voucher']->label(),
            ] : null,
            'free_shipping' => Shipping::isFree($afterDiscount),
            'shipping_cost' => $shippingCost,
            'total' => $afterDiscount + (int) $shippingCost,
        ]);
    }

    public function process(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer',
            'items.*.qty' => 'required|integer|min:1|max:99',
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'street_address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
            'courier' => 'required|string|in:' . implode(',', array_keys(Shipping::COURIERS)),
            'voucher_code' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:500',
        ]);

        $order = DB::transaction(function () use ($data) {
            $cart = CartPricing::lines($data['items'], lock: true);
            $voucher = CartPricing::voucher($data['voucher_code'] ?? null, $cart['subtotal'], lock: true);
            $afterDiscount = $cart['subtotal'] - $voucher['discount'];
            $shippingCost = Shipping::cost($data['city'], $data['courier'], $afterDiscount);
            $courier = Shipping::COURIERS[$data['courier']];

            $order = Order::create([
                'user_id' => Auth::id(),
                'recipient_name' => $data['name'],
                'phone' => $data['phone'],
                'subtotal' => $cart['subtotal'],
                'discount' => $voucher['discount'],
                'voucher_code' => $voucher['voucher']?->code,
                'shipping_cost' => $shippingCost,
                'total_price' => $afterDiscount + $shippingCost,
                'status' => 'pending',
                'shipping_address' => "{$data['street_address']}, {$data['city']} {$data['postal_code']}",
                'courier' => $data['courier'],
                'shipping' => $courier['name'] . ' - ' . Shipping::eta($data['courier']),
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($cart['lines'] as $line) {
                $product = $line['product'];
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_number' => $product->number,
                    'product_theme' => $product->theme,
                    'price' => $product->price,
                    'qty' => $line['qty'],
                    'subtotal' => $line['subtotal'],
                ]);
                $product->decrement('stock', $line['qty']);
            }

            $voucher['voucher']?->increment('used_count');

            return $order;
        });

        // Simpan alamat terakhir ke profil supaya checkout berikutnya lebih cepat
        Auth::user()->forceFill([
            'phone' => Auth::user()->phone ?: $data['phone'],
            'full_address' => $data['street_address'],
            'city' => $data['city'],
            'postal_code' => $data['postal_code'],
        ])->save();

        // Keluarkan produk yang sudah dipesan dari keranjang akun (hanya bila checkout dari keranjang)
        if ($request->boolean('from_cart')) {
            UserCart::removeProducts(Auth::user(), $order->items()->pluck('product_id')->filter()->all());
        }

        try {
            $order->update(['snap_token' => Snap::getSnapToken($this->snapParams($order))]);
        } catch (\Throwable $e) {
            Log::warning('Midtrans Snap gagal untuk order #' . $order->id . ': ' . $e->getMessage());
            return redirect()->route('user.order.detail', $order->id)
                ->with('error', __('Your order was placed, but online payment is currently unavailable. Please make a manual transfer and upload the proof of payment.'));
        }

        return redirect()->route('checkout.payment', $order->id);
    }

    public function payment($id)
    {
        $order = $this->ownedOrder($id)->load('items');

        if ($order->status !== 'pending' || ! $order->snap_token) {
            return redirect()->route('user.order.detail', $order->id);
        }

        return view('checkout.payment', compact('order'));
    }

    public function success($id)
    {
        $order = $this->ownedOrder($id);
        return view('checkout.success', ['order_id' => $order->id, 'order' => $order]);
    }

    public function uploadProof(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $order = $this->ownedOrder($id);
        if ($order->status !== 'pending') {
            return back()->with('error', __('Proof of payment can only be uploaded for orders awaiting payment.'));
        }

        if ($order->payment_proof) {
            Storage::disk('public')->delete($order->payment_proof);
        }
        $order->update([
            'payment_proof' => $request->file('payment_proof')->store('payment_proofs', 'public'),
        ]);

        return back()->with('success', __('Proof of payment uploaded! The admin will verify it shortly.'));
    }

    private function ownedOrder($id): Order
    {
        return Order::where('user_id', Auth::id())->findOrFail($id);
    }

    private function snapParams(Order $order): array
    {
        $order->loadMissing('items');

        $items = $order->items->map(fn ($item) => [
            'id' => 'P' . $item->product_id,
            'price' => $item->price,
            'quantity' => $item->qty,
            'name' => mb_substr($item->product_name, 0, 50),
        ])->all();

        if ($order->shipping_cost > 0) {
            $items[] = ['id' => 'SHIPPING', 'price' => $order->shipping_cost, 'quantity' => 1, 'name' => __('Shipping Cost')];
        }
        if ($order->discount > 0) {
            $items[] = ['id' => 'DISCOUNT', 'price' => -$order->discount, 'quantity' => 1, 'name' => 'Voucher ' . $order->voucher_code];
        }

        return [
            'transaction_details' => [
                'order_id' => 'ORDER-' . $order->id . '-' . time(),
                'gross_amount' => $order->total_price,
            ],
            'item_details' => $items,
            'customer_details' => [
                'first_name' => $order->recipient_name ?: Auth::user()->name,
                'email' => Auth::user()->email,
                'phone' => $order->phone,
            ],
        ];
    }
}

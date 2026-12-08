<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    /** Status pesanan yang sudah dibayar (dihitung sebagai pendapatan). */
    private const PAID = ['success', 'shipped', 'completed'];

    public function dashboard()
    {
        $totalRevenue = Order::whereIn('status', self::PAID)->sum('total_price');
        $revenueThisMonth = Order::whereIn('status', self::PAID)
            ->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)
            ->sum('total_price');
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $toShip = Order::where('status', 'success')->count();
        $totalProducts = Product::count();
        $recentOrders = Order::with('user')->latest()->take(5)->get();
        $lowStock = Product::where('stock', '<=', Product::LOW_STOCK)->orderBy('stock')->take(6)->get();
        $bestSellers = OrderItem::selectRaw('product_name, product_theme, SUM(qty) as sold, SUM(subtotal) as revenue')
            ->whereHas('order', fn ($q) => $q->whereIn('status', self::PAID))
            ->groupBy('product_name', 'product_theme')
            ->orderByDesc('sold')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalRevenue', 'revenueThisMonth', 'totalOrders', 'pendingOrders', 'toShip',
            'totalProducts', 'recentOrders', 'lowStock', 'bestSellers'
        ));
    }

    public function reports(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = Order::whereIn('status', self::PAID);

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        } elseif ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        } elseif ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $totalRevenue = (clone $query)->sum('total_price');
        $totalTransactions = (clone $query)->count();
        $averageOrderValue = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;

        $successfulOrders = $query->with('user')->latest()->get();
        $revenueThisMonth = Order::whereIn('status', self::PAID)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_price');

        return view('admin.reports', compact(
            'totalRevenue', 'totalTransactions', 'averageOrderValue',
            'revenueThisMonth', 'successfulOrders', 'startDate', 'endDate'
        ));
    }

    public function orders(Request $request)
    {
        $status = $request->input('status');
        $orders = Order::with('user')->withCount('items')
            ->when($status && isset(Order::STATUSES[$status]), fn ($q) => $q->where('status', $status))
            ->latest()->paginate(20)->withQueryString();
        $counts = Order::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.orders', compact('orders', 'status', 'counts'));
    }

    public function showOrder($id)
    {
        $order = Order::with(['user', 'items'])->findOrFail($id);
        return view('admin.order-detail', compact('order'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
        ]);

        $order = Order::findOrFail($id);

        if ($order->stock_restored && $request->status !== 'failed') {
            return back()->with('error', 'Pesanan ini sudah dibatalkan dan stoknya dikembalikan, sehingga tidak bisa diaktifkan lagi.');
        }

        $order->transitionTo($request->status);

        return back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    public function destroyOrder($id)
    {
        $order = Order::findOrFail($id);

        // Kembalikan stok jika pesanan belum dibatalkan
        if (! $order->stock_restored && in_array($order->status, ['pending', 'success'])) {
            $order->transitionTo('failed');
        }
        if ($order->payment_proof) {
            Storage::disk('public')->delete($order->payment_proof);
        }

        $order->delete();
        return redirect()->route('admin.orders')->with('success', 'Pesanan berhasil dihapus.');
    }

    public function users()
    {
        $users = User::withCount('orders')->latest()->get();
        return view('admin.users', compact('users'));
    }

    public function destroyUser($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }
        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    // ==========================================
    // PRODUK
    // ==========================================
    public function products(Request $request)
    {
        $search = $request->input('q');
        $filter = $request->input('filter');

        $products = Product::query()->withSold()
            ->when($search, fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', "%{$search}%")->orWhere('number', 'like', "%{$search}%")))
            ->when($filter === 'low', fn ($q) => $q->where('stock', '<=', Product::LOW_STOCK))
            ->when($filter === 'featured', fn ($q) => $q->where('is_featured', true))
            ->orderBy('number')
            ->paginate(20)->withQueryString();

        return view('admin.products', compact('products', 'search', 'filter'));
    }

    public function create()
    {
        return view('admin.product-create', ['product' => new Product(['gender' => 'Unisex', 'category' => 'woody'])]);
    }

    public function store(Request $request)
    {
        Product::create($this->validatedProduct($request));
        return redirect()->route('admin.products')->with('success', 'Produk baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.product-edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update($this->validatedProduct($request));
        return redirect()->route('admin.products')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect()->route('admin.products')->with('success', 'Produk berhasil dihapus.');
    }

    private function validatedProduct(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|string|max:10',
            'gender' => 'required|in:Unisex,Male,Female',
            'category' => ['required', Rule::in(array_keys(Product::FAMILIES))],
            'theme' => 'required|string|max:30',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'required|string',
            'top_notes' => 'nullable|string|max:255',
            'heart_notes' => 'nullable|string|max:255',
            'base_notes' => 'nullable|string|max:255',
        ]);
        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }

    // ==========================================
    // VOUCHER
    // ==========================================
    public function vouchers()
    {
        $vouchers = Voucher::latest()->get();
        return view('admin.vouchers', compact('vouchers'));
    }

    public function storeVoucher(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|alpha_dash|max:30|unique:vouchers,code',
            'description' => 'nullable|string|max:255',
            'type' => 'required|in:percent,fixed',
            'value' => 'required|integer|min:1' . ($request->type === 'percent' ? '|max:100' : ''),
            'min_purchase' => 'nullable|integer|min:0',
            'max_discount' => 'nullable|integer|min:1',
            'usage_limit' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date|after:today',
        ]);
        $data['code'] = strtoupper($data['code']);
        $data['min_purchase'] = $data['min_purchase'] ?? 0;

        Voucher::create($data);
        return back()->with('success', 'Voucher ' . $data['code'] . ' berhasil dibuat.');
    }

    public function toggleVoucher($id)
    {
        $voucher = Voucher::findOrFail($id);
        $voucher->update(['is_active' => ! $voucher->is_active]);
        return back()->with('success', 'Voucher ' . $voucher->code . ($voucher->is_active ? ' diaktifkan.' : ' dinonaktifkan.'));
    }

    public function destroyVoucher($id)
    {
        Voucher::findOrFail($id)->delete();
        return back()->with('success', 'Voucher berhasil dihapus.');
    }
}

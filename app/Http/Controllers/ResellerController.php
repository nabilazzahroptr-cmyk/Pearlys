<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash, DB, Schema};
use Illuminate\Support\Str;
use App\Models\{
    Product, ProductCategory, Category, Order, OrderItem, Review, Voucher, Warning, AppNotification, User, StoreChangeRequest, BackupLog
};

class ResellerController extends Controller
{
    private function myStore()
    {
        return User::findOrFail(Auth::id())->store;
    }

    // 1. DASHBOARD RESELLER
    public function dashboard()
    {
        $store = $this->myStore();

        $totalSales     = Order::where('store_id', $store->id)->where('payment_status', 'paid')->sum('subtotal');
        $totalProducts  = Product::where('store_id', $store->id)->count();
        $activeProducts = Product::where('store_id', $store->id)->where('is_active', true)->count();
        $newOrdersCount = Order::where('store_id', $store->id)->whereIn('status', ['pending_payment', 'processing'])->count();
        $completedCount = Order::where('store_id', $store->id)->where('status', 'completed')->count();
        $totalOrders    = Order::where('store_id', $store->id)->count();

        $recentOrders = Order::with(['user', 'items.product'])
            ->where('store_id', $store->id)
            ->latest()->take(5)->get();

        // Notifikasi Terbaru di Dashboard KHUSUS tentang orderan (maks 30 untuk scroll jika > 4)
        $orderNotifications = AppNotification::where('user_id', Auth::id())
            ->where('type', 'order')
            ->latest()->take(30)->get();

        // Semua produk yang dijual reseller (untuk grafik per produk & top 3 terlaris)
        $storeProducts = Product::where('store_id', $store->id)
            ->orderByDesc('sold_count')
            ->latest()
            ->get();

        $top3Products = $storeProducts->take(3);

        $chartMonths = [];
        $monthKeys = [];
        for ($i = 5; $i >= 0; $i--) {
            $d = now()->subMonths($i);
            $chartMonths[] = $d->translatedFormat('M Y');
            $monthKeys[]   = $d->format('Y-m');
        }

        $palette = ['#640D19', '#C9A24B', '#2E7D57'];
        $chartSeries = [];
        foreach ($top3Products as $idx => $prod) {
            $monthlyQty = [];
            foreach ($monthKeys as $ym) {
                [$y, $m] = explode('-', $ym);
                $qty = (int) OrderItem::where('product_id', $prod->id)
                    ->whereHas('order', fn($q) => $q->where('store_id', $store->id)
                        ->where('status', '!=', 'cancelled')
                        ->whereYear('created_at', $y)
                        ->whereMonth('created_at', $m))
                    ->sum('quantity');
                $monthlyQty[] = $qty;
            }
            if (array_sum($monthlyQty) === 0 && $prod->sold_count > 0) {
                $monthlyQty[5] = $prod->sold_count;
            }
            $chartSeries[] = [
                'label' => Str::limit($prod->name, 26),
                'data'  => $monthlyQty,
                'color' => $palette[$idx % 3],
            ];
        }

        // Grafik Perbandingan Produk yang Dijual Reseller (Terjual vs Stok saat ini)
        $productPerformance = $storeProducts->take(8)->map(function ($prod) use ($store) {
            $orderedQty = (int) OrderItem::where('product_id', $prod->id)
                ->whereHas('order', fn($q) => $q->where('store_id', $store->id)->where('status', '!=', 'cancelled'))
                ->sum('quantity');
            return [
                'label' => Str::limit($prod->name, 22),
                'sold'  => max((int) $prod->sold_count, $orderedQty),
                'stock' => (int) $prod->stock,
            ];
        })->values()->all();

        $lowStockCount = Product::where('store_id', $store->id)
            ->where('stock', '>', 0)
            ->whereColumn('stock', '<=', 'low_stock_threshold')
            ->count();

        return view('reseller.dashboard', compact(
            'store', 'totalSales', 'totalProducts', 'activeProducts',
            'newOrdersCount', 'completedCount', 'totalOrders', 'lowStockCount',
            'recentOrders', 'orderNotifications', 'chartMonths', 'chartSeries',
            'productPerformance', 'top3Products'
        ));
    }

    // HAPUS NOTIFIKASI (Satuan & Grup Orderan / Non-Orderan)
    public function deleteNotification(int $id)
    {
        AppNotification::where('user_id', Auth::id())->findOrFail($id)->delete();
        return back()->with('success', 'Notifikasi dihapus.');
    }

    public function clearNotifications(string $group)
    {
        $query = AppNotification::where('user_id', Auth::id());
        if ($group === 'order') {
            $query->where('type', 'order');
        } else {
            $query->where('type', '!=', 'order');
        }
        $query->delete();
        return back()->with('success', 'Semua notifikasi berhasil dibersihkan.');
    }

    // 2. TOKO SAYA / ETALASE (dengan ulasan customer)
    public function myStorePage(Request $request)
    {
        $store = $this->myStore();
        $catId = $request->get('category', 'all');
        $q     = $request->get('q', '');

        $query = Product::with(['productCategory', 'category', 'reviews.user'])
            ->where('store_id', $store->id)
            ->latest();

        if ($catId !== 'all') {
            $query->where('product_category_id', $catId);
        }
        if ($q) $query->where('name', 'like', "%$q%");

        $products       = $query->get();
        $categories     = ProductCategory::where('store_id', $store->id)->where('is_active', true)->orderBy('name')->get();
        $totalSold      = Product::where('store_id', $store->id)->sum('sold_count');
        $activeProducts = Product::where('store_id', $store->id)->where('is_active', true)->count();

        return view('reseller.store', compact('store', 'products', 'categories', 'catId', 'q', 'totalSold', 'activeProducts'));
    }

    // 3. KELOLA PRODUK TOKO
    public function products(Request $request)
    {
        $store  = $this->myStore();
        $card   = $request->get('card', 'all');
        $status = $request->get('status', 'all');
        $q      = $request->get('q', '');

        $base = Product::where('store_id', $store->id);
        $counts = [
            'total'        => (clone $base)->count(),
            'active'       => (clone $base)->where('is_active', true)->count(),
            'low_stock'    => (clone $base)->where('stock', '>', 0)->whereColumn('stock', '<=', 'low_stock_threshold')->count(),
            'out_of_stock' => (clone $base)->where('stock', '<=', 0)->count(),
            'best_seller'  => (clone $base)->where('sold_count', '>', 0)->count(),
        ];

        $query = Product::with(['productCategory', 'category'])->where('store_id', $store->id);

        if ($card === 'low_stock') {
            $query->where('stock', '>', 0)->whereColumn('stock', '<=', 'low_stock_threshold');
        } elseif ($card === 'out_of_stock') {
            $query->where('stock', '<=', 0);
        } elseif ($card === 'best_seller') {
            $query->orderByDesc('sold_count');
        }

        if ($status === 'active') $query->where('is_active', true);
        elseif ($status === 'inactive') $query->where('is_active', false);

        if ($q) {
            $query->where(fn($s) => $s->where('name', 'like', "%$q%")->orWhere('sku', 'like', "%$q%"));
        }

        $products          = $card === 'best_seller' ? $query->get() : $query->latest()->get();
        $generalCategories = Category::where('is_active', true)->where('type', 'general')->orderBy('name')->get();
        $productCategories = ProductCategory::withCount('products')->where('store_id', $store->id)->orderBy('name')->get();
        $top3Products      = Product::with(['productCategory', 'category'])
            ->where('store_id', $store->id)
            ->orderByDesc('sold_count')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        return view('reseller.products', compact(
            'store', 'products', 'generalCategories', 'productCategories', 'top3Products', 'counts', 'card', 'status', 'q'
        ));
    }

    public function storeProduct(Request $request)
    {
        $store = $this->myStore();
        $hasGeneralCats = Category::where('is_active', true)->where('type', 'general')->exists();

        $data = $request->validate([
            'name'                => 'required|string|max:160',
            'category_id'         => ($hasGeneralCats ? 'required' : 'nullable') . '|exists:categories,id',
            'product_category_id' => 'nullable|integer',
            'new_category_name'   => 'nullable|string|max:100',
            'material'            => 'nullable|string|max:120',
            'purity_karat'        => 'nullable|string|max:50',
            'weight_gram'         => 'required|numeric|min:0.1',
            'size_spec'           => 'nullable|string|max:160',
            'certificate_code'    => 'nullable|string|max:100',
            'packaging'           => 'nullable|string|max:160',
            'price'               => 'required|integer|min:1000',
            'compare_price'       => 'nullable|integer|min:0',
            'stock'               => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:1|max:10000',
            'description'         => 'required|string',
            'image'               => 'nullable|image|max:4096',
        ], [
            'category_id.required' => 'Kategori Umum (dari Super Admin) wajib dipilih.',
        ]);

        // Resolusi kategori produk toko milik reseller (opsional atau buat cepat)
        $prodCatId = null;
        if (!empty($data['new_category_name'])) {
            $newCat = ProductCategory::firstOrCreate(
                ['store_id' => $store->id, 'name' => trim($data['new_category_name'])],
                ['slug' => Str::slug($data['new_category_name']) . '-' . $store->id . '-' . rand(10, 99), 'is_active' => true]
            );
            $prodCatId = $newCat->id;
        } elseif (!empty($data['product_category_id'])) {
            $ownedCat = ProductCategory::where('store_id', $store->id)->find($data['product_category_id']);
            if ($ownedCat) {
                $prodCatId = $ownedCat->id;
            }
        }

        unset($data['new_category_name']);
        $data['store_id']            = $store->id;
        $data['category_id']         = $data['category_id'] ?? null;
        $data['product_category_id'] = $prodCatId;
        $data['compare_price']       = !empty($data['compare_price']) ? (int) $data['compare_price'] : null;
        $data['low_stock_threshold'] = !empty($data['low_stock_threshold']) ? (int) $data['low_stock_threshold'] : 5;
        $data['material']            = !empty($data['material']) ? $data['material'] : 'Emas 18K & Mutiara';
        $data['packaging']           = !empty($data['packaging']) ? trim($data['packaging']) : null;
        $data['certificate_code']    = !empty($data['certificate_code']) ? trim($data['certificate_code']) : null;
        $data['size_spec']           = !empty($data['size_spec']) ? trim($data['size_spec']) : null;
        $data['slug']                = Str::slug($data['name']) . '-' . rand(1000, 9999);
        $data['sku']                 = 'PRL-' . strtoupper(Str::random(5));
        $data['is_active']           = true;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        foreach (User::where('role', 'superadmin')->get() as $admin) {
            AppNotification::send(
                $admin->id,
                'Pengajuan Produk Baru — ' . $product->name,
                "{$store->store_name} menambahkan 1 produk baru pada etalase.",
                'product',
                null
            );
        }

        return back()->with('success', 'Produk perhiasan berhasil ditambahkan!');
    }

    public function updateProduct(Request $request, int $id)
    {
        $store   = $this->myStore();
        $product = Product::where('store_id', $store->id)->findOrFail($id);
        $hasGeneralCats = Category::where('is_active', true)->where('type', 'general')->exists();

        $data = $request->validate([
            'name'                => 'required|string|max:160',
            'category_id'         => ($hasGeneralCats ? 'required' : 'nullable') . '|exists:categories,id',
            'product_category_id' => 'nullable|integer',
            'material'            => 'nullable|string|max:120',
            'purity_karat'        => 'nullable|string|max:50',
            'weight_gram'         => 'required|numeric|min:0.1',
            'size_spec'           => 'nullable|string|max:160',
            'certificate_code'    => 'nullable|string|max:100',
            'packaging'           => 'nullable|string|max:160',
            'price'               => 'required|integer|min:1000',
            'compare_price'       => 'nullable|integer|min:0',
            'stock'               => 'nullable|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:1|max:10000',
            'description'         => 'required|string',
            'image'               => 'nullable|image|max:4096',
        ], [
            'category_id.required' => 'Kategori Umum (dari Super Admin) wajib dipilih.',
        ]);

        if (!empty($data['product_category_id'])) {
            $ownedCat = ProductCategory::where('store_id', $store->id)->find($data['product_category_id']);
            $data['product_category_id'] = $ownedCat ? $ownedCat->id : null;
        } else {
            $data['product_category_id'] = null;
        }

        if (!isset($data['stock']) || $data['stock'] === null) {
            unset($data['stock']);
        }
        if (!isset($data['low_stock_threshold']) || $data['low_stock_threshold'] === null) {
            unset($data['low_stock_threshold']);
        }

        $data['compare_price']    = !empty($data['compare_price']) ? (int) $data['compare_price'] : null;
        $data['material']         = !empty($data['material']) ? trim($data['material']) : ($product->material ?: 'Emas 18K & Mutiara');
        $data['packaging']        = !empty($data['packaging']) ? trim($data['packaging']) : null;
        $data['certificate_code'] = !empty($data['certificate_code']) ? trim($data['certificate_code']) : null;
        $data['size_spec']        = !empty($data['size_spec']) ? trim($data['size_spec']) : null;

        if (isset($data['low_stock_threshold'])) {
            $data['low_stock_threshold'] = max(1, (int) $data['low_stock_threshold']);
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        $product->update($data);
        return back()->with('success', 'Informasi produk berhasil diperbarui.');
    }

    public function adjustStock(Request $request, int $id)
    {
        $store   = $this->myStore();
        $product = Product::where('store_id', $store->id)->findOrFail($id);

        $data = $request->validate([
            'add_stock'           => 'nullable|integer|min:0|max:100000',
            'low_stock_threshold' => 'required|integer|min:1|max:10000',
        ]);

        $addStock  = (int) ($data['add_stock'] ?? 0);
        $threshold = (int) $data['low_stock_threshold'];
        $newStock  = $product->stock + $addStock;

        $product->update([
            'stock'               => $newStock,
            'low_stock_threshold' => $threshold,
        ]);

        // Kirim notifikasi langsung jika setelah batas diatur stok produk sudah berada di bawah batas
        if ($newStock > 0 && $newStock <= $threshold) {
            AppNotification::send(
                Auth::id(),
                'Peringatan Stok Menipis — ' . $product->name,
                "Stok produk \"{$product->name}\" saat ini {$newStock} pcs (≤ batas notifikasi {$threshold} pcs).",
                'stock_alert',
                route('reseller.products', ['card' => 'low_stock'])
            );
        }

        $msg = $addStock > 0
            ? "Stok \"{$product->name}\" ditambah +{$addStock} pcs (Total: {$newStock} pcs). Batas notifikasi stok menipis: ≤ {$threshold} pcs."
            : "Batas notifikasi stok menipis untuk \"{$product->name}\" diatur menjadi ≤ {$threshold} pcs.";

        return back()->with('success', $msg);
    }

    public function storeProductCategory(Request $request)
    {
        $store = $this->myStore();
        $data  = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'image'       => 'nullable|image|max:4096',
        ]);

        $exists = ProductCategory::where('store_id', $store->id)
            ->whereRaw('LOWER(name) = ?', [strtolower(trim($data['name']))])
            ->exists();
        if ($exists) {
            return back()->with('error', 'Kategori produk dengan nama tersebut sudah ada di toko Anda.');
        }

        $imgPath = $request->hasFile('image') ? $request->file('image')->store('product_categories', 'public') : null;

        ProductCategory::create([
            'store_id'    => $store->id,
            'name'        => trim($data['name']),
            'slug'        => Str::slug($data['name']) . '-' . $store->id . '-' . rand(10, 99),
            'description' => $data['description'] ?? null,
            'image'       => $imgPath,
            'is_active'   => true,
        ]);

        return back()->with('success', 'Kategori produk baru berhasil dibuat!');
    }

    public function updateProductCategory(Request $request, int $id)
    {
        $store = $this->myStore();
        $cat   = ProductCategory::where('store_id', $store->id)->findOrFail($id);

        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'image'       => 'nullable|image|max:4096',
        ]);

        $updateData = [
            'name'        => trim($data['name']),
            'slug'        => Str::slug($data['name']) . '-' . $store->id . '-' . $cat->id,
            'description' => $data['description'] ?? null,
        ];

        if ($request->hasFile('image')) {
            $updateData['image'] = $request->file('image')->store('product_categories', 'public');
        }

        $cat->update($updateData);
        return back()->with('success', 'Kategori produk berhasil diperbarui.');
    }

    public function deleteProductCategory(int $id)
    {
        $store = $this->myStore();
        $cat   = ProductCategory::where('store_id', $store->id)->findOrFail($id);
        $cat->delete();
        return back()->with('success', 'Kategori produk dihapus.');
    }

    public function toggleProduct(int $id)
    {
        $product = Product::where('store_id', $this->myStore()->id)->findOrFail($id);
        $product->update(['is_active' => !$product->is_active]);
        return back()->with('success', "Produk \"{$product->name}\" kini " . ($product->is_active ? 'Aktif di etalase' : 'Dinonaktifkan') . '.');
    }

    public function deleteProduct(int $id)
    {
        Product::where('store_id', $this->myStore()->id)->findOrFail($id)->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }

    // 4. KELOLA PESANAN & PENGIRIMAN
    public function orders(Request $request)
    {
        $store  = $this->myStore();
        $status = $request->get('status', 'all');
        $q      = $request->get('q', '');

        $base = Order::where('store_id', $store->id);
        $counts = [
            'pending_payment' => (clone $base)->where('status', 'pending_payment')->count(),
            'processing'      => (clone $base)->where('status', 'processing')->count(),
            'ready_to_ship'   => (clone $base)->where('status', 'ready_to_ship')->count(),
            'shipped'         => (clone $base)->where('status', 'shipped')->count(),
            'completed'       => (clone $base)->where('status', 'completed')->count(),
            'cancelled'       => (clone $base)->where('status', 'cancelled')->count(),
        ];

        $query = Order::with(['user', 'items.product'])->where('store_id', $store->id)->latest();
        if ($status !== 'all') $query->where('status', $status);
        if ($q) {
            $query->where(fn($s) => $s->where('order_number', 'like', "%$q%")->orWhere('tracking_number', 'like', "%$q%"));
        }

        $orders = $query->get();
        return view('reseller.orders', compact('store', 'orders', 'counts', 'status', 'q'));
    }

    public function acceptOrder(int $id)
    {
        $order = Order::where('store_id', $this->myStore()->id)->findOrFail($id);
        $resi  = $order->tracking_number ?: 'PRL-RESI-' . date('Y') . str_pad($order->id, 4, '0', STR_PAD_LEFT);
        $order->update(['status' => 'processing', 'tracking_number' => $resi]);
        AppNotification::send($order->user_id, 'Pesanan Diproses Penjual', "Pesanan {$order->order_number} sedang disiapkan dengan resi {$resi}.", 'order', route('customer.orders'));
        return back()->with('success', "Pesanan diterima & nomor resi {$resi} diterbitkan.");
    }

    public function markReadyToShip(int $id)
    {
        $order = Order::where('store_id', $this->myStore()->id)->findOrFail($id);
        $resi  = $order->tracking_number ?: 'PRL-RESI-' . date('Y') . str_pad($order->id, 4, '0', STR_PAD_LEFT);
        $order->update(['status' => 'ready_to_ship', 'tracking_number' => $resi]);
        AppNotification::send($order->user_id, 'Pesanan Siap Kirim', "Pesanan {$order->order_number} selesai dikemas (Resi: {$resi}).", 'order', route('customer.orders'));
        return back()->with('success', 'Pesanan selesai dikemas dan berstatus Siap Kirim.');
    }

    public function shipOrder(int $id)
    {
        $order = Order::where('store_id', $this->myStore()->id)->findOrFail($id);
        $order->update(['status' => 'shipped', 'shipped_at' => now()]);
        AppNotification::send($order->user_id, 'Pesanan Dalam Pengiriman!', "Pesanan {$order->order_number} telah diserahkan ke kurir ({$order->courier}).", 'order', route('customer.orders'));
        return back()->with('success', 'Paket diserahkan ke kurir! Status berubah menjadi Dikirim.');
    }

    public function markCompleted(int $id)
    {
        $order = Order::where('store_id', $this->myStore()->id)->findOrFail($id);
        $order->update(['status' => 'completed', 'completed_at' => now()]);
        foreach ($order->items as $item) {
            $item->product?->increment('sold_count', $item->quantity);
        }
        AppNotification::send($order->user_id, 'Pesanan Selesai', "Pesanan {$order->order_number} telah selesai. Silakan berikan ulasan Anda.", 'order', route('customer.orders'));
        return back()->with('success', 'Pesanan ditandai selesai.');
    }

    public function shippingLabel(int $id)
    {
        $order = Order::with(['store', 'items'])->where('store_id', $this->myStore()->id)->findOrFail($id);
        return view('reseller.shipping-label', compact('order'));
    }

    // 5. TRANSAKSI TOKO BULANAN + EXPORT EXCEL RESMI
    public function transactions(Request $request)
    {
        $store  = $this->myStore();
        $month  = $request->get('month', now()->format('Y-m'));
        $status = $request->get('status', 'all');
        $q      = $request->get('q', '');

        $query = Order::with('user')->where('store_id', $store->id)->latest();
        if ($month !== 'all' && preg_match('/^\d{4}-\d{2}$/', $month)) {
            [$y, $m] = explode('-', $month);
            $query->whereYear('created_at', $y)->whereMonth('created_at', $m);
        }

        $allMonthOrders = (clone $query)->get();
        $totalIncome = $allMonthOrders->where('payment_status', 'paid')->sum('subtotal');
        $paidCount   = $allMonthOrders->where('payment_status', 'paid')->count();
        $unpaidCount = $allMonthOrders->where('payment_status', 'unpaid')->count();
        $refundCount = $allMonthOrders->where('payment_status', 'refunded')->count();

        if ($status !== 'all') $query->where('payment_status', $status);
        if ($q) {
            $query->where(fn($s) => $s->where('order_number', 'like', "%$q%")
                ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%$q%")));
        }

        $orders = $query->get();
        return view('reseller.transactions', compact(
            'store', 'orders', 'month', 'status', 'q',
            'totalIncome', 'paidCount', 'unpaidCount', 'refundCount'
        ));
    }

    public function exportTransactionsExcel(Request $request)
    {
        $store = $this->myStore();
        $month = $request->get('month', now()->format('Y-m'));

        $query = Order::with('user')->where('store_id', $store->id)->latest();
        $periodLabel = 'Semua Periode';
        if ($month !== 'all' && preg_match('/^\d{4}-\d{2}$/', $month)) {
            [$y, $m] = explode('-', $month);
            $query->whereYear('created_at', $y)->whereMonth('created_at', $m);
            $periodLabel = \Carbon\Carbon::createFromDate($y, $m, 1)->translatedFormat('F Y');
        }
        $orders = $query->get();
        $totalPaid = $orders->where('payment_status', 'paid')->sum('subtotal');

        $html = view('reseller.exports.transactions-excel', compact('store', 'orders', 'periodLabel', 'totalPaid'))->render();

        return response($html, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Laporan-Transaksi-' . Str::slug($store->store_name) . '-' . $month . '.xls"',
        ]);
    }

    // 6. LAPORAN PENJUALAN + EXPORT PDF & EXCEL RESMI
    private function buildSalesReportData(string $period): array
    {
        $store = $this->myStore();
        $query = Order::with(['items.product.category'])->where('store_id', $store->id)->where('payment_status', 'paid');

        $periodLabel = 'Bulanan (' . now()->translatedFormat('F Y') . ')';
        if ($period === 'daily') {
            $query->whereDate('created_at', today());
            $periodLabel = 'Harian (' . now()->translatedFormat('d F Y') . ')';
        } elseif ($period === 'weekly') {
            $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
            $periodLabel = 'Mingguan (' . now()->startOfWeek()->format('d M') . ' – ' . now()->endOfWeek()->format('d M Y') . ')';
        } else {
            $query->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month);
        }

        $orders         = $query->get();
        $grossSales     = $orders->sum('subtotal');
        $commissionSum  = $orders->sum('commission_amount');
        $discountSum    = $orders->sum('store_discount');
        $netIncome      = max(0, $grossSales - $commissionSum - $discountSum);
        $completedCount = $orders->where('status', 'completed')->count();
        $totalOrders    = max(1, $orders->count());
        $completionRate = round(($completedCount / $totalOrders) * 100, 1);

        $productRows = [];
        $totalQtySold = 0;
        foreach ($orders as $o) {
            foreach ($o->items as $it) {
                $totalQtySold += $it->quantity;
                $pid = $it->product_id;
                if (!isset($productRows[$pid])) {
                    $productRows[$pid] = [
                        'name'     => $it->product_name,
                        'category' => $it->product?->category?->name ?? 'Perhiasan',
                        'qty'      => 0,
                        'price'    => $it->price,
                        'subtotal' => 0,
                        'image'    => $it->product?->image,
                    ];
                }
                $productRows[$pid]['qty']      += $it->quantity;
                $productRows[$pid]['subtotal'] += $it->subtotal;
            }
        }
        usort($productRows, fn($a, $b) => $b['subtotal'] <=> $a['subtotal']);

        $weeks = [];
        for ($w = 3; $w >= 0; $w--) {
            $start = now()->subWeeks($w)->startOfWeek();
            $end   = now()->subWeeks($w)->endOfWeek();
            $val   = (int) Order::where('store_id', $store->id)->where('payment_status', 'paid')->whereBetween('created_at', [$start, $end])->sum('subtotal');
            $weeks[] = ['label' => 'Mg ' . (4 - $w), 'value' => $val];
        }
        $maxWeek = max(1, collect($weeks)->max('value'));

        $docNumber = 'RPT-SLR-' . now()->format('Y-m') . '-' . str_pad($store->id, 3, '0', STR_PAD_LEFT);

        return compact(
            'store', 'period', 'periodLabel', 'grossSales', 'netIncome', 'commissionSum',
            'totalQtySold', 'completedCount', 'completionRate', 'productRows', 'weeks', 'maxWeek', 'docNumber'
        );
    }

    public function reports(Request $request)
    {
        $period = $request->get('period', 'monthly');
        return view('reseller.reports', $this->buildSalesReportData($period));
    }

    public function exportSalesExcel(Request $request)
    {
        $data = $this->buildSalesReportData($request->get('period', 'monthly'));
        $html = view('reseller.exports.sales-excel', $data)->render();

        return response($html, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Laporan-Penjualan-' . Str::slug($data['store']->store_name) . '-' . now()->format('Ymd') . '.xls"',
        ]);
    }

    public function exportSalesPdf(Request $request)
    {
        $data = $this->buildSalesReportData($request->get('period', 'monthly'));
        return view('reseller.exports.sales-pdf', $data);
    }

    // 7. PERINGATAN ADMIN
    public function warnings()
    {
        $store    = $this->myStore();
        $warnings = Warning::where('store_id', $store->id)->latest()->get();
        return view('reseller.warnings', compact('store', 'warnings'));
    }

    public function submitClarification(Request $request, int $id)
    {
        $warning = Warning::where('store_id', $this->myStore()->id)->findOrFail($id);
        $request->validate([
            'clarification_text'  => 'required|string',
            'clarification_photo' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $photo = $request->hasFile('clarification_photo')
            ? $request->file('clarification_photo')->store('clarifications', 'public')
            : $warning->clarification_photo;

        $warning->update([
            'clarification_text'  => $request->clarification_text,
            'clarification_photo' => $photo,
            'status'              => 'clarified',
        ]);

        foreach (User::where('role', 'superadmin')->get() as $admin) {
            AppNotification::send($admin->id, 'Klarifikasi Peringatan Masuk', "Toko {$this->myStore()->store_name} mengirim klarifikasi: {$warning->title}", 'warning', route('superadmin.complaints'));
        }

        return back()->with('success', 'Klarifikasi berhasil dikirim ke Super Admin.');
    }

    // 8. RESPON KOMENTAR & ULASAN CUSTOMER
    public function reviews(Request $request)
    {
        $store  = $this->myStore();
        $rating = $request->get('rating', 'all');
        $filter = $request->get('filter', 'all');
        $q      = $request->get('q', '');

        $base = Review::whereHas('product', fn($p) => $p->where('store_id', $store->id));
        $counts = [
            'all'        => (clone $base)->count(),
            'unreplied'  => (clone $base)->whereNull('seller_reply')->count(),
            'with_media' => (clone $base)->whereNotNull('media_path')->count(),
        ];

        $query = Review::with(['product', 'user', 'order'])
            ->whereHas('product', fn($p) => $p->where('store_id', $store->id))
            ->latest();

        if ($rating !== 'all' && in_array((int)$rating, [1, 2, 3, 4, 5])) {
            $query->where('rating', (int)$rating);
        }
        if ($filter === 'unreplied') {
            $query->whereNull('seller_reply');
        } elseif ($filter === 'with_media') {
            $query->whereNotNull('media_path');
        }
        if ($q) {
            $query->where(fn($s) => $s->where('comment', 'like', "%$q%")
                ->orWhereHas('product', fn($p) => $p->where('name', 'like', "%$q%"))
                ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%$q%")));
        }

        $reviews = $query->get();
        return view('reseller.reviews', compact('store', 'reviews', 'counts', 'rating', 'filter', 'q'));
    }

    public function replyReview(Request $request, int $id)
    {
        $store  = $this->myStore();
        $review = Review::with('product')
            ->whereHas('product', fn($p) => $p->where('store_id', $store->id))
            ->findOrFail($id);

        $request->validate(['seller_reply' => 'required|string|max:1500']);

        $review->update([
            'seller_reply' => $request->seller_reply,
            'replied_at'   => now(),
        ]);

        AppNotification::send(
            $review->user_id,
            "Balasan dari {$store->store_name}",
            "Penjual membalas ulasan Anda pada produk {$review->product->name}.",
            'info',
            route('product.detail', $review->product->slug)
        );

        return back()->with('success', 'Balasan komentar berhasil dikirim dan tampil di halaman produk!');
    }

    // 9. PENGATURAN TOKO, AJUKAN PERUBAHAN INFO TOKO & VOUCHER TOKO
    public function settings()
    {
        $store          = $this->myStore();
        $vouchers       = Voucher::where('store_id', $store->id)->latest()->get();
        $changeRequests = StoreChangeRequest::where('store_id', $store->id)->latest()->take(5)->get();
        $categories     = Category::where('is_active', true)->where('type', 'store')->orderBy('name')->get();
        if ($categories->isEmpty()) {
            $categories = Category::where('is_active', true)->orderBy('name')->get();
        }
        $backupLogs     = BackupLog::where('user_id', Auth::id())->latest()->take(15)->get();

        return view('reseller.settings', compact('store', 'vouchers', 'changeRequests', 'categories', 'backupLogs'));
    }

    // BACKUP DATA KHUSUS TOKO RESELLER (TERISOLASI PER TOKO)
    public function downloadStoreBackup(Request $request)
    {
        $store = $this->myStore();

        $orderIds   = Order::where('store_id', $store->id)->pluck('id')->toArray();
        $productIds = Product::where('store_id', $store->id)->pluck('id')->toArray();

        $tablesData = [
            'store'       => DB::table('stores')->where('id', $store->id)->get()->map(fn($r) => (array) $r)->toArray(),
            'products'    => DB::table('products')->where('store_id', $store->id)->get()->map(fn($r) => (array) $r)->toArray(),
            'vouchers'    => DB::table('vouchers')->where('store_id', $store->id)->get()->map(fn($r) => (array) $r)->toArray(),
            'orders'      => DB::table('orders')->where('store_id', $store->id)->get()->map(fn($r) => (array) $r)->toArray(),
            'order_items' => count($orderIds) ? DB::table('order_items')->whereIn('order_id', $orderIds)->get()->map(fn($r) => (array) $r)->toArray() : [],
            'reviews'     => count($productIds) ? DB::table('reviews')->whereIn('product_id', $productIds)->get()->map(fn($r) => (array) $r)->toArray() : [],
        ];

        $totalRecords = array_sum(array_map('count', $tablesData));
        $checksum     = hash('sha256', json_encode($tablesData));
        $fileName     = 'pearlys_toko_' . Str::slug($store->store_name) . '_' . now()->format('Ymd_His') . '.json';

        $payload = [
            'app'             => 'Pearlys Seller Backup',
            'scope'           => 'reseller_store',
            'store_id'        => $store->id,
            'store_name'      => $store->store_name,
            'exported_at'     => now()->toIso8601String(),
            'exported_by'     => Auth::user()->name . ' (' . Auth::user()->email . ')',
            'ip_address'      => $request->ip(),
            'total_records'   => $totalRecords,
            'checksum_sha256' => $checksum,
            'tables'          => $tablesData,
        ];

        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        BackupLog::create([
            'user_id'         => Auth::id(),
            'actor_name'      => Auth::user()->name,
            'action_type'     => 'backup',
            'file_name'       => $fileName,
            'file_size_bytes' => strlen($json),
            'total_records'   => $totalRecords,
            'checksum_sha256' => $checksum,
            'ip_address'      => $request->ip(),
            'user_agent'      => Str::limit($request->userAgent() ?? 'Unknown', 180),
            'status'          => 'success',
            'notes'           => "Backup penuh data toko {$store->store_name} berhasil diunduh.",
        ]);

        return response()->streamDownload(function () use ($json) {
            echo $json;
        }, $fileName, ['Content-Type' => 'application/json']);
    }

    // PULIHKAN DATA KHUSUS TOKO RESELLER
    public function restoreStoreBackup(Request $request)
    {
        $request->validate([
            'backup_file'       => 'required|file|max:25600',
            'confirmation_text' => 'required|string',
        ]);

        if (trim($request->confirmation_text) !== 'Ya, saya ingin memulihkan data') {
            return back()->with('error', 'Kalimat konfirmasi salah! Ketik persis: Ya, saya ingin memulihkan data');
        }

        $store   = $this->myStore();
        $file    = $request->file('backup_file');
        $payload = json_decode(file_get_contents($file->getRealPath()), true);

        if (!is_array($payload) || ($payload['scope'] ?? '') !== 'reseller_store' || empty($payload['tables']) || empty($payload['checksum_sha256'])) {
            return back()->with('error', 'File bukan file backup toko resmi Pearlys.');
        }

        if ((int) ($payload['store_id'] ?? 0) !== (int) $store->id) {
            return back()->with('error', 'File backup ini bukan milik toko Anda. Pemulihan ditolak.');
        }

        $recalculated = hash('sha256', json_encode($payload['tables']));
        if (!hash_equals($payload['checksum_sha256'], $recalculated)) {
            BackupLog::create([
                'user_id'         => Auth::id(),
                'actor_name'      => Auth::user()->name,
                'action_type'     => 'restore',
                'file_name'       => $file->getClientOriginalName(),
                'file_size_bytes' => $file->getSize(),
                'total_records'   => 0,
                'checksum_sha256' => $recalculated,
                'ip_address'      => $request->ip(),
                'user_agent'      => Str::limit($request->userAgent() ?? 'Unknown', 180),
                'status'          => 'failed',
                'notes'           => 'Pemulihan gagal: Integritas file tidak cocok (file rusak/dimodifikasi).',
            ]);
            return back()->with('error', 'Integritas file backup tidak valid. Pemulihan dibatalkan.');
        }

        $restored = 0;
        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            // 1. Pulihkan info toko
            if (!empty($payload['tables']['store'][0])) {
                $stRow = $payload['tables']['store'][0];
                unset($stRow['id'], $stRow['user_id']);
                DB::table('stores')->where('id', $store->id)->update($stRow);
                $restored++;
            }

            // 2. Pulihkan Produk toko ini
            $oldProdIds = DB::table('products')->where('store_id', $store->id)->pluck('id')->toArray();
            if (count($oldProdIds)) DB::table('reviews')->whereIn('product_id', $oldProdIds)->delete();
            DB::table('products')->where('store_id', $store->id)->delete();
            foreach ($payload['tables']['products'] ?? [] as $row) {
                $row['store_id'] = $store->id;
                DB::table('products')->insert($row);
                $restored++;
            }

            // 3. Pulihkan Voucher toko ini
            DB::table('vouchers')->where('store_id', $store->id)->delete();
            foreach ($payload['tables']['vouchers'] ?? [] as $row) {
                $row['store_id'] = $store->id;
                DB::table('vouchers')->insert($row);
                $restored++;
            }

            // 4. Pulihkan Order & Order Items toko ini
            $oldOrderIds = DB::table('orders')->where('store_id', $store->id)->pluck('id')->toArray();
            if (count($oldOrderIds)) DB::table('order_items')->whereIn('order_id', $oldOrderIds)->delete();
            DB::table('orders')->where('store_id', $store->id)->delete();
            foreach ($payload['tables']['orders'] ?? [] as $row) {
                $row['store_id'] = $store->id;
                DB::table('orders')->insert($row);
                $restored++;
            }
            foreach ($payload['tables']['order_items'] ?? [] as $row) {
                DB::table('order_items')->insert($row);
                $restored++;
            }

            // 5. Pulihkan Reviews produk toko ini
            foreach ($payload['tables']['reviews'] ?? [] as $row) {
                DB::table('reviews')->insert($row);
                $restored++;
            }

            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            BackupLog::create([
                'user_id'         => Auth::id(),
                'actor_name'      => Auth::user()->name,
                'action_type'     => 'restore',
                'file_name'       => $file->getClientOriginalName(),
                'file_size_bytes' => $file->getSize(),
                'total_records'   => $restored,
                'checksum_sha256' => $recalculated,
                'ip_address'      => $request->ip(),
                'user_agent'      => Str::limit($request->userAgent() ?? 'Unknown', 180),
                'status'          => 'success',
                'notes'           => 'Data toko berhasil dipulihkan dari backup tanggal ' . ($payload['exported_at'] ?? '-'),
            ]);

            return back()->with('success', "Pemulihan data toko berhasil! {$restored} baris data telah dikembalikan.");
        } catch (\Throwable $e) {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            return back()->with('error', 'Gagal memulihkan data toko: ' . $e->getMessage());
        }
    }

    // HAPUS AKUN RESELLER / TOKO PERMANEN (Data Reseller Dihapus Total, Akun Customer Tetap Aktif!)
    public function deleteResellerAccount(Request $request)
    {
        $request->validate([
            'current_password'  => 'required',
            'confirmation_text' => 'required|string',
        ]);

        if (trim($request->confirmation_text) !== 'Ya, saya ingin menghapus toko') {
            return back()->with('error', 'Kalimat konfirmasi tidak cocok! Ketik persis: Ya, saya ingin menghapus toko');
        }

        $user = User::findOrFail(Auth::id());
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Password yang Anda masukkan salah.');
        }

        $store     = $this->myStore();
        $storeName = $store->store_name;

        DB::transaction(function () use ($store, $user) {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            $productIds = DB::table('products')->where('store_id', $store->id)->pluck('id')->toArray();
            $orderIds   = DB::table('orders')->where('store_id', $store->id)->pluck('id')->toArray();
            $convIds    = DB::table('conversations')->where('store_id', $store->id)->pluck('id')->toArray();

            if (count($productIds)) {
                DB::table('carts')->whereIn('product_id', $productIds)->delete();
                DB::table('wishlists')->whereIn('product_id', $productIds)->delete();
                DB::table('reviews')->whereIn('product_id', $productIds)->delete();
            }
            if (count($orderIds)) {
                DB::table('order_items')->whereIn('order_id', $orderIds)->delete();
                DB::table('order_claims')->whereIn('order_id', $orderIds)->delete();
            }
            if (count($convIds)) {
                DB::table('messages')->whereIn('conversation_id', $convIds)->delete();
                DB::table('conversations')->whereIn('id', $convIds)->delete();
            }

            DB::table('vouchers')->where('store_id', $store->id)->delete();
            DB::table('warnings')->where('store_id', $store->id)->delete();
            DB::table('store_change_requests')->where('store_id', $store->id)->delete();
            DB::table('orders')->where('store_id', $store->id)->delete();
            DB::table('products')->where('store_id', $store->id)->delete();
            DB::table('stores')->where('id', $store->id)->delete();

            // Kembalikan role user menjadi customer agar akun customer tetap bisa digunakan!
            $user->update(['role' => 'customer']);

            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        });

        foreach (User::where('role', 'superadmin')->get() as $admin) {
            AppNotification::send(
                $admin->id,
                'Toko Seller Dihapus Permanen',
                "Pemilik {$user->name} telah menghapus toko \"{$storeName}\". Akun kembali menjadi Customer.",
                'umkm',
                route('superadmin.stores')
            );
        }

        return redirect()->route('home')
            ->with('success', "Seluruh data toko \"{$storeName}\" telah dihapus permanen dan tidak lagi tampil di Pearlys. Akun Customer Anda tetap aktif dan bisa digunakan berbelanja.");
    }

    public function updateStoreDescription(Request $request)
    {
        $store = $this->myStore();
        $data = $request->validate([
            'description' => 'required|string|max:1000',
            'logo'        => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('store_logos', 'public');
        }

        $store->update($data);
        return back()->with('success', 'Deskripsi & foto profil toko berhasil diperbarui.');
    }

    public function requestStoreChange(Request $request)
    {
        $store = $this->myStore();
        $data = $request->validate([
            'new_business_name' => 'required|string|max:150',
            'new_store_name'    => 'required|string|max:150',
            'new_category_name' => 'required|string|max:100',
            'new_owner_name'    => 'required|string|max:120',
            'new_phone'         => 'required|string|max:25',
            'new_province'      => 'required|string|max:100',
            'new_city'          => 'required|string|max:100',
            'new_address'       => 'required|string|max:500',
            'reason'            => 'required|string|max:500',
            'supporting_doc'    => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
        ]);

        if ($request->hasFile('supporting_doc')) {
            $data['supporting_doc'] = $request->file('supporting_doc')->store('umkm_docs', 'public');
        }

        $data['store_id'] = $store->id;
        $data['user_id']  = Auth::id();
        $changeReq = StoreChangeRequest::create($data);

        foreach (User::where('role', 'superadmin')->get() as $admin) {
            AppNotification::send(
                $admin->id,
                'Pengajuan Perubahan Data Toko — ' . $store->store_name,
                "Mengajukan perubahan ke: {$data['new_store_name']} ({$data['new_business_name']}). Alasan: {$data['reason']}",
                'umkm',
                route('superadmin.store_changes', ['focus' => $changeReq->id])
            );
        }

        AppNotification::send(
            Auth::id(),
            'Pengajuan Perubahan Informasi Toko Terkirim',
            "Pengajuan perubahan data toko \"{$data['new_store_name']}\" sedang ditinjau Super Admin.",
            'store_change',
            route('reseller.settings')
        );

        return back()->with('success', 'Pengajuan perubahan informasi toko berhasil dikirim ke Super Admin untuk diverifikasi.');
    }

    public function updateOperational(Request $request)
    {
        $store = $this->myStore();
        $store->update([
            'is_open'         => $request->boolean('is_open', true),
            'active_couriers' => $request->input('active_couriers', $store->active_couriers),
        ]);
        return back()->with('success', 'Pengaturan operasional & ekspedisi toko disimpan.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:6|confirmed',
        ]);

        $user = User::findOrFail(Auth::id());
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Password lama tidak sesuai.');
        }
        $user->update(['password' => Hash::make($request->password)]);
        return back()->with('success', 'Password akun seller berhasil diperbarui.');
    }

    public function storeVoucher(Request $request)
    {
        $store = $this->myStore();
        $data = $request->validate([
            'code'           => 'required|string|max:30|unique:vouchers,code',
            'name'           => 'required|string|max:120',
            'discount_type'  => 'required|in:percent,fixed',
            'discount_value' => 'required|integer|min:1',
            'min_purchase'   => 'required|integer|min:0',
            'quota'          => 'required|integer|min:1',
            'end_date'       => 'required|date',
        ]);
        $data['store_id']   = $store->id;
        $data['code']       = strtoupper($data['code']);
        $data['start_date'] = now()->toDateString();
        $data['scope']      = 'Khusus Toko ' . $store->store_name;
        Voucher::create($data);
        return back()->with('success', 'Voucher toko berhasil dibuat.');
    }

    public function updateVoucher(Request $request, int $id)
    {
        $voucher = Voucher::where('store_id', $this->myStore()->id)->findOrFail($id);
        $data = $request->validate([
            'code'           => 'required|string|max:30|unique:vouchers,code,' . $voucher->id,
            'name'           => 'required|string|max:120',
            'discount_type'  => 'required|in:percent,fixed',
            'discount_value' => 'required|integer|min:1',
            'min_purchase'   => 'required|integer|min:0',
            'quota'          => 'required|integer|min:1',
            'end_date'       => 'required|date',
        ]);
        $data['code'] = strtoupper($data['code']);
        $voucher->update($data);
        return back()->with('success', 'Voucher toko diperbarui.');
    }

    public function deleteVoucher(int $id)
    {
        Voucher::where('store_id', $this->myStore()->id)->findOrFail($id)->delete();
        return back()->with('success', 'Voucher toko dihapus.');
    }
}
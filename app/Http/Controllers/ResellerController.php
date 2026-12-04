<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};

use Illuminate\Support\Str;
use App\Models\{Product, Category, Order, Voucher, Warning, AppNotification, User};

class ResellerController extends Controller
{
    private function myStore()
    {
        return Auth::user()->store;
    }

    public function dashboard()
    {
        $store = $this->myStore();
        $totalSales = Order::where('store_id', $store->id)->where('payment_status', 'paid')->sum('subtotal');
        $totalProducts = Product::where('store_id', $store->id)->count();
        $newOrdersCount = Order::where('store_id', $store->id)->whereIn('status', ['pending_payment', 'processing'])->count();
        $completedOrdersCount = Order::where('store_id', $store->id)->where('status', 'completed')->count();
        $recentOrders = Order::with('user')->where('store_id', $store->id)->latest()->take(6)->get();
        $products = Product::with('category')->where('store_id', $store->id)->latest()->take(8)->get();
        $notifications = AppNotification::where('user_id', Auth::id())->latest()->take(8)->get();

        return view('reseller.dashboard', compact(
            'store', 'totalSales', 'totalProducts', 'newOrdersCount',
            'completedOrdersCount', 'recentOrders', 'products', 'notifications'
        ));
    }

    public function products()
    {
        $store = $this->myStore();
        $products = Product::with('category')->where('store_id', $store->id)->latest()->get();
        $categories = Category::where('is_active', true)->get();
        $activeCount = $products->where('is_active', true)->count();
        $lowStockCount = $products->where('stock', '<=', 5)->count();

        return view('reseller.products', compact('store', 'products', 'categories', 'activeCount', 'lowStockCount'));
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:160',
            'category_id' => 'required|exists:categories,id',
            'material' => 'required|string|max:100',
            'purity_karat' => 'nullable|string|max:50',
            'weight_gram' => 'required|numeric|min:0.1',
            'size_spec' => 'nullable|string|max:80',
            'certificate_code' => 'nullable|string|max:80',
            'price' => 'required|integer|min:1000',
            'stock' => 'required|integer|min:0',
            'description' => 'required|string',
            'image' => 'nullable|image|max:4096',
        ]);

        $data['store_id'] = $this->myStore()->id;
        $data['slug'] = Str::slug($data['name']) . '-' . rand(1000, 9999);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);
        
        // Kirim notifikasi real-time ke semua Super Admin (muncul di Pusat Notifikasi Platform)
        foreach (User::where('role', 'superadmin')->get() as $admin) {
            AppNotification::send(
                $admin->id,
                'Pengajuan Produk Baru — ' . $product->name,
                "{$this->myStore()->store_name} menambahkan 1 produk baru pada etalase.",
                'product',
                route('superadmin.stores')
            );
        }

        return back()->with('success', 'Produk perhiasan berhasil ditambahkan!');
    }

    public function updateProduct(Request $request, int $id)
    {
        $product = Product::where('store_id', $this->myStore()->id)->findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:160',
            'category_id' => 'required|exists:categories,id',
            'material' => 'required|string|max:100',
            'purity_karat' => 'nullable|string|max:50',
            'weight_gram' => 'required|numeric|min:0.1',
            'size_spec' => 'nullable|string|max:80',
            'certificate_code' => 'nullable|string|max:80',
            'price' => 'required|integer|min:1000',
            'stock' => 'required|integer|min:0',
            'description' => 'required|string',
            'image' => 'nullable|image|max:4096',
        ]);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        $product->update($data);
        return back()->with('success', 'Informasi produk berhasil diperbarui.');
    }

    public function deleteProduct(int $id)
    {
        Product::where('store_id', $this->myStore()->id)->findOrFail($id)->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function ordersTransactions()
    {
        $store = $this->myStore();
        $orders = Order::with(['user', 'items'])->where('store_id', $store->id)->latest()->get();

        $paidOrders = $orders->where('payment_status', 'paid');
        $grossIncome = $paidOrders->sum('subtotal');
        $totalCommission = $paidOrders->sum('commission_amount');
        $netIncome = $grossIncome - $totalCommission - $paidOrders->sum('store_discount');
        $unpaidCount = $orders->where('payment_status', 'unpaid')->count();
        $refundCount = $orders->where('payment_status', 'refunded')->count();
        $completedCount = $orders->where('status', 'completed')->count();
        $totalProducts = Product::where('store_id', $store->id)->count();

        return view('reseller.orders-transactions', compact(
            'store', 'orders', 'grossIncome', 'netIncome', 'totalCommission',
            'unpaidCount', 'refundCount', 'completedCount', 'totalProducts'
        ));
    }

    public function printReceipt(int $id)
    {
        $order = Order::where('store_id', $this->myStore()->id)->findOrFail($id);
        $resi = $order->tracking_number ?: 'RESI-' . strtoupper(Str::random(10));
        $order->update([
            'tracking_number' => $resi,
            'status' => 'ready_to_ship',
        ]);

        AppNotification::send($order->user_id, 'Pesanan Siap Kirim', "Resi {$resi} telah dicetak untuk pesanan {$order->order_number}.", 'order', route('customer.orders'));
        return redirect()->route('reseller.orders.label', $order->id);
    }

    public function shippingLabel(int $id)
    {
        $order = Order::with(['store', 'items'])->where('store_id', $this->myStore()->id)->findOrFail($id);
        return view('reseller.shipping-label', compact('order'));
    }

    public function shipOrder(int $id)
    {
        $order = Order::where('store_id', $this->myStore()->id)->where('status', 'ready_to_ship')->findOrFail($id);
        $order->update(['status' => 'shipped', 'shipped_at' => now()]);

        AppNotification::send($order->user_id, 'Pesanan Sedang Dikirim!', "Pesanan {$order->order_number} (Resi: {$order->tracking_number}) telah diserahkan ke kurir.", 'order', route('customer.orders'));
        return back()->with('success', 'Paket diserahkan ke kurir! Status berubah menjadi Dikirim.');
    }

    public function exportSalesCsv()
    {
        $store = $this->myStore();
        $orders = Order::with('user')->where('store_id', $store->id)->where('payment_status', 'paid')->latest()->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="laporan-penjualan-' . date('Ymd') . '.csv"',
        ];

        return response()->stream(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['No Pesanan', 'Tanggal', 'Customer', 'Subtotal', 'Diskon Toko', 'Komisi Marketplace', 'Pendapatan Bersih', 'Status']);
            foreach ($orders as $o) {
                $net = $o->subtotal - $o->store_discount - $o->commission_amount;
                fputcsv($out, [$o->order_number, $o->created_at->format('Y-m-d H:i'), $o->user->name, $o->subtotal, $o->store_discount, $o->commission_amount, $net, $o->status]);
            }
            fclose($out);
        }, 200, $headers);
    }

    public function warnings()
    {
        $store = $this->myStore();
        $warnings = Warning::where('store_id', $store->id)->latest()->get();
        return view('reseller.warnings', compact('store', 'warnings'));
    }

    public function submitClarification(Request $request, int $id)
    {
        $warning = Warning::where('store_id', $this->myStore()->id)->findOrFail($id);
        $request->validate([
            'clarification_text' => 'required|string',
            'clarification_photo' => 'nullable|image|max:4096',
        ]);

        $photo = $request->hasFile('clarification_photo')
            ? $request->file('clarification_photo')->store('clarifications', 'public')
            : $warning->clarification_photo;

        $warning->update([
            'clarification_text' => $request->clarification_text,
            'clarification_photo' => $photo,
            'status' => 'clarified',
        ]);

        foreach (User::where('role', 'superadmin')->get() as $admin) {
            AppNotification::send($admin->id, 'Klarifikasi Peringatan Masuk', "Toko {$this->myStore()->store_name} mengirim klarifikasi atas peringatan: {$warning->title}", 'warning', route('superadmin.complaints'));
        }

        return back()->with('success', 'Klarifikasi berhasil dikirim untuk ditinjau oleh Super Admin.');
    }

    public function vouchersSettings()
    {
        $store = $this->myStore();
        $vouchers = Voucher::where('store_id', $store->id)->latest()->get();
        return view('reseller.vouchers-settings', compact('store', 'vouchers'));
    }

    public function storeVoucher(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:30|unique:vouchers,code',
            'name' => 'required|string|max:120',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|integer|min:1',
            'min_purchase' => 'required|integer|min:0',
            'quota' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);
        $data['store_id'] = $this->myStore()->id;
        $data['code'] = strtoupper($data['code']);
        $data['scope'] = 'Khusus Toko ' . $this->myStore()->store_name;
        Voucher::create($data);
        return back()->with('success', 'Voucher toko berhasil dibuat.');
    }

    public function updateVoucher(Request $request, int $id)
    {
        $voucher = Voucher::where('store_id', $this->myStore()->id)->findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|integer|min:1',
            'min_purchase' => 'required|integer|min:0',
            'quota' => 'required|integer|min:1',
            'end_date' => 'required|date',
        ]);
        $voucher->update($data);
        return back()->with('success', 'Voucher toko diperbarui.');
    }

    public function deleteVoucher(int $id)
    {
        Voucher::where('store_id', $this->myStore()->id)->findOrFail($id)->delete();
        return back()->with('success', 'Voucher toko dihapus.');
    }

        public function updateStore(Request $request)
    {
        $store = $this->myStore();
        $data = $request->validate([
            'store_name' => 'required|string|max:150',
            'owner_name' => 'required|string|max:120',
            'phone' => 'required|string|max:20',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'logo' => 'nullable|image|max:4096',
        ]);

        User::where('id', Auth::id())->update(['name' => $data['owner_name']]);
        unset($data['owner_name']);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('store_logos', 'public');
        }
        $store->update($data);
        return back()->with('success', 'Informasi toko berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::findOrFail(Auth::id());

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Password lama tidak sesuai.');
        }

        $user->update(['password' => Hash::make($request->password)]);
        return back()->with('success', 'Password akun reseller berhasil diperbarui.');
    }
}
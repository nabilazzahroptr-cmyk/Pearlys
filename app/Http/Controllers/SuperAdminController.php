<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};
use Illuminate\Support\Str;
use App\Models\{
    User, Store, Category, Blog, Complaint, Warning, Order, Voucher, AppNotification, MarketplaceSetting
};

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $pendingUmkmCount = Store::where('status', 'pending')->count();
        $totalResellers = User::where('role', 'reseller')->count();
        $activeStores = Store::where('status', 'approved')->count();
        $latestStores = Store::with('user')->latest()->take(6)->get();
        $notifications = AppNotification::where('user_id', Auth::id())->latest()->take(10)->get();

        // Data Grafik Komisi 6 Bulan Terakhir
        $months = [];
        $commissions = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->translatedFormat('M Y');
            $commissions[] = (int) Order::where('payment_status', 'paid')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('commission_amount');
        }

        return view('superadmin.dashboard', compact(
            'pendingUmkmCount', 'totalResellers', 'activeStores',
            'latestStores', 'notifications', 'months', 'commissions'
        ));
    }

    public function umkm(Request $request)
    {
        $status = $request->get('status', 'all');
        $query = Store::with('user')->withCount('products')->latest();
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        $stores = $query->get();

        $counts = [
            'all' => Store::count(),
            'pending' => Store::where('status', 'pending')->count(),
            'revision' => Store::where('status', 'revision')->count(),
            'approved' => Store::where('status', 'approved')->count(),
            'rejected' => Store::where('status', 'rejected')->count(),
        ];

        return view('superadmin.umkm', compact('stores', 'status', 'counts'));
    }

    public function verifyUmkm(Request $request, int $id)
    {
        $store = Store::with('user')->findOrFail($id);
        $data = $request->validate([
            'status' => 'required|in:approved,revision,rejected',
            'status_reason' => 'nullable|string',
        ]);

        $store->update([
            'status' => $data['status'],
            'status_reason' => $data['status'] === 'approved' ? null : $data['status_reason'],
        ]);

        if ($data['status'] === 'approved') {
            $store->user->update(['role' => 'reseller']);
            AppNotification::send($store->user_id, 'Pendaftaran UMKM Disetujui!', "Selamat! Toko {$store->store_name} telah aktif. Anda kini memiliki akses Dashboard Reseller.", 'umkm', route('reseller.dashboard'));
        } else {
            $label = $data['status'] === 'revision' ? 'Perlu Perbaikan' : 'Ditolak';
            AppNotification::send($store->user_id, "Pendaftaran UMKM {$label}", "Alasan: " . ($data['status_reason'] ?: 'Mohon periksa kelengkapan dokumen.'), 'warning', route('reseller.register'));
        }

        return back()->with('success', "Status UMKM {$store->store_name} diperbarui menjadi {$data['status']}.");
    }

    public function toggleStoreStatus(int $id)
    {
        $store = Store::findOrFail($id);
        $newStatus = $store->status === 'inactive' ? 'approved' : 'inactive';
        $store->update(['status' => $newStatus]);
        return back()->with('success', "Toko {$store->store_name} kini berstatus {$newStatus}.");
    }

    public function catalogBlog()
    {
        $categories = Category::withCount('products')->latest()->get();
        $blogs = Blog::with('author')->latest()->get();
        return view('superadmin.catalog-blog', compact('categories', 'blogs'));
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'custom_commission' => 'nullable|numeric|min:0|max:50',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:4096',
        ]);
        $data['slug'] = Str::slug($data['name']) . '-' . rand(10, 99);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['show_in_catalog'] = $request->boolean('show_in_catalog', true);
        if ($request->hasFile('image')) $data['image'] = $request->file('image')->store('categories', 'public');
        Category::create($data);
        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, int $id)
    {
        $cat = Category::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'custom_commission' => 'nullable|numeric|min:0|max:50',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:4096',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $data['show_in_catalog'] = $request->boolean('show_in_catalog');
        if ($request->hasFile('image')) $data['image'] = $request->file('image')->store('categories', 'public');
        $cat->update($data);
        return back()->with('success', 'Kategori diperbarui.');
    }

    public function deleteCategory(int $id)
    {
        $cat = Category::withCount('products')->findOrFail($id);
        if ($cat->products_count > 0) return back()->with('error', 'Kategori masih digunakan oleh produk. Nonaktifkan saja.');
        $cat->delete();
        return back()->with('success', 'Kategori dihapus.');
    }

    public function storeBlog(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:180',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'image' => 'nullable|image|max:4096',
        ]);
        $data['slug'] = Str::slug($data['title']) . '-' . rand(10, 99);
        $data['author_id'] = Auth::id();
        if ($request->hasFile('image')) $data['image'] = $request->file('image')->store('blogs', 'public');
        Blog::create($data);
        return back()->with('success', 'Artikel blog berhasil dipublikasikan.');
    }

    public function updateBlog(Request $request, int $id)
    {
        $blog = Blog::findOrFail($id);
        $data = $request->validate([
            'title' => 'required|string|max:180',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'image' => 'nullable|image|max:4096',
        ]);
        if ($request->hasFile('image')) $data['image'] = $request->file('image')->store('blogs', 'public');
        $blog->update($data);
        return back()->with('success', 'Artikel blog diperbarui.');
    }

    public function deleteBlog(int $id)
    {
        Blog::findOrFail($id)->delete();
        return back()->with('success', 'Artikel blog dihapus.');
    }

    public function complaintsWarnings()
    {
        $complaints = Complaint::with(['user', 'store', 'order'])->latest()->get();
        $warnings = Warning::with('store')->latest()->get();
        $stores = Store::where('status', 'approved')->get();
        return view('superadmin.complaints-warnings', compact('complaints', 'warnings', 'stores'));
    }

    public function replyComplaint(Request $request, int $id)
    {
        $complaint = Complaint::findOrFail($id);
        $request->validate(['admin_reply' => 'required|string']);
        $complaint->update([
            'admin_reply' => $request->admin_reply,
            'status' => 'resolved',
            'replied_at' => now(),
        ]);

        AppNotification::send($complaint->user_id, 'Balasan Pusat Bantuan', "Super Admin telah membalas pesan: {$complaint->subject}", 'help', route('customer.help'));
        return back()->with('success', 'Balasan berhasil dikirim kepada customer.');
    }

    public function sendWarning(Request $request)
    {
        $data = $request->validate([
            'store_id' => 'required|exists:stores,id',
            'complaint_id' => 'nullable|exists:complaints,id',
            'level' => 'required|in:ringan,sedang,berat',
            'category' => 'required|string|max:100',
            'title' => 'required|string|max:150',
            'detail' => 'required|string',
            'deadline_date' => 'required|date',
        ]);

        $warning = Warning::create($data);
        $store = Store::find($data['store_id']);
        AppNotification::send($store->user_id, "Peringatan {$data['level']}: {$data['title']}", "Mohon kirim klarifikasi sebelum {$data['deadline_date']}.", 'warning', route('reseller.warnings'));

        return back()->with('success', "Peringatan berhasil dikirim ke toko {$store->store_name}.");
    }

    public function reviewWarning(Request $request, int $id)
    {
        $warning = Warning::with('store')->findOrFail($id);
        $request->validate(['admin_action_note' => 'required|string']);
        $warning->update([
            'admin_action_note' => $request->admin_action_note,
            'status' => 'resolved',
        ]);
        AppNotification::send($warning->store->user_id, 'Hasil Tinjauan Klarifikasi', "Tindak lanjut Super Admin: {$request->admin_action_note}", 'warning', route('reseller.warnings'));
        return back()->with('success', 'Klarifikasi telah ditinjau dan diselesaikan.');
    }

    public function reportsSettings()
    {
        $orders = Order::with(['user', 'store'])->latest()->get();
        $paidOrders = $orders->where('payment_status', 'paid');
        $totalCommission = $paidOrders->sum('commission_amount');
        $totalTax = $paidOrders->sum('tax_amount');
        $activeStores = Store::where('status', 'approved')->count();

        $commissionRate = MarketplaceSetting::getVal('commission_rate', 5);
        $taxRate = MarketplaceSetting::getVal('tax_rate', 11);
        $vouchers = Voucher::whereNull('store_id')->latest()->get();

        return view('superadmin.reports-settings', compact(
            'orders', 'totalCommission', 'totalTax', 'activeStores',
            'commissionRate', 'taxRate', 'vouchers'
        ));
    }

    public function updateCommissionTax(Request $request)
    {
        $request->validate([
            'commission_rate' => 'required|numeric|min:0|max:50',
            'tax_rate' => 'required|numeric|min:0|max:30',
        ]);
        MarketplaceSetting::setVal('commission_rate', $request->commission_rate);
        MarketplaceSetting::setVal('tax_rate', $request->tax_rate);
        return back()->with('success', 'Pengaturan komisi dan pajak marketplace berhasil disimpan.');
    }

    public function updateAdminProfile(Request $request)
    {
        $user = User::findOrFail(Auth::id());
        $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'current_password' => 'nullable|string',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'notif_preferences' => [
                'umkm' => $request->boolean('notif_umkm'),
                'complaint' => $request->boolean('notif_complaint'),
                'voucher' => $request->boolean('notif_voucher'),
            ],
        ];

        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->with('error', 'Password lama salah.');
            }
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);
        return back()->with('success', 'Profil dan preferensi Super Admin diperbarui.');
    }

    public function storeMarketplaceVoucher(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:30|unique:vouchers,code',
            'name' => 'required|string|max:120',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|integer|min:1',
            'min_purchase' => 'required|integer|min:0',
            'quota' => 'required|integer|min:1',
            'scope' => 'required|string|max:120',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);
        $data['store_id'] = null;
        $data['code'] = strtoupper($data['code']);
        Voucher::create($data);

        AppNotification::send(Auth::id(), 'Voucher Marketplace Aktif', "Voucher {$data['code']} kini berlaku di skala marketplace.", 'voucher', route('superadmin.reports'));
        return back()->with('success', 'Voucher skala marketplace berhasil dibuat.');
    }

    public function updateMarketplaceVoucher(Request $request, int $id)
    {
        $voucher = Voucher::whereNull('store_id')->findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|integer|min:1',
            'min_purchase' => 'required|integer|min:0',
            'quota' => 'required|integer|min:1',
            'end_date' => 'required|date',
        ]);
        $voucher->update($data);
        return back()->with('success', 'Voucher marketplace diperbarui.');
    }

    public function deleteMarketplaceVoucher(int $id)
    {
        Voucher::whereNull('store_id')->findOrFail($id)->delete();
        return back()->with('success', 'Voucher marketplace dihapus.');
    }
}
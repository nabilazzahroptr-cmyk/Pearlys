<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash, DB, Schema};
use Illuminate\Support\Str;
use App\Models\{
    User, Store, StoreChangeRequest, Category, Blog, BlogCategory, Complaint, Warning, Order, Voucher, AppNotification, MarketplaceSetting, BackupLog
};

class SuperAdminController extends Controller
{
    // 1. DASHBOARD
    public function dashboard()
    {
        $pendingUmkmCount = Store::where('status', 'pending')->count();
        $totalSellers     = Store::count();
        $verifiedSellers  = Store::where('status', 'approved')->count();
        $otherSellers     = $totalSellers - $verifiedSellers;
        $activeStores     = Store::where('status', 'approved')->count();
        $inactiveStores   = Store::where('status', 'inactive')->count();

        $latestStores = Store::with('user')
            ->whereIn('status', ['pending', 'revision'])
            ->latest()->take(5)->get();

        // Grafik Komisi 6 Bulan Terakhir
        $months = [];
        $commissions = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->translatedFormat('M');
            $commissions[] = (int) Order::where('payment_status', 'paid')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('commission_amount');
        }
        $maxCommission = max(1, max($commissions));

        return view('superadmin.dashboard', compact(
            'pendingUmkmCount', 'totalSellers', 'verifiedSellers', 'otherSellers',
            'activeStores', 'inactiveStores', 'latestStores', 'months', 'commissions', 'maxCommission'
        ));
    }

    // 2. VERIFIKASI PENDAFTARAN UMKM (Gambar 3, 4, 5)
    public function verifikasi(Request $request)
    {
        $status = $request->get('status', 'all');
        $search = $request->get('q', '');

        $query = Store::with('user')->latest();
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        if ($search) {
            $query->where(fn($q) => $q->where('store_name', 'like', "%$search%")
                ->orWhere('business_name', 'like', "%$search%")
                ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%$search%")));
        }

        $stores = $query->get();
        $counts = [
            'all'      => Store::count(),
            'pending'  => Store::where('status', 'pending')->count(),
            'revision' => Store::where('status', 'revision')->count(),
            'approved' => Store::where('status', 'approved')->count(),
            'rejected' => Store::where('status', 'rejected')->count(),
        ];

        return view('superadmin.verifikasi', compact('stores', 'status', 'search', 'counts'));
    }

    public function verifyUmkm(Request $request, int $id)
    {
        $store = Store::with('user')->findOrFail($id);

        if ($store->status !== 'pending') {
            return back()->with('error', "Pendaftaran {$store->store_name} sudah diproses sebelumnya.");
        }

        $data = $request->validate([
            'status'        => 'required|in:approved,revision,rejected',
            'status_reason' => 'nullable|string',
        ]);

        $store->update([
            'status'        => $data['status'],
            'status_reason' => $data['status'] === 'approved' ? null : $data['status_reason'],
        ]);

        if ($data['status'] === 'approved') {
            $store->user->update(['role' => 'reseller']);
            AppNotification::send($store->user_id, 'Pendaftaran Seller Disetujui!', "Selamat! Toko {$store->store_name} kini aktif di Pearlys.", 'umkm', route('reseller.dashboard'));
        } else {
            $label = $data['status'] === 'revision' ? 'Perlu Perbaikan' : 'Ditolak';
            AppNotification::send($store->user_id, "Pendaftaran Seller {$label}", "Alasan: " . ($data['status_reason'] ?: 'Mohon lengkapi dokumen usaha Anda.'), 'warning', route('reseller.register'));
        }

        return back()->with('success', "Status pendaftaran {$store->store_name} berhasil diperbarui.");
    }

    // 2B. TINJAU PENGAJUAN PERBARUI DATA SELLER
    public function storeChangeRequests(Request $request)
    {
        $status  = $request->get('status', 'all');
        $search  = trim((string) $request->get('q', ''));
        $focusId = $request->integer('focus') ?: null;

        $query = StoreChangeRequest::with(['store', 'user'])->latest();

        if ($status !== 'all' && in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('new_store_name', 'like', "%{$search}%")
                    ->orWhere('new_business_name', 'like', "%{$search}%")
                    ->orWhere('new_owner_name', 'like', "%{$search}%")
                    ->orWhere('reason', 'like', "%{$search}%")
                    ->orWhereHas('store', fn($s) => $s->where('store_name', 'like', "%{$search}%")->orWhere('business_name', 'like', "%{$search}%"))
                    ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        $requests = $query->get();
        $counts = [
            'all'      => StoreChangeRequest::count(),
            'pending'  => StoreChangeRequest::where('status', 'pending')->count(),
            'approved' => StoreChangeRequest::where('status', 'approved')->count(),
            'rejected' => StoreChangeRequest::where('status', 'rejected')->count(),
        ];

        return view('superadmin.store-changes', compact('requests', 'status', 'search', 'counts', 'focusId'));
    }

    public function reviewStoreChangeRequest(Request $request, int $id)
    {
        $changeReq = StoreChangeRequest::with(['store', 'user'])->findOrFail($id);

        if ($changeReq->status !== 'pending') {
            return back()->with('error', 'Pengajuan pembaruan data toko ini sudah diproses sebelumnya.');
        }

        $data = $request->validate([
            'decision'   => 'required|in:approved,rejected',
            'admin_note' => 'required_if:decision,rejected|nullable|string|max:500',
        ], [
            'admin_note.required_if' => 'Alasan penolakan wajib diisi jika menolak pengajuan.',
        ]);

        $adminNote = trim((string) ($data['admin_note'] ?? ''));

        DB::transaction(function () use ($changeReq, $data, $adminNote) {
            $changeReq->update([
                'status'     => $data['decision'],
                'admin_note' => $adminNote !== '' ? $adminNote : null,
            ]);

            if ($data['decision'] === 'approved' && $changeReq->store) {
                $storeUpdates = [
                    'store_name' => $changeReq->new_store_name ?: $changeReq->store->store_name,
                    'phone'      => $changeReq->new_phone ?: $changeReq->store->phone,
                    'address'    => $changeReq->new_address ?: $changeReq->store->address,
                ];

                if (!empty($changeReq->new_business_name)) {
                    $storeUpdates['business_name'] = $changeReq->new_business_name;
                }
                if (!empty($changeReq->new_category_name)) {
                    $storeUpdates['category_name'] = $changeReq->new_category_name;
                }
                if (!empty($changeReq->new_province)) {
                    $storeUpdates['province'] = $changeReq->new_province;
                }
                if (!empty($changeReq->new_city)) {
                    $storeUpdates['city'] = $changeReq->new_city;
                }

                $changeReq->store->update($storeUpdates);

                if ($changeReq->user && !empty($changeReq->new_owner_name)) {
                    $changeReq->user->update(['name' => $changeReq->new_owner_name]);
                }

                AppNotification::send(
                    $changeReq->user_id,
                    'Perubahan Data Toko Disetujui!',
                    "Pengajuan pembaruan data toko Anda menjadi \"{$changeReq->new_store_name}\" telah disetujui dan langsung diterapkan." . ($adminNote !== '' ? " Catatan Admin: {$adminNote}" : ''),
                    'store_change',
                    route('reseller.settings')
                );
            } else {
                AppNotification::send(
                    $changeReq->user_id,
                    'Pengajuan Perubahan Data Toko Ditolak',
                    'Pengajuan pembaruan data toko Anda ditolak. Alasan: ' . ($adminNote !== '' ? $adminNote : 'Data belum memenuhi ketentuan.'),
                    'warning',
                    route('reseller.settings')
                );
            }
        });

        $msg = $data['decision'] === 'approved'
            ? "Pengajuan perubahan data toko \"{$changeReq->new_store_name}\" disetujui dan data seller telah diperbarui."
            : "Pengajuan perubahan data toko berhasil ditolak dan notifikasi telah dikirim ke seller.";

        return redirect()->route('superadmin.store_changes')->with('success', $msg);
    }

    // 3. KELOLA UMKM & TOKO (Gambar 6 & 7)
    public function stores(Request $request)
    {
        $filter = $request->get('filter', 'all');
        $search = $request->get('q', '');

        $query = Store::with(['user', 'warnings'])
            ->withCount(['products', 'warnings', 'orders as completed_orders_count' => fn($q) => $q->where('status', 'completed')])
            ->withSum(['orders as total_sales' => fn($q) => $q->where('payment_status', 'paid')], 'subtotal')
            ->whereIn('status', ['approved', 'inactive'])
            ->latest();

        if ($filter === 'active') $query->where('status', 'approved');
        elseif ($filter === 'inactive') $query->where('status', 'inactive');
        elseif ($filter === 'warning') $query->has('warnings');

        if ($search) {
            $query->where(fn($q) => $q->where('store_name', 'like', "%$search%")
                ->orWhere('city', 'like', "%$search%")
                ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%$search%")));
        }

        $stores = $query->get();
        $counts = [
            'all'      => Store::whereIn('status', ['approved', 'inactive'])->count(),
            'active'   => Store::where('status', 'approved')->count(),
            'inactive' => Store::where('status', 'inactive')->count(),
            'warning'  => Store::whereIn('status', ['approved', 'inactive'])->has('warnings')->count(),
        ];

        return view('superadmin.stores', compact('stores', 'filter', 'search', 'counts'));
    }

    public function toggleStoreStatus(int $id)
    {
        $store = Store::findOrFail($id);
        $newStatus = $store->status === 'inactive' ? 'approved' : 'inactive';
        $store->update(['status' => $newStatus]);
        return back()->with('success', "Status operasional toko {$store->store_name} berhasil diubah menjadi " . ($newStatus === 'approved' ? 'Aktif' : 'Nonaktif') . ".");
    }

    // 4. KELOLA KATEGORI (Kategori Toko & Kategori Umum Produk)
    public function categories()
    {
        $allCategories = Category::withCount('products')
            ->with(['products:id,category_id,store_id'])
            ->latest()
            ->get()
            ->map(function ($cat) {
                $cat->stores_count = $cat->type === 'store'
                    ? Store::where('category_name', $cat->name)->count()
                    : $cat->products->pluck('store_id')->unique()->count();
                return $cat;
            });

        $storeCategories   = $allCategories->where('type', 'store')->values();
        $generalCategories = $allCategories->where('type', '!=', 'store')->values();

        return view('superadmin.categories', compact('storeCategories', 'generalCategories'));
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'type'              => 'required|in:store,general',
            'name'              => 'required|string|max:120',
            'slug'              => 'nullable|string|max:140',
            'custom_commission' => 'nullable|numeric|min:0|max:50',
            'description'       => 'nullable|string',
            'image'             => 'nullable|image|max:2048',
        ]);

        $baseSlug = Str::slug(($data['type'] === 'store' && !empty($data['slug'])) ? $data['slug'] : $data['name']);
        $data['slug'] = Category::where('slug', $baseSlug)->exists() ? $baseSlug . '-' . rand(10, 99) : $baseSlug;
        if ($data['type'] === 'general') {
            $data['description'] = null;
        }
        $data['is_active'] = true;
        $data['show_in_catalog'] = $data['type'] === 'general' ? $request->boolean('show_in_catalog', true) : false;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        Category::create($data);
        $label = $data['type'] === 'store' ? 'Kategori Toko' : 'Kategori Umum';
        return redirect()->route('superadmin.categories', ['tab' => $data['type']])
            ->with('success', "{$label} baru berhasil ditambahkan!");
    }

    public function updateCategory(Request $request, int $id)
    {
        $cat = Category::findOrFail($id);
        $data = $request->validate([
            'type'              => 'required|in:store,general',
            'name'              => 'required|string|max:120',
            'slug'              => 'nullable|string|max:140',
            'custom_commission' => 'nullable|numeric|min:0|max:50',
            'description'       => 'nullable|string',
            'image'             => 'nullable|image|max:2048',
        ]);

        if ($data['type'] === 'general') {
            $baseSlug = Str::slug($data['name']);
            $data['slug'] = Category::where('slug', $baseSlug)->where('id', '!=', $cat->id)->exists()
                ? $baseSlug . '-' . rand(10, 99)
                : $baseSlug;
            $data['description'] = null;
        } elseif (!empty($data['slug'])) {
            $data['slug'] = Str::slug($data['slug']);
        } else {
            unset($data['slug']);
        }

        $data['show_in_catalog'] = $data['type'] === 'general' ? $request->boolean('show_in_catalog') : false;
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $cat->update($data);
        return redirect()->route('superadmin.categories', ['tab' => $data['type']])
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function toggleCategory(int $id)
    {
        $cat = Category::findOrFail($id);
        $cat->update(['is_active' => !$cat->is_active]);
        return back()->with('success', "Kategori {$cat->name} kini berstatus " . ($cat->is_active ? 'Aktif' : 'Nonaktif') . ".");
    }

    public function deleteCategory(int $id)
    {
        $cat = Category::withCount('products')->findOrFail($id);
        if ($cat->products_count > 0) {
            return back()->with('error', 'Kategori masih digunakan oleh produk toko. Gunakan tombol Nonaktifkan saja.');
        }
        $cat->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    // 5. KELOLA BLOG (Sinkron dengan Halaman Blog Customer)
    public function blogs()
    {
        $blogs          = Blog::with('author')->latest()->get();
        $blogCategories = BlogCategory::orderBy('name')->get();
        return view('superadmin.blogs', compact('blogs', 'blogCategories'));
    }

    public function storeBlogCategory(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:80|unique:blog_categories,name',
        ]);

        BlogCategory::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']) . '-' . rand(10, 99),
        ]);

        return back()->with('success', "Kategori blog \"{$data['name']}\" berhasil ditambahkan.");
    }

    public function deleteBlogCategory(int $id)
    {
        BlogCategory::findOrFail($id)->delete();
        return back()->with('success', 'Kategori blog berhasil dihapus.');
    }

    public function deleteNotification(int $id)
    {
        AppNotification::where('user_id', Auth::id())->findOrFail($id)->delete();
        return back()->with('success', 'Notifikasi dihapus.');
    }

    public function clearNotifications()
    {
        AppNotification::where('user_id', Auth::id())->delete();
        return back()->with('success', 'Semua notifikasi berhasil dihapus.');
    }

    public function storeBlog(Request $request)
    {
        $data = $request->validate([
            'title'    => 'required|string|max:180',
            'category' => 'required|string|max:60',
            'content'  => 'required|string',
            'image'    => 'nullable|image|max:4096',
        ]);

        $data['slug']         = Str::slug($data['title']) . '-' . rand(10, 99);
        $data['excerpt']      = Str::limit(strip_tags($data['content']), 115);
        $data['is_published'] = $request->boolean('is_published', true);
        $data['author_id']    = Auth::id();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        Blog::create($data);
        return back()->with('success', 'Artikel blog berhasil disimpan.');
    }

    public function updateBlog(Request $request, int $id)
    {
        $blog = Blog::findOrFail($id);
        $data = $request->validate([
            'title'    => 'required|string|max:180',
            'category' => 'required|string|max:60',
            'content'  => 'required|string',
            'image'    => 'nullable|image|max:4096',
        ]);

        $data['excerpt']      = Str::limit(strip_tags($data['content']), 115);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        $blog->update($data);
        return back()->with('success', 'Artikel blog berhasil diperbarui.');
    }

    public function toggleBlog(int $id)
    {
        $blog = Blog::findOrFail($id);
        $blog->update(['is_published' => !$blog->is_published]);
        $status = $blog->is_published ? 'ditampilkan di halaman Customer' : 'dinonaktifkan (disembunyikan dari Customer)';
        return back()->with('success', "Artikel \"{$blog->title}\" kini {$status}.");
    }

    public function deleteBlog(int $id)
    {
        Blog::findOrFail($id)->delete();
        return back()->with('success', 'Artikel blog dihapus.');
    }

    // 6. PENGADUAN & LAPORAN BERMASALAH (Sinkron Customer -> SuperAdmin -> Reseller)
    public function complaints(Request $request)
    {
        $filter = $request->get('filter', 'all');

        $query = Complaint::with(['user', 'store', 'order'])->latest();
        if ($filter === 'Sengketa Transaksi') $query->where('category', 'Sengketa Transaksi');
        elseif ($filter === 'Produk Bermasalah') $query->where('category', 'Produk Bermasalah');
        elseif ($filter === 'Toko Bermasalah') $query->where('category', 'Toko Bermasalah');
        elseif ($filter === 'resolved') $query->where('status', 'resolved');

        $complaints = $query->get();
        $counts = [
            'all'       => Complaint::count(),
            'sengketa'  => Complaint::where('category', 'Sengketa Transaksi')->count(),
            'produk'    => Complaint::where('category', 'Produk Bermasalah')->count(),
            'toko'      => Complaint::where('category', 'Toko Bermasalah')->count(),
            'resolved'  => Complaint::where('status', 'resolved')->count(),
            'priority'  => Complaint::where('status', '!=', 'resolved')->count(),
        ];

        $warnings = Warning::with('store')->latest()->get();
        $stores   = Store::where('status', 'approved')->get();

        return view('superadmin.complaints', compact('complaints', 'counts', 'filter', 'warnings', 'stores'));
    }

    public function resolveComplaint(int $id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->update([
            'status'      => 'resolved',
            'admin_reply' => $complaint->admin_reply ?: 'Pengaduan telah ditindaklanjuti dan diselesaikan oleh Super Admin Pearlys.',
            'replied_at'  => now(),
        ]);

        AppNotification::send(
            $complaint->user_id,
            'Pengaduan Anda Telah Diselesaikan',
            "Tiket #{$complaint->id} ({$complaint->subject}) telah ditandai selesai oleh tim Super Admin.",
            'help',
            route('customer.help')
        );

        return back()->with('success', 'Pengaduan berhasil ditandai selesai & notifikasi dikirim ke Customer.');
    }

    public function replyComplaint(Request $request, int $id)
    {
        $complaint = Complaint::findOrFail($id);
        $request->validate(['admin_reply' => 'required|string']);
        $complaint->update([
            'admin_reply' => $request->admin_reply,
            'status'      => 'resolved',
            'replied_at'  => now(),
        ]);
        AppNotification::send($complaint->user_id, 'Balasan Pusat Bantuan Pearlys', "Super Admin membalas: {$complaint->subject}", 'help', route('customer.help'));
        return back()->with('success', 'Balasan berhasil dikirim kepada customer.');
    }

    public function sendWarning(Request $request)
    {
        $data = $request->validate([
            'store_id'      => 'required|exists:stores,id',
            'complaint_id'  => 'nullable|exists:complaints,id',
            'level'         => 'required|in:ringan,sedang,berat',
            'category'      => 'required|string|max:100',
            'title'         => 'required|string|max:150',
            'detail'        => 'required|string',
            'deadline_date' => 'required|date',
        ]);

        Warning::create($data);
        if (!empty($data['complaint_id'])) {
            Complaint::where('id', $data['complaint_id'])->update(['status' => 'in_progress']);
        }

        $store = Store::findOrFail($data['store_id']);
        AppNotification::send(
            $store->user_id,
            "Peringatan Resmi ({$data['level']}): {$data['title']}",
            "Mohon kirim klarifikasi & bukti perbaikan sebelum {$data['deadline_date']}.",
            'warning',
            route('reseller.warnings')
        );

        return back()->with('success', "Peringatan resmi berhasil dikirim ke toko {$store->store_name}.");
    }

    public function reviewWarning(Request $request, int $id)
    {
        $warning = Warning::with('store')->findOrFail($id);
        $request->validate(['admin_action_note' => 'required|string']);
        $warning->update(['admin_action_note' => $request->admin_action_note, 'status' => 'resolved']);
        AppNotification::send($warning->store->user_id, 'Hasil Tinjauan Klarifikasi', "Tindak lanjut: {$request->admin_action_note}", 'warning', route('reseller.warnings'));
        return back()->with('success', 'Klarifikasi telah ditinjau & diselesaikan.');
    }

    // 7. LAPORAN MARKETPLACE, KOMISI & PAJAK (Data Order Nyata dari Customer & Reseller)
    public function reports(Request $request)
    {
        $monthFilter = $request->get('month', 'all');

        $orderQuery = Order::with(['user', 'store', 'items'])->latest();
        if ($monthFilter !== 'all' && preg_match('/^\d{4}-\d{2}$/', $monthFilter)) {
            [$year, $month] = explode('-', $monthFilter);
            $orderQuery->whereYear('created_at', $year)->whereMonth('created_at', $month);
        }

        $orders          = $orderQuery->get();
        $paidOrders      = $orders->where('payment_status', 'paid');
        $totalCommission = $paidOrders->sum('commission_amount');
        $totalTax        = $paidOrders->sum('tax_amount');
        $totalSellers    = Store::count();
        $activeStores    = Store::where('status', 'approved')->count();
        $commissionRate  = MarketplaceSetting::getVal('commission_rate', 5);
        $taxRate         = MarketplaceSetting::getVal('tax_rate', 11);

        return view('superadmin.reports', compact(
            'orders', 'totalCommission', 'totalTax', 'totalSellers',
            'activeStores', 'commissionRate', 'taxRate', 'monthFilter'
        ));
    }

    public function updateCommissionTax(Request $request)
    {
        $request->validate([
            'commission_rate' => 'required|numeric|min:0|max:50',
            'tax_rate'        => 'required|numeric|min:0|max:30',
        ]);
        MarketplaceSetting::setVal('commission_rate', $request->commission_rate);
        MarketplaceSetting::setVal('tax_rate', $request->tax_rate);
        return back()->with('success', 'Tarif komisi & pajak baru diterapkan untuk setiap transaksi baru.');
    }

    // 8. PUSAT NOTIFIKASI PLATFORM
    public function notifications()
    {
        $notifications = AppNotification::where('user_id', Auth::id())->latest()->get();
        return view('superadmin.notifications', compact('notifications'));
    }

    public function readAllNotifications()
    {
        AppNotification::where('user_id', Auth::id())->update(['is_read' => true]);
        return back()->with('success', 'Semua notifikasi ditandai telah dibaca.');
    }

    // 9. PENGATURAN AKUN, VOUCHER MARKETPLACE & BACKUP/RESTORE DATA
    public function settings()
    {
        $vouchers   = Voucher::whereNull('store_id')->latest()->get();
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $backupLogs = BackupLog::latest()->take(20)->get();

        return view('superadmin.settings', compact('vouchers', 'categories', 'backupLogs'));
    }

    public function updateAdminProfile(Request $request)
    {
        $user = User::findOrFail(Auth::id());
        $request->validate([
            'name'  => 'required|string|max:120',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Profil Super Admin berhasil diperbarui.');
    }

    public function updateAdminPassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ]);

        $user = User::findOrFail(Auth::id());
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Password saat ini tidak sesuai.');
        }

        $user->update(['password' => Hash::make($request->password)]);
        return back()->with('success', 'Password akun Super Admin berhasil diperbarui.');
    }

    public function storeMarketplaceVoucher(Request $request)
    {
        $data = $request->validate([
            'code'           => 'required|string|max:30|unique:vouchers,code',
            'name'           => 'required|string|max:120',
            'discount_type'  => 'required|in:percent,fixed',
            'discount_value' => 'required|integer|min:1',
            'min_purchase'   => 'required|integer|min:0',
            'quota'          => 'required|integer|min:1',
            'scope'          => 'required|string|max:120',
            'end_date'       => 'required|date',
        ]);

        $data['store_id']   = null;
        $data['code']       = strtoupper($data['code']);
        $data['start_date'] = now()->toDateString();
        $data['is_active']  = true;

        Voucher::create($data);

        AppNotification::send(
            Auth::id(),
            'Voucher Marketplace Aktif — ' . $data['code'],
            "Voucher {$data['code']} ({$data['name']}) kini tersedia untuk diklaim Customer.",
            'voucher',
            route('superadmin.settings')
        );

        return back()->with('success', "Voucher {$data['code']} berhasil dibuat dan langsung sinkron ke halaman Customer.");
    }

    public function updateMarketplaceVoucher(Request $request, int $id)
    {
        $voucher = Voucher::whereNull('store_id')->findOrFail($id);
        $data = $request->validate([
            'code'           => 'required|string|max:30|unique:vouchers,code,' . $voucher->id,
            'name'           => 'required|string|max:120',
            'discount_type'  => 'required|in:percent,fixed',
            'discount_value' => 'required|integer|min:1',
            'min_purchase'   => 'required|integer|min:0',
            'quota'          => 'required|integer|min:1',
            'scope'          => 'required|string|max:120',
            'end_date'       => 'required|date',
        ]);

        $data['code'] = strtoupper($data['code']);
        $voucher->update($data);

        return back()->with('success', "Voucher {$voucher->code} berhasil diperbarui.");
    }

    public function deleteMarketplaceVoucher(int $id)
    {
        Voucher::whereNull('store_id')->findOrFail($id)->delete();
        return back()->with('success', 'Voucher marketplace dihapus.');
    }

    // Daftar tabel inti yang dibackup & dipulihkan (tanpa menghapus audit log backup & session login)
    private function backupTables(): array
    {
        return [
            'users', 'stores', 'categories', 'products', 'addresses',
            'vouchers', 'user_vouchers', 'carts', 'wishlists', 'orders',
            'order_items', 'reviews', 'order_claims', 'complaints',
            'warnings', 'blogs', 'conversations', 'messages',
            'app_notifications', 'marketplace_settings',
        ];
    }

    // BACKUP DATA & DOWNLOAD FILE JSON BERTANDA TANGAN SHA-256
    public function downloadBackup(Request $request)
    {
        $tablesData = [];
        $totalRecords = 0;

        foreach ($this->backupTables() as $table) {
            if (Schema::hasTable($table)) {
                $rows = DB::table($table)->get()->map(fn($r) => (array) $r)->toArray();
                $tablesData[$table] = $rows;
                $totalRecords += count($rows);
            }
        }

        $checksum = hash('sha256', json_encode($tablesData));
        $fileName = 'pearlys_backup_' . now()->format('Ymd_His') . '.json';

        $payload = [
            'app'             => 'Pearlys Marketplace',
            'database'        => config('database.connections.mysql.database'),
            'exported_at'     => now()->toIso8601String(),
            'exported_by'     => Auth::user()->name . ' (' . Auth::user()->email . ')',
            'ip_address'      => $request->ip(),
            'total_records'   => $totalRecords,
            'checksum_sha256' => $checksum,
            'tables'          => $tablesData,
        ];

        $jsonContent = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        BackupLog::create([
            'user_id'         => Auth::id(),
            'actor_name'      => Auth::user()->name,
            'action_type'     => 'backup',
            'file_name'       => $fileName,
            'file_size_bytes' => strlen($jsonContent),
            'total_records'   => $totalRecords,
            'checksum_sha256' => $checksum,
            'ip_address'      => $request->ip(),
            'user_agent'      => Str::limit($request->userAgent() ?? 'Unknown', 180),
            'status'          => 'success',
            'notes'           => 'Backup penuh seluruh tabel marketplace berhasil diunduh.',
        ]);

        AppNotification::send(
            Auth::id(),
            'Backup Data Berhasil — ' . $fileName,
            "Total {$totalRecords} baris data dicadangkan dari IP {$request->ip()}.",
            'info',
            route('superadmin.settings')
        );

        return response()->streamDownload(function () use ($jsonContent) {
            echo $jsonContent;
        }, $fileName, ['Content-Type' => 'application/json']);
    }

    // PULIHKAN DATA (UPLOAD FILE BACKUP + VERIFIKASI SHA-256 + KONFIRMASI KALIMAT WAJIB)
    public function restoreBackup(Request $request)
    {
        $request->validate([
            'backup_file'       => 'required|file|max:51200',
            'confirmation_text' => 'required|string',
        ]);

        if (trim($request->confirmation_text) !== 'Ya, saya ingin memulihkan data') {
            return back()->with('error', 'Kalimat konfirmasi tidak sesuai! Ketik persis: Ya, saya ingin memulihkan data');
        }

        $file = $request->file('backup_file');
        $rawContent = file_get_contents($file->getRealPath());
        $payload = json_decode($rawContent, true);

        if (!is_array($payload) || empty($payload['tables']) || empty($payload['checksum_sha256'])) {
            return back()->with('error', 'File backup tidak valid atau bukan file backup resmi Pearlys.');
        }

        // Verifikasi Integritas SHA-256 (mencegah file korup atau diubah manual)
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
                'notes'           => 'Pemulihan ditolak: Checksum SHA-256 tidak cocok (file rusak/dimodifikasi).',
            ]);

            return back()->with('error', 'Integritas file gagal diverifikasi (Checksum SHA-256 tidak cocok). Pemulihan dibatalkan.');
        }

        $restoredCount = 0;
        $allowedTables = $this->backupTables();

        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            foreach ($allowedTables as $table) {
                if (!Schema::hasTable($table) || !array_key_exists($table, $payload['tables'])) {
                    continue;
                }

                DB::table($table)->truncate();
                $rows = $payload['tables'][$table];

                foreach (array_chunk($rows, 200) as $chunk) {
                    DB::table($table)->insert($chunk);
                    $restoredCount += count($chunk);
                }
            }

            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            BackupLog::create([
                'user_id'         => Auth::id(),
                'actor_name'      => Auth::user()->name,
                'action_type'     => 'restore',
                'file_name'       => $file->getClientOriginalName(),
                'file_size_bytes' => $file->getSize(),
                'total_records'   => $restoredCount,
                'checksum_sha256' => $recalculated,
                'ip_address'      => $request->ip(),
                'user_agent'      => Str::limit($request->userAgent() ?? 'Unknown', 180),
                'status'          => 'success',
                'notes'           => 'Seluruh data berhasil dipulihkan dari file backup tanggal ' . ($payload['exported_at'] ?? '-'),
            ]);

            return back()->with('success', "Pemulihan data berhasil! Sebanyak {$restoredCount} baris data telah dikembalikan dan tercatat di Audit Log.");
        } catch (\Throwable $e) {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            return back()->with('error', 'Gagal memulihkan data: ' . $e->getMessage());
        }
    }

    // 10. BANTUAN DARI CUSTOMER (Gambar 3 & 4)
    public function help(Request $request)
    {
        $status = $request->get('status', 'all');
        $search = $request->get('q', '');

        $query = Complaint::with(['user', 'store', 'order'])->latest();
        if ($status === 'open') {
            $query->where('status', '!=', 'resolved');
        } elseif ($status === 'resolved') {
            $query->where('status', 'resolved');
        }

        if ($search) {
            $query->where(fn($q) => $q->where('subject', 'like', "%$search%")
                ->orWhere('message', 'like', "%$search%")
                ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%$search%")));
        }

        $tickets = $query->get();
        $counts = [
            'all'      => Complaint::count(),
            'open'     => Complaint::where('status', '!=', 'resolved')->count(),
            'resolved' => Complaint::where('status', 'resolved')->count(),
        ];

        return view('superadmin.help', compact('tickets', 'status', 'search', 'counts'));
    }

    // 11. KELOLA KONTEN BERANDA, TEKS BERJALAN, TENTANG KAMI & FOOTER
    public function siteContent()
    {
        $cms = MarketplaceSetting::getAllMap();
        $tickerItems = json_decode($cms['ticker_items'] ?? '[]', true);
        if (!is_array($tickerItems)) {
            $tickerItems = [];
        }

        return view('superadmin.content', compact('cms', 'tickerItems'));
    }

    public function updateHomeContent(Request $request)
    {
        $request->validate([
            'ticker_items'       => 'nullable|array',
            'ticker_items.*'     => 'nullable|string|max:180',
            'hero_badge'         => 'nullable|string|max:120',
            'hero_title'         => 'nullable|string|max:200',
            'hero_description'   => 'nullable|string|max:1000',
            'hero_image'         => 'nullable|image|max:20480',
            'hero_stat1_title'   => 'nullable|string|max:60',
            'hero_stat1_sub'     => 'nullable|string|max:80',
            'hero_stat2_title'   => 'nullable|string|max:60',
            'hero_stat2_sub'     => 'nullable|string|max:80',
            'hero_stat3_title'   => 'nullable|string|max:60',
            'hero_stat3_sub'     => 'nullable|string|max:80',
            'promo_badge'        => 'nullable|string|max:120',
            'promo_title'        => 'nullable|string|max:200',
            'promo_description'  => 'nullable|string|max:1000',
            'promo_voucher_code' => 'nullable|string|max:50',
        ], [
            'hero_image.image' => 'File Hero Banner harus berupa gambar (JPG, PNG, WEBP, dll.).',
            'hero_image.max'   => 'Ukuran foto Hero Banner maksimal 20 MB.',
        ]);

        // Simpan daftar teks berjalan (hanya yang tidak kosong)
        $cleanTickers = collect($request->input('ticker_items', []))
            ->map(fn($t) => trim((string) $t))
            ->filter(fn($t) => $t !== '')
            ->values()
            ->all();
        MarketplaceSetting::setVal('ticker_items', json_encode($cleanTickers, JSON_UNESCAPED_UNICODE));

        // Upload atau hapus foto Hero Banner
        if ($request->boolean('remove_hero_image')) {
            MarketplaceSetting::setVal('hero_image', '');
        } elseif ($request->hasFile('hero_image')) {
            $path = $request->file('hero_image')->store('site_content', 'public');
            MarketplaceSetting::setVal('hero_image', $path);
        }

        $textFields = [
            'hero_badge', 'hero_title', 'hero_description',
            'hero_stat1_title', 'hero_stat1_sub',
            'hero_stat2_title', 'hero_stat2_sub',
            'hero_stat3_title', 'hero_stat3_sub',
            'promo_badge', 'promo_title', 'promo_description', 'promo_voucher_code',
        ];

        foreach ($textFields as $field) {
            MarketplaceSetting::setVal($field, trim((string) $request->input($field, '')));
        }
        MarketplaceSetting::setVal('promo_active', $request->boolean('promo_active') ? '1' : '0');

        return back()->with('success', 'Konten Beranda & Teks Berjalan berhasil diperbarui!');
    }

    public function updateAboutContent(Request $request)
    {
        $request->validate([
            'about_label'         => 'nullable|string|max:100',
            'about_title'         => 'nullable|string|max:200',
            'about_subtitle'      => 'nullable|string|max:1000',
            'about_image'         => 'nullable|image|max:20480',
            'about_story_label'   => 'nullable|string|max:100',
            'about_story_title'   => 'nullable|string|max:200',
            'about_story_content' => 'nullable|string|max:5000',
            'about_stat1_value'   => 'nullable|string|max:40',
            'about_stat1_label'   => 'nullable|string|max:80',
            'about_stat2_value'   => 'nullable|string|max:40',
            'about_stat2_label'   => 'nullable|string|max:80',
            'about_stat3_value'   => 'nullable|string|max:40',
            'about_stat3_label'   => 'nullable|string|max:80',
            'about_card1_title'   => 'nullable|string|max:120',
            'about_card1_desc'    => 'nullable|string|max:500',
            'about_card2_title'   => 'nullable|string|max:120',
            'about_card2_desc'    => 'nullable|string|max:500',
            'about_card3_title'   => 'nullable|string|max:120',
            'about_card3_desc'    => 'nullable|string|max:500',
        ], [
            'about_image.image' => 'File foto Tentang Kami harus berupa gambar (JPG, PNG, WEBP, dll.).',
            'about_image.max'   => 'Ukuran foto Tentang Kami maksimal 20 MB.',
        ]);

        if ($request->boolean('remove_about_image')) {
            MarketplaceSetting::setVal('about_image', '');
        } elseif ($request->hasFile('about_image')) {
            $path = $request->file('about_image')->store('site_content', 'public');
            MarketplaceSetting::setVal('about_image', $path);
        }

        $fields = [
            'about_label', 'about_title', 'about_subtitle',
            'about_story_label', 'about_story_title', 'about_story_content',
            'about_stat1_value', 'about_stat1_label',
            'about_stat2_value', 'about_stat2_label',
            'about_stat3_value', 'about_stat3_label',
            'about_card1_title', 'about_card1_desc',
            'about_card2_title', 'about_card2_desc',
            'about_card3_title', 'about_card3_desc',
        ];

        foreach ($fields as $field) {
            MarketplaceSetting::setVal($field, trim((string) $request->input($field, '')));
        }

        // Sinkronkan key legacy about_us
        MarketplaceSetting::setVal('about_us', trim((string) $request->input('about_story_content', '')));

        return back()->with('success', 'Konten halaman Tentang Kami berhasil diperbarui!');
    }

    public function updateFooterBlogContent(Request $request)
    {
        $request->validate([
            'blog_label'         => 'nullable|string|max:100',
            'blog_title'         => 'nullable|string|max:150',
            'footer_since'       => 'nullable|string|max:60',
            'footer_description' => 'nullable|string|max:500',
            'footer_email'       => 'nullable|string|max:120',
            'footer_whatsapp'    => 'nullable|string|max:60',
            'footer_address'     => 'nullable|string|max:500',
        ]);

        foreach (['blog_label', 'blog_title', 'footer_since', 'footer_description', 'footer_email', 'footer_whatsapp', 'footer_address'] as $field) {
            MarketplaceSetting::setVal($field, trim((string) $request->input($field, '')));
        }

        return back()->with('success', 'Pengaturan Header Blog & Footer berhasil diperbarui!');
    }
}
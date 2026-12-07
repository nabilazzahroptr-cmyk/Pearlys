<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    CustomerController,
    ResellerController,
    SuperAdminController,
    SuperAdminAuthController,
    ChatController
};

// ==================== PUBLIK (CUSTOMER TANPA LOGIN) ====================
Route::get('/', [CustomerController::class, 'home'])->name('home');
// Halaman Katalog Produk terpisah (mengambil data & filter yang sama dari CustomerController@home tanpa ubah backend)
Route::get('/produk', function () {$homeView = app()->call([app(CustomerController::class), 'home']);return view('customer.products', $homeView->getData());
})->name('products.index');
Route::get('/produk/{slug}', [CustomerController::class, 'productDetail'])->name('product.detail');
// Halaman Tentang Kami terpisah (mengambil data $aboutUs dari CustomerController@vouchersInfo tanpa ubah backend)
Route::get('/tentang-kami', function () {$infoView = app()->call([app(CustomerController::class), 'vouchersInfo']);return view('customer.about', $infoView->getData());})->name('about');
// Halaman Blog terpisah (mengambil data $blogs dari CustomerController@vouchersInfo tanpa ubah backend)
Route::get('/blog', function () {$infoView = app()->call([app(CustomerController::class), 'vouchersInfo']);return view('customer.blog', $infoView->getData());})->name('blog');
Route::get('/toko/{id}', [CustomerController::class, 'storeProfile'])->name('store.profile');
Route::get('/vouchers-info', [CustomerController::class, 'vouchersInfo'])->name('customer.vouchers.info');

// ==================== AUTENTIKASI & DAFTAR RESELLER ====================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/daftar-reseller', [AuthController::class, 'showResellerRegister'])->name('reseller.register');
Route::post('/daftar-reseller', [AuthController::class, 'submitResellerRegister'])->name('reseller.register.post');

// ==================== CHAT REAL-TIME CUSTOMER <-> RESELLER ====================
Route::middleware(['auth'])->group(function () {
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/unread-count', [ChatController::class, 'unreadCount'])->name('chat.unread');
    Route::get('/chat/mulai/{storeId}', [ChatController::class, 'start'])->name('chat.start');
    Route::get('/chat/{conversationId}/messages', [ChatController::class, 'fetchMessages'])->name('chat.messages');
    Route::post('/chat/{conversationId}/send', [ChatController::class, 'sendMessage'])->name('chat.send');
});

// ==================== CUSTOMER (WAJIB LOGIN) ====================
Route::middleware(['auth'])->prefix('customer')->name('customer.')->group(function () {
    // Halaman Profil Customer (menampilkan ringkasan pesanan, keranjang, alamat, & voucher real dari database)
    Route::get('/profil', function () {
        $user = auth()->user();
        // Menghitung seluruh pesanan & keranjang milik akun customer yang sedang login
        $orders = \App\Models\Order::with('items.product')
            ->where('user_id', $user->id)
            ->get();
        $countDiproses = $orders->whereIn('status', ['pending_payment', 'processing', 'ready_to_ship'])->count();
        $countDikirim = $orders->where('status', 'shipped')->count();
        $countSelesai = $orders->where('status', 'completed')->count();
        $cartCount = \App\Models\Cart::where('user_id', $user->id)->sum('quantity');
        $defaultAddress = \App\Models\Address::where('user_id', $user->id)->orderByDesc('is_default')->first();
        $vouchers = \App\Models\Voucher::where('is_active', true)->whereDate('end_date', '>=', now())->latest()->get();
        $claimedIds = \App\Models\UserVoucher::where('user_id', $user->id)->pluck('voucher_id')->toArray();
        $userStore = \App\Models\Store::where('user_id', $user->id)->first();
        $isActiveReseller = $user->role === 'reseller' || ($userStore && $userStore->status === 'approved');

        return view('customer.profile', compact(
            'user', 'countDiproses', 'countDikirim', 'countSelesai',
            'cartCount', 'defaultAddress', 'vouchers', 'claimedIds',
            'userStore', 'isActiveReseller'
        ));
    })->name('profile');

    // Halaman khusus Ubah Nomor Handphone (sesuai desain Keamanan Akun & OTP)
    Route::get('/profil/ubah-hp', function () {
        $user = auth()->user();
        return view('customer.change-phone', compact('user'));
    })->name('profile.phone');

    // Update Nomor Handphone atau Foto Profil Customer (langsung simpan ke tabel users)
    Route::post('/profil/update', function (\Illuminate\Http\Request $request) {
        $user = auth()->user();

        if ($request->hasFile('avatar')) {
            $request->validate(['avatar' => 'image|mimes:jpg,jpeg,png,webp|max:2048']);
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->update(['avatar' => $path]);
            return back()->with('success', 'Foto profil berhasil diperbarui!');
        }

        $data = $request->validate(['phone' => 'required|string|max:25']);
        $user->update(['phone' => $data['phone']]);
        return redirect()->route('customer.profile')->with('success', 'Nomor handphone berhasil diperbarui!');
    })->name('profile.update');

    // Keranjang & Checkout
    Route::get('/keranjang', [CustomerController::class, 'cartCheckout'])->name('cart');
    Route::post('/keranjang/tambah/{productId}', [CustomerController::class, 'addToCart'])->name('cart.add');
    Route::put('/keranjang/{id}', [CustomerController::class, 'updateCart'])->name('cart.update');
    Route::delete('/keranjang/{id}', [CustomerController::class, 'removeCart'])->name('cart.remove');
    Route::post('/checkout', [CustomerController::class, 'checkout'])->name('checkout');

    // Wishlist
    Route::post('/wishlist/{productId}', [CustomerController::class, 'toggleWishlist'])->name('wishlist.toggle');

    // Alamat Pengiriman
    Route::get('/alamat', [CustomerController::class, 'addresses'])->name('addresses');
    Route::post('/alamat', [CustomerController::class, 'storeAddress'])->name('addresses.store');
    Route::put('/alamat/{id}', [CustomerController::class, 'updateAddress'])->name('addresses.update');
    Route::post('/alamat/{id}/utama', [CustomerController::class, 'setDefaultAddress'])->name('addresses.default');
    Route::delete('/alamat/{id}', [CustomerController::class, 'deleteAddress'])->name('addresses.delete');

    // Pesanan, Bayar, Batalkan, Terima, Ulasan, Pengajuan Retur
    Route::get('/pesanan', [CustomerController::class, 'orders'])->name('orders');
    Route::post('/pesanan/{id}/bayar', [CustomerController::class, 'payOrder'])->name('orders.pay');
    Route::post('/pesanan/{id}/batal', [CustomerController::class, 'cancelOrder'])->name('orders.cancel');
    Route::post('/pesanan/{id}/terima', [CustomerController::class, 'completeOrder'])->name('orders.complete');
    // Halaman Ruang Ulasan khusus untuk pesanan selesai (menampilkan form bintang + ulasan real pembeli lain)
    Route::get('/pesanan/{id}/ulasan', function (int $id) {
        $order = \App\Models\Order::with(['items.product', 'store'])
            ->where('user_id', auth()->id())
            ->where('status', 'completed')
            ->findOrFail($id);
        $productIds = $order->items->pluck('product_id')->filter();
        $otherReviews = \App\Models\Review::with('user')
            ->whereIn('product_id', $productIds)
            ->latest()
            ->take(6)
            ->get();
        return view('customer.review', compact('order', 'otherReviews'));
    })->name('orders.review.page');
    Route::post('/pesanan/{id}/ulasan', [CustomerController::class, 'submitReview'])->name('orders.review');
    // Halaman Form Pengajuan Pengembalian / Retur khusus pesanan selesai
    Route::get('/pesanan/{id}/pengajuan', function (int $id) {
        $order = \App\Models\Order::with(['items.product', 'store'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);
        return view('customer.return-claim', compact('order'));
    })->name('orders.claim.page');
    Route::post('/pesanan/{id}/pengajuan', [CustomerController::class, 'submitClaim'])->name('orders.claim');

    // Klaim Voucher
    Route::post('/voucher/klaim/{id}', [CustomerController::class, 'claimVoucher'])->name('voucher.claim');

    // Pengaduan, Pusat Bantuan & Notifikasi
    Route::get('/bantuan-notifikasi', [CustomerController::class, 'helpNotifications'])->name('help');
    Route::post('/bantuan', [CustomerController::class, 'submitComplaint'])->name('help.store');
    Route::post('/notifikasi/baca-semua', [CustomerController::class, 'readAllNotifications'])->name('notif.read');
    Route::delete('/notifikasi/{id}', [CustomerController::class, 'deleteNotification'])->name('notif.delete');
});

// ==================== RESELLER (SELLER UMKM CENTER) ====================
Route::middleware(['auth', 'role:reseller'])->prefix('reseller')->name('reseller.')->group(function () {
    Route::get('/dashboard', [ResellerController::class, 'dashboard'])->name('dashboard');

    // Hapus Notifikasi (satuan & hapus semua — untuk orderan maupun bel atas)
    Route::delete('/notifikasi/{id}', [ResellerController::class, 'deleteNotification'])->name('notif.delete');
    Route::delete('/notifikasi-grup/{group}', [ResellerController::class, 'clearNotifications'])->name('notif.clear');

    // Toko Saya (Etalase)
    Route::get('/toko-saya', [ResellerController::class, 'myStorePage'])->name('store');

    // Kelola Produk & Kategori Produk (dibuat khusus oleh Reseller)
    Route::get('/produk', [ResellerController::class, 'products'])->name('products');
    Route::post('/produk', [ResellerController::class, 'storeProduct'])->name('products.store');
    Route::put('/produk/{id}', [ResellerController::class, 'updateProduct'])->name('products.update');
    Route::post('/produk/{id}/toggle', [ResellerController::class, 'toggleProduct'])->name('products.toggle');
    Route::post('/produk/{id}/stok', [ResellerController::class, 'adjustStock'])->name('products.stock');
    Route::delete('/produk/{id}', [ResellerController::class, 'deleteProduct'])->name('products.delete');

    Route::post('/kategori-produk', [ResellerController::class, 'storeProductCategory'])->name('product_categories.store');
    Route::put('/kategori-produk/{id}', [ResellerController::class, 'updateProductCategory'])->name('product_categories.update');
    Route::delete('/kategori-produk/{id}', [ResellerController::class, 'deleteProductCategory'])->name('product_categories.delete');

    // Kelola Pesanan & Pengiriman
    Route::get('/pesanan', [ResellerController::class, 'orders'])->name('orders');
    Route::redirect('/pesanan-transaksi', '/reseller/pesanan');
    Route::post('/pesanan/{id}/proses', [ResellerController::class, 'acceptOrder'])->name('orders.accept');
    Route::post('/pesanan/{id}/siap-kirim', [ResellerController::class, 'markReadyToShip'])->name('orders.ready');
    Route::post('/pesanan/{id}/kirim', [ResellerController::class, 'shipOrder'])->name('orders.ship');
    Route::post('/pesanan/{id}/selesai', [ResellerController::class, 'markCompleted'])->name('orders.complete');
    Route::get('/pesanan/{id}/label', [ResellerController::class, 'shippingLabel'])->name('orders.label');

    // Transaksi Toko Bulanan + Export Excel Resmi
    Route::get('/transaksi', [ResellerController::class, 'transactions'])->name('transactions');
    Route::get('/transaksi/export-excel', [ResellerController::class, 'exportTransactionsExcel'])->name('transactions.excel');

    // Laporan Penjualan + Export PDF & Excel Resmi
    Route::get('/laporan', [ResellerController::class, 'reports'])->name('reports');
    Route::get('/laporan/export-excel', [ResellerController::class, 'exportSalesExcel'])->name('reports.excel');
    Route::get('/laporan/cetak-pdf', [ResellerController::class, 'exportSalesPdf'])->name('reports.pdf');

    // Peringatan Admin
    Route::get('/peringatan', [ResellerController::class, 'warnings'])->name('warnings');
    Route::post('/peringatan/{id}/klarifikasi', [ResellerController::class, 'submitClarification'])->name('warnings.clarify');

    // Pengaturan Toko, Pengajuan Ubah Info Toko, Operasional & Voucher Toko
    Route::get('/pengaturan', [ResellerController::class, 'settings'])->name('settings');
    Route::post('/pengaturan-deskripsi', [ResellerController::class, 'updateStoreDescription'])->name('store.description');
    Route::post('/pengaturan-operasional', [ResellerController::class, 'updateOperational'])->name('store.operational');
    Route::post('/ajukan-perubahan-toko', [ResellerController::class, 'requestStoreChange'])->name('store.change_request');
    Route::post('/ganti-password', [ResellerController::class, 'updatePassword'])->name('password.update');
    
    Route::post('/voucher', [ResellerController::class, 'storeVoucher'])->name('vouchers.store');
    Route::put('/voucher/{id}', [ResellerController::class, 'updateVoucher'])->name('vouchers.update');
    Route::delete('/voucher/{id}', [ResellerController::class, 'deleteVoucher'])->name('vouchers.delete');

        Route::post('/backup/download', [ResellerController::class, 'downloadStoreBackup'])->name('backup.download');
    Route::post('/backup/restore', [ResellerController::class, 'restoreStoreBackup'])->name('backup.restore');
    Route::delete('/hapus-akun-reseller', [ResellerController::class, 'deleteResellerAccount'])->name('account.delete');
    
    // Respon Komentar / Ulasan Produk
    Route::get('/respon-komentar', [ResellerController::class, 'reviews'])->name('reviews');
    Route::post('/respon-komentar/{id}/balas', [ResellerController::class, 'replyReview'])->name('reviews.reply');
});

// ==================== LOGIN TERPISAH SUPER ADMIN ====================
Route::get('/superadmin/login', [SuperAdminAuthController::class, 'showLogin'])->name('superadmin.login');
Route::post('/superadmin/login', [SuperAdminAuthController::class, 'login'])->name('superadmin.login.post');
Route::post('/superadmin/logout', [SuperAdminAuthController::class, 'logout'])->name('superadmin.logout')->middleware('auth');

// ==================== SUPER ADMIN CONSOLE ====================
Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');

    // Verifikasi UMKM (termasuk alias umkm agar notifikasi lama tetap jalan)
    Route::get('/verifikasi-umkm', [SuperAdminController::class, 'verifikasi'])->name('verifikasi');
    Route::redirect('/umkm', '/superadmin/verifikasi-umkm')->name('umkm');
    Route::post('/umkm/{id}/verifikasi', [SuperAdminController::class, 'verifyUmkm'])->name('umkm.verify');

    // Kelola UMKM & Toko
    Route::get('/kelola-umkm', [SuperAdminController::class, 'stores'])->name('stores');
    Route::post('/umkm/{id}/toggle-status', [SuperAdminController::class, 'toggleStoreStatus'])->name('umkm.toggle');

    // Tinjau Pengajuan Perbarui Data Seller
    Route::get('/perubahan-seller', [SuperAdminController::class, 'storeChangeRequests'])->name('store_changes');
    Route::post('/perubahan-seller/{id}/tinjau', [SuperAdminController::class, 'reviewStoreChangeRequest'])->name('store_changes.review');

    // Kelola Kategori
    Route::get('/kategori', [SuperAdminController::class, 'categories'])->name('categories');
    Route::post('/kategori', [SuperAdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/kategori/{id}', [SuperAdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/kategori/{id}', [SuperAdminController::class, 'deleteCategory'])->name('categories.delete');

    // Kelola Blog
    Route::get('/blog', [SuperAdminController::class, 'blogs'])->name('blogs');
    Route::post('/blog', [SuperAdminController::class, 'storeBlog'])->name('blogs.store');
    Route::put('/blog/{id}', [SuperAdminController::class, 'updateBlog'])->name('blogs.update');
    Route::delete('/blog/{id}', [SuperAdminController::class, 'deleteBlog'])->name('blogs.delete');
    Route::post('/blog/{id}/toggle', [SuperAdminController::class, 'toggleBlog'])->name('blogs.toggle');

    // Bantuan Customer & Peringatan (alias /pengaduan dialihkan otomatis ke Bantuan Customer)
    Route::redirect('/pengaduan', '/superadmin/bantuan')->name('complaints');
    Route::post('/pengaduan/{id}/balas', [SuperAdminController::class, 'replyComplaint'])->name('complaints.reply');
    Route::post('/peringatan', [SuperAdminController::class, 'sendWarning'])->name('warnings.store');
    Route::post('/peringatan/{id}/tinjau', [SuperAdminController::class, 'reviewWarning'])->name('warnings.review');

    // Laporan Marketplace
    Route::get('/laporan', [SuperAdminController::class, 'reports'])->name('reports');
    Route::post('/pengaturan-komisi', [SuperAdminController::class, 'updateCommissionTax'])->name('commission.update');

    // Notifikasi
    Route::get('/notifikasi', [SuperAdminController::class, 'notifications'])->name('notifications');
    Route::post('/notifikasi/baca-semua', [SuperAdminController::class, 'readAllNotifications'])->name('notifications.read');

    // Pengaturan & Voucher Marketplace
    Route::get('/pengaturan', [SuperAdminController::class, 'settings'])->name('settings');
    Route::post('/pengaturan-profil', [SuperAdminController::class, 'updateAdminProfile'])->name('profile.update');
    Route::post('/voucher', [SuperAdminController::class, 'storeMarketplaceVoucher'])->name('vouchers.store');
    Route::delete('/voucher/{id}', [SuperAdminController::class, 'deleteMarketplaceVoucher'])->name('vouchers.delete');

    // Bantuan Customer
    Route::get('/bantuan', [SuperAdminController::class, 'help'])->name('help');

    // Tambahkan di bawah route kategori:
    Route::post('/kategori/{id}/toggle', [SuperAdminController::class, 'toggleCategory'])->name('categories.toggle');

    // Tambahkan di bawah route pengaduan:
    Route::post('/pengaduan/{id}/selesai', [SuperAdminController::class, 'resolveComplaint'])->name('complaints.resolve');

    // Pengaturan, voucher, dan backup
    Route::post('/pengaturan-password', [SuperAdminController::class, 'updateAdminPassword'])->name('password.update');
    Route::put('/voucher/{id}', [SuperAdminController::class, 'updateMarketplaceVoucher'])->name('vouchers.update');
    Route::post('/backup/download', [SuperAdminController::class, 'downloadBackup'])->name('backup.download');
    Route::post('/backup/restore', [SuperAdminController::class, 'restoreBackup'])->name('backup.restore');

    // Kategori Blog
    Route::post('/blog-kategori', [SuperAdminController::class, 'storeBlogCategory'])->name('blog_categories.store');
    Route::delete('/blog-kategori/{id}', [SuperAdminController::class, 'deleteBlogCategory'])->name('blog_categories.delete');

    // Kelola Konten Beranda, Teks Berjalan, Tentang Kami & Footer
    Route::get('/konten-website', [SuperAdminController::class, 'siteContent'])->name('content');
    Route::post('/konten-website/beranda', [SuperAdminController::class, 'updateHomeContent'])->name('content.home');
    Route::post('/konten-website/tentang-kami', [SuperAdminController::class, 'updateAboutContent'])->name('content.about');
    Route::post('/konten-website/footer-blog', [SuperAdminController::class, 'updateFooterBlogContent'])->name('content.footer');

    // Hapus Notifikasi
    Route::delete('/notifikasi/{id}', [SuperAdminController::class, 'deleteNotification'])->name('notifications.delete');
    Route::delete('/notifikasi', [SuperAdminController::class, 'clearNotifications'])->name('notifications.clear');
});
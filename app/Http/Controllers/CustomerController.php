<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};
use Illuminate\Support\Str;
use App\Models\{
    Category, ProductCategory, Product, Store, Cart, Wishlist, Address, Voucher, UserVoucher,
    Order, OrderItem, Review, OrderClaim, Complaint, Blog, AppNotification, MarketplaceSetting, User
};

class CustomerController extends Controller
{
    public function home(Request $request)
    {
        // Kategori Umum Produk dari Super Admin (Gelang, Kalung, Cincin, Anting, dll.)
        $categories = Category::where('is_active', true)
            ->where('type', 'general')
            ->where('show_in_catalog', true)
            ->withCount('products')
            ->orderBy('name')
            ->get();

        $stores = Store::where('status', 'approved')->withCount('products')->take(8)->get();

        $query = Product::with(['store', 'productCategory', 'category'])
            ->where('is_active', true)
            ->whereHas('store', fn($q) => $q->where('status', 'approved'));

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn($sub) => $sub->where('name', 'like', "%$q%")
                ->orWhere('material', 'like', "%$q%")
                ->orWhereHas('productCategory', fn($pc) => $pc->where('name', 'like', "%$q%")));
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('store_category')) {
            $query->where('product_category_id', $request->store_category);
        }
        if ($request->filled('material')) {
            $query->where('material', 'like', '%' . $request->material . '%');
        }
        if ($request->sort === 'price_asc') $query->orderBy('price', 'asc');
        elseif ($request->sort === 'price_desc') $query->orderBy('price', 'desc');
        elseif ($request->sort === 'popular') $query->orderBy('sold_count', 'desc');
        else $query->latest();

        $products = $query->paginate(8)->withQueryString();
        $wishlistIds = Auth::check()
            ? Wishlist::where('user_id', Auth::id())->pluck('product_id')->toArray()
            : [];
        $latestReviews = Review::with(['user', 'product'])->latest()->take(3)->get();

        return view('customer.home', compact('categories', 'stores', 'products', 'wishlistIds', 'latestReviews'));
    }

    public function productDetail(string $slug)
    {
        $product = Product::with(['store', 'productCategory', 'category', 'reviews.user'])
            ->where('slug', $slug)->firstOrFail();

        $related = Product::where('id', '!=', $product->id)
            ->where('is_active', true)
            ->when($product->product_category_id, fn($q) => $q->where('product_category_id', $product->product_category_id))
            ->when(!$product->product_category_id && $product->category_id, fn($q) => $q->where('category_id', $product->category_id))
            ->take(4)->get();
        $isWishlisted = Auth::check() && Wishlist::where('user_id', Auth::id())->where('product_id', $product->id)->exists();

        return view('customer.product-detail', compact('product', 'related', 'isWishlisted'));
    }

    public function storeProfile(int $id)
    {
        $store = Store::with(['products' => fn($q) => $q->where('is_active', true), 'vouchers' => fn($q) => $q->where('is_active', true)->whereDate('end_date', '>=', now())])
            ->where('status', 'approved')->findOrFail($id);
        return view('customer.store-profile', compact('store'));
    }

    public function toggleWishlist(int $productId)
    {
        $existing = Wishlist::where('user_id', Auth::id())->where('product_id', $productId)->first();
        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Produk dihapus dari wishlist.');
        }
        Wishlist::create(['user_id' => Auth::id(), 'product_id' => $productId]);
        return back()->with('success', 'Produk ditambahkan ke wishlist!');
    }

    public function cartCheckout()
    {
        $carts = Cart::with(['product.store', 'product.category'])->where('user_id', Auth::id())->get();
        $addresses = Address::where('user_id', Auth::id())->orderByDesc('is_default')->get();
        $claimedVouchers = UserVoucher::with('voucher.store')
            ->where('user_id', Auth::id())->where('is_used', false)
            ->whereHas('voucher', fn($q) => $q->where('is_active', true)->whereDate('end_date', '>=', now()))
            ->get();
        $taxRate = (float) MarketplaceSetting::getVal('tax_rate', 11);

        return view('customer.cart-checkout', compact('carts', 'addresses', 'claimedVouchers', 'taxRate'));
    }

    public function addToCart(Request $request, int $productId)
    {
        $product = Product::findOrFail($productId);
        $qty = max(1, (int) $request->input('quantity', 1));
        if ($product->stock < $qty) {
            return back()->with('error', 'Stok perhiasan tidak mencukupi.');
        }

        $cart = Cart::where('user_id', Auth::id())->where('product_id', $productId)->first();
        if ($cart) {
            $cart->increment('quantity', $qty);
        } else {
            Cart::create(['user_id' => Auth::id(), 'product_id' => $productId, 'quantity' => $qty]);
        }

        return redirect()->route('customer.cart')->with('success', 'Perhiasan ditambahkan ke keranjang!');
    }

    public function updateCart(Request $request, int $id)
    {
        $cart = Cart::where('user_id', Auth::id())->findOrFail($id);
        $qty = max(1, (int) $request->quantity);
        if ($qty > $cart->product->stock) {
            return back()->with('error', 'Jumlah melebihi stok tersedia.');
        }
        $cart->update(['quantity' => $qty]);
        return back()->with('success', 'Jumlah keranjang diperbarui.');
    }

    public function removeCart(int $id)
    {
        Cart::where('user_id', Auth::id())->findOrFail($id)->delete();
        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'address_id' => 'required|exists:addresses,id',
            'courier' => 'required|string',
            'payment_method' => 'required|string',
        ]);

        $carts = Cart::with(['product.store', 'product.category'])->where('user_id', Auth::id())->get();
        if ($carts->isEmpty()) return back()->with('error', 'Keranjang Anda kosong.');

        $address = Address::where('user_id', Auth::id())->findOrFail($request->address_id);
        $shippingCost = match ($request->courier) {
            'JNE YES (Asuransi Emas)' => 35000,
            'SiCepat BEST (Asuransi)' => 30000,
            'J&T Express Reguler' => 20000,
            default => 25000,
        };

        $defaultCommRate = (float) MarketplaceSetting::getVal('commission_rate', 5);
        $taxRate = (float) MarketplaceSetting::getVal('tax_rate', 11);

        // Kelompokkan pesanan per toko (seperti Shopee/Tokopedia)
        $grouped = $carts->groupBy(fn($c) => $c->product->store_id);

        $mpVoucher = $request->filled('marketplace_voucher_id')
            ? UserVoucher::with('voucher')->where('user_id', Auth::id())->where('is_used', false)->find($request->marketplace_voucher_id)
            : null;
        $storeVoucher = $request->filled('store_voucher_id')
            ? UserVoucher::with('voucher')->where('user_id', Auth::id())->where('is_used', false)->find($request->store_voucher_id)
            : null;

        DB::transaction(function () use ($grouped, $address, $request, $shippingCost, $defaultCommRate, $taxRate, &$mpVoucher, &$storeVoucher) {
            foreach ($grouped as $storeId => $items) {
                $subtotal = 0;
                $commission = 0;

                foreach ($items as $cartItem) {
                    if ($cartItem->product->stock < $cartItem->quantity) {
                        throw new \Exception("Stok {$cartItem->product->name} tidak mencukupi.");
                    }
                    $line = $cartItem->product->price * $cartItem->quantity;
                    $subtotal += $line;
                    $rate = $cartItem->product->category->custom_commission ?? $defaultCommRate;
                    $commission += round($line * ($rate / 100));
                }

                $insuranceCost = round($subtotal * 0.002); // Asuransi perhiasan 0.2%
                $storeDisc = 0;
                $mpDisc = 0;

                if ($storeVoucher && $storeVoucher->voucher->store_id == $storeId && $subtotal >= $storeVoucher->voucher->min_purchase) {
                    $v = $storeVoucher->voucher;
                    $storeDisc = $v->discount_type === 'percent' ? round($subtotal * ($v->discount_value / 100)) : $v->discount_value;
                    $storeVoucher->update(['is_used' => true, 'used_at' => now()]);
                    $storeVoucher = null;
                }

                if ($mpVoucher && is_null($mpVoucher->voucher->store_id) && $subtotal >= $mpVoucher->voucher->min_purchase) {
                    $v = $mpVoucher->voucher;
                    $mpDisc = $v->discount_type === 'percent' ? round($subtotal * ($v->discount_value / 100)) : $v->discount_value;
                    $mpVoucher->update(['is_used' => true, 'used_at' => now()]);
                    $mpVoucher = null;
                }

                $taxable = max(0, $subtotal - $storeDisc - $mpDisc);
                $taxAmount = round($taxable * ($taxRate / 100));
                $totalAmount = $taxable + $taxAmount + $shippingCost + $insuranceCost;

                $order = Order::create([
                    'order_number' => 'AUR-' . date('Ymd') . '-' . strtoupper(Str::random(5)),
                    'user_id' => Auth::id(),
                    'store_id' => $storeId,
                    'address_snapshot' => $address->toArray(),
                    'courier' => $request->courier,
                    'shipping_cost' => $shippingCost,
                    'insurance_cost' => $insuranceCost,
                    'subtotal' => $subtotal,
                    'store_discount' => $storeDisc,
                    'marketplace_discount' => $mpDisc,
                    'commission_amount' => $commission,
                    'tax_amount' => $taxAmount,
                    'total_amount' => $totalAmount,
                    'payment_method' => $request->payment_method,
                    'payment_status' => 'paid',
                    'status' => 'processing',
                    'paid_at' => now(),
                ]);

                $storeOwnerId = Store::find($storeId)->user_id;

                foreach ($items as $cartItem) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $cartItem->product_id,
                        'product_name' => $cartItem->product->name,
                        'price' => $cartItem->product->price,
                        'quantity' => $cartItem->quantity,
                        'subtotal' => $cartItem->product->price * $cartItem->quantity,
                    ]);
                    $cartItem->product->decrement('stock', $cartItem->quantity);
                    $cartItem->product->refresh();

                    // Notifikasi otomatis ke reseller jika stok mencapai atau di bawah batas stok menipis
                    $threshold = $cartItem->product->low_stock_threshold ?? 5;
                    if ($cartItem->product->stock <= 0) {
                        AppNotification::send(
                            $storeOwnerId,
                            'Stok Produk Habis! — ' . $cartItem->product->name,
                            "Stok produk \"{$cartItem->product->name}\" telah habis (0 pcs). Segera lakukan penambahan stok.",
                            'stock_alert',
                            route('reseller.products', ['card' => 'out_of_stock'])
                        );
                    } elseif ($cartItem->product->stock <= $threshold) {
                        AppNotification::send(
                            $storeOwnerId,
                            'Stok Menipis! — ' . $cartItem->product->name,
                            "Stok produk \"{$cartItem->product->name}\" tersisa {$cartItem->product->stock} pcs (batas peringatan: ≤ {$threshold} pcs).",
                            'stock_alert',
                            route('reseller.products', ['card' => 'low_stock'])
                        );
                    }
                }

                AppNotification::send($storeOwnerId, 'Pesanan Baru Masuk (Lunas)!', "Pesanan {$order->order_number} telah LUNAS via {$request->payment_method}. Segera proses & kemas pesanan.", 'order', route('reseller.orders'));
                AppNotification::send(Auth::id(), 'Pembayaran Berhasil', "Pesanan {$order->order_number} telah LUNAS dan diteruskan ke penjual untuk diproses.", 'order', route('customer.orders'));
            }

            Cart::where('user_id', Auth::id())->delete();
        });

        return redirect()->route('customer.orders')->with('success', 'Pembayaran berhasil! Pesanan Anda langsung masuk ke Pesanan Saya dan diteruskan ke penjual.');
    }

    public function addresses()
    {
        $addresses = Address::where('user_id', Auth::id())->orderByDesc('is_default')->get();
        return view('customer.addresses', compact('addresses'));
    }

    public function storeAddress(Request $request)
    {
        $data = $request->validate([
            'recipient_name' => 'required|string|max:120',
            'phone'          => 'required|string|max:25',
            'province'       => 'required|string|max:120',
            'city'           => 'required|string|max:120',
            'district'       => 'required|string|max:120',
            'village'        => 'required|string|max:120',
            'landmark'       => 'nullable|string|max:255',
            'house_number'   => 'nullable|string|max:80',
            'postal_code'    => 'required|string|max:20',
            'latitude'       => 'nullable|numeric',
            'longitude'      => 'nullable|numeric',
        ]);
        $data['user_id'] = Auth::id();
        $data['is_default'] = $request->boolean('is_default') || Address::where('user_id', Auth::id())->count() === 0;
        if ($data['is_default']) {
            Address::where('user_id', Auth::id())->update(['is_default' => false]);
        }
        Address::create($data);
        return back()->with('success', 'Alamat pengiriman berhasil ditambahkan.');
    }

    public function updateAddress(Request $request, int $id)
    {
        $address = Address::where('user_id', Auth::id())->findOrFail($id);
        $data = $request->validate([
            'recipient_name' => 'required|string|max:120',
            'phone'          => 'required|string|max:25',
            'province'       => 'required|string|max:120',
            'city'           => 'required|string|max:120',
            'district'       => 'required|string|max:120',
            'village'        => 'required|string|max:120',
            'landmark'       => 'nullable|string|max:255',
            'house_number'   => 'nullable|string|max:80',
            'postal_code'    => 'required|string|max:20',
            'latitude'       => 'nullable|numeric',
            'longitude'      => 'nullable|numeric',
        ]);
        if ($request->boolean('is_default')) {
            Address::where('user_id', Auth::id())->update(['is_default' => false]);
            $data['is_default'] = true;
        }
        $address->update($data);
        return back()->with('success', 'Alamat pengiriman berhasil diperbarui.');
    }

    public function setDefaultAddress(int $id)
    {
        $address = Address::where('user_id', Auth::id())->findOrFail($id);
        Address::where('user_id', Auth::id())->update(['is_default' => false]);
        $address->update(['is_default' => true]);
        return back()->with('success', "Alamat \"{$address->recipient_name}\" kini dijadikan Alamat Utama.");
    }

    public function deleteAddress(int $id)
    {
        $address = Address::where('user_id', Auth::id())->findOrFail($id);
        $wasDefault = (bool) $address->is_default;
        $address->delete();

        if ($wasDefault) {
            $next = Address::where('user_id', Auth::id())->latest()->first();
            if ($next) {
                $next->update(['is_default' => true]);
            }
        }
        return back()->with('success', 'Alamat pengiriman dihapus.');
    }

    public function orders()
    {
        $orders = Order::with(['store', 'items.product', 'reviews', 'claims'])
            ->where('user_id', Auth::id())->latest()->get();
        return view('customer.orders', compact('orders'));
    }

    public function payOrder(int $id)
    {
        $order = Order::where('user_id', Auth::id())->where('status', 'pending_payment')->findOrFail($id);
        $order->update([
            'payment_status' => 'paid',
            'status' => 'processing',
            'paid_at' => now(),
        ]);

        AppNotification::send($order->store->user_id, 'Pembayaran Diterima!', "Pesanan {$order->order_number} telah LUNAS. Segera proses & cetak resi.", 'order', route('reseller.orders'));
        AppNotification::send(Auth::id(), 'Pembayaran Berhasil', "Pesanan {$order->order_number} sedang diproses oleh penjual.", 'order', route('customer.orders'));

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi! Pesanan diteruskan ke penjual.');
    }

    public function cancelOrder(Request $request, int $id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        if (!in_array($order->status, ['pending_payment', 'processing'])) {
            AppNotification::send(Auth::id(), 'Pembatalan Ditolak', "Pesanan {$order->order_number} tidak dapat dibatalkan karena sudah siap kirim/dikirim.", 'warning', route('customer.orders'));
            return back()->with('error', 'Pesanan tidak dapat dibatalkan karena sudah dicetak resi atau dikirim.');
        }

        foreach ($order->items as $item) {
            $item->product?->increment('stock', $item->quantity);
        }

        $order->update([
            'status' => 'cancelled',
            'payment_status' => $order->payment_status === 'paid' ? 'refunded' : 'unpaid',
            'cancel_reason' => $request->input('cancel_reason', 'Dibatalkan oleh pembeli'),
        ]);

        AppNotification::send($order->store->user_id, 'Pesanan Dibatalkan', "Pesanan {$order->order_number} dibatalkan oleh customer.", 'order', route('reseller.orders'));
        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function completeOrder(int $id)
    {
        $order = Order::where('user_id', Auth::id())->where('status', 'shipped')->findOrFail($id);
        $order->update(['status' => 'completed', 'completed_at' => now()]);
        foreach ($order->items as $item) {
            $item->product?->increment('sold_count', $item->quantity);
        }
        AppNotification::send($order->store->user_id, 'Pesanan Selesai', "Customer telah menerima pesanan {$order->order_number}.", 'order', route('reseller.orders'));
        return back()->with('success', 'Pesanan selesai! Silakan berikan rating dan ulasan perhiasan Anda.');
    }

    public function submitReview(Request $request, int $id)
    {
        $order = Order::where('user_id', Auth::id())->where('status', 'completed')->findOrFail($id);
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string',
            'media' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov|max:10240',
        ]);

        $path = null;
        $type = null;
        if ($request->hasFile('media')) {
            $path = $request->file('media')->store('reviews', 'public');
            $type = str_contains($request->file('media')->getMimeType(), 'video') ? 'video' : 'image';
        }

        Review::create([
            'order_id' => $order->id,
            'product_id' => $request->product_id,
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
            'media_path' => $path,
            'media_type' => $type,
        ]);

        if ($request->rating < 3) {
            AppNotification::send(
                $order->store->user_id,
                "Ulasan Rating Rendah ({$request->rating}★) — {$order->order_number}",
                Auth::user()->name . " memberi rating {$request->rating} bintang: \"" . Str::limit($request->comment, 90) . "\"",
                'review_alert',
                route('reseller.store')
            );
        }
        // Update rata-rata rating toko
        $avg = Review::whereHas('product', fn($q) => $q->where('store_id', $order->store_id))->avg('rating') ?? 5;
        $order->store->update(['rating_avg' => round($avg, 2)]);

        return back()->with('success', 'Terima kasih! Ulasan Anda telah dipublikasikan.');
    }

    public function submitClaim(Request $request, int $id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);
        $request->validate([
            'type' => 'required|in:return,refund,damage',
            'reason' => 'required|string',
            'media' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov|max:10240',
        ]);

        $path = $request->hasFile('media') ? $request->file('media')->store('claims', 'public') : null;
        OrderClaim::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'store_id' => $order->store_id,
            'type' => $request->type,
            'reason' => $request->reason,
            'media_path' => $path,
        ]);

        AppNotification::send(Auth::id(), 'Pengajuan Terkirim', "Pengajuan terkait pesanan {$order->order_number} sedang diproses.", 'claim', route('customer.orders'));
        return back()->with('success', 'Pengajuan terkait pesanan berhasil dikirim.');
    }

    public function vouchersInfo()
    {
        $vouchers = Voucher::with('store')->where('is_active', true)->whereDate('end_date', '>=', now())->latest()->get();
        $claimedIds = Auth::check() ? UserVoucher::where('user_id', Auth::id())->pluck('voucher_id')->toArray() : [];
        $blogs = Blog::with('author')->where('is_published', true)->latest()->get();
        $aboutUs = MarketplaceSetting::getVal('about_us');

        return view('customer.vouchers-info', compact('vouchers', 'claimedIds', 'blogs', 'aboutUs'));
    }

    public function claimVoucher(int $id)
    {
        $voucher = Voucher::where('is_active', true)->findOrFail($id);
        if ($voucher->claimed_count >= $voucher->quota) {
            return back()->with('error', 'Kuota voucher sudah habis.');
        }
        $exists = UserVoucher::where('user_id', Auth::id())->where('voucher_id', $id)->exists();
        if ($exists) return back()->with('error', 'Anda sudah mengklaim voucher ini.');

        UserVoucher::create(['user_id' => Auth::id(), 'voucher_id' => $id]);
        $voucher->increment('claimed_count');

        return back()->with('success', "Voucher {$voucher->code} berhasil diklaim! Gunakan saat checkout.");
    }

    public function helpNotifications()
    {
        $complaints = Complaint::with(['store', 'order'])->where('user_id', Auth::id())->latest()->get();
        $notifications = AppNotification::where('user_id', Auth::id())->latest()->get();
        $stores = Store::where('status', 'approved')->get();
        $orders = Order::where('user_id', Auth::id())->latest()->get();

        return view('customer.help-notifications', compact('complaints', 'notifications', 'stores', 'orders'));
    }

    public function submitComplaint(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:complaint,help',
            'store_id' => 'nullable|exists:stores,id',
            'order_id' => 'nullable|exists:orders,id',
            'subject' => 'required|string|max:150',
            'message' => 'required|string',
            'media' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov|max:10240',
        ]);

        $path = $request->hasFile('media') ? $request->file('media')->store('complaints', 'public') : null;
        Complaint::create([
            'user_id' => Auth::id(),
            'store_id' => $data['store_id'] ?? null,
            'order_id' => $data['order_id'] ?? null,
            'type' => $data['type'],
            'subject' => $data['subject'],
            'message' => $data['message'],
            'media_path' => $path,
        ]);

        foreach (User::where('role', 'superadmin')->get() as $admin) {
            AppNotification::send($admin->id, 'Pengaduan / Bantuan Baru', "{$data['subject']} dari " . Auth::user()->name, 'complaint', route('superadmin.complaints'));
        }

        return back()->with('success', 'Pesan bantuan / pengaduan berhasil dikirim ke tim Super Admin.');
    }

    public function readAllNotifications()
    {
        AppNotification::where('user_id', Auth::id())->update(['is_read' => true]);
        return back()->with('success', 'Semua notifikasi ditandai telah dibaca.');
    }

    public function deleteNotification(int $id)
    {
        AppNotification::where('user_id', Auth::id())->where('id', $id)->delete();
        return back()->with('success', 'Notifikasi dihapus.');
    }
}
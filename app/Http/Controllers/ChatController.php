<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{Conversation, Message, Store};

class ChatController extends Controller
{
    // Halaman Utama Chat (Berlaku untuk Customer maupun Reseller)
    public function index(Request $request)
    {
        $user = Auth::user();
        $isResellerMode = $user->role === 'reseller' && $request->get('mode') === 'reseller';

        if ($isResellerMode && $user->store) {
            $conversations = Conversation::with(['customer', 'product', 'latestMessage'])
                ->withCount(['messages as unread_count' => fn($q) => $q->where('sender_id', '!=', $user->id)->where('is_read', false)])
                ->where('store_id', $user->store->id)
                ->orderByDesc('last_message_at')
                ->get();
        } else {
            $conversations = Conversation::with(['store', 'product', 'latestMessage'])
                ->withCount(['messages as unread_count' => fn($q) => $q->where('sender_id', '!=', $user->id)->where('is_read', false)])
                ->where('customer_id', $user->id)
                ->orderByDesc('last_message_at')
                ->get();
        }

        $activeId = $request->integer('c') ?: ($conversations->first()->id ?? null);
        $layout = $isResellerMode ? 'layouts.reseller' : 'layouts.customer';
        return view('chat.index', compact('conversations', 'activeId', 'isResellerMode', 'layout'));
    }

    // API JSON: Jumlah pesan masuk belum dibaca (untuk badge angka real-time)
    public function unreadCount(Request $request)
    {
        $user = Auth::user();
        $isResellerMode = $user->role === 'reseller' && $request->get('mode') === 'reseller';

        if ($isResellerMode && $user->store) {
            $storeId = $user->store->id;
            $perConversation = Message::selectRaw('conversation_id, COUNT(*) as total')
                ->whereHas('conversation', fn($q) => $q->where('store_id', $storeId))
                ->where('sender_id', '!=', $user->id)
                ->where('is_read', false)
                ->groupBy('conversation_id')
                ->pluck('total', 'conversation_id');
        } else {
            $perConversation = Message::selectRaw('conversation_id, COUNT(*) as total')
                ->whereHas('conversation', fn($q) => $q->where('customer_id', $user->id))
                ->where('sender_id', '!=', $user->id)
                ->where('is_read', false)
                ->groupBy('conversation_id')
                ->pluck('total', 'conversation_id');
        }

        return response()->json([
            'total'            => (int) $perConversation->sum(),
            'per_conversation' => $perConversation,
        ]);
    }

    // Customer memulai chat dengan toko (opsional menyertakan produk yang ditanyakan)
    public function start(Request $request, int $storeId)
    {
        $store = Store::where('status', 'approved')->findOrFail($storeId);
        if ($store->user_id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat mengirim chat ke toko Anda sendiri.');
        }

        $conv = Conversation::firstOrCreate(
            ['customer_id' => Auth::id(), 'store_id' => $store->id],
            ['last_message_at' => now()]
        );

        if ($request->filled('product_id')) {
            $conv->update(['product_id' => $request->integer('product_id')]);
        }

        return redirect()->route('chat.index', ['c' => $conv->id]);
    }

    // API JSON: Ambil seluruh pesan percakapan (di-polling setiap 2.5 detik oleh frontend)
    public function fetchMessages(int $conversationId)
    {
        $conv = $this->authorizedConversation($conversationId);

        // Tandai pesan dari lawan bicara sebagai sudah dibaca
        Message::where('conversation_id', $conv->id)
            ->where('sender_id', '!=', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $messages = $conv->messages()->with('sender:id,name')->get()->map(fn($m) => [
            'id'         => $m->id,
            'sender_id'  => $m->sender_id,
            'sender'     => $m->sender->name,
            'is_mine'    => $m->sender_id === Auth::id(),
            'body'       => $m->body,
            'attachment' => $m->attachment ? asset('storage/' . $m->attachment) : null,
            'is_read'    => (bool) $m->is_read,
            'time'       => $m->created_at->format('H:i'),
        ]);

        return response()->json([
            'messages' => $messages,
            'product'  => $conv->product ? [
                'name'  => $conv->product->name,
                'price' => 'Rp ' . number_format($conv->product->price, 0, ',', '.'),
                'url'   => route('product.detail', $conv->product->slug),
            ] : null,
        ]);
    }

    // API JSON: Kirim pesan teks / foto secara real-time
    public function sendMessage(Request $request, int $conversationId)
    {
        $conv = $this->authorizedConversation($conversationId);

        $request->validate([
            'body'       => 'nullable|string|max:2000',
            'attachment' => 'nullable|image|max:4096',
        ]);

        if (!$request->filled('body') && !$request->hasFile('attachment')) {
            return response()->json(['error' => 'Pesan atau gambar wajib diisi.'], 422);
        }

        $path = $request->hasFile('attachment')
            ? $request->file('attachment')->store('chat_media', 'public')
            : null;

        $msg = Message::create([
            'conversation_id' => $conv->id,
            'sender_id'       => Auth::id(),
            'body'            => $request->body,
            'attachment'      => $path,
        ]);

        $conv->update(['last_message_at' => now()]);

        return response()->json([
            'id'         => $msg->id,
            'sender_id'  => $msg->sender_id,
            'sender'     => Auth::user()->name,
            'is_mine'    => true,
            'body'       => $msg->body,
            'attachment' => $msg->attachment ? asset('storage/' . $msg->attachment) : null,
            'is_read'    => false,
            'time'       => $msg->created_at->format('H:i'),
        ]);
    }

    private function authorizedConversation(int $id): Conversation
    {
        $conv = Conversation::with(['store', 'product'])->findOrFail($id);
        $userId = Auth::id();
        $isOwner = ($conv->customer_id === $userId) || ($conv->store->user_id === $userId);
        abort_unless($isOwner, 403, 'Akses percakapan ditolak.');
        return $conv;
    }
}
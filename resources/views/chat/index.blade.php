@extends($layout)
@section('title', 'Chat Real-Time — Pearlys')
@section('page_title', 'Chat dengan Customer')
@section('content')
<div class="{{ $isResellerMode ? '' : 'max-w-6xl mx-auto px-4 my-8' }}">
    <div class="bg-white rounded-3xl border border-[#EFE5DC] shadow-sm overflow-hidden grid md:grid-cols-3 h-[600px]"
         x-data="chatApp({{ $activeId ?? 'null' }}, @js($conversations->pluck('unread_count', 'id')))">

        {{-- Daftar Percakapan (Kiri) --}}
        <div class="border-r border-[#EFE5DC] flex flex-col">
            <div class="p-4 border-b border-[#EFE5DC] bg-[#FAF6F1] font-bold text-sm flex justify-between items-center text-[#4B0811]">
                <span><i class="fa-solid fa-comments text-[#6D0F1B] mr-2"></i>Kotak Masuk Chat</span>
                <span class="text-[11px] font-normal text-emerald-600">● Live</span>
            </div>
            <div class="flex-1 overflow-y-auto divide-y divide-[#F4EAE1]">
                @forelse($conversations as $c)
                    @php $partnerName = $isResellerMode ? $c->customer->name : $c->store->store_name; @endphp
                    <button @click="selectConversation({{ $c->id }}, '{{ addslashes($partnerName) }}')"
                            :class="activeId === {{ $c->id }} ? 'bg-[#FAF6F1] border-l-4 border-[#6D0F1B]' : 'hover:bg-[#FAF6F1]/60'"
                            class="w-full text-left p-4 transition">
                        <div class="flex justify-between items-center gap-2">
                            <strong class="text-sm text-[#3A050C] truncate">{{ $partnerName }}</strong>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <span x-show="(unreadMap[{{ $c->id }}] || 0) > 0"
                                      x-text="unreadMap[{{ $c->id }}] > 99 ? '99+' : unreadMap[{{ $c->id }}]"
                                      x-cloak
                                      class="bg-[#6D0F1B] text-white text-[10px] font-extrabold min-w-[18px] h-[18px] px-1.5 rounded-full inline-flex items-center justify-center"></span>
                                <span class="text-[10px] text-stone-400">{{ $c->last_message_at?->diffForHumans() }}</span>
                            </div>
                        </div>
                        <p class="text-xs text-stone-500 truncate mt-1">
                            {{ $c->latestMessage->body ?? ($c->latestMessage?->attachment ? '📷 Mengirim foto' : 'Mulai percakapan...') }}
                        </p>
                    </button>
                @empty
                    <div class="p-6 text-center text-xs text-stone-400">
                        Belum ada percakapan.<br>
                        <span class="text-[11px]">Buka halaman detail produk lalu klik <strong>Chat Penjual</strong> untuk memulai.</span>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Ruang Obrolan (Kanan) --}}
        <div class="md:col-span-2 flex flex-col bg-[#FAF6F1]">
            <template x-if="!activeId">
                <div class="flex-1 flex flex-col items-center justify-center text-stone-400 text-sm">
                    <i class="fa-regular fa-comment-dots text-4xl mb-2 text-[#6D0F1B]/30"></i>
                    <p>Pilih percakapan di sebelah kiri untuk mulai mengobrol.</p>
                </div>
            </template>

            <template x-if="activeId">
                <div class="flex-1 flex flex-col h-full min-h-0">
                    {{-- Header & Kartu Produk Terkait --}}
                    <div class="p-4 bg-white border-b border-[#EFE5DC] flex flex-wrap justify-between items-center gap-2">
                        <div>
                            <div class="font-bold text-sm text-[#4B0811]" x-text="partnerName || 'Ruang Obrolan'"></div>
                            <div class="text-[11px] text-emerald-600">Terhubung • Pembaruan otomatis aktif</div>
                        </div>
                        <template x-if="product">
                            <a :href="product.url" class="text-xs bg-[#FAF6F1] border border-[#EAE0D5] px-3 py-1.5 rounded-full hover:bg-[#F4EAE1]">
                                <span class="font-semibold text-[#3A050C]" x-text="product.name"></span>
                                <span class="text-[#6D0F1B] font-bold ml-1" x-text="product.price"></span>
                            </a>
                        </template>
                    </div>

                    {{-- Gelembung Pesan --}}
                    <div id="chatBox" class="flex-1 overflow-y-auto p-4 space-y-3">
                        <template x-for="m in messages" :key="m.id">
                            <div :class="m.is_mine ? 'flex justify-end' : 'flex justify-start'">
                                <div :class="m.is_mine ? 'bg-[#6D0F1B] text-white rounded-br-none' : 'bg-white border border-[#EFE5DC] text-[#3A050C] rounded-bl-none'"
                                     class="max-w-[75%] rounded-2xl px-4 py-2.5 shadow-sm text-sm">
                                    <template x-if="m.attachment">
                                        <a :href="m.attachment" target="_blank">
                                            <img :src="m.attachment" class="max-h-48 rounded-xl mb-2 border">
                                        </a>
                                    </template>
                                    <p x-show="m.body" x-text="m.body" class="whitespace-pre-line"></p>
                                    <div class="text-[10px] mt-1 flex items-center justify-end gap-1 opacity-75">
                                        <span x-text="m.time"></span>
                                        <template x-if="m.is_mine">
                                            <span x-text="m.is_read ? '✓✓' : '✓'" :class="m.is_read ? 'text-[#C9A24B]' : ''"></span>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Form Kirim Pesan --}}
                    <form @submit.prevent="send()" class="p-3 bg-white border-t border-[#EFE5DC] flex items-center gap-2">
                        <label class="cursor-pointer w-10 h-10 rounded-full border border-[#EAE0D5] flex items-center justify-center text-[#6D0F1B] hover:bg-[#FAF6F1]" title="Kirim Foto">
                            <i class="fa-solid fa-image"></i>
                            <input type="file" x-ref="fileInput" accept="image/*" class="hidden" @change="fileName = $event.target.files[0]?.name || ''">
                        </label>
                        <div class="flex-1">
                            <input type="text" x-model="newBody" placeholder="Tulis pesan mengenai kadar, ukuran, atau ketersediaan..."
                                   class="w-full bg-[#FAF6F1] border border-[#EAE0D5] rounded-full px-4 py-2 text-sm focus:outline-none focus:border-[#6D0F1B]">
                            <div x-show="fileName" class="text-[11px] text-[#6D0F1B] ml-3 mt-0.5">Lampiran: <span x-text="fileName"></span></div>
                        </div>
                        <button :disabled="sending" class="bg-[#6D0F1B] hover:bg-[#520914] text-white w-10 h-10 rounded-full flex items-center justify-center">
                            <i class="fa-solid fa-paper-plane text-xs"></i>
                        </button>
                    </form>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
function chatApp(initialId, initialUnreadMap) {
    return {
        activeId: initialId, partnerName: '', messages: [], product: null, newBody: '', fileName: '', sending: false, timer: null,
        unreadMap: initialUnreadMap || {},
        init() {
            window.addEventListener('reseller-chat-unread', (e) => {
                if (e.detail && e.detail.per_conversation) {
                    this.unreadMap = e.detail.per_conversation;
                }
            });
            if (this.activeId) this.loadMessages(true);
            this.timer = setInterval(() => { if (this.activeId) this.loadMessages(false); }, 2500);
        },
        selectConversation(id, name) {
            this.activeId = id; this.partnerName = name; this.messages = []; this.loadMessages(true);
        },
        async loadMessages(scrollBottom) {
            const prevCount = this.messages.length;
            const res = await fetch(`/chat/${this.activeId}/messages`);
            if (!res.ok) return;
            const data = await res.json();
            this.messages = data.messages;
            this.product = data.product;
            if (this.unreadMap[this.activeId]) {
                delete this.unreadMap[this.activeId];
            }
            if (typeof window.refreshResellerChatBadge === 'function') {
                window.refreshResellerChatBadge();
            }
            if (scrollBottom || data.messages.length > prevCount) {
                this.$nextTick(() => { const box = document.getElementById('chatBox'); if (box) box.scrollTop = box.scrollHeight; });
            }
        },
        async send() {
            if (!this.newBody.trim() && !this.$refs.fileInput.files.length) return;
            this.sending = true;
            const fd = new FormData();
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('body', this.newBody);
            if (this.$refs.fileInput.files[0]) fd.append('attachment', this.$refs.fileInput.files[0]);
            const res = await fetch(`/chat/${this.activeId}/send`, { method: 'POST', body: fd });
            if (res.ok) {
                this.messages.push(await res.json());
                this.newBody = ''; this.fileName = ''; this.$refs.fileInput.value = '';
                this.$nextTick(() => { const box = document.getElementById('chatBox'); if (box) box.scrollTop = box.scrollHeight; });
            }
            this.sending = false;
        }
    }
}
</script>
@endsection
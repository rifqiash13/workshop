<style>
    .chat-container-height {
        height: calc(100dvh - 200px) !important;
    }
    @media (min-width: 1024px) {
        .chat-container-height {
            height: calc(100dvh - 280px) !important;
            min-height: 520px !important;
        }
    }
</style>
<div class="chat-container-height flex bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm">
    
    {{-- Left Sidebar: List of Chats --}}
    <div x-data="{ filter: 'all' }" class="w-full sm:w-1/3 border-r border-zinc-200 dark:border-zinc-800 flex-col {{ (request()->has('booking') || request()->has('contact')) ? 'hidden sm:flex' : 'flex' }}">
        <div class="p-3.5 sm:p-4 border-b border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/50">
            <h2 class="font-bold text-sm sm:text-base text-zinc-900 dark:text-white">Pesan Pelanggan</h2>
            <p class="text-[11px] sm:text-xs text-zinc-500 mt-0.5 mb-2.5">Chat seputar service kendaraan dan pertanyaan</p>
            
            <div class="flex items-center gap-1 bg-zinc-200/50 dark:bg-zinc-950/50 p-1 rounded-lg">
                <button @click="filter = 'all'" :class="filter === 'all' ? 'bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white shadow-sm' : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-600 dark:text-zinc-300'" class="flex-1 text-[11px] sm:text-xs font-semibold py-1 sm:py-1.5 px-2 rounded-md transition-all">Semua</button>
                <button @click="filter = 'booking'" :class="filter === 'booking' ? 'bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white shadow-sm' : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-600 dark:text-zinc-300'" class="flex-1 text-[11px] sm:text-xs font-semibold py-1 sm:py-1.5 px-2 rounded-md transition-all">Booking</button>
                <button @click="filter = 'contact'" :class="filter === 'contact' ? 'bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white shadow-sm' : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-600 dark:text-zinc-300'" class="flex-1 text-[11px] sm:text-xs font-semibold py-1 sm:py-1.5 px-2 rounded-md transition-all">Website</button>
            </div>
        </div>
        
        <div class="flex-1 overflow-y-auto custom-scrollbar">
            @if($chats->isEmpty())
                <div class="p-8 text-center text-zinc-500 dark:text-zinc-400 text-sm">
                    Belum ada pesan.
                </div>
            @else
                @foreach($chats as $chat)
                    @php 
                        $isActive = ($activeType === $chat->type && $activeItem && $activeItem->id === $chat->id); 
                    @endphp
                    <a x-show="filter === 'all' || filter === '{{ $chat->type }}'" href="{{ route('admin.messages', [$chat->type => $chat->id]) }}" class="block p-3.5 sm:p-4 border-b border-zinc-100 dark:border-zinc-800/50 hover:bg-zinc-50 dark:hover:bg-white dark:bg-zinc-800 transition-colors {{ $isActive ? 'bg-orange-50/50 dark:bg-orange-900/10' : '' }}">
                        <div class="flex items-start justify-between mb-0.5">
                            <span class="font-bold text-xs sm:text-sm text-zinc-900 dark:text-white line-clamp-1">{{ $chat->name }}</span>
                            <span class="text-[10px] sm:text-xs text-zinc-500 dark:text-zinc-400 whitespace-nowrap ml-2">{{ $chat->time ? $chat->time->format('H:i') : '' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] sm:text-xs text-zinc-500 dark:text-zinc-400 font-medium">{{ $chat->subtitle }}</span>
                            @if($chat->has_unread)
                                <span class="w-2 h-2 bg-orange-500 rounded-full"></span>
                            @endif
                        </div>
                        <p class="text-[11px] sm:text-xs text-zinc-500 mt-1.5 line-clamp-1 {{ $chat->has_unread ? 'font-bold text-zinc-800 dark:text-zinc-200' : '' }}">
                            {{ $chat->last_message ?: 'Mulai percakapan' }}
                        </p>
                    </a>
                @endforeach
            @endif
        </div>
    </div>

    {{-- Right Panel: Chat Room --}}
    <div class="flex-1 flex-col {{ (request()->has('booking') || request()->has('contact')) ? 'flex' : 'hidden sm:flex' }}" x-data="{ selectedFile: null, fileType: null, replyTo: null }" @clear-chat-inputs.window="selectedFile = null; fileType = null; replyTo = null; document.getElementById('attachmentInput').value = ''">
        @if($activeItem)
            {{-- Chat Header --}}
            <div class="p-4 border-b border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 flex items-center gap-4">
                <a href="{{ route('admin.messages') }}" class="sm:hidden text-zinc-500 dark:text-zinc-400 hover:text-zinc-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div class="flex-1">
                    @if($activeType === 'booking')
                        <h3 class="font-bold text-zinc-900 dark:text-white">{{ $activeItem->user->name }}</h3>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-xs px-2 py-0.5 rounded bg-zinc-100 dark:bg-zinc-800 text-zinc-500">Booking: <a href="{{ route('admin.bookings.show', $activeItem) }}" class="text-orange-500 hover:underline">{{ $activeItem->booking_code }}</a></span>
                            <span class="text-xs px-2 py-0.5 rounded text-zinc-900 dark:text-white" style="background: {{ $activeItem->status_color }}">{{ $activeItem->status_label }}</span>
                        </div>
                    @else
                        <h3 class="font-bold text-zinc-900 dark:text-white">{{ $activeItem->name }}</h3>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-xs px-2 py-0.5 rounded bg-zinc-100 dark:bg-zinc-800 text-zinc-500">{{ $activeItem->subject }}</span>
                            @if($activeItem->email) <span class="text-xs px-2 py-0.5 rounded text-zinc-500 border border-zinc-200 dark:border-zinc-700">{{ $activeItem->email }}</span> @endif
                            @if($activeItem->phone) <span class="text-xs px-2 py-0.5 rounded text-zinc-500 border border-zinc-200 dark:border-zinc-700">{{ $activeItem->phone }}</span> @endif
                        </div>
                    @endif
                </div>

                @if($activeType === 'booking')
                <div class="shrink-0">
                    <a href="{{ route('admin.bookings.show', $activeItem) }}" class="flex items-center gap-1.5 px-3 py-2 bg-orange-500 hover:bg-orange-600 text-white rounded-xl text-xs font-bold transition-all shadow-sm shadow-orange-500/10 hover:scale-105 cursor-pointer decoration-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                        <span class="hidden sm:inline">Detail Booking</span>
                    </a>
                </div>
                @endif
            </div>

            {{-- Messages Area --}}
            <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-zinc-50 dark:bg-zinc-950" id="chatMessages">
                @if($activeType === 'booking')
                    @foreach($activeItem->messages as $msg)
                        <div class="flex {{ $msg->isFromAdmin() ? 'justify-end' : 'justify-start' }} w-full py-1 overflow-hidden">
                            <div class="message-row flex items-center gap-2 max-w-[85%] sm:max-w-[75%] relative group {{ $msg->isFromAdmin() ? 'flex-row-reverse' : 'flex-row' }}"
                                 data-msg-id="{{ $msg->id }}"
                                 data-msg-text="{{ addslashes(str_replace(["\r", "\n", "'", '"'], " ", $msg->message ?: ($msg->attachment_name ?: 'Lampiran'))) }}"
                                 data-msg-sender="{{ $msg->isFromAdmin() ? 'Admin' : ($activeItem->user->name ?? 'Pelanggan') }}"
                                 data-is-own="{{ $msg->isFromAdmin() ? 'true' : 'false' }}">

                                <div class="max-w-full flex-1 {{ $msg->isFromAdmin() ? 'bg-orange-500 text-white' : 'bg-zinc-100 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-100 border border-zinc-200/80 dark:border-zinc-700/50' }} rounded-2xl px-4 py-2.5 text-sm shadow-sm relative">
                                    @if($msg->replyTo)
                                        <div class="mb-2 p-2 rounded {{ $msg->isFromAdmin() ? 'bg-black/15 border-l-2 border-white text-orange-100' : 'bg-zinc-200/50 dark:bg-zinc-900/50 border-l-2 border-orange-500 text-zinc-500 dark:text-zinc-400' }} text-xs">
                                            <div class="font-bold text-[10px] mb-0.5 {{ $msg->isFromAdmin() ? 'text-zinc-900 dark:text-white' : 'text-orange-500' }}">{{ $msg->replyTo->isFromAdmin() ? 'Admin' : ($activeItem->user->name ?? 'Pelanggan') }}</div>
                                            <p class="truncate {{ $msg->isFromAdmin() ? 'text-zinc-900 dark:text-white/80' : '' }}">{{ $msg->replyTo->message ?: ($msg->replyTo->attachment_name ?: 'Lampiran') }}</p>
                                        </div>
                                    @endif

                                    @if($msg->attachment_path)
                                        <div class="mb-2 max-w-full overflow-hidden rounded-lg">
                                            @if($msg->attachment_type === 'image')
                                                <a href="{{ Storage::url($msg->attachment_path) }}" target="_blank">
                                                    <img src="{{ Storage::url($msg->attachment_path) }}" class="max-h-60 rounded-lg object-contain hover:opacity-90 transition-opacity">
                                                </a>
                                            @elseif($msg->attachment_type === 'video')
                                                <video src="{{ Storage::url($msg->attachment_path) }}" controls class="max-h-60 rounded-lg w-full bg-black"></video>
                                            @else
                                                <a href="{{ Storage::url($msg->attachment_path) }}" download class="flex items-center gap-2 p-2 bg-black/10 dark:bg-white/10 rounded-lg hover:bg-black/20 dark:hover:bg-white/20 transition-colors text-inherit decoration-none">
                                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                    <span class="text-xs truncate font-semibold underline">{{ $msg->attachment_name ?? 'Download File' }}</span>
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                    @if($msg->message)
                                        <p>{{ $msg->message }}</p>
                                    @endif
                                    <p class="text-[10px] mt-1 {{ $msg->isFromAdmin() ? 'text-orange-200' : 'text-zinc-500 dark:text-zinc-400' }}">{{ $msg->created_at->format('H:i') }}</p>
                                </div>

                                {{-- Desktop Hover Reply Button next to bubble --}}
                                @if($activeType === 'booking')
                                <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-150 shrink-0 hidden md:block">
                                    <button type="button" @click="replyTo = { id: {{ $msg->id }}, text: '{{ addslashes(str_replace(["\r", "\n", "'", '"'], " ", $msg->message ?: ($msg->attachment_name ?: 'Lampiran'))) }}', sender: '{{ $msg->isFromAdmin() ? 'Admin' : ($activeItem->user->name ?? 'Pelanggan') }}' }" class="p-1.5 bg-zinc-100 hover:bg-zinc-200 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-zinc-500 hover:text-orange-500 rounded-full shadow-sm hover:scale-110 transition-all cursor-pointer border-none flex items-center justify-center" title="Balas Pesan">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                    </button>
                                </div>
                                @endif

                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="flex justify-start">
                        <div class="max-w-[80%] bg-white dark:bg-zinc-800 text-zinc-800 dark:text-white border border-zinc-200 dark:border-zinc-700 rounded-2xl px-4 py-2.5 text-sm shadow-sm">
                            <p>{{ $activeItem->message }}</p>
                            <p class="text-[10px] mt-1 text-zinc-500 dark:text-zinc-400">{{ $activeItem->created_at->format('H:i') }}</p>
                        </div>
                    </div>
                    @if($activeItem->admin_reply)
                    <div class="flex justify-end">
                        <div class="max-w-[80%] bg-orange-500 text-white rounded-2xl px-4 py-2.5 text-sm shadow-sm">
                            <p>{{ $activeItem->admin_reply }}</p>
                            <p class="text-[10px] mt-1 text-orange-200">{{ $activeItem->updated_at->format('H:i') }}</p>
                        </div>
                    </div>
                    @endif
                @endif
            </div>

            {{-- Reply Form --}}
            <div class="p-4 border-t border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900">
                {{-- Reply preview banner --}}
                <div x-show="replyTo" class="mb-3 p-2.5 bg-zinc-100 dark:bg-zinc-800/50 border-l-4 border-orange-500 rounded-r-xl flex items-center justify-between gap-3" style="display: none;">
                    <div class="flex-1 min-w-0">
                        <div class="text-[10px] font-bold text-orange-500" x-text="'Membalas ' + (replyTo ? replyTo.sender : '')"></div>
                        <div class="text-xs text-zinc-600 dark:text-zinc-400 truncate" x-text="replyTo ? replyTo.text : ''"></div>
                    </div>
                    <button type="button" @click="replyTo = null" class="text-zinc-500 dark:text-zinc-400 hover:text-red-500 cursor-pointer border-none bg-transparent p-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l18 18"/></svg>
                    </button>
                </div>

                {{-- File preview banner --}}
                <div x-show="selectedFile" class="mb-3 p-2 bg-orange-50 dark:bg-orange-950/20 border border-orange-200 dark:border-orange-900/50 rounded-xl flex items-center justify-between gap-3" style="display: none;">
                    <div class="flex items-center gap-2 overflow-hidden">
                        <span class="text-orange-500 flex-shrink-0">
                            <template x-if="fileType === 'image'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </template>
                            <template x-if="fileType === 'video'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            </template>
                            <template x-if="fileType === 'file'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </template>
                        </span>
                        <span x-text="selectedFile" class="text-xs font-bold text-zinc-700 dark:text-zinc-300 truncate"></span>
                    </div>
                    <button type="button" @click="selectedFile = null; fileType = null; document.getElementById('attachmentInput').value = ''" class="text-zinc-500 dark:text-zinc-400 hover:text-red-500 cursor-pointer border-none bg-transparent p-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l18 18"/></svg>
                    </button>
                </div>

                <form id="chatForm" method="POST" action="{{ route('admin.messages.reply') }}" enctype="multipart/form-data" class="flex gap-2 items-center">
                    @csrf
                    @if($activeType === 'booking')
                        <input type="hidden" name="booking_id" value="{{ $activeItem->id }}">
                        <input type="hidden" name="reply_to_id" :value="replyTo ? replyTo.id : ''">
                    @else
                        <input type="hidden" name="contact_id" value="{{ $activeItem->id }}">
                    @endif
                    
                    {{-- Hidden file input --}}
                    <input type="file" name="attachment" id="attachmentInput" class="hidden" @change="if ($event.target.files.length) { 
                        selectedFile = $event.target.files[0].name;
                        const mime = $event.target.files[0].type;
                        if (mime.startsWith('image/')) fileType = 'image';
                        else if (mime.startsWith('video/')) fileType = 'video';
                        else fileType = 'file';
                    } else {
                        selectedFile = null;
                        fileType = null;
                    }">

                    {{-- Attachment trigger button --}}
                    @if($activeType === 'booking')
                    <button type="button" @click="document.getElementById('attachmentInput').click()" class="p-3 bg-zinc-100 hover:bg-zinc-200 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-zinc-600 dark:text-zinc-300 rounded-xl transition-colors cursor-pointer border-none" title="Tambah Lampiran">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                    </button>
                    @endif

                    <input type="text" name="message" id="messageInput" placeholder="Tulis balasan pesan..." class="flex-1 px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white" autocomplete="off">
                    <button type="submit" id="submitBtn" class="px-6 py-3 bg-orange-500 hover:bg-orange-600 text-white rounded-xl text-sm font-bold transition-colors cursor-pointer border-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    </button>
                </form>
            </div>
        @else
            <div class="flex-1 flex flex-col items-center justify-center text-zinc-500 dark:text-zinc-400 bg-zinc-50 dark:bg-zinc-950">
                <svg class="w-16 h-16 mb-4 text-zinc-600 dark:text-zinc-300 dark:text-zinc-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                <p class="font-medium">Pilih obrolan untuk mulai membalas pesan.</p>
            </div>
        @endif
    </div>

</div>

@push('scripts')
<script>
    const chatMsgs = document.getElementById('chatMessages');
    if (chatMsgs) {
        chatMsgs.scrollTop = chatMsgs.scrollHeight;
    }

    const chatForm = document.getElementById('chatForm');
    if (chatForm) {
        chatForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const input = document.getElementById('messageInput');
            const fileInput = document.getElementById('attachmentInput');
            const btn = document.getElementById('submitBtn');
            const msg = input.value.trim();
            const hasFile = fileInput && fileInput.files.length > 0;
            
            if(!msg && !hasFile) return;

            // Generate optimistic text
            let optimisticContent = '';
            
            // Check for reply quote block in optimistic UI
            const alpineEl = chatForm.closest('[x-data]');
            if (alpineEl && alpineEl.__x && alpineEl.__x.$data.replyTo) {
                const r = alpineEl.__x.$data.replyTo;
                optimisticContent += `
                    <div class="mb-2 p-2 rounded bg-black/5 border-l-2 border-orange-400 text-xs text-orange-100">
                        <div class="font-bold text-[10px] mb-0.5">${r.sender}</div>
                        <p class="truncate">${r.text}</p>
                    </div>
                `;
            }

            if (hasFile) {
                const fName = fileInput.files[0].name;
                optimisticContent += `<div class="mb-2 p-2 bg-black/10 rounded-lg text-xs italic truncate">📎 ${fName}</div>`;
            }
            if (msg) {
                optimisticContent += `<p>${msg}</p>`;
            }

            // Optimistic UI update
            const tempHTML = `
                <div class="flex justify-end">
                    <div class="max-w-[80%] bg-orange-500 text-white rounded-2xl px-4 py-2.5 text-sm shadow-sm opacity-50 transition-opacity" id="temp-msg">
                        ${optimisticContent}
                        <p class="text-[10px] mt-1 text-orange-200">...</p>
                    </div>
                </div>
            `;
            chatMsgs.insertAdjacentHTML('beforeend', tempHTML);
            chatMsgs.scrollTop = chatMsgs.scrollHeight;
            
            // Create FormData
            const formData = new FormData(chatForm);
            
            // Clear inputs and reset Alpine state
            input.value = '';
            window.dispatchEvent(new CustomEvent('clear-chat-inputs'));
            btn.disabled = true;

            try {
                const response = await fetch(chatForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: formData
                });
                
                const data = await response.json();
                
                // Replace temp message with actual
                const tempDiv = document.getElementById('temp-msg');
                if (tempDiv && data.success) {
                    tempDiv.classList.remove('opacity-50');
                    tempDiv.removeAttribute('id');
                    
                    // Render actual message with attachment
                    let actualHTML = '';
                    if (data.reply_to) {
                        actualHTML += `
                            <div class="mb-2 p-2 rounded bg-black/15 border-l-2 border-white text-xs text-orange-100">
                                <div class="font-bold text-[10px] mb-0.5 text-zinc-900 dark:text-white">${data.reply_to.sender_name}</div>
                                <p class="truncate text-zinc-900 dark:text-white/80">${data.reply_to.message || data.reply_to.attachment_name || 'Lampiran'}</p>
                            </div>
                        `;
                    }
                    if (data.attachment_path) {
                        if (data.attachment_type === 'image') {
                            actualHTML += `
                                <div class="mb-2 max-w-full overflow-hidden rounded-lg">
                                    <a href="${data.attachment_path}" target="_blank">
                                        <img src="${data.attachment_path}" class="max-h-60 rounded-lg object-contain hover:opacity-90 transition-opacity">
                                    </a>
                                </div>
                            `;
                        } else if (data.attachment_type === 'video') {
                            actualHTML += `
                                <div class="mb-2 max-w-full overflow-hidden rounded-lg">
                                    <video src="${data.attachment_path}" controls class="max-h-60 rounded-lg w-full bg-black"></video>
                                </div>
                            `;
                        } else {
                            actualHTML += `
                                <div class="mb-2 max-w-full overflow-hidden rounded-lg">
                                    <a href="${data.attachment_path}" download class="flex items-center gap-2 p-2 bg-black/10 rounded-lg hover:bg-black/20 transition-colors text-inherit decoration-none">
                                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span class="text-xs truncate font-semibold underline">${data.attachment_name}</span>
                                    </a>
                                </div>
                            `;
                        }
                    }
                    if (data.message) {
                        actualHTML += `<p>${data.message}</p>`;
                    }
                    actualHTML += `<p class="text-[10px] mt-1 text-orange-200">${data.time}</p>`;
                    
                    tempDiv.innerHTML = actualHTML;
                } else if (tempDiv) {
                    tempDiv.remove();
                    alert(data.error || 'Gagal mengirim pesan.');
                }
            } catch (err) {
                console.error(err);
                const tempDiv = document.getElementById('temp-msg');
                if (tempDiv) tempDiv.remove();
            } finally {
                btn.disabled = false;
                input.focus();
            }
        });
    }

    // Touch Swipe to Reply handler for Mobile
    (() => {
        let touchStartClientX = 0;
        let touchStartClientY = 0;
        let activeSwipeRow = null;
        let currentDeltaX = 0;
        let isSwiping = false;

        document.addEventListener('touchstart', (e) => {
            const row = e.target.closest('.message-row');
            if (!row) return;
            
            const touch = e.touches[0];
            touchStartClientX = touch.clientX;
            touchStartClientY = touch.clientY;
            activeSwipeRow = row;
            currentDeltaX = 0;
            isSwiping = false;
            
            row.style.transition = 'none';
        }, { passive: true });

        document.addEventListener('touchmove', (e) => {
            if (!activeSwipeRow) return;
            
            const touch = e.touches[0];
            const deltaX = touch.clientX - touchStartClientX;
            const deltaY = touch.clientY - touchStartClientY;
            
            if (!isSwiping) {
                if (Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > 10) {
                    isSwiping = true;
                } else if (Math.abs(deltaY) > 10) {
                    activeSwipeRow = null;
                    return;
                }
            }
            
            if (isSwiping) {
                // Prevent vertical scroll during swipe
                if (e.cancelable) e.preventDefault();
                
                const isOwn = activeSwipeRow.getAttribute('data-is-own') === 'true';
                
                // Lawan bicara (left aligned) swipes right
                // Own messages (right aligned) swipes left
                if (!isOwn && deltaX > 0) {
                    currentDeltaX = Math.min(deltaX, 80);
                    activeSwipeRow.style.transform = `translateX(${currentDeltaX}px)`;
                } else if (isOwn && deltaX < 0) {
                    currentDeltaX = Math.max(deltaX, -80);
                    activeSwipeRow.style.transform = `translateX(${currentDeltaX}px)`;
                }
            }
        }, { passive: false });

        document.addEventListener('touchend', () => {
            if (!activeSwipeRow) return;
            
            activeSwipeRow.style.transition = 'transform 0.25s cubic-bezier(0.16, 1, 0.3, 1)';
            
            const threshold = 50;
            const isOwn = activeSwipeRow.getAttribute('data-is-own') === 'true';
            
            if (!isOwn && currentDeltaX >= threshold) {
                triggerSwipeReply(activeSwipeRow);
            } else if (isOwn && currentDeltaX <= -threshold) {
                triggerSwipeReply(activeSwipeRow);
            }
            
            activeSwipeRow.style.transform = 'translateX(0px)';
            activeSwipeRow = null;
            currentDeltaX = 0;
            isSwiping = false;
        }, { passive: true });

        function triggerSwipeReply(row) {
            const id = row.getAttribute('data-msg-id');
            const text = row.getAttribute('data-msg-text');
            const sender = row.getAttribute('data-msg-sender');
            
            const alpineEl = document.getElementById('chatForm')?.closest('[x-data]');
            if (alpineEl && alpineEl.__x) {
                alpineEl.__x.$data.replyTo = { id, text, sender };
                
                // Native haptic feedback
                if (navigator.vibrate) {
                    navigator.vibrate(15);
                }
            }
        }
    })();
</script>
@endpush

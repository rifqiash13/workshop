<div class="h-[calc(100vh-80px)] flex bg-white dark:bg-zinc-900 md:rounded-2xl md:border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm">
    
    {{-- Left Sidebar: List of Chats --}}
    @php
        $bookingsWithChat = $myBookings->filter(function($b) {
            return $b->messages->isNotEmpty();
        })->sortByDesc(function($b) {
            return $b->messages->first()->created_at ?? $b->created_at;
        });
    @endphp

    <div class="w-full sm:w-1/3 border-r border-zinc-200 dark:border-zinc-800 flex flex-col {{ $activeBooking && request()->has('booking') ? 'hidden sm:flex' : 'flex' }}">
        <div class="p-4 border-b border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/50">
            <h2 class="font-bold text-zinc-900 dark:text-white">Pesan Saya</h2>
            <p class="text-xs text-zinc-500 mt-1">Chat seputar service kendaraan</p>
        </div>
        
        <div class="flex-1 overflow-y-auto custom-scrollbar">
            @if($bookingsWithChat->isEmpty())
                <div class="p-8 text-center text-zinc-400 text-sm">
                    Belum ada chat.
                </div>
            @else
                @foreach($bookingsWithChat as $b)
                    @php 
                        $isActive = $activeBooking && $activeBooking->id === $b->id; 
                        $lastMessage = $b->messages->first();
                        $hasUnread = $b->messages->where('sender_type', 'admin')->whereNull('read_at')->count() > 0;
                    @endphp
                    <a href="{{ route('user.page', ['page' => 'messages', 'booking' => $b->id]) }}" class="block p-4 border-b border-zinc-100 dark:border-zinc-800/50 hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-colors {{ $isActive ? 'bg-orange-50/50 dark:bg-orange-900/10' : '' }}">
                        <div class="flex items-start justify-between mb-1">
                            <span class="font-bold text-sm text-zinc-900 dark:text-white line-clamp-1">Booking #{{ $b->booking_code }}</span>
                            <span class="text-xs text-zinc-400 whitespace-nowrap ml-2">{{ $lastMessage ? $lastMessage->created_at->format('H:i') : '' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-white px-2 py-0.5 rounded" style="background: {{ $b->status_color }}">{{ $b->status_label }}</span>
                            @if($hasUnread)
                                <span class="w-2.5 h-2.5 bg-orange-500 rounded-full"></span>
                            @endif
                        </div>
                        <p class="text-xs text-zinc-500 mt-2 line-clamp-1 {{ $hasUnread ? 'font-semibold text-zinc-800 dark:text-zinc-200' : '' }}">
                            {{ $lastMessage ? ($lastMessage->isFromUser()?'Anda: ':'Admin: ') . $lastMessage->message : 'Mulai percakapan' }}
                        </p>
                    </a>
                @endforeach
            @endif
        </div>
    </div>

    {{-- Right Panel: Chat Room --}}
    <div class="flex-1 flex flex-col {{ !$activeBooking || !request()->has('booking') ? 'hidden sm:flex' : 'flex' }}">
        @if($activeBooking)
            {{-- Chat Header --}}
            <div class="p-3.5 sm:p-4 border-b border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 flex items-center gap-3 sm:gap-4">
                <a href="{{ route('user.page', ['page' => 'messages']) }}" class="sm:hidden text-zinc-400 hover:text-zinc-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div class="flex-1 min-w-0">
                    <h3 class="font-bold text-sm sm:text-base text-zinc-900 dark:text-white leading-tight">Admin Bengkel</h3>
                    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mt-1">
                        <span class="text-[10px] sm:text-xs px-1.5 sm:px-2 py-0.5 rounded bg-zinc-100 dark:bg-zinc-800 text-zinc-500 font-medium">Booking: <a href="{{ route('user.booking.track', $activeBooking->booking_code) }}" class="text-orange-500 hover:underline">{{ $activeBooking->booking_code }}</a></span>
                        <span class="text-[10px] sm:text-xs px-1.5 sm:px-2 py-0.5 rounded text-white font-bold" style="background: {{ $activeBooking->status_color }}">{{ $activeBooking->status_label }}</span>
                    </div>
                </div>
            </div>

            {{-- Messages Area --}}
            <div class="flex-1 overflow-y-auto p-3.5 sm:p-4 space-y-3.5 sm:space-y-4 bg-zinc-50 dark:bg-zinc-950" id="chatMessages">
                @foreach($activeBooking->messages->sortBy('created_at') as $msg)
                    <div class="flex {{ $msg->isFromUser() ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[85%] sm:max-w-[80%] {{ $msg->isFromUser() ? 'bg-orange-500 text-white' : 'bg-white dark:bg-zinc-800 text-zinc-800 dark:text-white border border-zinc-200 dark:border-zinc-700' }} rounded-2xl px-3.5 py-2 sm:px-4 sm:py-2.5 text-xs sm:text-sm shadow-sm">
                            <p class="leading-relaxed">{{ $msg->message }}</p>
                            <p class="text-[9px] sm:text-[10px] mt-1 text-right {{ $msg->isFromUser() ? 'text-orange-200' : 'text-zinc-400' }}">{{ $msg->created_at->format('H:i') }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Reply Form --}}
            <div class="p-3 sm:p-4 border-t border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900">
                <form id="chatForm" method="POST" action="{{ route('user.booking.send_message', $activeBooking) }}" class="flex gap-2">
                    @csrf
                    <input type="text" name="message" id="messageInput" required placeholder="Tulis balasan pesan..." class="flex-1 px-3 py-2.5 sm:px-4 sm:py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white" autocomplete="off">
                    <button type="submit" id="submitBtn" class="px-4 py-2.5 sm:px-6 sm:py-3 bg-orange-500 hover:bg-orange-600 text-white rounded-xl text-xs sm:text-sm font-bold transition-colors shrink-0 flex items-center justify-center">
                        <svg class="w-4.5 h-4.5 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    </button>
                </form>
            </div>
        @else
            <div class="flex-1 flex flex-col items-center justify-center text-zinc-400 bg-zinc-50 dark:bg-zinc-950">
                <svg class="w-16 h-16 mb-4 text-zinc-300 dark:text-zinc-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                <p class="font-medium">Pilih obrolan untuk mulai membalas pesan.</p>
            </div>
        @endif
    </div>

</div>

@push('scripts')
<script>
(() => {
    const chatMsgs = document.getElementById('chatMessages');
    if (chatMsgs) {
        chatMsgs.scrollTop = chatMsgs.scrollHeight;
    }

    const chatForm = document.getElementById('chatForm');
    if (chatForm) {
        chatForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const input = document.getElementById('messageInput');
            const btn = document.getElementById('submitBtn');
            const msg = input.value.trim();
            if(!msg) return;

            // Optimistic UI update
            const tempHTML = `
                <div class="flex justify-end">
                    <div class="max-w-[80%] bg-orange-500 text-white rounded-2xl px-4 py-2.5 text-sm shadow-sm opacity-50 transition-opacity" id="temp-msg">
                        <p>${msg}</p>
                        <p class="text-[10px] mt-1 text-orange-200">...</p>
                    </div>
                </div>
            `;
            chatMsgs.insertAdjacentHTML('beforeend', tempHTML);
            chatMsgs.scrollTop = chatMsgs.scrollHeight;
            
            input.value = '';
            btn.disabled = true;

            try {
                const response = await fetch(chatForm.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({ message: msg })
                });
                
                const data = await response.json();
                
                // Replace temp message with actual
                const tempDiv = document.getElementById('temp-msg');
                if (tempDiv && data.success) {
                    tempDiv.classList.remove('opacity-50');
                    tempDiv.removeAttribute('id');
                    tempDiv.querySelector('p:last-child').innerText = data.time;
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
})();
</script>
@endpush

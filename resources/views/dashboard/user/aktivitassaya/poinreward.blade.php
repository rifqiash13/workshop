<div class="space-y-6">
    {{-- Point Balance Banner --}}
    <div class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-[#0d1018] p-6 md:p-8">
        {{-- Decorative background glow --}}
        <div class="absolute -right-16 -top-16 h-36 w-36 rounded-full bg-[#FF5C1A] opacity-10 blur-3xl"></div>
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
            <div>
                <span class="text-xs font-bold text-[#FF5C1A] uppercase tracking-wider">Program Loyalitas Pelanggan</span>
                <h2 class="text-2xl font-extrabold text-white mt-1">Poin Reward AriMotor</h2>
                <p class="text-sm text-zinc-400 mt-2 max-w-xl">
                    Kumpulkan poin setiap melakukan perawatan motor Anda. Dapatkan <strong class="text-[#FF5C1A]">1 Poin</strong> per kelipatan <strong class="text-white">Rp 1.000</strong> untuk Jasa Service, dan <strong class="text-[#FF5C1A]">1 Poin</strong> per kelipatan <strong class="text-white">Rp 2.000</strong> untuk Sparepart & Oli.
                </p>
            </div>
            
            <div class="shrink-0 flex items-center gap-4 bg-zinc-900/60 border border-zinc-800/80 rounded-2xl p-4 md:p-5">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#FF5C1A]/10 text-[#FF5C1A]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
                    </svg>
                </div>
                <div>
                    <div class="text-xs font-bold text-zinc-400 uppercase tracking-widest">Poin Anda Saat Ini</div>
                    <div class="flex items-baseline gap-1 mt-0.5">
                        <span class="text-3xl font-extrabold text-[#FF5C1A] font-syne">{{ number_format(auth()->user()->points, 0, ',', '.') }}</span>
                        <span class="text-xs font-bold text-zinc-400 uppercase">Poin</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Rewards Redemption Grid --}}
    <div>
        <h3 class="text-lg font-bold text-white mb-4">Pilihan Penukaran Hadiah</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($catalogRewards as $reward)
                <div class="relative flex flex-col justify-between overflow-hidden rounded-2xl border border-zinc-800 bg-[#0d1018] p-5 md:p-6 transition-all hover:border-[#FF5C1A]/20">
                    <div>
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#FF5C1A]/10 text-[#FF5C1A]">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 1 1 2 2h-2zm0 0V5a2 2 0 1 0-2 2h2zm0 0H4v13a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8H12z" />
                                </svg>
                            </div>
                            <span class="inline-flex items-center gap-1 rounded-full bg-zinc-900 border border-zinc-800 px-3 py-1 text-xs font-bold text-[#FF5C1A]">
                                {{ number_format($reward->points_required, 0, ',', '.') }} Poin
                            </span>
                        </div>
                        <h4 class="text-lg font-bold text-white mt-4">{{ $reward->name }}</h4>
                        <p class="text-xs text-zinc-400 mt-2 leading-relaxed">
                            {{ $reward->description }}
                        </p>

                        {{-- Points Progress Bar --}}
                        @php
                            $userPoints = auth()->user()->points;
                            $requiredPoints = $reward->points_required;
                            $percentage = min(100, max(0, ($userPoints / $requiredPoints) * 100));
                        @endphp
                        <div class="mt-5 space-y-2">
                            <div class="flex justify-between items-center text-[11px] font-bold">
                                <span class="text-zinc-450">Progres Poin</span>
                                <span class="{{ $percentage >= 100 ? 'text-emerald-400' : 'text-[#FF5C1A]' }} font-mono">
                                    {{ number_format($userPoints, 0, ',', '.') }} / {{ number_format($requiredPoints, 0, ',', '.') }} Poin
                                </span>
                            </div>
                            <div class="relative w-full h-2.5 bg-zinc-950 rounded-full overflow-hidden border border-zinc-800">
                                <div class="h-full rounded-full transition-all duration-500 
                                     {{ $percentage >= 100 
                                         ? 'bg-gradient-to-r from-emerald-500 to-teal-400 shadow-[0_0_8px_rgba(16,185,129,0.4)]' 
                                         : 'bg-gradient-to-r from-[#FF5C1A] to-[#FF7A3D] shadow-[0_0_8px_rgba(255,92,26,0.3)]' }}" 
                                     style="width: {{ $percentage }}%">
                                </div>
                            </div>
                            <div class="flex justify-between items-center text-[10px] text-zinc-500">
                                <span class="font-semibold">{{ round($percentage) }}% Tercapai</span>
                                @if($percentage >= 100)
                                    <span class="text-emerald-400 font-bold flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                        </svg>
                                        Siap ditukarkan!
                                    </span>
                                @else
                                    <span>Kurang {{ number_format(max(0, $requiredPoints - $userPoints), 0, ',', '.') }} Poin lagi</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <form action="{{ route('user.rewards.redeem') }}" method="POST">
                            @csrf
                            <input type="hidden" name="reward_id" value="{{ $reward->id }}">
                            <button type="submit" 
                                    @if(auth()->user()->points < $reward->points_required) disabled @endif
                                    class="w-full flex items-center justify-center gap-2 rounded-xl py-3 px-4 text-xs font-bold transition-all
                                    {{ auth()->user()->points >= $reward->points_required 
                                        ? 'bg-gradient-to-r from-[#FF5C1A] to-[#FF7A3D] text-white shadow-md hover:from-[#e04b0f] hover:to-[#f0682b] active:scale-95' 
                                        : 'bg-zinc-800 text-zinc-500 cursor-not-allowed border border-zinc-700/50' }}">
                                {{ auth()->user()->points >= $reward->points_required ? 'Tukarkan Poin Sekarang' : 'Poin Tidak Mencukupi' }}
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-8 rounded-2xl border border-zinc-800 bg-zinc-950 text-zinc-500 text-sm">
                    Saat ini belum ada pilihan reward yang aktif. Silakan hubungi admin bengkel.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Redemptions History --}}
    <div class="rounded-2xl border border-zinc-800 bg-[#0d1018] overflow-hidden">
        <div class="border-b border-zinc-800/80 px-5 py-4">
            <h3 class="font-bold text-white text-sm">Daftar Voucher & Riwayat Klaim</h3>
            <p class="text-[11px] text-zinc-400 mt-1">Gunakan kode klaim di bawah ini saat berkunjung ke bengkel untuk menukarkan service gratis Anda.</p>
        </div>
        
        @if(empty($redemptions) || count($redemptions) === 0)
            <div class="flex flex-col items-center justify-center p-8 text-center">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-zinc-900 border border-zinc-800 text-zinc-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                </div>
                <span class="text-xs text-zinc-400 mt-3 font-semibold">Belum Ada Riwayat Klaim</span>
                <span class="text-[10px] text-zinc-500 mt-1">Poin yang Anda tukarkan akan terbit sebagai kode voucher di sini.</span>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-zinc-800 bg-zinc-900/40 text-[10px] font-bold text-zinc-400 uppercase tracking-wider">
                            <th class="px-5 py-3">Tanggal Klaim</th>
                            <th class="px-5 py-3">Jenis Hadiah</th>
                            <th class="px-5 py-3">Poin Ditukar</th>
                            <th class="px-5 py-3">Kode Klaim</th>
                            <th class="px-5 py-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800/60 text-xs">
                        @foreach($redemptions as $claim)
                            <tr class="hover:bg-zinc-900/20 transition-colors">
                                <td class="px-5 py-4 text-zinc-400 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($claim->created_at)->format('d M Y, H:i') }}
                                </td>
                                <td class="px-5 py-4 font-bold text-white">
                                    {{ $claim->reward_type }}
                                </td>
                                <td class="px-5 py-4 text-zinc-300 font-semibold font-mono">
                                    -{{ number_format($claim->points_redeemed) }} Poin
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-zinc-900 border border-zinc-800 px-3 py-1 text-xs font-bold text-white font-mono uppercase shadow-sm">
                                        {{ $claim->claim_code }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    @if($claim->status === 'pending')
                                        <span class="inline-flex items-center gap-1 rounded-full bg-orange-500/10 border border-orange-500/20 px-2.5 py-0.5 text-[11px] font-bold text-orange-400 animate-pulse">
                                            Aktif / Belum Digunakan
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 px-2.5 py-0.5 text-[11px] font-bold text-emerald-400">
                                            Sudah Digunakan
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

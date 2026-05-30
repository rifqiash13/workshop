<div class="space-y-6 sm:space-y-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">

        {{-- Left: Profile Picture --}}
        <div class="md:col-span-1">
            <div class="rounded-2xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-white dark:bg-[#0D1018] shadow-[0_4px_24px_rgba(0,0,0,0.3)] overflow-hidden">
                <div class="px-4 sm:px-6 py-3.5 sm:py-4 bg-zinc-50 dark:bg-[#111520] border-b border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                    <h3 class="font-bold text-sm sm:text-base text-zinc-900 dark:text-[#F0F2F7]">Foto Profil</h3>
                </div>
                <div class="p-4 sm:p-6 text-center">
                    <div class="relative inline-block mb-4">
                        @if(auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" referrerpolicy="no-referrer" class="w-24 h-24 sm:w-32 sm:h-32 rounded-2xl object-cover border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] shadow-lg mx-auto">
                            
                            <form method="POST" action="{{ route(auth()->user()->role === 'mechanic' ? 'mechanic.settings.avatar.delete' : 'user.settings.avatar.delete') }}" class="absolute -bottom-2 -right-2">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="if(confirm('Apakah Anda yakin ingin menghapus foto profil?')) this.form.submit();" class="flex h-8 w-8 items-center justify-center rounded-xl bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white transition-colors border border-zinc-100 dark:border-[rgba(255,255,255,0.05)] shadow-sm backdrop-blur-sm" title="Hapus Foto">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                </button>
                            </form>
                        @else
                            <div class="w-24 h-24 sm:w-32 sm:h-32 rounded-2xl bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-zinc-900 dark:text-white flex items-center justify-center text-3xl sm:text-4xl font-bold shadow-[0_4px_16px_rgba(255,92,26,0.3)] mx-auto">
                                {{ auth()->user()->initials() ?? '?' }}
                            </div>
                        @endif
                    </div>
                    <p class="text-xs sm:text-[13px] text-zinc-500 dark:text-[#7A8099] leading-tight">Format yang diizinkan: JPG, JPEG, atau PNG. Maks 2MB.</p>
                </div>
            </div>
        </div>

        {{-- Right: Profile Form --}}
        <div class="md:col-span-2 space-y-6 sm:space-y-8">
            <form method="POST" action="{{ route(auth()->user()->role === 'mechanic' ? 'mechanic.settings.profile.update' : 'user.settings.profile.update') }}" enctype="multipart/form-data" class="space-y-6 sm:space-y-8">
                @csrf

                <div class="rounded-2xl border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-white dark:bg-[#0D1018] shadow-[0_4px_24px_rgba(0,0,0,0.3)] overflow-hidden">
                    <div class="px-4 sm:px-6 py-3.5 sm:py-4 bg-zinc-50 dark:bg-[#111520] border-b border-zinc-200 dark:border-[rgba(255,255,255,0.07)]">
                        <h3 class="font-bold text-sm sm:text-base text-zinc-900 dark:text-[#F0F2F7]">Informasi Akun</h3>
                    </div>
                    <div class="p-4 sm:p-6 space-y-4 sm:space-y-6">

                        {{-- Avatar Upload Field --}}
                        <div>
                            <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Unggah Foto Baru (Opsional)</label>
                            <input type="file" name="avatar" accept="image/*" class="w-full px-3.5 py-2.5 sm:px-4 sm:py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[13px] sm:text-[14px] text-zinc-900 dark:text-[#F0F2F7] file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[12px] file:font-semibold file:bg-[rgba(255,92,26,0.1)] file:text-[#FF5C1A] hover:file:bg-[rgba(255,92,26,0.2)] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] transition-all cursor-pointer">
                            @error('avatar') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <hr class="border-zinc-100 dark:border-[rgba(255,255,255,0.05)]">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                            {{-- Name --}}
                            <div>
                                <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Nama Lengkap *</label>
                                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required class="w-full px-3.5 py-2.5 sm:px-4 sm:py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[13px] sm:text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                                @error('name') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>

                            {{-- Email --}}
                            <div>
                                <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Alamat Email *</label>
                                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="w-full px-3.5 py-2.5 sm:px-4 sm:py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[13px] sm:text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                                @error('email') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <hr class="border-zinc-100 dark:border-[rgba(255,255,255,0.05)]">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                            {{-- Password --}}
                            <div>
                                <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Kata Sandi Baru (Opsional)</label>
                                <input type="password" name="password" placeholder="Biarkan kosong jika tidak diubah" class="w-full px-3.5 py-2.5 sm:px-4 sm:py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[13px] sm:text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                                @error('password') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>

                            {{-- Password Confirm --}}
                            <div>
                                <label class="block text-xs font-semibold text-zinc-500 dark:text-[#7A8099] mb-1.5">Konfirmasi Kata Sandi Baru</label>
                                <input type="password" name="password_confirmation" placeholder="Ulangi kata sandi baru" class="w-full px-3.5 py-2.5 sm:px-4 sm:py-3 bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-xl text-[13px] sm:text-[14px] focus:ring-1 focus:ring-[#FF5C1A] focus:border-[#FF5C1A] text-zinc-900 dark:text-[#F0F2F7] transition-all">
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Save Button --}}
                <div class="flex justify-end">
                    <button type="submit" class="w-full sm:w-auto flex items-center justify-center px-8 py-3.5 bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] text-zinc-900 dark:text-white font-bold rounded-xl hover:shadow-[0_4px_24px_rgba(255,92,26,0.4)] transition-all text-xs sm:text-[14px]">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>

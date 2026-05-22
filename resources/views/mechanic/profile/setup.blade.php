<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lengkapi Profil | AriMotor</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-50 dark:bg-zinc-900 flex items-center justify-center min-h-screen p-4 font-sans text-zinc-900 dark:text-white">
    
    <div class="w-full max-w-2xl my-8">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-black uppercase tracking-tight">Lengkapi Profil</h1>
            <p class="text-sm text-zinc-500 mt-2">Selamat datang! Silakan lengkapi data diri profesional Anda sebelum mulai bekerja.</p>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-red-500/10 border border-red-500/20 text-red-600 text-xs font-semibold">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white dark:bg-zinc-800 rounded-[2rem] p-6 sm:p-8 shadow-sm border border-zinc-200 dark:border-white/5">
            <form action="{{ route('mechanic.profile.store') }}" method="POST" class="space-y-6">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Nama Lengkap *</label>
                        <input type="text" name="name" value="{{ old('name', $mechanic->name ?? auth()->user()->name) }}" required placeholder="Sesuai KTP" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-900 dark:border-zinc-700 dark:text-white dark:focus:border-[#FF5C1A] outline-none transition">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Nomor WhatsApp *</label>
                        <input type="text" name="phone" value="{{ old('phone', $mechanic->phone) }}" required placeholder="Contoh: 08123456789" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-900 dark:border-zinc-700 dark:text-white dark:focus:border-[#FF5C1A] outline-none transition">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">NIK KTP *</label>
                        <input type="text" name="ktp_number" value="{{ old('ktp_number', $mechanic->ktp_number) }}" required placeholder="16 digit NIK" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-900 dark:border-zinc-700 dark:text-white dark:focus:border-[#FF5C1A] outline-none transition">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Tanggal Lahir *</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date', $mechanic->birth_date) }}" required class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-900 dark:border-zinc-700 dark:text-white dark:focus:border-[#FF5C1A] outline-none transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Alamat Domisili *</label>
                    <textarea name="address" required placeholder="Alamat lengkap tempat tinggal saat ini" rows="3" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-900 dark:border-zinc-700 dark:text-white dark:focus:border-[#FF5C1A] outline-none transition custom-scrollbar">{{ old('address', $mechanic->address) }}</textarea>
                </div>

                <div class="border-t border-zinc-200 dark:border-white/5 pt-6 mt-2">
                    <h3 class="text-sm font-bold text-zinc-800 dark:text-white mb-4 uppercase tracking-wider">Kontak Darurat</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">Nama Kontak Darurat *</label>
                            <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $mechanic->emergency_contact_name) }}" required placeholder="Nama keluarga/kerabat" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-900 dark:border-zinc-700 dark:text-white dark:focus:border-[#FF5C1A] outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1.5 uppercase tracking-widest">No. Telp Darurat *</label>
                            <input type="text" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $mechanic->emergency_contact_phone) }}" required placeholder="Nomor telepon aktif" class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-[#FF5C1A]/10 focus:border-[#FF5C1A] dark:bg-zinc-900 dark:border-zinc-700 dark:text-white dark:focus:border-[#FF5C1A] outline-none transition">
                        </div>
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-gradient-to-br from-[#FF5C1A] to-[#FF7A3D] hover:from-[#FF7A3D] hover:to-[#FF5C1A] text-white font-bold py-3.5 px-4 rounded-2xl transition-all shadow-lg shadow-[#FF5C1A]/20">
                        Simpan Profil & Lanjutkan
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>

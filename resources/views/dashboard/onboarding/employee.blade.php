<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lengkapi Profil Karyawan - AriMotor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #0D1018; color: #F0F2F7; }
        .input-field {
            width: 100%; padding: 0.75rem 1rem; border-radius: 0.75rem; border: 1px solid rgba(255, 255, 255, 0.07);
            background-color: #111520; color: #F0F2F7; font-size: 0.875rem; transition: all 0.2s;
        }
        .input-field:focus { outline: none; border-color: #FF5C1A; box-shadow: 0 0 0 1px #FF5C1A; }
        .input-label { display: block; font-size: 0.6875rem; font-weight: 700; color: #7A8099; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.375rem; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 sm:p-8">
    <div class="w-full max-w-3xl bg-zinc-50 dark:bg-[#111520] border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] rounded-[24px] shadow-2xl overflow-hidden">
        
        <!-- Header -->
        <div class="bg-gradient-to-r from-[#FF5C1A] to-[#FF7A3D] px-8 py-10 text-center relative overflow-hidden">
            <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
            <div class="relative z-10">
                <h1 class="text-3xl font-extrabold text-zinc-900 dark:text-white mb-2 tracking-tight">Selamat Bergabung!</h1>
                <p class="text-zinc-900 dark:text-white/80 font-medium">Lengkapi profil data diri Anda sebagai karyawan AriMotor sebelum melanjutkan ke Dashboard.</p>
            </div>
        </div>

        <!-- Form -->
        <form action="{{ route('employee.onboarding.store') }}" method="POST" class="p-8 space-y-6">
            @csrf

            @if($errors->any())
                <div class="bg-red-500/10 border border-red-500/20 text-red-500 px-4 py-3 rounded-xl text-sm font-medium">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kolom Kiri -->
                <div class="space-y-5">
                    <h3 class="text-sm font-extrabold text-[#FF5C1A] uppercase tracking-wider mb-2 border-b border-zinc-100 dark:border-[rgba(255,255,255,0.05)] pb-2">Informasi Pribadi</h3>
                    
                    <div>
                        <label class="input-label">Nama Lengkap Sesuai KTP *</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="input-field" placeholder="Nama Lengkap">
                    </div>
                    <div>
                        <label class="input-label">Nomor Induk Kependudukan (NIK) *</label>
                        <input type="text" name="nik" value="{{ old('nik') }}" required class="input-field" placeholder="16 Digit NIK KTP">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="input-label">Tempat Lahir *</label>
                            <input type="text" name="birth_place" value="{{ old('birth_place') }}" required class="input-field" placeholder="Kota">
                        </div>
                        <div>
                            <label class="input-label">Tanggal Lahir *</label>
                            <input type="date" name="birth_date" value="{{ old('birth_date') }}" required class="input-field">
                        </div>
                    </div>
                    <div>
                        <label class="input-label">Nomor WhatsApp Aktif *</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required class="input-field" placeholder="0812...">
                    </div>
                    <div>
                        <label class="input-label">Alamat Domisili Sekarang *</label>
                        <textarea name="address" required class="input-field min-h-[80px] resize-none" placeholder="Alamat lengkap...">{{ old('address') }}</textarea>
                    </div>
                </div>

                <!-- Kolom Kanan -->
                <div class="space-y-5">
                    <h3 class="text-sm font-extrabold text-[#FF5C1A] uppercase tracking-wider mb-2 border-b border-zinc-100 dark:border-[rgba(255,255,255,0.05)] pb-2">Kontak Darurat & Rekening</h3>
                    
                    <div>
                        <label class="input-label">Nama Kontak Darurat *</label>
                        <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name') }}" required class="input-field" placeholder="Nama Istri/Suami/Orang Tua">
                    </div>
                    <div>
                        <label class="input-label">Hubungan Kontak Darurat *</label>
                        <input type="text" name="emergency_contact_relation" value="{{ old('emergency_contact_relation') }}" required class="input-field" placeholder="Contoh: Istri">
                    </div>
                    <div>
                        <label class="input-label">Nomor HP Kontak Darurat *</label>
                        <input type="text" name="emergency_contact_phone" value="{{ old('emergency_contact_phone') }}" required class="input-field" placeholder="0812...">
                    </div>

                    <div class="pt-2"></div>
                    <h3 class="text-sm font-extrabold text-[#FF5C1A] uppercase tracking-wider mb-2 border-b border-zinc-100 dark:border-[rgba(255,255,255,0.05)] pb-2">Informasi Pembayaran Gaji</h3>
                    
                    <div class="grid grid-cols-3 gap-4">
                        <div class="col-span-1">
                            <label class="input-label">Nama Bank *</label>
                            <input type="text" name="bank_name" value="{{ old('bank_name') }}" required class="input-field" placeholder="BCA/Mandiri/BRI">
                        </div>
                        <div class="col-span-2">
                            <label class="input-label">Nomor Rekening *</label>
                            <input type="text" name="bank_account_number" value="{{ old('bank_account_number') }}" required class="input-field" placeholder="Hanya angka">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="mt-8 pt-6 border-t border-zinc-200 dark:border-[rgba(255,255,255,0.07)] flex items-center justify-between">
                <button type="button" onclick="document.getElementById('logout-form').submit();" class="px-6 py-3.5 border border-zinc-200 dark:border-[rgba(255,255,255,0.07)] bg-transparent hover:bg-zinc-100 dark:hover:bg-[rgba(255,255,255,0.05)] text-zinc-600 dark:text-zinc-400 text-sm font-bold rounded-xl transition-all">
                    Keluar / Logout
                </button>
                <button type="submit" class="px-8 py-3.5 bg-[#FF5C1A] hover:bg-[#FF7A3D] text-zinc-900 dark:text-white text-sm font-extrabold rounded-xl shadow-[0_4px_16px_rgba(255,92,26,0.3)] transition-all hover:-translate-y-0.5">
                    Simpan & Lanjutkan
                </button>
            </div>
        </form>

    </div>
    
    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="hidden">
        @csrf
    </form>
</body>
</html>

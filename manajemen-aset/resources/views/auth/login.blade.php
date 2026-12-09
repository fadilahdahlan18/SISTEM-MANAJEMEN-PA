<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — Sistem Informasi Manajemen Aset Kantor PT INIT Solusi Digital</title>
    <link rel="icon" type="image/webp" href="{{ asset('images/logo-init.webp') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F4F3EF] text-stone-900 font-sans antialiased">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        <!-- Left Corporate Brand Showcase -->
        <div class="hidden lg:flex lg:col-span-6 xl:col-span-7 bg-[#231E1C] text-white p-12 flex-col justify-between relative overflow-hidden">
            <div class="absolute inset-0 opacity-[0.06]" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 24px 24px;"></div>
            <div class="absolute -bottom-32 -right-32 w-96 h-96 rounded-full bg-amber-600/20 blur-3xl pointer-events-none"></div>

            <div class="relative z-10 flex items-center gap-3.5">
                <img
                    src="{{ asset('images/logo-init.webp') }}"
                    alt="Logo PT INIT Solusi Digital"
                    class="w-12 h-12 rounded-full object-cover shrink-0 shadow-md ring-1 ring-white/15"
                >
                <div>
                    <p class="text-sm font-bold tracking-tight text-white">PT INIT Solusi Digital</p>
                    <p class="text-xs text-stone-400">Enterprise Internal Asset Management</p>
                </div>
            </div>

            <div class="relative z-10 max-w-xl space-y-6">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/10 text-xs font-medium text-amber-300">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    Sistem Informasi Manajemen Aset Kantor
                </span>

                <h1 class="text-4xl font-bold tracking-tight leading-[1.15] text-white">
                    Kontrol Terpusat untuk Seluruh Siklus Hidup Aset Kantor.
                </h1>
                <p class="text-stone-300 text-[15px] leading-relaxed">
                    Kelola pengadaan, pencatatan pembelian, kodefikasi QR Code unik, penanggung jawab lokasi, hingga riwayat pemeliharaan secara akurat dan real-time.
                </p>

                <div class="grid grid-cols-3 gap-4 pt-4">
                    <div class="rounded-2xl bg-white/5 border border-white/10 p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-amber-400">QR Tracking</p>
                        <p class="text-xs text-stone-300 mt-1.5 leading-relaxed">Identitas unik &amp; cetak label stiker fisik</p>
                    </div>
                    <div class="rounded-2xl bg-white/5 border border-white/10 p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-amber-400">Maintenance</p>
                        <p class="text-xs text-stone-300 mt-1.5 leading-relaxed">Pengingat jadwal servis &amp; catatan biaya</p>
                    </div>
                    <div class="rounded-2xl bg-white/5 border border-white/10 p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-amber-400">Role Guard</p>
                        <p class="text-xs text-stone-300 mt-1.5 leading-relaxed">Proteksi data finansial antara Manajemen &amp; Staf</p>
                    </div>
                </div>
            </div>

            <div class="relative z-10 text-xs text-stone-400 flex items-center justify-between">
                <span>&copy; {{ date('Y') }} PT INIT Solusi Digital</span>
                <span class="font-mono text-stone-500">v1.0 &bull; Internal Portal</span>
            </div>
        </div>

        <!-- Right Login Form -->
        <div class="lg:col-span-6 xl:col-span-5 flex items-center justify-center p-6 sm:p-10">
            <div class="w-full max-w-[430px] card-elevated p-7 sm:p-9">
                <div class="flex items-center gap-3 lg:hidden mb-6 pb-5 border-b border-stone-100">
                    <img
                        src="{{ asset('images/logo-init.webp') }}"
                        alt="Logo PT INIT Solusi Digital"
                        class="w-10 h-10 rounded-full object-cover shrink-0"
                    >
                    <div>
                        <p class="text-sm font-bold text-stone-900">PT INIT Solusi Digital</p>
                        <p class="text-xs text-stone-500">Sistem Informasi Manajemen Aset</p>
                    </div>
                </div>

                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-stone-900 tracking-tight">Selamat Datang</h2>
                    <p class="text-sm text-stone-500 mt-1">
                        Masuk menggunakan akun Manajemen atau Karyawan Anda.
                    </p>
                </div>

                @if($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-800">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1.5">
                            Alamat Email
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            placeholder="nama@initsolusi.id"
                            class="w-full rounded-xl border border-[#DDD7CE] bg-[#FDFCFB] px-4 py-2.5 text-sm text-stone-900 focus:outline-none focus:border-[#231E1C] focus:ring-2 focus:ring-[#231E1C]/10 transition-all"
                        >
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1.5">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                placeholder="••••••••"
                                class="w-full rounded-xl border border-[#DDD7CE] bg-[#FDFCFB] px-4 py-2.5 pr-16 text-sm text-stone-900 focus:outline-none focus:border-[#231E1C] focus:ring-2 focus:ring-[#231E1C]/10 transition-all"
                            >
                            <button
                                type="button"
                                onclick="togglePw()"
                                id="pw-toggle"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-stone-500 hover:text-stone-800 cursor-pointer"
                            >
                                Lihat
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2 text-xs text-stone-600 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-stone-300 text-[#231E1C] focus:ring-0">
                            <span>Ingat sesi saya</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-[#231E1C] hover:bg-[#38312E] text-white font-semibold text-sm py-3 transition-colors shadow-sm cursor-pointer"
                    >
                        Masuk ke Dashboard
                    </button>
                </form>

                <!-- Demo Accounts -->
                <div class="mt-7 pt-5 border-t border-stone-100">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400 mb-2.5">
                        Akses Cepat Demo
                    </p>
                    <div class="grid grid-cols-2 gap-2.5 text-xs">
                        <button
                            type="button"
                            onclick="fillDemo('manajemen@initsolusi.id', 'password')"
                            class="text-left rounded-xl border border-[#E7E3DC] bg-[#FAF9F6] hover:bg-[#EFECE6] px-3.5 py-2.5 transition-colors cursor-pointer"
                        >
                            <div class="font-bold text-stone-900">Manajemen</div>
                            <div class="text-[11px] text-stone-500 truncate mt-0.5">Akses penuh admin</div>
                        </button>
                        <button
                            type="button"
                            onclick="fillDemo('karyawan@initsolusi.id', 'password')"
                            class="text-left rounded-xl border border-[#E7E3DC] bg-[#FAF9F6] hover:bg-[#EFECE6] px-3.5 py-2.5 transition-colors cursor-pointer"
                        >
                            <div class="font-bold text-stone-900">Karyawan</div>
                            <div class="text-[11px] text-stone-500 truncate mt-0.5">Akses terbatas staf</div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function fillDemo(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }
        function togglePw() {
            const input = document.getElementById('password');
            const btn = document.getElementById('pw-toggle');
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = 'Tutup';
            } else {
                input.type = 'password';
                btn.textContent = 'Lihat';
            }
        }
    </script>
</body>
</html>

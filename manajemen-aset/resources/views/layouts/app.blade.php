<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Manajemen') — PT INIT Solusi Digital</title>
    <link rel="icon" type="image/webp" href="{{ asset('images/logo-init.webp') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F4F3EF] text-stone-900 font-sans antialiased">
    @auth
        @php
            $user = auth()->user();
            $isManajemen = $user->isManajemen();
            $todayDate = \Carbon\Carbon::today();

            $notifOverdue = $isManajemen
                ? \App\Models\Maintenance::where('status_pekerjaan', '!=', 'selesai')
                    ->whereNotNull('jadwal_berikutnya')
                    ->whereDate('jadwal_berikutnya', '<', $todayDate->toDateString())
                    ->count()
                : 0;
            $notifWeek = $isManajemen
                ? \App\Models\Maintenance::where('status_pekerjaan', '!=', 'selesai')
                    ->whereNotNull('jadwal_berikutnya')
                    ->whereBetween('jadwal_berikutnya', [$todayDate->toDateString(), $todayDate->copy()->addDays(7)->toDateString()])
                    ->count()
                : 0;
            $totalNotif = $notifOverdue + $notifWeek;

            $sidebarAsetCount = $isManajemen ? \App\Models\Aset::count() : 0;
            $sidebarPengadaanOpen = $isManajemen
                ? \App\Models\Pengadaan::whereIn('status_pengadaan', ['draft', 'diajukan', 'disetujui'])->count()
                : 0;

            $initials = collect(explode(' ', trim($user->name)))
                ->filter()
                ->take(2)
                ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
                ->implode('');
        @endphp
    @endauth

    <div id="app-shell" class="min-h-screen flex flex-col">
        <!-- Executive Top Navbar -->
        <header class="no-print sticky top-0 z-40 h-[60px] bg-[#231E1C] text-white border-b border-white/10 flex items-center justify-between px-4 sm:px-6 shadow-sm">
            <div class="flex items-center gap-3 min-w-0">
                <button
                    type="button"
                    id="sidebar-toggle"
                    aria-label="Toggle Menu"
                    class="p-2 rounded-lg text-stone-300 hover:text-white hover:bg-white/10 transition-colors focus:outline-none cursor-pointer"
                >
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>

                <a href="{{ auth()->user()?->isManajemen() ? route('dashboard') : route('karyawan.dashboard') }}" class="flex items-center gap-3 min-w-0 group">
                    <img
                        src="{{ asset('images/logo-init.webp') }}"
                        alt="Logo PT INIT Solusi Digital"
                        class="w-9 h-9 rounded-full object-cover shrink-0 shadow-sm ring-1 ring-white/15"
                    >
                    <div class="min-w-0">
                        <div class="text-[13.5px] sm:text-[14.5px] font-semibold tracking-tight text-white truncate leading-tight">
                            Sistem Informasi Manajemen Aset Kantor
                        </div>
                        <div class="text-[11px] text-stone-400 truncate leading-tight hidden sm:block">
                            PT INIT Solusi Digital
                        </div>
                    </div>
                </a>
            </div>

            @auth
                <div class="flex items-center gap-2.5 sm:gap-3.5 shrink-0">
                    <!-- Quick Search (Desktop) -->
                    <form method="GET" action="{{ $isManajemen ? route('aset.index') : route('karyawan.aset.index') }}" class="hidden md:flex items-center relative">
                        <svg class="w-4 h-4 text-stone-400 absolute left-3 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input
                            id="global-search-input"
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari aset atau kode INIT..."
                            class="w-56 lg:w-72 rounded-lg bg-white/10 border border-white/10 pl-9 pr-9 py-1.5 text-xs text-white placeholder:text-stone-400 focus:outline-none focus:bg-white/15 focus:border-amber-400/60 transition-all"
                        >
                        <kbd class="absolute right-2.5 px-1.5 py-0.5 text-[10px] font-mono text-stone-400 bg-white/5 border border-white/10 rounded">/</kbd>
                    </form>

                    @if($isManajemen)
                        <a href="{{ route('aset.create') }}" class="hidden sm:inline-flex items-center gap-1.5 rounded-lg bg-amber-600 hover:bg-amber-500 text-white px-3 py-1.5 text-xs font-semibold transition-colors shadow-xs">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span>Aset Baru</span>
                        </a>
                    @endif

                    <!-- Notification Bell -->
                    <div class="relative">
                        <button
                            type="button"
                            id="notif-btn"
                            class="relative p-2 rounded-lg text-stone-300 hover:text-white hover:bg-white/10 transition-colors cursor-pointer"
                            aria-label="Notifikasi"
                        >
                            <svg class="w-[19px] h-[19px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                            </svg>
                            @if($totalNotif > 0)
                                <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-amber-500 text-[10px] font-bold text-[#231E1C] flex items-center justify-center ring-2 ring-[#231E1C]">
                                    {{ $totalNotif }}
                                </span>
                            @endif
                        </button>

                        <div id="notif-menu" class="hidden absolute right-0 mt-2.5 w-80 bg-white text-stone-800 rounded-2xl shadow-xl border border-stone-200 overflow-hidden z-50">
                            <div class="px-4 py-3 bg-[#FAF9F6] border-b border-stone-200/80 flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-stone-700">Pusat Pengingat</span>
                                @if($totalNotif > 0)
                                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-amber-100 text-amber-900">{{ $totalNotif }} aktif</span>
                                @endif
                            </div>
                            @if($isManajemen)
                                <div class="divide-y divide-stone-100 text-xs">
                                    <a href="{{ route('maintenance.index', ['filter' => 'terlewati']) }}" class="flex items-start gap-3 px-4 py-3 hover:bg-stone-50 transition-colors">
                                        <span class="w-2 h-2 rounded-full bg-red-600 mt-1.5 shrink-0"></span>
                                        <div>
                                            <p class="font-semibold text-stone-900">{{ $notifOverdue }} aset terlewat jadwal servis</p>
                                            <p class="text-stone-500 mt-0.5">Segera jadwalkan penanganan teknisi</p>
                                        </div>
                                    </a>
                                    <a href="{{ route('maintenance.index', ['filter' => 'minggu_ini']) }}" class="flex items-start gap-3 px-4 py-3 hover:bg-stone-50 transition-colors">
                                        <span class="w-2 h-2 rounded-full bg-amber-500 mt-1.5 shrink-0"></span>
                                        <div>
                                            <p class="font-semibold text-stone-900">{{ $notifWeek }} aset jatuh tempo minggu ini</p>
                                            <p class="text-stone-500 mt-0.5">Lihat daftar jadwal pemeliharaan rutin</p>
                                        </div>
                                    </a>
                                </div>
                            @else
                                <div class="px-4 py-4 text-xs text-stone-500">Tidak ada notifikasi pemeliharaan baru.</div>
                            @endif
                        </div>
                    </div>

                    <!-- Profile Dropdown -->
                    <div class="relative">
                        <button
                            type="button"
                            id="profile-btn"
                            class="flex items-center gap-2.5 py-1 pl-1.5 pr-2.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 transition-colors cursor-pointer"
                        >
                            <span class="w-7 h-7 rounded-lg bg-stone-100 text-[#231E1C] text-xs font-bold flex items-center justify-center shrink-0">
                                {{ $initials ?: 'U' }}
                            </span>
                            <div class="hidden sm:block text-left leading-tight">
                                <div class="text-[12.5px] font-semibold text-white">{{ $user->name }}</div>
                                <div class="text-[10px] text-stone-400 capitalize">{{ $user->role }}</div>
                            </div>
                            <svg class="w-3.5 h-3.5 text-stone-400 hidden sm:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <div id="profile-menu" class="hidden absolute right-0 mt-2.5 w-56 bg-white text-stone-800 rounded-2xl shadow-xl border border-stone-200 overflow-hidden z-50">
                            <div class="px-4 py-3 bg-[#FAF9F6] border-b border-stone-200/80">
                                <p class="text-xs font-bold text-stone-900 truncate">{{ $user->name }}</p>
                                <p class="text-[11px] text-stone-500 truncate">{{ $user->email }}</p>
                                <span class="inline-block mt-1.5 px-2 py-0.5 rounded-md text-[10px] font-semibold uppercase tracking-wider bg-stone-200/80 text-stone-700">{{ $user->role }}</span>
                            </div>
                            <div class="py-1">
                                <a href="{{ route('profile.edit', $isManajemen ? ['tab' => 'saya'] : []) }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-stone-700 hover:bg-stone-50">
                                    Profil Saya
                                </a>
                                @if($isManajemen)
                                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-stone-700 hover:bg-stone-50">
                                        Kelola Profil Karyawan
                                    </a>
                                    <a href="{{ route('settings.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-stone-700 hover:bg-stone-50">
                                        Pengaturan Sistem
                                    </a>
                                @endif
                            </div>
                            <div class="border-t border-stone-100 py-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-xs font-semibold text-red-700 hover:bg-red-50 cursor-pointer">
                                        Keluar (Logout)
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endauth
        </header>

        <!-- Body: Sidebar + Main Content -->
        <div class="flex-1 flex items-start relative">
            <!-- Mobile Sidebar Backdrop -->
            <div id="sidebar-backdrop" class="no-print hidden fixed inset-0 bg-black/40 backdrop-blur-[1px] z-30 lg:hidden"></div>

            <!-- Left Sidebar -->
            <aside
                id="sidebar"
                class="no-print fixed lg:sticky top-[60px] left-0 z-30 w-[248px] h-[calc(100vh-60px)] shrink-0 bg-[#FAF9F6] border-r border-[#E6E2DA] transition-all duration-200 -translate-x-full lg:translate-x-0 flex flex-col justify-between overflow-y-auto"
            >
                <div class="px-3.5 py-5 space-y-5">
                    @if(auth()->user()?->isManajemen())
                        @php
                            $menuGroups = [
                                [
                                    'title' => 'MENU MANAJEMEN',
                                    'items' => [
                                        [
                                            'label' => 'Dashboard',
                                            'route' => 'dashboard',
                                            'active' => request()->routeIs('dashboard'),
                                            'badge' => null,
                                            'badgeClass' => '',
                                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />',
                                        ],
                                    ],
                                ],
                                [
                                    'title' => 'INVENTARIS & SERVIS',
                                    'items' => [
                                        [
                                            'label' => 'Daftar Aset',
                                            'route' => 'aset.index',
                                            'active' => request()->routeIs('aset.*'),
                                            'badge' => $sidebarAsetCount,
                                            'badgeClass' => 'bg-stone-200/80 text-stone-700',
                                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />',
                                        ],
                                        [
                                            'label' => 'QR code Aset',
                                            'route' => 'qr.index',
                                            'active' => request()->routeIs('qr.*'),
                                            'badge' => null,
                                            'badgeClass' => '',
                                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />',
                                        ],
                                        [
                                            'label' => 'Pemeliharaan',
                                            'route' => 'maintenance.index',
                                            'active' => request()->routeIs('maintenance.*'),
                                            'badge' => $totalNotif > 0 ? $totalNotif : null,
                                            'badgeClass' => $notifOverdue > 0 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800',
                                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" />',
                                        ],
                                        [
                                            'label' => 'Riwayat Aset',
                                            'route' => 'riwayat-aset.index',
                                            'active' => request()->routeIs('riwayat-aset.*'),
                                            'badge' => null,
                                            'badgeClass' => '',
                                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />',
                                        ],
                                    ],
                                ],
                                [
                                    'title' => 'PENGADAAN & MASTER',
                                    'items' => [
                                        [
                                            'label' => 'Pengadaan',
                                            'route' => 'pengadaan.index',
                                            'active' => request()->routeIs('pengadaan.*'),
                                            'badge' => $sidebarPengadaanOpen > 0 ? $sidebarPengadaanOpen : null,
                                            'badgeClass' => 'bg-amber-100 text-amber-800',
                                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 10.5v6m3-3H9m4.06-7.19-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />',
                                        ],
                                        [
                                            'label' => 'Pembelian',
                                            'route' => 'pembelian.index',
                                            'active' => request()->routeIs('pembelian.*'),
                                            'badge' => null,
                                            'badgeClass' => '',
                                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />',
                                        ],
                                        [
                                            'label' => 'Kategori',
                                            'route' => 'kategori.index',
                                            'active' => request()->routeIs('kategori.*'),
                                            'badge' => null,
                                            'badgeClass' => '',
                                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />',
                                        ],
                                        [
                                            'label' => 'Lokasi Aset',
                                            'route' => 'lokasi.index',
                                            'active' => request()->routeIs('lokasi.*'),
                                            'badge' => null,
                                            'badgeClass' => '',
                                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />',
                                        ],
                                        [
                                            'label' => 'Data Pemasok',
                                            'route' => 'pemasok.index',
                                            'active' => request()->routeIs('pemasok.*'),
                                            'badge' => null,
                                            'badgeClass' => '',
                                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />',
                                        ],
                                    ],
                                ],
                                [
                                    'title' => 'LAPORAN & AKUN',
                                    'items' => [
                                        [
                                            'label' => 'Laporan',
                                            'route' => 'laporan.index',
                                            'active' => request()->routeIs('laporan.*'),
                                            'badge' => null,
                                            'badgeClass' => '',
                                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />',
                                        ],
                                        [
                                            'label' => 'Kelola Profil',
                                            'route' => 'profile.edit',
                                            'active' => request()->routeIs('profile.*'),
                                            'badge' => null,
                                            'badgeClass' => '',
                                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />',
                                        ],
                                        [
                                            'label' => 'Pengaturan',
                                            'route' => 'settings.index',
                                            'active' => request()->routeIs('settings.*'),
                                            'badge' => null,
                                            'badgeClass' => '',
                                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />',
                                        ],
                                    ],
                                ],
                            ];
                        @endphp

                        @foreach($menuGroups as $group)
                            <div>
                                <div class="px-3 mb-1.5 text-[10.5px] font-bold tracking-widest text-stone-400 uppercase">
                                    {{ $group['title'] }}
                                </div>
                                <nav class="space-y-0.5 text-[13px]">
                                    @foreach($group['items'] as $item)
                                        <a
                                            href="{{ route($item['route']) }}"
                                            class="group flex items-center justify-between gap-2.5 px-3 py-2 rounded-xl transition-all {{ $item['active'] ? 'bg-[#231E1C] text-white font-semibold shadow-sm' : 'text-stone-600 hover:bg-[#EFECE6] hover:text-stone-900 font-medium' }}"
                                        >
                                            <span class="flex items-center gap-2.5 min-w-0">
                                                <svg class="w-[17px] h-[17px] shrink-0 {{ $item['active'] ? 'text-amber-400' : 'text-stone-500 group-hover:text-stone-800' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                                    {!! $item['icon'] !!}
                                                </svg>
                                                <span class="truncate">{{ $item['label'] }}</span>
                                            </span>
                                            @if($item['badge'] !== null)
                                                <span class="px-1.5 py-0.5 rounded-md text-[10.5px] font-bold tabular-nums {{ $item['active'] ? 'bg-white/15 text-white' : $item['badgeClass'] }}">
                                                    {{ $item['badge'] }}
                                                </span>
                                            @endif
                                        </a>
                                    @endforeach
                                </nav>
                            </div>
                        @endforeach
                    @else
                        @php
                            $karyawanMenus = [
                                [
                                    'label' => 'Dashboard',
                                    'route' => 'karyawan.dashboard',
                                    'active' => request()->routeIs('karyawan.dashboard'),
                                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />',
                                ],
                                [
                                    'label' => 'Data Aset',
                                    'route' => 'karyawan.aset.index',
                                    'active' => request()->routeIs('karyawan.aset.*') || request()->routeIs('aset.show'),
                                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />',
                                ],
                                [
                                    'label' => 'Scan QR',
                                    'route' => 'karyawan.scan',
                                    'active' => request()->routeIs('karyawan.scan'),
                                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />',
                                ],
                                [
                                    'label' => 'Pengajuan layanan',
                                    'route' => 'karyawan.layanan.index',
                                    'active' => request()->routeIs('karyawan.layanan.*'),
                                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />',
                                ],
                                [
                                    'label' => 'Profil',
                                    'route' => 'profile.edit',
                                    'active' => request()->routeIs('profile.*'),
                                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />',
                                ],
                            ];
                        @endphp

                        <div>
                            <div class="px-3 mb-1.5 text-[10.5px] font-bold tracking-widest text-stone-400 uppercase">
                                MENU KARYAWAN
                            </div>
                            <nav class="space-y-0.5 text-[13px]">
                                @foreach($karyawanMenus as $item)
                                    <a
                                        href="{{ route($item['route']) }}"
                                        class="group flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all {{ $item['active'] ? 'bg-[#231E1C] text-white font-semibold shadow-sm' : 'text-stone-600 hover:bg-[#EFECE6] hover:text-stone-900 font-medium' }}"
                                    >
                                        <svg class="w-[17px] h-[17px] shrink-0 {{ $item['active'] ? 'text-amber-400' : 'text-stone-500 group-hover:text-stone-800' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                            {!! $item['icon'] !!}
                                        </svg>
                                        <span class="truncate">{{ $item['label'] }}</span>
                                    </a>
                                @endforeach
                            </nav>
                        </div>
                    @endif
                </div>

                <!-- Sidebar Footer Info -->
                <div class="p-3.5 border-t border-[#E6E2DA]">
                    <div class="rounded-xl bg-white border border-[#E7E3DC] p-3 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="font-semibold text-stone-800">Sistem Operasional</span>
                        </div>
                        <p class="text-[11px] text-stone-500 mt-1 leading-relaxed">
                            Internal Asset Tracking &bull; PT INIT Solusi Digital
                        </p>
                    </div>
                </div>
            </aside>

            <!-- Main Content Area -->
            <main class="flex-1 min-w-0 p-5 sm:p-7 lg:px-8 lg:py-7">
                @if(session('success'))
                    <div class="no-print mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-950 text-xs font-semibold cursor-pointer">Tutup</button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="no-print mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900 flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-red-600"></span>
                            <span class="font-medium">{{ session('error') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-950 text-xs font-semibold cursor-pointer">Tutup</button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="no-print mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900 shadow-xs">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (function () {
            const toggleBtn = document.getElementById('sidebar-toggle');
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const notifBtn = document.getElementById('notif-btn');
            const notifMenu = document.getElementById('notif-menu');
            const profileBtn = document.getElementById('profile-btn');
            const profileMenu = document.getElementById('profile-menu');
            const searchInput = document.getElementById('global-search-input');

            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', () => {
                    const isDesktop = window.innerWidth >= 1024;
                    if (isDesktop) {
                        sidebar.classList.toggle('lg:hidden');
                    } else {
                        sidebar.classList.toggle('-translate-x-full');
                        backdrop?.classList.toggle('hidden');
                    }
                });
            }

            backdrop?.addEventListener('click', () => {
                sidebar?.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            });

            notifBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                notifMenu?.classList.toggle('hidden');
                profileMenu?.classList.add('hidden');
            });

            profileBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                profileMenu?.classList.toggle('hidden');
                notifMenu?.classList.add('hidden');
            });

            document.addEventListener('click', () => {
                notifMenu?.classList.add('hidden');
                profileMenu?.classList.add('hidden');
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === '/' && searchInput && document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'TEXTAREA') {
                    e.preventDefault();
                    searchInput.focus();
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>

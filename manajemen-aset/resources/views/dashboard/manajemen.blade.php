@extends('layouts.app')

@section('title', 'Dashboard Manajemen')

@section('content')
    <div class="max-w-[1440px] mx-auto space-y-6">
        <!-- Executive Page Header -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-medium text-stone-500 mb-1.5">
                    <span class="px-2 py-0.5 rounded-md bg-white border border-[#E7E3DC] text-stone-700 font-semibold">PT INIT Solusi Digital</span>
                    <span>/</span>
                    <span>Dashboard Eksekutif</span>
                    <span class="hidden sm:inline text-stone-400">&bull;</span>
                    <span class="hidden sm:inline text-stone-500">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                </div>
                <h1 class="text-2xl sm:text-[32px] font-bold tracking-tight text-stone-900 leading-tight">
                    Dashboard Manajemen
                </h1>
                <p class="text-[14px] text-stone-500 mt-1">
                    Ringkasan aset, kondisi, pemeliharaan, dan pengadaan kantor.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('qr.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-white hover:bg-stone-50 border border-[#E2DDD5] px-3.5 py-2 text-xs font-semibold text-stone-700 transition-colors shadow-2xs">
                    <svg class="w-4 h-4 text-stone-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                    </svg>
                    <span>Label QR</span>
                </a>
                <a href="{{ route('laporan.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-white hover:bg-stone-50 border border-[#E2DDD5] px-3.5 py-2 text-xs font-semibold text-stone-700 transition-colors shadow-2xs">
                    <svg class="w-4 h-4 text-stone-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    <span>Rekap Laporan</span>
                </a>
                <a href="{{ route('aset.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#231E1C] hover:bg-[#362F2C] text-white px-4 py-2 text-xs font-semibold transition-colors shadow-sm">
                    <svg class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Tambah Aset</span>
                </a>
            </div>
        </div>

        @php
            $safeDiv = max($totalAset, 1);
            $pctAktif = round(($asetAktif / $safeDiv) * 100, 1);
            $pctPerbaikan = round(($asetDalamPerbaikan / $safeDiv) * 100, 1);
            $pctTidakAktif = round(($asetTidakAktif / $safeDiv) * 100, 1);
        @endphp

        <!-- 4 Executive KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <!-- Total Aset -->
            <a href="{{ route('aset.index') }}" class="card-elevated card-interactive p-5 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-bold tracking-wider text-stone-500 uppercase">TOTAL ASET</span>
                        <div class="text-[32px] font-bold text-stone-900 leading-none mt-2.5 tabular-nums">{{ $totalAset }}</div>
                    </div>
                    <span class="w-11 h-11 rounded-xl bg-stone-100 border border-stone-200/80 flex items-center justify-center text-stone-700 shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                        </svg>
                    </span>
                </div>
                <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
                    <span class="text-stone-500">Unit aset tercatat di kantor</span>
                    <span class="font-semibold text-stone-700">100%</span>
                </div>
            </a>

            <!-- Aset Aktif -->
            <a href="{{ route('aset.index', ['status' => 'aktif']) }}" class="card-elevated card-interactive p-5 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-bold tracking-wider text-stone-500 uppercase">ASET AKTIF</span>
                        <div class="text-[32px] font-bold text-stone-900 leading-none mt-2.5 tabular-nums">{{ $asetAktif }}</div>
                    </div>
                    <span class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-200/70 flex items-center justify-center text-emerald-700 shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </span>
                </div>
                <div class="mt-4 space-y-1.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-stone-500">Siap digunakan operasional</span>
                        <span class="font-semibold text-emerald-700 tabular-nums">{{ $pctAktif }}%</span>
                    </div>
                    <div class="h-1.5 w-full rounded-full bg-stone-100 overflow-hidden">
                        <div class="h-full rounded-full bg-emerald-600" style="width: {{ min($pctAktif, 100) }}%"></div>
                    </div>
                </div>
            </a>

            <!-- Aset Dalam Perbaikan -->
            <a href="{{ route('aset.index', ['status' => 'dalam_perbaikan']) }}" class="card-elevated card-interactive p-5 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-bold tracking-wider text-stone-500 uppercase">ASET DALAM PERBAIKAN</span>
                        <div class="text-[32px] font-bold text-stone-900 leading-none mt-2.5 tabular-nums">{{ $asetDalamPerbaikan }}</div>
                    </div>
                    <span class="w-11 h-11 rounded-xl bg-amber-50 border border-amber-200/70 flex items-center justify-center text-amber-700 shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75a4.5 4.5 0 0 1-4.884 4.484c-1.076-.091-2.264.071-2.95.904l-7.152 8.684a2.548 2.548 0 1 1-3.586-3.586l8.684-7.152c.833-.686.995-1.874.904-2.95a4.5 4.5 0 0 1 6.336-4.486l-3.276 3.276a3.004 3.004 0 0 0 2.25 2.25l3.276-3.276c.256.565.398 1.192.398 1.852Z" />
                        </svg>
                    </span>
                </div>
                <div class="mt-4 space-y-1.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-stone-500">Sedang ditangani teknisi</span>
                        <span class="font-semibold text-amber-700 tabular-nums">{{ $pctPerbaikan }}%</span>
                    </div>
                    <div class="h-1.5 w-full rounded-full bg-stone-100 overflow-hidden">
                        <div class="h-full rounded-full bg-amber-500" style="width: {{ min($pctPerbaikan, 100) }}%"></div>
                    </div>
                </div>
            </a>

            <!-- Aset Tidak Aktif -->
            <a href="{{ route('aset.index', ['status' => 'tidak_aktif']) }}" class="card-elevated card-interactive p-5 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-bold tracking-wider text-stone-500 uppercase">ASET TIDAK AKTIF</span>
                        <div class="text-[32px] font-bold text-stone-900 leading-none mt-2.5 tabular-nums">{{ $asetTidakAktif }}</div>
                    </div>
                    <span class="w-11 h-11 rounded-xl bg-stone-100 border border-stone-200/80 flex items-center justify-center text-stone-500 shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </span>
                </div>
                <div class="mt-4 space-y-1.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-stone-500">Unit cadangan / tidak dipakai</span>
                        <span class="font-semibold text-stone-600 tabular-nums">{{ $pctTidakAktif }}%</span>
                    </div>
                    <div class="h-1.5 w-full rounded-full bg-stone-100 overflow-hidden">
                        <div class="h-full rounded-full bg-stone-400" style="width: {{ min($pctTidakAktif, 100) }}%"></div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Executive Valuation & Cost Summary Strip -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="card-elevated px-5 py-4 flex items-center justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Nilai Investasi Aset</p>
                    <p class="text-lg sm:text-xl font-bold text-stone-900 mt-1 tabular-nums truncate">
                        Rp {{ number_format($totalNilaiAset, 0, ',', '.') }}
                    </p>
                </div>
                <span class="w-10 h-10 rounded-xl bg-[#FAF9F6] border border-[#E7E3DC] flex items-center justify-center text-stone-600 shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                    </svg>
                </span>
            </div>

            <div class="card-elevated px-5 py-4 flex items-center justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Realisasi Pembelian Tercatat</p>
                    <p class="text-lg sm:text-xl font-bold text-stone-900 mt-1 tabular-nums truncate">
                        Rp {{ number_format($totalNilaiPembelian, 0, ',', '.') }}
                    </p>
                </div>
                <span class="w-10 h-10 rounded-xl bg-[#FAF9F6] border border-[#E7E3DC] flex items-center justify-center text-stone-600 shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                </span>
            </div>

            <div class="card-elevated px-5 py-4 flex items-center justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Akumulasi Biaya Pemeliharaan</p>
                    <p class="text-lg sm:text-xl font-bold text-stone-900 mt-1 tabular-nums truncate">
                        Rp {{ number_format($totalBiayaMaintenance, 0, ',', '.') }}
                    </p>
                </div>
                <span class="w-10 h-10 rounded-xl bg-[#FAF9F6] border border-[#E7E3DC] flex items-center justify-center text-stone-600 shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085" />
                    </svg>
                </span>
            </div>
        </div>

        <!-- Main 2-Column Workspace -->
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
            <!-- Left Main Column (8 cols) -->
            <div class="xl:col-span-8 space-y-5">
                <!-- Pengingat Pemeliharaan -->
                <div class="card-elevated p-5 sm:p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-lg bg-amber-50 border border-amber-200/70 flex items-center justify-center text-amber-700">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            </span>
                            <div>
                                <h2 class="text-xs font-bold tracking-wider text-stone-700 uppercase">PENGINGAT PEMELIHARAAN</h2>
                                <p class="text-[11.5px] text-stone-500">Pemantauan jadwal servis rutin &amp; perbaikan aset</p>
                            </div>
                        </div>
                        <a href="{{ route('maintenance.index') }}" class="text-xs font-semibold text-stone-600 hover:text-stone-900">
                            Kelola Jadwal &rarr;
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                        <a href="{{ route('maintenance.index', ['filter' => 'minggu_ini']) }}" class="group rounded-xl border border-[#EBE7E0] border-l-4 border-l-amber-500 bg-[#FDFCFB] hover:bg-amber-50/30 px-4 py-3.5 transition-all">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-semibold text-stone-600">Jatuh Tempo Minggu Ini</p>
                                <span class="text-[10px] font-bold uppercase px-1.5 py-0.5 rounded bg-amber-100 text-amber-800">7 Hari</span>
                            </div>
                            <div class="mt-2.5 flex items-baseline gap-1.5">
                                <span class="text-[28px] font-bold text-stone-900 leading-none tabular-nums">{{ $mingguIni }}</span>
                                <span class="text-xs font-semibold text-stone-600">aset</span>
                            </div>
                            <p class="text-[11.5px] font-medium text-amber-700 mt-1.5 group-hover:underline">perlu pemeliharaan</p>
                        </a>

                        <a href="{{ route('maintenance.index', ['filter' => 'bulan_ini']) }}" class="group rounded-xl border border-[#EBE7E0] border-l-4 border-l-yellow-500 bg-[#FDFCFB] hover:bg-yellow-50/30 px-4 py-3.5 transition-all">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-semibold text-stone-600">Jatuh Tempo Bulan Ini</p>
                                <span class="text-[10px] font-bold uppercase px-1.5 py-0.5 rounded bg-yellow-100 text-yellow-800">30 Hari</span>
                            </div>
                            <div class="mt-2.5 flex items-baseline gap-1.5">
                                <span class="text-[28px] font-bold text-stone-900 leading-none tabular-nums">{{ $bulanIni }}</span>
                                <span class="text-xs font-semibold text-stone-600">aset</span>
                            </div>
                            <p class="text-[11.5px] font-medium text-amber-700 mt-1.5 group-hover:underline">perlu pemeliharaan</p>
                        </a>

                        <a href="{{ route('maintenance.index', ['filter' => 'terlewati']) }}" class="group rounded-xl border border-red-200/70 border-l-4 border-l-[#B14A32] bg-red-50/30 hover:bg-red-50/60 px-4 py-3.5 transition-all">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-semibold text-stone-700">Sudah Terlewati</p>
                                <span class="text-[10px] font-bold uppercase px-1.5 py-0.5 rounded bg-red-100 text-[#B14A32]">Prioritas</span>
                            </div>
                            <div class="mt-2.5 flex items-baseline gap-1.5">
                                <span class="text-[28px] font-bold text-[#9A3A24] leading-none tabular-nums">{{ $terlewati }}</span>
                                <span class="text-xs font-semibold text-stone-600">aset</span>
                            </div>
                            <p class="text-[11.5px] font-semibold text-[#B14A32] mt-1.5 group-hover:underline">terlewat jadwal</p>
                        </a>
                    </div>
                </div>

                <!-- Distribusi Kategori Aset (Interactive Chart.js) -->
                <div class="card-elevated p-5 sm:p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-xs font-bold tracking-wider text-stone-700 uppercase">DISTRIBUSI ASET PER KATEGORI</h2>
                            <p class="text-[11.5px] text-stone-500 mt-0.5">Sebaran jumlah unit fisik berdasarkan klasifikasi kategori</p>
                        </div>
                        <a href="{{ route('kategori.index') }}" class="text-xs font-semibold text-stone-600 hover:text-stone-900">
                            Master Kategori &rarr;
                        </a>
                    </div>
                    <div class="h-[220px] w-full">
                        <canvas id="kategoriChart"></canvas>
                    </div>
                </div>

                <!-- Aset Terbaru -->
                <div class="card-elevated p-5 sm:p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-xs font-bold tracking-wider text-stone-700 uppercase">ASET TERBARU</h2>
                            <p class="text-[11.5px] text-stone-500 mt-0.5">5 unit aset terakhir yang diregistrasikan ke sistem</p>
                        </div>
                        <a href="{{ route('aset.index') }}" class="inline-flex items-center gap-1 rounded-lg bg-[#FAF9F6] hover:bg-[#EFECE6] border border-[#E7E3DC] px-3 py-1.5 text-xs font-semibold text-stone-700 transition-colors">
                            <span>Lihat semua</span>
                            <span>&rarr;</span>
                        </a>
                    </div>

                    <div class="overflow-x-auto -mx-5 sm:-mx-6 px-5 sm:px-6">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-[#EFECE6] text-[11.5px] font-semibold uppercase tracking-wider text-stone-400">
                                    <th class="py-2.5 pr-4">Nama &amp; Kode Aset</th>
                                    <th class="py-2.5 px-3">Kategori</th>
                                    <th class="py-2.5 px-3">Lokasi</th>
                                    <th class="py-2.5 px-3">PIC</th>
                                    <th class="py-2.5 px-3">Tanggal Diterima</th>
                                    <th class="py-2.5 pl-3 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F3F0EB] text-[13px]">
                                @forelse($asetTerbaru as $aset)
                                    @php
                                        $badgeStyle = match ($aset->status) {
                                            'aktif' => 'bg-emerald-50 text-emerald-800 border-emerald-200/70',
                                            'dalam_perbaikan' => 'bg-amber-50 text-amber-800 border-amber-200/70',
                                            'dipinjam' => 'bg-sky-50 text-sky-800 border-sky-200/70',
                                            default => 'bg-stone-100 text-stone-600 border-stone-200',
                                        };
                                        $dotStyle = match ($aset->status) {
                                            'aktif' => 'bg-emerald-600',
                                            'dalam_perbaikan' => 'bg-amber-600',
                                            'dipinjam' => 'bg-sky-600',
                                            default => 'bg-stone-400',
                                        };
                                        $picName = $aset->penanggungJawab?->name ?? 'Umum';
                                        $picInit = collect(explode(' ', $picName))->filter()->take(2)->map(fn ($p) => strtoupper(mb_substr($p, 0, 1)))->implode('');
                                    @endphp
                                    <tr class="group hover:bg-[#FAF9F6] transition-colors">
                                        <td class="py-3 pr-4">
                                            <a href="{{ route('aset.show', $aset) }}" class="block font-semibold text-stone-900 group-hover:text-amber-800 transition-colors">
                                                {{ $aset->nama_aset }}
                                            </a>
                                            <span class="font-mono text-[11px] text-stone-400">{{ $aset->kode_aset }}</span>
                                        </td>
                                        <td class="py-3 px-3 whitespace-nowrap">
                                            <span class="inline-flex px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F4F2ED] text-stone-700 border border-[#E7E3DC]">
                                                {{ $aset->kategori?->nama_kategori ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-3 text-stone-600 whitespace-nowrap">
                                            {{ $aset->lokasi?->nama_lokasi ?? '-' }}
                                        </td>
                                        <td class="py-3 px-3 whitespace-nowrap">
                                            <div class="flex items-center gap-2">
                                                <span class="w-6 h-6 rounded-full bg-stone-200/80 text-stone-700 text-[10px] font-bold flex items-center justify-center shrink-0">
                                                    {{ $picInit }}
                                                </span>
                                                <span class="text-xs text-stone-700">{{ $picName }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-3 text-stone-600 whitespace-nowrap text-xs">
                                            {{ \Carbon\Carbon::parse($aset->tanggal_perolehan)->locale('id')->translatedFormat('d F Y') }}
                                        </td>
                                        <td class="py-3 pl-3 text-right whitespace-nowrap">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11.5px] font-semibold border {{ $badgeStyle }}">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $dotStyle }}"></span>
                                                {{ $aset->status_label }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-stone-500 text-sm">
                                            Belum ada data aset terdaftar.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Column (4 cols) -->
            <div class="xl:col-span-4 space-y-5">
                <!-- Kondisi Aset (Interactive Chart.js Doughnut) -->
                <div class="card-elevated p-5 sm:p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-xs font-bold tracking-wider text-stone-700 uppercase">KONDISI ASET</h2>
                            <p class="text-[11.5px] text-stone-500 mt-0.5">Kelayakan fisik seluruh unit</p>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row xl:flex-col 2xl:flex-row items-center gap-5">
                        <div class="relative w-[160px] h-[160px] shrink-0">
                            <canvas id="kondisiChart"></canvas>
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-center pointer-events-none">
                                <span class="text-[26px] font-bold text-stone-900 leading-none tabular-nums">{{ $totalAset }}</span>
                                <span class="text-[11px] font-medium text-stone-500 mt-1">Total Aset</span>
                            </div>
                        </div>

                        <div class="flex-1 w-full space-y-3 text-[13px]">
                            <a href="{{ route('aset.index', ['kondisi' => 'baik']) }}" class="block group rounded-lg p-1.5 -mx-1.5 hover:bg-stone-50 transition-colors">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#4E8A36] shrink-0"></span>
                                        <span class="text-stone-700 font-semibold">Baik</span>
                                    </div>
                                    <span class="text-stone-900 font-bold tabular-nums">{{ $kondisiBaik }} ({{ $persenBaik }}%)</span>
                                </div>
                                <div class="h-1.5 w-full rounded-full bg-stone-100 mt-1.5 overflow-hidden">
                                    <div class="h-full rounded-full bg-[#4E8A36]" style="width: {{ $persenBaik }}%"></div>
                                </div>
                            </a>

                            <a href="{{ route('aset.index', ['kondisi' => 'cukup']) }}" class="block group rounded-lg p-1.5 -mx-1.5 hover:bg-stone-50 transition-colors">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#E5A91A] shrink-0"></span>
                                        <span class="text-stone-700 font-semibold">Cukup</span>
                                    </div>
                                    <span class="text-stone-900 font-bold tabular-nums">{{ $kondisiCukup }} ({{ $persenCukup }}%)</span>
                                </div>
                                <div class="h-1.5 w-full rounded-full bg-stone-100 mt-1.5 overflow-hidden">
                                    <div class="h-full rounded-full bg-[#E5A91A]" style="width: {{ $persenCukup }}%"></div>
                                </div>
                            </a>

                            <a href="{{ route('aset.index', ['kondisi' => 'rusak']) }}" class="block group rounded-lg p-1.5 -mx-1.5 hover:bg-stone-50 transition-colors">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#B14A32] shrink-0"></span>
                                        <span class="text-stone-700 font-semibold">Rusak</span>
                                    </div>
                                    <span class="text-stone-900 font-bold tabular-nums">{{ $kondisiRusak }} ({{ $persenRusak }}%)</span>
                                </div>
                                <div class="h-1.5 w-full rounded-full bg-stone-100 mt-1.5 overflow-hidden">
                                    <div class="h-full rounded-full bg-[#B14A32]" style="width: {{ $persenRusak }}%"></div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Aktivitas Pengadaan -->
                <div class="card-elevated p-5 sm:p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-xs font-bold tracking-wider text-stone-700 uppercase">AKTIVITAS PENGADAAN</h2>
                            <p class="text-[11.5px] text-stone-500 mt-0.5">Status alur perencanaan &amp; belanja</p>
                        </div>
                        <a href="{{ route('pengadaan.index') }}" class="text-xs font-semibold text-stone-600 hover:text-stone-900">
                            Semua &rarr;
                        </a>
                    </div>

                    <div class="space-y-2.5">
                        <a href="{{ route('pengadaan.index', ['status' => 'diajukan']) }}" class="flex items-center justify-between gap-3 rounded-xl border border-[#EBE7E0] bg-[#FDFCFB] hover:bg-[#F7F4EE] px-4 py-3.5 transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-200/70 flex items-center justify-center text-amber-700 shrink-0">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <span class="block text-[13px] font-semibold text-stone-800 truncate">Pengajuan Terbuka</span>
                                    <span class="text-[11px] text-stone-500">Menunggu proses persetujuan</span>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="text-[22px] font-bold text-stone-900 leading-none tabular-nums">{{ $pengajuanTerbuka }}</div>
                                <div class="text-[11px] text-stone-500 mt-0.5">pengajuan</div>
                            </div>
                        </a>

                        <a href="{{ route('pengadaan.index', ['status' => 'dalam_pembelian']) }}" class="flex items-center justify-between gap-3 rounded-xl border border-[#EBE7E0] bg-[#FDFCFB] hover:bg-[#F7F4EE] px-4 py-3.5 transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-10 h-10 rounded-xl bg-sky-50 border border-sky-200/70 flex items-center justify-center text-sky-700 shrink-0">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <span class="block text-[13px] font-semibold text-stone-800 leading-snug">Dalam Proses Pembelian</span>
                                    <span class="text-[11px] text-stone-500">Order berjalan ke pemasok</span>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="text-[22px] font-bold text-stone-900 leading-none tabular-nums">{{ $dalamPembelian }}</div>
                                <div class="text-[11px] text-stone-500 mt-0.5">pesanan</div>
                            </div>
                        </a>

                        <a href="{{ route('pengadaan.index', ['status' => 'selesai']) }}" class="flex items-center justify-between gap-3 rounded-xl border border-[#EBE7E0] bg-[#FDFCFB] hover:bg-[#F7F4EE] px-4 py-3.5 transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-200/70 flex items-center justify-center text-emerald-700 shrink-0">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <span class="block text-[13px] font-semibold text-stone-800 truncate">Selesai Bulan Ini</span>
                                    <span class="text-[11px] text-stone-500">Pengadaan terealisasi</span>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="text-[22px] font-bold text-stone-900 leading-none tabular-nums">{{ $selesaiBulanIni }}</div>
                                <div class="text-[11px] text-stone-500 mt-0.5">aset diterima</div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Jadwal Pemeliharaan Terdekat -->
                <div class="card-elevated p-5 sm:p-6">
                    <div class="flex items-center justify-between mb-3.5">
                        <h2 class="text-xs font-bold tracking-wider text-stone-700 uppercase">JADWAL TERDEKAT</h2>
                        <a href="{{ route('maintenance.index') }}" class="text-xs font-semibold text-stone-600 hover:text-stone-900">Detail &rarr;</a>
                    </div>
                    <div class="space-y-2.5">
                        @forelse($jadwalTerdekat as $jadwal)
                            @php
                                $isOverdue = $jadwal->jadwal_berikutnya && $jadwal->jadwal_berikutnya->isPast() && ! $jadwal->jadwal_berikutnya->isToday();
                            @endphp
                            <a href="{{ route('maintenance.index', ['filter' => $isOverdue ? 'terlewati' : 'minggu_ini']) }}" class="flex items-center justify-between gap-3 rounded-xl border border-[#EFECE6] px-3.5 py-2.5 hover:bg-[#FAF9F6] transition-colors">
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-stone-800 truncate">{{ $jadwal->aset?->nama_aset ?? '-' }}</p>
                                    <p class="text-[11px] text-stone-500 truncate">{{ $jadwal->aset?->lokasi?->nama_lokasi ?? '-' }}</p>
                                </div>
                                <span class="shrink-0 px-2 py-0.5 rounded-md text-[10.5px] font-bold {{ $isOverdue ? 'bg-red-100 text-[#B14A32]' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $jadwal->jadwal_berikutnya?->locale('id')->translatedFormat('d M') }}
                                </span>
                            </a>
                        @empty
                            <p class="text-xs text-stone-500 py-2">Tidak ada jadwal pemeliharaan tertunda.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (!window.Chart) return;

            // 1. Doughnut Chart: Kondisi Aset
            const kondisiCtx = document.getElementById('kondisiChart');
            if (kondisiCtx) {
                new window.Chart(kondisiCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Baik', 'Cukup', 'Rusak'],
                        datasets: [{
                            data: [{{ $kondisiBaik }}, {{ $kondisiCukup }}, {{ $kondisiRusak }}],
                            backgroundColor: ['#4E8A36', '#E5A91A', '#B14A32'],
                            hoverBackgroundColor: ['#42782D', '#D29812', '#993D28'],
                            borderWidth: 3,
                            borderColor: '#FFFFFF',
                            hoverOffset: 4,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '70%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#231E1C',
                                padding: 10,
                                cornerRadius: 8,
                                callbacks: {
                                    label: function (ctx) {
                                        const total = ctx.dataset.data.reduce((a, b) => a + b, 0) || 1;
                                        const val = ctx.parsed || 0;
                                        const pct = Math.round((val / total) * 100);
                                        return ` ${ctx.label}: ${val} unit (${pct}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // 2. Bar Chart: Distribusi Kategori
            const katCtx = document.getElementById('kategoriChart');
            const katData = @json($kategoriDistribusi);
            if (katCtx && katData.length) {
                new window.Chart(katCtx, {
                    type: 'bar',
                    data: {
                        labels: katData.map(item => item.nama),
                        datasets: [{
                            label: 'Jumlah Unit',
                            data: katData.map(item => item.total),
                            backgroundColor: '#2B2523',
                            hoverBackgroundColor: '#B45309',
                            borderRadius: 6,
                            barThickness: 18,
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#231E1C',
                                padding: 10,
                                cornerRadius: 8,
                                callbacks: {
                                    label: (ctx) => ` ${ctx.parsed.x} unit aset`
                                }
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: { stepSize: 2, color: '#78716C', font: { size: 11 } },
                                grid: { color: '#F1EFEA' },
                                border: { display: false }
                            },
                            y: {
                                ticks: { color: '#44403C', font: { size: 12, weight: '500' } },
                                grid: { display: false },
                                border: { display: false }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush

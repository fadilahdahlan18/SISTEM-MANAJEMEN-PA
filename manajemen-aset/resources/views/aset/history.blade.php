@extends('layouts.app')

@section('title', 'Riwayat Aset')

@section('content')
    @php
        $kondisiBadge = fn (string $kondisi): string => match ($kondisi) {
            'baik' => 'bg-[#EDF5E8] text-[#43722E]',
            'cukup' => 'bg-[#FEF5D8] text-[#9A6E14]',
            default => 'bg-[#FBEAE7] text-[#B14A32]',
        };

        $statusBadge = fn (string $status): string => match ($status) {
            'aktif' => 'bg-[#EDF5E8] text-[#43722E]',
            'dalam_perbaikan' => 'bg-[#FEF5D8] text-[#9A6E14]',
            'dipinjam' => 'bg-sky-50 text-sky-700',
            default => 'bg-stone-100 text-stone-600',
        };

        $tabParams = fn (string $section): array => array_filter([
            'bagian' => $section === 'semua' ? null : $section,
            'search' => $search !== '' ? $search : null,
            'kategori_id' => $selectedKategoriId,
            'pemegang' => $selectedPemegang !== '' ? $selectedPemegang : null,
            'retensi_filter' => $retensiFilter !== 'semua' ? $retensiFilter : null,
        ], fn ($v) => $v !== null && $v !== '');

        $retensiTabParams = fn (string $filterKey): array => array_filter([
            'bagian' => $activeSection === 'semua' ? null : $activeSection,
            'search' => $search !== '' ? $search : null,
            'kategori_id' => $selectedKategoriId,
            'pemegang' => $selectedPemegang !== '' ? $selectedPemegang : null,
            'retensi_filter' => $filterKey === 'semua' ? null : $filterKey,
        ], fn ($v) => $v !== null && $v !== '');

        $retentionLabel = $retentionOptions[$retentionMonths] ?? ($retentionMonths . ' Bulan');
        $hasFilters = $search !== '' || $selectedKategoriId !== null || $selectedPemegang !== '' || $retensiFilter !== 'semua';
    @endphp

    <div class="max-w-[1440px] mx-auto space-y-5">
        <!-- Page Header & Section Switcher -->
        <div class="flex flex-col 2xl:flex-row 2xl:items-center justify-between gap-4">
            <div class="flex items-start gap-3 min-w-0">
                <span class="w-9 h-9 rounded-lg bg-white border border-[#E7E3DC] flex items-center justify-center text-[#5A4232] shrink-0 mt-0.5 shadow-2xs">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <h1 class="text-2xl sm:text-[28px] font-bold tracking-tight text-stone-900 leading-tight">Riwayat Aset</h1>
                    <p class="text-[13.5px] text-stone-500 mt-0.5">
                        Rangkuman pengguna aset saat ini, masa simpan aset tidak digunakan/rusak, dan ringkasan kondisi seluruh aset kantor.
                    </p>
                </div>
            </div>

            <div class="inline-flex items-center gap-1 rounded-xl bg-white border border-[#E7E3DC] p-1 shadow-2xs self-start 2xl:self-auto shrink-0 max-w-full overflow-x-auto">
                @foreach([
                    'semua' => 'Semua Rangkuman',
                    'penggunaan' => 'Digunakan Oleh Siapa',
                    'tidak_digunakan' => 'Tidak Digunakan & Rusak',
                    'ringkasan' => 'Ringkasan Aset',
                ] as $sectionKey => $sectionLabel)
                    <a
                        href="{{ route('riwayat-aset.index', $tabParams($sectionKey)) }}"
                        class="whitespace-nowrap px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors {{ $activeSection === $sectionKey ? 'bg-[#231E1C] text-white shadow-xs' : 'text-stone-600 hover:bg-[#FAF6F1] hover:text-stone-900' }}"
                    >
                        {{ $sectionLabel }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- 4 Summary KPI Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-[#E7E3DC] px-5 py-4 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                <p class="text-[11.5px] font-semibold uppercase tracking-wider text-stone-500">Total Semua Aset</p>
                <p class="text-[26px] font-bold text-stone-900 leading-tight mt-1.5 tabular-nums">{{ $totalSemuaAset }}</p>
                <p class="text-[11.5px] text-stone-500 mt-1">
                    {{ $totalDigunakanPerorangan + $totalFasilitasBersama + $totalBelumDitentukan }} digunakan &bull; {{ $totalTidakAktif }} tidak aktif
                </p>
            </div>

            <div class="bg-white rounded-xl border border-[#E7E3DC] px-5 py-4 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                <p class="text-[11.5px] font-semibold uppercase tracking-wider text-stone-500">Digunakan Karyawan</p>
                <p class="text-[26px] font-bold text-[#5A4232] leading-tight mt-1.5 tabular-nums">{{ $totalDigunakanPerorangan }}</p>
                <p class="text-[11.5px] text-stone-500 mt-1">
                    Dipegang oleh {{ $jumlahKaryawanPemegang }} pengguna aktif
                </p>
            </div>

            <div class="bg-white rounded-xl border border-[#E7E3DC] px-5 py-4 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                <p class="text-[11.5px] font-semibold uppercase tracking-wider text-stone-500">Fasilitas Bersama</p>
                <p class="text-[26px] font-bold text-stone-900 leading-tight mt-1.5 tabular-nums">{{ $totalFasilitasBersama }}</p>
                <p class="text-[11.5px] text-stone-500 mt-1">
                    @if($totalBelumDitentukan > 0)
                        + {{ $totalBelumDitentukan }} belum ada pemegang
                    @else
                        Aset operasional dipakai bersama
                    @endif
                </p>
            </div>

            <div class="bg-white rounded-xl border border-[#E7E3DC] px-5 py-4 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                <p class="text-[11.5px] font-semibold uppercase tracking-wider text-stone-500">Tidak Digunakan &amp; Rusak</p>
                <p class="text-[26px] font-bold text-[#B14A32] leading-tight mt-1.5 tabular-nums">{{ $totalTidakDigunakan }}</p>
                <p class="text-[11.5px] text-stone-500 mt-1">
                    {{ $totalTidakAktif }} tidak aktif &bull; {{ $totalRusakAktif }} rusak aktif
                </p>
            </div>
        </div>

        <!-- Filter Toolbar -->
        <form method="GET" action="{{ route('riwayat-aset.index') }}" class="bg-white rounded-xl border border-[#E7E3DC] p-3.5 shadow-[0_1px_2px_rgba(28,25,23,0.03)] flex flex-col lg:flex-row items-stretch lg:items-center gap-2.5">
            @if($activeSection !== 'semua')
                <input type="hidden" name="bagian" value="{{ $activeSection }}">
            @endif
            @if($retensiFilter !== 'semua')
                <input type="hidden" name="retensi_filter" value="{{ $retensiFilter }}">
            @endif

            <div class="relative flex-1 min-w-0">
                <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama aset, kode aset, nama karyawan pengguna, atau lokasi..."
                    autocomplete="off"
                    class="w-full rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] pl-9 pr-3 py-2 text-[13px] text-stone-800 placeholder:text-stone-400 focus:outline-none focus:border-[#5A4232]"
                >
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 lg:flex items-center gap-2.5 shrink-0">
                <select name="kategori_id" class="lg:w-44 rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-700 focus:outline-none focus:border-[#5A4232] cursor-pointer">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id }}" @selected($selectedKategoriId === $kat->id)>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>

                <select name="pemegang" class="lg:w-52 rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-700 focus:outline-none focus:border-[#5A4232] cursor-pointer">
                    <option value="">Semua Pemegang Aset</option>
                    <option value="shared" @selected($selectedPemegang === 'shared')>Fasilitas Bersama ({{ $totalFasilitasBersama }})</option>
                    @if($totalBelumDitentukan > 0)
                        <option value="unassigned" @selected($selectedPemegang === 'unassigned')>Belum Ada Pemegang ({{ $totalBelumDitentukan }})</option>
                    @endif
                    @foreach($userSummaries as $summary)
                        <option value="{{ $summary['user']->id }}" @selected($selectedPemegang === (string) $summary['user']->id)>
                            {{ $summary['user']->name }} ({{ $summary['count'] }} aset)
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white px-4 py-2 text-[13px] font-medium transition-colors cursor-pointer">
                    Terapkan
                </button>

                @if($hasFilters)
                    <a
                        href="{{ route('riwayat-aset.index', $activeSection !== 'semua' ? ['bagian' => $activeSection] : []) }}"
                        class="inline-flex items-center justify-center rounded-lg border border-[#DDD7CE] bg-white hover:bg-stone-50 px-3 py-2 text-[12.5px] font-medium text-stone-600 transition-colors"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Section 1: Ringkasan Mengenai Aset -->
        @if($activeSection === 'semua' || $activeSection === 'ringkasan')
            <section aria-labelledby="heading-ringkasan-aset" class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <!-- Status Breakdown -->
                <div class="bg-white rounded-xl border border-[#E7E3DC] p-5 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                    <h2 id="heading-ringkasan-aset" class="text-xs font-bold uppercase tracking-wider text-stone-700">Rangkuman Status Aset</h2>
                    <p class="text-[12px] text-stone-500 mt-0.5 mb-4">Sebaran seluruh {{ $totalSemuaAset }} unit tercatat berdasarkan status operasional.</p>

                    <div class="space-y-3">
                        @foreach($statusSummary as $row)
                            <div>
                                <div class="flex items-center justify-between text-xs mb-1">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full font-medium {{ $row['badgeClass'] }}">
                                        {{ $row['label'] }}
                                    </span>
                                    <span class="font-semibold text-stone-800 tabular-nums">
                                        {{ $row['count'] }} <span class="text-stone-400 font-normal">({{ $row['percent'] }}%)</span>
                                    </span>
                                </div>
                                <div class="h-1.5 w-full rounded-full bg-stone-100 overflow-hidden">
                                    <div class="h-full rounded-full {{ $row['barClass'] }}" style="width: {{ min($row['percent'], 100) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Kondisi Breakdown -->
                <div class="bg-white rounded-xl border border-[#E7E3DC] p-5 shadow-[0_1px_2px_rgba(28,25,23,0.03)] flex flex-col justify-between">
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-stone-700">Rangkuman Kondisi Fisik</h2>
                        <p class="text-[12px] text-stone-500 mt-0.5 mb-4">Persentase kelayakan fisik dari seluruh aset yang tercatat.</p>

                        <div class="space-y-3.5">
                            @foreach($kondisiSummary as $row)
                                <div>
                                    <div class="flex items-center justify-between text-xs mb-1">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full font-medium {{ $row['badgeClass'] }}">
                                            {{ $row['label'] }}
                                        </span>
                                        <span class="font-semibold text-stone-800 tabular-nums">
                                            {{ $row['count'] }} unit <span class="text-stone-400 font-normal">({{ $row['percent'] }}%)</span>
                                        </span>
                                    </div>
                                    <div class="h-2 w-full rounded-full bg-stone-100 overflow-hidden">
                                        <div class="h-full rounded-full {{ $row['barClass'] }}" style="width: {{ min($row['percent'], 100) }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-5 pt-3.5 border-t border-[#EFECE6] grid grid-cols-3 gap-2 text-center">
                        <div class="rounded-lg bg-[#FAF9F7] px-2 py-2">
                            <p class="text-[10.5px] uppercase tracking-wider text-stone-400">Aktif Pakai</p>
                            <p class="text-sm font-bold text-stone-800 tabular-nums mt-0.5">{{ $totalDigunakanPerorangan + $totalFasilitasBersama + $totalBelumDitentukan }}</p>
                        </div>
                        <div class="rounded-lg bg-[#FAF9F7] px-2 py-2">
                            <p class="text-[10.5px] uppercase tracking-wider text-stone-400">Tidak Aktif</p>
                            <p class="text-sm font-bold text-stone-800 tabular-nums mt-0.5">{{ $totalTidakAktif }}</p>
                        </div>
                        <div class="rounded-lg bg-[#FAF9F7] px-2 py-2">
                            <p class="text-[10.5px] uppercase tracking-wider text-stone-400">Rusak</p>
                            <p class="text-sm font-bold text-[#B14A32] tabular-nums mt-0.5">{{ $totalRusak }}</p>
                        </div>
                    </div>
                </div>

                <!-- Category Breakdown -->
                <div class="bg-white rounded-xl border border-[#E7E3DC] p-5 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-stone-700">Rangkuman Per Kategori</h2>
                    <p class="text-[12px] text-stone-500 mt-0.5 mb-3">Jumlah aset digunakan vs tidak digunakan per kategori.</p>

                    <div class="overflow-y-auto max-h-60 pr-1">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-[#EFECE6] text-[11px] font-semibold text-stone-400 uppercase">
                                    <th class="py-2 pr-2">Kategori</th>
                                    <th class="py-2 px-2 text-right">Total</th>
                                    <th class="py-2 px-2 text-right">Dipakai</th>
                                    <th class="py-2 pl-2 text-right">Nonaktif</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F5F2EC]">
                                @forelse($kategoriSummaries as $kat)
                                    <tr>
                                        <td class="py-2 pr-2 font-medium text-stone-800">
                                            {{ $kat['nama'] }}
                                            <span class="font-mono text-[10.5px] text-stone-400">({{ $kat['kode'] }})</span>
                                        </td>
                                        <td class="py-2 px-2 text-right font-semibold text-stone-900 tabular-nums">{{ $kat['total'] }}</td>
                                        <td class="py-2 px-2 text-right text-[#43722E] tabular-nums">{{ $kat['digunakan'] }}</td>
                                        <td class="py-2 pl-2 text-right text-stone-500 tabular-nums">{{ $kat['tidak_digunakan'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-4 text-center text-stone-400">Belum ada data kategori.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        @endif

        <!-- Section 2: Aset Digunakan Oleh Siapa Saja -->
        @if($activeSection === 'semua' || $activeSection === 'penggunaan')
            <section aria-labelledby="heading-penggunaan-aset" class="space-y-4">
                <div class="bg-white rounded-xl border border-[#E7E3DC] p-5 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                        <div>
                            <h2 id="heading-penggunaan-aset" class="text-base font-bold text-stone-900">Rangkuman Pemegang &amp; Pengguna Aset</h2>
                            <p class="text-[12.5px] text-stone-500">Klik kartu karyawan atau fasilitas bersama untuk melihat daftar aset yang digunakan.</p>
                        </div>
                        @if($selectedPemegang !== '')
                            <a
                                href="{{ route('riwayat-aset.index', array_filter(['bagian' => $activeSection !== 'semua' ? $activeSection : null, 'search' => $search !== '' ? $search : null, 'kategori_id' => $selectedKategoriId])) }}"
                                class="text-xs font-semibold text-[#5A4232] hover:underline self-start sm:self-auto"
                            >
                                Tampilkan Semua Pemegang
                            </a>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        @foreach($userSummaries as $summary)
                            @php
                                $holder = $summary['user'];
                                $isSelectedHolder = $selectedPemegang === (string) $holder->id;
                                $holderInitials = collect(explode(' ', trim($holder->name)))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
                                    ->implode('');
                            @endphp
                            <a
                                href="{{ route('riwayat-aset.index', array_filter(['bagian' => $activeSection !== 'semua' ? $activeSection : null, 'pemegang' => $isSelectedHolder ? null : $holder->id, 'search' => $search !== '' ? $search : null, 'kategori_id' => $selectedKategoriId])) }}"
                                class="rounded-xl border p-3.5 transition-colors flex flex-col justify-between gap-2 {{ $isSelectedHolder ? 'border-[#5A4232] bg-[#FAF4EA] ring-1 ring-[#5A4232]/20' : 'border-[#E7E3DC] bg-[#FAF9F7] hover:border-stone-300' }}"
                            >
                                <div class="flex items-start justify-between gap-2.5">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <span class="w-8 h-8 rounded-lg bg-[#231E1C] text-white text-xs font-bold flex items-center justify-center shrink-0">
                                            {{ $holderInitials ?: 'U' }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-[13px] font-bold text-stone-900 truncate">{{ $holder->name }}</p>
                                            <p class="text-[11px] text-stone-500 truncate">{{ $holder->jabatan ?: ucfirst($holder->role) }}</p>
                                        </div>
                                    </div>
                                    <span class="shrink-0 px-2 py-0.5 rounded-full text-[11px] font-bold bg-white border border-[#E7E3DC] text-[#5A4232] tabular-nums">
                                        {{ $summary['count'] }} aset
                                    </span>
                                </div>

                                <p class="text-[11.5px] text-stone-500 truncate">
                                    {{ $summary['categories']->take(3)->implode(', ') }}@if($summary['categories']->count() > 3) +{{ $summary['categories']->count() - 3 }} lainnya @endif
                                </p>
                            </a>
                        @endforeach

                        <!-- Shared Facilities Card -->
                        <a
                            href="{{ route('riwayat-aset.index', array_filter(['bagian' => $activeSection !== 'semua' ? $activeSection : null, 'pemegang' => $selectedPemegang === 'shared' ? null : 'shared', 'search' => $search !== '' ? $search : null, 'kategori_id' => $selectedKategoriId])) }}"
                            class="rounded-xl border p-3.5 transition-colors flex flex-col justify-between gap-2 {{ $selectedPemegang === 'shared' ? 'border-[#5A4232] bg-[#FAF4EA] ring-1 ring-[#5A4232]/20' : 'border-[#E7E3DC] bg-[#FAF9F7] hover:border-stone-300' }}"
                        >
                            <div class="flex items-start justify-between gap-2.5">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-8 h-8 rounded-lg bg-[#5A4232] text-white flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-[13px] font-bold text-stone-900 truncate">Fasilitas Bersama</p>
                                        <p class="text-[11px] text-stone-500 truncate">Seluruh Karyawan</p>
                                    </div>
                                </div>
                                <span class="shrink-0 px-2 py-0.5 rounded-full text-[11px] font-bold bg-white border border-[#E7E3DC] text-[#5A4232] tabular-nums">
                                    {{ $totalFasilitasBersama }} aset
                                </span>
                            </div>
                            <p class="text-[11.5px] text-stone-500">Meja rapat, ruangan umum, &amp; perangkat bersama.</p>
                        </a>

                        @if($totalBelumDitentukan > 0)
                            <a
                                href="{{ route('riwayat-aset.index', array_filter(['bagian' => $activeSection !== 'semua' ? $activeSection : null, 'pemegang' => $selectedPemegang === 'unassigned' ? null : 'unassigned', 'search' => $search !== '' ? $search : null, 'kategori_id' => $selectedKategoriId])) }}"
                                class="rounded-xl border p-3.5 transition-colors flex flex-col justify-between gap-2 {{ $selectedPemegang === 'unassigned' ? 'border-[#5A4232] bg-[#FAF4EA] ring-1 ring-[#5A4232]/20' : 'border-[#E7E3DC] bg-[#FAF9F7] hover:border-stone-300' }}"
                            >
                                <div class="flex items-start justify-between gap-2.5">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <span class="w-8 h-8 rounded-lg bg-stone-200 text-stone-700 flex items-center justify-center shrink-0 text-xs font-bold">?</span>
                                        <div class="min-w-0">
                                            <p class="text-[13px] font-bold text-stone-900 truncate">Belum Ada Pemegang</p>
                                            <p class="text-[11px] text-stone-500 truncate">Belum ditugaskan</p>
                                        </div>
                                    </div>
                                    <span class="shrink-0 px-2 py-0.5 rounded-full text-[11px] font-bold bg-white border border-[#E7E3DC] text-stone-700 tabular-nums">
                                        {{ $totalBelumDitentukan }} aset
                                    </span>
                                </div>
                                <p class="text-[11.5px] text-stone-500">Aset aktif yang belum terhubung ke karyawan tertentu.</p>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Table: Aset Digunakan Oleh Siapa Saja -->
                <div class="bg-white rounded-xl border border-[#E7E3DC] shadow-[0_1px_2px_rgba(28,25,23,0.03)] overflow-hidden">
                    <div class="px-5 py-4 border-b border-[#EFECE6] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h3 class="text-[15px] font-bold text-stone-900">Daftar Rangkuman Penggunaan Aset</h3>
                            <p class="text-[12.5px] text-stone-500">Daftar aset operasional beserta karyawan atau pihak yang sedang menggunakannya.</p>
                        </div>
                        <span class="text-xs font-semibold text-stone-500 tabular-nums">{{ $usageAssets->total() }} unit ditampilkan</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-[13px]">
                            <thead>
                                <tr class="border-b border-[#EFECE6] bg-[#FAF9F7] text-[12px] font-semibold text-stone-600">
                                    <th class="py-3 pl-5 pr-3">Aset</th>
                                    <th class="py-3 px-3">Kategori &amp; Lokasi</th>
                                    <th class="py-3 px-3">Digunakan Oleh</th>
                                    <th class="py-3 px-3">Kondisi</th>
                                    <th class="py-3 pl-3 pr-5">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F3F0EB]">
                                @forelse($usageAssets as $aset)
                                    @php $holders = $assignedByAssetId[$aset->id]; @endphp
                                    <tr class="hover:bg-[#FAF9F7] transition-colors">
                                        <td class="py-3 pl-5 pr-3">
                                            <a href="{{ route('aset.show', $aset) }}" class="font-medium text-stone-900 hover:text-[#5A4232] hover:underline block">
                                                {{ $aset->nama_aset }}
                                            </a>
                                            <span class="font-mono text-[11.5px] text-stone-500">{{ $aset->kode_aset }}</span>
                                        </td>
                                        <td class="py-3 px-3">
                                            <p class="text-stone-800 font-medium">{{ $aset->kategori?->nama_kategori ?? '-' }}</p>
                                            <p class="text-[11.5px] text-stone-500">{{ $aset->lokasi?->nama_lokasi ?? '-' }}</p>
                                        </td>
                                        <td class="py-3 px-3">
                                            @if($aset->aset_bersama)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11.5px] font-medium bg-[#FAF4EA] border border-[#E5D3BC] text-[#7A5438]">
                                                    Fasilitas Bersama (Seluruh Karyawan)
                                                </span>
                                            @elseif($holders->isNotEmpty())
                                                <div class="flex flex-wrap gap-1">
                                                    @foreach($holders as $holder)
                                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11.5px] font-medium bg-stone-100 text-stone-800">
                                                            <span>{{ $holder->name }}</span>
                                                            @if($holder->jabatan)
                                                                <span class="text-stone-400 text-[10.5px]">&bull; {{ $holder->jabatan }}</span>
                                                            @endif
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11.5px] font-medium bg-stone-100 text-stone-500">
                                                    Belum Ada Pemegang
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-3 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11.5px] font-medium {{ $kondisiBadge($aset->kondisi) }}">
                                                {{ $aset->kondisi_label }}
                                            </span>
                                        </td>
                                        <td class="py-3 pl-3 pr-5 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11.5px] font-medium {{ $statusBadge($aset->status) }}">
                                                {{ $aset->status_label }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-10 text-center text-stone-500">
                                            Tidak ada data penggunaan aset yang sesuai dengan filter.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @include('aset._history_pagination', ['paginator' => $usageAssets])
                </div>
            </section>
        @endif

        <!-- Section 3: Aset yang Sudah Tidak Digunakan & Rusak (Masa Simpan / Retensi) -->
        @if($activeSection === 'semua' || $activeSection === 'tidak_digunakan')
            <section aria-labelledby="heading-tidak-digunakan">
                <div class="bg-white rounded-xl border border-[#E7E3DC] shadow-[0_1px_2px_rgba(28,25,23,0.03)] overflow-hidden">
                    <!-- Section Header + Retention Settings -->
                    <div class="px-5 py-4 border-b border-[#EFECE6] flex flex-col xl:flex-row xl:items-center justify-between gap-3.5">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 id="heading-tidak-digunakan" class="text-[15px] font-bold text-stone-900">Aset yang Sudah Tidak Digunakan &amp; Rusak</h2>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#FAF4EA] border border-[#E5D3BC] text-[#7A5438]">
                                    Batas Simpan: {{ $retentionLabel }}
                                </span>
                            </div>
                            <p class="text-[12.5px] text-stone-500 mt-0.5">
                                Data tidak aktif atau rusak dibatasi masa simpannya agar tidak menumpuk di sistem.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <!-- Change Retention Duration -->
                            <form method="POST" action="{{ route('riwayat-aset.retensi') }}" class="flex items-center gap-1.5">
                                @csrf
                                @method('PATCH')
                                <label for="retensi_bulan_select" class="text-xs font-medium text-stone-500 whitespace-nowrap">Jangka Waktu:</label>
                                <select
                                    id="retensi_bulan_select"
                                    name="retensi_bulan"
                                    class="rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] px-2.5 py-1.5 text-xs font-medium text-stone-800 focus:outline-none focus:border-[#5A4232] cursor-pointer"
                                >
                                    @foreach($retentionOptions as $monthsValue => $monthsLabel)
                                        <option value="{{ $monthsValue }}" @selected($retentionMonths === $monthsValue)>{{ $monthsLabel }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="rounded-lg border border-[#DDD7CE] bg-white hover:bg-stone-50 px-3 py-1.5 text-xs font-semibold text-stone-700 transition-colors cursor-pointer">
                                    Simpan
                                </button>
                            </form>

                            @if($expiredRetentionCount > 0)
                                <form method="POST" action="{{ route('riwayat-aset.cleanup') }}" onsubmit="return confirm('Bersihkan permanen {{ $expiredRetentionCount }} aset yang sudah melewati batas waktu {{ $retentionLabel }}?')">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-[#B14A32] hover:bg-[#963B26] text-white px-3.5 py-1.5 text-xs font-semibold transition-colors cursor-pointer">
                                        Bersihkan Lewat Batas ({{ $expiredRetentionCount }})
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <!-- Sub-Toolbar: Masa Simpan Filter + Counter -->
                    <div class="px-5 py-2.5 bg-[#FAF9F7] border-b border-[#EFECE6] flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                        <div class="flex flex-wrap items-center gap-1.5">
                            @foreach([
                                'semua' => 'Semua (' . $totalTidakDigunakan . ')',
                                'dalam_masa' => 'Dalam Masa Simpan (' . max(0, $totalTidakDigunakan - $expiredRetentionCount) . ')',
                                'lewat_batas' => 'Melewati Batas (' . $expiredRetentionCount . ')',
                            ] as $filterKey => $filterLabel)
                                <a
                                    href="{{ route('riwayat-aset.index', $retensiTabParams($filterKey)) }}"
                                    class="px-2.5 py-1 rounded-md font-medium transition-colors {{ $retensiFilter === $filterKey ? 'bg-[#5A4232] text-white' : 'bg-white border border-[#E7E3DC] text-stone-600 hover:text-stone-900' }}"
                                >
                                    {{ $filterLabel }}
                                </a>
                            @endforeach
                        </div>

                        <span class="text-stone-500 font-medium tabular-nums">
                            {{ $unusedPaginated->total() }} unit ditampilkan
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-[13px]">
                            <thead>
                                <tr class="border-b border-[#EFECE6] bg-[#FAF9F7] text-[12px] font-semibold text-stone-600">
                                    <th class="py-3 pl-5 pr-3">Aset</th>
                                    <th class="py-3 px-3">Kategori &amp; Lokasi</th>
                                    <th class="py-3 px-3">Pemegang Terakhir</th>
                                    <th class="py-3 px-3">Kondisi &amp; Status</th>
                                    <th class="py-3 px-3">Tgl Tercatat</th>
                                    <th class="py-3 pl-3 pr-5">Masa Simpan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F3F0EB]">
                                @forelse($unusedPaginated as $aset)
                                    @php
                                        $holders = $assignedByAssetId[$aset->id];
                                        $ret = $retentionByAssetId[$aset->id];
                                    @endphp
                                    <tr class="hover:bg-[#FAF9F7] transition-colors">
                                        <td class="py-3 pl-5 pr-3">
                                            <a href="{{ route('aset.show', $aset) }}" class="font-medium text-stone-900 hover:text-[#5A4232] hover:underline block">{{ $aset->nama_aset }}</a>
                                            <span class="font-mono text-[11.5px] text-stone-500">{{ $aset->kode_aset }}</span>
                                        </td>
                                        <td class="py-3 px-3">
                                            <p class="text-stone-800 font-medium">{{ $aset->kategori?->nama_kategori ?? '-' }}</p>
                                            <p class="text-[11.5px] text-stone-500">{{ $aset->lokasi?->nama_lokasi ?? '-' }}</p>
                                        </td>
                                        <td class="py-3 px-3 text-stone-600">
                                            @if($aset->aset_bersama)
                                                Fasilitas Bersama
                                            @elseif($holders->isNotEmpty())
                                                {{ $holders->pluck('name')->implode(', ') }}
                                            @else
                                                <span class="text-stone-400">-</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-3">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11.5px] font-medium {{ $kondisiBadge($aset->kondisi) }}">
                                                    {{ $aset->kondisi_label }}
                                                </span>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11.5px] font-medium {{ $statusBadge($aset->status) }}">
                                                    {{ $aset->status_label }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-3 text-stone-600 whitespace-nowrap">
                                            {{ $ret['reference_date']->locale('id')->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="py-3 pl-3 pr-5">
                                            @if(! $ret['can_prune'])
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-[#FEF5D8] text-[#9A6E14]">
                                                    Sedang Diperbaiki
                                                </span>
                                                <p class="text-[11px] text-stone-400 mt-0.5">Batas: {{ $ret['deadline']->locale('id')->translatedFormat('d M Y') }}</p>
                                            @elseif($ret['is_expired'])
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#FBEAE7] text-[#B14A32]">
                                                    Lewat batas ({{ abs($ret['remaining_days']) }} hari)
                                                </span>
                                                <p class="text-[11px] text-[#B14A32] mt-0.5">Siap dibersihkan</p>
                                            @elseif($ret['is_expiring_soon'])
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-[#FEF5D8] text-[#9A6E14]">
                                                    Sisa {{ $ret['remaining_days'] }} hari
                                                </span>
                                                <p class="text-[11px] text-stone-500 mt-0.5">s.d. {{ $ret['deadline']->locale('id')->translatedFormat('d M Y') }}</p>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-[#EDF5E8] text-[#43722E]">
                                                    Sisa {{ $ret['remaining_days'] }} hari
                                                </span>
                                                <p class="text-[11px] text-stone-500 mt-0.5">s.d. {{ $ret['deadline']->locale('id')->translatedFormat('d M Y') }}</p>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-10 text-center text-stone-500">
                                            Tidak ada aset tidak aktif atau rusak yang sesuai dengan filter.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @include('aset._history_pagination', ['paginator' => $unusedPaginated])
                </div>
            </section>
        @endif
    </div>
@endsection

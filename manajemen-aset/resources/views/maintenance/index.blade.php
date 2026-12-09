@extends('layouts.app')

@section('title', 'Pemeliharaan Aset')

@section('content')
    @php
        $statusLabel = fn (string $st): string => match ($st) {
            'selesai' => 'Selesai',
            'dalam_proses' => 'Dalam Proses',
            default => 'Dijadwalkan',
        };

        $statusTextClass = fn (string $st): string => match ($st) {
            'selesai' => 'text-[#9A5B25] font-semibold',
            'dalam_proses' => 'text-amber-700 font-semibold',
            default => 'text-stone-600 font-medium',
        };

        $jenisLabel = fn (string $jenis): string => $jenis === 'rutin' ? 'Servis Berkala' : 'Perbaikan';

        $serializeMaintenance = function ($mt) use ($statusLabel, $jenisLabel): array {
            $kodePm = sprintf(
                'PM-%s-%04d',
                ($mt->tanggal_maintenance ?? now())->format('Y'),
                $mt->id
            );
            $ket = $mt->tindakan_perbaikan ?: $mt->deskripsi_kendala;
            if ($mt->pelapor) {
                $ket = "[Pelapor: {$mt->pelapor->name}] {$ket}";
            }

            return [
                'id' => $mt->id,
                'kode_pm' => $kodePm,
                'aset' => $mt->aset?->nama_aset ?? '-',
                'aset_url' => $mt->aset ? route('aset.show', $mt->aset) : '#',
                'lokasi' => $mt->aset?->lokasi?->nama_lokasi ?? '-',
                'tanggal' => $mt->tanggal_maintenance ? $mt->tanggal_maintenance->locale('id')->translatedFormat('d F Y') : '-',
                'jenis' => $jenisLabel($mt->jenis_maintenance),
                'teknisi' => $mt->nama_teknisi ?: '-',
                'jadwal_berikutnya' => $mt->jadwal_berikutnya ? $mt->jadwal_berikutnya->locale('id')->translatedFormat('d F Y') : '-',
                'biaya_formatted' => 'Rp ' . number_format((float) $mt->biaya_maintenance, 0, ',', '.'),
                'biaya_raw' => (int) $mt->biaya_maintenance,
                'status_key' => $mt->status_pekerjaan,
                'status_label' => $statusLabel($mt->status_pekerjaan),
                'tindakan' => $mt->tindakan_perbaikan ?? '',
                'keterangan' => $ket,
                'update_url' => route('maintenance.update-status', $mt),
            ];
        };

        $initialDetail = $selectedMaintenance ? $serializeMaintenance($selectedMaintenance) : null;
        $hasActiveFilter = $periode !== '' || $status !== '' || $kategoriId !== null || $lokasiId !== null || $filter !== '';
    @endphp

    <div class="max-w-[1440px] mx-auto space-y-4">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl sm:text-[30px] font-bold tracking-tight text-[#5A4232] leading-tight">Pemeliharaan Aset</h1>
                <p class="text-[13.5px] text-stone-500 mt-0.5">
                    Kelola pemeliharaan aset untuk menjaga kinerja dan umur pakai optimal
                </p>
            </div>

            <div class="flex items-center gap-2 self-start sm:self-auto">
                @if($filter !== '')
                    <a href="{{ route('maintenance.index') }}" class="rounded-lg border border-[#DDD7CE] bg-white hover:bg-stone-50 px-3 py-2 text-xs font-semibold text-stone-700 transition-colors">
                        Filter: {{ ucfirst(str_replace('_', ' ', $filter)) }} &times;
                    </a>
                @endif
                <button
                    type="button"
                    id="open-create-mt-modal"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white px-4 py-2 text-xs sm:text-[13px] font-semibold shadow-xs transition-colors cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Catat Pemeliharaan</span>
                </button>
            </div>
        </div>

        @if($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-900 space-y-1">
                @foreach($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- 4 KPI Cards Row -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-[#E7E3DC] px-5 py-4 text-center shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                <p class="text-[11px] font-semibold tracking-wider text-stone-600 uppercase">TOTAL ASET</p>
                <p class="text-[30px] font-bold text-stone-900 leading-tight mt-1.5 tabular-nums">{{ $totalAset }}</p>
                <p class="text-[11.5px] text-stone-500 mt-0.5">aset terdaftar</p>
            </div>

            <div class="bg-white rounded-xl border border-[#E7E3DC] px-5 py-4 text-center shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                <p class="text-[11px] font-semibold tracking-wider text-stone-600 uppercase">PEMELIHARAAN HARI INI</p>
                <p class="text-[30px] font-bold text-[#9A5B25] leading-tight mt-1.5 tabular-nums">{{ $pemeliharaanHariIni }}</p>
                <p class="text-[11.5px] text-stone-500 mt-0.5">jadwal hari ini</p>
            </div>

            <div class="bg-white rounded-xl border border-[#E7E3DC] px-5 py-4 text-center shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                <p class="text-[11px] font-semibold tracking-wider text-stone-600 uppercase">SELESAI BULAN INI</p>
                <p class="text-[30px] font-bold text-[#9A5B25] leading-tight mt-1.5 tabular-nums">{{ $selesaiBulanIni }}</p>
                <p class="text-[11.5px] text-stone-500 mt-0.5">pekerjaan selesai</p>
            </div>

            <div class="bg-white rounded-xl border border-[#E7E3DC] px-5 py-4 text-center shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                <p class="text-[11px] font-semibold tracking-wider text-stone-600 uppercase">BIAYA BULAN INI</p>
                <p class="text-[22px] sm:text-[26px] font-bold text-[#9A5B25] leading-tight mt-2 tabular-nums">
                    Rp {{ number_format($biayaBulanIni, 0, ',', '.') }}
                </p>
                <p class="text-[11.5px] text-stone-500 mt-1">total biaya pemeliharaan</p>
            </div>
        </div>

        <!-- 4 Filter Dropdowns Toolbar -->
        <form method="GET" action="{{ route('maintenance.index') }}" class="bg-white rounded-xl border border-[#E7E3DC] p-4 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
            @if($filter !== '')
                <input type="hidden" name="filter" value="{{ $filter }}">
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 items-end">
                <div>
                    <label for="mt-filter-periode" class="block text-[11.5px] font-medium text-stone-500 mb-1">Periode</label>
                    <select id="mt-filter-periode" name="periode" onchange="this.form.submit()" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-800 focus:outline-none focus:border-[#5A4232] cursor-pointer">
                        <option value="">Semua Periode</option>
                        @foreach($periodeOptions as $ym => $label)
                            <option value="{{ $ym }}" @selected($periode === $ym)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="mt-filter-status" class="block text-[11.5px] font-medium text-stone-500 mb-1">Status</label>
                    <select id="mt-filter-status" name="status" onchange="this.form.submit()" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-800 focus:outline-none focus:border-[#5A4232] cursor-pointer">
                        <option value="">Semua</option>
                        <option value="dijadwalkan" @selected($status === 'dijadwalkan')>Dijadwalkan</option>
                        <option value="dalam_proses" @selected($status === 'dalam_proses')>Dalam Proses</option>
                        <option value="selesai" @selected($status === 'selesai')>Selesai</option>
                    </select>
                </div>

                <div>
                    <label for="mt-filter-kategori" class="block text-[11.5px] font-medium text-stone-500 mb-1">Kategori Aset</label>
                    <select id="mt-filter-kategori" name="kategori_id" onchange="this.form.submit()" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-800 focus:outline-none focus:border-[#5A4232] cursor-pointer">
                        <option value="">Semua</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id }}" @selected($kategoriId === $kat->id)>{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <div class="flex-1 min-w-0">
                        <label for="mt-filter-lokasi" class="block text-[11.5px] font-medium text-stone-500 mb-1">Lokasi</label>
                        <select id="mt-filter-lokasi" name="lokasi_id" onchange="this.form.submit()" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-800 focus:outline-none focus:border-[#5A4232] cursor-pointer">
                            <option value="">Semua</option>
                            @foreach($lokasis as $lok)
                                <option value="{{ $lok->id }}" @selected($lokasiId === $lok->id)>{{ $lok->nama_lokasi }}</option>
                            @endforeach
                        </select>
                    </div>

                    @if($hasActiveFilter)
                        <a href="{{ route('maintenance.index') }}" class="rounded-lg border border-[#DDD7CE] bg-[#FAF9F7] hover:bg-stone-100 px-3 py-2 text-xs font-semibold text-stone-600 whitespace-nowrap transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <!-- Main 2-Column Workspace -->
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
            <!-- Left Main Column (Riwayat Pemeliharaan + Pemeliharaan Berikutnya) -->
            <div class="xl:col-span-8 bg-white rounded-xl border border-[#E7E3DC] shadow-[0_1px_2px_rgba(28,25,23,0.03)] overflow-hidden">
                <!-- Section 1: Riwayat Pemeliharaan -->
                <div class="p-5 pb-3">
                    <h2 class="text-[16px] font-bold text-[#5A4232] mb-3">Riwayat Pemeliharaan</h2>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-[13px]">
                            <thead>
                                <tr class="border-b border-[#EFECE6] bg-[#FAF9F7] text-[12px] font-semibold text-stone-700">
                                    <th class="py-2.5 pl-3 pr-2">Tanggal</th>
                                    <th class="py-2.5 px-2">Aset</th>
                                    <th class="py-2.5 px-2">Teknisi</th>
                                    <th class="py-2.5 px-2">Jenis Pekerjaan</th>
                                    <th class="py-2.5 px-2">Biaya</th>
                                    <th class="py-2.5 pl-2 pr-3 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F3F0EB]">
                                @forelse($maintenances as $mt)
                                    @php
                                        $payload = $serializeMaintenance($mt);
                                        $isRowSelected = $selectedMaintenance && $selectedMaintenance->id === $mt->id;
                                    @endphp
                                    <tr
                                        data-maintenance-row
                                        data-maintenance='@json($payload)'
                                        class="cursor-pointer transition-colors hover:bg-[#FAF6F1] {{ $isRowSelected ? 'bg-[#FAF6F1]' : '' }}"
                                    >
                                        <td class="py-2.5 pl-3 pr-2 text-stone-600 whitespace-nowrap">
                                            {{ $mt->tanggal_maintenance ? $mt->tanggal_maintenance->locale('id')->translatedFormat('d M Y') : '-' }}
                                        </td>
                                        <td class="py-2.5 px-2 font-medium text-stone-900">
                                            {{ $mt->aset?->nama_aset ?? '-' }}
                                        </td>
                                        <td class="py-2.5 px-2 text-stone-600 whitespace-nowrap">
                                            {{ $mt->nama_teknisi ?: '-' }}
                                        </td>
                                        <td class="py-2.5 px-2 text-stone-600 whitespace-nowrap">
                                            {{ $payload['jenis'] }}
                                        </td>
                                        <td class="py-2.5 px-2 font-medium text-stone-800 whitespace-nowrap tabular-nums">
                                            {{ $payload['biaya_formatted'] }}
                                        </td>
                                        <td class="py-2.5 pl-2 pr-3 text-right whitespace-nowrap {{ $statusTextClass($mt->status_pekerjaan) }}">
                                            {{ $payload['status_label'] }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-stone-500">
                                            Tidak ada data riwayat pemeliharaan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($maintenances->hasPages())
                        <div class="mt-2">
                            @include('aset._history_pagination', ['paginator' => $maintenances])
                        </div>
                    @endif
                </div>

                <!-- Section 2: Pemeliharaan Berikutnya -->
                <div class="p-5 pt-3 border-t border-[#EFECE6]">
                    <h2 class="text-[16px] font-bold text-[#5A4232] mb-3">Pemeliharaan Berikutnya</h2>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-[13px]">
                            <thead>
                                <tr class="border-b border-[#EFECE6] bg-[#FAF9F7] text-[12px] font-semibold text-stone-700">
                                    <th class="py-2.5 pl-3 pr-2">Tanggal</th>
                                    <th class="py-2.5 px-2">Aset</th>
                                    <th class="py-2.5 px-2">Jenis Pekerjaan</th>
                                    <th class="py-2.5 px-2">Teknisi</th>
                                    <th class="py-2.5 pl-2 pr-3 text-right">Prioritas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F3F0EB]">
                                @forelse($upcomingMaintenances as $up)
                                    @php
                                        $payload = $serializeMaintenance($up);
                                        $isHighPriority = $up->jenis_maintenance === 'perbaikan_kerusakan'
                                            || ($up->jadwal_berikutnya && $up->jadwal_berikutnya->lte(\Carbon\Carbon::today()->addDays(7)));
                                    @endphp
                                    <tr
                                        data-maintenance-row
                                        data-maintenance='@json($payload)'
                                        class="cursor-pointer transition-colors hover:bg-[#FAF6F1]"
                                    >
                                        <td class="py-2.5 pl-3 pr-2 text-stone-600 whitespace-nowrap">
                                            {{ $up->jadwal_berikutnya ? $up->jadwal_berikutnya->locale('id')->translatedFormat('d M Y') : '-' }}
                                        </td>
                                        <td class="py-2.5 px-2 font-medium text-stone-900">
                                            {{ $up->aset?->nama_aset ?? '-' }}
                                        </td>
                                        <td class="py-2.5 px-2 text-stone-600 whitespace-nowrap">
                                            {{ $payload['jenis'] }}
                                        </td>
                                        <td class="py-2.5 px-2 text-stone-600 whitespace-nowrap">
                                            {{ $up->nama_teknisi ?: 'Tim IT Support' }}
                                        </td>
                                        <td class="py-2.5 pl-2 pr-3 text-right whitespace-nowrap font-semibold {{ $isHighPriority ? 'text-[#B14A32]' : 'text-[#9A5B25]' }}">
                                            {{ $isHighPriority ? 'Tinggi' : 'Sedang' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-6 text-center text-stone-500">
                                            Belum ada jadwal pemeliharaan berikutnya.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Detail Column -->
            <div class="xl:col-span-4 xl:sticky xl:top-[80px]">
                <div class="bg-white rounded-xl border border-[#E7E3DC] p-5 sm:p-6 shadow-[0_1px_2px_rgba(28,25,23,0.03)] space-y-4">
                    <h2 class="text-[17px] font-bold text-[#5A4232]">Detail Pemeliharaan</h2>

                    @if($initialDetail)
                        <dl class="divide-y divide-[#EFECE6] text-[13px]">
                            <div class="py-2.5 grid grid-cols-12 gap-2">
                                <dt class="col-span-5 text-stone-500">ID Pemeliharaan</dt>
                                <dd id="mt-detail-kode" class="col-span-7 font-mono text-xs font-semibold text-stone-800">{{ $initialDetail['kode_pm'] }}</dd>
                            </div>
                            <div class="py-2.5 grid grid-cols-12 gap-2">
                                <dt class="col-span-5 text-stone-500">Aset</dt>
                                <dd class="col-span-7 font-semibold text-stone-900">
                                    <a id="mt-detail-aset-link" href="{{ $initialDetail['aset_url'] }}" class="hover:text-[#5A4232] hover:underline">
                                        {{ $initialDetail['aset'] }}
                                    </a>
                                </dd>
                            </div>
                            <div class="py-2.5 grid grid-cols-12 gap-2">
                                <dt class="col-span-5 text-stone-500">Lokasi</dt>
                                <dd id="mt-detail-lokasi" class="col-span-7 font-medium text-stone-800">{{ $initialDetail['lokasi'] }}</dd>
                            </div>
                            <div class="py-2.5 grid grid-cols-12 gap-2">
                                <dt class="col-span-5 text-stone-500">Tanggal</dt>
                                <dd id="mt-detail-tanggal" class="col-span-7 font-medium text-stone-800">{{ $initialDetail['tanggal'] }}</dd>
                            </div>
                            <div class="py-2.5 grid grid-cols-12 gap-2">
                                <dt class="col-span-5 text-stone-500">Jenis Pekerjaan</dt>
                                <dd id="mt-detail-jenis" class="col-span-7 font-medium text-stone-800">{{ $initialDetail['jenis'] }}</dd>
                            </div>
                            <div class="py-2.5 grid grid-cols-12 gap-2">
                                <dt class="col-span-5 text-stone-500">Teknisi</dt>
                                <dd id="mt-detail-teknisi" class="col-span-7 font-medium text-stone-800">{{ $initialDetail['teknisi'] }}</dd>
                            </div>
                            <div class="py-2.5 grid grid-cols-12 gap-2">
                                <dt class="col-span-5 text-stone-500">Jadwal Berikutnya</dt>
                                <dd id="mt-detail-jadwal" class="col-span-7 font-medium text-stone-800">{{ $initialDetail['jadwal_berikutnya'] }}</dd>
                            </div>
                            <div class="py-2.5 grid grid-cols-12 gap-2">
                                <dt class="col-span-5 text-stone-500">Biaya</dt>
                                <dd id="mt-detail-biaya" class="col-span-7 font-semibold text-stone-900 tabular-nums">{{ $initialDetail['biaya_formatted'] }}</dd>
                            </div>
                            <div class="py-2.5 grid grid-cols-12 gap-2">
                                <dt class="col-span-5 text-stone-500">Status</dt>
                                <dd id="mt-detail-status" class="col-span-7 font-semibold text-[#9A5B25]">{{ $initialDetail['status_label'] }}</dd>
                            </div>
                            <div class="py-2.5 grid grid-cols-12 gap-2">
                                <dt class="col-span-5 text-stone-500">Keterangan</dt>
                                <dd id="mt-detail-keterangan" class="col-span-7 text-stone-700 leading-relaxed">{{ $initialDetail['keterangan'] }}</dd>
                            </div>
                        </dl>

                        <!-- Quick Status Update Form -->
                        <form id="mt-detail-update-form" method="POST" action="{{ $initialDetail['update_url'] }}" class="pt-3 border-t border-[#EFECE6] space-y-2.5 text-xs">
                            @csrf
                            @method('PATCH')
                            <p class="font-bold uppercase tracking-wider text-[11px] text-stone-500">Perbarui Penanganan</p>

                            <div class="grid grid-cols-2 gap-2">
                                <select id="mt-update-status" name="status_pekerjaan" class="rounded-lg border border-[#DDD7CE] bg-white px-2.5 py-1.5 text-xs text-stone-800">
                                    <option value="dijadwalkan" @selected($initialDetail['status_key'] === 'dijadwalkan')>Dijadwalkan</option>
                                    <option value="dalam_proses" @selected($initialDetail['status_key'] === 'dalam_proses')>Dalam Proses</option>
                                    <option value="selesai" @selected($initialDetail['status_key'] === 'selesai')>Selesai</option>
                                </select>
                                <input id="mt-update-biaya" type="text" name="biaya_maintenance" inputmode="numeric" autocomplete="off" value="{{ $initialDetail['biaya_raw'] > 0 ? number_format($initialDetail['biaya_raw'], 0, ',', '.') : '' }}" placeholder="Biaya opsional (Rp)" class="js-rupiah-input rounded-lg border border-[#DDD7CE] bg-white px-2.5 py-1.5 text-xs text-stone-800 tabular-nums">
                            </div>

                            <input id="mt-update-tindakan" type="text" name="tindakan_perbaikan" value="{{ $initialDetail['tindakan'] }}" placeholder="Tindakan perbaikan / catatan teknisi" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-2.5 py-1.5 text-xs text-stone-800">

                            <button type="submit" class="w-full rounded-lg bg-[#231E1C] hover:bg-[#38312E] text-white py-2 text-xs font-semibold transition-colors cursor-pointer">
                                Simpan Status Pemeliharaan
                            </button>
                        </form>
                    @else
                        <div class="py-12 text-center text-xs text-stone-500">
                            Pilih salah satu data pemeliharaan untuk melihat rincian.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Catat Pemeliharaan Baru -->
    <div id="create-mt-modal" class="{{ $errors->hasAny(['aset_id', 'tanggal_maintenance', 'jenis_maintenance', 'deskripsi_kendala', 'biaya_maintenance', 'jadwal_berikutnya']) ? '' : 'hidden' }} fixed inset-0 z-50 bg-black/50 backdrop-blur-[1px] flex items-center justify-center p-4">
        <div class="w-full max-w-lg bg-white rounded-2xl border border-[#E7E3DC] shadow-xl overflow-hidden">
            <div class="px-5 py-4 bg-[#FAF9F7] border-b border-[#EFECE6] flex items-center justify-between">
                <h3 class="text-sm font-bold text-stone-900">Catat Pemeliharaan Baru</h3>
                <button type="button" id="close-create-mt-modal" class="px-2.5 py-1 rounded-lg text-xs font-semibold text-stone-500 hover:text-stone-900 hover:bg-stone-100 cursor-pointer">
                    Tutup &times;
                </button>
            </div>

            <form method="POST" action="{{ route('maintenance.store') }}" class="p-5 space-y-3.5 text-sm">
                @csrf
                @if($errors->any())
                    <div class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-800 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <p>&bull; {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Unit Aset *</label>
                    <select name="aset_id" required class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-800">
                        @foreach($asets as $aset)
                            <option value="{{ $aset->id }}" @selected(old('aset_id') == $aset->id)>{{ $aset->kode_aset }} — {{ $aset->nama_aset }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="mt-create-tanggal" class="block text-xs font-semibold text-stone-600 mb-1">Tanggal *</label>
                        <input id="mt-create-tanggal" type="date" name="tanggal_maintenance" value="{{ old('tanggal_maintenance', date('Y-m-d')) }}" required class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Jenis Pekerjaan *</label>
                        <select name="jenis_maintenance" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                            <option value="rutin" @selected(old('jenis_maintenance', 'rutin') === 'rutin')>Servis Berkala</option>
                            <option value="perbaikan_kerusakan" @selected(old('jenis_maintenance') === 'perbaikan_kerusakan')>Perbaikan</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Deskripsi Kendala / Pekerjaan *</label>
                    <textarea name="deskripsi_kendala" rows="2" required class="w-full rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] px-3 py-2 text-[13px]">{{ old('deskripsi_kendala') }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Teknisi</label>
                        <input type="text" name="nama_teknisi" value="{{ old('nama_teknisi') }}" placeholder="Nama teknisi / vendor" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                    </div>
                    <div>
                        <label for="mt-create-biaya" class="block text-xs font-semibold text-stone-600 mb-1">
                            Biaya (Rp) <span class="font-normal text-stone-400">(Opsional)</span>
                        </label>
                        <input
                            id="mt-create-biaya"
                            type="text"
                            name="biaya_maintenance"
                            inputmode="numeric"
                            autocomplete="off"
                            value="{{ old('biaya_maintenance', '') }}"
                            placeholder="Opsional (mis. 150.000)"
                            class="js-rupiah-input w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] tabular-nums"
                        >
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Status *</label>
                        <select name="status_pekerjaan" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                            <option value="dijadwalkan" @selected(old('status_pekerjaan', 'dijadwalkan') === 'dijadwalkan')>Dijadwalkan</option>
                            <option value="dalam_proses" @selected(old('status_pekerjaan') === 'dalam_proses')>Dalam Proses</option>
                            <option value="selesai" @selected(old('status_pekerjaan') === 'selesai')>Selesai</option>
                        </select>
                    </div>
                    <div>
                        <label for="mt-create-jadwal" class="block text-xs font-semibold text-stone-600 mb-1">Jadwal Berikutnya</label>
                        <input
                            id="mt-create-jadwal"
                            type="date"
                            name="jadwal_berikutnya"
                            min="{{ date('Y-m-d') }}"
                            value="{{ old('jadwal_berikutnya') }}"
                            class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]"
                        >
                        <p class="text-[11px] text-stone-400 mt-1">Minimal hari ini (tanggal terlewat tidak dapat dipilih).</p>
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" id="cancel-create-mt-modal" class="rounded-lg border border-[#DDD7CE] bg-white px-4 py-2 text-xs font-semibold text-stone-700 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white px-4 py-2 text-xs font-semibold cursor-pointer">Simpan Catatan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            function formatRupiahDigits(digits) {
                return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }

            function bindRupiahInput(input) {
                input?.addEventListener('input', function () {
                    const selectionStart = this.selectionStart ?? this.value.length;
                    const digitsBeforeCursor = this.value.slice(0, selectionStart).replace(/\D/g, '').length;
                    const rawDigits = this.value.replace(/\D/g, '');
                    const formatted = formatRupiahDigits(rawDigits);
                    this.value = formatted;

                    let seenDigits = 0;
                    let newCursor = formatted.length;
                    for (let i = 0; i < formatted.length; i++) {
                        if (/\d/.test(formatted[i])) {
                            seenDigits++;
                        }
                        if (seenDigits >= digitsBeforeCursor) {
                            newCursor = digitsBeforeCursor === 0 ? 0 : i + 1;
                            break;
                        }
                    }
                    this.setSelectionRange(newCursor, newCursor);
                });
            }

            document.querySelectorAll('.js-rupiah-input').forEach(bindRupiahInput);

            const createTanggal = document.getElementById('mt-create-tanggal');
            const createJadwal = document.getElementById('mt-create-jadwal');
            const todayIso = @json(date('Y-m-d'));

            function syncJadwalMin() {
                if (!createJadwal) return;
                const refDate = createTanggal?.value || '';
                const minDate = refDate > todayIso ? refDate : todayIso;
                createJadwal.min = minDate;
                if (createJadwal.value && createJadwal.value < minDate) {
                    createJadwal.value = '';
                }
            }

            createTanggal?.addEventListener('change', syncJadwalMin);
            syncJadwalMin();

            const modal = document.getElementById('create-mt-modal');
            const openBtn = document.getElementById('open-create-mt-modal');
            const closeBtn = document.getElementById('close-create-mt-modal');
            const cancelBtn = document.getElementById('cancel-create-mt-modal');

            openBtn?.addEventListener('click', () => modal?.classList.remove('hidden'));
            const closeModal = () => modal?.classList.add('hidden');
            closeBtn?.addEventListener('click', closeModal);
            cancelBtn?.addEventListener('click', closeModal);
            modal?.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });

            const rows = document.querySelectorAll('[data-maintenance-row]');
            if (!rows.length) return;

            const kodeEl = document.getElementById('mt-detail-kode');
            const asetLink = document.getElementById('mt-detail-aset-link');
            const lokasiEl = document.getElementById('mt-detail-lokasi');
            const tanggalEl = document.getElementById('mt-detail-tanggal');
            const jenisEl = document.getElementById('mt-detail-jenis');
            const teknisiEl = document.getElementById('mt-detail-teknisi');
            const jadwalEl = document.getElementById('mt-detail-jadwal');
            const biayaEl = document.getElementById('mt-detail-biaya');
            const statusEl = document.getElementById('mt-detail-status');
            const ketEl = document.getElementById('mt-detail-keterangan');

            const updateForm = document.getElementById('mt-detail-update-form');
            const updateStatus = document.getElementById('mt-update-status');
            const updateBiaya = document.getElementById('mt-update-biaya');
            const updateTindakan = document.getElementById('mt-update-tindakan');

            rows.forEach((row) => {
                row.addEventListener('click', () => {
                    let data;
                    try {
                        data = JSON.parse(row.dataset.maintenance || '{}');
                    } catch (_) {
                        return;
                    }

                    rows.forEach((el) => el.classList.remove('bg-[#FAF6F1]'));
                    row.classList.add('bg-[#FAF6F1]');

                    if (kodeEl) kodeEl.textContent = data.kode_pm || '-';
                    if (asetLink) {
                        asetLink.textContent = data.aset || '-';
                        asetLink.href = data.aset_url || '#';
                    }
                    if (lokasiEl) lokasiEl.textContent = data.lokasi || '-';
                    if (tanggalEl) tanggalEl.textContent = data.tanggal || '-';
                    if (jenisEl) jenisEl.textContent = data.jenis || '-';
                    if (teknisiEl) teknisiEl.textContent = data.teknisi || '-';
                    if (jadwalEl) jadwalEl.textContent = data.jadwal_berikutnya || '-';
                    if (biayaEl) biayaEl.textContent = data.biaya_formatted || '-';
                    if (statusEl) statusEl.textContent = data.status_label || '-';
                    if (ketEl) ketEl.textContent = data.keterangan || '-';

                    if (updateForm && data.update_url) updateForm.action = data.update_url;
                    if (updateStatus && data.status_key) updateStatus.value = data.status_key;
                    if (updateBiaya) {
                        const rawBiaya = Number(data.biaya_raw || 0);
                        updateBiaya.value = rawBiaya > 0 ? formatRupiahDigits(String(rawBiaya)) : '';
                    }
                    if (updateTindakan) updateTindakan.value = data.tindakan || '';
                });
            });
        })();
    </script>
@endpush

@extends('layouts.app')

@section('title', 'Pengadaan')

@section('content')
    @php
        $statusLabel = fn (string $st): string => match ($st) {
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => 'Dalam Proses',
        };

        $statusBadge = fn (string $st): string => match ($st) {
            'selesai' => 'bg-[#EDF5E8] text-[#43722E]',
            'dibatalkan' => 'bg-[#FBEAE7] text-[#B14A32]',
            default => 'bg-[#FEF5D8] text-[#9A6E14]',
        };

        $prioritasLabel = fn (?string $p): string => match ($p) {
            'tinggi' => 'Tinggi',
            'mendesak' => 'Mendesak',
            default => 'Normal',
        };

        $serializePengadaan = function ($pg) use ($statusLabel, $statusBadge, $prioritasLabel): array {
            $pemohon = $pg->diajukan_oleh ?: ($pg->user?->name ?? '-');
            $departemen = $pg->user?->jabatan ?: 'Operasional';
            $kategori = $pg->kategori?->nama_kategori ?? 'Perlengkapan Kantor';
            $vendor = $pg->pemasok?->nama_pemasok
                ?? $pg->pembelians->first()?->pemasok?->nama_pemasok
                ?? '-';
            $namaBarang = $pg->details
                ->pluck('nama_barang')
                ->map(fn ($v) => is_string($v) ? trim($v) : $v)
                ->filter(fn ($v) => filled($v))
                ->implode(', ');
            $merek = $pg->details
                ->pluck('merek')
                ->map(fn ($v) => is_string($v) ? trim($v) : $v)
                ->filter(fn ($v) => filled($v))
                ->unique()
                ->implode(', ');
            $totalUnit = (int) $pg->details->sum('jumlah_unit');

            $deskripsi = trim((string) $pg->judul_kegiatan);
            if (filled($pg->keterangan)) {
                $deskripsi .= ($deskripsi !== '' ? ' — ' : '') . trim((string) $pg->keterangan);
            }

            $estimasiTotal = (float) $pg->details->sum('subtotal_estimasi');

            $normalizedStatusKey = in_array($pg->status_pengadaan, ['selesai', 'dibatalkan'], true)
                ? $pg->status_pengadaan
                : 'dalam_pembelian';

            $primaryDetail = $pg->details->sortBy('id')->first();

            return [
                'id' => $pg->id,
                'nomor' => $pg->nomor_pengadaan,
                'tanggal' => $pg->tanggal_pengadaan->locale('id')->translatedFormat('d F Y'),
                'tanggal_short' => $pg->tanggal_pengadaan->format('d/m/Y'),
                'tanggal_iso' => $pg->tanggal_pengadaan->format('Y-m-d'),
                'pemohon' => $pemohon,
                'departemen' => $departemen,
                'kategori' => $kategori,
                'kategori_id' => $pg->kategori_id ? (string) $pg->kategori_id : '',
                'nama_barang' => $namaBarang !== '' ? $namaBarang : '-',
                'merek' => $merek !== '' ? $merek : '-',
                'jumlah_unit' => $totalUnit > 0 ? $totalUnit . ' unit' : '-',
                'status_key' => $normalizedStatusKey,
                'status_label' => $statusLabel($pg->status_pengadaan),
                'status_badge' => $statusBadge($pg->status_pengadaan),
                'prioritas_key' => $pg->prioritas ?: 'normal',
                'prioritas_label' => $prioritasLabel($pg->prioritas),
                'judul_kegiatan' => (string) $pg->judul_kegiatan,
                'keterangan' => (string) ($pg->keterangan ?? ''),
                'deskripsi' => $deskripsi !== '' ? $deskripsi : '-',
                'estimasi' => 'Rp ' . number_format($estimasiTotal, 0, ',', '.'),
                'vendor' => $vendor,
                'pemasok_id' => $pg->pemasok_id ? (string) $pg->pemasok_id : '',
                'edit_nama_barang' => $primaryDetail ? (string) $primaryDetail->nama_barang : '',
                'edit_merek' => $primaryDetail ? (string) ($primaryDetail->merek ?? '') : '',
                'edit_jumlah_unit' => $primaryDetail ? (int) $primaryDetail->jumlah_unit : 1,
                'edit_harga_satuan' => ($primaryDetail && (float) $primaryDetail->estimasi_harga_satuan > 0)
                    ? number_format((float) $primaryDetail->estimasi_harga_satuan, 0, ',', '.')
                    : '',
                'update_url' => route('pengadaan.update-status', $pg),
                'update_data_url' => route('pengadaan.update', $pg),
            ];
        };

        $initialDetail = $selectedPengadaan ? $serializePengadaan($selectedPengadaan) : null;
        $hasActiveFilter = $search !== '' || $status !== '' || $kategoriId !== null || $dari !== '' || $sampai !== '';
        $editingOldId = old('_edit_pengadaan_id');
        $isEditOld = filled($editingOldId);
        $shouldOpenFormModal = $errors->hasAny([
            'judul_kegiatan',
            'tanggal_pengadaan',
            'status_pengadaan',
            'nama_barang',
            'merek',
            'jumlah_unit',
            'estimasi_harga_satuan',
        ]);
    @endphp

    <div class="max-w-[1440px] mx-auto space-y-5">
        <!-- Page Header -->
        <div>
            <h1 class="text-2xl sm:text-[30px] font-bold tracking-tight text-stone-900 leading-tight">Pengadaan</h1>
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
            <a href="{{ route('pengadaan.index') }}" class="bg-white rounded-xl border {{ $status === '' ? 'border-[#CBBFB2]' : 'border-[#E7E3DC]' }} px-5 py-4 shadow-[0_1px_2px_rgba(28,25,23,0.03)] hover:border-stone-300 transition-colors">
                <p class="text-[13px] font-medium text-stone-700">Total Permintaan</p>
                <p class="text-[30px] font-bold text-stone-900 leading-tight mt-1.5 tabular-nums">{{ $totalPermintaan }}</p>
                <p class="text-[12px] text-stone-500 mt-0.5">permintaan</p>
            </a>

            <a href="{{ route('pengadaan.index', ['status' => 'dalam_pembelian']) }}" class="bg-white rounded-xl border {{ in_array($status, ['dalam_proses', 'dalam_pembelian'], true) ? 'border-[#5A4232]' : 'border-[#E7E3DC]' }} px-5 py-4 shadow-[0_1px_2px_rgba(28,25,23,0.03)] hover:border-stone-300 transition-colors">
                <p class="text-[13px] font-medium text-stone-700">Dalam Proses</p>
                <p class="text-[30px] font-bold text-stone-900 leading-tight mt-1.5 tabular-nums">{{ $dalamProses }}</p>
                <p class="text-[12px] text-stone-500 mt-0.5">permintaan</p>
            </a>

            <a href="{{ route('pengadaan.index', ['status' => 'selesai']) }}" class="bg-white rounded-xl border {{ $status === 'selesai' ? 'border-[#5A4232]' : 'border-[#E7E3DC]' }} px-5 py-4 shadow-[0_1px_2px_rgba(28,25,23,0.03)] hover:border-stone-300 transition-colors">
                <p class="text-[13px] font-medium text-stone-700">Selesai</p>
                <p class="text-[30px] font-bold text-stone-900 leading-tight mt-1.5 tabular-nums">{{ $selesai }}</p>
                <p class="text-[12px] text-stone-500 mt-0.5">permintaan</p>
            </a>

            <a href="{{ route('pengadaan.index', ['status' => 'dibatalkan']) }}" class="bg-white rounded-xl border {{ $status === 'dibatalkan' ? 'border-[#5A4232]' : 'border-[#E7E3DC]' }} px-5 py-4 shadow-[0_1px_2px_rgba(28,25,23,0.03)] hover:border-stone-300 transition-colors">
                <p class="text-[13px] font-medium text-stone-700">Dibatalkan</p>
                <p class="text-[30px] font-bold text-stone-900 leading-tight mt-1.5 tabular-nums">{{ $dibatalkan }}</p>
                <p class="text-[12px] text-stone-500 mt-0.5">permintaan</p>
            </a>
        </div>

        <!-- 4 Filter Fields Toolbar -->
        <form method="GET" action="{{ route('pengadaan.index') }}" class="bg-white rounded-xl border border-[#E7E3DC] p-4 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-12 gap-3.5 items-end">
                <div class="xl:col-span-3">
                    <label for="pg-filter-search" class="block text-[12px] font-medium text-stone-600 mb-1">Cari Permintaan</label>
                    <input
                        id="pg-filter-search"
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari nomor, barang, atau merek..."
                        class="w-full rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] px-3 py-2 text-[13px] text-stone-800 placeholder:text-stone-400 focus:outline-none focus:border-[#5A4232]"
                    >
                </div>

                <div class="xl:col-span-2">
                    <label for="pg-filter-status" class="block text-[12px] font-medium text-stone-600 mb-1">Status</label>
                    <select id="pg-filter-status" name="status" onchange="this.form.submit()" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-800 focus:outline-none focus:border-[#5A4232] cursor-pointer">
                        <option value="">Semua Status</option>
                        <option value="dalam_pembelian" @selected(in_array($status, ['dalam_proses', 'dalam_pembelian'], true))>Dalam Proses</option>
                        <option value="selesai" @selected($status === 'selesai')>Selesai</option>
                        <option value="dibatalkan" @selected($status === 'dibatalkan')>Dibatalkan</option>
                    </select>
                </div>

                <div class="xl:col-span-3">
                    <label for="pg-filter-kategori" class="block text-[12px] font-medium text-stone-600 mb-1">Kategori</label>
                    <select id="pg-filter-kategori" name="kategori_id" onchange="this.form.submit()" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-800 focus:outline-none focus:border-[#5A4232] cursor-pointer">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id }}" @selected($kategoriId === $kat->id)>{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2 xl:col-span-4 flex flex-wrap sm:flex-nowrap items-end gap-2">
                    <div class="flex-1 min-w-0">
                        <label class="block text-[12px] font-medium text-stone-600 mb-1">Tanggal</label>
                        <div class="grid grid-cols-2 gap-1.5">
                            <input type="date" name="dari" value="{{ $dari }}" aria-label="Tanggal Dari" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-2.5 py-2 text-[12.5px] text-stone-800 focus:outline-none focus:border-[#5A4232]">
                            <input type="date" name="sampai" value="{{ $sampai }}" aria-label="Tanggal Sampai" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-2.5 py-2 text-[12.5px] text-stone-800 focus:outline-none focus:border-[#5A4232]">
                        </div>
                    </div>

                    <button type="submit" class="rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white px-3.5 py-2 text-xs font-semibold transition-colors cursor-pointer whitespace-nowrap">
                        Filter
                    </button>

                    @if($hasActiveFilter)
                        <a href="{{ route('pengadaan.index') }}" class="rounded-lg border border-[#DDD7CE] bg-[#FAF9F7] hover:bg-stone-100 px-3 py-2 text-xs font-semibold text-stone-600 whitespace-nowrap transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <!-- Main 2-Column Workspace -->
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-stretch">
            <!-- Left Column: Action Bar + Data Pengadaan Table -->
            <div class="xl:col-span-7 flex flex-col gap-3">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <h2 class="text-[14px] font-bold text-stone-900">Data Pengadaan</h2>
                        <span class="rounded-full bg-[#EFECE6] px-2.5 py-0.5 text-[11px] font-semibold text-stone-600 tabular-nums">
                            {{ $pengadaans->total() }} data
                        </span>
                    </div>

                    <button
                        type="button"
                        id="open-create-pg-modal"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white px-3.5 py-2 text-xs font-semibold shadow-xs transition-colors cursor-pointer shrink-0"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>Buat Pengadaan</span>
                    </button>
                </div>

                <div class="bg-white rounded-xl border border-[#E7E3DC] shadow-[0_1px_2px_rgba(28,25,23,0.03)] overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-[12.5px]">
                            <thead>
                                <tr class="border-b border-[#EFECE6] bg-[#FAF9F7] text-[11.5px] font-semibold text-stone-700">
                                    <th class="py-3 pl-3.5 pr-2 whitespace-nowrap">No. Permintaan</th>
                                    <th class="py-3 px-2 whitespace-nowrap">Tanggal</th>
                                    <th class="py-3 px-2">Pemohon</th>
                                    <th class="py-3 px-2">Kategori</th>
                                    <th class="py-3 pl-2 pr-3.5 text-center whitespace-nowrap">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F3F0EB]">
                                @forelse($pengadaans as $pg)
                                    @php
                                        $payload = $serializePengadaan($pg);
                                        $isRowSelected = $selectedPengadaan && $selectedPengadaan->id === $pg->id;
                                    @endphp
                                    <tr
                                        data-pengadaan-row
                                        data-pengadaan='@json($payload)'
                                        class="cursor-pointer transition-colors hover:bg-[#FAF6F1] {{ $isRowSelected ? 'bg-[#FAF6F1]' : '' }}"
                                    >
                                        <td class="py-2.5 pl-3.5 pr-2 font-mono text-[12px] font-medium text-stone-900 whitespace-nowrap">
                                            {{ $payload['nomor'] }}
                                        </td>
                                        <td class="py-2.5 px-2 text-stone-600 whitespace-nowrap">
                                            {{ $payload['tanggal_short'] }}
                                        </td>
                                        <td class="py-2.5 px-2 text-stone-800 leading-snug">
                                            {{ $payload['pemohon'] }}
                                        </td>
                                        <td class="py-2.5 px-2 text-stone-600 leading-snug">
                                            {{ $payload['kategori'] }}
                                        </td>
                                        <td class="py-2.5 pl-2 pr-3.5 text-center whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $payload['status_badge'] }}">
                                                {{ $payload['status_label'] }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-10 text-center text-stone-500">
                                            Belum ada data permintaan pengadaan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($pengadaans->hasPages())
                        @include('aset._history_pagination', ['paginator' => $pengadaans])
                    @endif
                </div>
            </div>

            <!-- Right Detail Card: Detail Permintaan Terpilih -->
            <div class="xl:col-span-5">
                <div class="h-full bg-white rounded-xl border border-[#E7E3DC] p-5 shadow-[0_1px_2px_rgba(28,25,23,0.03)] flex flex-col justify-between gap-3.5">
                    <div class="space-y-3.5">
                    <div class="pb-2.5 border-b border-[#EFECE6] flex items-center justify-between gap-2">
                        <h2 class="text-[15px] font-bold text-stone-900">Detail Permintaan Terpilih</h2>
                        @if($initialDetail)
                            <div class="flex items-center gap-2 shrink-0">
                                <span id="pg-detail-status-badge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $initialDetail['status_badge'] }}">
                                    {{ $initialDetail['status_label'] }}
                                </span>
                                <button
                                    type="button"
                                    id="open-edit-pg-modal"
                                    class="inline-flex items-center gap-1 rounded-lg border border-[#DDD7CE] bg-[#FAF9F7] hover:bg-[#EFECE6] text-stone-700 hover:text-stone-900 px-2.5 py-1 text-[11.5px] font-semibold transition-colors cursor-pointer"
                                    title="Edit data permintaan terpilih"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                    </svg>
                                    <span>Edit</span>
                                </button>
                            </div>
                        @endif
                    </div>

                    @if($initialDetail)
                        <!-- Metadata 2-Column Grid -->
                        <dl class="grid grid-cols-2 gap-x-4 gap-y-2.5 text-[12.5px]">
                            <div>
                                <dt class="text-[11px] font-medium text-stone-500">No. Permintaan</dt>
                                <dd id="pg-detail-nomor" class="font-mono text-xs font-semibold text-stone-900 mt-0.5">{{ $initialDetail['nomor'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-medium text-stone-500">Tanggal</dt>
                                <dd id="pg-detail-tanggal" class="font-medium text-stone-800 mt-0.5">{{ $initialDetail['tanggal'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-medium text-stone-500">Pemohon</dt>
                                <dd id="pg-detail-pemohon" class="font-medium text-stone-800 mt-0.5">{{ $initialDetail['pemohon'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-medium text-stone-500">Departemen</dt>
                                <dd id="pg-detail-departemen" class="font-medium text-stone-800 leading-snug mt-0.5">{{ $initialDetail['departemen'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-medium text-stone-500">Kategori</dt>
                                <dd id="pg-detail-kategori" class="font-medium text-stone-800 mt-0.5">{{ $initialDetail['kategori'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-medium text-stone-500">Prioritas</dt>
                                <dd id="pg-detail-prioritas" class="font-medium text-stone-800 mt-0.5">{{ $initialDetail['prioritas_label'] }}</dd>
                            </div>
                        </dl>

                        <!-- Item & Description Box -->
                        <div class="rounded-xl bg-[#FAF6F1] border border-[#EDE6DD] p-3 space-y-2.5">
                            <dl class="grid grid-cols-12 gap-2 items-start">
                                <div class="col-span-5 min-w-0">
                                    <dt class="text-[11px] font-medium text-stone-500">Nama Barang</dt>
                                    <dd id="pg-detail-barang" class="text-[13px] font-semibold text-stone-900 leading-snug mt-0.5">{{ $initialDetail['nama_barang'] }}</dd>
                                </div>
                                <div class="col-span-4 min-w-0">
                                    <dt class="text-[11px] font-medium text-stone-500">Merek</dt>
                                    <dd id="pg-detail-merek" class="text-[12.5px] font-medium text-stone-800 leading-snug mt-0.5">{{ $initialDetail['merek'] }}</dd>
                                </div>
                                <div class="col-span-3 text-right">
                                    <dt class="text-[11px] font-medium text-stone-500">Jumlah</dt>
                                    <dd id="pg-detail-jumlah" class="text-[12.5px] font-semibold text-stone-900 mt-0.5">{{ $initialDetail['jumlah_unit'] }}</dd>
                                </div>
                            </dl>

                            <div class="pt-2 border-t border-[#EAE1D6]">
                                <p class="text-[11px] font-medium text-stone-500">Deskripsi Kebutuhan</p>
                                <p id="pg-detail-deskripsi" class="text-[12.5px] text-stone-700 leading-relaxed mt-0.5">{{ $initialDetail['deskripsi'] }}</p>
                            </div>
                        </div>

                        <!-- Anggaran & Vendor -->
                        <dl class="grid grid-cols-2 gap-4 pt-1 border-t border-[#F3F0EB] text-[12.5px]">
                            <div class="pt-2">
                                <dt class="text-[11px] font-medium text-stone-500">Estimasi Anggaran</dt>
                                <dd id="pg-detail-estimasi" class="text-[14px] font-bold text-stone-900 tabular-nums mt-0.5">{{ $initialDetail['estimasi'] }}</dd>
                            </div>
                            <div class="pt-2 min-w-0">
                                <dt class="text-[11px] font-medium text-stone-500">Vendor</dt>
                                <dd id="pg-detail-vendor" class="font-medium text-stone-800 mt-0.5 truncate">{{ $initialDetail['vendor'] }}</dd>
                            </div>
                        </dl>

                    @else
                        <div class="py-12 text-center text-xs text-stone-500">
                            Pilih salah satu permintaan pengadaan untuk melihat rincian.
                        </div>
                    @endif
                    </div>

                    @if($initialDetail)
                        <!-- Quick Process Update -->
                        <form id="pg-detail-update-form" method="POST" action="{{ $initialDetail['update_url'] }}" class="pt-3 border-t border-[#EFECE6] space-y-2 text-xs">
                            @csrf
                            @method('PATCH')
                            <p class="font-bold uppercase tracking-wider text-[11px] text-stone-500">Proses Permintaan</p>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                <select id="pg-update-status" name="status_pengadaan" class="rounded-lg border border-[#DDD7CE] bg-white px-2 py-1.5 text-xs text-stone-800">
                                    @foreach([
                                        'dalam_pembelian' => 'Dalam Proses',
                                        'selesai' => 'Selesai',
                                        'dibatalkan' => 'Dibatalkan',
                                    ] as $stKey => $stText)
                                        <option value="{{ $stKey }}" @selected($initialDetail['status_key'] === $stKey)>{{ $stText }}</option>
                                    @endforeach
                                </select>

                                <select id="pg-update-prioritas" name="prioritas" class="rounded-lg border border-[#DDD7CE] bg-white px-2 py-1.5 text-xs text-stone-800">
                                    <option value="normal" @selected($initialDetail['prioritas_key'] === 'normal')>Normal</option>
                                    <option value="tinggi" @selected($initialDetail['prioritas_key'] === 'tinggi')>Tinggi</option>
                                    <option value="mendesak" @selected($initialDetail['prioritas_key'] === 'mendesak')>Mendesak</option>
                                </select>

                                <select id="pg-update-vendor" name="pemasok_id" class="rounded-lg border border-[#DDD7CE] bg-white px-2 py-1.5 text-xs text-stone-800">
                                    <option value="">Vendor (Opsional)</option>
                                    @foreach($pemasoks as $pm)
                                        <option value="{{ $pm->id }}" @selected($initialDetail['pemasok_id'] === (string) $pm->id)>{{ $pm->nama_pemasok }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="w-full rounded-lg bg-[#231E1C] hover:bg-[#38312E] text-white py-2 text-xs font-semibold transition-colors cursor-pointer">
                                Perbarui Status Permintaan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Buat / Edit Rencana Pengadaan -->
    <div id="create-pg-modal" class="{{ $shouldOpenFormModal ? '' : 'hidden' }} fixed inset-0 z-50 bg-black/50 backdrop-blur-[1px] flex items-center justify-center p-4">
        <div class="w-full max-w-lg bg-white rounded-2xl border border-[#E7E3DC] shadow-xl overflow-hidden max-h-[92vh] overflow-y-auto">
            <div class="px-5 py-4 bg-[#FAF9F7] border-b border-[#EFECE6] flex items-center justify-between">
                <div class="flex items-center gap-2 min-w-0">
                    <h3 id="pg-modal-title" class="text-sm font-bold text-stone-900 truncate">{{ $isEditOld ? 'Edit Data Pengadaan' : 'Buat Rencana Pengadaan' }}</h3>
                    <span id="pg-modal-nomor-badge" class="hidden rounded-md bg-[#EFECE6] px-2 py-0.5 font-mono text-[11px] font-semibold text-stone-700"></span>
                </div>
                <button type="button" id="close-create-pg-modal" class="px-2.5 py-1 rounded-lg text-xs font-semibold text-stone-500 hover:text-stone-900 hover:bg-stone-100 cursor-pointer">
                    Tutup &times;
                </button>
            </div>

            <form
                id="pg-form"
                method="POST"
                action="{{ $isEditOld ? route('pengadaan.update', $editingOldId) : route('pengadaan.store') }}"
                class="p-5 space-y-3.5 text-sm"
            >
                @csrf
                <input type="hidden" name="_method" id="pg-form-method" value="PUT" {{ $isEditOld ? '' : 'disabled' }}>
                <input type="hidden" name="_edit_pengadaan_id" id="pg-form-edit-id" value="{{ $editingOldId }}">

                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Judul / Deskripsi Kegiatan *</label>
                    <input id="pg-input-judul" type="text" name="judul_kegiatan" value="{{ old('judul_kegiatan') }}" required placeholder="Contoh: Pengadaan laptop untuk tim operasional IT" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Tanggal *</label>
                        <input id="pg-input-tanggal" type="date" name="tanggal_pengadaan" value="{{ old('tanggal_pengadaan', date('Y-m-d')) }}" required class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Status *</label>
                        <select id="pg-input-status" name="status_pengadaan" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                            <option value="dalam_pembelian" @selected(in_array(old('status_pengadaan', 'dalam_pembelian'), ['dalam_pembelian', 'dalam_proses'], true))>Dalam Proses</option>
                            <option value="selesai" @selected(old('status_pengadaan') === 'selesai')>Selesai</option>
                            <option value="dibatalkan" @selected(old('status_pengadaan') === 'dibatalkan')>Dibatalkan</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Kategori</label>
                        <select id="pg-input-kategori" name="kategori_id" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                            <option value="">Pilih kategori (opsional)</option>
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat->id }}" @selected(old('kategori_id') == $kat->id)>{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Prioritas</label>
                        <select id="pg-input-prioritas" name="prioritas" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                            <option value="normal" @selected(old('prioritas', 'normal') === 'normal')>Normal</option>
                            <option value="tinggi" @selected(old('prioritas') === 'tinggi')>Tinggi</option>
                            <option value="mendesak" @selected(old('prioritas') === 'mendesak')>Mendesak</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Vendor / Pemasok (Opsional)</label>
                    <select id="pg-input-pemasok" name="pemasok_id" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                        <option value="">Pilih vendor (opsional)</option>
                        @foreach($pemasoks as $pm)
                            <option value="{{ $pm->id }}" @selected(old('pemasok_id') == $pm->id)>{{ $pm->nama_pemasok }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Nama Barang *</label>
                        <input id="pg-input-nama-barang" type="text" name="nama_barang" value="{{ old('nama_barang') }}" required placeholder="Contoh: Laptop ThinkPad E14" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Merek</label>
                        <input id="pg-input-merek" type="text" name="merek" value="{{ old('merek') }}" placeholder="Contoh: Lenovo (opsional)" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Jumlah Unit *</label>
                        <input id="pg-input-jumlah" type="number" name="jumlah_unit" min="1" value="{{ old('jumlah_unit', 1) }}" required class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Est. Harga Satuan (Opsional)</label>
                        <input
                            id="pg-input-harga"
                            type="text"
                            name="estimasi_harga_satuan"
                            inputmode="numeric"
                            autocomplete="off"
                            value="{{ old('estimasi_harga_satuan', '') }}"
                            placeholder="Opsional (mis. 15.000.000)"
                            class="js-pg-rupiah w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] tabular-nums"
                        >
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Keterangan</label>
                    <textarea id="pg-input-keterangan" name="keterangan" rows="2" placeholder="Catatan tambahan (opsional)" class="w-full rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] px-3 py-2 text-[13px]">{{ old('keterangan') }}</textarea>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" id="cancel-create-pg-modal" class="rounded-lg border border-[#DDD7CE] bg-white px-4 py-2 text-xs font-semibold text-stone-700 cursor-pointer">Batal</button>
                    <button type="submit" id="pg-form-submit-btn" class="rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white px-4 py-2 text-xs font-semibold cursor-pointer">{{ $isEditOld ? 'Simpan Perubahan' : 'Simpan Pengadaan' }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            document.querySelectorAll('.js-pg-rupiah').forEach((input) => {
                input.addEventListener('input', function () {
                    const start = this.selectionStart ?? this.value.length;
                    const digitsBefore = this.value.slice(0, start).replace(/\D/g, '').length;
                    const digits = this.value.replace(/\D/g, '');
                    const formatted = digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                    this.value = formatted;

                    let seen = 0;
                    let nextPos = formatted.length;
                    for (let i = 0; i < formatted.length; i++) {
                        if (/\d/.test(formatted[i])) seen++;
                        if (seen >= digitsBefore) {
                            nextPos = digitsBefore === 0 ? 0 : i + 1;
                            break;
                        }
                    }
                    this.setSelectionRange(nextPos, nextPos);
                });
            });

            const modal = document.getElementById('create-pg-modal');
            const openBtn = document.getElementById('open-create-pg-modal');
            const openEditBtn = document.getElementById('open-edit-pg-modal');
            const closeBtn = document.getElementById('close-create-pg-modal');
            const cancelBtn = document.getElementById('cancel-create-pg-modal');

            const modalTitle = document.getElementById('pg-modal-title');
            const modalBadge = document.getElementById('pg-modal-nomor-badge');
            const pgForm = document.getElementById('pg-form');
            const methodInput = document.getElementById('pg-form-method');
            const editIdInput = document.getElementById('pg-form-edit-id');
            const submitBtn = document.getElementById('pg-form-submit-btn');

            const judulInput = document.getElementById('pg-input-judul');
            const tanggalInput = document.getElementById('pg-input-tanggal');
            const statusInput = document.getElementById('pg-input-status');
            const kategoriInput = document.getElementById('pg-input-kategori');
            const prioritasInput = document.getElementById('pg-input-prioritas');
            const pemasokInput = document.getElementById('pg-input-pemasok');
            const namaBarangInput = document.getElementById('pg-input-nama-barang');
            const merekInput = document.getElementById('pg-input-merek');
            const jumlahInput = document.getElementById('pg-input-jumlah');
            const hargaInput = document.getElementById('pg-input-harga');
            const keteranganInput = document.getElementById('pg-input-keterangan');

            const storeUrl = @json(route('pengadaan.store'));
            const defaultTanggal = @json(date('Y-m-d'));
            let activePengadaan = @json($initialDetail);

            openBtn?.addEventListener('click', () => {
                if (modalTitle) modalTitle.textContent = 'Buat Rencana Pengadaan';
                if (modalBadge) {
                    modalBadge.textContent = '';
                    modalBadge.classList.add('hidden');
                }
                if (pgForm) pgForm.action = storeUrl;
                if (methodInput) methodInput.disabled = true;
                if (editIdInput) editIdInput.value = '';
                if (submitBtn) submitBtn.textContent = 'Simpan Pengadaan';

                if (judulInput) judulInput.value = '';
                if (tanggalInput) tanggalInput.value = defaultTanggal;
                if (statusInput) statusInput.value = 'dalam_pembelian';
                if (kategoriInput) kategoriInput.value = '';
                if (prioritasInput) prioritasInput.value = 'normal';
                if (pemasokInput) pemasokInput.value = '';
                if (namaBarangInput) namaBarangInput.value = '';
                if (merekInput) merekInput.value = '';
                if (jumlahInput) jumlahInput.value = '1';
                if (hargaInput) hargaInput.value = '';
                if (keteranganInput) keteranganInput.value = '';

                modal?.classList.remove('hidden');
            });

            openEditBtn?.addEventListener('click', () => {
                if (!activePengadaan || !activePengadaan.update_data_url) return;

                if (modalTitle) modalTitle.textContent = 'Edit Data Pengadaan';
                if (modalBadge) {
                    modalBadge.textContent = activePengadaan.nomor || '';
                    modalBadge.classList.toggle('hidden', !activePengadaan.nomor);
                }
                if (pgForm) pgForm.action = activePengadaan.update_data_url;
                if (methodInput) {
                    methodInput.value = 'PUT';
                    methodInput.disabled = false;
                }
                if (editIdInput) editIdInput.value = activePengadaan.id || '';
                if (submitBtn) submitBtn.textContent = 'Simpan Perubahan';

                if (judulInput) judulInput.value = activePengadaan.judul_kegiatan || '';
                if (tanggalInput) tanggalInput.value = activePengadaan.tanggal_iso || defaultTanggal;
                if (statusInput) statusInput.value = activePengadaan.status_key || 'dalam_pembelian';
                if (kategoriInput) kategoriInput.value = activePengadaan.kategori_id || '';
                if (prioritasInput) prioritasInput.value = activePengadaan.prioritas_key || 'normal';
                if (pemasokInput) pemasokInput.value = activePengadaan.pemasok_id || '';
                if (namaBarangInput) namaBarangInput.value = activePengadaan.edit_nama_barang || '';
                if (merekInput) merekInput.value = activePengadaan.edit_merek || '';
                if (jumlahInput) jumlahInput.value = activePengadaan.edit_jumlah_unit || 1;
                if (hargaInput) hargaInput.value = activePengadaan.edit_harga_satuan || '';
                if (keteranganInput) keteranganInput.value = activePengadaan.keterangan || '';

                modal?.classList.remove('hidden');
            });

            const closeModal = () => modal?.classList.add('hidden');
            closeBtn?.addEventListener('click', closeModal);
            cancelBtn?.addEventListener('click', closeModal);
            modal?.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });

            const rows = document.querySelectorAll('[data-pengadaan-row]');
            if (!rows.length) return;

            const nomorEl = document.getElementById('pg-detail-nomor');
            const tanggalEl = document.getElementById('pg-detail-tanggal');
            const pemohonEl = document.getElementById('pg-detail-pemohon');
            const deptEl = document.getElementById('pg-detail-departemen');
            const katEl = document.getElementById('pg-detail-kategori');
            const barangEl = document.getElementById('pg-detail-barang');
            const merekEl = document.getElementById('pg-detail-merek');
            const jumlahEl = document.getElementById('pg-detail-jumlah');
            const statusBadgeEl = document.getElementById('pg-detail-status-badge');
            const prioritasEl = document.getElementById('pg-detail-prioritas');
            const deskEl = document.getElementById('pg-detail-deskripsi');
            const estEl = document.getElementById('pg-detail-estimasi');
            const vendorEl = document.getElementById('pg-detail-vendor');

            const updateForm = document.getElementById('pg-detail-update-form');
            const updateStatus = document.getElementById('pg-update-status');
            const updatePrioritas = document.getElementById('pg-update-prioritas');
            const updateVendor = document.getElementById('pg-update-vendor');

            rows.forEach((row) => {
                row.addEventListener('click', () => {
                    let data;
                    try {
                        data = JSON.parse(row.dataset.pengadaan || '{}');
                    } catch (_) {
                        return;
                    }

                    activePengadaan = data;

                    rows.forEach((el) => el.classList.remove('bg-[#FAF6F1]'));
                    row.classList.add('bg-[#FAF6F1]');

                    if (nomorEl) nomorEl.textContent = data.nomor || '-';
                    if (tanggalEl) tanggalEl.textContent = data.tanggal || '-';
                    if (pemohonEl) pemohonEl.textContent = data.pemohon || '-';
                    if (deptEl) deptEl.textContent = data.departemen || '-';
                    if (katEl) katEl.textContent = data.kategori || '-';
                    if (barangEl) barangEl.textContent = data.nama_barang || '-';
                    if (merekEl) merekEl.textContent = data.merek || '-';
                    if (jumlahEl) jumlahEl.textContent = data.jumlah_unit || '-';
                    if (statusBadgeEl) {
                        statusBadgeEl.textContent = data.status_label || '-';
                        statusBadgeEl.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium ${data.status_badge || ''}`;
                    }
                    if (prioritasEl) prioritasEl.textContent = data.prioritas_label || 'Normal';
                    if (deskEl) deskEl.textContent = data.deskripsi || '-';
                    if (estEl) estEl.textContent = data.estimasi || 'Rp 0';
                    if (vendorEl) vendorEl.textContent = data.vendor || '-';

                    if (updateForm && data.update_url) updateForm.action = data.update_url;
                    if (updateStatus && data.status_key) updateStatus.value = data.status_key;
                    if (updatePrioritas && data.prioritas_key) updatePrioritas.value = data.prioritas_key;
                    if (updateVendor) updateVendor.value = data.pemasok_id || '';
                });
            });
        })();
    </script>
@endpush

@extends('layouts.app')

@section('title', 'Lokasi Aset')

@section('content')
    @php
        $statusLabel = fn (?string $st): string => $st === 'nonaktif' ? 'Nonaktif' : 'Aktif';
        $statusBadge = fn (?string $st): string => $st === 'nonaktif'
            ? 'bg-stone-100 text-stone-600'
            : 'bg-[#EDF5E8] text-[#43722E]';

        $serializeLokasi = function (App\Models\LokasiAset $lok) use ($statusLabel, $statusBadge): array {
            $statusKey = $lok->status === 'nonaktif' ? 'nonaktif' : 'aktif';
            $deskripsi = trim((string) ($lok->keterangan ?? ''));
            if ($deskripsi === '' && filled($lok->gedung_lantai)) {
                $deskripsi = (string) $lok->gedung_lantai;
            }

            return [
                'id' => $lok->id,
                'kode_lokasi' => $lok->kode_lokasi ?: '-',
                'kode_raw' => $lok->kode_lokasi ?? '',
                'nama_lokasi' => $lok->nama_lokasi,
                'gedung_lantai' => $lok->gedung_lantai ?? '',
                'deskripsi' => $deskripsi !== '' ? $deskripsi : '-',
                'deskripsi_raw' => $lok->keterangan ?? '',
                'jumlah_aset' => (int) $lok->asets_count,
                'status_key' => $statusKey,
                'status_label' => $statusLabel($statusKey),
                'status_badge' => $statusBadge($statusKey),
                'update_url' => route('lokasi.update', $lok),
            ];
        };

        $initialDetail = $selectedLokasi ? $serializeLokasi($selectedLokasi) : null;
        $hasActiveFilter = $search !== '' || $status !== '';
        $nextSortDir = $sortDir === 'asc' ? 'desc' : 'asc';
        $editingOldId = old('_edit_lokasi_id');
        $isEditOld = filled($editingOldId);
    @endphp

    <div class="max-w-[1440px] mx-auto space-y-5">
        @if($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-900 space-y-1">
                @foreach($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
            <!-- Left Main Column -->
            <div class="xl:col-span-8 space-y-4">
                <!-- Header Row (Tanpa tombol Tambah Lokasi di atas sesuai permintaan) -->
                <div>
                    <h1 class="text-2xl sm:text-[30px] font-bold tracking-tight text-stone-900 leading-tight">Lokasi Aset</h1>
                    <p class="text-[13.5px] text-stone-500 mt-0.5">
                        Kelola data lokasi penempatan aset di lingkungan kantor.
                    </p>
                </div>

                <!-- 4 KPI Summary Cards -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
                    <div class="bg-white rounded-xl border border-[#E7E3DC] px-4 py-3.5 flex items-center justify-between gap-3 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                        <div class="min-w-0">
                            <p class="text-[12px] font-medium text-stone-600">Total Lokasi</p>
                            <p class="text-[24px] font-bold text-stone-900 leading-tight mt-1 tabular-nums">{{ $totalLokasi }}</p>
                        </div>
                        <span class="text-[#C7B39B] shrink-0">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                        </span>
                    </div>

                    <div class="bg-white rounded-xl border border-[#E7E3DC] px-4 py-3.5 flex items-center justify-between gap-3 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                        <div class="min-w-0">
                            <p class="text-[12px] font-medium text-stone-600">Total Aset</p>
                            <p class="text-[24px] font-bold text-stone-900 leading-tight mt-1 tabular-nums">{{ $totalAset }}</p>
                        </div>
                        <span class="text-[#C7B39B] shrink-0">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.429 9.75 2.25 12l4.179 2.25m0-4.5 5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0 4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0-5.571 3-5.571-3" />
                            </svg>
                        </span>
                    </div>

                    <div class="bg-white rounded-xl border border-[#E7E3DC] px-4 py-3.5 flex items-center justify-between gap-3 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                        <div class="min-w-0">
                            <p class="text-[12px] font-medium text-stone-600">Lokasi Aktif</p>
                            <p class="text-[24px] font-bold text-stone-900 leading-tight mt-1 tabular-nums">{{ $lokasiAktif }}</p>
                        </div>
                        <span class="text-[#C7B39B] shrink-0">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </span>
                    </div>

                    <div class="bg-white rounded-xl border border-[#E7E3DC] px-4 py-3.5 flex items-center justify-between gap-3 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                        <div class="min-w-0">
                            <p class="text-[12px] font-medium text-stone-600">Lokasi Nonaktif</p>
                            <p class="text-[24px] font-bold text-stone-900 leading-tight mt-1 tabular-nums">{{ $lokasiNonaktif }}</p>
                        </div>
                        <span class="text-[#C7B39B] shrink-0">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636" />
                            </svg>
                        </span>
                    </div>
                </div>

                <!-- Filter Bar -->
                <form method="GET" action="{{ route('lokasi.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    <input type="hidden" name="dir" value="{{ $sortDir }}">

                    <div class="relative {{ $hasActiveFilter ? 'sm:col-span-6' : 'sm:col-span-7' }} min-w-0">
                        <svg class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Cari lokasi berdasarkan nama atau kode..."
                            class="w-full rounded-xl border border-[#DDD7CE] bg-white pl-10 pr-3.5 py-2.5 text-[13px] text-stone-800 placeholder:text-stone-400 shadow-[0_1px_2px_rgba(28,25,23,0.02)] focus:outline-none focus:border-[#5A4232]"
                        >
                    </div>

                    <div class="{{ $hasActiveFilter ? 'sm:col-span-4' : 'sm:col-span-5' }} flex items-center gap-2">
                        <select name="status" onchange="this.form.submit()" class="w-full rounded-xl border border-[#DDD7CE] bg-white px-3.5 py-2.5 text-[13px] text-stone-700 shadow-[0_1px_2px_rgba(28,25,23,0.02)] focus:outline-none focus:border-[#5A4232] cursor-pointer">
                            <option value="">Semua Status</option>
                            <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                            <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
                        </select>

                        <button type="submit" class="rounded-xl bg-[#5A4232] hover:bg-[#493427] text-white px-3.5 py-2.5 text-xs font-semibold transition-colors cursor-pointer whitespace-nowrap shrink-0">
                            Filter
                        </button>
                    </div>

                    @if($hasActiveFilter)
                        <div class="sm:col-span-2">
                            <a href="{{ route('lokasi.index') }}" class="w-full inline-flex items-center justify-center rounded-xl border border-[#DDD7CE] bg-white hover:bg-stone-50 px-3 py-2.5 text-xs font-semibold text-stone-600 whitespace-nowrap">
                                Reset
                            </a>
                        </div>
                    @endif
                </form>

                <!-- Data Table Card -->
                <div class="bg-white rounded-xl border border-[#E7E3DC] shadow-[0_1px_2px_rgba(28,25,23,0.03)] overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-[12.5px]">
                            <thead>
                                <tr class="border-b border-[#EFECE6] bg-[#FAF9F7] text-[12px] font-semibold text-stone-700">
                                    <th class="py-3.5 pl-4 pr-2.5 whitespace-nowrap">
                                        <a href="{{ route('lokasi.index', ['search' => $search, 'status' => $status, 'dir' => $nextSortDir]) }}" class="inline-flex items-center gap-1 hover:text-stone-900">
                                            <span>Kode Lokasi</span>
                                            <span class="text-[11px] text-stone-400">{{ $sortDir === 'asc' ? '↑' : '↓' }}</span>
                                        </a>
                                    </th>
                                    <th class="py-3.5 px-2.5">Nama Lokasi</th>
                                    <th class="py-3.5 px-2.5">Deskripsi</th>
                                    <th class="py-3.5 px-2 text-center whitespace-nowrap">Jumlah Aset</th>
                                    <th class="py-3.5 px-2 text-center">Status</th>
                                    <th class="py-3.5 pl-2 pr-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F3F0EB]">
                                @forelse($lokasis as $lok)
                                    @php
                                        $payload = $serializeLokasi($lok);
                                        $isRowSelected = $selectedLokasi && $selectedLokasi->id === $lok->id;
                                    @endphp
                                    <tr
                                        data-lokasi-row
                                        data-lokasi='@json($payload)'
                                        class="cursor-pointer transition-colors hover:bg-[#FAF6F1] {{ $isRowSelected ? 'bg-[#FAF6F1]' : '' }}"
                                    >
                                        <td class="py-3 pl-4 pr-2.5 font-mono text-[12px] font-semibold text-stone-900 whitespace-nowrap">
                                            {{ $payload['kode_lokasi'] }}
                                        </td>
                                        <td class="py-3 px-2.5 font-medium text-stone-900 leading-snug">
                                            {{ $payload['nama_lokasi'] }}
                                        </td>
                                        <td class="py-3 px-2.5 text-stone-600 leading-snug">
                                            {{ $payload['deskripsi'] }}
                                        </td>
                                        <td class="py-3 px-2 text-center font-medium text-stone-800 tabular-nums whitespace-nowrap">
                                            {{ $payload['jumlah_aset'] }}
                                        </td>
                                        <td class="py-3 px-2 text-center whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $payload['status_badge'] }}">
                                                {{ $payload['status_label'] }}
                                            </span>
                                        </td>
                                        <td class="py-3 pl-2 pr-4 whitespace-nowrap">
                                            <div class="flex items-center justify-center gap-1">
                                                <button
                                                    type="button"
                                                    data-lok-view
                                                    title="Lihat Detail"
                                                    aria-label="Lihat Detail"
                                                    class="w-6 h-6 rounded-md border border-[#E5E1DA] bg-white hover:bg-stone-50 flex items-center justify-center text-stone-600 transition-colors cursor-pointer"
                                                >
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                    </svg>
                                                </button>

                                                <button
                                                    type="button"
                                                    data-lok-edit
                                                    title="Edit Lokasi"
                                                    aria-label="Edit Lokasi"
                                                    class="w-6 h-6 rounded-md border border-[#E5E1DA] bg-white hover:bg-amber-50 hover:border-amber-200 flex items-center justify-center text-stone-600 hover:text-amber-700 transition-colors cursor-pointer"
                                                >
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                    </svg>
                                                </button>

                                                <form method="POST" action="{{ route('lokasi.destroy', $lok) }}" onsubmit="return confirm('Hapus lokasi {{ $lok->nama_lokasi }}?')" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        title="Hapus Lokasi"
                                                        aria-label="Hapus Lokasi"
                                                        class="w-6 h-6 rounded-md border border-[#F0D6D2] bg-white hover:bg-red-50 flex items-center justify-center text-[#C44D3B] transition-colors cursor-pointer"
                                                    >
                                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-10 text-center text-stone-500">
                                            Belum ada data lokasi aset.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @include('aset._history_pagination', ['paginator' => $lokasis])
                </div>
            </div>

            <!-- Right Sidebar Column: Detail Lokasi & Tambah Lokasi Baru -->
            <div class="xl:col-span-4 space-y-4 xl:sticky xl:top-[80px]">
                <!-- Card 1: Detail Lokasi -->
                <div class="bg-white rounded-xl border border-[#E7E3DC] p-5 shadow-[0_1px_2px_rgba(28,25,23,0.03)] space-y-3">
                    <div class="flex items-center gap-2 pb-2.5 border-b border-[#EFECE6]">
                        <svg class="w-4 h-4 text-[#5A4232] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                        </svg>
                        <h2 class="text-[15px] font-bold text-stone-900">Detail Lokasi</h2>
                    </div>

                    @if($initialDetail)
                        <dl class="space-y-2.5 text-[13px]">
                            <div class="grid grid-cols-12 gap-2 items-start">
                                <dt class="col-span-5 text-stone-500 whitespace-nowrap">Kode Lokasi</dt>
                                <dd class="col-span-7 flex items-start gap-1.5 min-w-0 font-mono text-xs font-semibold text-stone-900">
                                    <span class="text-stone-400 font-sans">:</span>
                                    <span id="lok-detail-kode">{{ $initialDetail['kode_lokasi'] }}</span>
                                </dd>
                            </div>
                            <div class="grid grid-cols-12 gap-2 items-start">
                                <dt class="col-span-5 text-stone-500 whitespace-nowrap">Nama Lokasi</dt>
                                <dd class="col-span-7 flex items-start gap-1.5 min-w-0 font-medium text-stone-900 leading-snug">
                                    <span class="text-stone-400 font-normal">:</span>
                                    <span id="lok-detail-nama">{{ $initialDetail['nama_lokasi'] }}</span>
                                </dd>
                            </div>
                            <div class="grid grid-cols-12 gap-2 items-start">
                                <dt class="col-span-5 text-stone-500 whitespace-nowrap">Deskripsi</dt>
                                <dd class="col-span-7 flex items-start gap-1.5 min-w-0 text-stone-700 leading-snug">
                                    <span class="text-stone-400">:</span>
                                    <span id="lok-detail-deskripsi">{{ $initialDetail['deskripsi'] }}</span>
                                </dd>
                            </div>
                            <div class="grid grid-cols-12 gap-2 items-center">
                                <dt class="col-span-5 text-stone-500 whitespace-nowrap">Jumlah Aset</dt>
                                <dd class="col-span-7 flex items-center gap-1.5 min-w-0 font-semibold text-stone-900 tabular-nums">
                                    <span class="text-stone-400 font-normal">:</span>
                                    <span id="lok-detail-jumlah">{{ $initialDetail['jumlah_aset'] }}</span>
                                </dd>
                            </div>
                            <div class="grid grid-cols-12 gap-2 items-center">
                                <dt class="col-span-5 text-stone-500 whitespace-nowrap">Status</dt>
                                <dd class="col-span-7 flex items-center gap-1.5 min-w-0">
                                    <span class="text-stone-400">:</span>
                                    <span id="lok-detail-status-badge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $initialDetail['status_badge'] }}">
                                        {{ $initialDetail['status_label'] }}
                                    </span>
                                </dd>
                            </div>
                        </dl>
                    @else
                        <div class="py-8 text-center text-xs text-stone-500">
                            Pilih lokasi pada tabel untuk melihat detail.
                        </div>
                    @endif
                </div>

                <!-- Card 2: Tambah Lokasi Baru -->
                <form method="POST" action="{{ route('lokasi.store') }}" class="bg-white rounded-xl border border-[#E7E3DC] p-5 shadow-[0_1px_2px_rgba(28,25,23,0.03)] space-y-3">
                    @csrf
                    <div class="flex items-center gap-2 pb-2 border-b border-[#EFECE6]">
                        <svg class="w-4 h-4 text-[#5A4232] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <h2 class="text-[15px] font-bold text-stone-900">Tambah Lokasi Baru</h2>
                    </div>

                    <div>
                        <label for="lok-create-kode" class="block text-xs font-medium text-stone-600 mb-1">Kode Lokasi</label>
                        <input
                            id="lok-create-kode"
                            type="text"
                            name="kode_lokasi"
                            maxlength="20"
                            value="{{ $isEditOld ? '' : old('kode_lokasi') }}"
                            placeholder="Masukkan kode lokasi (contoh: {{ $nextKodeLokasi }})"
                            class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-800 placeholder:text-stone-400 uppercase font-mono focus:outline-none focus:border-[#5A4232]"
                        >
                    </div>

                    <div>
                        <label for="lok-create-nama" class="block text-xs font-medium text-stone-600 mb-1">Nama Lokasi *</label>
                        <input
                            id="lok-create-nama"
                            type="text"
                            name="nama_lokasi"
                            value="{{ $isEditOld ? '' : old('nama_lokasi') }}"
                            required
                            placeholder="Masukkan nama lokasi"
                            class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-800 placeholder:text-stone-400 focus:outline-none focus:border-[#5A4232]"
                        >
                    </div>

                    <div>
                        <label for="lok-create-deskripsi" class="block text-xs font-medium text-stone-600 mb-1">Deskripsi</label>
                        <textarea
                            id="lok-create-deskripsi"
                            name="keterangan"
                            rows="2"
                            placeholder="Masukkan deskripsi lokasi"
                            class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-800 placeholder:text-stone-400 focus:outline-none focus:border-[#5A4232]"
                        >{{ $isEditOld ? '' : old('keterangan') }}</textarea>
                    </div>

                    <div>
                        <label for="lok-create-status" class="block text-xs font-medium text-stone-600 mb-1">Status</label>
                        <select
                            id="lok-create-status"
                            name="status"
                            class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-800 focus:outline-none focus:border-[#5A4232] cursor-pointer"
                        >
                            @php $createStatus = $isEditOld ? 'aktif' : old('status', 'aktif'); @endphp
                            <option value="aktif" @selected($createStatus === 'aktif')>Aktif</option>
                            <option value="nonaktif" @selected($createStatus === 'nonaktif')>Nonaktif</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white py-2.5 text-xs font-semibold transition-colors cursor-pointer">
                        Simpan Lokasi
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Edit Lokasi Aset -->
    <div id="lok-edit-modal" class="{{ $isEditOld ? '' : 'hidden' }} fixed inset-0 z-50 bg-black/50 backdrop-blur-[1px] flex items-center justify-center p-4">
        <div class="w-full max-w-md bg-white rounded-2xl border border-[#E7E3DC] shadow-xl overflow-hidden">
            <div class="px-5 py-4 bg-[#FAF9F7] border-b border-[#EFECE6] flex items-center justify-between">
                <h3 class="text-sm font-bold text-stone-900">Edit Lokasi Aset</h3>
                <button type="button" id="close-lok-edit-modal" class="px-2.5 py-1 rounded-lg text-xs font-semibold text-stone-500 hover:text-stone-900 hover:bg-stone-100 cursor-pointer">
                    Tutup &times;
                </button>
            </div>

            <form
                id="lok-edit-form"
                method="POST"
                action="{{ $isEditOld ? route('lokasi.update', $editingOldId) : '#' }}"
                class="p-5 space-y-3.5 text-sm"
            >
                @csrf
                @method('PUT')
                <input type="hidden" id="lok-edit-id" name="_edit_lokasi_id" value="{{ $editingOldId }}">

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="lok-edit-kode" class="block text-xs font-semibold text-stone-600 mb-1">Kode Lokasi</label>
                        <input id="lok-edit-kode" type="text" name="kode_lokasi" maxlength="20" value="{{ $isEditOld ? old('kode_lokasi') : '' }}" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] uppercase font-mono">
                    </div>

                    <div>
                        <label for="lok-edit-status" class="block text-xs font-semibold text-stone-600 mb-1">Status</label>
                        <select id="lok-edit-status" name="status" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                            <option value="aktif" @selected($isEditOld && old('status') === 'aktif')>Aktif</option>
                            <option value="nonaktif" @selected($isEditOld && old('status') === 'nonaktif')>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="lok-edit-nama" class="block text-xs font-semibold text-stone-600 mb-1">Nama Lokasi *</label>
                    <input id="lok-edit-nama" type="text" name="nama_lokasi" value="{{ $isEditOld ? old('nama_lokasi') : '' }}" required class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                </div>

                <div>
                    <label for="lok-edit-gedung" class="block text-xs font-semibold text-stone-600 mb-1">Gedung / Lantai (Opsional)</label>
                    <input id="lok-edit-gedung" type="text" name="gedung_lantai" value="{{ $isEditOld ? old('gedung_lantai') : '' }}" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                </div>

                <div>
                    <label for="lok-edit-deskripsi" class="block text-xs font-semibold text-stone-600 mb-1">Deskripsi</label>
                    <textarea id="lok-edit-deskripsi" name="keterangan" rows="3" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">{{ $isEditOld ? old('keterangan') : '' }}</textarea>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2 border-t border-[#EFECE6]">
                    <button type="button" id="cancel-lok-edit-modal" class="rounded-lg border border-[#DDD7CE] bg-white px-4 py-2 text-xs font-semibold text-stone-700 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white px-4 py-2 text-xs font-semibold cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const detailKode = document.getElementById('lok-detail-kode');
            const detailNama = document.getElementById('lok-detail-nama');
            const detailDesk = document.getElementById('lok-detail-deskripsi');
            const detailJumlah = document.getElementById('lok-detail-jumlah');
            const detailBadge = document.getElementById('lok-detail-status-badge');

            const editModal = document.getElementById('lok-edit-modal');
            const editForm = document.getElementById('lok-edit-form');
            const editIdInput = document.getElementById('lok-edit-id');
            const editKodeInput = document.getElementById('lok-edit-kode');
            const editNamaInput = document.getElementById('lok-edit-nama');
            const editGedungInput = document.getElementById('lok-edit-gedung');
            const editDeskInput = document.getElementById('lok-edit-deskripsi');
            const editStatusInput = document.getElementById('lok-edit-status');

            const closeEditModal = () => editModal?.classList.add('hidden');
            document.getElementById('close-lok-edit-modal')?.addEventListener('click', closeEditModal);
            document.getElementById('cancel-lok-edit-modal')?.addEventListener('click', closeEditModal);
            editModal?.addEventListener('click', (e) => {
                if (e.target === editModal) closeEditModal();
            });

            const rows = document.querySelectorAll('[data-lokasi-row]');
            rows.forEach((row) => {
                row.addEventListener('click', (e) => {
                    if (e.target.closest('form') || e.target.closest('button[type="submit"]')) return;

                    let data;
                    try {
                        data = JSON.parse(row.dataset.lokasi || '{}');
                    } catch (_) {
                        return;
                    }

                    rows.forEach((el) => el.classList.remove('bg-[#FAF6F1]'));
                    row.classList.add('bg-[#FAF6F1]');

                    if (detailKode) detailKode.textContent = data.kode_lokasi || '-';
                    if (detailNama) detailNama.textContent = data.nama_lokasi || '-';
                    if (detailDesk) detailDesk.textContent = data.deskripsi || '-';
                    if (detailJumlah) detailJumlah.textContent = data.jumlah_aset ?? 0;
                    if (detailBadge) {
                        detailBadge.textContent = data.status_label || 'Aktif';
                        detailBadge.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium ${data.status_badge || ''}`;
                    }

                    if (e.target.closest('[data-lok-edit]')) {
                        if (editForm && data.update_url) editForm.action = data.update_url;
                        if (editIdInput) editIdInput.value = data.id || '';
                        if (editKodeInput) editKodeInput.value = data.kode_raw || '';
                        if (editNamaInput) editNamaInput.value = data.nama_lokasi || '';
                        if (editGedungInput) editGedungInput.value = data.gedung_lantai || '';
                        if (editDeskInput) editDeskInput.value = data.deskripsi_raw || '';
                        if (editStatusInput) editStatusInput.value = data.status_key || 'aktif';
                        editModal?.classList.remove('hidden');
                    }
                });
            });
        })();
    </script>
@endpush

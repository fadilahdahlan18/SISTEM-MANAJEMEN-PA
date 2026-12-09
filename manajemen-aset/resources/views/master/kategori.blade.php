@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
    @php
        $statusLabel = fn (?string $st): string => $st === 'nonaktif' ? 'Nonaktif' : 'Aktif';
        $statusBadge = fn (?string $st): string => $st === 'nonaktif'
            ? 'bg-stone-100 text-stone-600'
            : 'bg-[#EDF5E8] text-[#43722E]';

        $serializeKategori = function (App\Models\KategoriAset $kat) use ($statusLabel, $statusBadge): array {
            $statusKey = $kat->status === 'nonaktif' ? 'nonaktif' : 'aktif';

            return [
                'id' => $kat->id,
                'nama_kategori' => $kat->nama_kategori,
                'kode_kategori' => $kat->kode_kategori,
                'deskripsi' => $kat->deskripsi ?: '-',
                'deskripsi_raw' => $kat->deskripsi ?? '',
                'jumlah_aset' => (int) $kat->asets_count,
                'status_key' => $statusKey,
                'status_label' => $statusLabel($statusKey),
                'status_badge' => $statusBadge($statusKey),
                'dibuat_pada' => $kat->created_at ? $kat->created_at->locale('id')->translatedFormat('d M Y') : '-',
                'update_url' => route('kategori.update', $kat),
            ];
        };

        $initialDetail = $selectedKategori ? $serializeKategori($selectedKategori) : null;
        $hasActiveFilter = $search !== '' || $status !== '';
        $editingOldId = old('_edit_kategori_id');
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
                <!-- Header Row -->
                <div>
                    <h1 class="text-2xl sm:text-[30px] font-bold tracking-tight text-stone-900 leading-tight">Kategori</h1>
                    <p class="text-[13.5px] text-stone-500 mt-0.5">
                        Kelola kategori aset untuk pengelompokan dan pelaporan yang terstruktur.
                    </p>
                </div>

                <!-- 4 KPI Summary Cards -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
                    <div class="bg-white rounded-xl border border-[#E7E3DC] px-4 py-3.5 flex items-center justify-between gap-3 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                        <div class="min-w-0">
                            <p class="text-[12px] font-medium text-stone-600">Total Kategori</p>
                            <p class="text-[24px] font-bold text-stone-900 leading-tight mt-1 tabular-nums">{{ $totalKategori }}</p>
                        </div>
                        <span class="text-[#C7B39B] shrink-0">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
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
                            <p class="text-[12px] font-medium text-stone-600">Kategori Aktif</p>
                            <p class="text-[24px] font-bold text-stone-900 leading-tight mt-1 tabular-nums">{{ $kategoriAktif }}</p>
                        </div>
                        <span class="text-[#C7B39B] shrink-0">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </span>
                    </div>

                    <div class="bg-white rounded-xl border border-[#E7E3DC] px-4 py-3.5 flex items-center justify-between gap-3 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                        <div class="min-w-0">
                            <p class="text-[12px] font-medium text-stone-600">Kategori Nonaktif</p>
                            <p class="text-[24px] font-bold text-stone-900 leading-tight mt-1 tabular-nums">{{ $kategoriNonaktif }}</p>
                        </div>
                        <span class="text-[#C7B39B] shrink-0">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636" />
                            </svg>
                        </span>
                    </div>
                </div>

                <!-- Filter Bar -->
                <form method="GET" action="{{ route('kategori.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    <div class="relative {{ $hasActiveFilter ? 'sm:col-span-6' : 'sm:col-span-7' }} min-w-0">
                        <svg class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Cari kategori..."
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
                            <a href="{{ route('kategori.index') }}" class="w-full inline-flex items-center justify-center rounded-xl border border-[#DDD7CE] bg-white hover:bg-stone-50 px-3 py-2.5 text-xs font-semibold text-stone-600 whitespace-nowrap">
                                Reset
                            </a>
                        </div>
                    @endif
                </form>

                <!-- Data Table Card -->
                <div class="bg-white rounded-xl border border-[#E7E3DC] shadow-[0_1px_2px_rgba(28,25,23,0.03)] overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-[13px]">
                            <thead>
                                <tr class="border-b border-[#EFECE6] bg-[#FAF9F7] text-[12px] font-semibold text-stone-700">
                                    <th class="py-3.5 pl-5 pr-3">Nama Kategori &uarr;</th>
                                    <th class="py-3.5 px-3">Deskripsi</th>
                                    <th class="py-3.5 px-3 text-center whitespace-nowrap">Jumlah Aset</th>
                                    <th class="py-3.5 px-3 text-center">Status</th>
                                    <th class="py-3.5 pl-3 pr-5 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F3F0EB]">
                                @forelse($kategoris as $kat)
                                    @php
                                        $payload = $serializeKategori($kat);
                                        $isRowSelected = $selectedKategori && $selectedKategori->id === $kat->id;
                                    @endphp
                                    <tr
                                        data-kategori-row
                                        data-kategori='@json($payload)'
                                        class="cursor-pointer transition-colors hover:bg-[#FAF6F1] {{ $isRowSelected ? 'bg-[#FAF6F1]' : '' }}"
                                    >
                                        <td class="py-3.5 pl-5 pr-3 font-medium text-stone-900">
                                            <div>{{ $payload['nama_kategori'] }}</div>
                                            <span class="font-mono text-[11px] text-stone-400">{{ $payload['kode_kategori'] }}</span>
                                        </td>
                                        <td class="py-3.5 px-3 text-stone-600 leading-snug">
                                            {{ $payload['deskripsi'] }}
                                        </td>
                                        <td class="py-3.5 px-3 text-center font-medium text-stone-800 tabular-nums whitespace-nowrap">
                                            {{ $payload['jumlah_aset'] }}
                                        </td>
                                        <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11.5px] font-medium {{ $payload['status_badge'] }}">
                                                {{ $payload['status_label'] }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 pl-3 pr-5 whitespace-nowrap">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <button
                                                    type="button"
                                                    data-kt-edit
                                                    title="Edit Kategori"
                                                    aria-label="Edit Kategori"
                                                    class="w-7 h-7 rounded-md border border-[#E5E1DA] bg-white hover:bg-amber-50 hover:border-amber-200 flex items-center justify-center text-stone-600 hover:text-amber-700 transition-colors cursor-pointer"
                                                >
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                    </svg>
                                                </button>

                                                <form method="POST" action="{{ route('kategori.destroy', $kat) }}" onsubmit="return confirm('Hapus kategori {{ $kat->nama_kategori }}?')" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        title="Hapus Kategori"
                                                        aria-label="Hapus Kategori"
                                                        class="w-7 h-7 rounded-md border border-[#F0D6D2] bg-white hover:bg-red-50 flex items-center justify-center text-[#C44D3B] transition-colors cursor-pointer"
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
                                        <td colspan="5" class="py-10 text-center text-stone-500">
                                            Belum ada data kategori aset.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($kategoris->hasPages())
                        @include('aset._history_pagination', ['paginator' => $kategoris])
                    @endif
                </div>
            </div>

            <!-- Right Sidebar Column: Detail Kategori & Tambah Kategori Baru -->
            <div class="xl:col-span-4 space-y-4 xl:sticky xl:top-[80px]">
                <!-- Card 1: Detail Kategori -->
                <div class="bg-white rounded-xl border border-[#E7E3DC] p-5 shadow-[0_1px_2px_rgba(28,25,23,0.03)] space-y-3">
                    <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-[#EFECE6]">
                        <h2 class="text-[16px] font-bold text-stone-900">Detail Kategori</h2>
                        @if($initialDetail)
                            <span id="kt-detail-kode" class="font-mono text-[11px] font-semibold px-2 py-0.5 rounded-md bg-[#FAF6F1] border border-[#EDE6DD] text-stone-700">
                                {{ $initialDetail['kode_kategori'] }}
                            </span>
                        @endif
                    </div>

                    @if($initialDetail)
                        <dl class="divide-y divide-[#F3F0EB] text-[13px]">
                            <div class="py-2.5">
                                <dt class="text-[12px] text-stone-500">Nama Kategori</dt>
                                <dd id="kt-detail-nama" class="font-semibold text-stone-900 mt-0.5">{{ $initialDetail['nama_kategori'] }}</dd>
                            </div>
                            <div class="py-2.5">
                                <dt class="text-[12px] text-stone-500">Deskripsi</dt>
                                <dd id="kt-detail-deskripsi" class="text-stone-700 mt-0.5 leading-relaxed">{{ $initialDetail['deskripsi'] }}</dd>
                            </div>
                            <div class="py-2.5">
                                <dt class="text-[12px] text-stone-500">Jumlah Aset</dt>
                                <dd id="kt-detail-jumlah" class="font-semibold text-stone-900 mt-0.5 tabular-nums">{{ $initialDetail['jumlah_aset'] }}</dd>
                            </div>
                            <div class="py-2.5">
                                <dt class="text-[12px] text-stone-500 mb-1">Status</dt>
                                <dd>
                                    <span id="kt-detail-status-badge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11.5px] font-medium {{ $initialDetail['status_badge'] }}">
                                        {{ $initialDetail['status_label'] }}
                                    </span>
                                </dd>
                            </div>
                            <div class="pt-2.5">
                                <dt class="text-[12px] text-stone-500">Dibuat Pada</dt>
                                <dd id="kt-detail-created" class="font-medium text-stone-800 mt-0.5">{{ $initialDetail['dibuat_pada'] }}</dd>
                            </div>
                        </dl>
                    @else
                        <div class="py-8 text-center text-xs text-stone-500">
                            Pilih kategori pada tabel untuk melihat detail.
                        </div>
                    @endif
                </div>

                <!-- Card 2: Tambah Kategori Baru -->
                <form method="POST" action="{{ route('kategori.store') }}" class="bg-white rounded-xl border border-[#E7E3DC] p-5 shadow-[0_1px_2px_rgba(28,25,23,0.03)] space-y-3.5">
                    @csrf
                    <h2 class="text-[16px] font-bold text-stone-900 pb-2 border-b border-[#EFECE6]">Tambah Kategori Baru</h2>

                    <div>
                        <label for="kt-create-nama" class="block text-xs font-medium text-stone-600 mb-1">Nama Kategori *</label>
                        <input
                            id="kt-create-nama"
                            type="text"
                            name="nama_kategori"
                            value="{{ $isEditOld ? '' : old('nama_kategori') }}"
                            required
                            placeholder="Masukkan nama kategori"
                            class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-800 placeholder:text-stone-400 focus:outline-none focus:border-[#5A4232]"
                        >
                    </div>

                    <div>
                        <label for="kt-create-deskripsi" class="block text-xs font-medium text-stone-600 mb-1">Deskripsi</label>
                        <textarea
                            id="kt-create-deskripsi"
                            name="deskripsi"
                            rows="3"
                            placeholder="Masukkan deskripsi kategori"
                            class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-800 placeholder:text-stone-400 focus:outline-none focus:border-[#5A4232]"
                        >{{ $isEditOld ? '' : old('deskripsi') }}</textarea>
                    </div>

                    <div>
                        <label for="kt-create-status" class="block text-xs font-medium text-stone-600 mb-1">Status</label>
                        <select
                            id="kt-create-status"
                            name="status"
                            class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-800 focus:outline-none focus:border-[#5A4232] cursor-pointer"
                        >
                            @php $createStatus = $isEditOld ? 'aktif' : old('status', 'aktif'); @endphp
                            <option value="aktif" @selected($createStatus === 'aktif')>Aktif</option>
                            <option value="nonaktif" @selected($createStatus === 'nonaktif')>Nonaktif</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white py-2.5 text-xs font-semibold transition-colors cursor-pointer">
                        Simpan Kategori
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Edit Kategori -->
    <div id="kt-edit-modal" class="{{ $isEditOld ? '' : 'hidden' }} fixed inset-0 z-50 bg-black/50 backdrop-blur-[1px] flex items-center justify-center p-4">
        <div class="w-full max-w-md bg-white rounded-2xl border border-[#E7E3DC] shadow-xl overflow-hidden">
            <div class="px-5 py-4 bg-[#FAF9F7] border-b border-[#EFECE6] flex items-center justify-between">
                <h3 class="text-sm font-bold text-stone-900">Edit Kategori Aset</h3>
                <button type="button" id="close-kt-edit-modal" class="px-2.5 py-1 rounded-lg text-xs font-semibold text-stone-500 hover:text-stone-900 hover:bg-stone-100 cursor-pointer">
                    Tutup &times;
                </button>
            </div>

            <form
                id="kt-edit-form"
                method="POST"
                action="{{ $isEditOld ? route('kategori.update', $editingOldId) : '#' }}"
                class="p-5 space-y-3.5 text-sm"
            >
                @csrf
                @method('PUT')
                <input type="hidden" id="kt-edit-id" name="_edit_kategori_id" value="{{ $editingOldId }}">

                <div>
                    <label for="kt-edit-nama" class="block text-xs font-semibold text-stone-600 mb-1">Nama Kategori *</label>
                    <input id="kt-edit-nama" type="text" name="nama_kategori" value="{{ $isEditOld ? old('nama_kategori') : '' }}" required class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="kt-edit-kode" class="block text-xs font-semibold text-stone-600 mb-1">Kode Kategori</label>
                        <input id="kt-edit-kode" type="text" name="kode_kategori" maxlength="20" value="{{ $isEditOld ? old('kode_kategori') : '' }}" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] uppercase font-mono">
                    </div>

                    <div>
                        <label for="kt-edit-status" class="block text-xs font-semibold text-stone-600 mb-1">Status</label>
                        <select id="kt-edit-status" name="status" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                            <option value="aktif" @selected($isEditOld && old('status') === 'aktif')>Aktif</option>
                            <option value="nonaktif" @selected($isEditOld && old('status') === 'nonaktif')>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="kt-edit-deskripsi" class="block text-xs font-semibold text-stone-600 mb-1">Deskripsi</label>
                    <textarea id="kt-edit-deskripsi" name="deskripsi" rows="3" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">{{ $isEditOld ? old('deskripsi') : '' }}</textarea>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2 border-t border-[#EFECE6]">
                    <button type="button" id="cancel-kt-edit-modal" class="rounded-lg border border-[#DDD7CE] bg-white px-4 py-2 text-xs font-semibold text-stone-700 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white px-4 py-2 text-xs font-semibold cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const detailKode = document.getElementById('kt-detail-kode');
            const detailNama = document.getElementById('kt-detail-nama');
            const detailDesk = document.getElementById('kt-detail-deskripsi');
            const detailJumlah = document.getElementById('kt-detail-jumlah');
            const detailBadge = document.getElementById('kt-detail-status-badge');
            const detailCreated = document.getElementById('kt-detail-created');

            const editModal = document.getElementById('kt-edit-modal');
            const editForm = document.getElementById('kt-edit-form');
            const editIdInput = document.getElementById('kt-edit-id');
            const editNamaInput = document.getElementById('kt-edit-nama');
            const editKodeInput = document.getElementById('kt-edit-kode');
            const editStatusInput = document.getElementById('kt-edit-status');
            const editDeskInput = document.getElementById('kt-edit-deskripsi');

            const closeEditModal = () => editModal?.classList.add('hidden');
            document.getElementById('close-kt-edit-modal')?.addEventListener('click', closeEditModal);
            document.getElementById('cancel-kt-edit-modal')?.addEventListener('click', closeEditModal);
            editModal?.addEventListener('click', (e) => {
                if (e.target === editModal) closeEditModal();
            });

            const rows = document.querySelectorAll('[data-kategori-row]');
            rows.forEach((row) => {
                row.addEventListener('click', (e) => {
                    if (e.target.closest('form') || e.target.closest('button[type="submit"]')) return;

                    let data;
                    try {
                        data = JSON.parse(row.dataset.kategori || '{}');
                    } catch (_) {
                        return;
                    }

                    rows.forEach((el) => el.classList.remove('bg-[#FAF6F1]'));
                    row.classList.add('bg-[#FAF6F1]');

                    if (detailKode) detailKode.textContent = data.kode_kategori || '-';
                    if (detailNama) detailNama.textContent = data.nama_kategori || '-';
                    if (detailDesk) detailDesk.textContent = data.deskripsi || '-';
                    if (detailJumlah) detailJumlah.textContent = data.jumlah_aset ?? 0;
                    if (detailCreated) detailCreated.textContent = data.dibuat_pada || '-';
                    if (detailBadge) {
                        detailBadge.textContent = data.status_label || 'Aktif';
                        detailBadge.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-[11.5px] font-medium ${data.status_badge || ''}`;
                    }

                    if (e.target.closest('[data-kt-edit]')) {
                        if (editForm && data.update_url) editForm.action = data.update_url;
                        if (editIdInput) editIdInput.value = data.id || '';
                        if (editNamaInput) editNamaInput.value = data.nama_kategori || '';
                        if (editKodeInput) editKodeInput.value = data.kode_kategori || '';
                        if (editStatusInput) editStatusInput.value = data.status_key || 'aktif';
                        if (editDeskInput) editDeskInput.value = data.deskripsi_raw || '';
                        editModal?.classList.remove('hidden');
                    }
                });
            });
        })();
    </script>
@endpush

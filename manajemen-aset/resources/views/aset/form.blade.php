@extends('layouts.app')

@section('title', isset($aset) ? 'Edit Aset' : 'Tambah Aset')

@section('content')
    @php
        $isEdit = isset($aset);
        $selectedUserIds = old(
            'pengguna_ids',
            $isEdit ? $aset->pengguna->pluck('id')->all() : []
        );
        if ($isEdit && empty($selectedUserIds) && $aset->penanggung_jawab_user_id && ! $aset->aset_bersama) {
            $selectedUserIds = [$aset->penanggung_jawab_user_id];
        }
        $selectedUserIds = array_map('intval', (array) $selectedUserIds);
        $isSharedAsset = (bool) old('aset_bersama', $isEdit ? $aset->aset_bersama : false);
        $usersPayload = $users->map(fn ($u) => ['id' => (int) $u->id, 'name' => $u->name])->values()->all();
    @endphp

    <div class="max-w-[1440px] mx-auto space-y-5">
        <!-- Header & Breadcrumb -->
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
            <div>
                <h1 class="text-2xl sm:text-[28px] font-bold tracking-tight text-stone-900 leading-tight">
                    {{ $isEdit ? 'Edit Aset' : 'Tambah Aset' }}
                </h1>
                <p class="text-[13.5px] text-stone-500 mt-0.5">
                    {{ $isEdit ? "Perbarui informasi inventaris unit {$aset->kode_aset}." : 'Masukkan informasi aset kantor untuk menambahkan data inventaris.' }}
                </p>
                <a href="{{ route('aset.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-700 hover:text-[#5A4232] mt-2.5 transition-colors">
                    <span>&larr;</span>
                    <span class="underline underline-offset-2">Kembali</span>
                </a>
            </div>

            <nav class="inline-flex items-center gap-2 rounded-xl bg-white border border-[#E7E3DC] px-3.5 py-2 text-xs text-stone-500 shadow-2xs self-start">
                <a href="{{ route('aset.index') }}" class="inline-flex items-center gap-1.5 hover:text-stone-900 transition-colors">
                    <svg class="w-3.5 h-3.5 text-stone-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                    <span>Daftar Aset</span>
                </a>
                <span class="text-stone-300">/</span>
                <span class="font-semibold text-stone-800">{{ $isEdit ? 'Edit Aset' : 'Tambah Aset' }}</span>
            </nav>
        </div>

        <form
            method="POST"
            action="{{ $isEdit ? route('aset.update', $aset) : route('aset.store') }}"
            enctype="multipart/form-data"
            class="space-y-4"
        >
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <!-- Row 1: Informasi Utama & Detail Aset -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <!-- Card 1: Informasi Utama -->
                <div class="bg-white rounded-xl border border-[#E7E3DC] p-5 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                    <div class="flex items-center gap-2.5 pb-3.5 mb-4 border-b border-[#EFECE6]">
                        <svg class="w-5 h-5 text-[#5A4232]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.429 9.75 2.25 12l4.179 2.25m0-4.5 5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0 4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0-5.571 3-5.571-3" />
                        </svg>
                        <h2 class="text-[15px] font-bold text-stone-900">Informasi Utama</h2>
                    </div>

                    <div class="space-y-3">
                        <!-- Kode Aset -->
                        <div class="grid grid-cols-1 sm:grid-cols-12 sm:items-center gap-1.5 sm:gap-3">
                            <label class="sm:col-span-4 text-[13px] font-medium text-stone-700">
                                Kode Aset <span class="text-red-600">*</span>
                            </label>
                            <div class="sm:col-span-8 relative">
                                <input
                                    id="kode-aset-preview"
                                    type="text"
                                    readonly
                                    value="{{ $isEdit ? $aset->kode_aset : ($kategoris->first() ? ($previewCodes[$kategoris->first()->id] ?? 'Otomatis') : 'Otomatis') }}"
                                    class="w-full rounded-lg border border-[#DDD7CE] bg-[#F7F5F2] pl-3.5 pr-20 py-2 font-mono text-xs font-semibold text-stone-700 focus:outline-none"
                                >
                                <span class="absolute right-2 top-1/2 -translate-y-1/2 px-2 py-0.5 rounded-md bg-white border border-[#E2DDD5] text-[10.5px] font-semibold text-stone-500">
                                    Otomatis
                                </span>
                            </div>
                        </div>

                        <!-- Nama Aset -->
                        <div class="grid grid-cols-1 sm:grid-cols-12 sm:items-center gap-1.5 sm:gap-3">
                            <label for="nama_aset" class="sm:col-span-4 text-[13px] font-medium text-stone-700">
                                Nama Aset <span class="text-red-600">*</span>
                            </label>
                            <div class="sm:col-span-8">
                                <input
                                    id="nama_aset"
                                    type="text"
                                    name="nama_aset"
                                    value="{{ old('nama_aset', $aset->nama_aset ?? '') }}"
                                    required
                                    placeholder="Masukkan nama aset"
                                    class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3.5 py-2 text-[13px] text-stone-900 placeholder:text-stone-400 focus:outline-none focus:border-[#5A4232]"
                                >
                            </div>
                        </div>

                        <!-- Kategori -->
                        <div class="grid grid-cols-1 sm:grid-cols-12 sm:items-center gap-1.5 sm:gap-3">
                            <label for="kategori_id" class="sm:col-span-4 text-[13px] font-medium text-stone-700">
                                Kategori <span class="text-red-600">*</span>
                            </label>
                            <div class="sm:col-span-8">
                                <select
                                    id="kategori_id"
                                    name="kategori_id"
                                    required
                                    class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3.5 py-2 text-[13px] text-stone-800 focus:outline-none focus:border-[#5A4232]"
                                >
                                    <option value="" disabled @selected(!old('kategori_id', $aset->kategori_id ?? ''))>Pilih kategori aset</option>
                                    @foreach($kategoris as $kat)
                                        <option value="{{ $kat->id }}" @selected(old('kategori_id', $aset->kategori_id ?? '') == $kat->id)>
                                            {{ $kat->nama_kategori }} ({{ $kat->kode_kategori }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Merek -->
                        <div class="grid grid-cols-1 sm:grid-cols-12 sm:items-center gap-1.5 sm:gap-3">
                            <label for="merek" class="sm:col-span-4 text-[13px] font-medium text-stone-700">Merek</label>
                            <div class="sm:col-span-8">
                                <input
                                    id="merek"
                                    type="text"
                                    name="merek"
                                    value="{{ old('merek', $aset->merek ?? '') }}"
                                    placeholder="Masukkan merek aset"
                                    class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3.5 py-2 text-[13px] text-stone-900 placeholder:text-stone-400 focus:outline-none focus:border-[#5A4232]"
                                >
                            </div>
                        </div>

                        <!-- Model/Tipe -->
                        <div class="grid grid-cols-1 sm:grid-cols-12 sm:items-center gap-1.5 sm:gap-3">
                            <label for="model_tipe" class="sm:col-span-4 text-[13px] font-medium text-stone-700">Model/Tipe</label>
                            <div class="sm:col-span-8">
                                <input
                                    id="model_tipe"
                                    type="text"
                                    name="model_tipe"
                                    value="{{ old('model_tipe', $aset->model_tipe ?? '') }}"
                                    placeholder="Masukkan model atau tipe"
                                    class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3.5 py-2 text-[13px] text-stone-900 placeholder:text-stone-400 focus:outline-none focus:border-[#5A4232]"
                                >
                            </div>
                        </div>

                        <!-- Nomor Seri -->
                        <div class="grid grid-cols-1 sm:grid-cols-12 sm:items-center gap-1.5 sm:gap-3">
                            <label for="nomor_seri" class="sm:col-span-4 text-[13px] font-medium text-stone-700">Nomor Seri</label>
                            <div class="sm:col-span-8">
                                <input
                                    id="nomor_seri"
                                    type="text"
                                    name="nomor_seri"
                                    value="{{ old('nomor_seri', $aset->nomor_seri ?? '') }}"
                                    placeholder="Masukkan nomor seri aset"
                                    class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3.5 py-2 text-[13px] text-stone-900 placeholder:text-stone-400 focus:outline-none focus:border-[#5A4232]"
                                >
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Detail Aset -->
                <div class="bg-white rounded-xl border border-[#E7E3DC] p-5 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                    <div class="flex items-center gap-2.5 pb-3.5 mb-4 border-b border-[#EFECE6]">
                        <svg class="w-5 h-5 text-[#5A4232]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                        <h2 class="text-[15px] font-bold text-stone-900">Detail Aset</h2>
                    </div>

                    <div class="space-y-3">
                        <!-- Lokasi -->
                        <div class="grid grid-cols-1 sm:grid-cols-12 sm:items-center gap-1.5 sm:gap-3">
                            <label for="lokasi_id" class="sm:col-span-4 text-[13px] font-medium text-stone-700">
                                Lokasi <span class="text-red-600">*</span>
                            </label>
                            <div class="sm:col-span-8">
                                <select
                                    id="lokasi_id"
                                    name="lokasi_id"
                                    required
                                    class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3.5 py-2 text-[13px] text-stone-800 focus:outline-none focus:border-[#5A4232]"
                                >
                                    <option value="" disabled @selected(!old('lokasi_id', $aset->lokasi_id ?? ''))>Pilih lokasi aset</option>
                                    @foreach($lokasis as $lok)
                                        <option value="{{ $lok->id }}" @selected(old('lokasi_id', $aset->lokasi_id ?? '') == $lok->id)>
                                            {{ $lok->nama_lokasi }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Tanggal Pembelian -->
                        <div class="grid grid-cols-1 sm:grid-cols-12 sm:items-center gap-1.5 sm:gap-3">
                            <label for="tanggal_perolehan" class="sm:col-span-4 text-[13px] font-medium text-stone-700">
                                Tanggal Pembelian <span class="text-red-600">*</span>
                            </label>
                            <div class="sm:col-span-8">
                                <input
                                    id="tanggal_perolehan"
                                    type="date"
                                    name="tanggal_perolehan"
                                    value="{{ old('tanggal_perolehan', $isEdit ? $aset->tanggal_perolehan->format('Y-m-d') : date('Y-m-d')) }}"
                                    required
                                    class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3.5 py-2 text-[13px] text-stone-800 focus:outline-none focus:border-[#5A4232]"
                                >
                            </div>
                        </div>

                        <!-- Harga Pembelian -->
                        @php
                            $rawHarga = old('harga_perolehan', $isEdit ? (string) ((int) $aset->harga_perolehan) : '');
                            $cleanHarga = preg_replace('/\D/', '', (string) $rawHarga);
                            $formattedHarga = $cleanHarga !== '' ? number_format((int) $cleanHarga, 0, ',', '.') : '';
                        @endphp
                        <div class="grid grid-cols-1 sm:grid-cols-12 sm:items-center gap-1.5 sm:gap-3">
                            <label for="harga_perolehan_display" class="sm:col-span-4 text-[13px] font-medium text-stone-700">
                                Harga Pembelian <span class="text-red-600">*</span>
                            </label>
                            <div class="sm:col-span-8 flex rounded-lg border border-[#DDD7CE] overflow-hidden focus-within:border-[#5A4232]">
                                <span class="px-3 py-2 bg-[#F3EFE9] border-r border-[#DDD7CE] text-xs font-semibold text-stone-600 flex items-center">Rp</span>
                                <input
                                    id="harga_perolehan_display"
                                    type="text"
                                    inputmode="numeric"
                                    autocomplete="off"
                                    value="{{ $formattedHarga }}"
                                    required
                                    placeholder="Masukkan harga pembelian"
                                    class="w-full bg-white px-3.5 py-2 text-[13px] text-stone-900 placeholder:text-stone-400 focus:outline-none tabular-nums"
                                >
                                <input
                                    id="harga_perolehan"
                                    type="hidden"
                                    name="harga_perolehan"
                                    value="{{ $cleanHarga }}"
                                >
                            </div>
                        </div>

                        <!-- Kondisi -->
                        <div class="grid grid-cols-1 sm:grid-cols-12 sm:items-center gap-1.5 sm:gap-3">
                            <label for="kondisi" class="sm:col-span-4 text-[13px] font-medium text-stone-700">
                                Kondisi <span class="text-red-600">*</span>
                            </label>
                            <div class="sm:col-span-8">
                                <select
                                    id="kondisi"
                                    name="kondisi"
                                    required
                                    class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3.5 py-2 text-[13px] text-stone-800 focus:outline-none focus:border-[#5A4232]"
                                >
                                    <option value="" disabled @selected(!old('kondisi', $aset->kondisi ?? ''))>Pilih kondisi aset</option>
                                    <option value="baik" @selected(old('kondisi', $aset->kondisi ?? 'baik') === 'baik')>Baik</option>
                                    <option value="cukup" @selected(old('kondisi', $aset->kondisi ?? '') === 'cukup')>Cukup</option>
                                    <option value="rusak" @selected(old('kondisi', $aset->kondisi ?? '') === 'rusak')>Rusak</option>
                                </select>
                            </div>
                        </div>

                        <!-- Status Aset -->
                        <div class="grid grid-cols-1 sm:grid-cols-12 sm:items-center gap-1.5 sm:gap-3">
                            <label for="status" class="sm:col-span-4 text-[13px] font-medium text-stone-700">
                                Status Aset <span class="text-red-600">*</span>
                            </label>
                            <div class="sm:col-span-8">
                                <select
                                    id="status"
                                    name="status"
                                    required
                                    class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3.5 py-2 text-[13px] text-stone-800 focus:outline-none focus:border-[#5A4232]"
                                >
                                    <option value="" disabled @selected(!old('status', $aset->status ?? ''))>Pilih status aset</option>
                                    <option value="aktif" @selected(old('status', $aset->status ?? 'aktif') === 'aktif')>Aktif</option>
                                    <option value="dipinjam" @selected(old('status', $aset->status ?? '') === 'dipinjam')>Dipinjam</option>
                                    <option value="dalam_perbaikan" @selected(old('status', $aset->status ?? '') === 'dalam_perbaikan')>Dalam Perbaikan</option>
                                    <option value="tidak_aktif" @selected(old('status', $aset->status ?? '') === 'tidak_aktif')>Tidak Aktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 2: Pengguna / Penanggung Jawab Aset -->
            <div class="bg-white rounded-xl border border-[#E7E3DC] p-5 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                <div class="flex items-center gap-2.5 pb-3.5 mb-4 border-b border-[#EFECE6]">
                    <svg class="w-5 h-5 text-[#5A4232]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                    <h2 class="text-[15px] font-bold text-stone-900">Pengguna / Penanggung Jawab Aset</h2>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
                    <!-- Multi-select Karyawan Chips -->
                    <div class="lg:col-span-7 space-y-2.5">
                        <label class="block text-[13px] font-medium text-stone-700">
                            Pilih Karyawan Pengguna Aset <span class="text-red-600">*</span>
                        </label>

                        <div id="pengguna-picker-box" class="relative">
                            <div
                                id="pengguna-chips-wrapper"
                                class="min-h-[42px] w-full rounded-lg border border-[#DDD7CE] bg-white px-2.5 py-1.5 flex flex-wrap items-center gap-1.5 transition-opacity"
                            >
                                <div id="pengguna-chips" class="flex flex-wrap items-center gap-1.5"></div>
                                <select
                                    id="pengguna-selector"
                                    class="flex-1 min-w-[160px] bg-transparent py-1 px-1.5 text-[13px] text-stone-600 focus:outline-none cursor-pointer"
                                >
                                    <option value="">+ Pilih karyawan pengguna...</option>
                                    @foreach($users as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }} ({{ ucfirst($u->role) }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="pengguna-hidden-inputs"></div>
                        </div>

                        <p class="flex items-center gap-1.5 text-[11.5px] text-stone-500">
                            <svg class="w-4 h-4 text-stone-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                            </svg>
                            <span>Setiap karyawan yang dipilih sebagai pengguna juga tercatat sebagai penanggung jawab aset.</span>
                        </p>
                    </div>

                    <!-- Shared Asset Checkbox Card -->
                    <div class="lg:col-span-5">
                        <label class="flex items-start gap-3 rounded-xl border border-[#E7E3DC] bg-[#FAF6F1] p-4 cursor-pointer hover:border-[#D6CEC3] transition-colors">
                            <input
                                id="aset_bersama"
                                type="checkbox"
                                name="aset_bersama"
                                value="1"
                                @checked($isSharedAsset)
                                class="mt-0.5 w-4 h-4 rounded border-stone-300 text-[#5A4232] accent-[#5A4232] focus:ring-0 cursor-pointer shrink-0"
                            >
                            <div class="min-w-0">
                                <span class="block text-[13px] font-bold text-stone-800 leading-snug">
                                    Aset digunakan bersama oleh seluruh karyawan
                                </span>
                                <span class="block text-[11.5px] text-stone-500 mt-1 leading-relaxed">
                                    Pilih untuk aset fasilitas umum, seperti meja rapat, meja besar, kipas angin, meja panjang, dan fasilitas bersama lainnya.
                                </span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Row 3: Spesifikasi & Foto Aset / Dokumen -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                <!-- Spesifikasi / Keterangan -->
                <div class="lg:col-span-7 bg-white rounded-xl border border-[#E7E3DC] p-5 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                    <div class="flex items-center gap-2.5 pb-3 mb-3.5 border-b border-[#EFECE6]">
                        <svg class="w-5 h-5 text-[#5A4232]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                        <h2 class="text-[15px] font-bold text-stone-900">Spesifikasi / Keterangan</h2>
                    </div>
                    <textarea
                        name="spesifikasi"
                        rows="4"
                        placeholder="Masukkan spesifikasi teknis, deskripsi, atau keterangan tambahan mengenai aset (opsional)"
                        class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3.5 py-2.5 text-[13px] text-stone-800 placeholder:text-stone-400 focus:outline-none focus:border-[#5A4232]"
                    >{{ old('spesifikasi', $aset->spesifikasi ?? '') }}</textarea>
                </div>

                <!-- Foto Aset / Dokumen -->
                <div class="lg:col-span-5 bg-white rounded-xl border border-[#E7E3DC] p-5 shadow-[0_1px_2px_rgba(28,25,23,0.03)] flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2.5 pb-3 mb-3.5 border-b border-[#EFECE6]">
                            <svg class="w-5 h-5 text-[#5A4232]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                            </svg>
                            <h2 class="text-[15px] font-bold text-stone-900">Foto Aset / Dokumen (Opsional)</h2>
                        </div>

                        <label class="flex items-center justify-center gap-3.5 rounded-xl border border-dashed border-[#D6CFC5] bg-[#FAF6F1] hover:bg-[#F3EDE5] px-4 py-5 cursor-pointer transition-colors">
                            <input
                                id="foto_aset_input"
                                type="file"
                                name="foto_aset"
                                accept=".jpg,.jpeg,.png,.webp,.pdf"
                                class="hidden"
                            >
                            <svg class="w-6 h-6 text-[#5A4232] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                            </svg>
                            <div class="text-left min-w-0">
                                <p id="file-label-title" class="text-[13px] font-bold text-stone-800 truncate">Unggah File</p>
                                <p id="file-label-subtitle" class="text-[11.5px] text-stone-500">JPG, PNG, WEBP, PDF (Maks. 5 MB)</p>
                            </div>
                        </label>

                        @if($isEdit && $aset->foto_aset_path)
                            <p class="mt-2 text-xs text-stone-500">
                                Berkas tersimpan:
                                <a href="{{ asset('storage/' . $aset->foto_aset_path) }}" target="_blank" class="font-semibold text-[#5A4232] underline">
                                    Lihat Berkas
                                </a>
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Action Footer -->
            <div class="pt-1 flex items-center justify-end gap-3">
                <a href="{{ route('aset.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-[#DDD7CE] bg-white hover:bg-stone-50 px-5 py-2.5 text-[13px] font-semibold text-stone-700 transition-colors shadow-2xs">
                    <svg class="w-4 h-4 text-stone-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    <span>Batal</span>
                </a>

                <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white px-6 py-2.5 text-[13px] font-semibold transition-colors shadow-xs cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                    </svg>
                    <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Aset' }}</span>
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const isEdit = @json($isEdit);
            const previewCodes = @json($previewCodes ?? []);
            const kategoriSelect = document.getElementById('kategori_id');
            const kodePreview = document.getElementById('kode-aset-preview');

            if (!isEdit && kategoriSelect && kodePreview) {
                const updateCodePreview = () => {
                    const selected = kategoriSelect.value;
                    if (selected && previewCodes[selected]) {
                        kodePreview.value = previewCodes[selected];
                    }
                };
                kategoriSelect.addEventListener('change', updateCodePreview);
                updateCodePreview();
            }

            // Multi-select employee chips
            const allUsers = @json($usersPayload);
            let selectedIds = @json($selectedUserIds);

            const chipsContainer = document.getElementById('pengguna-chips');
            const hiddenInputsContainer = document.getElementById('pengguna-hidden-inputs');
            const selector = document.getElementById('pengguna-selector');
            const wrapper = document.getElementById('pengguna-chips-wrapper');
            const sharedCheckbox = document.getElementById('aset_bersama');

            function renderUsers() {
                if (!chipsContainer || !hiddenInputsContainer || !selector || !wrapper) return;

                const isShared = sharedCheckbox?.checked ?? false;
                chipsContainer.innerHTML = '';
                hiddenInputsContainer.innerHTML = '';

                if (isShared) {
                    wrapper.classList.add('bg-[#F7F5F2]', 'opacity-70');
                    selector.disabled = true;
                    selector.value = '';
                    const badge = document.createElement('span');
                    badge.className = 'inline-flex items-center px-2.5 py-1 rounded-md bg-[#EFEAE3] border border-[#DFD8CE] text-xs font-medium text-stone-700';
                    badge.textContent = 'Fasilitas Bersama (Seluruh Karyawan)';
                    chipsContainer.appendChild(badge);
                    return;
                }

                wrapper.classList.remove('bg-[#F7F5F2]', 'opacity-70');
                selector.disabled = false;

                selectedIds.forEach((id) => {
                    const user = allUsers.find((u) => u.id === id);
                    if (!user) return;

                    const chip = document.createElement('span');
                    chip.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-[#EFEAE3] border border-[#DFD8CE] text-xs font-medium text-stone-800';
                    const nameSpan = document.createElement('span');
                    nameSpan.textContent = user.name;
                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.dataset.removeId = String(user.id);
                    removeBtn.className = 'text-stone-500 hover:text-stone-900 font-bold leading-none cursor-pointer';
                    removeBtn.innerHTML = '&times;';
                    chip.appendChild(nameSpan);
                    chip.appendChild(removeBtn);
                    chipsContainer.appendChild(chip);

                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = 'pengguna_ids[]';
                    hidden.value = String(user.id);
                    hiddenInputsContainer.appendChild(hidden);
                });

                Array.from(selector.options).forEach((opt) => {
                    if (!opt.value) return;
                    opt.hidden = selectedIds.includes(Number(opt.value));
                });
            }

            selector?.addEventListener('change', function () {
                const val = Number(this.value);
                if (val && !selectedIds.includes(val)) {
                    selectedIds.push(val);
                    renderUsers();
                }
                this.value = '';
            });

            chipsContainer?.addEventListener('click', function (e) {
                const btn = e.target.closest('[data-remove-id]');
                if (!btn) return;
                const removeId = Number(btn.dataset.removeId);
                selectedIds = selectedIds.filter((id) => id !== removeId);
                renderUsers();
            });

            sharedCheckbox?.addEventListener('change', renderUsers);
            renderUsers();

            // File upload label feedback
            const fileInput = document.getElementById('foto_aset_input');
            const fileTitle = document.getElementById('file-label-title');
            const fileSubtitle = document.getElementById('file-label-subtitle');

            fileInput?.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (file && fileTitle && fileSubtitle) {
                    fileTitle.textContent = file.name;
                    const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
                    fileSubtitle.textContent = `${sizeMb} MB — Siap diunggah`;
                }
            });

            // Auto-format thousand dots on Harga Pembelian
            const hargaDisplay = document.getElementById('harga_perolehan_display');
            const hargaHidden = document.getElementById('harga_perolehan');

            function formatRupiahDigits(digits) {
                return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }

            hargaDisplay?.addEventListener('input', function () {
                const selectionStart = this.selectionStart ?? this.value.length;
                const digitsBeforeCursor = this.value.slice(0, selectionStart).replace(/\D/g, '').length;

                const rawDigits = this.value.replace(/\D/g, '');
                const formatted = formatRupiahDigits(rawDigits);

                this.value = formatted;
                if (hargaHidden) {
                    hargaHidden.value = rawDigits;
                }

                // Restore cursor position smoothly relative to digit count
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

            hargaDisplay?.closest('form')?.addEventListener('submit', function () {
                if (hargaDisplay && hargaHidden) {
                    hargaHidden.value = hargaDisplay.value.replace(/\D/g, '');
                }
            });
        })();
    </script>
@endpush

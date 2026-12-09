@extends('layouts.app')

@section('title', 'Detail Aset — ' . $aset->nama_aset)

@section('content')
    <div class="max-w-5xl mx-auto space-y-5">
        <div class="card-elevated p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-mono text-xs font-semibold px-2.5 py-1 rounded-lg bg-[#FAF9F6] border border-[#E7E3DC] text-stone-800">{{ $aset->kode_aset }}</span>
                    <span class="text-xs px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/70 text-emerald-800 font-semibold">{{ $aset->status_label }}</span>
                    <span class="text-xs px-2.5 py-1 rounded-full bg-stone-100 text-stone-700 font-medium">Kondisi: {{ $aset->kondisi_label }}</span>
                </div>
                <h1 class="text-2xl font-bold text-stone-900 mt-2.5">{{ $aset->nama_aset }}</h1>
            </div>

            @if(auth()->user()->isManajemen())
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('aset.index') }}" class="rounded-xl border border-[#DDD7CE] bg-white px-3.5 py-2 text-xs font-semibold text-stone-700 hover:bg-stone-50">&larr; Daftar Aset</a>
                    <a href="{{ route('aset.edit', $aset) }}" class="rounded-xl bg-[#231E1C] text-white px-4 py-2 text-xs font-semibold hover:bg-[#38312E]">Edit Aset</a>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <div class="lg:col-span-2 card-elevated p-6 space-y-5">
                <h2 class="text-xs font-bold uppercase tracking-wider text-stone-500">Spesifikasi &amp; Penempatan</h2>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="rounded-xl bg-[#FAF9F6] border border-[#EFECE6] p-3.5">
                        <dt class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">Kategori</dt>
                        <dd class="font-semibold text-stone-900 mt-1">{{ $aset->kategori?->nama_kategori ?? '-' }}</dd>
                    </div>
                    <div class="rounded-xl bg-[#FAF9F6] border border-[#EFECE6] p-3.5">
                        <dt class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">Lokasi Penempatan</dt>
                        <dd class="font-semibold text-stone-900 mt-1">{{ $aset->lokasi?->nama_lokasi ?? '-' }}</dd>
                    </div>
                    <div class="rounded-xl bg-[#FAF9F6] border border-[#EFECE6] p-3.5">
                        <dt class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">Merek</dt>
                        <dd class="font-semibold text-stone-900 mt-1">{{ $aset->merek ?: '-' }}</dd>
                    </div>
                    <div class="rounded-xl bg-[#FAF9F6] border border-[#EFECE6] p-3.5">
                        <dt class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">Model / Tipe</dt>
                        <dd class="font-semibold text-stone-900 mt-1">{{ $aset->model_tipe ?: '-' }}</dd>
                    </div>
                    <div class="rounded-xl bg-[#FAF9F6] border border-[#EFECE6] p-3.5">
                        <dt class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">Penanggung Jawab</dt>
                        <dd class="font-semibold text-stone-900 mt-1">
                            @if($aset->aset_bersama)
                                Fasilitas Bersama (Seluruh Karyawan)
                            @elseif($aset->pengguna->isNotEmpty())
                                {{ $aset->pengguna->pluck('name')->implode(', ') }}
                            @else
                                {{ $aset->penanggungJawab?->name ?? 'Fasilitas Bersama' }}
                            @endif
                        </dd>
                    </div>
                    <div class="rounded-xl bg-[#FAF9F6] border border-[#EFECE6] p-3.5">
                        <dt class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">Nomor Seri</dt>
                        <dd class="font-mono text-xs font-semibold text-stone-800 mt-1">{{ $aset->nomor_seri ?? '-' }}</dd>
                    </div>
                    <div class="rounded-xl bg-[#FAF9F6] border border-[#EFECE6] p-3.5">
                        <dt class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">Tanggal Perolehan</dt>
                        <dd class="font-semibold text-stone-900 mt-1">{{ \Carbon\Carbon::parse($aset->tanggal_perolehan)->locale('id')->translatedFormat('d F Y') }}</dd>
                    </div>

                    @if(auth()->user()->isManajemen())
                        <div class="rounded-xl bg-amber-50/50 border border-amber-200/70 p-3.5">
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-amber-800/80">Harga Perolehan</dt>
                            <dd class="font-bold text-stone-900 mt-1 tabular-nums">Rp {{ number_format((float) $aset->harga_perolehan, 0, ',', '.') }}</dd>
                        </div>
                    @endif
                </dl>

                <div class="pt-4 border-t border-stone-100">
                    <dt class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Catatan Spesifikasi</dt>
                    <dd class="text-sm text-stone-800 mt-1.5 leading-relaxed">{{ $aset->spesifikasi ?: 'Tidak ada catatan spesifikasi.' }}</dd>
                </div>
            </div>

            <!-- Foto / Dokumen Aset Card (Non-QR) -->
            @php
                $fileExt = $aset->foto_aset_path ? strtolower(pathinfo($aset->foto_aset_path, PATHINFO_EXTENSION)) : null;
                $isImageFile = in_array($fileExt, ['jpg', 'jpeg', 'png', 'webp'], true);
                $fileUrl = $aset->foto_aset_path ? asset('storage/' . $aset->foto_aset_path) : null;
            @endphp
            <div class="card-elevated p-6 flex flex-col justify-between text-center">
                <div class="space-y-3">
                    <span class="block text-xs font-bold uppercase tracking-wider text-stone-500">Foto / Dokumen Aset</span>

                    @if($fileUrl && $isImageFile)
                        <div class="rounded-2xl border border-[#E7E3DC] bg-[#FAF9F6] p-2 overflow-hidden">
                            <img
                                src="{{ $fileUrl }}"
                                alt="Foto {{ $aset->nama_aset }}"
                                class="w-full h-56 object-contain rounded-xl bg-white"
                            >
                        </div>
                        <p class="text-[11.5px] text-stone-500 truncate">{{ basename($aset->foto_aset_path) }}</p>
                    @elseif($fileUrl)
                        <div class="rounded-2xl border border-[#E7E3DC] bg-[#FAF9F6] p-6 flex flex-col items-center justify-center gap-2.5 min-h-[210px]">
                            <span class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-200/70 text-amber-800 flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                </svg>
                            </span>
                            <p class="text-xs font-semibold text-stone-800 break-all">{{ basename($aset->foto_aset_path) }}</p>
                            <p class="text-[11px] uppercase tracking-wider text-stone-500">Dokumen {{ strtoupper((string) $fileExt) }}</p>
                        </div>
                    @else
                        <div class="rounded-2xl border border-dashed border-[#DDD7CE] bg-[#FAF9F6] p-6 flex flex-col items-center justify-center gap-2.5 min-h-[210px]">
                            <span class="w-12 h-12 rounded-xl bg-white border border-[#E7E3DC] text-stone-400 flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                </svg>
                            </span>
                            <p class="text-xs font-semibold text-stone-600">Belum ada foto atau dokumen</p>
                            <p class="text-[11px] text-stone-400">Foto unit atau dokumen pendukung akan tampil di sini.</p>
                        </div>
                    @endif
                </div>

                @if($fileUrl)
                    <a
                        href="{{ $fileUrl }}"
                        target="_blank"
                        class="mt-4 w-full rounded-xl border border-[#DDD7CE] bg-[#FAF9F6] hover:bg-[#EFECE6] py-2 text-xs font-semibold text-stone-800 transition-colors inline-flex items-center justify-center"
                    >
                        {{ $isImageFile ? 'Lihat Foto Ukuran Penuh' : 'Buka Dokumen' }}
                    </a>
                @elseif(auth()->user()->isManajemen())
                    <a
                        href="{{ route('aset.edit', $aset) }}"
                        class="mt-4 w-full rounded-xl border border-[#DDD7CE] bg-white hover:bg-stone-50 py-2 text-xs font-semibold text-stone-700 transition-colors inline-flex items-center justify-center"
                    >
                        + Unggah Foto / Dokumen
                    </a>
                @endif
            </div>
        </div>

        @if(auth()->user()->isManajemen())
            <div class="card-elevated p-6">
                <h2 class="text-xs font-bold uppercase tracking-wider text-stone-500 mb-4">Riwayat Pemeliharaan</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-[#EFECE6] text-xs font-semibold uppercase tracking-wider text-stone-400">
                                <th class="py-2.5 pr-4">Tanggal</th>
                                <th class="py-2.5 px-4">Jenis</th>
                                <th class="py-2.5 px-4">Kendala</th>
                                <th class="py-2.5 px-4">Teknisi</th>
                                <th class="py-2.5 px-4">Biaya</th>
                                <th class="py-2.5 pl-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F3F0EB] text-[13px]">
                            @forelse($aset->maintenances as $mt)
                                <tr>
                                    <td class="py-3 pr-4 whitespace-nowrap">{{ $mt->tanggal_maintenance->locale('id')->translatedFormat('d M Y') }}</td>
                                    <td class="py-3 px-4 whitespace-nowrap">{{ $mt->jenis_maintenance === 'rutin' ? 'Rutin' : 'Perbaikan' }}</td>
                                    <td class="py-3 px-4">{{ $mt->deskripsi_kendala }}</td>
                                    <td class="py-3 px-4 whitespace-nowrap">{{ $mt->nama_teknisi ?? '-' }}</td>
                                    <td class="py-3 px-4 whitespace-nowrap font-semibold tabular-nums">Rp {{ number_format((float) $mt->biaya_maintenance, 0, ',', '.') }}</td>
                                    <td class="py-3 pl-4 whitespace-nowrap capitalize">{{ str_replace('_', ' ', $mt->status_pekerjaan) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-6 text-center text-stone-500">Belum ada riwayat pemeliharaan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
@endsection

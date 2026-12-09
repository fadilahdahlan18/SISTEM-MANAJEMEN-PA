@extends('layouts.app')

@section('title', 'Dashboard Karyawan')

@section('content')
    @php
        $statusBadge = fn (string $status): string => match ($status) {
            'aktif' => 'bg-[#EDF5E8] text-[#43722E]',
            'dalam_perbaikan' => 'bg-[#FEF5D8] text-[#9A6E14]',
            'dipinjam' => 'bg-sky-50 text-sky-700',
            default => 'bg-stone-100 text-stone-600',
        };

        $serializeAsset = fn ($aset): array => [
            'id' => $aset->id,
            'nama' => $aset->nama_aset,
            'kode' => $aset->kode_aset,
            'kategori' => $aset->kategori?->nama_kategori ?? '-',
            'kategori_kode' => strtoupper((string) ($aset->kategori?->kode_kategori ?? '')),
            'merek_tipe' => trim(implode(' ', array_filter([$aset->merek, $aset->model_tipe]))) ?: '-',
            'serial' => $aset->nomor_seri ?: '-',
            'lokasi' => $aset->lokasi?->nama_lokasi ?? '-',
            'tanggal' => \Carbon\Carbon::parse($aset->tanggal_perolehan)->locale('id')->translatedFormat('d F Y'),
            'kondisi' => $aset->kondisi_label,
            'keterangan' => $aset->spesifikasi ?: '-',
            'detail_url' => route('aset.show', $aset),
        ];

        $initialDetail = $selectedAset ? $serializeAsset($selectedAset) : null;
    @endphp

    <div class="max-w-[1440px] mx-auto space-y-5">
        <div>
            <h1 class="text-2xl sm:text-[28px] font-bold tracking-tight text-stone-900 leading-tight">Dashboard Karyawan</h1>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
            <!-- Left Main Column -->
            <div class="xl:col-span-8 space-y-5">
                <!-- Welcome + Scan QR Banner -->
                <div class="bg-white rounded-xl border border-[#E7E3DC] p-5 sm:p-6 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-center">
                        <div>
                            <h2 class="text-lg sm:text-[20px] font-bold text-stone-900 leading-snug">Selamat datang kembali!</h2>
                            <p class="text-[13.5px] text-stone-500 mt-1">
                                Kelola aset kantor yang telah Anda gunakan.
                            </p>
                        </div>

                        <a
                            href="{{ route('karyawan.scan') }}"
                            class="md:border-l md:border-[#EFECE6] md:pl-6 flex items-center gap-4 group rounded-lg py-1 transition-colors"
                        >
                            <span class="w-12 h-12 rounded-xl bg-[#FAF9F7] border border-[#E7E3DC] group-hover:border-[#5A4232]/40 flex items-center justify-center text-stone-800 shrink-0 transition-colors">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-[17px] font-bold text-stone-900 group-hover:text-[#5A4232] leading-tight transition-colors">Scan QR</p>
                                <p class="text-[12.5px] text-stone-500 mt-1 leading-snug">
                                    Pindai QR Code pada aset untuk melihat informasi detail.
                                </p>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Ringkasan Aset Saya (4 Summary Cards) -->
                <div class="bg-white rounded-xl border border-[#E7E3DC] p-5 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                    <h2 class="text-[15px] font-bold text-stone-900 mb-3.5">Ringkasan Aset Saya</h2>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="rounded-xl border border-[#E7E3DC] bg-[#FDFCFB] px-4 py-3.5 flex flex-col justify-between gap-2.5">
                            <span class="text-[12px] font-medium text-stone-600">Total Aset</span>
                            <div class="flex items-end justify-between gap-2">
                                <span class="text-[26px] font-bold text-stone-900 leading-none tabular-nums">{{ $stats['total'] }}</span>
                                <span class="text-stone-400">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                    </svg>
                                </span>
                            </div>
                        </div>

                        <div class="rounded-xl border border-[#E7E3DC] bg-[#FDFCFB] px-4 py-3.5 flex flex-col justify-between gap-2.5">
                            <span class="text-[12px] font-medium text-stone-600">Aset Aktif</span>
                            <div class="flex items-end justify-between gap-2">
                                <span class="text-[26px] font-bold text-stone-900 leading-none tabular-nums">{{ $stats['aktif'] }}</span>
                                <span class="text-stone-400">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                </span>
                            </div>
                        </div>

                        <div class="rounded-xl border border-[#E7E3DC] bg-[#FDFCFB] px-4 py-3.5 flex flex-col justify-between gap-2.5">
                            <span class="text-[12px] font-medium text-stone-600 leading-tight">Aset Dalam Perbaikan</span>
                            <div class="flex items-end justify-between gap-2">
                                <span class="text-[26px] font-bold text-stone-900 leading-none tabular-nums">{{ $stats['perbaikan'] }}</span>
                                <span class="text-stone-400">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75a4.5 4.5 0 0 1-4.884 4.484c-1.076-.091-2.264.071-2.95.904l-7.152 8.684a2.548 2.548 0 1 1-3.586-3.586l8.684-7.152c.833-.686.995-1.874.904-2.95a4.5 4.5 0 0 1 6.336-4.486l-3.276 3.276a3.004 3.004 0 0 0 2.25 2.25l3.276-3.276c.256.565.398 1.192.398 1.852Z" />
                                    </svg>
                                </span>
                            </div>
                        </div>

                        <div class="rounded-xl border border-[#E7E3DC] bg-[#FDFCFB] px-4 py-3.5 flex flex-col justify-between gap-2.5">
                            <span class="text-[12px] font-medium text-stone-600">Aset Tidak Aktif</span>
                            <div class="flex items-end justify-between gap-2">
                                <span class="text-[26px] font-bold text-stone-900 leading-none tabular-nums">{{ $stats['tidak_aktif'] }}</span>
                                <span class="text-stone-400">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Aset yang Saya Gunakan -->
                <div class="bg-white rounded-xl border border-[#E7E3DC] shadow-[0_1px_2px_rgba(28,25,23,0.03)] overflow-hidden">
                    <div class="px-5 pt-5 pb-3 flex items-center justify-between gap-3">
                        <h2 class="text-[15px] font-bold text-stone-900">Aset yang Saya Gunakan</h2>
                        <a href="{{ route('karyawan.aset.index') }}" class="text-xs font-semibold text-[#5A4232] hover:underline whitespace-nowrap">
                            Lihat semua &rarr;
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-[13px]">
                            <thead>
                                <tr class="border-y border-[#EFECE6] bg-[#FAF9F7] text-[12px] font-semibold text-stone-600">
                                    <th class="py-2.5 pl-5 pr-3">Nama Aset</th>
                                    <th class="py-2.5 px-3">Kategori</th>
                                    <th class="py-2.5 px-3">Lokasi</th>
                                    <th class="py-2.5 px-3">Tanggal Diterima</th>
                                    <th class="py-2.5 pl-3 pr-5 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody id="karyawan-asset-tbody" class="divide-y divide-[#F3F0EB]">
                                @forelse($asetSaya as $aset)
                                    @php
                                        $payload = $serializeAsset($aset);
                                        $isRowSelected = $selectedAset && $selectedAset->id === $aset->id;
                                    @endphp
                                    <tr
                                        data-karyawan-asset-row
                                        data-asset='@json($payload)'
                                        class="cursor-pointer transition-colors hover:bg-[#FAF6F1] {{ $isRowSelected ? 'bg-[#FAF6F1]' : '' }}"
                                    >
                                        <td class="py-3 pl-5 pr-3 font-medium text-stone-900 whitespace-nowrap">{{ $aset->nama_aset }}</td>
                                        <td class="py-3 px-3 text-stone-600 whitespace-nowrap">{{ $aset->kategori?->nama_kategori ?? '-' }}</td>
                                        <td class="py-3 px-3 text-stone-600 whitespace-nowrap">{{ $aset->lokasi?->nama_lokasi ?? '-' }}</td>
                                        <td class="py-3 px-3 text-stone-600 whitespace-nowrap">{{ $payload['tanggal'] }}</td>
                                        <td class="py-3 pl-3 pr-5 text-center whitespace-nowrap">
                                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-[11.5px] font-medium {{ $statusBadge($aset->status) }}">
                                                {{ $aset->status_label }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-10 text-center text-stone-500">
                                            Belum ada aset yang ditugaskan kepada Anda.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($asetSaya->hasPages())
                        @include('aset._history_pagination', ['paginator' => $asetSaya])
                    @endif
                </div>
            </div>

            <!-- Right Column: Detail Aset Panel -->
            <div class="xl:col-span-4 xl:sticky xl:top-[80px]">
                <div class="bg-white rounded-xl border border-[#E7E3DC] p-5 sm:p-6 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                    <h2 class="text-[16px] font-bold text-stone-900">Detail Aset</h2>

                    @if($initialDetail)
                        <div class="my-5 flex items-center justify-center">
                            <div id="detail-icon-box" class="text-[#5A4232]/85">
                                <svg class="w-24 h-24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25" />
                                </svg>
                            </div>
                        </div>

                        <dl class="divide-y divide-[#EFECE6] text-[13px]">
                            <div class="py-2.5 flex items-start justify-between gap-4">
                                <dt class="text-stone-500 shrink-0">Nama Aset</dt>
                                <dd class="font-semibold text-stone-900 text-right">
                                    <a id="detail-nama-link" href="{{ $initialDetail['detail_url'] }}" class="hover:text-[#5A4232] hover:underline">
                                        {{ $initialDetail['nama'] }}
                                    </a>
                                </dd>
                            </div>
                            <div class="py-2.5 flex items-start justify-between gap-4">
                                <dt class="text-stone-500 shrink-0">Kode Aset</dt>
                                <dd id="detail-kode" class="font-mono text-xs font-semibold text-stone-800 text-right">{{ $initialDetail['kode'] }}</dd>
                            </div>
                            <div class="py-2.5 flex items-start justify-between gap-4">
                                <dt class="text-stone-500 shrink-0">Kategori</dt>
                                <dd id="detail-kategori" class="font-medium text-stone-800 text-right">{{ $initialDetail['kategori'] }}</dd>
                            </div>
                            <div class="py-2.5 flex items-start justify-between gap-4">
                                <dt class="text-stone-500 shrink-0">Merek / Tipe</dt>
                                <dd id="detail-merek-tipe" class="font-medium text-stone-800 text-right">{{ $initialDetail['merek_tipe'] }}</dd>
                            </div>
                            <div class="py-2.5 flex items-start justify-between gap-4">
                                <dt class="text-stone-500 shrink-0">Serial Number</dt>
                                <dd id="detail-serial" class="font-mono text-xs font-medium text-stone-800 text-right">{{ $initialDetail['serial'] }}</dd>
                            </div>
                            <div class="py-2.5 flex items-start justify-between gap-4">
                                <dt class="text-stone-500 shrink-0">Lokasi</dt>
                                <dd id="detail-lokasi" class="font-medium text-stone-800 text-right">{{ $initialDetail['lokasi'] }}</dd>
                            </div>
                            <div class="py-2.5 flex items-start justify-between gap-4">
                                <dt class="text-stone-500 shrink-0">Tanggal Diterima</dt>
                                <dd id="detail-tanggal" class="font-medium text-stone-800 text-right">{{ $initialDetail['tanggal'] }}</dd>
                            </div>
                            <div class="py-2.5 flex items-start justify-between gap-4">
                                <dt class="text-stone-500 shrink-0">Kondisi</dt>
                                <dd id="detail-kondisi" class="font-semibold text-stone-800 text-right">{{ $initialDetail['kondisi'] }}</dd>
                            </div>
                            <div class="py-2.5 flex items-start justify-between gap-4">
                                <dt class="text-stone-500 shrink-0">Keterangan</dt>
                                <dd id="detail-keterangan" class="text-stone-600 text-right">{{ $initialDetail['keterangan'] }}</dd>
                            </div>
                        </dl>
                    @else
                        <div class="py-12 text-center text-xs text-stone-500">
                            Belum ada aset yang dapat ditampilkan detailnya.
                        </div>
                    @endif

                    <div class="mt-4 pt-3.5 border-t border-[#EFECE6] text-[12px] text-stone-500 leading-relaxed">
                        Informasi keuangan, harga, faktur, dan biaya perawatan tidak tersedia.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const rows = document.querySelectorAll('[data-karyawan-asset-row]');
            if (!rows.length) return;

            const namaLink = document.getElementById('detail-nama-link');
            const kodeEl = document.getElementById('detail-kode');
            const katEl = document.getElementById('detail-kategori');
            const merekTipeEl = document.getElementById('detail-merek-tipe');
            const serialEl = document.getElementById('detail-serial');
            const lokasiEl = document.getElementById('detail-lokasi');
            const tanggalEl = document.getElementById('detail-tanggal');
            const kondisiEl = document.getElementById('detail-kondisi');
            const ketEl = document.getElementById('detail-keterangan');

            rows.forEach((row) => {
                row.addEventListener('click', () => {
                    let data;
                    try {
                        data = JSON.parse(row.dataset.asset || '{}');
                    } catch (_) {
                        return;
                    }

                    rows.forEach((el) => el.classList.remove('bg-[#FAF6F1]'));
                    row.classList.add('bg-[#FAF6F1]');

                    if (namaLink) {
                        namaLink.textContent = data.nama || '-';
                        namaLink.href = data.detail_url || '#';
                    }
                    if (kodeEl) kodeEl.textContent = data.kode || '-';
                    if (katEl) katEl.textContent = data.kategori || '-';
                    if (merekTipeEl) merekTipeEl.textContent = data.merek_tipe || '-';
                    if (serialEl) serialEl.textContent = data.serial || '-';
                    if (lokasiEl) lokasiEl.textContent = data.lokasi || '-';
                    if (tanggalEl) tanggalEl.textContent = data.tanggal || '-';
                    if (kondisiEl) kondisiEl.textContent = data.kondisi || '-';
                    if (ketEl) ketEl.textContent = data.keterangan || '-';
                });
            });
        })();
    </script>
@endpush

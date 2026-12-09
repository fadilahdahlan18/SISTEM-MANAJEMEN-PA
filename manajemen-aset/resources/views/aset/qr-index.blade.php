@extends('layouts.app')

@section('title', 'QR Code Aset')

@section('content')
    <div class="max-w-[1440px] mx-auto space-y-5">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h1 class="text-2xl sm:text-[28px] font-bold tracking-tight text-stone-900 leading-tight">QR Code Aset</h1>

            <button
                type="button"
                id="open-qr-scanner-btn"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white px-4 py-2.5 text-xs sm:text-[13px] font-semibold transition-colors shadow-xs self-start sm:self-auto cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                </svg>
                <span>Pindai QR Code</span>
            </button>
        </div>

        <!-- 2-Column Main Layout -->
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
            <!-- Left Main Column (8 cols) -->
            <div class="xl:col-span-8 space-y-4">
                <!-- 4 KPI Cards -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5">
                    <a href="{{ route('qr.index') }}" class="bg-white rounded-xl border border-[#E7E3DC] px-4 py-4 text-center shadow-[0_1px_2px_rgba(28,25,23,0.03)] hover:border-stone-300 transition-colors">
                        <p class="text-[11px] font-semibold tracking-wider text-stone-500 uppercase">TOTAL QR CODE</p>
                        <p class="text-[28px] font-bold text-[#7A5438] leading-tight mt-1.5 tabular-nums">{{ $totalQr }}</p>
                        <p class="text-[11.5px] text-stone-500 mt-1">Semua Aset</p>
                    </a>

                    <a href="{{ route('qr.index', ['status' => 'aktif']) }}" class="bg-white rounded-xl border border-[#E7E3DC] px-4 py-4 text-center shadow-[0_1px_2px_rgba(28,25,23,0.03)] hover:border-stone-300 transition-colors">
                        <p class="text-[11px] font-semibold tracking-wider text-stone-500 uppercase">AKTIF</p>
                        <p class="text-[28px] font-bold text-[#7A5438] leading-tight mt-1.5 tabular-nums">{{ $qrAktif }}</p>
                        <p class="text-[11.5px] text-stone-500 mt-1">QR Code Aktif</p>
                    </a>

                    <a href="{{ route('qr.index', ['status' => 'tidak_aktif']) }}" class="bg-white rounded-xl border border-[#E7E3DC] px-4 py-4 text-center shadow-[0_1px_2px_rgba(28,25,23,0.03)] hover:border-stone-300 transition-colors">
                        <p class="text-[11px] font-semibold tracking-wider text-stone-500 uppercase">TIDAK AKTIF</p>
                        <p class="text-[28px] font-bold text-[#7A5438] leading-tight mt-1.5 tabular-nums">{{ $qrTidakAktif }}</p>
                        <p class="text-[11.5px] text-stone-500 mt-1">QR Code Tidak Aktif</p>
                    </a>

                    <div class="bg-white rounded-xl border border-[#E7E3DC] px-4 py-4 text-center shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                        <p class="text-[11px] font-semibold tracking-wider text-stone-500 uppercase">DIBUAT HARI INI</p>
                        <p class="text-[28px] font-bold text-[#7A5438] leading-tight mt-1.5 tabular-nums">{{ $qrHariIni }}</p>
                        <p class="text-[11.5px] text-stone-500 mt-1">QR Code Baru</p>
                    </div>
                </div>

                <!-- Filter Bar Card -->
                <form id="qr-filter-form" method="GET" action="{{ route('qr.index') }}" class="bg-white rounded-xl border border-[#E7E3DC] p-3.5 shadow-[0_1px_2px_rgba(28,25,23,0.03)] flex flex-col lg:flex-row items-stretch lg:items-center gap-2.5">
                    <div class="relative flex-1 min-w-0">
                        <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input
                            id="qr-search-input"
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari aset, kode QR, atau lokasi"
                            autocomplete="off"
                            class="w-full rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] pl-9 pr-3 py-2 text-[13px] text-stone-800 placeholder:text-stone-400 focus:outline-none focus:border-[#5A4232]"
                        >
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 lg:flex items-center gap-2 shrink-0">
                        <select id="qr-lokasi-select" name="lokasi_id" class="lg:w-40 rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-700 focus:outline-none focus:border-[#5A4232] cursor-pointer">
                            <option value="">Semua Lokasi</option>
                            @foreach($lokasis as $lok)
                                <option value="{{ $lok->id }}" @selected(request('lokasi_id') == $lok->id)>{{ $lok->nama_lokasi }}</option>
                            @endforeach
                        </select>

                        <select id="qr-kategori-select" name="kategori_id" class="lg:w-40 rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-700 focus:outline-none focus:border-[#5A4232] cursor-pointer">
                            <option value="">Semua Kategori</option>
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat->id }}" @selected(request('kategori_id') == $kat->id)>{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>

                        <select id="qr-status-select" name="status" class="lg:w-36 rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-700 focus:outline-none focus:border-[#5A4232] cursor-pointer">
                            <option value="">Status: Semua</option>
                            <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                            <option value="dipinjam" @selected(request('status') === 'dipinjam')>Dipinjam</option>
                            <option value="dalam_perbaikan" @selected(request('status') === 'dalam_perbaikan')>Dalam Perbaikan</option>
                            <option value="tidak_aktif" @selected(request('status') === 'tidak_aktif')>Tidak Aktif</option>
                        </select>

                        <a
                            href="{{ route('qr.index') }}"
                            class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-[#DDD7CE] bg-white hover:bg-stone-50 px-3.5 py-2 text-[13px] font-medium text-stone-700 transition-colors"
                        >
                            <svg class="w-3.5 h-3.5 text-stone-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                            </svg>
                            <span>Reset</span>
                        </a>
                    </div>
                </form>

                <!-- Table Card -->
                <div id="qr-table-container" class="bg-white rounded-xl border border-[#E7E3DC] shadow-[0_1px_2px_rgba(28,25,23,0.03)] overflow-hidden transition-opacity duration-150">
                    @include('aset._qr_table')
                </div>
            </div>

            <!-- Right Preview Column (4 cols) -->
            <div class="xl:col-span-4 space-y-4">
                <!-- Pratinjau QR Code Card -->
                <div class="bg-white rounded-xl border border-[#E7E3DC] p-5 shadow-[0_1px_2px_rgba(28,25,23,0.03)] text-center">
                    <h2 class="text-xs font-bold tracking-wider text-stone-700 uppercase">PRATINJAU QR CODE</h2>

                    @if($previewAset)
                        <p id="qr-preview-code" class="font-mono text-xs font-medium text-stone-500 mt-3">{{ $previewAset->kode_aset }}</p>

                        <div class="mt-2.5 mx-auto w-full max-w-[230px] aspect-square rounded-xl border border-[#EAE5DD] bg-[#FAF8F5] p-3 flex items-center justify-center">
                            <div id="qr-preview-canvas" class="w-full h-full flex items-center justify-center bg-white rounded-lg p-2">
                                @if(!empty($previewQrUri))
                                    <img
                                        src="{{ $previewQrUri }}"
                                        alt="QR Code {{ $previewAset->kode_aset }}"
                                        class="w-full h-full object-contain"
                                    >
                                @endif
                            </div>
                        </div>

                        <p id="qr-preview-name" class="text-[14px] font-bold text-stone-900 mt-3.5">{{ $previewAset->nama_aset }}</p>

                        <div class="mt-3 flex items-center justify-center gap-2 text-xs">
                            <a id="qr-preview-label-link" href="{{ route('qr.label', $previewAset) }}" class="rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white px-3.5 py-1.5 font-semibold transition-colors">
                                Cetak Label
                            </a>
                            <button
                                id="qr-preview-png-btn"
                                type="button"
                                class="rounded-lg border border-[#DDD7CE] bg-white hover:bg-stone-50 text-stone-700 px-3 py-1.5 font-semibold transition-colors cursor-pointer"
                            >
                                Unduh PNG
                            </button>
                            <a id="qr-preview-svg-link" href="{{ route('qr.download', $previewAset) }}" class="rounded-lg border border-[#DDD7CE] bg-white hover:bg-stone-50 text-stone-700 px-3 py-1.5 font-semibold transition-colors">
                                SVG
                            </a>
                        </div>
                    @else
                        <div class="py-12 text-xs text-stone-500">
                            Belum ada aset untuk ditampilkan.
                        </div>
                    @endif
                </div>

                <!-- Informasi Akses Card -->
                <div class="rounded-xl border border-[#EDE2D2] bg-[#FAF4EA] p-5">
                    <h3 class="text-xs font-bold tracking-wider text-[#9A5B25] uppercase mb-2">INFORMASI AKSES</h3>
                    <p class="text-[13px] text-stone-700 leading-relaxed">
                        Hanya pengguna dengan peran <strong>Manajemen</strong> yang dapat membuat, mengunduh, dan mencetak QR Code aset kantor.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Camera QR Scanner Modal -->
    <div id="qr-scanner-modal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-[1px] flex items-center justify-center p-4">
        <div class="w-full max-w-lg bg-white rounded-2xl border border-[#E7E3DC] shadow-xl overflow-hidden">
            <div class="px-5 py-4 bg-[#FAF9F7] border-b border-[#EFECE6] flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-[#5A4232] text-white flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm font-bold text-stone-900">Pindai QR Code Aset</h3>
                        <p class="text-[11.5px] text-stone-500">Arahkan kamera ke stiker QR Code pada fisik aset.</p>
                    </div>
                </div>
                <button type="button" id="close-qr-scanner-btn" class="px-2.5 py-1 rounded-lg text-xs font-semibold text-stone-500 hover:text-stone-900 hover:bg-stone-100 cursor-pointer">
                    Tutup &times;
                </button>
            </div>

            <div class="p-5 space-y-4">
                <!-- Camera Selection -->
                <div id="qr-camera-controls" class="hidden flex items-center gap-2">
                    <select id="qr-camera-select" class="flex-1 rounded-lg border border-[#DDD7CE] bg-white px-3 py-1.5 text-xs text-stone-700"></select>
                    <button type="button" id="qr-restart-camera-btn" class="rounded-lg border border-[#DDD7CE] bg-[#FAF9F7] hover:bg-stone-100 px-3 py-1.5 text-xs font-semibold text-stone-700 cursor-pointer">
                        Muat Ulang Kamera
                    </button>
                </div>

                <!-- Camera Viewport -->
                <div class="rounded-xl border border-[#E7E3DC] bg-stone-950 overflow-hidden min-h-[240px] flex flex-col items-center justify-center relative">
                    <div id="qr-reader-region" class="w-full"></div>
                    <p id="qr-scanner-status" class="text-xs text-stone-300 px-4 py-6 text-center">
                        Menyiapkan kamera browser...
                    </p>
                </div>

                <!-- Scan Result Box -->
                <div id="qr-scan-result" class="hidden rounded-xl border p-4 text-xs space-y-2.5"></div>

                <!-- Fallback: Upload QR Image or Manual Asset Code -->
                <div class="pt-3 border-t border-[#EFECE6] grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="flex items-center justify-center gap-2 rounded-lg border border-dashed border-[#D6CFC5] bg-[#FAF6F1] hover:bg-[#F3EDE5] px-3 py-2 text-xs font-semibold text-stone-700 cursor-pointer transition-colors">
                        <input id="qr-file-input" type="file" accept="image/*" class="hidden">
                        <span>Pindai dari Gambar QR</span>
                    </label>

                    <form id="qr-manual-form" class="flex gap-1.5">
                        <input id="qr-manual-input" type="text" placeholder="Ketik kode aset..." class="flex-1 min-w-0 rounded-lg border border-[#DDD7CE] px-3 py-1.5 text-xs text-stone-800">
                        <button type="submit" class="rounded-lg bg-[#5A4232] text-white px-3 py-1.5 text-xs font-semibold cursor-pointer">Cek</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('qr-filter-form');
            const searchInput = document.getElementById('qr-search-input');
            const lokasiSelect = document.getElementById('qr-lokasi-select');
            const kategoriSelect = document.getElementById('qr-kategori-select');
            const statusSelect = document.getElementById('qr-status-select');
            const container = document.getElementById('qr-table-container');

            const previewCode = document.getElementById('qr-preview-code');
            const previewName = document.getElementById('qr-preview-name');
            const previewCanvas = document.getElementById('qr-preview-canvas');
            const previewLabelLink = document.getElementById('qr-preview-label-link');
            const previewSvgLink = document.getElementById('qr-preview-svg-link');
            const previewPngBtn = document.getElementById('qr-preview-png-btn');

            let currentPreview = {
                kode: @json($previewAset?->kode_aset ?? ''),
                nama: @json($previewAset?->nama_aset ?? ''),
                url: @json($previewAset ? route('aset.show', $previewAset) : ''),
                labelUrl: @json($previewAset ? route('qr.label', $previewAset) : ''),
                downloadUrl: @json($previewAset ? route('qr.download', $previewAset) : ''),
            };

            function renderPreview(item) {
                if (!item || !item.url || !previewCanvas) return;
                currentPreview = item;
                if (previewCode) previewCode.textContent = item.kode;
                if (previewName) previewName.textContent = item.nama;
                if (previewLabelLink) previewLabelLink.href = item.labelUrl;
                if (previewSvgLink) previewSvgLink.href = item.downloadUrl;

                if (item.downloadUrl) {
                    previewCanvas.innerHTML = '';
                    const img = document.createElement('img');
                    img.src = `${item.downloadUrl}?inline=1`;
                    img.alt = `QR Code ${item.kode}`;
                    img.className = 'w-full h-full object-contain';
                    previewCanvas.appendChild(img);
                } else if (window.renderQrCanvas) {
                    window.renderQrCanvas(previewCanvas, item.url, 186);
                }
            }

            if (currentPreview.url && !previewCanvas?.querySelector('img')) {
                renderPreview(currentPreview);
            }

            previewPngBtn?.addEventListener('click', () => {
                if (currentPreview.url && window.downloadQrPng) {
                    window.downloadQrPng(currentPreview.url, `${currentPreview.kode || 'qr-aset'}.png`);
                }
            });

            function selectRow(row) {
                if (!row) return;
                container?.querySelectorAll('[data-qr-row]').forEach((el) => {
                    el.classList.remove('bg-[#FAF6F1]');
                });
                row.classList.add('bg-[#FAF6F1]');

                renderPreview({
                    kode: row.dataset.kode || '',
                    nama: row.dataset.nama || '',
                    url: row.dataset.url || '',
                    labelUrl: row.dataset.labelUrl || '',
                    downloadUrl: row.dataset.downloadUrl || '',
                });
            }

            container?.addEventListener('click', (e) => {
                const pageLink = e.target.closest('nav[aria-label="Pagination"] a');
                if (pageLink) {
                    e.preventDefault();
                    applyFilters(pageLink.href);
                    return;
                }

                // Ignore clicks on <a> (print/download) so their default link works
                if (e.target.closest('a')) return;

                const row = e.target.closest('[data-qr-row]');
                if (row) {
                    selectRow(row);
                }
            });

            if (!form || !container) return;

            let debounceTimer = null;
            let activeController = null;

            function buildParams(extraPageUrl) {
                if (extraPageUrl) {
                    return new URL(extraPageUrl, window.location.origin).searchParams;
                }

                const params = new URLSearchParams();
                const formData = new FormData(form);
                for (const [key, value] of formData.entries()) {
                    const trimmed = String(value).trim();
                    if (trimmed !== '') {
                        params.set(key, trimmed);
                    }
                }
                return params;
            }

            async function applyFilters(pageUrl = null) {
                const params = buildParams(pageUrl);
                const cleanQuery = params.toString();
                const cleanUrl = cleanQuery ? `${form.action}?${cleanQuery}` : form.action;

                params.set('partial', '1');
                const fetchUrl = `${form.action}?${params.toString()}`;

                if (activeController) {
                    activeController.abort();
                }
                activeController = new AbortController();
                container.classList.add('opacity-60');

                try {
                    const res = await fetch(fetchUrl, {
                        signal: activeController.signal,
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    });
                    if (!res.ok) throw new Error('Network error');
                    container.innerHTML = await res.text();
                    window.history.replaceState({}, '', cleanUrl);

                    const firstRow = container.querySelector('[data-qr-row]');
                    if (firstRow) {
                        selectRow(firstRow);
                    }
                } catch (err) {
                    if (err.name !== 'AbortError') {
                        window.location.href = cleanUrl;
                    }
                } finally {
                    container.classList.remove('opacity-60');
                }
            }

            lokasiSelect?.addEventListener('change', () => applyFilters());
            kategoriSelect?.addEventListener('change', () => applyFilters());
            statusSelect?.addEventListener('change', () => applyFilters());

            searchInput?.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => applyFilters(), 220);
            });

            form.addEventListener('submit', (e) => {
                e.preventDefault();
                clearTimeout(debounceTimer);
                applyFilters();
            });

            // Camera QR Scanner Modal
            const modal = document.getElementById('qr-scanner-modal');
            const openScanBtn = document.getElementById('open-qr-scanner-btn');
            const closeScanBtn = document.getElementById('close-qr-scanner-btn');
            const cameraControls = document.getElementById('qr-camera-controls');
            const cameraSelect = document.getElementById('qr-camera-select');
            const restartCameraBtn = document.getElementById('qr-restart-camera-btn');
            const scannerStatus = document.getElementById('qr-scanner-status');
            const scanResult = document.getElementById('qr-scan-result');
            const qrFileInput = document.getElementById('qr-file-input');
            const qrManualForm = document.getElementById('qr-manual-form');
            const qrManualInput = document.getElementById('qr-manual-input');
            const lookupEndpoint = @json(route('qr.lookup'));

            let html5Qr = null;
            let isScanning = false;

            async function stopCamera() {
                if (html5Qr && isScanning) {
                    try {
                        await html5Qr.stop();
                    } catch (_) {}
                }
                isScanning = false;
            }

            async function startCamera(cameraIdOrConfig) {
                if (!window.Html5Qrcode) {
                    if (scannerStatus) {
                        scannerStatus.classList.remove('hidden');
                        scannerStatus.textContent = 'Library scanner belum dimuat. Silakan muat ulang halaman.';
                    }
                    return;
                }

                await stopCamera();

                if (!html5Qr) {
                    html5Qr = new window.Html5Qrcode('qr-reader-region');
                }

                if (scannerStatus) {
                    scannerStatus.classList.remove('hidden');
                    scannerStatus.textContent = 'Mengaktifkan kamera...';
                }

                try {
                    await html5Qr.start(
                        cameraIdOrConfig,
                        { fps: 10, qrbox: { width: 220, height: 220 } },
                        async (decodedText) => {
                            await stopCamera();
                            if (scannerStatus) {
                                scannerStatus.classList.remove('hidden');
                                scannerStatus.textContent = 'QR Code terdeteksi! Mencocokkan aset...';
                            }
                            await lookupScannedText(decodedText);
                        },
                        () => {}
                    );
                    isScanning = true;
                    scannerStatus?.classList.add('hidden');
                } catch (err) {
                    isScanning = false;
                    if (scannerStatus) {
                        scannerStatus.classList.remove('hidden');
                        scannerStatus.textContent = 'Kamera tidak dapat diakses (pastikan izin kamera diizinkan atau gunakan fitur "Pindai dari Gambar QR" / cari kode manual di bawah).';
                    }
                }
            }

            async function initCamerasAndStart() {
                scanResult?.classList.add('hidden');
                if (!window.Html5Qrcode) return;

                try {
                    const devices = await window.Html5Qrcode.getCameras();
                    if (devices && devices.length > 0 && cameraSelect && cameraControls) {
                        cameraSelect.innerHTML = '';
                        devices.forEach((cam, idx) => {
                            const opt = document.createElement('option');
                            opt.value = cam.id;
                            opt.textContent = cam.label || `Kamera ${idx + 1}`;
                            cameraSelect.appendChild(opt);
                        });
                        cameraControls.classList.remove('hidden');
                        const preferred = devices.find((d) => /back|rear|environment/i.test(d.label || '')) || devices[0];
                        cameraSelect.value = preferred.id;
                        await startCamera(preferred.id);
                    } else {
                        cameraControls?.classList.add('hidden');
                        await startCamera({ facingMode: 'environment' });
                    }
                } catch (_) {
                    cameraControls?.classList.add('hidden');
                    await startCamera({ facingMode: 'environment' });
                }
            }

            async function lookupScannedText(rawText) {
                if (!scanResult) return;
                scanResult.classList.remove('hidden');
                scanResult.className = 'rounded-xl border border-stone-200 bg-stone-50 p-4 text-xs text-stone-700';
                scanResult.textContent = 'Mencari data aset...';

                try {
                    const res = await fetch(`${lookupEndpoint}?q=${encodeURIComponent(rawText)}`, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    });
                    const data = await res.json();

                    if (!res.ok || !data.found) {
                        scanResult.className = 'rounded-xl border border-red-200 bg-red-50 p-4 text-xs text-red-800 space-y-2.5';
                        scanResult.innerHTML = '';
                        const p = document.createElement('p');
                        p.className = 'font-semibold';
                        p.textContent = data.message || 'QR Code tidak dikenali sebagai aset kantor.';
                        const retryBtn = document.createElement('button');
                        retryBtn.type = 'button';
                        retryBtn.className = 'rounded-lg bg-white border border-red-200 px-3 py-1.5 font-semibold text-red-800 cursor-pointer';
                        retryBtn.textContent = 'Pindai Lagi';
                        retryBtn.addEventListener('click', initCamerasAndStart);
                        scanResult.appendChild(p);
                        scanResult.appendChild(retryBtn);
                        return;
                    }

                    // Update right preview panel too
                    renderPreview({
                        kode: data.aset.kode_aset,
                        nama: data.aset.nama_aset,
                        url: data.redirect_url,
                        labelUrl: data.label_url,
                        downloadUrl: data.download_url,
                    });

                    scanResult.className = 'rounded-xl border border-emerald-200 bg-emerald-50/70 p-4 text-xs text-stone-800 space-y-3';
                    scanResult.innerHTML = '';

                    const header = document.createElement('div');
                    header.className = 'flex items-start justify-between gap-2';
                    const left = document.createElement('div');
                    const codeEl = document.createElement('p');
                    codeEl.className = 'font-mono font-bold text-emerald-800';
                    codeEl.textContent = data.aset.kode_aset;
                    const nameEl = document.createElement('p');
                    nameEl.className = 'text-sm font-bold text-stone-900 mt-0.5';
                    nameEl.textContent = data.aset.nama_aset;
                    const metaEl = document.createElement('p');
                    metaEl.className = 'text-stone-600 mt-0.5';
                    metaEl.textContent = `${data.aset.kategori} • ${data.aset.lokasi} • Kondisi: ${data.aset.kondisi}`;
                    left.appendChild(codeEl);
                    left.appendChild(nameEl);
                    left.appendChild(metaEl);

                    const badge = document.createElement('span');
                    badge.className = 'px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-semibold shrink-0';
                    badge.textContent = data.aset.status;

                    header.appendChild(left);
                    header.appendChild(badge);

                    const actions = document.createElement('div');
                    actions.className = 'flex flex-wrap items-center gap-2 pt-1';

                    const detailLink = document.createElement('a');
                    detailLink.href = data.redirect_url;
                    detailLink.className = 'rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white px-3.5 py-1.5 font-semibold transition-colors';
                    detailLink.textContent = 'Buka Detail Aset →';

                    const rescanBtn = document.createElement('button');
                    rescanBtn.type = 'button';
                    rescanBtn.className = 'rounded-lg border border-[#DDD7CE] bg-white hover:bg-stone-50 text-stone-700 px-3 py-1.5 font-semibold cursor-pointer';
                    rescanBtn.textContent = 'Pindai Lagi';
                    rescanBtn.addEventListener('click', initCamerasAndStart);

                    actions.appendChild(detailLink);
                    actions.appendChild(rescanBtn);

                    scanResult.appendChild(header);
                    scanResult.appendChild(actions);
                } catch (_) {
                    scanResult.className = 'rounded-xl border border-red-200 bg-red-50 p-4 text-xs text-red-800';
                    scanResult.textContent = 'Gagal memeriksa QR Code. Silakan coba lagi.';
                }
            }

            openScanBtn?.addEventListener('click', () => {
                modal?.classList.remove('hidden');
                initCamerasAndStart();
            });

            async function closeModal() {
                await stopCamera();
                modal?.classList.add('hidden');
            }

            closeScanBtn?.addEventListener('click', closeModal);
            modal?.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });

            cameraSelect?.addEventListener('change', () => {
                if (cameraSelect.value) startCamera(cameraSelect.value);
            });
            restartCameraBtn?.addEventListener('click', () => {
                if (cameraSelect?.value) {
                    startCamera(cameraSelect.value);
                } else {
                    initCamerasAndStart();
                }
            });

            qrFileInput?.addEventListener('change', async function () {
                const file = this.files && this.files[0];
                if (!file || !window.Html5Qrcode) return;
                await stopCamera();
                if (!html5Qr) {
                    html5Qr = new window.Html5Qrcode('qr-reader-region');
                }
                try {
                    const decoded = await html5Qr.scanFile(file, false);
                    await lookupScannedText(decoded);
                } catch (_) {
                    if (scanResult) {
                        scanResult.classList.remove('hidden');
                        scanResult.className = 'rounded-xl border border-red-200 bg-red-50 p-4 text-xs text-red-800';
                        scanResult.textContent = 'Tidak ditemukan QR Code yang terbaca pada gambar tersebut.';
                    }
                } finally {
                    this.value = '';
                }
            });

            qrManualForm?.addEventListener('submit', (e) => {
                e.preventDefault();
                const val = (qrManualInput?.value || '').trim();
                if (val) {
                    stopCamera();
                    lookupScannedText(val);
                }
            });
        });
    </script>
@endpush

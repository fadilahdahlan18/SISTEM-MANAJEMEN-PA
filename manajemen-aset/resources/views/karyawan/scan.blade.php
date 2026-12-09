@extends('layouts.app')

@section('title', 'Scan QR Aset')

@section('content')
    <div class="max-w-5xl mx-auto space-y-5">
        <div>
            <h1 class="text-2xl sm:text-[28px] font-bold tracking-tight text-stone-900 leading-tight">Scan QR Code Aset</h1>
            <p class="text-[13.5px] text-stone-500 mt-0.5">
                Arahkan kamera ke label stiker QR Code pada aset untuk memeriksa identitas, kondisi, dan lokasi unit secara cepat.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            <!-- Left: Camera Scanner & Manual Fallback -->
            <div class="lg:col-span-7 bg-white rounded-xl border border-[#E7E3DC] p-5 shadow-[0_1px_2px_rgba(28,25,23,0.03)] space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-stone-700">Pemindai Kamera</h2>
                    <div class="flex items-center gap-2">
                        <button type="button" id="k-start-camera-btn" class="rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white px-3.5 py-1.5 text-xs font-semibold cursor-pointer transition-colors">
                            Aktifkan Kamera
                        </button>
                        <button type="button" id="k-stop-camera-btn" class="hidden rounded-lg border border-[#DDD7CE] bg-white hover:bg-stone-50 text-stone-700 px-3 py-1.5 text-xs font-semibold cursor-pointer">
                            Hentikan
                        </button>
                    </div>
                </div>

                <div id="k-camera-controls" class="hidden flex items-center gap-2">
                    <select id="k-camera-select" class="flex-1 rounded-lg border border-[#DDD7CE] bg-white px-3 py-1.5 text-xs text-stone-700"></select>
                </div>

                <div class="rounded-xl border border-[#E7E3DC] bg-stone-950 overflow-hidden min-h-[260px] flex flex-col items-center justify-center relative">
                    <div id="k-qr-reader" class="w-full"></div>
                    <p id="k-scanner-status" class="text-xs text-stone-300 px-6 py-8 text-center">
                        Menyiapkan kamera browser...
                    </p>
                </div>

                <div class="pt-3 border-t border-[#EFECE6] grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="flex items-center justify-center gap-2 rounded-lg border border-dashed border-[#D6CFC5] bg-[#FAF6F1] hover:bg-[#F3EDE5] px-3 py-2.5 text-xs font-semibold text-stone-700 cursor-pointer transition-colors">
                        <input id="k-qr-file-input" type="file" accept="image/*" class="hidden">
                        <span>Pindai dari Gambar QR</span>
                    </label>

                    <form id="k-qr-manual-form" class="flex gap-1.5">
                        <input id="k-qr-manual-input" type="text" placeholder="Ketik kode aset (mis. INIT-...)" class="flex-1 min-w-0 rounded-lg border border-[#DDD7CE] px-3 py-2 text-xs text-stone-800">
                        <button type="submit" class="rounded-lg bg-[#231E1C] text-white px-3.5 py-2 text-xs font-semibold cursor-pointer">Cek</button>
                    </form>
                </div>
            </div>

            <!-- Right: Scan Result Panel -->
            <div class="lg:col-span-5 bg-white rounded-xl border border-[#E7E3DC] p-5 shadow-[0_1px_2px_rgba(28,25,23,0.03)] space-y-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-stone-700">Hasil Pemindaian</h2>

                <div id="k-scan-placeholder" class="rounded-xl border border-dashed border-[#DDD7CE] bg-[#FAF9F7] p-6 text-center space-y-2">
                    <p class="text-sm font-semibold text-stone-800">Menunggu Pemindaian QR Code</p>
                    <p class="text-xs text-stone-500 leading-relaxed">
                        Setelah QR Code terbaca, detail unit aset akan langsung tampil di sini beserta tautan untuk melihat rincian atau melaporkan kendala.
                    </p>
                </div>

                <div id="k-scan-result" class="hidden rounded-xl border p-4 text-xs space-y-3"></div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const lookupEndpoint = @json(route('qr.lookup'));
            const layananBaseUrl = @json(route('karyawan.layanan.index'));
            const statusEl = document.getElementById('k-scanner-status');
            const cameraControls = document.getElementById('k-camera-controls');
            const cameraSelect = document.getElementById('k-camera-select');
            const startBtn = document.getElementById('k-start-camera-btn');
            const stopBtn = document.getElementById('k-stop-camera-btn');
            const fileInput = document.getElementById('k-qr-file-input');
            const manualForm = document.getElementById('k-qr-manual-form');
            const manualInput = document.getElementById('k-qr-manual-input');
            const placeholderEl = document.getElementById('k-scan-placeholder');
            const resultEl = document.getElementById('k-scan-result');

            let html5Qr = null;
            let isScanning = false;

            async function stopCamera() {
                if (html5Qr && isScanning) {
                    try {
                        await html5Qr.stop();
                    } catch (_) {}
                    isScanning = false;
                }
                stopBtn?.classList.add('hidden');
                startBtn?.classList.remove('hidden');
            }

            async function startCamera(cameraIdOrConfig) {
                if (!window.Html5Qrcode) {
                    if (statusEl) statusEl.textContent = 'Pustaka scanner QR belum tersedia.';
                    return;
                }

                await stopCamera();
                if (!html5Qr) {
                    html5Qr = new window.Html5Qrcode('k-qr-reader');
                }

                if (statusEl) {
                    statusEl.classList.remove('hidden');
                    statusEl.textContent = 'Mengaktifkan kamera...';
                }

                try {
                    await html5Qr.start(
                        cameraIdOrConfig,
                        { fps: 10, qrbox: { width: 220, height: 220 } },
                        async (decodedText) => {
                            await stopCamera();
                            if (statusEl) {
                                statusEl.classList.remove('hidden');
                                statusEl.textContent = 'QR Code terdeteksi! Mencocokkan data aset...';
                            }
                            await lookupScannedText(decodedText);
                        },
                        () => {}
                    );
                    isScanning = true;
                    statusEl?.classList.add('hidden');
                    startBtn?.classList.add('hidden');
                    stopBtn?.classList.remove('hidden');
                } catch (_) {
                    isScanning = false;
                    if (statusEl) {
                        statusEl.classList.remove('hidden');
                        statusEl.textContent = 'Kamera tidak dapat diakses. Izinkan akses kamera browser atau gunakan unggah gambar QR / input kode manual.';
                    }
                }
            }

            async function initCameras() {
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
                        await startCamera({ facingMode: 'environment' });
                    }
                } catch (_) {
                    await startCamera({ facingMode: 'environment' });
                }
            }

            async function lookupScannedText(rawText) {
                if (!resultEl) return;
                placeholderEl?.classList.add('hidden');
                resultEl.classList.remove('hidden');
                resultEl.className = 'rounded-xl border border-stone-200 bg-stone-50 p-4 text-xs text-stone-700';
                resultEl.textContent = 'Mencari data aset...';

                try {
                    const res = await fetch(`${lookupEndpoint}?q=${encodeURIComponent(rawText)}`, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    });
                    const data = await res.json();

                    if (!res.ok || !data.found) {
                        resultEl.className = 'rounded-xl border border-red-200 bg-red-50 p-4 text-xs text-red-800 space-y-2';
                        resultEl.textContent = data.message || 'QR Code tidak cocok dengan aset kantor yang terdaftar.';
                        return;
                    }

                    resultEl.className = 'rounded-xl border border-emerald-200 bg-emerald-50/70 p-4 text-xs text-stone-800 space-y-3';
                    resultEl.innerHTML = '';

                    const codeEl = document.createElement('p');
                    codeEl.className = 'font-mono font-bold text-emerald-800';
                    codeEl.textContent = data.aset.kode_aset;

                    const nameEl = document.createElement('p');
                    nameEl.className = 'text-base font-bold text-stone-900';
                    nameEl.textContent = data.aset.nama_aset;

                    const metaEl = document.createElement('p');
                    metaEl.className = 'text-stone-600';
                    metaEl.textContent = `${data.aset.kategori} • ${data.aset.lokasi} • Kondisi: ${data.aset.kondisi} • Status: ${data.aset.status}`;

                    const actions = document.createElement('div');
                    actions.className = 'flex flex-wrap gap-2 pt-2';

                    const detailLink = document.createElement('a');
                    detailLink.href = data.redirect_url;
                    detailLink.className = 'rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white px-3.5 py-2 font-semibold transition-colors';
                    detailLink.textContent = 'Buka Detail Aset →';

                    const reportLink = document.createElement('a');
                    reportLink.href = `${layananBaseUrl}?tab=kerusakan&aset_id=${data.aset.id}`;
                    reportLink.className = 'rounded-lg border border-[#DDD7CE] bg-white hover:bg-stone-50 text-stone-800 px-3.5 py-2 font-semibold transition-colors';
                    reportLink.textContent = 'Lapor Kendala';

                    actions.appendChild(detailLink);
                    actions.appendChild(reportLink);

                    resultEl.appendChild(codeEl);
                    resultEl.appendChild(nameEl);
                    resultEl.appendChild(metaEl);
                    resultEl.appendChild(actions);
                } catch (_) {
                    resultEl.className = 'rounded-xl border border-red-200 bg-red-50 p-4 text-xs text-red-800';
                    resultEl.textContent = 'Gagal memeriksa QR Code. Silakan coba lagi.';
                }
            }

            startBtn?.addEventListener('click', initCameras);
            stopBtn?.addEventListener('click', stopCamera);
            cameraSelect?.addEventListener('change', () => {
                if (cameraSelect.value) startCamera(cameraSelect.value);
            });

            fileInput?.addEventListener('change', async function () {
                const file = this.files && this.files[0];
                if (!file || !window.Html5Qrcode) return;
                await stopCamera();
                if (!html5Qr) html5Qr = new window.Html5Qrcode('k-qr-reader');
                try {
                    const decoded = await html5Qr.scanFile(file, false);
                    await lookupScannedText(decoded);
                } catch (_) {
                    placeholderEl?.classList.add('hidden');
                    resultEl.classList.remove('hidden');
                    resultEl.className = 'rounded-xl border border-red-200 bg-red-50 p-4 text-xs text-red-800';
                    resultEl.textContent = 'Tidak ditemukan QR Code yang terbaca pada gambar tersebut.';
                } finally {
                    this.value = '';
                }
            });

            manualForm?.addEventListener('submit', (e) => {
                e.preventDefault();
                const val = (manualInput?.value || '').trim();
                if (val) {
                    stopCamera();
                    lookupScannedText(val);
                }
            });

            initCameras();
        });
    </script>
@endpush

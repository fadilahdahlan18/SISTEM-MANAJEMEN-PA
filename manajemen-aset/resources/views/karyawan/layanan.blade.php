@extends('layouts.app')

@section('title', 'Pengajuan layanan')

@section('content')
    <div class="max-w-[1440px] mx-auto space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-[28px] font-bold tracking-tight text-stone-900 leading-tight">Pengajuan Layanan</h1>
                <p class="text-[13.5px] text-stone-500 mt-0.5">
                    Laporkan kerusakan/servis unit aset atau ajukan kebutuhan layanan &amp; perangkat kerja baru ke tim Manajemen.
                </p>
            </div>

            <div class="inline-flex rounded-xl bg-white border border-[#E7E3DC] p-1 shadow-2xs self-start">
                <a
                    href="{{ route('karyawan.layanan.index', ['tab' => 'kerusakan']) }}"
                    class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors {{ $activeTab === 'kerusakan' ? 'bg-[#231E1C] text-white' : 'text-stone-600 hover:text-stone-900' }}"
                >
                    Lapor Kerusakan / Servis
                </a>
                <a
                    href="{{ route('karyawan.layanan.index', ['tab' => 'permintaan']) }}"
                    class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors {{ $activeTab === 'permintaan' ? 'bg-[#231E1C] text-white' : 'text-stone-600 hover:text-stone-900' }}"
                >
                    Ajukan Kebutuhan Aset
                </a>
            </div>
        </div>

        @if($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-900 space-y-1">
                @foreach($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
            @if($activeTab === 'kerusakan')
                <!-- Form Lapor Kerusakan -->
                <form method="POST" action="{{ route('karyawan.layanan.kerusakan.store') }}" enctype="multipart/form-data" class="xl:col-span-5 bg-white rounded-xl border border-[#E7E3DC] p-5 shadow-[0_1px_2px_rgba(28,25,23,0.03)] space-y-4 text-sm">
                    @csrf
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-stone-700">Lapor Kendala / Servis Aset</h2>
                        <p class="text-[12px] text-stone-500 mt-0.5">Laporan akan langsung masuk ke daftar Pemeliharaan Manajemen.</p>
                    </div>

                    <div>
                        <label for="aset_id" class="block text-xs font-semibold text-stone-600 mb-1">Unit Aset Bermasalah *</label>
                        <select id="aset_id" name="aset_id" required class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-800">
                            <option value="">Pilih aset...</option>
                            @foreach($asetPilihan as $aset)
                                <option value="{{ $aset->id }}" @selected(old('aset_id', $selectedAsetId) == $aset->id)>
                                    {{ $aset->kode_aset }} — {{ $aset->nama_aset }} ({{ $aset->lokasi?->nama_lokasi ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="deskripsi_kendala" class="block text-xs font-semibold text-stone-600 mb-1">Deskripsi Kendala / Kerusakan *</label>
                        <textarea
                            id="deskripsi_kendala"
                            name="deskripsi_kendala"
                            rows="4"
                            required
                            placeholder="Jelaskan keluhan unit (contoh: baterai cepat habis, engsel laptop longgar, printer macet...)"
                            class="w-full rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] px-3 py-2 text-[13px] text-stone-800"
                        >{{ old('deskripsi_kendala') }}</textarea>
                    </div>

                    <div>
                        <label for="foto_bukti" class="block text-xs font-semibold text-stone-600 mb-1">Foto Kondisi (Opsional, JPG/PNG/WEBP)</label>
                        <input id="foto_bukti" type="file" name="foto_bukti" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded-lg border border-[#DDD7CE] bg-[#FAF9F7] px-3 py-2 text-xs text-stone-700">
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-[#5A4232] hover:bg-[#493427] text-white py-2.5 text-[13px] font-semibold transition-colors cursor-pointer">
                        Kirim Laporan Kerusakan
                    </button>
                </form>

                <!-- Riwayat Laporan Kerusakan Saya -->
                <div class="xl:col-span-7 bg-white rounded-xl border border-[#E7E3DC] shadow-[0_1px_2px_rgba(28,25,23,0.03)] overflow-hidden">
                    <div class="px-5 py-4 border-b border-[#EFECE6]">
                        <h3 class="text-[15px] font-bold text-stone-900">Riwayat Laporan Kerusakan Saya</h3>
                        <p class="text-[12px] text-stone-500">Pantau status penanganan perbaikan oleh tim Manajemen / Teknisi.</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-[13px]">
                            <thead>
                                <tr class="border-b border-[#EFECE6] bg-[#FAF9F7] text-[12px] font-semibold text-stone-600">
                                    <th class="py-3 pl-5 pr-3">Tanggal</th>
                                    <th class="py-3 px-3">Aset</th>
                                    <th class="py-3 px-3">Kendala</th>
                                    <th class="py-3 px-3">Tindakan</th>
                                    <th class="py-3 pl-3 pr-5 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F3F0EB]">
                                @forelse($laporanKerusakanSaya as $laporan)
                                    <tr class="hover:bg-[#FAF9F7]">
                                        <td class="py-3 pl-5 pr-3 whitespace-nowrap text-stone-600">
                                            {{ $laporan->tanggal_maintenance->locale('id')->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="py-3 px-3">
                                            <p class="font-medium text-stone-900">{{ $laporan->aset?->nama_aset ?? '-' }}</p>
                                            <span class="font-mono text-[11px] text-stone-500">{{ $laporan->aset?->kode_aset ?? '-' }}</span>
                                        </td>
                                        <td class="py-3 px-3 text-stone-600">{{ $laporan->deskripsi_kendala }}</td>
                                        <td class="py-3 px-3 text-stone-600">{{ $laporan->tindakan_perbaikan ?: '-' }}</td>
                                        <td class="py-3 pl-3 pr-5 text-right whitespace-nowrap">
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11.5px] font-medium {{ $laporan->status_pekerjaan === 'selesai' ? 'bg-[#EDF5E8] text-[#43722E]' : ($laporan->status_pekerjaan === 'dalam_proses' ? 'bg-[#FEF5D8] text-[#9A6E14]' : 'bg-stone-100 text-stone-700') }}">
                                                {{ ucfirst(str_replace('_', ' ', $laporan->status_pekerjaan)) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-10 text-center text-stone-500">
                                            Belum ada laporan kerusakan yang Anda kirim.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <!-- Form Ajukan Kebutuhan Aset / Layanan -->
                <form method="POST" action="{{ route('karyawan.layanan.permintaan.store') }}" class="xl:col-span-5 bg-white rounded-xl border border-[#E7E3DC] p-5 shadow-[0_1px_2px_rgba(28,25,23,0.03)] space-y-4 text-sm">
                    @csrf
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-stone-700">Ajukan Kebutuhan Aset Baru</h2>
                        <p class="text-[12px] text-stone-500 mt-0.5">Pengajuan akan diteruskan ke modul Pengadaan untuk ditinjau Manajemen.</p>
                    </div>

                    <div>
                        <label for="judul_kegiatan" class="block text-xs font-semibold text-stone-600 mb-1">Judul Kebutuhan Layanan *</label>
                        <input
                            id="judul_kegiatan"
                            type="text"
                            name="judul_kegiatan"
                            value="{{ old('judul_kegiatan') }}"
                            required
                            placeholder="Contoh: Pengajuan Mouse Wireless & Stand Laptop"
                            class="w-full rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] px-3 py-2 text-[13px] text-stone-800"
                        >
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label for="nama_barang" class="block text-xs font-semibold text-stone-600 mb-1">Nama Perangkat / Aset *</label>
                            <input
                                id="nama_barang"
                                type="text"
                                name="nama_barang"
                                value="{{ old('nama_barang') }}"
                                required
                                placeholder="Contoh: Mouse Logitech MX"
                                class="w-full rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] px-3 py-2 text-[13px] text-stone-800"
                            >
                        </div>
                        <div>
                            <label for="jumlah_unit" class="block text-xs font-semibold text-stone-600 mb-1">Jumlah *</label>
                            <input
                                id="jumlah_unit"
                                type="number"
                                name="jumlah_unit"
                                min="1"
                                max="50"
                                value="{{ old('jumlah_unit', 1) }}"
                                required
                                class="w-full rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] px-3 py-2 text-[13px] text-stone-800"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="spesifikasi" class="block text-xs font-semibold text-stone-600 mb-1">Alasan / Spesifikasi yang Dibutuhkan</label>
                        <textarea
                            id="spesifikasi"
                            name="spesifikasi"
                            rows="3"
                            placeholder="Jelaskan kebutuhan operasional atau spesifikasi barang yang diajukan (opsional)"
                            class="w-full rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] px-3 py-2 text-[13px] text-stone-800"
                        >{{ old('spesifikasi') }}</textarea>
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-[#5A4232] hover:bg-[#493427] text-white py-2.5 text-[13px] font-semibold transition-colors cursor-pointer">
                        Kirim Pengajuan Layanan
                    </button>
                </form>

                <!-- Riwayat Pengajuan Aset Saya -->
                <div class="xl:col-span-7 bg-white rounded-xl border border-[#E7E3DC] shadow-[0_1px_2px_rgba(28,25,23,0.03)] overflow-hidden">
                    <div class="px-5 py-4 border-b border-[#EFECE6]">
                        <h3 class="text-[15px] font-bold text-stone-900">Riwayat Pengajuan Layanan Saya</h3>
                        <p class="text-[12px] text-stone-500">Daftar permintaan kebutuhan aset yang telah Anda ajukan.</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-[13px]">
                            <thead>
                                <tr class="border-b border-[#EFECE6] bg-[#FAF9F7] text-[12px] font-semibold text-stone-600">
                                    <th class="py-3 pl-5 pr-3">Nomor</th>
                                    <th class="py-3 px-3">Kebutuhan &amp; Barang</th>
                                    <th class="py-3 px-3">Tanggal</th>
                                    <th class="py-3 px-3">Jumlah</th>
                                    <th class="py-3 pl-3 pr-5 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F3F0EB]">
                                @forelse($pengajuanAsetSaya as $pg)
                                    <tr class="hover:bg-[#FAF9F7]">
                                        <td class="py-3 pl-5 pr-3 font-mono text-xs text-stone-700 whitespace-nowrap">{{ $pg->nomor_pengadaan }}</td>
                                        <td class="py-3 px-3">
                                            <p class="font-medium text-stone-900">{{ $pg->judul_kegiatan }}</p>
                                            <p class="text-xs text-stone-500">{{ $pg->details->pluck('nama_barang')->implode(', ') }}</p>
                                        </td>
                                        <td class="py-3 px-3 whitespace-nowrap text-stone-600">{{ $pg->tanggal_pengadaan->locale('id')->translatedFormat('d M Y') }}</td>
                                        <td class="py-3 px-3 whitespace-nowrap tabular-nums text-stone-700">{{ $pg->details->sum('jumlah_unit') }} unit</td>
                                        <td class="py-3 pl-3 pr-5 text-right whitespace-nowrap">
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11.5px] font-medium bg-stone-100 text-stone-700 capitalize">
                                                {{ str_replace('_', ' ', $pg->status_pengadaan) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-10 text-center text-stone-500">
                                            Belum ada pengajuan layanan yang Anda kirim.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

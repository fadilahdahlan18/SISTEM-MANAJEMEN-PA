@extends('layouts.app')

@section('title', 'Pengaturan Sistem')

@section('content')
    <div class="max-w-3xl mx-auto space-y-5">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-stone-900">Pengaturan Sistem</h1>
            <p class="text-sm text-stone-500 mt-1">Konfigurasi standar operasional Sistem Informasi Manajemen Aset Kantor PT INIT Solusi Digital.</p>
        </div>

        <div class="bg-white rounded-xl border border-[#E8E4DE] p-6 space-y-4 text-sm">
            <div class="flex items-center justify-between py-2 border-b border-[#F3F0EB]">
                <div>
                    <p class="font-medium text-stone-900">Nama Instansi / Perusahaan</p>
                    <p class="text-xs text-stone-500">Digunakan pada header sistem dan cetak label stiker QR</p>
                </div>
                <span class="font-semibold text-stone-800">PT INIT Solusi Digital</span>
            </div>
            <div class="flex items-center justify-between py-2 border-b border-[#F3F0EB]">
                <div>
                    <p class="font-medium text-stone-900">Format Kodefikasi Aset Otomatis</p>
                    <p class="text-xs text-stone-500">Standar penomoran unit saat registrasi aset baru</p>
                </div>
                <span class="font-mono text-xs px-2.5 py-1 rounded-md bg-[#FAF9F7] border border-[#E8E4DE]">INIT-[KODE]-[TAHUN]-[URUTAN]</span>
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 py-2 border-b border-[#F3F0EB]">
                <div>
                    <p class="font-medium text-stone-900">Jangka Waktu Simpan Aset Tidak Digunakan &amp; Rusak</p>
                    <p class="text-xs text-stone-500">Batas waktu penyimpanan sebelum data nonaktif atau rusak dibersihkan agar tidak menumpuk</p>
                </div>
                <form method="POST" action="{{ route('riwayat-aset.retensi') }}" class="flex items-center gap-2 shrink-0">
                    @csrf
                    @method('PATCH')
                    <select name="retensi_bulan" class="rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] px-3 py-1.5 text-xs font-medium text-stone-800 focus:outline-none focus:border-[#5A4232] cursor-pointer">
                        @foreach($retentionOptions as $monthsValue => $monthsLabel)
                            <option value="{{ $monthsValue }}" @selected($retensiBulan === $monthsValue)>{{ $monthsLabel }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="rounded-lg bg-[#231E1C] hover:bg-[#38312E] text-white px-3.5 py-1.5 text-xs font-semibold transition-colors cursor-pointer">
                        Simpan
                    </button>
                </form>
            </div>
            <div class="flex items-center justify-between py-2">
                <div>
                    <p class="font-medium text-stone-900">Peran Pengguna Aktif</p>
                    <p class="text-xs text-stone-500">Pembatasan akses server-side sesuai PRD v1.0</p>
                </div>
                <span class="text-xs px-2.5 py-1 rounded-full bg-[#F2F2E8] text-[#4E593D] font-medium">Manajemen &amp; Karyawan</span>
            </div>
        </div>
    </div>
@endsection

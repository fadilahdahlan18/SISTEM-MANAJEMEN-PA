@extends('layouts.app')

@section('title', 'Laporan Rekapitulasi')

@section('content')
    <div class="max-w-[1440px] mx-auto space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-stone-900">Laporan Rekapitulasi Aset</h1>
                <p class="text-sm text-stone-500 mt-1">Ringkasan inventaris, nilai perolehan, dan pengeluaran pemeliharaan.</p>
            </div>
            <button onclick="window.print()" class="no-print rounded-xl bg-[#231E1C] hover:bg-[#38312E] text-white px-4 py-2.5 text-xs font-semibold cursor-pointer">
                Cetak Laporan
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="card-elevated p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-stone-500">Total Nilai Aset (Terfilter)</p>
                <p class="text-2xl font-bold text-stone-900 mt-2 tabular-nums">Rp {{ number_format((float) $totalNilaiAset, 0, ',', '.') }}</p>
            </div>
            <div class="card-elevated p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-stone-500">Total Transaksi Pembelian</p>
                <p class="text-2xl font-bold text-stone-900 mt-2 tabular-nums">Rp {{ number_format((float) $totalPembelian, 0, ',', '.') }}</p>
            </div>
            <div class="card-elevated p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-stone-500">Akumulasi Biaya Pemeliharaan</p>
                <p class="text-2xl font-bold text-stone-900 mt-2 tabular-nums">Rp {{ number_format((float) $totalBiayaMaintenance, 0, ',', '.') }}</p>
            </div>
        </div>

        <form method="GET" action="{{ route('laporan.index') }}" class="no-print card-elevated p-4 grid grid-cols-1 sm:grid-cols-5 gap-3 text-sm">
            <select name="kategori_id" class="rounded-lg border border-[#DCD6CE] px-3 py-2">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat->id }}" @selected(request('kategori_id') == $kat->id)>{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
            <select name="lokasi_id" class="rounded-lg border border-[#DCD6CE] px-3 py-2">
                <option value="">Semua Lokasi</option>
                @foreach($lokasis as $lok)
                    <option value="{{ $lok->id }}" @selected(request('lokasi_id') == $lok->id)>{{ $lok->nama_lokasi }}</option>
                @endforeach
            </select>
            <input type="date" name="dari" value="{{ request('dari') }}" class="rounded-lg border border-[#DCD6CE] px-3 py-2">
            <input type="date" name="sampai" value="{{ request('sampai') }}" class="rounded-lg border border-[#DCD6CE] px-3 py-2">
            <button type="submit" class="rounded-lg bg-[#2B2523] text-white px-4 py-2 text-xs font-medium cursor-pointer">Terapkan Filter</button>
        </form>

        <div class="card-elevated overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-[13px]">
                    <thead>
                        <tr class="border-b border-[#EFECE6] bg-[#FAF9F7] text-xs uppercase tracking-wider text-stone-500">
                            <th class="py-3 px-4 font-semibold">Kode</th>
                            <th class="py-3 px-4 font-semibold">Nama Aset</th>
                            <th class="py-3 px-4 font-semibold">Kategori</th>
                            <th class="py-3 px-4 font-semibold">Lokasi</th>
                            <th class="py-3 px-4 font-semibold">Tgl Perolehan</th>
                            <th class="py-3 px-4 font-semibold">Harga Perolehan</th>
                            <th class="py-3 px-4 font-semibold">Kondisi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3F0EB]">
                        @foreach($asets as $aset)
                            <tr>
                                <td class="py-2.5 px-4 font-mono text-xs text-stone-600">{{ $aset->kode_aset }}</td>
                                <td class="py-2.5 px-4 font-medium text-stone-900">{{ $aset->nama_aset }}</td>
                                <td class="py-2.5 px-4 text-stone-600">{{ $aset->kategori?->nama_kategori ?? '-' }}</td>
                                <td class="py-2.5 px-4 text-stone-600">{{ $aset->lokasi?->nama_lokasi ?? '-' }}</td>
                                <td class="py-2.5 px-4 text-stone-600 whitespace-nowrap">{{ $aset->tanggal_perolehan->locale('id')->translatedFormat('d M Y') }}</td>
                                <td class="py-2.5 px-4 font-medium whitespace-nowrap">Rp {{ number_format((float) $aset->harga_perolehan, 0, ',', '.') }}</td>
                                <td class="py-2.5 px-4">{{ $aset->kondisi_label }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

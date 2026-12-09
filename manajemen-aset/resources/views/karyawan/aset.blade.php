@extends('layouts.app')

@section('title', 'Data Aset')

@section('content')
    @php
        $kondisiBadge = fn (string $k): string => match ($k) {
            'baik' => 'bg-[#EDF5E8] text-[#43722E]',
            'cukup' => 'bg-[#FEF5D8] text-[#9A6E14]',
            default => 'bg-[#FBEAE7] text-[#B14A32]',
        };

        $statusBadge = fn (string $st): string => match ($st) {
            'aktif' => 'bg-[#EDF5E8] text-[#43722E]',
            'dalam_perbaikan' => 'bg-[#FEF5D8] text-[#9A6E14]',
            'dipinjam' => 'bg-sky-50 text-sky-700',
            default => 'bg-stone-100 text-stone-600',
        };
    @endphp

    <div class="max-w-[1440px] mx-auto space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-[28px] font-bold tracking-tight text-stone-900 leading-tight">Data Aset</h1>
                <p class="text-[13.5px] text-stone-500 mt-0.5">
                    Daftar aset yang Anda gunakan, fasilitas bersama, serta direktori inventaris kantor tanpa informasi finansial.
                </p>
            </div>

            <div class="inline-flex flex-wrap rounded-xl bg-white border border-[#E7E3DC] p-1 shadow-2xs self-start">
                <a
                    href="{{ route('karyawan.aset.index', array_filter(['scope' => 'mine', 'search' => $search !== '' ? $search : null, 'kategori_id' => $kategoriId, 'lokasi_id' => $lokasiId, 'kondisi' => $kondisi !== '' ? $kondisi : null])) }}"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $scope === 'mine' ? 'bg-[#231E1C] text-white' : 'text-stone-600 hover:text-stone-900' }}"
                >
                    Aset Saya ({{ $countMine }})
                </a>
                <a
                    href="{{ route('karyawan.aset.index', array_filter(['scope' => 'shared', 'search' => $search !== '' ? $search : null, 'kategori_id' => $kategoriId, 'lokasi_id' => $lokasiId, 'kondisi' => $kondisi !== '' ? $kondisi : null])) }}"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $scope === 'shared' ? 'bg-[#231E1C] text-white' : 'text-stone-600 hover:text-stone-900' }}"
                >
                    Fasilitas Bersama ({{ $countShared }})
                </a>
                <a
                    href="{{ route('karyawan.aset.index', array_filter(['scope' => 'all', 'search' => $search !== '' ? $search : null, 'kategori_id' => $kategoriId, 'lokasi_id' => $lokasiId, 'kondisi' => $kondisi !== '' ? $kondisi : null])) }}"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $scope === 'all' ? 'bg-[#231E1C] text-white' : 'text-stone-600 hover:text-stone-900' }}"
                >
                    Semua Aset ({{ $countAll }})
                </a>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-[#E7E3DC] shadow-[0_1px_2px_rgba(28,25,23,0.03)] overflow-hidden">
            <form method="GET" action="{{ route('karyawan.aset.index') }}" class="p-4 border-b border-[#EFECE6] flex flex-col lg:flex-row items-stretch lg:items-center gap-2.5">
                <input type="hidden" name="scope" value="{{ $scope }}">

                <div class="relative flex-1 min-w-0">
                    <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari nama aset, kode aset, merek, atau lokasi..."
                        class="w-full rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] pl-9 pr-3 py-2 text-[13px] text-stone-800 placeholder:text-stone-400 focus:outline-none focus:border-[#5A4232]"
                    >
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 lg:flex items-center gap-2.5 shrink-0">
                    <select name="kategori_id" class="lg:w-44 rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-700">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id }}" @selected($kategoriId === $kat->id)>{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>

                    <select name="kondisi" class="lg:w-36 rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-700">
                        <option value="">Semua Kondisi</option>
                        <option value="baik" @selected($kondisi === 'baik')>Baik</option>
                        <option value="cukup" @selected($kondisi === 'cukup')>Cukup</option>
                        <option value="rusak" @selected($kondisi === 'rusak')>Rusak</option>
                    </select>

                    <select name="lokasi_id" class="lg:w-44 rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-700">
                        <option value="">Semua Lokasi</option>
                        @foreach($lokasis as $lok)
                            <option value="{{ $lok->id }}" @selected($lokasiId === $lok->id)>{{ $lok->nama_lokasi }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white px-4 py-2 text-[13px] font-medium transition-colors cursor-pointer">
                        Filter
                    </button>

                    @if($search !== '' || $kategoriId || $lokasiId || $kondisi !== '')
                        <a href="{{ route('karyawan.aset.index', ['scope' => $scope]) }}" class="inline-flex items-center justify-center rounded-lg border border-[#DDD7CE] bg-white hover:bg-stone-50 px-3 py-2 text-[12.5px] font-medium text-stone-600">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-[13px]">
                    <thead>
                        <tr class="border-b border-[#EFECE6] bg-[#FAF9F7] text-[12px] font-semibold text-stone-600">
                            <th class="py-3 pl-5 pr-3">Aset</th>
                            <th class="py-3 px-3">Kategori</th>
                            <th class="py-3 px-3">Lokasi</th>
                            <th class="py-3 px-3">Kondisi</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3">Tgl Diterima</th>
                            <th class="py-3 pl-3 pr-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3F0EB]">
                        @forelse($asets as $aset)
                            <tr class="hover:bg-[#FAF9F7] transition-colors">
                                <td class="py-3 pl-5 pr-3">
                                    <a href="{{ route('aset.show', $aset) }}" class="font-medium text-stone-900 hover:text-[#5A4232] hover:underline block">
                                        {{ $aset->nama_aset }}
                                    </a>
                                    <span class="font-mono text-[11.5px] text-stone-500">{{ $aset->kode_aset }}</span>
                                </td>
                                <td class="py-3 px-3 text-stone-600">{{ $aset->kategori?->nama_kategori ?? '-' }}</td>
                                <td class="py-3 px-3 text-stone-600">{{ $aset->lokasi?->nama_lokasi ?? '-' }}</td>
                                <td class="py-3 px-3 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11.5px] font-medium {{ $kondisiBadge($aset->kondisi) }}">
                                        {{ $aset->kondisi_label }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11.5px] font-medium {{ $statusBadge($aset->status) }}">
                                        {{ $aset->status_label }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-stone-600 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($aset->tanggal_perolehan)->locale('id')->translatedFormat('d M Y') }}
                                </td>
                                <td class="py-3 pl-3 pr-5 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('aset.show', $aset) }}" class="inline-flex items-center rounded-lg border border-[#DDD7CE] bg-white hover:bg-stone-50 px-2.5 py-1 text-xs font-medium text-stone-700">
                                        Detail
                                    </a>
                                    <a href="{{ route('karyawan.layanan.index', ['tab' => 'kerusakan', 'aset_id' => $aset->id]) }}" class="inline-flex items-center rounded-lg border border-[#E5D3BC] bg-[#FAF4EA] hover:bg-[#F3E8D5] px-2.5 py-1 text-xs font-medium text-[#7A5438]">
                                        Lapor
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-stone-500">
                                    Tidak ada aset yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @include('aset._history_pagination', ['paginator' => $asets])
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Pembelian')

@section('content')
    @php
        $statusBadge = fn (string $st): string => match ($st) {
            'diproses', 'menunggu_verifikasi' => 'bg-sky-50 text-sky-700',
            default => 'bg-[#EDF5E8] text-[#43722E]',
        };

        $serializePembelian = function (App\Models\Pembelian $pb) use ($statusBadge): array {
            $items = $pb->details->map(fn ($d) => [
                'nama_barang' => $d->nama_barang,
                'merek' => $d->merek ?? '',
                'model_tipe' => $d->model_tipe ?? '',
                'nomor_seri' => $d->nomor_seri ?? '',
                'kategori_id' => $d->kategori_id ? (string) $d->kategori_id : '',
                'lokasi_id' => $d->lokasi_id ? (string) $d->lokasi_id : '',
                'spesifikasi' => $d->spesifikasi ?? '',
                'jumlah_unit' => (int) $d->jumlah_unit,
                'harga_satuan' => (int) $d->harga_satuan,
                'harga_formatted' => 'Rp ' . number_format((float) $d->harga_satuan, 0, ',', '.'),
                'subtotal_formatted' => 'Rp ' . number_format((float) $d->subtotal, 0, ',', '.'),
            ])->values()->all();

            $penggunaIds = $pb->aset_bersama
                ? []
                : $pb->pengguna->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
            $penggunaLabel = $pb->aset_bersama
                ? 'Fasilitas Bersama (Seluruh Karyawan)'
                : ($pb->pengguna->isNotEmpty() ? $pb->pengguna->pluck('name')->implode(', ') : '-');

            $buktiPath = $pb->bukti_transaksi_path;
            $hasBukti = $buktiPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($buktiPath);
            $buktiSizeLabel = '';
            $buktiExt = '';
            if ($hasBukti) {
                $bytes = \Illuminate\Support\Facades\Storage::disk('public')->size($buktiPath);
                $buktiExt = strtoupper(pathinfo($buktiPath, PATHINFO_EXTENSION) ?: 'FILE');
                $buktiSizeLabel = $bytes >= 1048576
                    ? number_format($bytes / 1048576, 1, ',', '.') . ' MB'
                    : max(1, (int) round($bytes / 1024)) . ' KB';
            }

            $totalQty = $pb->details->sum('jumlah_unit');
            if ($totalQty === 0) {
                $totalQty = max(1, (int) $pb->asets_count);
            }

            $normalizedStatusKey = $pb->status === 'selesai' ? 'selesai' : 'diproses';

            return [
                'id' => $pb->id,
                'nomor' => $pb->nomor_pembelian,
                'tanggal_formatted' => $pb->tanggal_pembelian->locale('id')->translatedFormat('d M Y'),
                'tanggal_input' => $pb->tanggal_pembelian->format('Y-m-d'),
                'pemasok_id' => (string) $pb->pemasok_id,
                'pemasok' => $pb->pemasok?->nama_pemasok ?? '-',
                'pengadaan_id' => $pb->pengadaan_id ? (string) $pb->pengadaan_id : '',
                'jumlah_item' => $totalQty,
                'asets_count' => (int) $pb->asets_count,
                'total_formatted' => 'Rp ' . number_format((float) $pb->total_nilai_pembelian, 0, ',', '.'),
                'status_key' => $normalizedStatusKey,
                'status_label' => $pb->status_label,
                'status_badge' => $statusBadge($normalizedStatusKey),
                'aset_bersama' => (bool) $pb->aset_bersama,
                'pengguna_ids' => $penggunaIds,
                'pengguna_label' => $penggunaLabel,
                'keterangan' => $pb->keterangan ?? '',
                'items' => $items,
                'has_bukti' => $hasBukti,
                'bukti_name' => $hasBukti ? basename($buktiPath) : '',
                'bukti_meta' => $hasBukti ? "{$buktiExt} • {$buktiSizeLabel}" : '',
                'bukti_ext' => $buktiExt,
                'bukti_url' => $hasBukti ? route('pembelian.bukti', $pb) : '',
                'update_url' => route('pembelian.update', $pb),
            ];
        };

        $initialDetail = $selectedPembelian ? $serializePembelian($selectedPembelian) : null;
        $hasActiveFilter = $search !== '' || $pemasokId !== null || $status !== '' || $periode !== '';
    @endphp

    <div class="max-w-[1440px] mx-auto space-y-5">
        @if($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-900 space-y-1">
                @foreach($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Header Row -->
        <div>
            <h1 class="text-2xl sm:text-[30px] font-bold tracking-tight text-stone-900 leading-tight">Pembelian</h1>
            <p class="text-[13.5px] text-stone-500 mt-0.5">
                Kelola transaksi pembelian aset serta pencatatan barang yang telah dibeli.
            </p>
        </div>

        <!-- 4 KPI Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-[#E7E3DC] px-4 py-3.5 flex items-center gap-3.5 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                <span class="w-10 h-10 rounded-xl bg-[#FAF6F1] border border-[#EDE6DD] flex items-center justify-center text-[#5A4232] shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-[12px] font-medium text-stone-500">Total Transaksi</p>
                    <p class="text-[22px] font-bold text-stone-900 leading-tight mt-0.5 tabular-nums">{{ $totalTransaksi }}</p>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-[#E7E3DC] px-4 py-3.5 flex items-center gap-3.5 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                <span class="w-10 h-10 rounded-xl bg-[#FAF6F1] border border-[#EDE6DD] flex items-center justify-center text-[#5A4232] shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-[12px] font-medium text-stone-500">Total Nilai Pembelian</p>
                    <p class="text-[19px] sm:text-[20px] font-bold text-stone-900 leading-tight mt-0.5 tabular-nums whitespace-nowrap">
                        Rp {{ number_format($totalNilaiPembelian, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-[#E7E3DC] px-4 py-3.5 flex items-center gap-3.5 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                <span class="w-10 h-10 rounded-xl bg-[#FAF6F1] border border-[#EDE6DD] flex items-center justify-center text-[#5A4232] shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-[12px] font-medium text-stone-500">Sedang Diproses</p>
                    <p class="text-[22px] font-bold text-stone-900 leading-tight mt-0.5 tabular-nums">{{ $sedangDiproses }}</p>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-[#E7E3DC] px-4 py-3.5 flex items-center gap-3.5 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
                <span class="w-10 h-10 rounded-xl bg-[#FAF6F1] border border-[#EDE6DD] flex items-center justify-center text-[#5A4232] shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-[12px] font-medium text-stone-500">Pembelian Bulan Ini</p>
                    <p class="text-[22px] font-bold text-stone-900 leading-tight mt-0.5 tabular-nums">{{ $pembelianBulanIni }}</p>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <form method="GET" action="{{ route('pembelian.index') }}" class="bg-white rounded-xl border border-[#E7E3DC] p-3.5 shadow-[0_1px_2px_rgba(28,25,23,0.03)]">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 items-center">
                <div class="relative sm:col-span-2 lg:col-span-4 min-w-0">
                    <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari nomor, barang, atau merek..."
                        class="w-full rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] pl-9 pr-3 py-2 text-[13px] text-stone-800 placeholder:text-stone-400 focus:outline-none focus:border-[#5A4232]"
                    >
                </div>

                <div class="lg:col-span-2">
                    <select name="pemasok_id" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-700 focus:outline-none focus:border-[#5A4232] cursor-pointer">
                        <option value="">Semua Pemasok</option>
                        @foreach($pemasoks as $pm)
                            <option value="{{ $pm->id }}" @selected($pemasokId === $pm->id)>{{ $pm->nama_pemasok }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <select name="status" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-700 focus:outline-none focus:border-[#5A4232] cursor-pointer">
                        <option value="">Semua Status</option>
                        <option value="diproses" @selected($status === 'diproses')>Diproses</option>
                        <option value="selesai" @selected($status === 'selesai')>Selesai</option>
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <select name="periode" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-700 focus:outline-none focus:border-[#5A4232] cursor-pointer">
                        <option value="">Periode</option>
                        @foreach($periodeOptions as $ym => $label)
                            <option value="{{ $ym }}" @selected($periode === $ym)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2 lg:col-span-2 flex items-center gap-2">
                    <button type="submit" class="flex-1 inline-flex items-center justify-center gap-1.5 rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white px-3.5 py-2 text-[13px] font-medium transition-colors cursor-pointer whitespace-nowrap">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                        </svg>
                        <span>Filter</span>
                    </button>

                    @if($hasActiveFilter)
                        <a href="{{ route('pembelian.index') }}" class="inline-flex items-center justify-center rounded-lg border border-[#DDD7CE] bg-white hover:bg-stone-50 px-3 py-2 text-xs font-semibold text-stone-600 whitespace-nowrap">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-stretch">
            <!-- Left Column: Action Bar + Data Pembelian Table -->
            <div class="xl:col-span-8 flex flex-col gap-3">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <h2 class="text-[14px] font-bold text-stone-900">Data Pembelian</h2>
                        <span class="rounded-full bg-[#EFECE6] px-2.5 py-0.5 text-[11px] font-semibold text-stone-600 tabular-nums">
                            {{ $pembelians->total() }} data
                        </span>
                    </div>

                    <button
                        type="button"
                        id="open-create-pb-modal"
                        class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white px-3.5 py-2 text-xs font-semibold whitespace-nowrap shrink-0 transition-colors shadow-xs cursor-pointer"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>Tambah Pembelian</span>
                    </button>
                </div>

                <div class="bg-white rounded-xl border border-[#E7E3DC] shadow-[0_1px_2px_rgba(28,25,23,0.03)] overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-[12.5px]">
                            <thead>
                                <tr class="border-b border-[#EFECE6] bg-[#FAF9F7] text-[11.5px] font-semibold text-stone-700">
                                    <th class="py-3 pl-3.5 pr-2 leading-tight">No.<br>Pembelian</th>
                                    <th class="py-3 px-2 whitespace-nowrap">Tanggal</th>
                                    <th class="py-3 px-2">Pemasok</th>
                                    <th class="py-3 px-1.5 text-center leading-tight">Jumlah<br>Item</th>
                                    <th class="py-3 px-2 leading-tight">Total<br>Pembelian</th>
                                    <th class="py-3 px-1.5 text-center">Status</th>
                                    <th class="py-3 pl-1.5 pr-3.5 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F3F0EB]">
                                @forelse($pembelians as $pb)
                                    @php
                                        $payload = $serializePembelian($pb);
                                        $isRowSelected = $selectedPembelian && $selectedPembelian->id === $pb->id;
                                    @endphp
                                    <tr
                                        data-pembelian-row
                                        data-pembelian='@json($payload)'
                                        class="cursor-pointer transition-colors hover:bg-[#FAF6F1] {{ $isRowSelected ? 'bg-[#FAF6F1]' : '' }}"
                                    >
                                        <td class="py-2.5 pl-3.5 pr-2 font-mono text-[11.5px] font-semibold text-stone-900 whitespace-nowrap">
                                            {{ $payload['nomor'] }}
                                        </td>
                                        <td class="py-2.5 px-2 text-stone-600 whitespace-nowrap">
                                            {{ $payload['tanggal_formatted'] }}
                                        </td>
                                        <td class="py-2.5 px-2 text-stone-800 leading-snug min-w-[95px]">
                                            {{ $payload['pemasok'] }}
                                        </td>
                                        <td class="py-2.5 px-1.5 text-center text-stone-700 tabular-nums">
                                            {{ $payload['jumlah_item'] }}
                                        </td>
                                        <td class="py-2.5 px-2 font-semibold text-stone-900 whitespace-nowrap tabular-nums">
                                            {{ $payload['total_formatted'] }}
                                        </td>
                                        <td class="py-2.5 px-1.5 text-center whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $payload['status_badge'] }}">
                                                {{ $payload['status_label'] }}
                                            </span>
                                        </td>
                                        <td class="py-2.5 pl-1.5 pr-3.5 whitespace-nowrap">
                                            <div class="flex items-center justify-center gap-1">
                                                <button
                                                    type="button"
                                                    data-pb-view
                                                    title="Lihat Detail"
                                                    aria-label="Lihat Detail"
                                                    class="w-6 h-6 rounded-md border border-[#E5E1DA] bg-white hover:bg-stone-50 flex items-center justify-center text-stone-600 transition-colors cursor-pointer"
                                                >
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                    </svg>
                                                </button>

                                                <button
                                                    type="button"
                                                    data-pb-edit
                                                    title="Edit Pembelian"
                                                    aria-label="Edit Pembelian"
                                                    class="w-6 h-6 rounded-md border border-[#E5E1DA] bg-white hover:bg-amber-50 hover:border-amber-200 flex items-center justify-center text-stone-600 hover:text-amber-700 transition-colors cursor-pointer"
                                                >
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                    </svg>
                                                </button>

                                                <form method="POST" action="{{ route('pembelian.destroy', $pb) }}" onsubmit="return confirm('Hapus transaksi pembelian {{ $pb->nomor_pembelian }}?')" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        title="Hapus Pembelian"
                                                        aria-label="Hapus Pembelian"
                                                        class="w-6 h-6 rounded-md border border-[#F0D6D2] bg-white hover:bg-red-50 flex items-center justify-center text-[#C44D3B] transition-colors cursor-pointer"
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
                                        <td colspan="7" class="py-10 text-center text-stone-500">
                                            Belum ada data transaksi pembelian.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @include('aset._history_pagination', ['paginator' => $pembelians])
                </div>
            </div>

            <!-- Right Sidebar Card: Detail Pembelian, Rincian Barang, Bukti Barang / Nota -->
            <div class="xl:col-span-4">
                <div class="h-full bg-white rounded-xl border border-[#E7E3DC] p-5 shadow-[0_1px_2px_rgba(28,25,23,0.03)] space-y-5">
                    @if($initialDetail)
                        <!-- Section 1: Detail Pembelian -->
                        <div>
                            <div class="flex items-center gap-2 pb-3 border-b border-[#EFECE6]">
                                <svg class="w-4 h-4 text-[#5A4232]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                </svg>
                                <h2 class="text-[15px] font-bold text-stone-900">Detail Pembelian</h2>
                            </div>

                            <dl class="mt-3 space-y-2 text-[13px]">
                                <div class="grid grid-cols-12 gap-2 items-start">
                                    <dt class="col-span-5 text-stone-500 whitespace-nowrap">No. Pembelian</dt>
                                    <dd class="col-span-7 flex items-start gap-1.5 min-w-0 font-mono text-xs font-semibold text-stone-900">
                                        <span class="text-stone-400 font-sans">:</span>
                                        <span id="pb-detail-nomor" class="truncate">{{ $initialDetail['nomor'] }}</span>
                                    </dd>
                                </div>
                                <div class="grid grid-cols-12 gap-2 items-start">
                                    <dt class="col-span-5 text-stone-500 whitespace-nowrap">Tanggal</dt>
                                    <dd class="col-span-7 flex items-start gap-1.5 min-w-0 text-stone-800">
                                        <span class="text-stone-400">:</span>
                                        <span id="pb-detail-tanggal">{{ $initialDetail['tanggal_formatted'] }}</span>
                                    </dd>
                                </div>
                                <div class="grid grid-cols-12 gap-2 items-start">
                                    <dt class="col-span-5 text-stone-500 whitespace-nowrap">Pemasok</dt>
                                    <dd class="col-span-7 flex items-start gap-1.5 min-w-0 font-medium text-stone-900 leading-snug">
                                        <span class="text-stone-400 font-normal">:</span>
                                        <span id="pb-detail-pemasok">{{ $initialDetail['pemasok'] }}</span>
                                    </dd>
                                </div>
                                <div class="grid grid-cols-12 gap-2 items-center">
                                    <dt class="col-span-5 text-stone-500 whitespace-nowrap">Status</dt>
                                    <dd class="col-span-7 flex items-center gap-1.5 min-w-0">
                                        <span class="text-stone-400">:</span>
                                        <span id="pb-detail-status-badge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $initialDetail['status_badge'] }}">
                                            {{ $initialDetail['status_label'] }}
                                        </span>
                                    </dd>
                                </div>
                                <div class="grid grid-cols-12 gap-2 items-start">
                                    <dt class="col-span-5 text-stone-500 whitespace-nowrap">Pengguna Aset</dt>
                                    <dd class="col-span-7 flex items-start gap-1.5 min-w-0">
                                        <span class="text-stone-400">:</span>
                                        <span id="pb-detail-pengguna" class="font-medium text-stone-800 break-words">{{ $initialDetail['pengguna_label'] }}</span>
                                    </dd>
                                </div>
                                <div class="grid grid-cols-12 gap-2 items-center">
                                    <dt class="col-span-5 text-stone-500 whitespace-nowrap">Daftar Aset</dt>
                                    <dd class="col-span-7 flex items-center gap-1.5 min-w-0">
                                        <span class="text-stone-400">:</span>
                                        <a
                                            id="pb-detail-aset-sync"
                                            href="{{ route('aset.index') }}"
                                            class="inline-flex items-center text-[11.5px] font-medium {{ $initialDetail['asets_count'] > 0 ? 'text-[#43722E] hover:underline' : 'text-stone-500' }}"
                                        >
                                            {{ $initialDetail['asets_count'] > 0 ? "{$initialDetail['asets_count']} unit tercatat" : 'Belum tercatat (menunggu selesai)' }}
                                        </a>
                                    </dd>
                                </div>
                            </dl>
                        </div>

                        <!-- Section 2: Rincian Barang -->
                        <div>
                            <div class="flex items-center gap-2 pb-2.5 border-b border-[#EFECE6]">
                                <svg class="w-4 h-4 text-[#5A4232]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                                </svg>
                                <h2 class="text-[15px] font-bold text-stone-900">Rincian Barang</h2>
                            </div>

                            <div id="pb-detail-items-body" class="mt-2 divide-y divide-[#F3F0EB]">
                                @forelse($initialDetail['items'] as $item)
                                    <div class="py-2.5 space-y-1">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="min-w-0">
                                                <p class="text-[13px] font-semibold text-stone-900 leading-snug">{{ $item['nama_barang'] }}</p>
                                                <p class="text-[11.5px] text-stone-500 mt-0.5">
                                                    Merek: <span class="font-medium text-stone-700">{{ filled($item['merek']) ? $item['merek'] : '-' }}</span>
                                                    @if(filled($item['model_tipe']))
                                                        &bull; Model/Tipe: <span class="font-medium text-stone-700">{{ $item['model_tipe'] }}</span>
                                                    @endif
                                                </p>
                                                @if(filled($item['nomor_seri']))
                                                    <p class="text-[11.5px] text-stone-500 mt-0.5">
                                                        No. Seri: <span class="font-mono font-medium text-stone-700">{{ $item['nomor_seri'] }}</span>
                                                    </p>
                                                @endif
                                            </div>
                                            <span class="text-[12.5px] font-bold text-stone-900 tabular-nums whitespace-nowrap shrink-0">
                                                {{ $item['subtotal_formatted'] }}
                                            </span>
                                        </div>
                                        <div class="flex items-center justify-between text-[11.5px] text-stone-500 tabular-nums">
                                            <span>{{ $item['jumlah_unit'] }} unit &times; {{ $item['harga_formatted'] }}</span>
                                            <span>Subtotal</span>
                                        </div>
                                    </div>
                                @empty
                                    <p class="py-4 text-center text-xs text-stone-400">
                                        {{ $initialDetail['keterangan'] ?: 'Rincian barang transaksi pembelian awal.' }}
                                    </p>
                                @endforelse
                            </div>

                            <div class="mt-3 rounded-lg bg-[#FAF6F1] border border-[#EDE6DD] px-3.5 py-2.5 flex items-center justify-between text-[13px]">
                                <span class="font-semibold text-stone-800">Total Pembelian</span>
                                <span id="pb-detail-total" class="font-bold text-stone-900 tabular-nums">{{ $initialDetail['total_formatted'] }}</span>
                            </div>
                        </div>

                        <!-- Section 3: Bukti Barang / Nota -->
                        <div>
                            <div class="flex items-center gap-2 pb-2.5 border-b border-[#EFECE6]">
                                <svg class="w-4 h-4 text-[#5A4232]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m18.375 12.739-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94A3 3 0 1 1 19.5 7.372L8.552 18.32m.009-.01-.01.01m5.699-9.941-7.81 7.81a1.5 1.5 0 0 0 2.112 2.13" />
                                </svg>
                                <h2 class="text-[15px] font-bold text-stone-900">Bukti Barang / Nota</h2>
                            </div>

                            <div id="pb-detail-bukti-container" class="mt-3">
                                @if($initialDetail['has_bukti'])
                                    <div class="rounded-xl border border-[#E7E3DC] bg-[#FAF9F7] p-3 flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <span class="px-2 py-1.5 rounded-lg bg-red-50 border border-red-200 text-[#B14A32] text-[10.5px] font-bold shrink-0">
                                                {{ $initialDetail['bukti_ext'] }}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="text-xs font-semibold text-stone-800 truncate">{{ $initialDetail['bukti_name'] }}</p>
                                                <p class="text-[11px] text-stone-500">{{ $initialDetail['bukti_meta'] }}</p>
                                            </div>
                                        </div>
                                        <button
                                            type="button"
                                            data-pb-preview-btn
                                            data-preview-url="{{ $initialDetail['bukti_url'] }}"
                                            data-preview-title="Bukti Pembelian {{ $initialDetail['nomor'] }}"
                                            data-preview-meta="{{ $initialDetail['bukti_meta'] }}"
                                            data-preview-ext="{{ $initialDetail['bukti_ext'] }}"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-[#DDD7CE] bg-white hover:bg-[#FAF6F1] px-2.5 py-1.5 text-[11.5px] font-semibold text-stone-700 hover:text-stone-900 shrink-0 transition-colors cursor-pointer"
                                            title="Preview Bukti / Nota"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            </svg>
                                            <span>Preview</span>
                                        </button>
                                    </div>
                                @else
                                    <div class="rounded-xl border border-dashed border-[#DDD7CE] bg-[#FAF9F7] px-4 py-4 text-center text-xs text-stone-500">
                                        Belum ada bukti barang / nota terunggah.
                                    </div>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="py-12 text-center text-xs text-stone-500">
                            Belum ada transaksi pembelian untuk ditampilkan.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Unified Modal: Tambah / Edit Pembelian -->
    <div id="pb-form-modal" class="{{ $errors->any() ? '' : 'hidden' }} fixed inset-0 z-50 bg-black/50 backdrop-blur-[1px] flex items-center justify-center p-4">
        <div class="w-full max-w-4xl bg-white rounded-2xl border border-[#E7E3DC] shadow-xl overflow-hidden max-h-[92vh] overflow-y-auto">
            <div class="px-5 py-4 bg-[#FAF9F7] border-b border-[#EFECE6] flex items-center justify-between">
                <h3 id="pb-modal-title" class="text-sm font-bold text-stone-900">Catat Transaksi Pembelian</h3>
                <button type="button" id="close-pb-modal" class="px-2.5 py-1 rounded-lg text-xs font-semibold text-stone-500 hover:text-stone-900 hover:bg-stone-100 cursor-pointer">
                    Tutup &times;
                </button>
            </div>

            <form id="pb-modal-form" method="POST" action="{{ route('pembelian.store') }}" enctype="multipart/form-data" class="p-5 space-y-4 text-sm">
                @csrf
                <input type="hidden" id="pb-modal-method" name="_method" value="POST" disabled>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="pb-input-pemasok" class="block text-xs font-semibold text-stone-600 mb-1">Pemasok / Vendor (Opsional)</label>
                        <select id="pb-input-pemasok" name="pemasok_id" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                            <option value="">-- Tanpa Pemasok (Opsional) --</option>
                            @foreach($pemasoks as $pm)
                                <option value="{{ $pm->id }}" @selected((string) old('pemasok_id') === (string) $pm->id)>{{ $pm->nama_pemasok }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="pb-input-pengadaan" class="block text-xs font-semibold text-stone-600 mb-1">Rujukan Pengadaan (Opsional)</label>
                        <select id="pb-input-pengadaan" name="pengadaan_id" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                            <option value="">-- Pembelian Langsung --</option>
                            @foreach($pengadaans as $pg)
                                <option value="{{ $pg->id }}" @selected(old('pengadaan_id') == $pg->id)>{{ $pg->nomor_pengadaan }} — {{ $pg->judul_kegiatan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="pb-input-tanggal" class="block text-xs font-semibold text-stone-600 mb-1">Tanggal Pembelian *</label>
                        <input id="pb-input-tanggal" type="date" name="tanggal_pembelian" value="{{ old('tanggal_pembelian', date('Y-m-d')) }}" required class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                    </div>

                    <div>
                        <label for="pb-input-status" class="block text-xs font-semibold text-stone-600 mb-1">Status Transaksi *</label>
                        <select id="pb-input-status" name="status" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px]">
                            <option value="diproses" @selected(old('status', 'diproses') === 'diproses')>Diproses</option>
                            <option value="selesai" @selected(old('status') === 'selesai')>Selesai</option>
                        </select>
                        <p class="text-[11px] text-stone-500 mt-1">Jika status <strong>Selesai</strong>, barang otomatis masuk ke Daftar Aset.</p>
                    </div>
                </div>

                <!-- Dynamic Rincian Barang -->
                <div class="rounded-xl border border-[#E7E3DC] bg-[#FAF9F7] p-3.5 space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-stone-700">Rincian Barang</span>
                    </div>

                    <div class="hidden sm:flex items-center gap-2 text-[11px] font-medium text-stone-500 px-2.5">
                        <span class="flex-[1.5] min-w-0">Nama Barang *</span>
                        <span class="flex-1 min-w-0">Merek</span>
                        <span class="w-16 shrink-0 text-center">Jumlah *</span>
                        <span class="w-36 shrink-0">Harga Satuan *</span>
                        <span class="w-32 shrink-0 text-right">Subtotal</span>
                        <span class="w-7 shrink-0"></span>
                    </div>

                    <div id="pb-items-rows" class="space-y-2.5">
                        <div class="rounded-lg border border-[#E7E3DC] bg-white p-2.5 space-y-2 pb-item-row">
                            <div class="flex flex-col sm:flex-row gap-2 items-stretch sm:items-center">
                                <input type="text" name="items[0][nama_barang]" required placeholder="Nama barang..." class="flex-[1.5] min-w-0 rounded-lg border border-[#DDD7CE] bg-white px-2.5 py-1.5 text-xs">
                                <input type="text" name="items[0][merek]" placeholder="Merek (opsional)" class="flex-1 min-w-0 rounded-lg border border-[#DDD7CE] bg-white px-2.5 py-1.5 text-xs">
                                <input type="number" name="items[0][jumlah_unit]" min="1" value="1" required class="w-full sm:w-16 shrink-0 rounded-lg border border-[#DDD7CE] bg-white px-2.5 py-1.5 text-xs tabular-nums">
                                <input type="text" name="items[0][harga_satuan]" inputmode="numeric" autocomplete="off" required placeholder="Harga satuan (Rp)" class="js-pb-rupiah w-full sm:w-36 shrink-0 rounded-lg border border-[#DDD7CE] bg-white px-2.5 py-1.5 text-xs tabular-nums">
                                <div class="w-full sm:w-32 shrink-0 flex items-center justify-between sm:justify-end rounded-lg sm:rounded-none bg-[#FAF9F7] sm:bg-transparent border sm:border-0 border-[#E7E3DC] px-2.5 sm:px-0 py-1.5 sm:py-0 text-xs">
                                    <span class="sm:hidden text-[11px] font-medium text-stone-500">Subtotal</span>
                                    <span class="js-pb-row-subtotal font-semibold text-stone-900 tabular-nums whitespace-nowrap">Rp 0</span>
                                </div>
                                <button type="button" class="pb-remove-item-btn w-full sm:w-7 h-7 shrink-0 rounded-md border border-[#F0D6D2] bg-white hover:bg-red-50 flex items-center justify-center text-[#C44D3B] transition-colors cursor-pointer" title="Hapus baris" aria-label="Hapus baris">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                </button>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1.5 border-t border-dashed border-[#EFECE6]">
                                <div>
                                    <label class="block text-[10.5px] font-medium text-stone-500 mb-1">Model/Tipe</label>
                                    <input type="text" name="items[0][model_tipe]" maxlength="150" placeholder="Masukkan model atau tipe" class="w-full rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] px-2.5 py-1.5 text-xs text-stone-700">
                                </div>
                                <div>
                                    <label class="block text-[10.5px] font-medium text-stone-500 mb-1">Nomor Seri</label>
                                    <input type="text" name="items[0][nomor_seri]" maxlength="100" placeholder="Masukkan nomor seri aset" class="w-full rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] px-2.5 py-1.5 text-xs text-stone-700">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <select name="items[0][kategori_id]" class="w-full rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] px-2.5 py-1.5 text-[11.5px] text-stone-700">
                                    <option value="">-- Kategori Otomatis (Daftar Aset) --</option>
                                    @foreach($kategoris as $kat)
                                        <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                                    @endforeach
                                </select>
                                <select name="items[0][lokasi_id]" class="w-full rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] px-2.5 py-1.5 text-[11.5px] text-stone-700">
                                    <option value="">-- Lokasi Otomatis (Gudang / Default) --</option>
                                    @foreach($lokasis as $lok)
                                        <option value="{{ $lok->id }}">{{ $lok->nama_lokasi }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2.5 border-t border-[#EAE4DB] flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                        <button type="button" id="pb-add-item-btn" class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-[#DDD7CE] bg-white hover:bg-stone-50 px-3 py-1.5 text-xs font-semibold text-[#5A4232] cursor-pointer self-start">
                            <span>+ Tambah Barang</span>
                        </button>

                        <div class="w-full sm:w-72 rounded-xl border border-[#E7E3DC] bg-white overflow-hidden">
                            <div class="px-3.5 py-2 flex items-center justify-between text-xs text-stone-600 border-b border-[#EFECE6]">
                                <span>Subtotal <span id="pb-modal-total-qty" class="text-[11px] text-stone-400">(1 unit)</span></span>
                                <span id="pb-modal-subtotal" class="font-semibold text-stone-800 tabular-nums">Rp 0</span>
                            </div>
                            <div class="px-3.5 py-2.5 bg-[#FAF6F1] flex items-center justify-between text-[13px]">
                                <span class="font-bold text-stone-900">Total Pembelian</span>
                                <span id="pb-modal-total" class="font-bold text-stone-900 tabular-nums">Rp 0</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pengguna / Penanggung Jawab Aset -->
                <div class="rounded-xl border border-[#E7E3DC] bg-[#FAF9F7] p-3.5 space-y-2.5">
                    <span class="block text-xs font-bold uppercase tracking-wider text-stone-700">Pengguna / Penanggung Jawab Aset</span>

                    <div id="pb-pengguna-picker">
                        <div id="pb-pengguna-chips" class="flex flex-wrap gap-1.5 mb-2"></div>
                        <select id="pb-pengguna-selector" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-xs text-stone-700">
                            <option value="">+ Pilih karyawan pengguna...</option>
                            @foreach($users ?? [] as $u)
                                <option value="{{ $u->id }}">{{ $u->name }} ({{ ucfirst($u->role) }})</option>
                            @endforeach
                        </select>
                        <div id="pb-pengguna-hidden-inputs"></div>
                        <p class="mt-1.5 text-[11px] text-stone-500">
                            Setiap karyawan yang dipilih sebagai pengguna juga tercatat sebagai penanggung jawab aset.
                        </p>
                    </div>

                    <label for="pb_aset_bersama" class="flex items-start gap-2.5 rounded-lg border border-[#E7E3DC] bg-white px-3 py-2.5 cursor-pointer hover:border-[#C5B49F] transition-colors">
                        <input type="hidden" name="aset_bersama" value="0">
                        <input id="pb_aset_bersama" type="checkbox" name="aset_bersama" value="1" @checked(old('aset_bersama')) class="mt-0.5 rounded border-[#DDD7CE] text-[#5A4232] focus:ring-[#5A4232]">
                        <span class="text-xs leading-snug">
                            <span class="block font-semibold text-stone-800">Aset digunakan bersama oleh seluruh karyawan</span>
                            <span class="block text-[11px] text-stone-500 mt-0.5">
                                Pilih untuk aset fasilitas umum, seperti meja rapat, meja besar, kipas angin, meja panjang, dan fasilitas bersama lainnya.
                            </span>
                        </span>
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="pb-input-bukti" class="block text-xs font-semibold text-stone-600 mb-1">Bukti Barang / Nota (JPG, PNG, WEBP, PDF)</label>
                        <input id="pb-input-bukti" type="file" name="bukti_transaksi" accept=".jpg,.jpeg,.png,.webp,.pdf" class="w-full rounded-lg border border-[#DDD7CE] bg-[#FAF9F7] px-3 py-1.5 text-xs text-stone-700">
                    </div>
                    <div>
                        <label for="pb-input-keterangan" class="block text-xs font-semibold text-stone-600 mb-1">Keterangan (Opsional)</label>
                        <input id="pb-input-keterangan" type="text" name="keterangan" value="{{ old('keterangan') }}" placeholder="Catatan tambahan transaksi" class="w-full rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-xs">
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2 border-t border-[#EFECE6]">
                    <button type="button" id="cancel-pb-modal" class="rounded-lg border border-[#DDD7CE] bg-white px-4 py-2 text-xs font-semibold text-stone-700 cursor-pointer">Batal</button>
                    <button type="submit" id="pb-modal-submit" class="rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white px-4 py-2 text-xs font-semibold cursor-pointer">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Preview Bukti Barang / Nota -->
    <div id="pb-bukti-preview-modal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-[1px] flex items-center justify-center p-4">
        <div class="w-full max-w-3xl bg-white rounded-2xl border border-[#E7E3DC] shadow-2xl overflow-hidden max-h-[92vh] flex flex-col">
            <div class="px-5 py-3.5 bg-[#FAF9F7] border-b border-[#EFECE6] flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 id="pb-preview-title" class="text-sm font-bold text-stone-900 truncate">Preview Bukti Barang / Nota</h3>
                    <p id="pb-preview-meta" class="text-[11.5px] text-stone-500 mt-0.5"></p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a
                        id="pb-preview-newtab"
                        href="#"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center gap-1 rounded-lg border border-[#DDD7CE] bg-white hover:bg-stone-50 px-2.5 py-1 text-xs font-semibold text-stone-700"
                    >
                        <span>Buka Tab Baru</span>
                    </a>
                    <button type="button" id="close-pb-preview-modal" class="px-2.5 py-1 rounded-lg text-xs font-semibold text-stone-500 hover:text-stone-900 hover:bg-stone-100 cursor-pointer">
                        Tutup &times;
                    </button>
                </div>
            </div>

            <div class="p-4 bg-[#F5F2ED] flex-1 overflow-auto flex items-center justify-center min-h-[320px]">
                <img id="pb-preview-image" src="" alt="Preview Bukti Barang / Nota" class="hidden max-w-full max-h-[72vh] rounded-lg border border-[#E7E3DC] bg-white object-contain shadow-xs">
                <iframe id="pb-preview-frame" src="about:blank" title="Preview Dokumen Nota" class="hidden w-full h-[72vh] rounded-lg border border-[#E7E3DC] bg-white"></iframe>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            function formatDigits(digits) {
                return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }

            function bindRupiah(input) {
                input?.addEventListener('input', function () {
                    const start = this.selectionStart ?? this.value.length;
                    const before = this.value.slice(0, start).replace(/\D/g, '').length;
                    const digits = this.value.replace(/\D/g, '');
                    const formatted = formatDigits(digits);
                    this.value = formatted;

                    let seen = 0;
                    let next = formatted.length;
                    for (let i = 0; i < formatted.length; i++) {
                        if (/\d/.test(formatted[i])) seen++;
                        if (seen >= before) {
                            next = before === 0 ? 0 : i + 1;
                            break;
                        }
                    }
                    this.setSelectionRange(next, next);
                });
            }

            const modal = document.getElementById('pb-form-modal');
            const modalForm = document.getElementById('pb-modal-form');
            const modalTitle = document.getElementById('pb-modal-title');
            const modalMethod = document.getElementById('pb-modal-method');
            const modalSubmit = document.getElementById('pb-modal-submit');

            const inputPemasok = document.getElementById('pb-input-pemasok');
            const inputPengadaan = document.getElementById('pb-input-pengadaan');
            const inputTanggal = document.getElementById('pb-input-tanggal');
            const inputStatus = document.getElementById('pb-input-status');
            const inputKet = document.getElementById('pb-input-keterangan');
            const itemsWrap = document.getElementById('pb-items-rows');
            const addItemBtn = document.getElementById('pb-add-item-btn');
            const modalSubtotalEl = document.getElementById('pb-modal-subtotal');
            const modalTotalEl = document.getElementById('pb-modal-total');
            const modalTotalQtyEl = document.getElementById('pb-modal-total-qty');

            function parseDigits(value) {
                return Number(String(value || '').replace(/\D/g, '')) || 0;
            }

            function formatRupiah(amount) {
                return 'Rp ' + formatDigits(String(Math.max(0, Math.round(amount))));
            }

            function recalculateFormTotals() {
                if (!itemsWrap) return;

                let grandTotal = 0;
                let totalQty = 0;

                itemsWrap.querySelectorAll('.pb-item-row').forEach((row) => {
                    const qtyEl = row.querySelector('input[name*="[jumlah_unit]"]');
                    const hargaEl = row.querySelector('input[name*="[harga_satuan]"]');
                    const subEl = row.querySelector('.js-pb-row-subtotal');

                    const qty = Math.max(0, parseInt(qtyEl?.value || '0', 10) || 0);
                    const unitPrice = parseDigits(hargaEl?.value || '0');
                    const lineSubtotal = qty * unitPrice;

                    if (subEl) subEl.textContent = formatRupiah(lineSubtotal);

                    totalQty += qty;
                    grandTotal += lineSubtotal;
                });

                const formattedGrand = formatRupiah(grandTotal);
                if (modalSubtotalEl) modalSubtotalEl.textContent = formattedGrand;
                if (modalTotalEl) modalTotalEl.textContent = formattedGrand;
                if (modalTotalQtyEl) modalTotalQtyEl.textContent = `(${totalQty} unit)`;
            }

            function createTrashSvg() {
                const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                svg.setAttribute('class', 'w-3.5 h-3.5');
                svg.setAttribute('fill', 'none');
                svg.setAttribute('viewBox', '0 0 24 24');
                svg.setAttribute('stroke', 'currentColor');
                svg.setAttribute('stroke-width', '1.8');

                const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                path.setAttribute('stroke-linecap', 'round');
                path.setAttribute('stroke-linejoin', 'round');
                path.setAttribute('d', 'm14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0');
                svg.appendChild(path);

                return svg;
            }

            const kategoriOptions = @json($kategoris->map(fn ($k) => ['id' => (string) $k->id, 'nama' => $k->nama_kategori])->values());
            const lokasiOptions = @json($lokasis->map(fn ($l) => ['id' => (string) $l->id, 'nama' => $l->nama_lokasi])->values());

            function buildOptionSelect(name, placeholder, optionsList, selectedId) {
                const select = document.createElement('select');
                select.name = name;
                select.className = 'w-full rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] px-2.5 py-1.5 text-[11.5px] text-stone-700';

                const emptyOpt = document.createElement('option');
                emptyOpt.value = '';
                emptyOpt.textContent = placeholder;
                select.appendChild(emptyOpt);

                optionsList.forEach((opt) => {
                    const optionEl = document.createElement('option');
                    optionEl.value = opt.id;
                    optionEl.textContent = opt.nama;
                    if (selectedId && String(selectedId) === String(opt.id)) {
                        optionEl.selected = true;
                    }
                    select.appendChild(optionEl);
                });

                return select;
            }

            function createItemRow(index, nama = '', merek = '', qty = 1, harga = '', kategoriId = '', lokasiId = '', modelTipe = '', nomorSeri = '') {
                const row = document.createElement('div');
                row.className = 'rounded-lg border border-[#E7E3DC] bg-white p-2.5 space-y-2 pb-item-row';

                const topWrap = document.createElement('div');
                topWrap.className = 'flex flex-col sm:flex-row gap-2 items-stretch sm:items-center';

                const nameInput = document.createElement('input');
                nameInput.type = 'text';
                nameInput.name = `items[${index}][nama_barang]`;
                nameInput.required = true;
                nameInput.placeholder = 'Nama barang...';
                nameInput.value = nama;
                nameInput.className = 'flex-[1.5] min-w-0 rounded-lg border border-[#DDD7CE] bg-white px-2.5 py-1.5 text-xs';

                const merekInput = document.createElement('input');
                merekInput.type = 'text';
                merekInput.name = `items[${index}][merek]`;
                merekInput.placeholder = 'Merek (opsional)';
                merekInput.value = merek;
                merekInput.className = 'flex-1 min-w-0 rounded-lg border border-[#DDD7CE] bg-white px-2.5 py-1.5 text-xs';

                const qtyInput = document.createElement('input');
                qtyInput.type = 'number';
                qtyInput.name = `items[${index}][jumlah_unit]`;
                qtyInput.min = '1';
                qtyInput.required = true;
                qtyInput.value = qty;
                qtyInput.className = 'w-full sm:w-16 shrink-0 rounded-lg border border-[#DDD7CE] bg-white px-2.5 py-1.5 text-xs tabular-nums';

                const hargaInput = document.createElement('input');
                hargaInput.type = 'text';
                hargaInput.name = `items[${index}][harga_satuan]`;
                hargaInput.inputMode = 'numeric';
                hargaInput.autocomplete = 'off';
                hargaInput.required = true;
                hargaInput.placeholder = 'Harga satuan (Rp)';
                hargaInput.value = harga !== '' && Number(harga) > 0 ? formatDigits(String(harga)) : (harga === 0 || harga === '0' ? '0' : '');
                hargaInput.className = 'js-pb-rupiah w-full sm:w-36 shrink-0 rounded-lg border border-[#DDD7CE] bg-white px-2.5 py-1.5 text-xs tabular-nums';
                bindRupiah(hargaInput);

                const subWrap = document.createElement('div');
                subWrap.className = 'w-full sm:w-32 shrink-0 flex items-center justify-between sm:justify-end rounded-lg sm:rounded-none bg-[#FAF9F7] sm:bg-transparent border sm:border-0 border-[#E7E3DC] px-2.5 sm:px-0 py-1.5 sm:py-0 text-xs';
                const subLabel = document.createElement('span');
                subLabel.className = 'sm:hidden text-[11px] font-medium text-stone-500';
                subLabel.textContent = 'Subtotal';
                const subVal = document.createElement('span');
                subVal.className = 'js-pb-row-subtotal font-semibold text-stone-900 tabular-nums whitespace-nowrap';
                subVal.textContent = 'Rp 0';
                subWrap.append(subLabel, subVal);

                const delBtn = document.createElement('button');
                delBtn.type = 'button';
                delBtn.className = 'pb-remove-item-btn w-full sm:w-7 h-7 shrink-0 rounded-md border border-[#F0D6D2] bg-white hover:bg-red-50 flex items-center justify-center text-[#C44D3B] transition-colors cursor-pointer';
                delBtn.title = 'Hapus baris';
                delBtn.setAttribute('aria-label', 'Hapus baris');
                delBtn.appendChild(createTrashSvg());

                topWrap.append(nameInput, merekInput, qtyInput, hargaInput, subWrap, delBtn);

                const detailWrap = document.createElement('div');
                detailWrap.className = 'grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1.5 border-t border-dashed border-[#EFECE6]';

                const modelBox = document.createElement('div');
                const modelLabel = document.createElement('label');
                modelLabel.className = 'block text-[10.5px] font-medium text-stone-500 mb-1';
                modelLabel.textContent = 'Model/Tipe';
                const modelInput = document.createElement('input');
                modelInput.type = 'text';
                modelInput.name = `items[${index}][model_tipe]`;
                modelInput.maxLength = 150;
                modelInput.placeholder = 'Masukkan model atau tipe';
                modelInput.value = modelTipe;
                modelInput.className = 'w-full rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] px-2.5 py-1.5 text-xs text-stone-700';
                modelBox.append(modelLabel, modelInput);

                const serialBox = document.createElement('div');
                const serialLabel = document.createElement('label');
                serialLabel.className = 'block text-[10.5px] font-medium text-stone-500 mb-1';
                serialLabel.textContent = 'Nomor Seri';
                const serialInput = document.createElement('input');
                serialInput.type = 'text';
                serialInput.name = `items[${index}][nomor_seri]`;
                serialInput.maxLength = 100;
                serialInput.placeholder = 'Masukkan nomor seri aset';
                serialInput.value = nomorSeri;
                serialInput.className = 'w-full rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] px-2.5 py-1.5 text-xs text-stone-700';
                serialBox.append(serialLabel, serialInput);

                detailWrap.append(modelBox, serialBox);

                const metaSelectsWrap = document.createElement('div');
                metaSelectsWrap.className = 'grid grid-cols-1 sm:grid-cols-2 gap-2';
                metaSelectsWrap.append(
                    buildOptionSelect(`items[${index}][kategori_id]`, '-- Kategori Otomatis (Daftar Aset) --', kategoriOptions, kategoriId),
                    buildOptionSelect(`items[${index}][lokasi_id]`, '-- Lokasi Otomatis (Gudang / Default) --', lokasiOptions, lokasiId)
                );

                row.append(topWrap, detailWrap, metaSelectsWrap);

                return row;
            }

            function renderFormItems(list) {
                if (!itemsWrap) return;
                itemsWrap.innerHTML = '';
                const source = list && list.length ? list : [{ nama_barang: '', merek: '', model_tipe: '', nomor_seri: '', kategori_id: '', lokasi_id: '', jumlah_unit: 1, harga_satuan: '' }];
                source.forEach((item, idx) => {
                    itemsWrap.appendChild(createItemRow(
                        idx,
                        item.nama_barang || '',
                        item.merek || '',
                        item.jumlah_unit || 1,
                        item.harga_satuan ?? '',
                        item.kategori_id || '',
                        item.lokasi_id || '',
                        item.model_tipe || '',
                        item.nomor_seri || ''
                    ));
                });
                recalculateFormTotals();
            }

            document.querySelectorAll('.js-pb-rupiah').forEach(bindRupiah);
            itemsWrap?.addEventListener('input', recalculateFormTotals);
            itemsWrap?.addEventListener('change', recalculateFormTotals);
            itemsWrap?.addEventListener('click', (e) => {
                const delBtn = e.target.closest('.pb-remove-item-btn');
                if (!delBtn) return;
                const row = delBtn.closest('.pb-item-row');
                if (row && itemsWrap.children.length > 1) {
                    row.remove();
                    recalculateFormTotals();
                }
            });

            addItemBtn?.addEventListener('click', () => {
                if (!itemsWrap) return;
                const nextIdx = Date.now();
                itemsWrap.appendChild(createItemRow(nextIdx));
                recalculateFormTotals();
            });
            @php
                $pbUsersJson = ($users ?? collect())->map(fn ($u) => [
                    'id' => (int) $u->id,
                    'label' => $u->name . ' (' . ucfirst($u->role) . ')',
                    'name' => $u->name,
                ])->values()->all();

                $oldItemsRaw = old('items');
                $oldItemsJson = is_array($oldItemsRaw) && count($oldItemsRaw) > 0
                    ? collect($oldItemsRaw)->values()->map(fn ($row) => [
                        'nama_barang' => (string) ($row['nama_barang'] ?? ''),
                        'merek' => (string) ($row['merek'] ?? ''),
                        'model_tipe' => (string) ($row['model_tipe'] ?? ''),
                        'nomor_seri' => (string) ($row['nomor_seri'] ?? ''),
                        'kategori_id' => (string) ($row['kategori_id'] ?? ''),
                        'lokasi_id' => (string) ($row['lokasi_id'] ?? ''),
                        'jumlah_unit' => (int) ($row['jumlah_unit'] ?? 1),
                        'harga_satuan' => preg_replace('/\D+/', '', (string) ($row['harga_satuan'] ?? '')) ?: '',
                    ])->all()
                    : [];

                $oldUserIdsJson = collect(old('pengguna_ids', []))
                    ->map(fn ($id) => (int) $id)
                    ->filter(fn (int $id) => $id > 0)
                    ->unique()
                    ->values()
                    ->all();
            @endphp

            const pbUsersMap = new Map(@json($pbUsersJson).map((u) => [Number(u.id), u]));
            const pbPenggunaChips = document.getElementById('pb-pengguna-chips');
            const pbPenggunaSelector = document.getElementById('pb-pengguna-selector');
            const pbPenggunaHidden = document.getElementById('pb-pengguna-hidden-inputs');
            const pbSharedCheckbox = document.getElementById('pb_aset_bersama');
            let selectedPbUserIds = @json($oldUserIdsJson);

            function renderPbUsers() {
                if (!pbPenggunaChips || !pbPenggunaSelector || !pbPenggunaHidden) return;

                const isShared = Boolean(pbSharedCheckbox?.checked);
                pbPenggunaSelector.disabled = isShared;
                if (isShared) {
                    pbPenggunaSelector.value = '';
                }

                pbPenggunaChips.innerHTML = '';
                pbPenggunaHidden.innerHTML = '';

                if (isShared) {
                    const sharedBadge = document.createElement('span');
                    sharedBadge.className = 'inline-flex items-center rounded-lg border border-[#E7E3DC] bg-white px-2.5 py-1 text-[11.5px] font-medium text-stone-600';
                    sharedBadge.textContent = 'Fasilitas bersama (seluruh karyawan)';
                    pbPenggunaChips.appendChild(sharedBadge);
                } else if (selectedPbUserIds.length === 0) {
                    const emptyHint = document.createElement('span');
                    emptyHint.className = 'text-[11.5px] text-stone-400 py-0.5';
                    emptyHint.textContent = 'Belum ada karyawan dipilih (opsional).';
                    pbPenggunaChips.appendChild(emptyHint);
                } else {
                    selectedPbUserIds.forEach((uid) => {
                        const user = pbUsersMap.get(Number(uid));
                        if (!user) return;

                        const chip = document.createElement('span');
                        chip.className = 'inline-flex items-center gap-1.5 rounded-lg border border-[#DDD7CE] bg-white px-2.5 py-1 text-xs font-medium text-stone-800';

                        const labelEl = document.createElement('span');
                        labelEl.textContent = user.label;

                        const removeBtn = document.createElement('button');
                        removeBtn.type = 'button';
                        removeBtn.className = 'text-stone-400 hover:text-red-600 font-bold leading-none cursor-pointer';
                        removeBtn.setAttribute('aria-label', `Hapus ${user.name}`);
                        removeBtn.textContent = '\u00d7';
                        removeBtn.addEventListener('click', () => {
                            selectedPbUserIds = selectedPbUserIds.filter((id) => Number(id) !== Number(uid));
                            renderPbUsers();
                        });

                        chip.append(labelEl, removeBtn);
                        pbPenggunaChips.appendChild(chip);

                        const hidden = document.createElement('input');
                        hidden.type = 'hidden';
                        hidden.name = 'pengguna_ids[]';
                        hidden.value = String(uid);
                        pbPenggunaHidden.appendChild(hidden);
                    });
                }

                Array.from(pbPenggunaSelector.options).forEach((opt) => {
                    if (!opt.value) return;
                    opt.disabled = !isShared && selectedPbUserIds.includes(Number(opt.value));
                });
            }

            pbPenggunaSelector?.addEventListener('change', () => {
                const pickedId = Number(pbPenggunaSelector.value);
                if (pickedId > 0 && !selectedPbUserIds.includes(pickedId)) {
                    selectedPbUserIds.push(pickedId);
                }
                pbPenggunaSelector.value = '';
                renderPbUsers();
            });

            pbSharedCheckbox?.addEventListener('change', renderPbUsers);
            renderPbUsers();

            const initialOldItems = @json($oldItemsJson);
            if (initialOldItems.length > 0) {
                renderFormItems(initialOldItems);
            } else {
                recalculateFormTotals();
            }

            document.getElementById('open-create-pb-modal')?.addEventListener('click', () => {
                if (modalTitle) modalTitle.textContent = 'Catat Transaksi Pembelian';
                if (modalForm) modalForm.action = @json(route('pembelian.store'));
                if (modalMethod) modalMethod.disabled = true;
                if (modalSubmit) modalSubmit.textContent = 'Simpan Transaksi';
                if (inputTanggal) inputTanggal.value = @json(date('Y-m-d'));
                if (inputStatus) inputStatus.value = 'diproses';
                if (inputPemasok) inputPemasok.value = '';
                if (inputPengadaan) inputPengadaan.value = '';
                if (inputKet) inputKet.value = '';
                selectedPbUserIds = [];
                if (pbSharedCheckbox) pbSharedCheckbox.checked = false;
                renderPbUsers();
                renderFormItems([]);
                modal?.classList.remove('hidden');
            });

            const closeModal = () => modal?.classList.add('hidden');
            document.getElementById('close-pb-modal')?.addEventListener('click', closeModal);
            document.getElementById('cancel-pb-modal')?.addEventListener('click', closeModal);
            modal?.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });

            // Right Detail Panel elements
            const dNomor = document.getElementById('pb-detail-nomor');
            const dTanggal = document.getElementById('pb-detail-tanggal');
            const dPemasok = document.getElementById('pb-detail-pemasok');
            const dStatusBadge = document.getElementById('pb-detail-status-badge');
            const dPengguna = document.getElementById('pb-detail-pengguna');
            const dAsetSync = document.getElementById('pb-detail-aset-sync');
            const dItemsBody = document.getElementById('pb-detail-items-body');
            const dTotal = document.getElementById('pb-detail-total');
            const dBuktiBox = document.getElementById('pb-detail-bukti-container');

            function updateDetailPanel(data) {
                if (dNomor) dNomor.textContent = data.nomor || '-';
                if (dTanggal) dTanggal.textContent = data.tanggal_formatted || '-';
                if (dPemasok) dPemasok.textContent = data.pemasok || '-';
                if (dStatusBadge) {
                    dStatusBadge.textContent = data.status_label || '-';
                    dStatusBadge.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium ${data.status_badge || ''}`;
                }
                if (dPengguna) {
                    dPengguna.textContent = data.pengguna_label || '-';
                }
                if (dAsetSync) {
                    const count = Number(data.asets_count || 0);
                    dAsetSync.textContent = count > 0 ? `${count} unit tercatat` : 'Belum tercatat (menunggu selesai)';
                    dAsetSync.className = `inline-flex items-center text-[11.5px] font-medium ${count > 0 ? 'text-[#43722E] hover:underline' : 'text-stone-500'}`;
                }
                if (dTotal) dTotal.textContent = data.total_formatted || 'Rp 0';

                if (dItemsBody) {
                    dItemsBody.innerHTML = '';
                    if (data.items && data.items.length > 0) {
                        data.items.forEach((item) => {
                            const rowEl = document.createElement('div');
                            rowEl.className = 'py-2.5 space-y-1';

                            const topRow = document.createElement('div');
                            topRow.className = 'flex items-start justify-between gap-3';

                            const leftCol = document.createElement('div');
                            leftCol.className = 'min-w-0';

                            const nameP = document.createElement('p');
                            nameP.className = 'text-[13px] font-semibold text-stone-900 leading-snug';
                            nameP.textContent = item.nama_barang;

                            const merekP = document.createElement('p');
                            merekP.className = 'text-[11.5px] text-stone-500 mt-0.5';
                            merekP.append('Merek: ');
                            const merekSpan = document.createElement('span');
                            merekSpan.className = 'font-medium text-stone-700';
                            merekSpan.textContent = item.merek ? item.merek : '-';
                            merekP.appendChild(merekSpan);

                            if (item.model_tipe) {
                                merekP.append(' \u2022 Model/Tipe: ');
                                const modelSpan = document.createElement('span');
                                modelSpan.className = 'font-medium text-stone-700';
                                modelSpan.textContent = item.model_tipe;
                                merekP.appendChild(modelSpan);
                            }

                            leftCol.append(nameP, merekP);

                            if (item.nomor_seri) {
                                const serialP = document.createElement('p');
                                serialP.className = 'text-[11.5px] text-stone-500 mt-0.5';
                                serialP.append('No. Seri: ');
                                const serialSpan = document.createElement('span');
                                serialSpan.className = 'font-mono font-medium text-stone-700';
                                serialSpan.textContent = item.nomor_seri;
                                serialP.appendChild(serialSpan);
                                leftCol.appendChild(serialP);
                            }

                            const subEl = document.createElement('span');
                            subEl.className = 'text-[12.5px] font-bold text-stone-900 tabular-nums whitespace-nowrap shrink-0';
                            subEl.textContent = item.subtotal_formatted;

                            topRow.append(leftCol, subEl);

                            const metaRow = document.createElement('div');
                            metaRow.className = 'flex items-center justify-between text-[11.5px] text-stone-500 tabular-nums';

                            const calcEl = document.createElement('span');
                            calcEl.textContent = `${item.jumlah_unit} unit × ${item.harga_formatted}`;

                            const labelEl = document.createElement('span');
                            labelEl.textContent = 'Subtotal';

                            metaRow.append(calcEl, labelEl);

                            rowEl.append(topRow, metaRow);
                            dItemsBody.appendChild(rowEl);
                        });
                    } else {
                        const emptyP = document.createElement('p');
                        emptyP.className = 'py-4 text-center text-xs text-stone-400';
                        emptyP.textContent = data.keterangan || 'Tidak ada rincian item.';
                        dItemsBody.appendChild(emptyP);
                    }
                }

                if (dBuktiBox) {
                    dBuktiBox.innerHTML = '';
                    if (data.has_bukti) {
                        const wrap = document.createElement('div');
                        wrap.className = 'rounded-xl border border-[#E7E3DC] bg-[#FAF9F7] p-3 flex items-center justify-between gap-3';

                        const left = document.createElement('div');
                        left.className = 'flex items-center gap-2.5 min-w-0';

                        const badge = document.createElement('span');
                        badge.className = 'px-2 py-1.5 rounded-lg bg-red-50 border border-red-200 text-[#B14A32] text-[10.5px] font-bold shrink-0';
                        badge.textContent = data.bukti_ext || 'FILE';

                        const textWrap = document.createElement('div');
                        textWrap.className = 'min-w-0';
                        const nameEl = document.createElement('p');
                        nameEl.className = 'text-xs font-semibold text-stone-800 truncate';
                        nameEl.textContent = data.bukti_name || 'Nota Pembelian';
                        const metaEl = document.createElement('p');
                        metaEl.className = 'text-[11px] text-stone-500';
                        metaEl.textContent = data.bukti_meta || '';
                        textWrap.append(nameEl, metaEl);
                        left.append(badge, textWrap);

                        const previewBtn = document.createElement('button');
                        previewBtn.type = 'button';
                        previewBtn.setAttribute('data-pb-preview-btn', '');
                        previewBtn.dataset.previewUrl = data.bukti_url || '';
                        previewBtn.dataset.previewTitle = `Bukti Pembelian ${data.nomor || ''}`.trim();
                        previewBtn.dataset.previewMeta = data.bukti_meta || '';
                        previewBtn.dataset.previewExt = data.bukti_ext || '';
                        previewBtn.className = 'inline-flex items-center gap-1.5 rounded-lg border border-[#DDD7CE] bg-white hover:bg-[#FAF6F1] px-2.5 py-1.5 text-[11.5px] font-semibold text-stone-700 hover:text-stone-900 shrink-0 transition-colors cursor-pointer';
                        previewBtn.title = 'Preview Bukti / Nota';

                        const eyeSvg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                        eyeSvg.setAttribute('class', 'w-3.5 h-3.5');
                        eyeSvg.setAttribute('fill', 'none');
                        eyeSvg.setAttribute('viewBox', '0 0 24 24');
                        eyeSvg.setAttribute('stroke', 'currentColor');
                        eyeSvg.setAttribute('stroke-width', '1.9');
                        const eyeP1 = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                        eyeP1.setAttribute('stroke-linecap', 'round');
                        eyeP1.setAttribute('stroke-linejoin', 'round');
                        eyeP1.setAttribute('d', 'M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z');
                        const eyeP2 = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                        eyeP2.setAttribute('stroke-linecap', 'round');
                        eyeP2.setAttribute('stroke-linejoin', 'round');
                        eyeP2.setAttribute('d', 'M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z');
                        eyeSvg.append(eyeP1, eyeP2);

                        const btnText = document.createElement('span');
                        btnText.textContent = 'Preview';
                        previewBtn.append(eyeSvg, btnText);

                        wrap.append(left, previewBtn);
                        dBuktiBox.appendChild(wrap);
                    } else {
                        const empty = document.createElement('div');
                        empty.className = 'rounded-xl border border-dashed border-[#DDD7CE] bg-[#FAF9F7] px-4 py-4 text-center text-xs text-stone-500';
                        empty.textContent = 'Belum ada bukti barang / nota terunggah.';
                        dBuktiBox.appendChild(empty);
                    }
                }
            }

            const previewModal = document.getElementById('pb-bukti-preview-modal');
            const previewTitle = document.getElementById('pb-preview-title');
            const previewMeta = document.getElementById('pb-preview-meta');
            const previewNewTab = document.getElementById('pb-preview-newtab');
            const previewImg = document.getElementById('pb-preview-image');
            const previewFrame = document.getElementById('pb-preview-frame');

            function closePreviewModal() {
                previewModal?.classList.add('hidden');
                if (previewImg) {
                    previewImg.src = '';
                    previewImg.classList.add('hidden');
                }
                if (previewFrame) {
                    previewFrame.src = 'about:blank';
                    previewFrame.classList.add('hidden');
                }
            }

            document.getElementById('close-pb-preview-modal')?.addEventListener('click', closePreviewModal);
            previewModal?.addEventListener('click', (e) => {
                if (e.target === previewModal) closePreviewModal();
            });

            document.addEventListener('click', (e) => {
                const trigger = e.target.closest('[data-pb-preview-btn]');
                if (!trigger) return;

                const url = trigger.dataset.previewUrl;
                if (!url) return;

                const ext = (trigger.dataset.previewExt || '').toUpperCase();
                const isImage = ['JPG', 'JPEG', 'PNG', 'WEBP'].includes(ext);

                if (previewTitle) previewTitle.textContent = trigger.dataset.previewTitle || 'Preview Bukti Barang / Nota';
                if (previewMeta) previewMeta.textContent = trigger.dataset.previewMeta || '';
                if (previewNewTab) previewNewTab.href = url;

                if (isImage) {
                    if (previewImg) {
                        previewImg.src = url;
                        previewImg.classList.remove('hidden');
                    }
                    if (previewFrame) {
                        previewFrame.src = 'about:blank';
                        previewFrame.classList.add('hidden');
                    }
                } else {
                    if (previewFrame) {
                        previewFrame.src = url;
                        previewFrame.classList.remove('hidden');
                    }
                    if (previewImg) {
                        previewImg.src = '';
                        previewImg.classList.add('hidden');
                    }
                }

                previewModal?.classList.remove('hidden');
            });

            const rows = document.querySelectorAll('[data-pembelian-row]');
            rows.forEach((row) => {
                row.addEventListener('click', (e) => {
                    if (e.target.closest('form') || e.target.closest('button[type="submit"]')) return;

                    let data;
                    try {
                        data = JSON.parse(row.dataset.pembelian || '{}');
                    } catch (_) {
                        return;
                    }

                    rows.forEach((el) => el.classList.remove('bg-[#FAF6F1]'));
                    row.classList.add('bg-[#FAF6F1]');
                    updateDetailPanel(data);

                    if (e.target.closest('[data-pb-edit]')) {
                        if (modalTitle) modalTitle.textContent = `Edit Pembelian ${data.nomor}`;
                        if (modalForm && data.update_url) modalForm.action = data.update_url;
                        if (modalMethod) {
                            modalMethod.value = 'PUT';
                            modalMethod.disabled = false;
                        }
                        if (modalSubmit) modalSubmit.textContent = 'Simpan Perubahan';
                        if (inputPemasok) inputPemasok.value = data.pemasok_id || '';
                        if (inputPengadaan) inputPengadaan.value = data.pengadaan_id || '';
                        if (inputTanggal) inputTanggal.value = data.tanggal_input || '';
                        if (inputStatus) inputStatus.value = data.status_key || 'diproses';
                        if (inputKet) inputKet.value = data.keterangan || '';
                        selectedPbUserIds = Array.isArray(data.pengguna_ids)
                            ? data.pengguna_ids.map((id) => Number(id)).filter((id) => id > 0)
                            : [];
                        if (pbSharedCheckbox) pbSharedCheckbox.checked = Boolean(data.aset_bersama);
                        renderPbUsers();
                        renderFormItems(data.items || []);
                        modal?.classList.remove('hidden');
                    }
                });
            });
        })();
    </script>
@endpush

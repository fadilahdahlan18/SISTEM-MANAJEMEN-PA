<!-- Data Table -->
<div class="overflow-x-auto">
    <table class="w-full text-left border-collapse text-[13px]">
        <thead>
            <tr class="border-b border-[#EFECE6] bg-[#FAF9F7] text-[12px] font-semibold text-stone-600">
                <th class="py-3 pl-5 pr-3 w-12">No</th>
                <th class="py-3 px-3">Kode Aset</th>
                <th class="py-3 px-3">Nama Aset</th>
                <th class="py-3 px-3">Kategori</th>
                <th class="py-3 px-3">Lokasi</th>
                <th class="py-3 px-3">Kondisi</th>
                <th class="py-3 px-3">Status</th>
                <th class="py-3 px-3">Tanggal Diterima</th>
                <th class="py-3 pl-3 pr-5 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#F3F0EB]">
            @forelse($asets as $aset)
                @php
                    $kondisiPill = match ($aset->kondisi) {
                        'baik' => 'bg-[#EDF5E8] text-[#43722E]',
                        'cukup' => 'bg-[#FEF5D8] text-[#9A6E14]',
                        default => 'bg-[#FBEAE7] text-[#B14A32]',
                    };
                    $statusPill = match ($aset->status) {
                        'aktif' => 'bg-[#EDF5E8] text-[#43722E]',
                        'dalam_perbaikan' => 'bg-[#FEF5D8] text-[#9A6E14]',
                        'dipinjam' => 'bg-sky-50 text-sky-700',
                        default => 'bg-stone-100 text-stone-600',
                    };
                @endphp
                <tr class="hover:bg-[#FAF9F7] transition-colors">
                    <td class="py-3 pl-5 pr-3 text-stone-500 tabular-nums">
                        {{ ($asets->firstItem() ?? 1) + $loop->index }}
                    </td>
                    <td class="py-3 px-3 font-mono text-[12px] text-stone-700 whitespace-nowrap">
                        {{ $aset->kode_aset }}
                    </td>
                    <td class="py-3 px-3 font-medium text-stone-900 whitespace-nowrap">
                        <a href="{{ route('aset.show', $aset) }}" class="hover:text-[#5A4232] hover:underline">
                            {{ $aset->nama_aset }}
                        </a>
                    </td>
                    <td class="py-3 px-3 text-stone-600 whitespace-nowrap">
                        {{ $aset->kategori?->nama_kategori ?? '-' }}
                    </td>
                    <td class="py-3 px-3 text-stone-600 whitespace-nowrap">
                        {{ $aset->lokasi?->nama_lokasi ?? '-' }}
                    </td>
                    <td class="py-3 px-3 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11.5px] font-medium {{ $kondisiPill }}">
                            {{ $aset->kondisi_label }}
                        </span>
                    </td>
                    <td class="py-3 px-3 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11.5px] font-medium {{ $statusPill }}">
                            {{ $aset->status_label }}
                        </span>
                    </td>
                    <td class="py-3 px-3 text-stone-600 whitespace-nowrap">
                        {{ \Carbon\Carbon::parse($aset->tanggal_perolehan)->locale('id')->translatedFormat('d M Y') }}
                    </td>
                    <td class="py-3 pl-3 pr-5 whitespace-nowrap">
                        <div class="flex items-center justify-center gap-1.5">
                            <a
                                href="{{ route('aset.show', $aset) }}"
                                title="Lihat Detail"
                                aria-label="Lihat Detail"
                                class="w-7 h-7 rounded-md border border-[#E5E1DA] bg-white hover:bg-stone-50 flex items-center justify-center text-stone-600 transition-colors"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </a>

                            <a
                                href="{{ route('aset.edit', $aset) }}"
                                title="Edit Aset"
                                aria-label="Edit Aset"
                                class="w-7 h-7 rounded-md border border-[#E5E1DA] bg-white hover:bg-amber-50 hover:border-amber-200 flex items-center justify-center text-stone-600 hover:text-amber-700 transition-colors"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                            </a>

                            <form method="POST" action="{{ route('aset.destroy', $aset) }}" onsubmit="return confirm('Hapus aset {{ $aset->nama_aset }}?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    title="Hapus Aset"
                                    aria-label="Hapus Aset"
                                    class="w-7 h-7 rounded-md border border-[#F0D6D2] bg-white hover:bg-red-50 flex items-center justify-center text-[#C44D3B] transition-colors cursor-pointer"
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
                    <td colspan="9" class="py-10 text-center text-stone-500">
                        Tidak ada aset yang sesuai dengan filter.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Footer Pagination -->
<div class="px-5 py-3.5 border-t border-[#EFECE6] flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-[12.5px] text-stone-500">
    <div>
        Menampilkan <span class="font-medium text-stone-700">{{ $asets->firstItem() ?? 0 }}</span> - <span class="font-medium text-stone-700">{{ $asets->lastItem() ?? 0 }}</span> dari <span class="font-medium text-stone-700">{{ $asets->total() }}</span> data
    </div>

    @if($asets->hasPages())
        @php
            $current = $asets->currentPage();
            $last = $asets->lastPage();
            $pages = [];
            for ($i = 1; $i <= $last; $i++) {
                if ($i === 1 || $i === $last || abs($i - $current) <= 1 || ($current <= 3 && $i <= 4) || ($current >= $last - 2 && $i >= $last - 3)) {
                    $pages[] = $i;
                }
            }
            $pages = array_values(array_unique($pages));
        @endphp
        <nav class="flex items-center gap-1.5" aria-label="Pagination">
            @if($asets->onFirstPage())
                <span class="w-8 h-8 rounded-lg border border-[#E7E3DC] bg-stone-50 text-stone-300 flex items-center justify-center">&lsaquo;</span>
            @else
                <a href="{{ $asets->previousPageUrl() }}" class="w-8 h-8 rounded-lg border border-[#E2DDD5] bg-white hover:bg-stone-50 text-stone-700 flex items-center justify-center transition-colors">&lsaquo;</a>
            @endif

            @php $prev = null; @endphp
            @foreach($pages as $page)
                @if($prev !== null && $page - $prev > 1)
                    <span class="w-8 h-8 flex items-center justify-center text-stone-400">...</span>
                @endif

                @if($page === $current)
                    <span class="w-8 h-8 rounded-lg bg-[#5A4232] text-white font-semibold flex items-center justify-center text-xs">{{ $page }}</span>
                @else
                    <a href="{{ $asets->url($page) }}" class="w-8 h-8 rounded-lg border border-[#E2DDD5] bg-white hover:bg-stone-50 text-stone-700 font-medium flex items-center justify-center text-xs transition-colors">{{ $page }}</a>
                @endif

                @php $prev = $page; @endphp
            @endforeach

            @if($asets->hasMorePages())
                <a href="{{ $asets->nextPageUrl() }}" class="w-8 h-8 rounded-lg border border-[#E2DDD5] bg-white hover:bg-stone-50 text-stone-700 flex items-center justify-center transition-colors">&rsaquo;</a>
            @else
                <span class="w-8 h-8 rounded-lg border border-[#E7E3DC] bg-stone-50 text-stone-300 flex items-center justify-center">&rsaquo;</span>
            @endif
        </nav>
    @endif
</div>

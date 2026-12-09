<div class="overflow-x-auto">
    <table class="w-full text-left border-collapse text-[13px]">
        <thead>
            <tr class="border-b border-[#EFECE6] bg-[#FAF9F7] text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                <th class="py-3 pl-5 pr-3">Kode QR</th>
                <th class="py-3 px-3">Nama Aset</th>
                <th class="py-3 px-3">Kategori</th>
                <th class="py-3 px-3">Lokasi</th>
                <th class="py-3 px-3">Status</th>
                <th class="py-3 px-3">Tanggal Dibuat</th>
                <th class="py-3 pl-3 pr-5 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#F3F0EB]">
            @forelse($asets as $aset)
                @php
                    $statusColor = match ($aset->status) {
                        'aktif' => 'text-[#4E7A38]',
                        'tidak_aktif' => 'text-[#B14A32]',
                        'dalam_perbaikan' => 'text-amber-700',
                        default => 'text-sky-700',
                    };
                @endphp
                <tr
                    data-qr-row
                    data-id="{{ $aset->id }}"
                    data-kode="{{ $aset->kode_aset }}"
                    data-nama="{{ $aset->nama_aset }}"
                    data-url="{{ route('aset.show', $aset) }}"
                    data-label-url="{{ route('qr.label', $aset) }}"
                    data-download-url="{{ route('qr.download', $aset) }}"
                    class="cursor-pointer hover:bg-[#FAF6F1] transition-colors {{ $loop->first ? 'bg-[#FAF6F1]' : '' }}"
                >
                    <td class="py-3.5 pl-5 pr-3 font-mono text-[12px] text-stone-700 whitespace-nowrap">
                        {{ $aset->kode_aset }}
                    </td>
                    <td class="py-3.5 px-3 font-medium text-stone-900 whitespace-nowrap">
                        {{ $aset->nama_aset }}
                    </td>
                    <td class="py-3.5 px-3 text-stone-600 whitespace-nowrap">
                        {{ $aset->kategori?->nama_kategori ?? '-' }}
                    </td>
                    <td class="py-3.5 px-3 text-stone-600 whitespace-nowrap">
                        {{ $aset->lokasi?->nama_lokasi ?? '-' }}
                    </td>
                    <td class="py-3.5 px-3 font-semibold whitespace-nowrap {{ $statusColor }}">
                        {{ $aset->status_label }}
                    </td>
                    <td class="py-3.5 px-3 text-stone-600 whitespace-nowrap">
                        {{ $aset->created_at->locale('id')->translatedFormat('d M Y') }}
                    </td>
                    <td class="py-3.5 pl-3 pr-5 whitespace-nowrap">
                        <div class="flex items-center justify-center gap-1.5">
                            <!-- Preview QR Button -->
                            <button
                                type="button"
                                data-qr-preview-btn
                                title="Pratinjau QR Code"
                                aria-label="Pratinjau QR Code"
                                class="w-7 h-7 rounded-md border border-[#E5E1DA] bg-white hover:bg-[#FAF6F1] flex items-center justify-center text-stone-700 transition-colors cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                                </svg>
                            </button>

                            <!-- Print Label Button -->
                            <a
                                href="{{ route('qr.label', $aset) }}"
                                title="Cetak Label QR"
                                aria-label="Cetak Label QR"
                                class="w-7 h-7 rounded-md border border-[#E5E1DA] bg-white hover:bg-stone-50 flex items-center justify-center text-stone-700 transition-colors"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                                </svg>
                            </a>

                            <!-- Download QR Button -->
                            <a
                                href="{{ route('qr.download', $aset) }}"
                                title="Unduh QR Code (SVG)"
                                aria-label="Unduh QR Code"
                                class="w-7 h-7 rounded-md border border-[#E5E1DA] bg-white hover:bg-stone-50 flex items-center justify-center text-stone-700 transition-colors"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                </svg>
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-10 text-center text-stone-500">
                        Tidak ada aset QR Code yang sesuai dengan filter.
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

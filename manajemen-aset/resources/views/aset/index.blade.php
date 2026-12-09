@extends('layouts.app')

@section('title', 'Daftar Aset')

@section('content')
    <div class="max-w-[1440px] mx-auto space-y-5">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3">
                <span class="w-9 h-9 rounded-lg bg-white border border-[#E7E3DC] flex items-center justify-center text-stone-700 shrink-0 mt-0.5 shadow-2xs">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                </span>
                <div>
                    <h1 class="text-2xl sm:text-[28px] font-bold tracking-tight text-stone-900 leading-tight">Daftar Aset</h1>
                    <p class="text-[13.5px] text-stone-500 mt-0.5">Kelola dan pantau seluruh data aset kantor.</p>
                </div>
            </div>

            <a href="{{ route('aset.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white px-4 py-2.5 text-xs sm:text-[13px] font-semibold transition-colors shadow-xs self-start sm:self-auto">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Tambah Aset</span>
            </a>
        </div>

        <!-- 4 Summary Category Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total Aset -->
            <a href="{{ route('aset.index') }}" class="bg-white rounded-xl border {{ $groupFilter === '' && !request()->hasAny(['kategori_id', 'lokasi_id', 'kondisi', 'status', 'search']) ? 'border-[#CBBFB2]' : 'border-[#E7E3DC]' }} px-5 py-4 flex items-center gap-4 shadow-[0_1px_2px_rgba(28,25,23,0.03)] hover:border-stone-300 transition-colors">
                <span class="w-11 h-11 rounded-xl bg-[#FAF6F1] border border-[#EDE6DD] flex items-center justify-center text-[#5A4232] shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-[12.5px] font-medium text-stone-500 truncate">Total Aset</p>
                    <p class="text-[24px] font-bold text-stone-900 leading-tight mt-0.5 tabular-nums">{{ $totalAset }}</p>
                </div>
            </a>

            <!-- Aset Elektronik -->
            <a href="{{ route('aset.index', ['group' => 'elektronik']) }}" class="bg-white rounded-xl border {{ $groupFilter === 'elektronik' ? 'border-[#5A4232] ring-1 ring-[#5A4232]/20' : 'border-[#E7E3DC]' }} px-5 py-4 flex items-center gap-4 shadow-[0_1px_2px_rgba(28,25,23,0.03)] hover:border-stone-300 transition-colors">
                <span class="w-11 h-11 rounded-xl bg-[#FAF6F1] border border-[#EDE6DD] flex items-center justify-center text-[#5A4232] shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-[12.5px] font-medium text-stone-500 truncate">Aset Elektronik</p>
                    <p class="text-[24px] font-bold text-stone-900 leading-tight mt-0.5 tabular-nums">{{ $asetElektronik }}</p>
                </div>
            </a>

            <!-- Aset Furniture -->
            <a href="{{ route('aset.index', ['group' => 'furniture']) }}" class="bg-white rounded-xl border {{ $groupFilter === 'furniture' ? 'border-[#5A4232] ring-1 ring-[#5A4232]/20' : 'border-[#E7E3DC]' }} px-5 py-4 flex items-center gap-4 shadow-[0_1px_2px_rgba(28,25,23,0.03)] hover:border-stone-300 transition-colors">
                <span class="w-11 h-11 rounded-xl bg-[#FAF6F1] border border-[#EDE6DD] flex items-center justify-center text-[#5A4232] shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 13V6a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v7m-10 0h10m-10 0a2 2 0 0 0-2 2v2h14v-2a2 2 0 0 0-2-2m-10 4v3m10-3v3" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-[12.5px] font-medium text-stone-500 truncate">Aset Furniture</p>
                    <p class="text-[24px] font-bold text-stone-900 leading-tight mt-0.5 tabular-nums">{{ $asetFurniture }}</p>
                </div>
            </a>

            <!-- Aset Lainnya -->
            <a href="{{ route('aset.index', ['group' => 'lainnya']) }}" class="bg-white rounded-xl border {{ $groupFilter === 'lainnya' ? 'border-[#5A4232] ring-1 ring-[#5A4232]/20' : 'border-[#E7E3DC]' }} px-5 py-4 flex items-center gap-4 shadow-[0_1px_2px_rgba(28,25,23,0.03)] hover:border-stone-300 transition-colors">
                <span class="w-11 h-11 rounded-xl bg-[#FAF6F1] border border-[#EDE6DD] flex items-center justify-center text-[#5A4232] shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.429 9.75 2.25 12l4.179 2.25m0-4.5 5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0 4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0-5.571 3-5.571-3" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-[12.5px] font-medium text-stone-500 truncate">Aset Lainnya</p>
                    <p class="text-[24px] font-bold text-stone-900 leading-tight mt-0.5 tabular-nums">{{ $asetLainnya }}</p>
                </div>
            </a>
        </div>

        <!-- Unified Filter + Table Card -->
        <div class="bg-white rounded-xl border border-[#E7E3DC] shadow-[0_1px_2px_rgba(28,25,23,0.03)] overflow-hidden">
            <!-- Filter Toolbar -->
            <form id="aset-filter-form" method="GET" action="{{ route('aset.index') }}" class="p-4 border-b border-[#EFECE6] flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
                @if(request()->filled('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                @if($groupFilter !== '')
                    <input id="filter-group-input" type="hidden" name="group" value="{{ $groupFilter }}">
                @endif

                <div class="relative flex-1 min-w-0">
                    <svg class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input
                        id="filter-search-input"
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama aset, kode aset, kategori, kondisi, atau lokasi..."
                        autocomplete="off"
                        class="w-full rounded-lg border border-[#DDD7CE] bg-[#FDFCFB] pl-10 pr-3.5 py-2 text-[13px] text-stone-800 placeholder:text-stone-400 focus:outline-none focus:border-[#5A4232]"
                    >
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 lg:flex items-center gap-2.5 shrink-0">
                    <select id="filter-kategori-select" name="kategori_id" class="lg:w-44 rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-700 focus:outline-none focus:border-[#5A4232] cursor-pointer">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id }}" @selected(request('kategori_id') == $kat->id)>{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>

                    <select id="filter-kondisi-select" name="kondisi" class="lg:w-40 rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-700 focus:outline-none focus:border-[#5A4232] cursor-pointer">
                        <option value="">Semua Kondisi</option>
                        <option value="baik" @selected(request('kondisi') === 'baik')>Baik</option>
                        <option value="cukup" @selected(request('kondisi') === 'cukup')>Cukup</option>
                        <option value="rusak" @selected(request('kondisi') === 'rusak')>Rusak</option>
                    </select>

                    <select id="filter-lokasi-select" name="lokasi_id" class="lg:w-44 rounded-lg border border-[#DDD7CE] bg-white px-3 py-2 text-[13px] text-stone-700 focus:outline-none focus:border-[#5A4232] cursor-pointer">
                        <option value="">Semua Lokasi</option>
                        @foreach($lokasis as $lok)
                            <option value="{{ $lok->id }}" @selected(request('lokasi_id') == $lok->id)>{{ $lok->nama_lokasi }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-[#5A4232] hover:bg-[#493427] text-white px-4 py-2 text-[13px] font-medium transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                        </svg>
                        <span>Filter</span>
                    </button>

                    <a
                        id="filter-reset-btn"
                        href="{{ route('aset.index') }}"
                        class="{{ request()->hasAny(['search', 'kategori_id', 'kondisi', 'lokasi_id', 'status', 'group']) ? 'inline-flex' : 'hidden' }} items-center justify-center rounded-lg border border-[#DDD7CE] bg-white hover:bg-stone-50 px-3 py-2 text-[12.5px] font-medium text-stone-600 transition-colors"
                    >
                        Reset
                    </a>
                </div>
            </form>

            <div id="aset-table-container" class="transition-opacity duration-150">
                @include('aset._table')
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const form = document.getElementById('aset-filter-form');
            const searchInput = document.getElementById('filter-search-input');
            const kategoriSelect = document.getElementById('filter-kategori-select');
            const kondisiSelect = document.getElementById('filter-kondisi-select');
            const lokasiSelect = document.getElementById('filter-lokasi-select');
            const groupInput = document.getElementById('filter-group-input');
            const resetBtn = document.getElementById('filter-reset-btn');
            const container = document.getElementById('aset-table-container');

            if (!form || !container) return;

            let debounceTimer = null;
            let activeController = null;

            function buildParams(extraPageUrl) {
                if (extraPageUrl) {
                    const url = new URL(extraPageUrl, window.location.origin);
                    return url.searchParams;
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

            function syncResetButton(params) {
                if (!resetBtn) return;
                const hasFilter = ['search', 'kategori_id', 'kondisi', 'lokasi_id', 'status', 'group']
                    .some((key) => params.has(key) && params.get(key) !== '');
                resetBtn.classList.toggle('hidden', !hasFilter);
                resetBtn.classList.toggle('inline-flex', hasFilter);
            }

            async function applyFilters(pageUrl = null) {
                const params = buildParams(pageUrl);
                syncResetButton(params);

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
                } catch (err) {
                    if (err.name !== 'AbortError') {
                        window.location.href = cleanUrl;
                    }
                } finally {
                    container.classList.remove('opacity-60');
                }
            }

            // Immediate filter when changing Kategori, Kondisi, or Lokasi
            kategoriSelect?.addEventListener('change', () => {
                if (kategoriSelect.value !== '') {
                    document.getElementById('filter-group-input')?.remove();
                }
                applyFilters();
            });

            kondisiSelect?.addEventListener('change', () => applyFilters());
            lokasiSelect?.addEventListener('change', () => applyFilters());

            // Debounced live filter when typing in search box
            searchInput?.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => applyFilters(), 220);
            });

            // Form submit (clicking Filter button or pressing Enter)
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                clearTimeout(debounceTimer);
                applyFilters();
            });

            // Intercept pagination links inside container for smooth SPA-like paging
            container.addEventListener('click', (e) => {
                const link = e.target.closest('nav[aria-label="Pagination"] a');
                if (!link) return;
                e.preventDefault();
                applyFilters(link.href);
            });
        })();
    </script>
@endpush

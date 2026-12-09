@extends('layouts.app')

@section('title', auth()->user()->isManajemen() ? 'Kelola Profil Pengguna & Karyawan' : 'Kelola Profil Saya')

@section('content')
    <div class="{{ auth()->user()->isManajemen() ? 'max-w-[1440px]' : 'max-w-2xl' }} mx-auto space-y-5">
        <!-- Header & Tab Switch -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-stone-900">Kelola Profil</h1>
                <p class="text-sm text-stone-500 mt-1">
                    @if(auth()->user()->isManajemen())
                        Kelola akun dan profil karyawan, hak akses peran, serta informasi akun Anda.
                    @else
                        Perbarui informasi akun dan kata sandi Anda.
                    @endif
                </p>
            </div>

            @if(auth()->user()->isManajemen())
                <div class="inline-flex rounded-xl bg-white border border-[#E7E3DC] p-1 shadow-2xs self-start">
                    <a
                        href="{{ route('profile.edit') }}"
                        class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors {{ $activeTab === 'pengguna' ? 'bg-[#231E1C] text-white' : 'text-stone-600 hover:text-stone-900' }}"
                    >
                        Profil Karyawan &amp; Staf
                    </a>
                    <a
                        href="{{ route('profile.edit', ['tab' => 'saya']) }}"
                        class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors {{ $activeTab === 'saya' ? 'bg-[#231E1C] text-white' : 'text-stone-600 hover:text-stone-900' }}"
                    >
                        Profil Akun Saya
                    </a>
                </div>
            @endif
        </div>

        @if(auth()->user()->isManajemen() && $activeTab === 'pengguna')
            <!-- Summary Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="card-elevated p-4 sm:p-5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-stone-500">Total Akun Terdaftar</p>
                    <p class="text-2xl sm:text-3xl font-bold text-stone-900 mt-2 tabular-nums">{{ $stats['total_pengguna'] }}</p>
                </div>
                <div class="card-elevated p-4 sm:p-5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-stone-500">Akun Karyawan</p>
                    <p class="text-2xl sm:text-3xl font-bold text-stone-900 mt-2 tabular-nums">{{ $stats['total_karyawan'] }}</p>
                </div>
                <div class="card-elevated p-4 sm:p-5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-stone-500">Akun Manajemen</p>
                    <p class="text-2xl sm:text-3xl font-bold text-stone-900 mt-2 tabular-nums">{{ $stats['total_manajemen'] }}</p>
                </div>
                <div class="card-elevated p-4 sm:p-5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-stone-500">Aset Ber-PIC</p>
                    <p class="text-2xl sm:text-3xl font-bold text-stone-900 mt-2 tabular-nums">{{ $stats['aset_ditugaskan'] }}</p>
                </div>
            </div>

            <!-- Main Grid: Add Form + User Table -->
            <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
                <!-- Add New User Form -->
                <form method="POST" action="{{ route('users.store') }}" class="xl:col-span-4 card-elevated p-5 space-y-3.5 text-sm">
                    @csrf
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-stone-700">Tambah Akun Karyawan / Staf</h2>
                        <p class="text-[11.5px] text-stone-500 mt-0.5">Daftarkan akun baru agar dapat login &amp; memegang aset.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Nama Lengkap *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Andi Pratama" class="w-full rounded-xl border border-[#DDD7CE] bg-[#FDFCFB] px-3 py-2 text-sm focus:outline-none focus:border-[#231E1C]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Email Kantor *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@initsolusi.id" class="w-full rounded-xl border border-[#DDD7CE] bg-[#FDFCFB] px-3 py-2 text-sm focus:outline-none focus:border-[#231E1C]">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Nomor Telepon</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="0812..." class="w-full rounded-xl border border-[#DDD7CE] bg-[#FDFCFB] px-3 py-2 text-sm focus:outline-none focus:border-[#231E1C]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Peran (Role) *</label>
                            <select name="role" required class="w-full rounded-xl border border-[#DDD7CE] bg-[#FDFCFB] px-3 py-2 text-sm focus:outline-none focus:border-[#231E1C]">
                                <option value="karyawan" @selected(old('role', 'karyawan') === 'karyawan')>Karyawan</option>
                                <option value="manajemen" @selected(old('role') === 'manajemen')>Manajemen</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Jabatan / Divisi</label>
                        <input type="text" name="jabatan" value="{{ old('jabatan') }}" placeholder="Contoh: Backend Developer" class="w-full rounded-xl border border-[#DDD7CE] bg-[#FDFCFB] px-3 py-2 text-sm focus:outline-none focus:border-[#231E1C]">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Kata Sandi *</label>
                            <input type="password" name="password" required minlength="6" placeholder="Min. 6 karakter" class="w-full rounded-xl border border-[#DDD7CE] bg-[#FDFCFB] px-3 py-2 text-sm focus:outline-none focus:border-[#231E1C]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Konfirmasi *</label>
                            <input type="password" name="password_confirmation" required minlength="6" placeholder="Ulangi sandi" class="w-full rounded-xl border border-[#DDD7CE] bg-[#FDFCFB] px-3 py-2 text-sm focus:outline-none focus:border-[#231E1C]">
                        </div>
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-[#231E1C] hover:bg-[#38312E] text-white py-2.5 text-sm font-semibold transition-colors cursor-pointer">
                        + Daftarkan Akun
                    </button>
                </form>

                <!-- Users Directory -->
                <div class="xl:col-span-8 card-elevated overflow-hidden">
                    <div class="p-4 sm:p-5 border-b border-[#EFECE6] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex flex-wrap gap-1.5 text-xs font-semibold">
                            <a href="{{ route('profile.edit', array_filter(['search' => request('search')])) }}" class="px-3 py-1.5 rounded-lg border transition-colors {{ $roleFilter === '' ? 'bg-[#231E1C] text-white border-[#231E1C]' : 'bg-white text-stone-600 border-[#E2DDD5] hover:bg-stone-50' }}">Semua</a>
                            <a href="{{ route('profile.edit', array_filter(['role' => 'karyawan', 'search' => request('search')])) }}" class="px-3 py-1.5 rounded-lg border transition-colors {{ $roleFilter === 'karyawan' ? 'bg-[#231E1C] text-white border-[#231E1C]' : 'bg-white text-stone-600 border-[#E2DDD5] hover:bg-stone-50' }}">Karyawan</a>
                            <a href="{{ route('profile.edit', array_filter(['role' => 'manajemen', 'search' => request('search')])) }}" class="px-3 py-1.5 rounded-lg border transition-colors {{ $roleFilter === 'manajemen' ? 'bg-[#231E1C] text-white border-[#231E1C]' : 'bg-white text-stone-600 border-[#E2DDD5] hover:bg-stone-50' }}">Manajemen</a>
                        </div>

                        <form method="GET" action="{{ route('profile.edit') }}" class="flex gap-2">
                            @if($roleFilter !== '')
                                <input type="hidden" name="role" value="{{ $roleFilter }}">
                            @endif
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, jabatan..." class="rounded-xl border border-[#DDD7CE] bg-[#FDFCFB] px-3 py-1.5 text-xs w-52 focus:outline-none focus:border-[#231E1C]">
                            <button type="submit" class="rounded-xl bg-[#231E1C] text-white px-3.5 py-1.5 text-xs font-semibold cursor-pointer">Cari</button>
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-[13px]">
                            <thead>
                                <tr class="border-b border-[#EFECE6] bg-[#FAF9F6] text-[11px] font-bold uppercase tracking-wider text-stone-500">
                                    <th class="py-3 px-5">Pengguna &amp; Jabatan</th>
                                    <th class="py-3 px-4">Kontak</th>
                                    <th class="py-3 px-4">Peran</th>
                                    <th class="py-3 px-4">Aset Dipegang</th>
                                    <th class="py-3 px-5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F3F0EB]">
                                @forelse($users as $item)
                                    @php
                                        $itemInitials = collect(explode(' ', trim($item->name)))->filter()->take(2)->map(fn ($p) => strtoupper(mb_substr($p, 0, 1)))->implode('');
                                    @endphp
                                    <tr class="hover:bg-[#FAF9F6] transition-colors">
                                        <td class="py-3.5 px-5">
                                            <div class="flex items-center gap-3">
                                                <span class="w-9 h-9 rounded-full bg-[#231E1C] text-white text-xs font-bold flex items-center justify-center shrink-0">
                                                    {{ $itemInitials ?: 'U' }}
                                                </span>
                                                <div>
                                                    <div class="font-semibold text-stone-900 flex items-center gap-1.5">
                                                        <span>{{ $item->name }}</span>
                                                        @if($item->id === $user->id)
                                                            <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded bg-stone-200 text-stone-700">Anda</span>
                                                        @endif
                                                    </div>
                                                    <div class="text-xs text-stone-500">{{ $item->jabatan ?: 'Belum diatur' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <div class="text-stone-800 font-medium">{{ $item->email }}</div>
                                            <div class="text-xs text-stone-500">{{ $item->phone ?: '-' }}</div>
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $item->role === 'manajemen' ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-sky-50 text-sky-800 border-sky-200' }}">
                                                {{ ucfirst($item->role) }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <span class="font-semibold text-stone-800 tabular-nums">{{ $item->asets_count }}</span>
                                            <span class="text-xs text-stone-500">unit</span>
                                        </td>
                                        <td class="py-3.5 px-5 text-right whitespace-nowrap space-x-2">
                                            <button
                                                type="button"
                                                data-name="{{ $item->name }}"
                                                data-email="{{ $item->email }}"
                                                data-phone="{{ $item->phone ?? '' }}"
                                                data-jabatan="{{ $item->jabatan ?? '' }}"
                                                data-role="{{ $item->role }}"
                                                data-action="{{ route('users.update', $item) }}"
                                                onclick="openEditUserModal(this)"
                                                class="text-xs font-semibold text-amber-700 hover:text-amber-900 cursor-pointer"
                                            >
                                                Edit
                                            </button>
                                            @if($item->id !== $user->id)
                                                <form method="POST" action="{{ route('users.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus akun {{ $item->name }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-xs font-semibold text-red-700 hover:text-red-900 cursor-pointer">Hapus</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-stone-500">Tidak ada profil pengguna yang cocok.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($users->hasPages())
                        <div class="px-5 py-3 border-t border-[#EFECE6]">{{ $users->links() }}</div>
                    @endif
                </div>
            </div>

            <!-- Edit User Modal -->
            <div id="edit-user-modal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-[1px] flex items-center justify-center p-4">
                <div class="w-full max-w-lg card-elevated p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                        <div>
                            <h3 class="text-base font-bold text-stone-900">Edit Profil Pengguna</h3>
                            <p class="text-xs text-stone-500">Perbarui data karyawan, peran, atau atur ulang kata sandi.</p>
                        </div>
                        <button type="button" onclick="closeEditUserModal()" class="text-xs font-semibold text-stone-500 hover:text-stone-900 cursor-pointer">Tutup &times;</button>
                    </div>

                    <form id="edit-user-form" method="POST" action="" class="space-y-3.5 text-sm">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-stone-600 mb-1">Nama Lengkap *</label>
                                <input id="edit-name" type="text" name="name" required class="w-full rounded-xl border border-[#DDD7CE] px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-stone-600 mb-1">Email *</label>
                                <input id="edit-email" type="email" name="email" required class="w-full rounded-xl border border-[#DDD7CE] px-3 py-2 text-sm">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-stone-600 mb-1">Nomor Telepon</label>
                                <input id="edit-phone" type="text" name="phone" class="w-full rounded-xl border border-[#DDD7CE] px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-stone-600 mb-1">Peran *</label>
                                <select id="edit-role" name="role" required class="w-full rounded-xl border border-[#DDD7CE] px-3 py-2 text-sm">
                                    <option value="karyawan">Karyawan</option>
                                    <option value="manajemen">Manajemen</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Jabatan / Divisi</label>
                            <input id="edit-jabatan" type="text" name="jabatan" class="w-full rounded-xl border border-[#DDD7CE] px-3 py-2 text-sm">
                        </div>

                        <div class="pt-2 border-t border-stone-100 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-stone-600 mb-1">Kata Sandi Baru (Opsional)</label>
                                <input type="password" name="password" minlength="6" placeholder="Kosongkan jika tetap" class="w-full rounded-xl border border-[#DDD7CE] px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-stone-600 mb-1">Konfirmasi Sandi Baru</label>
                                <input type="password" name="password_confirmation" minlength="6" placeholder="Ulangi sandi baru" class="w-full rounded-xl border border-[#DDD7CE] px-3 py-2 text-sm">
                            </div>
                        </div>

                        <div class="pt-2 flex justify-end gap-2">
                            <button type="button" onclick="closeEditUserModal()" class="rounded-xl border border-[#DDD7CE] px-4 py-2 text-xs font-semibold text-stone-700 cursor-pointer">Batal</button>
                            <button type="submit" class="rounded-xl bg-[#231E1C] hover:bg-[#38312E] text-white px-5 py-2 text-xs font-semibold cursor-pointer">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        @else
            <!-- Self Profile Form (Manajemen "Profil Saya" Tab & Karyawan) -->
            <form method="POST" action="{{ route('profile.update') }}" class="max-w-2xl card-elevated p-6 space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1.5">Nama Lengkap *</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-[#DDD7CE] px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1.5">Email *</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border border-[#DDD7CE] px-3.5 py-2 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1.5">Nomor Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-xl border border-[#DDD7CE] px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1.5">Jabatan</label>
                        <input type="text" name="jabatan" value="{{ old('jabatan', $user->jabatan) }}" class="w-full rounded-xl border border-[#DDD7CE] px-3.5 py-2 text-sm">
                    </div>
                </div>

                <div class="pt-3 border-t border-stone-100 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1.5">Kata Sandi Baru (Opsional)</label>
                        <input type="password" name="password" class="w-full rounded-xl border border-[#DDD7CE] px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1.5">Konfirmasi Kata Sandi</label>
                        <input type="password" name="password_confirmation" class="w-full rounded-xl border border-[#DDD7CE] px-3.5 py-2 text-sm">
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="rounded-xl bg-[#231E1C] hover:bg-[#38312E] text-white px-5 py-2.5 text-sm font-semibold cursor-pointer">
                        Simpan Profil
                    </button>
                </div>
            </form>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        function openEditUserModal(btn) {
            const modal = document.getElementById('edit-user-modal');
            const form = document.getElementById('edit-user-form');
            if (!modal || !form) return;

            form.action = btn.dataset.action || '';
            document.getElementById('edit-name').value = btn.dataset.name || '';
            document.getElementById('edit-email').value = btn.dataset.email || '';
            document.getElementById('edit-phone').value = btn.dataset.phone || '';
            document.getElementById('edit-jabatan').value = btn.dataset.jabatan || '';
            document.getElementById('edit-role').value = btn.dataset.role || 'karyawan';

            modal.classList.remove('hidden');
        }

        function closeEditUserModal() {
            document.getElementById('edit-user-modal')?.classList.add('hidden');
        }
    </script>
@endpush

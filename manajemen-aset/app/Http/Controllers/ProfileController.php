<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\User;
use App\Services\AssetRetentionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        if (! $user->isManajemen()) {
            return view('profile.edit', [
                'user' => $user,
                'activeTab' => 'saya',
            ]);
        }

        $activeTab = $request->query('tab') === 'saya' ? 'saya' : 'pengguna';
        $roleFilter = $request->string('role')->toString();
        $search = $request->string('search')->toString();

        $users = User::withCount('asets')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('jabatan', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when(in_array($roleFilter, ['karyawan', 'manajemen'], true), fn ($q) => $q->where('role', $roleFilter))
            ->orderByRaw("CASE WHEN role = 'karyawan' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total_pengguna' => User::count(),
            'total_karyawan' => User::where('role', 'karyawan')->count(),
            'total_manajemen' => User::where('role', 'manajemen')->count(),
            'aset_ditugaskan' => Aset::whereNotNull('penanggung_jawab_user_id')->count(),
        ];

        return view('profile.edit', [
            'user' => $user,
            'users' => $users,
            'stats' => $stats,
            'activeTab' => $activeTab,
            'roleFilter' => $roleFilter,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:30'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'jabatan' => $validated['jabatan'] ?? null,
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        $redirectParams = $user->isManajemen() ? ['tab' => 'saya'] : [];

        return redirect()->route('profile.edit', $redirectParams)
            ->with('success', 'Profil Anda berhasil diperbarui.');
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'role' => ['required', 'in:karyawan,manajemen'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $newUser = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'jabatan' => $validated['jabatan'] ?? null,
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('profile.edit')
            ->with('success', "Akun {$newUser->name} ({$newUser->role}) berhasil ditambahkan.");
    }

    public function updateUser(Request $request, User $targetUser): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $targetUser->id],
            'phone' => ['nullable', 'string', 'max:30'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'role' => ['required', 'in:karyawan,manajemen'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        if ($targetUser->id === $request->user()->id && $validated['role'] !== 'manajemen') {
            return back()->with('error', 'Anda tidak dapat menurunkan peran akun Anda sendiri yang sedang aktif.');
        }

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'jabatan' => $validated['jabatan'] ?? null,
            'role' => $validated['role'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $targetUser->update($data);

        return redirect()->route('profile.edit')
            ->with('success', "Profil {$targetUser->name} berhasil diperbarui.");
    }

    public function destroyUser(Request $request, User $targetUser): RedirectResponse
    {
        if ($targetUser->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.');
        }

        if ($targetUser->asets()->exists()) {
            return back()->with('error', "Akun {$targetUser->name} tidak dapat dihapus karena masih menjadi penanggung jawab aset. Alihkan penanggung jawab aset terlebih dahulu.");
        }

        $nama = $targetUser->name;
        $targetUser->delete();

        return redirect()->route('profile.edit')
            ->with('success', "Akun {$nama} berhasil dihapus.");
    }

    public function settings(AssetRetentionService $retentionService): View
    {
        return view('settings.index', [
            'retensiBulan' => $retentionService->getRetentionMonths(),
            'retentionOptions' => AssetRetentionService::allowedOptions(),
        ]);
    }
}

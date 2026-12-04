<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    // Role yang boleh diberikan melalui Manajemen Pengguna.
    // Super Admin tidak bisa diberikan melalui form ini.
    private array $allowedRoles = [
        'user_divisi',
        'atasan',
        'hc_ga_manager',
        'admin_ga',
        'koordinator',
    ];

    public function index(Request $request)
    {
        $query = User::with('roles')->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                    ->orWhere('email', 'ilike', "%{$search}%")
                    ->orWhere('nik', 'ilike', "%{$search}%")
                    ->orWhere('dept_divisi', 'ilike', "%{$search}%");
            });
        }

        $users = $query->paginate(10)->withQueryString();

        return view('superadmin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::whereIn('name', $this->allowedRoles)
            ->where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        return view('superadmin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'max:50', 'unique:users,nik'],
            'jabatan' => ['required', 'string', 'max:255'],
            'dept_divisi' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in($this->allowedRoles)],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'nik' => $validated['nik'],
            'jabatan' => $validated['jabatan'],
            'dept_divisi' => $validated['dept_divisi'],
            'no_hp' => $validated['no_hp'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->assignRole($validated['role']);

        return redirect()
            ->route('admin.superadmin.users.index')
            ->with('success', 'Akun pengguna berhasil dibuat.');
    }

    public function edit(User $user)
    {
        // Akun Super Admin tidak dapat diubah melalui menu ini.
        if ($user->hasRole('super_admin')) {
            return redirect()
                ->route('admin.superadmin.users.index')
                ->with('error', 'Akun Super Admin dilindungi.');
        }

        $roles = Role::whereIn('name', $this->allowedRoles)
            ->where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        $currentRole = $user->getRoleNames()->first();

        return view('superadmin.users.edit', compact(
            'user',
            'roles',
            'currentRole'
        ));
    }

    public function update(Request $request, User $user)
    {
        if ($user->hasRole('super_admin')) {
            return redirect()
                ->route('admin.superadmin.users.index')
                ->with('error', 'Akun Super Admin dilindungi.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'nik')->ignore($user->id),
            ],
            'jabatan' => ['required', 'string', 'max:255'],
            'dept_divisi' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in($this->allowedRoles)],
        ]);

        $user->update([
            'name' => $validated['name'],
            'nik' => $validated['nik'],
            'jabatan' => $validated['jabatan'],
            'dept_divisi' => $validated['dept_divisi'],
            'no_hp' => $validated['no_hp'],
            'email' => $validated['email'],
        ]);

        if (!empty($validated['password'])) {
            $user->update([
                'password' => Hash::make($validated['password']),
            ]);
        }

        $user->syncRoles([$validated['role']]);

        return redirect()
            ->route('admin.superadmin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->hasRole('super_admin')) {
            return back()->with('error', 'Akun Super Admin tidak boleh dihapus melalui menu ini.');
        }

        if ($user->bookings()->exists()) {
            return back()->with(
                'error',
                'Akun tidak dapat dihapus karena memiliki riwayat peminjaman.'
            );
        }

        $user->delete();

        return redirect()
            ->route('admin.superadmin.users.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }
}

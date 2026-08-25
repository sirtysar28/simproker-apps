<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeAccess($request);

        $query = User::with(['department', 'roles'])
            ->when($request->get('q'), fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$s}%")
                ->orWhere('username', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%")))
            ->when($request->get('role'), fn ($q, $r) => $q->role($r))
            ->orderBy('name');

        return view('master.users.index', [
            'users' => $query->paginate(10)->withQueryString(),
            'roles' => ['super_admin' => 'Super Admin', 'admin' => 'Admin / Supervisor', 'pic' => 'PIC / Pelaksana', 'viewer' => 'Viewer / Management'],
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function create(Request $request)
    {
        $this->authorizeAccess($request);

        return view('master.users.form', [
            'user' => new User(),
            'roles' => ['super_admin' => 'Super Admin', 'admin' => 'Admin / Supervisor', 'pic' => 'PIC / Pelaksana', 'viewer' => 'Viewer / Management'],
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeAccess($request);

        $data = $this->validateData($request);
        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);
        $user->assignRole($data['role']);

        ActivityLogger::log('create', "Membuat user {$user->name} ({$user->username}) dengan role {$data['role']}.", 'users');

        return redirect()->route('master.users.index')->with('success', 'User berhasil dibuat.');
    }

    public function edit(Request $request, User $user)
    {
        $this->authorizeAccess($request);

        return view('master.users.form', [
            'user' => $user,
            'roles' => ['super_admin' => 'Super Admin', 'admin' => 'Admin / Supervisor', 'pic' => 'PIC / Pelaksana', 'viewer' => 'Viewer / Management'],
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeAccess($request);

        $data = $this->validateData($request, $user);
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);
        $user->syncRoles([$data['role']]);

        ActivityLogger::log('update', "Memperbarui user {$user->name} ({$user->username}).", 'users');

        return redirect()->route('master.users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        $this->authorizeAccess($request);

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }
        if ($user->assignedWorks()->count() > 0) {
            return back()->with('error', 'User masih memiliki pekerjaan yang ditugaskan. Re-assign pekerjaan terlebih dahulu.');
        }

        ActivityLogger::log('delete', "Menghapus user {$user->name} ({$user->username}).", 'users');
        $user->delete();

        return back()->with('success', 'User telah dihapus.');
    }

    private function authorizeAccess(Request $request): void
    {
        abort_unless($request->user()->hasRole('super_admin'), 403, 'Hanya Super Admin yang dapat mengelola user.');
    }

    private function validateData(Request $request, ?User $user = null): array
    {
        $userId = $user?->id ?? 'NULL';
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($userId)],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($userId)],
            'phone' => ['nullable', 'string', 'max:30'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'position' => ['nullable', 'string', 'max:100'],
            'role' => ['required', 'in:super_admin,admin,pic,viewer'],
            'is_active' => ['nullable', 'boolean'],
            'password' => [$user ? 'nullable' : 'required', Password::min(6)],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan.',
            'role.required' => 'Role wajib dipilih.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        return \App\Support\ColumnFilter::onlyExisting($data, 'users');
    }
}

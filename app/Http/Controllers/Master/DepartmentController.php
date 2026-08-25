<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeAccess();
        return view('master.departments.index', [
            'departments' => Department::withCount('works')->orderBy('name')->paginate(10),
            'editDepartment' => $request->filled('edit') ? Department::find($request->edit) : null,
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeAccess();
        $data = $this->validateData($request);
        Department::create($data);
        ActivityLogger::log('create', "Membuat divisi {$data['name']}.", 'master');
        return back()->with('success', 'Divisi berhasil dibuat.');
    }

    public function update(Request $request, Department $department)
    {
        $this->authorizeAccess();
        $data = $this->validateData($request, $department);
        $department->update($data);
        ActivityLogger::log('update', "Memperbarui divisi {$data['name']}.", 'master');
        return back()->with('success', 'Divisi berhasil diperbarui.');
    }

    public function destroy(Request $request, Department $department)
    {
        $this->authorizeAccess();
        if ($department->works()->count() > 0 || $department->users()->count() > 0) {
            return back()->with('error', 'Divisi masih digunakan oleh pekerjaan atau user.');
        }
        ActivityLogger::log('delete', "Menghapus divisi {$department->name}.", 'master');
        $department->delete();
        return back()->with('success', 'Divisi telah dihapus.');
    }

    private function authorizeAccess(): void
    {
        abort_unless(auth()->user()->isAdminLevel(), 403, 'Hanya admin yang dapat mengelola master data.');
    }

    private function validateData(Request $request, ?Department $department = null): array
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('departments', 'code')->ignore($department?->id)],
            'name' => ['required', 'string', 'max:100'],
            'head_name' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'code.required' => 'Kode divisi wajib diisi.',
            'code.unique' => 'Kode divisi sudah digunakan.',
            'name.required' => 'Nama divisi wajib diisi.',
        ]);

        return \App\Support\ColumnFilter::onlyExisting($data, 'departments');
    }
}

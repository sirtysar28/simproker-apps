<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\WorkType;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WorkTypeController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeAccess();
        return view('master.work-types.index', [
            'workTypes' => WorkType::withCount('works')->orderBy('name')->paginate(10),
            'editWorkType' => $request->filled('edit') ? WorkType::find($request->edit) : null,
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeAccess();
        $data = $this->validateData($request);
        WorkType::create($data);
        ActivityLogger::log('create', "Membuat jenis pekerjaan {$data['name']}.", 'master');
        return back()->with('success', 'Jenis pekerjaan berhasil dibuat.');
    }

    public function update(Request $request, WorkType $workType)
    {
        $this->authorizeAccess();
        $data = $this->validateData($request, $workType);
        $workType->update($data);
        ActivityLogger::log('update', "Memperbarui jenis pekerjaan {$data['name']}.", 'master');
        return back()->with('success', 'Jenis pekerjaan berhasil diperbarui.');
    }

    public function destroy(Request $request, WorkType $workType)
    {
        $this->authorizeAccess();
        if ($workType->works()->count() > 0) {
            return back()->with('error', 'Jenis pekerjaan masih digunakan oleh data pekerjaan.');
        }
        ActivityLogger::log('delete', "Menghapus jenis pekerjaan {$workType->name}.", 'master');
        $workType->delete();
        return back()->with('success', 'Jenis pekerjaan telah dihapus.');
    }

    private function authorizeAccess(): void
    {
        abort_unless(auth()->user()->isAdminLevel(), 403, 'Hanya admin yang dapat mengelola master data.');
    }

    private function validateData(Request $request, ?WorkType $workType = null): array
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('work_types', 'code')->ignore($workType?->id)],
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'code.required' => 'Kode wajib diisi.',
            'code.unique' => 'Kode sudah digunakan.',
            'name.required' => 'Nama jenis pekerjaan wajib diisi.',
        ]);

        return \App\Support\ColumnFilter::onlyExisting($data, 'work_types');
    }
}

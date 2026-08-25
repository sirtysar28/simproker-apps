<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Region;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RegionController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeAccess();
        return view('master.regions.index', [
            'regions' => Region::withCount('works')->orderBy('province')->orderBy('city')->paginate(10),
            'editRegion' => $request->filled('edit') ? Region::find($request->edit) : null,
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeAccess();
        $data = $this->validateData($request);
        Region::create($data);
        ActivityLogger::log('create', "Membuat wilayah {$data['city']}.", 'master');
        return back()->with('success', 'Wilayah berhasil dibuat.');
    }

    public function update(Request $request, Region $region)
    {
        $this->authorizeAccess();
        $data = $this->validateData($request, $region);
        $region->update($data);
        ActivityLogger::log('update', "Memperbarui wilayah {$data['city']}.", 'master');
        return back()->with('success', 'Wilayah berhasil diperbarui.');
    }

    public function destroy(Request $request, Region $region)
    {
        $this->authorizeAccess();
        if ($region->works()->count() > 0) {
            return back()->with('error', 'Wilayah masih digunakan oleh pekerjaan.');
        }
        ActivityLogger::log('delete', "Menghapus wilayah {$region->city}.", 'master');
        $region->delete();
        return back()->with('success', 'Wilayah telah dihapus.');
    }

    private function authorizeAccess(): void
    {
        abort_unless(auth()->user()->isAdminLevel(), 403, 'Hanya admin yang dapat mengelola master data.');
    }

    private function validateData(Request $request, ?Region $region = null): array
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('regions', 'code')->ignore($region?->id)],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'village' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'code.required' => 'Kode wilayah wajib diisi.',
            'code.unique' => 'Kode wilayah sudah digunakan.',
            'province.required' => 'Provinsi wajib diisi.',
            'city.required' => 'Kabupaten/Kota wajib diisi.',
        ]);

        return \App\Support\ColumnFilter::onlyExisting($data, 'regions');
    }
}

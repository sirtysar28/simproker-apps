<?php

namespace App\Http\Controllers;

use App\Enums\WorkPriority;
use App\Enums\WorkStatus;
use App\Models\Department;
use App\Models\Region;
use App\Models\User;
use App\Models\Work;
use App\Models\WorkType;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;

class WorkController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $filters = $this->filters($request);

        $query = Work::with(['workType', 'department', 'region', 'pic', 'creator'])
            ->latest();

        // PIC hanya melihat pekerjaannya sendiri
        if ($user->isPic() && !$user->isAdminLevel()) {
            $query->where('pic_user_id', $user->id);
        }

        $this->applyFilters($query, $filters);

        $works = $query->paginate(10)->withQueryString();

        return view('works.index', [
            'works' => $works,
            'filters' => $filters,
            'departments' => Department::orderBy('name')->get(),
            'workTypes' => WorkType::orderBy('name')->get(),
            'pics' => $this->getPicUsers(),
            'statuses' => WorkStatus::options(),
            'priorities' => WorkPriority::options(),
        ]);
    }

    public function myWorks(Request $request)
    {
        $status = $request->get('status');
        $query = Work::with(['workType', 'department'])
            ->where('pic_user_id', $request->user()->id)
            ->latest();

        if ($status && WorkStatus::tryFrom($status)) {
            $query->where('status', $status);
        }

        return view('works.my', [
            'works' => $query->paginate(10)->withQueryString(),
            'status' => $status,
            'pics' => $this->getPicUsers(),
            'statuses' => WorkStatus::options(),
            'counts' => [
                'all' => Work::where('pic_user_id', $request->user()->id)->count(),
                'active' => Work::where('pic_user_id', $request->user()->id)->active()->count(),
                'verification' => Work::where('pic_user_id', $request->user()->id)->where('status', 'menunggu_verifikasi')->count(),
                'overdue' => Work::where('pic_user_id', $request->user()->id)->overdue()->count(),
            ],
        ]);
    }

    public function verificationQueue(Request $request)
    {
        abort_unless($request->user()->isAdminLevel(), 403, 'Hanya admin yang dapat memverifikasi pekerjaan.');

        $works = Work::with(['pic', 'department', 'workType', 'files'])
            ->where('status', 'menunggu_verifikasi')
            ->oldest('updated_at')
            ->paginate(10);

        return view('works.verification', compact('works'));
    }

    private function filters(Request $request): array
    {
        return [
            'q' => $request->get('q'),
            'status' => $request->get('status'),
            'priority' => $request->get('priority'),
            'department_id' => $request->get('department_id'),
            'work_type_id' => $request->get('work_type_id'),
            'pic_user_id' => $request->get('pic_user_id'),
            'overdue' => $request->boolean('overdue'),
            'date_from' => $request->get('date_from'),
            'date_to' => $request->get('date_to'),
        ];
    }

    private function applyFilters($query, array $f): void
    {
        if ($f['q']) {
            $q = $f['q'];
            $query->where(function ($w) use ($q) {
                $w->where('work_number', 'like', "%{$q}%")
                    ->orWhere('title', 'like', "%{$q}%")
                    ->orWhere('location_name', 'like', "%{$q}%")
                    ->orWhereHas('pic', fn ($p) => $p->where('name', 'like', "%{$q}%"));
            });
        }
        if ($f['status'] && WorkStatus::tryFrom($f['status'])) {
            $query->where('status', $f['status']);
        }
        if ($f['priority'] && WorkPriority::tryFrom($f['priority'])) {
            $query->where('priority', $f['priority']);
        }
        if ($f['department_id']) {
            $query->where('department_id', $f['department_id']);
        }
        if ($f['work_type_id']) {
            $query->where('work_type_id', $f['work_type_id']);
        }
        if ($f['pic_user_id']) {
            $query->where('pic_user_id', $f['pic_user_id']);
        }
        if ($f['overdue']) {
            $query->overdue();
        }
        if ($f['date_from']) {
            $query->whereDate('target_date', '>=', $f['date_from']);
        }
        if ($f['date_to']) {
            $query->whereDate('target_date', '<=', $f['date_to']);
        }
    }

    public function create()
    {
        $this->authorize('create', Work::class);

        return view('works.create', array_merge($this->formOptions(), ['work' => new Work()]));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Work::class);

        $data = $this->validateWork($request);
        $data['work_number'] = Work::generateWorkNumber();
        $data['created_by'] = $request->user()->id;
        $data['status'] = empty($data['pic_user_id']) ? 'menunggu_penugasan' : 'ditugaskan';
        if ($data['status'] === 'ditugaskan') {
            $data['progress'] = 0;
        }

        $work = Work::create($data);

        if ($work->pic) {
            $work->pic->notify(new \App\Notifications\WorkAssigned($work));
        }

        ActivityLogger::log('create', "Membuat pekerjaan {$work->work_number} — {$work->title}.", 'works', $work->id);

        return redirect()->route('works.show', $work)
            ->with('success', "Pekerjaan {$work->work_number} berhasil dibuat.");
    }

    public function show(Work $work)
    {
        $this->authorize('view', $work);

        $work->load([
            'workType', 'department', 'region', 'pic', 'creator',
            'progressHistories.user', 'locations.user', 'files.user',
            'notes.user', 'issues.user', 'issues.resolver', 'verifications.verifier',
        ]);

        $user = request()->user();
        $canSeeInternal = $user->isAdminLevel() || $user->hasRole('super_admin');

        return view('works.show', [
            'work' => $work,
            'notes' => $work->notes->filter(fn ($n) => !$n->is_internal || $canSeeInternal || $n->user_id === $user->id)->values(),
        ]);
    }

    public function edit(Work $work)
    {
        $this->authorize('update', $work);

        return view('works.edit', array_merge($this->formOptions(), ['work' => $work]));
    }

    public function update(Request $request, Work $work)
    {
        $this->authorize('update', $work);

        $data = $this->validateWork($request, $work);
        $oldPic = $work->pic_user_id;
        $work->update($data);

        // Jika PIC baru ditetapkan / diganti
        if (!empty($data['pic_user_id']) && $data['pic_user_id'] != $oldPic) {
            if (in_array($work->status, ['draft', 'menunggu_penugasan', 'ditugaskan'])) {
                $work->update(['status' => 'ditugaskan']);
            }
            if ($work->pic) {
                $work->pic->notify(new \App\Notifications\WorkAssigned($work));
            }
            ActivityLogger::log('assign', "Menetapkan PIC {$work->pic?->name} untuk pekerjaan {$work->work_number}.", 'works', $work->id);
        }

        ActivityLogger::log('update', "Memperbarui data pekerjaan {$work->work_number}.", 'works', $work->id);

        return redirect()->route('works.show', $work)
            ->with('success', 'Pekerjaan berhasil diperbarui.');
    }

    public function destroy(Work $work)
    {
        $this->authorize('delete', $work);

        // Hapus file fisik
        foreach ($work->files as $file) {
            \Storage::disk('public')->delete($file->file_path);
        }
        $number = $work->work_number;
        $work->delete();

        ActivityLogger::log('delete', "Menghapus pekerjaan {$number}.", 'works');

        return redirect()->route('works.index')
            ->with('success', "Pekerjaan {$number} telah dihapus.");
    }

    public function reportPdf(Work $work)
    {
        $work->load(['workType', 'department', 'region', 'pic', 'progressHistories.user', 'verifications.verifier', 'files']);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('works.pdf', ['work' => $work]);
        ActivityLogger::log('export', "Export PDF detail pekerjaan {$work->work_number}.", 'works', $work->id);

        return $pdf->download($work->work_number . '.pdf');
    }

    private function formOptions(): array
    {
        return [
            'departments' => Department::where('is_active', true)->orderBy('name')->get(),
            'workTypes' => WorkType::where('is_active', true)->orderBy('name')->get(),
            'regions' => Region::where('is_active', true)->orderBy('city')->get(),
            'pics' => $this->getPicUsers(),
            'priorities' => WorkPriority::options(),
        ];
    }

    private function getPicUsers()
    {
        $available = \Spatie\Permission\Models\Role::pluck('name')->toArray();
        $picRole = in_array('pic', $available) ? 'pic' : (in_array('staff', $available) ? 'staff' : null);

        if ($picRole) {
            return User::role($picRole)->where('is_active', true)->orderBy('name')->get();
        }
        return User::where('is_active', true)
            ->whereDoesntHave('roles', fn ($q) => $q->whereIn('name', ['super_admin', 'admin', 'viewer']))
            ->orderBy('name')->get();
    }

    private function validateWork(Request $request, ?Work $work = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'work_type_id' => ['required', 'exists:work_types,id'],
            'department_id' => ['required', 'exists:departments,id'],
            'region_id' => ['nullable', 'exists:regions,id'],
            'pic_user_id' => ['nullable', 'exists:users,id'],
            'priority' => ['required', 'in:low,normal,high,urgent'],
            'location_name' => ['nullable', 'string', 'max:200'],
            'address' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'start_date' => ['nullable', 'date'],
            'target_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ], [
            'title.required' => 'Judul pekerjaan wajib diisi.',
            'work_type_id.required' => 'Jenis pekerjaan wajib dipilih.',
            'department_id.required' => 'Divisi wajib dipilih.',
            'target_date.after_or_equal' => 'Target selesai harus setelah tanggal mulai.',
        ]);
    }
}

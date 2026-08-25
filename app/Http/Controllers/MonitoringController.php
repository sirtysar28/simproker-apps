<?php

namespace App\Http\Controllers;

use App\Enums\WorkStatus;
use App\Models\User;
use App\Models\Work;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    /**
     * Peta monitoring seluruh pekerjaan berlokasi.
     */
    public function map(Request $request)
    {
        $query = Work::with(['pic', 'department', 'workType', 'region'])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');

        if ($request->filled('status') && WorkStatus::tryFrom($request->status)) {
            $query->where('status', $request->status);
        }

        $works = $query->latest('updated_at')->limit(300)->get();

        $mapData = $works->map(function ($w) {
            return [
                'id' => $w->id,
                'number' => $w->work_number,
                'title' => $w->title,
                'lat' => (float) $w->latitude,
                'lng' => (float) $w->longitude,
                'status' => $w->status->label(),
                'color' => $w->status->markerColor(),
                'progress' => $w->progress,
                'pic' => $w->pic?->name ?? '-',
                'dept' => $w->department?->name ?? '-',
                'type' => $w->workType?->name ?? '-',
                'target' => $w->target_date?->format('d M Y') ?? '-',
                'updated' => $w->updated_at->diffForHumans(),
                'url' => route('works.show', $w->id),
            ];
        })->values();

        return view('monitoring.map', [
            'works' => $works,
            'mapData' => $mapData,
            'statuses' => WorkStatus::options(),
            'status' => $request->get('status'),
        ]);
    }

    /**
     * Daftar pekerjaan overdue.
     */
    public function overdue(Request $request)
    {
        $query = Work::with(['pic', 'department', 'workType'])
            ->overdue()
            ->orderBy('target_date');

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }
        if ($request->filled('pic_user_id')) {
            $query->where('pic_user_id', $request->pic_user_id);
        }

        $pics = $this->getPicUsers();
        $pics = is_iterable($pics) ? $pics : collect();

        return view('monitoring.overdue', [
            'works' => $query->paginate(10)->withQueryString(),
            'departments' => \App\Models\Department::orderBy('name')->get(['id', 'name']),
            'pics' => $pics instanceof \Illuminate\Database\Eloquent\Builder ? $pics->get(['id', 'name']) : collect($pics),
        ]);
    }

    /**
     * Performa PIC & divisi.
     */
    public function performance()
    {
        $picUsers = $this->getPicUsers();

        $pics = $picUsers->with('department')
            ->withCount([
                'assignedWorks as total_works',
                'assignedWorks as done_works' => fn ($q) => $q->where('status', 'selesai'),
                'assignedWorks as overdue_works' => fn ($q) => $q->overdue(),
                'assignedWorks as active_works' => fn ($q) => $q->active(),
            ])
            ->get()
            ->map(function ($u) {
                $u->completion = $u->total_works > 0 ? round($u->done_works / $u->total_works * 100, 1) : 0;
                $u->avg_progress = round($u->assignedWorks()->avg('progress') ?? 0, 1);
                return $u;
            })
            ->sortByDesc('completion')
            ->values();

        return view('monitoring.performance', compact('pics'));
    }

    /**
     * Helper: dapatkan query user PIC (role 'pic' atau fallback 'staff')
     */
    private function getPicUsers()
    {
        $availableRoles = \Spatie\Permission\Models\Role::pluck('name')->toArray();
        $picRole = in_array('pic', $availableRoles) ? 'pic' : (in_array('staff', $availableRoles) ? 'staff' : null);

        if ($picRole) {
            return User::role($picRole)->orderBy('name');
        }

        // Fallback: semua user aktif yang bukan admin/viewer
        return User::active()
            ->whereDoesntHave('roles', fn ($q) => $q->whereIn('name', ['super_admin', 'admin', 'viewer']))
            ->orderBy('name');
    }
}

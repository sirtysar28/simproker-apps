<?php

namespace App\Http\Controllers;

use App\Enums\WorkStatus;
use App\Exports\PicSummaryExport;
use App\Exports\WorksExport;
use App\Models\Department;
use App\Models\Region;
use App\Models\User;
use App\Models\Work;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    /**
     * Helper: dapatkan query user PIC
     */
    private function picUsersQuery()
    {
        $available = \Spatie\Permission\Models\Role::pluck('name')->toArray();
        $picRole = in_array('pic', $available) ? 'pic' : (in_array('staff', $available) ? 'staff' : null);

        if ($picRole) {
            return User::role($picRole);
        }
        return User::where('is_active', true)
            ->whereDoesntHave('roles', fn ($q) => $q->whereIn('name', ['super_admin', 'admin', 'viewer']));
    }

    public function index(Request $request)
    {
        $filters = $this->validateFilters($request);
        $works = $this->baseQuery($filters)->with(['pic', 'department', 'region', 'workType'])
            ->orderByDesc('created_at')->limit(300)->get();

        $summary = $this->summary($filters);

        // Rekap per PIC
        $picQuery = $this->picUsersQuery();
        $perPic = (clone $picQuery)
            ->whereHas('assignedWorks', fn ($q) => $this->applyFilterClause($q, $filters))
            ->withCount([
                'assignedWorks as total' => fn ($q) => $this->applyFilterClause($q, $filters),
                'assignedWorks as selesai_count' => fn ($q) => $this->applyFilterClause($q->where('status', 'selesai'), $filters),
                'assignedWorks as overdue_count' => fn ($q) => $this->applyFilterClause($q->overdue(), $filters),
            ])->get()->map(function ($u) use ($filters) {
                $u->avg_progress = round($this->applyFilterClause($u->assignedWorks(), $filters)->avg('progress') ?? 0, 1);
                $u->completion = $u->total > 0 ? round($u->selesai_count / $u->total * 100, 1) : 0;
                return $u;
            })->sortByDesc('total')->values();

        // Rekap per divisi
        $perDepartment = Department::whereHas('works', fn ($q) => $this->applyFilterClause($q, $filters))
            ->withCount([
                'works as total' => fn ($q) => $this->applyFilterClause($q, $filters),
                'works as selesai_count' => fn ($q) => $this->applyFilterClause($q->where('status', 'selesai'), $filters),
                'works as overdue_count' => fn ($q) => $this->applyFilterClause($q->overdue(), $filters),
            ])->get()->map(function ($d) {
                $d->completion = $d->total > 0 ? round($d->selesai_count / $d->total * 100, 1) : 0;
                return $d;
            })->sortByDesc('total')->values();

        // Rekap per wilayah
        $perRegion = Region::whereHas('works', fn ($q) => $this->applyFilterClause($q, $filters))
            ->withCount([
                'works as total' => fn ($q) => $this->applyFilterClause($q, $filters),
                'works as selesai_count' => fn ($q) => $this->applyFilterClause($q->where('status', 'selesai'), $filters),
            ])->get()->map(function ($r) {
                $r->completion = $r->total > 0 ? round($r->selesai_count / $r->total * 100, 1) : 0;
                return $r;
            })->sortByDesc('total')->values();

        return view('reports.index', compact('filters', 'works', 'summary', 'perPic', 'perDepartment', 'perRegion'));
    }

    public function exportExcel(Request $request)
    {
        $filters = $this->validateFilters($request);
        ActivityLogger::log('export', 'Export laporan pekerjaan ke Excel.', 'reports');

        $type = $request->get('type', 'works');
        if ($type === 'pic') {
            return Excel::download(new PicSummaryExport($filters), 'rekap-pic-' . now()->format('Ymd-His') . '.xlsx');
        }

        return Excel::download(new WorksExport($filters), 'rekap-pekerjaan-' . now()->format('Ymd-His') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $filters = $this->validateFilters($request);
        $works = $this->baseQuery($filters)->with(['pic', 'department', 'region', 'workType'])
            ->orderByDesc('created_at')->limit(300)->get();
        $summary = $this->summary($filters);

        ActivityLogger::log('export', 'Export laporan pekerjaan ke PDF.', 'reports');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf', compact('filters', 'works', 'summary'));

        return $pdf->download('laporan-pekerjaan-' . now()->format('Ymd-His') . '.pdf');
    }

    private function validateFilters(Request $request): array
    {
        return [
            'date_from' => $request->get('date_from', now()->startOfMonth()->toDateString()),
            'date_to' => $request->get('date_to', now()->toDateString()),
            'department_id' => $request->get('department_id'),
            'status' => $request->get('status'),
            'pic_user_id' => $request->get('pic_user_id'),
        ];
    }

    private function baseQuery(array $f)
    {
        $query = Work::query();
        return $this->applyFilterClause($query, $f);
    }

    private function applyFilterClause($query, array $f)
    {
        if (!empty($f['date_from'])) {
            $query->whereDate('created_at', '>=', $f['date_from']);
        }
        if (!empty($f['date_to'])) {
            $query->whereDate('created_at', '<=', $f['date_to']);
        }
        if (!empty($f['department_id'])) {
            $query->where('department_id', $f['department_id']);
        }
        if (!empty($f['pic_user_id'])) {
            $query->where('pic_user_id', $f['pic_user_id']);
        }
        if (!empty($f['status']) && WorkStatus::tryFrom($f['status'])) {
            $query->where('status', $f['status']);
        }
        return $query;
    }

    private function summary(array $f): array
    {
        $q = fn () => $this->baseQuery($f);
        return [
            'total' => (clone $q())->count(),
            'selesai' => (clone $q())->where('status', 'selesai')->count(),
            'proses' => (clone $q())->whereIn('status', ['ditugaskan', 'belum_dimulai', 'dalam_proses', 'ditolak'])->count(),
            'pending' => (clone $q())->where('status', 'pending')->count(),
            'verifikasi' => (clone $q())->where('status', 'menunggu_verifikasi')->count(),
            'overdue' => (clone $q())->overdue()->count(),
            'avg_progress' => round((clone $q())->avg('progress') ?? 0, 1),
        ];
    }
}

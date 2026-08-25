<?php

namespace App\Http\Controllers;

use App\Enums\WorkStatus;
use App\Models\ActivityLog;
use App\Models\User;
use App\Models\Work;
use App\Models\WorkIssue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    /**
     * Helper: dapatkan role PIC yang digunakan sistem
     */
    private function getPicRoleName(): ?string
    {
        static $role = null;
        if ($role !== null) {
            return $role;
        }
        $available = \Spatie\Permission\Models\Role::pluck('name')->toArray();
        $role = in_array('pic', $available) ? 'pic' : (in_array('staff', $available) ? 'staff' : null);
        return $role;
    }

    /**
     * Helper: query user PIC
     */
    private function picUsersQuery()
    {
        $picRole = $this->getPicRoleName();
        if ($picRole) {
            return User::role($picRole);
        }
        return User::where('is_active', true)
            ->whereDoesntHave('roles', fn ($q) => $q->whereIn('name', ['super_admin', 'admin', 'viewer']));
    }

    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isPic() && !$user->isAdminLevel()) {
            return $this->picDashboard($user);
        }

        if ($user->hasRole('viewer')) {
            return $this->executiveDashboard();
        }

        return $this->adminDashboard();
    }

    private function baseStats($query)
    {
        $total = (clone $query)->count();
        $selesai = (clone $query)->where('status', 'selesai')->count();
        $proses = (clone $query)->whereIn('status', ['ditugaskan', 'belum_dimulai', 'dalam_proses', 'ditolak'])->count();
        $pending = (clone $query)->where('status', 'pending')->count();
        $belum = (clone $query)->whereIn('status', ['draft', 'menunggu_penugasan'])->count();
        $verifikasi = (clone $query)->where('status', 'menunggu_verifikasi')->count();

        $overdue = 0;
        if (Schema::hasColumn('works', 'target_date')) {
            $overdue = (clone $query)->whereDate('target_date', '<', now()->toDateString())
                ->whereNotIn('status', ['selesai', 'dibatalkan'])
                ->count();
        }

        return compact('total', 'selesai', 'proses', 'pending', 'belum', 'verifikasi', 'overdue');
    }

    private function adminDashboard()
    {
        $stats = $this->baseStats(Work::query());

        $statusCounts = Work::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status');

        // Tren bulanan 12 bulan terakhir
        $hasCompletedAt = Schema::hasColumn('works', 'completed_at');
        $trend = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $trend[] = [
                'label' => $month->translatedFormat('M Y'),
                'created' => Work::whereYear('created_at', $month->year)->whereMonth('created_at', $month->month)->count(),
                'completed' => $hasCompletedAt
                    ? Work::whereYear('completed_at', $month->year)->whereMonth('completed_at', $month->month)->count()
                    : 0,
            ];
        }

        $perDepartment = Work::join('departments', 'departments.id', '=', 'works.department_id')
            ->select('departments.name', DB::raw('count(*) as total'),
                DB::raw('SUM(CASE WHEN works.status = "selesai" THEN 1 ELSE 0 END) as selesai'))
            ->groupBy('departments.id', 'departments.name')->get();

        $recentActivities = ActivityLog::with('user', 'work')->latest('created_at')->limit(8)->get();

        $overdueWorks = collect();
        if (Schema::hasColumn('works', 'target_date')) {
            $overdueWorks = Work::with('pic', 'department')
                ->whereDate('target_date', '<', now()->toDateString())
                ->whereNotIn('status', ['selesai', 'dibatalkan'])
                ->latest('target_date')->limit(5)->get();
        }

        $waitingVerification = Work::with('pic')->where('status', 'menunggu_verifikasi')->latest()->limit(5)->get();

        $mapWorks = collect();
        if (Schema::hasColumn('works', 'latitude') && Schema::hasColumn('works', 'longitude')) {
            $mapWorks = Work::with('pic')
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->whereIn('status', ['ditugaskan', 'belum_dimulai', 'dalam_proses', 'pending', 'menunggu_verifikasi'])
                ->limit(100)->get();
        }

        $openIssues = WorkIssue::with('work')->where('status', 'open')->latest()->limit(5)->get();

        $mapData = $mapWorks->map(function ($w) {
            return [
                'id' => $w->id,
                'number' => $w->work_number ?? '#' . $w->id,
                'title' => $w->title,
                'lat' => (float) $w->latitude,
                'lng' => (float) $w->longitude,
                'status' => $w->status->label() ?? $w->status,
                'color' => method_exists($w->status, 'markerColor') ? $w->status->markerColor() : '#6c757d',
                'progress' => $w->progress ?? 0,
                'url' => route('works.show', $w->id),
            ];
        })->values();

        $completionRate = $stats['total'] > 0 ? round($stats['selesai'] / $stats['total'] * 100, 1) : 0;

        return view('dashboard', compact(
            'stats', 'statusCounts', 'trend', 'perDepartment', 'recentActivities',
            'overdueWorks', 'waitingVerification', 'openIssues', 'completionRate', 'mapData'
        ));
    }

    private function picDashboard(User $user)
    {
        $stats = $this->baseStats(Work::where('pic_user_id', $user->id));

        $myWorks = Work::with('workType', 'department')
            ->where('pic_user_id', $user->id)
            ->where('status', '!=', 'selesai')
            ->where('status', '!=', 'dibatalkan');

        if (Schema::hasColumn('works', 'target_date')) {
            $myWorks = $myWorks->orderBy('target_date');
        } else {
            $myWorks = $myWorks->orderBy('created_at', 'desc');
        }

        $myWorks = $myWorks->limit(6)->get();

        $recentActivities = ActivityLog::with('work')
            ->whereHas('work', fn ($q) => $q->where('pic_user_id', $user->id))
            ->latest('created_at')->limit(6)->get();

        $openIssues = WorkIssue::with('work')
            ->where('status', 'open')
            ->whereHas('work', fn ($q) => $q->where('pic_user_id', $user->id))
            ->latest()->limit(5)->get();

        $completionRate = $stats['total'] > 0 ? round($stats['selesai'] / $stats['total'] * 100, 1) : 0;

        return view('dashboard-pic', compact('user', 'stats', 'myWorks', 'recentActivities', 'openIssues', 'completionRate'));
    }

    private function executiveDashboard()
    {
        $stats = $this->baseStats(Work::query());
        $completionRate = $stats['total'] > 0 ? round($stats['selesai'] / $stats['total'] * 100, 1) : 0;

        $picQuery = $this->picUsersQuery();
        $topPics = (clone $picQuery)->with('department')
            ->withCount([
                'assignedWorks as total_works',
                'assignedWorks as done_works' => fn ($q) => $q->where('status', 'selesai'),
            ])->with('department')->get()->map(function ($u) {
                $u->completion = $u->total_works > 0 ? round($u->done_works / $u->total_works * 100, 1) : 0;
                $u->avg_progress = round($u->assignedWorks()->avg('progress') ?? 0, 1);
                return $u;
            })->sortByDesc('completion')->values();

        $statusCounts = Work::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status');

        $perDepartment = Work::join('departments', 'departments.id', '=', 'works.department_id')
            ->select('departments.name', DB::raw('count(*) as total'),
                DB::raw('SUM(CASE WHEN works.status = "selesai" THEN 1 ELSE 0 END) as selesai'))
            ->groupBy('departments.id', 'departments.name')->get();

        $overdueWorks = collect();
        if (Schema::hasColumn('works', 'target_date')) {
            $overdueWorks = Work::with('pic', 'department')
                ->whereDate('target_date', '<', now()->toDateString())
                ->whereNotIn('status', ['selesai', 'dibatalkan'])
                ->latest('target_date')->limit(6)->get();
        }

        $mapWorks = collect();
        if (Schema::hasColumn('works', 'latitude') && Schema::hasColumn('works', 'longitude')) {
            $mapWorks = Work::with('pic')->whereNotNull('latitude')->limit(150)->get();
        }

        $mapData = $mapWorks->map(function ($w) {
            return [
                'id' => $w->id,
                'number' => $w->work_number ?? '#' . $w->id,
                'title' => $w->title,
                'lat' => (float) $w->latitude,
                'lng' => (float) $w->longitude,
                'status' => $w->status->label() ?? $w->status,
                'color' => method_exists($w->status, 'markerColor') ? $w->status->markerColor() : '#6c757d',
                'progress' => $w->progress ?? 0,
                'url' => route('works.show', $w->id),
            ];
        })->values();

        return view('dashboard-executive', compact(
            'stats', 'completionRate', 'topPics', 'statusCounts', 'perDepartment', 'overdueWorks', 'mapData'
        ));
    }
}

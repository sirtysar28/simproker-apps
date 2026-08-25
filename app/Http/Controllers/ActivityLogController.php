<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->isAdminLevel() || auth()->user()->hasRole('viewer'), 403);

        $logs = ActivityLog::with(['user', 'work'])
            ->when(request('q'), function ($query, $q) {
                $query->where(fn ($w) => $w
                    ->where('description', 'like', "%{$q}%")
                    ->orWhere('action', 'like', "%{$q}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%")));
            })
            ->when(request('module'), fn ($query, $m) => $query->where('module', $m))
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('activity-logs.index', [
            'logs' => $logs,
            'modules' => ActivityLog::select('module')->distinct()->whereNotNull('module')->pluck('module'),
        ]);
    }
}

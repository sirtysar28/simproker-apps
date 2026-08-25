<?php

namespace App\Support;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    public static function log(string $action, string $description, ?string $module = null, $workId = null): void
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'work_id' => $workId,
            'ip_address' => Request::ip(),
            'created_at' => now(),
        ]);
    }
}

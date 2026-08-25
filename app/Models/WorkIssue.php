<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkIssue extends Model
{
    public const TYPES = [
        'Material' => 'Material',
        'Teknis' => 'Teknis',
        'Perizinan' => 'Perizinan',
        'Cuaca' => 'Cuaca',
        'Vendor' => 'Vendor',
        'Lainnya' => 'Lainnya',
    ];

    protected $fillable = [
        'work_id', 'user_id', 'issue_type', 'description',
        'status', 'estimated_date', 'resolved_at', 'resolved_by', 'resolution_note',
    ];

    protected function casts(): array
    {
        return [
            'estimated_date' => 'date',
            'resolved_at' => 'datetime',
        ];
    }

    public function work()
    {
        return $this->belongsTo(Work::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function resolver()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}

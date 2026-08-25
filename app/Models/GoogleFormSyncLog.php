<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoogleFormSyncLog extends Model
{
    protected $fillable = [
        'source', 'total_rows', 'inserted', 'updated', 'failed', 'duplicates',
        'status', 'error_message', 'user_id', 'started_at', 'finished_at',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

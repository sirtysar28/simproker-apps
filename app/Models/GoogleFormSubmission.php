<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoogleFormSubmission extends Model
{
    protected $fillable = [
        'submission_key', 'raw_data', 'processed', 'status',
        'error_message', 'work_id', 'sync_log_id',
    ];

    protected function casts(): array
    {
        return [
            'raw_data' => 'array',
            'processed' => 'boolean',
        ];
    }

    public function work()
    {
        return $this->belongsTo(Work::class);
    }
}

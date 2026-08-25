<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkProgress extends Model
{
    protected $fillable = [
        'work_id', 'user_id', 'progress', 'description',
        'latitude', 'longitude', 'accuracy',
    ];

    protected function casts(): array
    {
        return [
            'progress' => 'integer',
            'latitude' => 'float',
            'longitude' => 'float',
            'accuracy' => 'float',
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
}

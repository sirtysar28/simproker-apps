<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkLocation extends Model
{
    protected $fillable = [
        'work_id', 'user_id', 'latitude', 'longitude', 'accuracy',
        'location_type', 'recorded_at',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'accuracy' => 'float',
            'recorded_at' => 'datetime',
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

    public function getTypeLabelAttribute(): string
    {
        return match ($this->location_type) {
            'START' => 'Mulai',
            'CHECKIN' => 'Check-In',
            'CHECKOUT' => 'Check-Out',
            'END' => 'Selesai',
            default => 'Progress',
        };
    }
}

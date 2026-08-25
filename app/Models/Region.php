<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    protected $fillable = ['code', 'province', 'city', 'district', 'village', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function works()
    {
        return $this->hasMany(Work::class);
    }

    public function getFullLabelAttribute(): string
    {
        return collect([$this->village, $this->district, $this->city, $this->province])
            ->filter()->implode(', ');
    }
}

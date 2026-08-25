<?php

namespace App\Models;

use App\Models\Concerns\HasActiveScope;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasActiveScope;

    protected $fillable = ['code', 'name', 'head_name', 'description', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function works()
    {
        return $this->hasMany(Work::class);
    }
}

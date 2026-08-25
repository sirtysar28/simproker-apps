<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkNote extends Model
{
    protected $fillable = ['work_id', 'user_id', 'note', 'is_internal'];

    protected function casts(): array
    {
        return ['is_internal' => 'boolean'];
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

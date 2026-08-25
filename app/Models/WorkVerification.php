<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkVerification extends Model
{
    protected $fillable = ['work_id', 'verified_by', 'status', 'notes'];

    public function work()
    {
        return $this->belongsTo(Work::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}

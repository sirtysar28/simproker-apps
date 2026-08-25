<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'username',
        'email',
        'phone',
        'department_id',
        'position',
        'is_active',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function assignedWorks()
    {
        return $this->hasMany(Work::class, 'pic_user_id');
    }

    public function worksCreated()
    {
        return $this->hasMany(Work::class, 'created_by');
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->getRoleNames()->first()) {
            'super_admin' => 'Super Admin',
            'admin' => 'Admin / Supervisor',
            'pic' => 'PIC / Pelaksana',
            'viewer' => 'Viewer / Management',
            default => $this->getRoleNames()->first() ?? '-',
        };
    }

    public function isAdminLevel(): bool
    {
        return $this->hasAnyRole(['super_admin', 'admin']);
    }

    public function isPic(): bool
    {
        return $this->hasRole('pic');
    }
}

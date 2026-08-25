<?php

namespace App\Models;

use App\Enums\WorkPriority;
use App\Enums\WorkStatus;
use Illuminate\Database\Eloquent\Model;

class Work extends Model
{
    protected $fillable = [
        'work_number', 'title', 'description', 'work_type_id', 'department_id',
        'region_id', 'pic_user_id', 'priority', 'status', 'progress',
        'location_name', 'address', 'latitude', 'longitude',
        'start_date', 'target_date', 'started_at', 'completed_at',
        'source', 'external_id', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'priority' => WorkPriority::class,
            'status' => WorkStatus::class,
            'progress' => 'integer',
            'latitude' => 'float',
            'longitude' => 'float',
            'start_date' => 'date',
            'target_date' => 'date',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Priority bisa null dari data lama, fallback ke Normal.
     */
    protected function priority(): \Attribute
    {
        return \Attribute::make(
            get: fn ($value) => $value ? WorkPriority::from($value) : WorkPriority::Normal,
        );
    }

    /**
     * Status bisa null dari data lama, fallback ke Draft.
     */
    protected function status(): \Attribute
    {
        return \Attribute::make(
            get: fn ($value) => $value ? WorkStatus::from($value) : WorkStatus::Draft,
        );
    }

    public function workType()
    {
        return $this->belongsTo(WorkType::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function pic()
    {
        return $this->belongsTo(User::class, 'pic_user_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function progressHistories()
    {
        return $this->hasMany(WorkProgress::class)->latest();
    }

    public function locations()
    {
        return $this->hasMany(WorkLocation::class)->latest('recorded_at');
    }

    public function files()
    {
        return $this->hasMany(WorkFile::class)->latest();
    }

    public function notes()
    {
        return $this->hasMany(WorkNote::class)->latest();
    }

    public function issues()
    {
        return $this->hasMany(WorkIssue::class)->latest();
    }

    public function openIssues()
    {
        return $this->hasMany(WorkIssue::class)->where('status', 'open');
    }

    public function verifications()
    {
        return $this->hasMany(WorkVerification::class)->latest();
    }

    public function activities()
    {
        return $this->hasMany(ActivityLog::class)->latest('created_at');
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->target_date !== null
            && $this->target_date->isPast()
            && !in_array($this->status, [WorkStatus::Selesai, WorkStatus::Dibatalkan]);
    }

    public function scopeOverdue($query)
    {
        return $query->whereDate('target_date', '<', now()->toDateString())
            ->whereNotIn('status', ['selesai', 'dibatalkan']);
    }

    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['selesai', 'dibatalkan']);
    }

    public static function generateWorkNumber(): string
    {
        $year = now()->year;
        $latest = static::whereYear('created_at', $year)->max('id') ?? 0;
        do {
            $number = 'SIMPROKER-' . $year . '-' . str_pad((string) ($latest + 1), 6, '0', STR_PAD_LEFT);
            $latest++;
        } while (static::where('work_number', $number)->exists());

        return $number;
    }
}

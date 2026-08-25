<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkFile extends Model
{
    public const CATEGORIES = [
        'BEFORE' => 'Sebelum (Before)',
        'PROGRESS' => 'Proses',
        'AFTER' => 'Setelah (After)',
        'DOCUMENT' => 'Dokumen',
        'OTHER' => 'Lainnya',
    ];

    protected $fillable = [
        'work_id', 'user_id', 'category', 'file_name',
        'file_path', 'file_type', 'file_size', 'caption',
    ];

    public function work()
    {
        return $this->belongsTo(Work::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }

    public function getIsImageAttribute(): bool
    {
        return str_starts_with((string) $this->file_type, 'image/');
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        return round($bytes, 1) . ' ' . $units[$i];
    }
}

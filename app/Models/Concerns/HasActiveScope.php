<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Schema;

/**
 * Scope active() yang aman: hanya memfilter is_active jika kolomnya
 * benar-benar ada di tabel (dicek sekali per request, di-cache statis).
 */
trait HasActiveScope
{
    public function scopeActive($query)
    {
        static $cache = [];

        $table = $this->getTable();
        if (!array_key_exists($table, $cache)) {
            try {
                $cache[$table] = Schema::hasColumn($table, 'is_active');
            } catch (\Throwable $e) {
                $cache[$table] = false;
            }
        }

        return $cache[$table]
            ? $query->where($table . '.is_active', true)
            : $query;
    }

    /** Akses is_active yang aman (null dianggap aktif). */
    public function isActiveSafe(): bool
    {
        return $this->is_active === null || (bool) $this->is_active;
    }
}

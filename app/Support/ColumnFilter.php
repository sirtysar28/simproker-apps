<?php

namespace App\Support;

use Illuminate\Support\Facades\Schema;

/**
 * Buang key array yang kolomnya tidak ada di tabel,
 * agar INSERT/UPDATE tetap aman sebelum migration dijalankan.
 */
class ColumnFilter
{
    public static function onlyExisting(array $data, string $table): array
    {
        try {
            if (!Schema::hasTable($table)) {
                return $data;
            }
            $columns = Schema::getColumnListing($table);
            return collect($data)
                ->filter(fn ($v, $key) => in_array($key, $columns))
                ->all();
        } catch (\Throwable $e) {
            return $data;
        }
    }
}

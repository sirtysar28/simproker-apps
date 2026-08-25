<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->ensureActiveColumn('departments');
        $this->ensureActiveColumn('work_types');
        $this->ensureActiveColumn('regions');
        $this->ensureActiveColumn('users');

        // departments: pastikan description ada (tanpa after() berisiko)
        if (Schema::hasTable('departments') && !Schema::hasColumn('departments', 'description')) {
            Schema::table('departments', function (Blueprint $table) {
                $table->text('description')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Tidak di-drop karena kolom ini dipakai kode
    }

    /**
     * Tambah kolom is_active jika tabel ada dan kolomnya belum ada.
     * Tanpa after() agar tidak error jika kolom acuan tidak ditemukan.
     */
    private function ensureActiveColumn(string $table): void
    {
        try {
            if (!Schema::hasTable($table) || Schema::hasColumn($table, 'is_active')) {
                return;
            }
            Schema::table($table, function (Blueprint $table) {
                $table->boolean('is_active')->default(true);
            });
        } catch (\Throwable $e) {
            // Abaikan jika gagal (mis. kolom sudah ditambahkan paralel)
        }
    }
};

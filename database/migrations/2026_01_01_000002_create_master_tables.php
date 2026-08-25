<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Buat tabel divisions jika belum ada
        if (!Schema::hasTable('divisions')) {
            Schema::create('divisions', function (Blueprint $table) {
                $table->id();
                $table->string('code', 20)->unique();
                $table->string('name', 100);
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // Buat tabel positions jika belum ada
        if (!Schema::hasTable('positions')) {
            Schema::create('positions', function (Blueprint $table) {
                $table->id();
                $table->string('code', 20)->unique();
                $table->string('name', 100);
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // Buat tabel work_types jika belum ada
        if (!Schema::hasTable('work_types')) {
            Schema::create('work_types', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('name', 100);
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // Buat tabel work_statuses jika belum ada
        if (!Schema::hasTable('work_statuses')) {
            Schema::create('work_statuses', function (Blueprint $table) {
                $table->id();
                $table->string('code', 20)->unique();
                $table->string('name', 100);
                $table->text('description')->nullable();
                $table->string('color', 7)->default('#000000');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Hapus hanya jika tabel tidak digunakan
        Schema::dropIfExists('work_statuses');
        Schema::dropIfExists('work_types');
        Schema::dropIfExists('positions');
        Schema::dropIfExists('divisions');
        // Jangan hapus departments karena sudah digunakan di users
        // Schema::dropIfExists('departments');
    }
};
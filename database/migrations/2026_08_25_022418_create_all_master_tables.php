<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Daftar tabel master yang harus dibuat
        $tables = [
            'departments' => function (Blueprint $table) {
                $table->id();
                $table->string('code', 20)->unique();
                $table->string('name', 100);
                $table->string('head_name', 100)->nullable();
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            },
            'divisions' => function (Blueprint $table) {
                $table->id();
                $table->string('code', 20)->unique();
                $table->string('name', 100);
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            },
            'positions' => function (Blueprint $table) {
                $table->id();
                $table->string('code', 20)->unique();
                $table->string('name', 100);
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            },
            'work_types' => function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('name', 100);
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            },
            'work_statuses' => function (Blueprint $table) {
                $table->id();
                $table->string('code', 20)->unique();
                $table->string('name', 100);
                $table->text('description')->nullable();
                $table->string('color', 7)->default('#000000');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            }
        ];

        
    }

    public function down(): void
    {
        // Hapus tabel dengan urutan terbalik (yang tidak memiliki foreign key)
        Schema::dropIfExists('work_statuses');
        Schema::dropIfExists('work_types');
        Schema::dropIfExists('positions');
        Schema::dropIfExists('divisions');
        // Hati-hati dengan departments karena ada foreign key dari users
        // Schema::dropIfExists('departments');
    }
};
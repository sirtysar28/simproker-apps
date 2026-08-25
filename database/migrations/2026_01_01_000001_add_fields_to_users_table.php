<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cek apakah tabel departments ada
        if (!Schema::hasTable('departments')) {
            // Buat tabel departments jika belum ada
            Schema::create('departments', function (Blueprint $table) {
                $table->id(); // BIGINT UNSIGNED AUTO_INCREMENT
                $table->string('name');
                $table->string('code')->unique()->nullable();
                $table->timestamps();
            });
        }

        // Tambahkan kolom ke users
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan kolom username dll
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username', 50)->unique()->after('name');
            }
            
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 30)->nullable()->after('email');
            }
            
            // Tambahkan department_id
            if (!Schema::hasColumn('users', 'department_id')) {
                $table->unsignedBigInteger('department_id')->nullable()->after('phone');
            }
            
            // Tambahkan foreign key
            $table->foreign('department_id')
                  ->references('id')
                  ->on('departments')
                  ->onDelete('set null');
            
            if (!Schema::hasColumn('users', 'position')) {
                $table->string('position', 100)->nullable()->after('department_id');
            }
            
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('position');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus foreign key
            $table->dropForeign(['department_id']);
            
            // Hapus kolom
            $table->dropColumn([
                'username', 
                'phone', 
                'department_id', 
                'position', 
                'is_active'
            ]);
        });
    }
};
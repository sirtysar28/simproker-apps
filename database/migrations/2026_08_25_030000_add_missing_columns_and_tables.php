<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambahkan semua kolom yang dibutuhkan oleh Model\Work tapi belum ada di migrasi awal.
     */
    public function up(): void
    {
        // =============================================
        // 1. TABEL WORKS — tambah kolom-kolom penting
        // =============================================
        Schema::table('works', function (Blueprint $table) {
            if (!Schema::hasColumn('works', 'pic_user_id')) {
                $table->unsignedBigInteger('pic_user_id')->nullable()->after('department_id');
                $table->foreign('pic_user_id')->references('id')->on('users')->onDelete('set null');
            }

            if (!Schema::hasColumn('works', 'region_id')) {
                $table->unsignedBigInteger('region_id')->nullable()->after('pic_user_id');
                $table->foreign('region_id')->references('id')->on('regions')->onDelete('set null');
            }

            if (!Schema::hasColumn('works', 'priority')) {
                $table->string('priority', 20)->default('normal')->after('status');
            }

            if (!Schema::hasColumn('works', 'progress')) {
                $table->unsignedTinyInteger('progress')->default(0)->after('priority');
            }

            if (!Schema::hasColumn('works', 'location_name')) {
                $table->string('location_name', 200)->nullable()->after('end_date');
            }

            if (!Schema::hasColumn('works', 'address')) {
                $table->text('address')->nullable()->after('location_name');
            }

            if (!Schema::hasColumn('works', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('address');
            }

            if (!Schema::hasColumn('works', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }

            if (!Schema::hasColumn('works', 'started_at')) {
                $table->timestamp('started_at')->nullable()->after('longitude');
            }

            if (!Schema::hasColumn('works', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('started_at');
            }

            if (!Schema::hasColumn('works', 'source')) {
                $table->string('source', 30)->nullable()->after('completed_at');
            }

            if (!Schema::hasColumn('works', 'external_id')) {
                $table->string('external_id', 100)->nullable()->unique()->after('source');
            }
        });

        // =============================================
        // 2. TABEL REGIONS — tambah district & village
        // =============================================
        Schema::table('regions', function (Blueprint $table) {
            if (!Schema::hasColumn('regions', 'district')) {
                $table->string('district', 100)->nullable()->after('city');
            }
            if (!Schema::hasColumn('regions', 'village')) {
                $table->string('village', 100)->nullable()->after('district');
            }
        });

        // =============================================
        // 3. TABEL NOTIFICATIONS — wajib ada untuk notif DB
        // =============================================
        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignId('notifiable_id')->constrained('users')->cascadeOnDelete();
                $table->string('notifiable_type');
                $table->string('type');
                $table->text('data')->nullable();
                $table->timestamp('read_at')->nullable();
                $table->timestamps();

                $table->index(['notifiable_type', 'notifiable_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Jangan drop kolom di down() karena terlalu banyak foreign key
        // dan bisa merusak data. Migrasi ini bersifat add-only.
    }
};

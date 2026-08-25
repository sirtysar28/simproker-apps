<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Riwayat update progress
        Schema::create('work_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_id')->constrained('works')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->unsignedTinyInteger('progress');
            $table->text('description')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('accuracy', 8, 2)->nullable();
            $table->timestamps();
        });

        // Riwayat lokasi GPS
        Schema::create('work_locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_id')->constrained('works')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->decimal('accuracy', 8, 2)->nullable();
            $table->string('location_type', 20)->default('PROGRESS'); // START | PROGRESS | END | CHECKIN | CHECKOUT
            $table->timestamp('recorded_at');
            $table->timestamps();
        });

        // File / foto bukti pekerjaan
        Schema::create('work_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_id')->constrained('works')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('category', 20)->default('OTHER'); // BEFORE | PROGRESS | AFTER | DOCUMENT | OTHER
            $table->string('file_name', 200);
            $table->string('file_path', 255);
            $table->string('file_type', 100)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('caption', 255)->nullable();
            $table->timestamps();
        });

        // Catatan pekerjaan
        Schema::create('work_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_id')->constrained('works')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->text('note');
            $table->boolean('is_internal')->default(false);
            $table->timestamps();
        });

        // Kendala pekerjaan
        Schema::create('work_issues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_id')->constrained('works')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('issue_type', 50)->default('Lainnya'); // Material | Teknis | Perizinan | Cuaca | Lainnya
            $table->text('description');
            $table->string('status', 20)->default('open'); // open | resolved
            $table->date('estimated_date')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('resolution_note')->nullable();
            $table->timestamps();
        });

        // Verifikasi pekerjaan
        Schema::create('work_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_id')->constrained('works')->cascadeOnDelete();
            $table->foreignId('verified_by')->constrained('users')->restrictOnDelete();
            $table->string('status', 20); // approved | rejected
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_verifications');
        Schema::dropIfExists('work_issues');
        Schema::dropIfExists('work_notes');
        Schema::dropIfExists('work_files');
        Schema::dropIfExists('work_locations');
        Schema::dropIfExists('work_progress');
    }
};

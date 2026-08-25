<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 50);
            $table->string('module', 50)->nullable();
            $table->string('description', 500);
            $table->foreignId('work_id')->nullable()->constrained('works')->cascadeOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->index();

            $table->index(['module', 'action']);
        });

        Schema::create('google_form_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('submission_key', 100)->unique();
            $table->json('raw_data')->nullable();
            $table->boolean('processed')->default(false);
            $table->string('status', 20)->default('pending'); // pending | inserted | updated | failed | duplicate
            $table->string('error_message', 500)->nullable();
            $table->foreignId('work_id')->nullable()->constrained('works')->nullOnDelete();
            $table->foreignId('sync_log_id')->nullable();
            $table->timestamps();
        });

        Schema::create('google_form_sync_logs', function (Blueprint $table) {
            $table->id();
            $table->string('source', 50)->default('csv'); // csv | webhook | manual
            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('inserted')->default(0);
            $table->unsignedInteger('updated')->default(0);
            $table->unsignedInteger('failed')->default(0);
            $table->unsignedInteger('duplicates')->default(0);
            $table->string('status', 20)->default('success'); // success | failed | partial
            $table->text('error_message')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 100)->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('google_form_sync_logs');
        Schema::dropIfExists('google_form_submissions');
        Schema::dropIfExists('activity_logs');
    }
};

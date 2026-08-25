<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('works', function (Blueprint $table) {
            if (!Schema::hasColumn('works', 'target_date')) {
                $table->date('target_date')->nullable()->after('start_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('works', function (Blueprint $table) {
            if (Schema::hasColumn('works', 'target_date')) {
                $table->dropColumn('target_date');
            }
        });
    }
};
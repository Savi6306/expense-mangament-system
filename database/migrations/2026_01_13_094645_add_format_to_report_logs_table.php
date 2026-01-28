<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('report_logs')) {
            Schema::table('report_logs', function (Blueprint $table) {
                if (!Schema::hasColumn('report_logs', 'format')) {
                    $table->string('format')->nullable()->after('status');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('report_logs') && Schema::hasColumn('report_logs', 'format')) {
            Schema::table('report_logs', function (Blueprint $table) {
                $table->dropColumn('format');
            });
        }
    }
};

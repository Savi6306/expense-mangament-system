<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('report_logs')) {
            DB::statement("
                ALTER TABLE report_logs 
                MODIFY status ENUM(
                    'pending',
                    'processing',
                    'completed',
                    'viewed',
                    'exported',
                    'failed'
                ) NOT NULL
            ");
        }
    }

    public function down()
    {
        if (Schema::hasTable('report_logs')) {
            DB::statement("
                ALTER TABLE report_logs 
                MODIFY status ENUM(
                    'pending',
                    'processing',
                    'completed',
                    'viewed'
                ) NOT NULL
            ");
        }
    }
};

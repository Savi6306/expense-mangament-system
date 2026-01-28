<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expense_categories', function (Blueprint $table) {

            if (!Schema::hasColumn('expense_categories', 'order')) {
                $table->integer('order')->default(0)->after('parent_id');
            }

            if (!Schema::hasColumn('expense_categories', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable()->after('order');
            }

            if (!Schema::hasColumn('expense_categories', 'updated_by')) {
                $table->unsignedBigInteger('updated_by')->nullable()->after('created_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('expense_categories', function (Blueprint $table) {
            $table->dropColumn(['order', 'created_by', 'updated_by']);
        });
    }
};

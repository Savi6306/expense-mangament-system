<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('expenses', function (Blueprint $table) {
            // Add type column (income/expense)
            $table->enum('type', ['income', 'expense'])->default('expense')->after('user_id');
            
            // Add tags column if it doesn't exist
            if (!Schema::hasColumn('expenses', 'tags')) {
                $table->json('tags')->nullable()->after('description');
            }
            
            // Update status column if it doesn't have default value
            $table->string('status')->default('approved')->change();
        });
    }

    public function down()
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropColumn('tags');
            // Revert status change if needed
            $table->string('status')->nullable()->change();
        });
    }
};
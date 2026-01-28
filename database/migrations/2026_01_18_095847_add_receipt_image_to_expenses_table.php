<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            // Add receipt_image column if it doesn't exist
            if (!Schema::hasColumn('expenses', 'receipt_image')) {
                $table->string('receipt_image')->nullable()->after('location');
            }
            
            // Also add notes column if you want
            if (!Schema::hasColumn('expenses', 'notes')) {
                $table->text('notes')->nullable()->after('receipt_image');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            // You can optionally drop columns in rollback
            // $table->dropColumn(['receipt_image', 'notes']);
        });
    }
};
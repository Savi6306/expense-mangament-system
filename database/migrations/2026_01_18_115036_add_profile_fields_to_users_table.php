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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->text('address')->nullable()->after('phone');
            $table->string('department')->nullable()->after('address');
            $table->string('employee_id')->nullable()->after('department');
            $table->string('designation')->nullable()->after('employee_id');
            $table->string('avatar')->nullable()->after('designation');
            
            // Add index for faster lookups
            $table->index('employee_id');
            $table->index('department');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'address', 'department', 'employee_id', 'designation', 'avatar']);
            $table->dropIndex(['employee_id', 'department']);
        });
    }
};
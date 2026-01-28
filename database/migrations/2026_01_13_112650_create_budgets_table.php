<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('UserID')->constrained('users')->onDelete('cascade');
            $table->decimal('monthly_limit', 15, 2);
            $table->string('month');
            $table->string('year');
            $table->boolean('alert_sent')->default(false);
            $table->foreignId('CategoryID')->nullable()->constrained('categories')->onDelete('cascade');
            $table->text('description')->nullable();
            $table->timestamps();
            
            // Add composite unique constraint
            $table->unique(['UserID', 'month', 'year', 'CategoryID']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('budgets');
    }
};
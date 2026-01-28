<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('departments', function (Blueprint $table) {

            // Basic
            $table->string('code')->nullable()->unique()->after('name');

            // Visual
            $table->string('icon')->default('fa-building')->after('description');
            $table->string('color')->default('#3498db')->after('icon');

            // Status & hierarchy
            $table->enum('status', ['active','inactive','planned'])
                  ->default('active')
                  ->after('color');

            $table->foreignId('parent_id')
                  ->nullable()
                  ->after('status')
                  ->constrained('departments')
                  ->nullOnDelete();

            $table->foreignId('head_id')
                  ->nullable()
                  ->after('parent_id')
                  ->constrained('users')
                  ->nullOnDelete();

            // Ordering
            $table->integer('order')->default(0)->after('head_id');

            // Audit
            $table->foreignId('created_by')
                  ->nullable()
                  ->after('order')
                  ->constrained('users')
                  ->nullOnDelete();

            $table->foreignId('updated_by')
                  ->nullable()
                  ->after('created_by')
                  ->constrained('users')
                  ->nullOnDelete();

            // Soft delete
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {

            $table->dropForeign(['parent_id']);
            $table->dropForeign(['head_id']);
            $table->dropForeign(['created_by']);
            $table->dropForeign(['updated_by']);

            $table->dropColumn([
                'code',
                'icon',
                'color',
                'status',
                'parent_id',
                'head_id',
                'order',
                'created_by',
                'updated_by',
                'deleted_at'
            ]);
        });
    }
};

<?php


    use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expense_categories', function (Blueprint $table) {
    if (!Schema::hasColumn('expense_categories', 'type')) {
        $table->string('type')->default('expense')->after('name');
    }

    if (!Schema::hasColumn('expense_categories', 'is_active')) {
        $table->boolean('is_active')->default(1)->after('type');
    }

    if (!Schema::hasColumn('expense_categories', 'deleted_at')) {
        $table->softDeletes();
    }
});

    }

    public function down(): void
    {
        Schema::table('expense_categories', function (Blueprint $table) {
            $table->dropColumn(['type', 'is_active', 'deleted_at']);
        });
    }
};

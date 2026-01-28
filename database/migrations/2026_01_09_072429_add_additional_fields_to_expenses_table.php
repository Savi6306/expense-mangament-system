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
            // Add new columns
            $table->date('date')->nullable()->after('description'); // Expense date
            $table->string('reference_no')->nullable()->unique()->after('date'); // Reference number
            $table->string('payment_method')->nullable()->after('reference_no'); // Payment method
            $table->text('rejection_reason')->nullable()->after('approved_at'); // Rejection reason
            $table->json('attachments')->nullable()->after('rejection_reason'); // File attachments
            $table->string('location')->nullable()->after('attachments'); // Location
            $table->boolean('is_reimbursable')->default(false)->after('location'); // Reimbursable flag
            $table->decimal('tax_amount', 10, 2)->default(0.00)->after('amount'); // Tax amount
            $table->string('currency', 3)->default('USD')->after('tax_amount'); // Currency
            
            // Add indexes for better performance
            $table->index('date');
            $table->index('reference_no');
            $table->index('payment_method');
            $table->index('is_reimbursable');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            // Drop columns
            $table->dropColumn([
                'date',
                'reference_no',
                'payment_method',
                'rejection_reason',
                'attachments',
                'location',
                'is_reimbursable',
                'tax_amount',
                'currency'
            ]);
            
            // Drop indexes
            $table->dropIndex(['date']);
            $table->dropIndex(['reference_no']);
            $table->dropIndex(['payment_method']);
            $table->dropIndex(['is_reimbursable']);
        });
    }
};
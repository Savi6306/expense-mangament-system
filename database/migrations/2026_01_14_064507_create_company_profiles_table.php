<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('company_profiles', function (Blueprint $table) {
            $table->id();

            // Company Identity (PDF Header)
            $table->string('company_name');
            $table->string('tagline')->nullable();
            $table->string('logo')->nullable();

            // Contact (PDF Footer)
            $table->string('email')->nullable();
            $table->string('phone')->nullable();

            // Address
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();

            // Finance (PDF Amounts)
            $table->string('currency_symbol')->default('₹');
            $table->string('currency_code')->default('INR');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_profiles');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up()
{
    Schema::create('onboarding_sessions', function (Blueprint $table) {
        $table->id();

        // Step 1
        $table->string('full_name')->nullable();
        $table->string('email')->unique()->nullable();

        // Step 2
        $table->string('hashed_password')->nullable();

        // Step 3
        $table->string('company_name')->nullable();
        $table->string('subdomain')->unique()->nullable();
        $table->string('industry')->nullable();
        $table->string('company_size')->nullable();
        $table->string('logo_path')->nullable();

        // Step 4
        $table->string('billing_name')->nullable();
        $table->string('billing_address')->nullable();
        $table->string('country')->nullable();
        $table->string('phone_number')->nullable();

        // Step 5
        $table->string('status')->default('incomplete'); // incomplete, completed
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('onboarding_sessions');
    }
};

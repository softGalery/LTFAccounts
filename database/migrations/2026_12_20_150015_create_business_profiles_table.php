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
        Schema::create('business_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('owner_name');
            $table->string('company_name');
            $table->string('company_logo')->nullable();
            $table->string('company_email');
            $table->string('company_phone');
            $table->string('company_address');
            $table->string('country');
            $table->string('currency');
            $table->enum('business_type', ['Retail', 'Wholesale', 'Service']);
            $table->string('tax_id')->nullable();
            $table->string('vat_id')->nullable();
            $table->string('website')->nullable();

            $table->unsignedBigInteger('user_id');

            $table->foreign('user_id')->references('id')->on('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_profiles');
    }
};

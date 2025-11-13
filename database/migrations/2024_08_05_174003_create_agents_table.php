<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules\Unique;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('agents', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('password');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone', 20)->unique();
            $table->string('account_email')->unique();
            $table->string('agency_name');
            $table->text('website');
            $table->text('address');
            $table->string('city');
            $table->string('state');
            $table->string('country');
            $table->string('post_code', 11);
            $table->string('store_id');
            $table->string('store_manager_name');
            $table->string('store_manager_email');
            $table->string('store_email');
            $table->string('selling_currency');
            $table->string('iata_number');
            $table->string('business_id');
            $table->text('agent_type');
            $table->string('taxpayer_id');
            $table->string('entity_name');
            $table->string('entity_city');
            $table->text('entity_address');
            $table->text('entity_post_code');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agents');
    }
};

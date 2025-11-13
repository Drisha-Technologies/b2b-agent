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
        Schema::create('sub_agents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade')->onUpdate('cascade');;
            $table->foreignId('agent_id')->constrained()->onDelete('cascade')->onUpdate('cascade');;
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone', 20)->unique();
            $table->string('agency_name');
            $table->text('website');
            $table->text('address');
            $table->string('post_code', 11);
            $table->string('city');
            $table->string('state');
            $table->string('country');
            $table->string('store_id')->unique();
            $table->string('store_manager_name');
            $table->string('store_manager_email')->unique();
            $table->string('store_email')->unique();
            $table->string('selling_currency');
            $table->string('iata_number')->unique();
            $table->string('business_id')->unique();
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
        Schema::dropIfExists('sub_agents');
    }
};

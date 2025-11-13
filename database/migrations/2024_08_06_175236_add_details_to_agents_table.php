<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Laravel\Prompts\Table;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('agents', function (Blueprint $table) {
            $table->string('city')->after('address');
            $table->string('state')->after('post_code');
            $table->string('country')->after('state');
            $table->string('store_manager_name')->after('country');
            $table->string('store_email')->after('store_phone')->unique();
            $table->string('store_manager_email')->after('store_email')->unique();
            $table->string('selling_currency')->after('store_manager_email');
            $table->string('iata_number')->after('selling_currency')->unique();
            $table->string('store_id')->after('iata_number')->unique();
            $table->string('business_id')->after('store_id')->unique();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agents', function (Blueprint $table) {
            //
        });
    }
};

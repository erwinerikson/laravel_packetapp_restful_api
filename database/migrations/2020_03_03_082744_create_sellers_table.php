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
        Schema::create('sellers', function (Blueprint $table) {
            $table->id();
            $table->string("init_courier", 3)->nullable();
            $table->string("username", 100)->nullable(false)->unique("sellers_username_unique");
            $table->string("password", 100)->nullable(false);
            $table->string("name", 100)->nullable(false);
            $table->string("address", 255)->nullable();
            $table->string("phone", 20)->nullable();
            $table->string("bank_name", 100)->nullable();
            $table->string("bank_account", 100)->nullable();
            $table->string("account_holder_name", 100)->nullable();
            $table->string("seller_area_code", 3)->nullable();
            $table->tinyInteger("is_active")->nullable(false)->default(1);
            $table->string("token", 100)->nullable()->unique("sellers_token_unique");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sellers');
    }
};

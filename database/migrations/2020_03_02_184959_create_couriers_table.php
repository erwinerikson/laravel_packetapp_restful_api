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
        Schema::create('couriers', function (Blueprint $table) {
            $table->string("initial", 3)->primary();
            $table->string("username", 100)->nullable(false)->unique("couriers_username_unique");
            $table->string("password", 100)->nullable(false);
            $table->string("name", 100)->nullable(false);
            $table->string("address", 255)->nullable();
            $table->string("phone", 20)->nullable();
            $table->string('courier_area_code', 3);
            $table->tinyInteger("is_active")->nullable(false)->default(1);
            $table->string("token", 100)->nullable()->unique("couriers_token_unique");
            $table->timestamps();

            $table->foreign("courier_area_code")->references("area_code")->on("areas");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('couriers');
    }
};

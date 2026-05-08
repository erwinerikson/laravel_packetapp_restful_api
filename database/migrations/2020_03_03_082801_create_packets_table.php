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
        Schema::create('packets', function (Blueprint $table) {
            $table->string('id', 12)->primary();
            $table->string('pick_up_courier', 3)->constrained()->onDelete('cascade');
            $table->string('delivery_courier', 3)->nullable();
            $table->unsignedBigInteger('seller_id')->nullable();
            $table->string("packet_area_code", 3)->nullable();
            $table->string('photo_packet_label', 255)->nullable(false);
            $table->dateTime('pick_up_date')->nullable(false);
            $table->dateTime('delivery_date')->nullable();
            $table->dateTime('delivered_date')->nullable();
            $table->dateTime('transaction_date')->nullable();
            $table->unsignedBigInteger("user_transaction")->nullable();
            $table->integer('price_packet')->nullable(false);
            $table->integer('shipping_cost')->nullable(false);
            $table->tinyInteger("is_paid_cash")->nullable(false)->default(0);
            $table->tinyInteger("is_return_packet")->nullable(false)->default(0);
            $table->tinyInteger("status_packet")->nullable(false)->default(0);
            $table->timestamps();

            $table->foreign("pick_up_courier")->on("couriers")->references("initial");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packets');
    }
};

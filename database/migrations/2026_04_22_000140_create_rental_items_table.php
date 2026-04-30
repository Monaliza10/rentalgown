<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_items', function (Blueprint $table) {
            $table->bigIncrements('rental_item_id');
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('gown_id');
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('price_per_day', 10, 2);
            $table->timestamps();

            $table->foreign('order_id')->references('order_id')->on('rental_orders')->cascadeOnDelete();
            $table->foreign('gown_id')->references('gown_id')->on('gown_details')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_items');
    }
};

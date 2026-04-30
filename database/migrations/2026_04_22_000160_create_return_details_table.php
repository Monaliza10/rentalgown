<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('return_details', function (Blueprint $table) {
            $table->bigIncrements('return_id');
            $table->unsignedBigInteger('order_id')->unique();
            $table->date('actual_return_date')->nullable();
            $table->decimal('late_fee', 12, 2)->default(0);
            $table->decimal('damage_fee', 12, 2)->default(0);
            $table->timestamps();

            $table->foreign('order_id')->references('order_id')->on('rental_orders')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('return_details');
    }
};

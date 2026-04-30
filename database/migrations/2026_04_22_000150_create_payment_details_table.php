<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_details', function (Blueprint $table) {
            $table->bigIncrements('payment_id');
            $table->unsignedBigInteger('order_id');
            $table->string('payment_method');
            $table->decimal('amount', 12, 2);
            $table->string('payment_status')->default('pending');
            $table->date('payment_date')->nullable();
            $table->enum('payment_type', ['downpayment', 'balance', 'full'])->default('downpayment');
            $table->timestamps();

            $table->foreign('order_id')->references('order_id')->on('rental_orders')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_details');
    }
};

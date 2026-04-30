<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gown_details', function (Blueprint $table) {
            $table->bigIncrements('gown_id');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('size', 20);
            $table->string('color', 50);
            $table->decimal('rental_price', 10, 2);
            $table->boolean('availability_status')->default(true);
            $table->string('image_url')->nullable();
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('supplier_id');
            $table->timestamps();

            $table->foreign('category_id')->references('category_id')->on('categories')->cascadeOnDelete();
            $table->foreign('supplier_id')->references('supplier_id')->on('supplier_details')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gown_details');
    }
};

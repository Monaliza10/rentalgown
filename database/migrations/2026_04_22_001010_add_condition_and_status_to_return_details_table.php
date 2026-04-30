<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('return_details', function (Blueprint $table) {
            $table->string('condition')->default('Excellent')->after('actual_return_date');
            $table->string('status')->default('processed')->after('damage_fee');
        });
    }

    public function down(): void
    {
        Schema::table('return_details', function (Blueprint $table) {
            $table->dropColumn(['condition', 'status']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gown_details', function (Blueprint $table) {
            $table->unsignedInteger('stock')->default(1)->after('availability_status');
        });
    }

    public function down(): void
    {
        Schema::table('gown_details', function (Blueprint $table) {
            $table->dropColumn('stock');
        });
    }
};

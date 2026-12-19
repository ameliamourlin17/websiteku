<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemantauan_forms', function (Blueprint $table) {
            $table->json('subjects')->nullable();   // daftar subject yang bisa diedit per formulir
        });
    }

    public function down(): void
    {
        Schema::table('pemantauan_forms', function (Blueprint $table) {
            $table->dropColumn('subjects');
        });
    }
};

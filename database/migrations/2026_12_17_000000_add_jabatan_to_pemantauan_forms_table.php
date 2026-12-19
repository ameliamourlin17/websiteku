<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemantauan_forms', function (Blueprint $table) {
            $table->string('mengetahui_jabatan')->nullable()->after('mengetahui_nama');
            $table->string('petugas_jabatan')->nullable()->after('petugas_nama');
        });
    }

    public function down(): void
    {
        Schema::table('pemantauan_forms', function (Blueprint $table) {
            $table->dropColumn(['mengetahui_jabatan', 'petugas_jabatan']);
        });
    }
};

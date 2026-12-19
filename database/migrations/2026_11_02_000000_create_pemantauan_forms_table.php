<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemantauan_forms', function (Blueprint $table) {
            $table->string('mengetahui_jabatan')->nullable();
            $table->longText('mengetahui_ttd')->nullable();   // tanda tangan digital (PNG base64)
            $table->string('petugas_jabatan')->nullable();
            $table->longText('petugas_ttd')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pemantauan_forms', function (Blueprint $table) {
            $table->dropColumn(['mengetahui_jabatan', 'mengetahui_ttd', 'petugas_jabatan', 'petugas_ttd']);
        });
    }
};

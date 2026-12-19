<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penandatangans', function (Blueprint $table) {
            $table->longText('ttd')->nullable();   // tanda tangan digital (PNG base64)
        });
    }

    public function down(): void
    {
        Schema::table('penandatangans', function (Blueprint $table) {
            $table->dropColumn('ttd');
        });
    }
};

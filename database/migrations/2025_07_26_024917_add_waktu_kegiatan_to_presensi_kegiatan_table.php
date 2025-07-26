<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('presensi_kegiatan', function (Blueprint $table) {
            $table->string('waktu_kegiatan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('presensi_kegiatan', function (Blueprint $table) {
            $table->dropColumn('waktu_kegiatan');
        });
    }
};


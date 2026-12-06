<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->index(['jadwal_id', 'tanggal'], 'absensi_jadwal_tanggal_idx');
        });

        Schema::table('nilai_formatif', function (Blueprint $table) {
            $table->index(['siswa_id', 'mapel_id', 'tanggal'], 'nilai_siswa_mapel_tanggal_idx');
        });

        Schema::table('siswa', function (Blueprint $table) {
            $table->index('kelas_id', 'siswa_kelas_idx');
        });
    }

    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->dropIndex('absensi_jadwal_tanggal_idx');
        });

        Schema::table('nilai_formatif', function (Blueprint $table) {
            $table->dropIndex('nilai_siswa_mapel_tanggal_idx');
        });

        Schema::table('siswa', function (Blueprint $table) {
            $table->dropIndex('siswa_kelas_idx');
        });
    }
};

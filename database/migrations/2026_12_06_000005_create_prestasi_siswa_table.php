<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestasi_siswa', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('nama_siswa');
            $table->string('kelas_nama', 64);
            $table->string('kategori', 64);
            $table->string('tingkat', 64);
            $table->date('tanggal');
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            $table->index(['kategori', 'tingkat']);
            $table->index('tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestasi_siswa');
    }
};

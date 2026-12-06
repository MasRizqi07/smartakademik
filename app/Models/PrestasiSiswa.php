<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrestasiSiswa extends Model
{
    protected $table = 'prestasi_siswa';

    protected $fillable = [
        'judul',
        'nama_siswa',
        'kelas_nama',
        'kategori',
        'tingkat',
        'tanggal',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }
}

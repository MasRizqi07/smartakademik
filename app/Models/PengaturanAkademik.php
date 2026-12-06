<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class PengaturanAkademik extends Model
{
    protected $table = 'pengaturan_akademik';

    protected $fillable = [
        'tahun_ajaran',
        'semester_aktif',
        'tanggal_mulai',
        'tanggal_selesai',
        'nama_madrasah',
        'npsn',
        'nsm',
        'kepala_sekolah',
        'nip_kepsek',
        'alamat_madrasah',
        'email_madrasah',
        'telepon_madrasah',
        'kkm_default',
        'durasi_jam_kbm',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'kkm_default' => 'integer',
            'durasi_jam_kbm' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        $refresh = static function (self $model): void {
            app()->instance(self::class.':current', $model);
        };

        static::saved($refresh);
        static::deleted(static function (): void {
            app()->forgetInstance(self::class.':current');
        });
    }

    public static function current(): ?self
    {
        $key = self::class.':current';

        if (app()->bound($key)) {
            $cached = app()->make($key);

            return $cached instanceof self ? $cached : null;
        }

        $record = self::first();
        app()->instance($key, $record ?? false);

        return $record;
    }

    /**
     * Return [startDate, endDate] as Y-m-d strings when configured, otherwise [null, null].
     *
     * @return array{0: ?string, 1: ?string}
     */
    public static function activeSemesterWindow(): array
    {
        $pengaturan = self::current();
        if (! $pengaturan) {
            return [null, null];
        }

        return [
            $pengaturan->tanggal_mulai ? Carbon::parse($pengaturan->tanggal_mulai)->toDateString() : null,
            $pengaturan->tanggal_selesai ? Carbon::parse($pengaturan->tanggal_selesai)->toDateString() : null,
        ];
    }
}

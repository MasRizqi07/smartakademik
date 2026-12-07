<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JadwalPelajaran extends Model
{
    protected $table = 'jadwal_pelajaran';

    protected $fillable = ['kelas_id', 'mapel_id', 'guru_id', 'hari', 'jam_ke', 'waktu_mulai', 'waktu_selesai'];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function mapel(): BelongsTo
    {
        return $this->belongsTo(Mapel::class);
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class);
    }

    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class, 'jadwal_id');
    }

    /**
     * Scope: hanya jadwal milik guru tertentu.
     * Ini yang di-enforce di level query, bukan cuma UI.
     */
    public function scopeForGuru(Builder $query, int $guruId): Builder
    {
        return $query->where('guru_id', $guruId);
    }

    public static function hariSekarang(): ?string
    {
        return match (now()->dayOfWeekIso) {
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            default => null,
        };
    }

    /**
     * Scope: jadwal hari ini.
     */
    public function scopeHariIni(Builder $query): Builder
    {
        $hari = self::hariSekarang();

        return $hari === null ? $query->whereRaw('1 = 0') : $query->where('hari', $hari);
    }

    /**
     * Compute real-time KBM session status relative to current time.
     *
     * @return array{key: 'selesai'|'berlangsung'|'akan_datang', label: string}
     */
    public function sessionStatus(?CarbonInterface $clock = null): array
    {
        $now = $clock ?? now();
        $todayHari = match ($now->dayOfWeekIso) {
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            default => null,
        };

        if ($todayHari !== null && $this->hari === $todayHari && $this->waktu_mulai && $this->waktu_selesai) {
            $current = $now->format('H:i');
            $start = substr((string) $this->waktu_mulai, 0, 5);
            $end = substr((string) $this->waktu_selesai, 0, 5);

            if ($current > $end) {
                return ['key' => 'selesai', 'label' => 'SELESAI'];
            }
            if ($current >= $start && $current <= $end) {
                return ['key' => 'berlangsung', 'label' => 'BERLANGSUNG'];
            }

            return ['key' => 'akan_datang', 'label' => 'AKAN DATANG'];
        }

        return ['key' => 'akan_datang', 'label' => 'TERJADWAL'];
    }
}

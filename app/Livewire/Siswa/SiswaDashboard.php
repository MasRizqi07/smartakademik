<?php

namespace App\Livewire\Siswa;

use App\Models\Absensi;
use App\Models\JadwalPelajaran;
use App\Models\Mapel;
use App\Models\NilaiFormatif;
use App\Models\PengaturanAkademik;
use Livewire\Component;

class SiswaDashboard extends Component
{
    public $activeTab = 'jadwal'; // jadwal, absensi, nilai

    public string $startDate = '';

    public string $endDate = '';

    public function mount(): void
    {
        [$semStart, $semEnd] = PengaturanAkademik::activeSemesterWindow();
        $this->startDate = $semStart ?? '';
        $this->endDate = $semEnd ?? '';
    }

    public function render()
    {
        $siswa = auth()->user()?->siswa;

        $jadwals = [];
        $absensis = [];
        $nilais = [];

        $attendanceRate = '-';
        $attendancePercent = null;
        $hadirTotal = 0;
        $izinTotal = 0;
        $sakitTotal = 0;
        $alfaTotal = 0;
        $avgGrade = '-';
        $gradeSubtext = 'Belum ada data';
        $totalMapelCount = 0;

        if ($siswa) {
            $siswa->loadMissing(['kelas.waliKelas']);

            $absCount = Absensi::where('siswa_id', $siswa->id)
                ->when($this->startDate !== '', fn ($q) => $q->whereDate('tanggal', '>=', $this->startDate))
                ->when($this->endDate !== '', fn ($q) => $q->whereDate('tanggal', '<=', $this->endDate))
                ->selectRaw("COUNT(*) as total, SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir, SUM(CASE WHEN status = 'izin' THEN 1 ELSE 0 END) as izin, SUM(CASE WHEN status = 'sakit' THEN 1 ELSE 0 END) as sakit, SUM(CASE WHEN status = 'alfa' THEN 1 ELSE 0 END) as alfa")
                ->first();

            if ($absCount && $absCount->total > 0) {
                $hadirTotal = (int) $absCount->hadir;
                $izinTotal = (int) $absCount->getAttribute('izin');
                $sakitTotal = (int) $absCount->getAttribute('sakit');
                $alfaTotal = (int) $absCount->getAttribute('alfa');
                $attendancePercent = round(($hadirTotal / $absCount->total) * 100, 1);
                $attendanceRate = number_format($attendancePercent, 1).'%';
            }

            $setting = PengaturanAkademik::current();
            $kkm = (int) ($setting ? ($setting->kkm_default ?? 75) : 75);
            $gradeStats = NilaiFormatif::where('siswa_id', $siswa->id)
                ->when($this->startDate !== '', fn ($q) => $q->whereDate('tanggal', '>=', $this->startDate))
                ->when($this->endDate !== '', fn ($q) => $q->whereDate('tanggal', '<=', $this->endDate))
                ->selectRaw('COUNT(*) as total, AVG(nilai) as avg_nilai')
                ->first();

            if ($gradeStats && $gradeStats->total > 0) {
                $val = round((float) $gradeStats->avg_nilai, 1);
                $avgGrade = (string) $val;
                $gradeSubtext = $val >= $kkm ? "Memenuhi KKM ({$kkm})" : "Di bawah KKM ({$kkm})";
            }

            $totalMapelCount = JadwalPelajaran::where('kelas_id', $siswa->kelas_id)->distinct('mapel_id')->count('mapel_id');
            if ($totalMapelCount === 0) {
                $totalMapelCount = Mapel::count();
            }

            if ($this->activeTab === 'jadwal') {
                $jadwals = JadwalPelajaran::with(['mapel', 'guru'])
                    ->where('kelas_id', $siswa->kelas_id)
                    ->orderBy('hari')
                    ->orderBy('jam_ke')
                    ->get()
                    ->groupBy('hari');
            } elseif ($this->activeTab === 'absensi') {
                $absensis = Absensi::with(['jadwal.mapel', 'dicatatOleh'])
                    ->where('siswa_id', $siswa->id)
                    ->when($this->startDate !== '', fn ($q) => $q->whereDate('tanggal', '>=', $this->startDate))
                    ->when($this->endDate !== '', fn ($q) => $q->whereDate('tanggal', '<=', $this->endDate))
                    ->orderBy('tanggal', 'desc')
                    ->get();
            } elseif ($this->activeTab === 'nilai') {
                $nilais = NilaiFormatif::with(['mapel', 'guru'])
                    ->where('siswa_id', $siswa->id)
                    ->when($this->startDate !== '', fn ($q) => $q->whereDate('tanggal', '>=', $this->startDate))
                    ->when($this->endDate !== '', fn ($q) => $q->whereDate('tanggal', '<=', $this->endDate))
                    ->orderBy('tanggal', 'desc')
                    ->get();
            }
        }

        return view('livewire.siswa.siswa-dashboard', [
            'siswa' => $siswa,
            'jadwals' => $jadwals,
            'absensis' => $absensis,
            'nilais' => $nilais,
            'attendanceRate' => $attendanceRate,
            'attendancePercent' => $attendancePercent,
            'hadirTotal' => $hadirTotal,
            'izinTotal' => $izinTotal,
            'sakitTotal' => $sakitTotal,
            'alfaTotal' => $alfaTotal,
            'avgGrade' => $avgGrade,
            'gradeSubtext' => $gradeSubtext,
            'totalMapelCount' => $totalMapelCount,
            'kkmDefault' => (int) (($setting ?? PengaturanAkademik::current()) ? (($setting ?? PengaturanAkademik::current())->kkm_default ?? 75) : 75),
        ])->layout('layouts.app', ['header' => 'Dashboard Siswa']);
    }
}

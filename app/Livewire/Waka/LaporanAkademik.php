<?php

namespace App\Livewire\Waka;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\NilaiFormatif;
use App\Models\PengaturanAkademik;
use App\Models\Siswa;
use App\Support\CsvSanitizer;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Layout('layouts.app')]
class LaporanAkademik extends Component
{
    public string $selectedTingkat = 'Semua';

    public string $selectedKelasId = 'Semua';

    public string $selectedMapelId = 'Semua';

    public string $selectedSemester = 'Ganjil';

    public string $startDate = '';

    public string $endDate = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->hasAnyRole(['admin_tu', 'waka_kurikulum']) ?? false, 403);
        [$semStart, $semEnd] = PengaturanAkademik::activeSemesterWindow();
        $this->startDate = $semStart ?? '';
        $this->endDate = $semEnd ?? '';
    }

    public function exportCsv(): StreamedResponse
    {
        abort_unless(auth()->user()?->hasAnyRole(['admin_tu', 'waka_kurikulum']) ?? false, 403);

        $rateKey = 'export-laporan-akademik:'.auth()->id();
        if (RateLimiter::tooManyAttempts($rateKey, 10)) {
            abort(429, 'Terlalu banyak permintaan ekspor CSV. Coba lagi sebentar.');
        }
        RateLimiter::hit($rateKey, 60);

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="laporan-akademik-man4jombang-'.date('Y-m-d').'.csv"',
        ];

        $setting = PengaturanAkademik::current();
        $kkmDefault = (int) ($setting ? ($setting->kkm_default ?? 75) : 75);

        return response()->stream(function () use ($kkmDefault) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF"); // UTF-8 BOM

            fputcsv($handle, ['LAPORAN ANALITIK AKADEMIK & PRESENSI MAN 4 JOMBANG']);
            fputcsv($handle, ['Tanggal Export', date('d-m-Y H:i:s')]);
            fputcsv($handle, ['Semester', $this->selectedSemester]);
            fputcsv($handle, []);

            fputcsv($handle, ['No', 'Kelas', 'Tingkat', 'Total Siswa', 'Rata-rata Presensi (%)', 'Rata-rata Nilai Formatif', 'Ketuntasan KKM (%)']);

            $kelases = Kelas::withCount('siswa as siswa_count')
                ->when($this->selectedTingkat !== 'Semua', fn ($q) => $q->where('tingkat', $this->selectedTingkat))
                ->when($this->selectedKelasId !== 'Semua', fn ($q) => $q->where('id', $this->selectedKelasId))
                ->orderBy('tingkat')
                ->orderBy('nama_kelas')
                ->get();

            $kelasIds = $kelases->pluck('id');

            // Constant query: Aggregate attendance per class
            $absensiStats = Absensi::join('siswa', 'absensi.siswa_id', '=', 'siswa.id')
                ->whereIn('siswa.kelas_id', $kelasIds)
                ->when($this->startDate !== '', fn ($q) => $q->whereDate('absensi.tanggal', '>=', $this->startDate))
                ->when($this->endDate !== '', fn ($q) => $q->whereDate('absensi.tanggal', '<=', $this->endDate))
                ->select(
                    'siswa.kelas_id',
                    DB::raw('COUNT(*) as total_absensi'),
                    DB::raw("SUM(CASE WHEN absensi.status = 'hadir' THEN 1 ELSE 0 END) as total_hadir")
                )
                ->groupBy('siswa.kelas_id')
                ->get()
                ->keyBy('kelas_id');

            // Constant query: Aggregate formatif grades per class
            $nilaiStats = NilaiFormatif::join('siswa', 'nilai_formatif.siswa_id', '=', 'siswa.id')
                ->whereIn('siswa.kelas_id', $kelasIds)
                ->when($this->selectedMapelId !== 'Semua', fn ($q) => $q->where('nilai_formatif.mapel_id', $this->selectedMapelId))
                ->when($this->startDate !== '', fn ($q) => $q->whereDate('nilai_formatif.tanggal', '>=', $this->startDate))
                ->when($this->endDate !== '', fn ($q) => $q->whereDate('nilai_formatif.tanggal', '<=', $this->endDate))
                ->select(
                    'siswa.kelas_id',
                    DB::raw('COUNT(*) as total_nilai'),
                    DB::raw('AVG(nilai_formatif.nilai) as avg_nilai')
                )
                ->selectRaw('SUM(CASE WHEN nilai_formatif.nilai >= ? THEN 1 ELSE 0 END) as total_tuntas', [$kkmDefault])
                ->groupBy('siswa.kelas_id')
                ->get()
                ->keyBy('kelas_id');

            $no = 1;
            foreach ($kelases as $kls) {
                $absensi = $absensiStats->get($kls->id);
                $totalAbsensi = $absensi ? (int) $absensi->getAttribute('total_absensi') : 0;
                $totalHadir = $absensi ? (int) $absensi->getAttribute('total_hadir') : 0;
                $persenHadirStr = $totalAbsensi > 0 ? round(($totalHadir / $totalAbsensi) * 100, 1).'%' : '-';

                $nilai = $nilaiStats->get($kls->id);
                $totalNilai = $nilai ? (int) $nilai->getAttribute('total_nilai') : 0;
                $avgVal = $nilai ? $nilai->getAttribute('avg_nilai') : null;
                $rerataNilai = $avgVal !== null ? round((float) $avgVal, 1) : '-';
                $tuntasCount = $nilai ? (int) $nilai->getAttribute('total_tuntas') : 0;
                $persenTuntasStr = $totalNilai > 0 ? round(($tuntasCount / $totalNilai) * 100, 1).'%' : '-';

                fputcsv($handle, array_map([CsvSanitizer::class, 'cell'], [
                    $no++,
                    $kls->nama_kelas,
                    $kls->tingkat,
                    $kls->getAttribute('siswa_count'),
                    $persenHadirStr,
                    $rerataNilai,
                    $persenTuntasStr,
                ]));
            }

            fclose($handle);
        }, 200, $headers);
    }

    public function render()
    {
        $setting = PengaturanAkademik::current();
        $kkmDefault = (int) ($setting ? ($setting->kkm_default ?? 75) : 75);

        $allClassesWithCount = Kelas::withCount('siswa as siswa_count')
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();
        $mapels = Mapel::orderBy('nama_mapel')->get();

        $totalSiswa = Siswa::count();
        $totalKelas = $allClassesWithCount->count();
        $totalMapel = $mapels->count();

        $kelases = $allClassesWithCount
            ->when($this->selectedTingkat !== 'Semua', fn ($c) => $c->where('tingkat', $this->selectedTingkat))
            ->when($this->selectedKelasId !== 'Semua', fn ($c) => $c->where('id', (int) $this->selectedKelasId))
            ->values();

        $kelasIds = $kelases->pluck('id');

        // Constant query 1: Aggregate attendance per class
        $absensiStats = Absensi::join('siswa', 'absensi.siswa_id', '=', 'siswa.id')
            ->whereIn('siswa.kelas_id', $kelasIds)
            ->when($this->startDate !== '', fn ($q) => $q->whereDate('absensi.tanggal', '>=', $this->startDate))
            ->when($this->endDate !== '', fn ($q) => $q->whereDate('absensi.tanggal', '<=', $this->endDate))
            ->select(
                'siswa.kelas_id',
                DB::raw('COUNT(*) as total_absensi'),
                DB::raw("SUM(CASE WHEN absensi.status = 'hadir' THEN 1 ELSE 0 END) as hadir_count"),
                DB::raw("SUM(CASE WHEN absensi.status = 'izin' THEN 1 ELSE 0 END) as izin_count"),
                DB::raw("SUM(CASE WHEN absensi.status = 'sakit' THEN 1 ELSE 0 END) as sakit_count"),
                DB::raw("SUM(CASE WHEN absensi.status = 'alfa' THEN 1 ELSE 0 END) as alfa_count")
            )
            ->groupBy('siswa.kelas_id')
            ->get()
            ->keyBy('kelas_id');

        // Constant query 2: Aggregate formatif grades per class
        $nilaiStats = NilaiFormatif::join('siswa', 'nilai_formatif.siswa_id', '=', 'siswa.id')
            ->whereIn('siswa.kelas_id', $kelasIds)
            ->when($this->selectedMapelId !== 'Semua', fn ($q) => $q->where('nilai_formatif.mapel_id', $this->selectedMapelId))
            ->when($this->startDate !== '', fn ($q) => $q->whereDate('nilai_formatif.tanggal', '>=', $this->startDate))
            ->when($this->endDate !== '', fn ($q) => $q->whereDate('nilai_formatif.tanggal', '<=', $this->endDate))
            ->select(
                'siswa.kelas_id',
                DB::raw('COUNT(*) as total_nilai'),
                DB::raw('AVG(nilai_formatif.nilai) as avg_nilai')
            )
            ->groupBy('siswa.kelas_id')
            ->get()
            ->keyBy('kelas_id');

        // Constant query 3: 6-Week attendance trend buckets (aggregated in a single query)
        $trendEnd = $this->endDate !== '' ? Carbon::parse($this->endDate)->endOfDay() : now()->endOfDay();
        $trendStart = $trendEnd->copy()->subDays(41)->startOfDay();
        $trendRows = Absensi::join('siswa', 'absensi.siswa_id', '=', 'siswa.id')
            ->whereIn('siswa.kelas_id', $kelasIds)
            ->whereDate('absensi.tanggal', '>=', $trendStart->toDateString())
            ->whereDate('absensi.tanggal', '<=', $trendEnd->toDateString())
            ->select('absensi.tanggal', 'absensi.status', DB::raw('COUNT(*) as total'))
            ->groupBy('absensi.tanggal', 'absensi.status')
            ->get();

        $weeklyTrend = [];
        for ($w = 5; $w >= 0; $w--) {
            $bStart = $trendEnd->copy()->subDays(($w + 1) * 7 - 1)->startOfDay();
            $bEnd = $trendEnd->copy()->subDays($w * 7)->endOfDay();
            $weeklyTrend[] = [
                'label' => $bStart->format('d M'),
                'start' => $bStart->toDateString(),
                'end' => $bEnd->toDateString(),
                'hadir' => 0,
                'izin' => 0,
                'sakit' => 0,
                'alfa' => 0,
                'total' => 0,
                'hadir_pct' => 0.0,
                'izin_pct' => 0.0,
                'sakit_pct' => 0.0,
                'alfa_pct' => 0.0,
            ];
        }

        $hasTrendData = false;
        foreach ($trendRows as $row) {
            $rowDate = Carbon::parse((string) $row->getAttribute('tanggal'))->toDateString();
            $status = (string) $row->getAttribute('status');
            $cnt = (int) $row->getAttribute('total');
            if (! in_array($status, ['hadir', 'izin', 'sakit', 'alfa'], true)) {
                continue;
            }
            foreach ($weeklyTrend as &$bucket) {
                if ($rowDate >= $bucket['start'] && $rowDate <= $bucket['end']) {
                    $bucket[$status] += $cnt;
                    $bucket['total'] += $cnt;
                    $hasTrendData = true;
                    break;
                }
            }
            unset($bucket);
        }

        foreach ($weeklyTrend as &$bucket) {
            if ($bucket['total'] > 0) {
                $bucket['hadir_pct'] = round(($bucket['hadir'] / $bucket['total']) * 100, 1);
                $bucket['izin_pct'] = round(($bucket['izin'] / $bucket['total']) * 100, 1);
                $bucket['sakit_pct'] = round(($bucket['sakit'] / $bucket['total']) * 100, 1);
                $bucket['alfa_pct'] = round(($bucket['alfa'] / $bucket['total']) * 100, 1);
            }
        }
        unset($bucket);

        // Constant query 4: Per-subject (Mapel) breakdown with KKM attainment
        $subjectBreakdown = NilaiFormatif::join('mapel', 'nilai_formatif.mapel_id', '=', 'mapel.id')
            ->join('siswa', 'nilai_formatif.siswa_id', '=', 'siswa.id')
            ->whereIn('siswa.kelas_id', $kelasIds)
            ->when($this->selectedMapelId !== 'Semua', fn ($q) => $q->where('nilai_formatif.mapel_id', $this->selectedMapelId))
            ->when($this->startDate !== '', fn ($q) => $q->whereDate('nilai_formatif.tanggal', '>=', $this->startDate))
            ->when($this->endDate !== '', fn ($q) => $q->whereDate('nilai_formatif.tanggal', '<=', $this->endDate))
            ->select(
                'mapel.id',
                'mapel.kode_mapel',
                'mapel.nama_mapel',
                DB::raw('COUNT(*) as total_nilai'),
                DB::raw('AVG(nilai_formatif.nilai) as avg_nilai')
            )
            ->selectRaw('SUM(CASE WHEN nilai_formatif.nilai >= ? THEN 1 ELSE 0 END) as total_tuntas', [$kkmDefault])
            ->groupBy('mapel.id', 'mapel.kode_mapel', 'mapel.nama_mapel')
            ->orderByDesc('avg_nilai')
            ->get()
            ->map(function ($row) {
                $total = (int) $row->getAttribute('total_nilai');
                $tuntas = (int) $row->getAttribute('total_tuntas');
                $avg = round((float) $row->getAttribute('avg_nilai'), 1);

                return [
                    'kode' => (string) $row->getAttribute('kode_mapel'),
                    'nama' => (string) $row->getAttribute('nama_mapel'),
                    'total' => $total,
                    'avg' => $avg,
                    'tuntas_pct' => $total > 0 ? round(($tuntas / $total) * 100, 1) : 0.0,
                ];
            })
            ->all();

        $classReports = [];
        $grandTotalHadir = 0;
        $grandTotalAbsensi = 0;
        $validAvgGrades = [];

        foreach ($kelases as $kls) {
            $abs = $absensiStats->get($kls->id);
            $hadir = $abs ? (int) $abs->getAttribute('hadir_count') : 0;
            $izin = $abs ? (int) $abs->getAttribute('izin_count') : 0;
            $sakit = $abs ? (int) $abs->getAttribute('sakit_count') : 0;
            $alfa = $abs ? (int) $abs->getAttribute('alfa_count') : 0;
            $totAbsen = $hadir + $izin + $sakit + $alfa;

            $grandTotalHadir += $hadir;
            $grandTotalAbsensi += $totAbsen;

            $rateHadir = $totAbsen > 0 ? round(($hadir / $totAbsen) * 100, 1) : null;

            $nil = $nilaiStats->get($kls->id);
            $avgNilaiVal = $nil ? $nil->getAttribute('avg_nilai') : null;
            $formattedAvg = $avgNilaiVal !== null ? round((float) $avgNilaiVal, 1) : null;

            if ($formattedAvg !== null) {
                $validAvgGrades[] = $formattedAvg;
                $statusKetuntasan = $formattedAvg >= $kkmDefault ? 'Tuntas' : 'Perlu Remedial';
            } else {
                $statusKetuntasan = 'Belum Ada Data';
            }

            $classReports[] = [
                'id' => $kls->id,
                'nama_kelas' => $kls->nama_kelas,
                'tingkat' => $kls->tingkat,
                'siswa_count' => (int) $kls->getAttribute('siswa_count'),
                'hadir_count' => $hadir,
                'absen_count' => $totAbsen,
                'rate_hadir' => $rateHadir,
                'avg_nilai' => $formattedAvg,
                'status_ketuntasan' => $statusKetuntasan,
            ];
        }

        $attentionClasses = collect($classReports)
            ->filter(fn ($c) => ($c['rate_hadir'] !== null && $c['rate_hadir'] < 90) || $c['status_ketuntasan'] === 'Perlu Remedial')
            ->take(4)
            ->values()
            ->all();

        $overallAttendanceRate = $grandTotalAbsensi > 0 ? round(($grandTotalHadir / $grandTotalAbsensi) * 100, 1) : null;
        $overallAvgGrade = count($validAvgGrades) > 0 ? round(array_sum($validAvgGrades) / count($validAvgGrades), 1) : null;

        $allKelasOptions = $allClassesWithCount->sortBy('nama_kelas')->values();

        return view('livewire.waka.laporan-akademik', [
            'kkmDefault' => $kkmDefault,
            'tahunAjaran' => $setting ? $setting->tahun_ajaran : '-',
            'totalSiswa' => $totalSiswa,
            'totalKelas' => $totalKelas,
            'totalMapel' => $totalMapel,
            'classReports' => $classReports,
            'overallAttendanceRate' => $overallAttendanceRate,
            'overallAvgGrade' => $overallAvgGrade,
            'weeklyTrend' => $weeklyTrend,
            'hasTrendData' => $hasTrendData,
            'attentionClasses' => $attentionClasses,
            'subjectBreakdown' => $subjectBreakdown,
            'mapels' => $mapels,
            'allKelasOptions' => $allKelasOptions,
        ]);
    }
}

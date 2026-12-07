<?php

namespace App\Livewire\Waka;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\PengaturanAkademik;
use App\Models\Siswa;
use App\Support\CsvSanitizer;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RekapAbsensi extends Component
{
    use WithPagination;

    public $selectedKelas = '';

    public $startDate = '';

    public $endDate = '';

    public $search = '';

    public string $viewMode = 'summary'; // summary | matrix

    public string $matrixMonth = '';

    public function mount()
    {
        $this->ensureWakaOrAdmin();
        [$semStart, $semEnd] = PengaturanAkademik::activeSemesterWindow();
        $this->startDate = $semStart ?: date('Y-m-01');
        $this->endDate = $semEnd ?: date('Y-m-d');
        $this->matrixMonth = date('Y-m');
    }

    private function ensureWakaOrAdmin(): void
    {
        abort_unless(auth()->user()?->hasAnyRole(['admin_tu', 'waka_kurikulum']) ?? false, 403);
    }

    public function updatingSelectedKelas()
    {
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    /**
     * Base query for fetching filtered students.
     */
    private function getBaseSiswaQuery(bool $withKelas = true): Builder
    {
        return Siswa::query()
            ->when($withKelas, fn ($q) => $q->with('kelas'))
            ->when(! empty($this->selectedKelas), fn ($q) => $q->where('kelas_id', $this->selectedKelas))
            ->when(! empty($this->search), function ($q) {
                $q->where(function ($sub) {
                    $sub->where('nama', 'like', '%'.$this->search.'%')
                        ->orWhere('nisn', 'like', '%'.$this->search.'%');
                });
            })
            ->orderBy('nama');
    }

    /**
     * Build per-student attendance map from grouped absensi rows.
     */
    private function formatRekapData($siswas, Collection $absensiBySiswa): array
    {
        $rekapData = [];
        foreach ($siswas as $siswa) {
            $records = $absensiBySiswa->get($siswa->id, collect());
            $hadir = (int) ($records->firstWhere('status', 'hadir')->total ?? 0);
            $izin = (int) ($records->firstWhere('status', 'izin')->total ?? 0);
            $sakit = (int) ($records->firstWhere('status', 'sakit')->total ?? 0);
            $alfa = (int) ($records->firstWhere('status', 'alfa')->total ?? 0);
            $total = $hadir + $izin + $sakit + $alfa;

            $persentase = $total > 0 ? round(($hadir / $total) * 100, 1) : 0;

            $rekapData[$siswa->id] = [
                'hadir' => $hadir,
                'izin' => $izin,
                'sakit' => $sakit,
                'alfa' => $alfa,
                'total' => $total,
                'persentase' => $persentase,
            ];
        }

        return $rekapData;
    }

    public function exportCsv(): StreamedResponse
    {
        $this->ensureWakaOrAdmin();

        $rateKey = 'export-rekap-absensi:'.auth()->id();
        if (RateLimiter::tooManyAttempts($rateKey, 10)) {
            abort(429, 'Terlalu banyak permintaan ekspor CSV. Coba lagi sebentar.');
        }
        RateLimiter::hit($rateKey, 60);

        $siswas = $this->getBaseSiswaQuery()->get();
        $siswaIds = $siswas->pluck('id');
        $absensiCounts = Absensi::whereIn('siswa_id', $siswaIds)
            ->when(! empty($this->startDate), fn ($q) => $q->whereDate('tanggal', '>=', $this->startDate))
            ->when(! empty($this->endDate), fn ($q) => $q->whereDate('tanggal', '<=', $this->endDate))
            ->select('siswa_id', 'status', DB::raw('count(*) as total'))
            ->groupBy('siswa_id', 'status')
            ->get()
            ->groupBy('siswa_id');

        $rekapData = $this->formatRekapData($siswas, $absensiCounts);
        $fileName = 'rekap-absensi-'.date('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($siswas, $rekapData) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['NISN', 'Nama Siswa', 'Kelas', 'Hadir', 'Izin', 'Sakit', 'Alfa', 'Total JP', 'Persentase Kehadiran (%)']);

            foreach ($siswas as $siswa) {
                $stat = $rekapData[$siswa->id] ?? [
                    'hadir' => 0,
                    'izin' => 0,
                    'sakit' => 0,
                    'alfa' => 0,
                    'total' => 0,
                    'persentase' => 0,
                ];

                fputcsv($handle, array_map([CsvSanitizer::class, 'cell'], [
                    $siswa->nisn,
                    $siswa->nama,
                    $siswa->kelas?->nama_kelas ?? '-',
                    $stat['hadir'],
                    $stat['izin'],
                    $stat['sakit'],
                    $stat['alfa'],
                    $stat['total'],
                    $stat['persentase'].'%',
                ]));
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }

    public function render()
    {
        $kelases = Kelas::orderBy('nama_kelas')->get();
        $kelasMap = $kelases->keyBy('id');
        $siswas = $this->getBaseSiswaQuery(false)->paginate(15);
        foreach ($siswas->getCollection() as $siswa) {
            $siswa->setRelation('kelas', $kelasMap->get($siswa->getAttribute('kelas_id')));
        }

        $siswaIds = collect($siswas->items())->pluck('id');

        $summaryBase = Absensi::query()
            ->when(! empty($this->selectedKelas), function ($q) {
                $q->whereHas('siswa', fn ($sq) => $sq->where('kelas_id', $this->selectedKelas));
            })
            ->when(! empty($this->search), function ($q) {
                $q->whereHas('siswa', function ($sq) {
                    $sq->where('nama', 'like', '%'.$this->search.'%')
                        ->orWhere('nisn', 'like', '%'.$this->search.'%');
                });
            })
            ->when(! empty($this->startDate), fn ($q) => $q->whereDate('tanggal', '>=', $this->startDate))
            ->when(! empty($this->endDate), fn ($q) => $q->whereDate('tanggal', '<=', $this->endDate))
            ->select(DB::raw('0 as siswa_id'), 'status', DB::raw('count(*) as total'))
            ->groupBy('status');

        if ($siswaIds->isNotEmpty()) {
            $pageQuery = Absensi::whereIn('siswa_id', $siswaIds)
                ->when(! empty($this->startDate), fn ($q) => $q->whereDate('tanggal', '>=', $this->startDate))
                ->when(! empty($this->endDate), fn ($q) => $q->whereDate('tanggal', '<=', $this->endDate))
                ->select('siswa_id', 'status', DB::raw('count(*) as total'))
                ->groupBy('siswa_id', 'status');

            $combined = $pageQuery->unionAll($summaryBase)->get();
        } else {
            $combined = $summaryBase->get();
        }

        $absensiBySiswa = $combined->filter(fn ($row) => (int) $row->siswa_id !== 0)->groupBy('siswa_id');
        $summaryRows = $combined->filter(fn ($row) => (int) $row->siswa_id === 0)->pluck('total', 'status');

        $rekapData = $this->formatRekapData($siswas->items(), $absensiBySiswa);

        $hadirCount = (int) ($summaryRows['hadir'] ?? 0);
        $izinCount = (int) ($summaryRows['izin'] ?? 0);
        $sakitCount = (int) ($summaryRows['sakit'] ?? 0);
        $alfaCount = (int) ($summaryRows['alfa'] ?? 0);
        $totalCount = $hadirCount + $izinCount + $sakitCount + $alfaCount;

        $tingkatHadir = $totalCount > 0 ? number_format(($hadirCount / $totalCount) * 100, 1).'%' : '-';

        $summaryStats = [
            'tingkatHadir' => $tingkatHadir,
            'hadir' => $hadirCount,
            'izin' => $izinCount,
            'sakit' => $sakitCount,
            'alfa' => $alfaCount,
            'total' => $totalCount,
        ];

        $matrixDays = 0;
        $matrixMonthLabel = '';
        $dailyMatrix = [];

        if ($this->viewMode === 'matrix') {
            try {
                $monthAnchor = Carbon::createFromFormat('Y-m', $this->matrixMonth ?: date('Y-m'))?->startOfMonth() ?? now()->startOfMonth();
            } catch (\Throwable) {
                $monthAnchor = now()->startOfMonth();
            }

            $matrixDays = $monthAnchor->daysInMonth;
            $matrixMonthLabel = $monthAnchor->translatedFormat('F Y');
            $mStart = $monthAnchor->toDateString();
            $mEnd = $monthAnchor->copy()->endOfMonth()->toDateString();

            if ($siswaIds->isNotEmpty()) {
                // Single batched indexed query for current page students across the selected month.
                $matrixRows = Absensi::whereIn('siswa_id', $siswaIds)
                    ->whereDate('tanggal', '>=', $mStart)
                    ->whereDate('tanggal', '<=', $mEnd)
                    ->orderBy('tanggal')
                    ->get(['siswa_id', 'tanggal', 'status']);

                $rankStatus = static fn (?string $status): int => match ($status) {
                    'alfa' => 4,
                    'sakit' => 3,
                    'izin' => 2,
                    'hadir' => 1,
                    default => 0,
                };
                foreach ($matrixRows as $row) {
                    $day = (int) Carbon::parse((string) $row->tanggal)->day;
                    $sid = (int) $row->siswa_id;
                    $st = (string) $row->status;
                    $prev = $dailyMatrix[$sid][$day] ?? null;
                    if ($prev === null || $rankStatus($st) >= $rankStatus($prev)) {
                        $dailyMatrix[$sid][$day] = $st;
                    }
                }
            }
        }

        return view('livewire.waka.rekap-absensi', [
            'siswas' => $siswas,
            'rekapData' => $rekapData,
            'kelases' => $kelases,
            'summaryStats' => $summaryStats,
            'matrixDays' => $matrixDays,
            'matrixMonthLabel' => $matrixMonthLabel,
            'dailyMatrix' => $dailyMatrix,
        ])->layout('layouts.app', ['header' => 'Rekapitulasi Absensi']);
    }
}

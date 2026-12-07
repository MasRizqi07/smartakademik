<?php

namespace App\Livewire\Waka;

use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\NilaiFormatif;
use App\Models\PengaturanAkademik;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class RekapNilai extends Component
{
    use WithPagination;

    public $selectedKelas = '';

    public $selectedMapel = '';

    public $selectedJenis = '';

    public $startDate = '';

    public $endDate = '';

    public $search = '';

    public int $kkmDefault = 75;

    public function mount(): void
    {
        abort_unless(auth()->user()?->hasAnyRole(['admin_tu', 'waka_kurikulum']) ?? false, 403);

        $pengaturan = PengaturanAkademik::first(['kkm_default', 'tanggal_mulai', 'tanggal_selesai']);
        $this->kkmDefault = $pengaturan ? (int) $pengaturan->kkm_default : 75;
        $this->startDate = ($pengaturan && $pengaturan->tanggal_mulai) ? Carbon::parse($pengaturan->tanggal_mulai)->toDateString() : '';
        $this->endDate = ($pengaturan && $pengaturan->tanggal_selesai) ? Carbon::parse($pengaturan->tanggal_selesai)->toDateString() : '';
    }

    public function updatingSelectedKelas()
    {
        $this->resetPage();
    }

    public function updatingSelectedMapel()
    {
        $this->resetPage();
    }

    public function updatingSelectedJenis()
    {
        $this->resetPage();
    }

    public function updatingStartDate()
    {
        $this->resetPage();
    }

    public function updatingEndDate()
    {
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $kelases = Kelas::orderBy('nama_kelas')->get();
        $mapels = Mapel::orderBy('nama_mapel')->get();

        $siswaQuery = Siswa::query();

        if (! empty($this->selectedKelas)) {
            $siswaQuery->where('kelas_id', $this->selectedKelas);
        }

        if (! empty($this->search)) {
            $siswaQuery->where(function ($q) {
                $q->where('nama', 'like', '%'.$this->search.'%')
                    ->orWhere('nisn', 'like', '%'.$this->search.'%');
            });
        }

        $siswas = $siswaQuery->orderBy('nama')->paginate(15);
        $kelasMap = $kelases->keyBy('id');
        foreach ($siswas as $s) {
            $s->setRelation('kelas', $kelasMap->get($s->getAttribute('kelas_id')));
        }

        $kkm = $this->kkmDefault;
        $siswaIds = collect($siswas->items())->pluck('id');

        $kpiQuery = NilaiFormatif::query()
            ->when(! empty($this->selectedKelas), function ($q) {
                $q->whereHas('siswa', fn ($sq) => $sq->where('kelas_id', $this->selectedKelas));
            })
            ->when(! empty($this->selectedMapel), fn ($q) => $q->where('mapel_id', $this->selectedMapel))
            ->when(! empty($this->selectedJenis), fn ($q) => $q->where('jenis', $this->selectedJenis))
            ->when(! empty($this->startDate), fn ($q) => $q->whereDate('tanggal', '>=', $this->startDate))
            ->when(! empty($this->endDate), fn ($q) => $q->whereDate('tanggal', '<=', $this->endDate))
            ->select(
                DB::raw('0 as siswa_id'),
                DB::raw("'' as jenis"),
                DB::raw('AVG(nilai) as avg_nilai'),
                DB::raw('COUNT(*) as count_nilai'),
                DB::raw("SUM(CASE WHEN nilai >= {$kkm} THEN 1 ELSE 0 END) as tuntas_count")
            );

        if ($siswaIds->isNotEmpty()) {
            $nilaiQuery = NilaiFormatif::whereIn('siswa_id', $siswaIds)
                ->when(! empty($this->selectedMapel), fn ($q) => $q->where('mapel_id', $this->selectedMapel))
                ->when(! empty($this->selectedJenis), fn ($q) => $q->where('jenis', $this->selectedJenis))
                ->when(! empty($this->startDate), fn ($q) => $q->whereDate('tanggal', '>=', $this->startDate))
                ->when(! empty($this->endDate), fn ($q) => $q->whereDate('tanggal', '<=', $this->endDate))
                ->select(
                    'siswa_id',
                    'jenis',
                    DB::raw('avg(nilai) as avg_nilai'),
                    DB::raw('count(*) as count_nilai'),
                    DB::raw('0 as tuntas_count')
                )
                ->groupBy('siswa_id', 'jenis');

            $combined = $nilaiQuery->toBase()->unionAll($kpiQuery->toBase())->get();
        } else {
            $combined = $kpiQuery->toBase()->get();
        }

        $nilaiByJenis = $combined->filter(fn ($r) => (int) $r->siswa_id !== 0)->groupBy('siswa_id');
        $kpiStats = $combined->first(fn ($r) => (int) $r->siswa_id === 0);

        $kpiTotal = $kpiStats ? (int) $kpiStats->count_nilai : 0;
        $tuntasCount = $kpiStats ? (int) $kpiStats->tuntas_count : 0;
        $remedialCount = max(0, $kpiTotal - $tuntasCount);
        $kpiAvg = ($kpiTotal > 0 && $kpiStats->avg_nilai !== null) ? round((float) $kpiStats->avg_nilai, 1) : null;
        $kpiRataRata = $kpiAvg !== null ? (string) $kpiAvg : '-';
        $kpiKetuntasan = $kpiTotal > 0 ? number_format(($tuntasCount / $kpiTotal) * 100, 1).'%' : '-';
        $kpiRemedial = $kpiTotal > 0 ? number_format(($remedialCount / $kpiTotal) * 100, 1).'%' : '-';
        $kpiAvgSubtext = $kpiAvg !== null ? ($kpiAvg >= $kkm ? "Memenuhi KKM ({$kkm})" : "Di bawah KKM ({$kkm})") : 'Belum ada data';

        $rekapNilai = [];
        foreach ($siswas as $siswa) {
            $records = $nilaiByJenis->get($siswa->id, collect());

            $tugas = $records->firstWhere('jenis', 'tugas');
            $uh = $records->firstWhere('jenis', 'ulangan_harian');
            $pts = $records->firstWhere('jenis', 'pts');
            $pas = $records->firstWhere('jenis', 'pas');

            $tugasAvg = ($tugas && $tugas->count_nilai > 0) ? round((float) $tugas->avg_nilai, 1) : '-';
            $uhAvg = ($uh && $uh->count_nilai > 0) ? round((float) $uh->avg_nilai, 1) : '-';
            $ptsAvg = ($pts && $pts->count_nilai > 0) ? round((float) $pts->avg_nilai, 1) : '-';
            $pasAvg = ($pas && $pas->count_nilai > 0) ? round((float) $pas->avg_nilai, 1) : '-';

            $sumNilai = 0;
            $totalCount = 0;
            foreach ($records as $rec) {
                $sumNilai += ((float) $rec->avg_nilai * (int) $rec->count_nilai);
                $totalCount += (int) $rec->count_nilai;
            }
            $totalRata = $totalCount > 0 ? round($sumNilai / $totalCount, 1) : null;

            $rekapNilai[$siswa->id] = [
                'tugas' => $tugasAvg,
                'uh' => $uhAvg,
                'pts' => $ptsAvg,
                'pas' => $pasAvg,
                'rata_rata' => $totalRata ?? '-',
                'jumlah_nilai' => $totalCount,
            ];
        }

        return view('livewire.waka.rekap-nilai', [
            'siswas' => $siswas,
            'rekapNilai' => $rekapNilai,
            'kelases' => $kelases,
            'mapels' => $mapels,
            'kpiRataRata' => $kpiRataRata,
            'kpiKetuntasan' => $kpiKetuntasan,
            'kpiRemedial' => $kpiRemedial,
            'kpiAvgSubtext' => $kpiAvgSubtext,
            'kpiTotal' => $kpiTotal,
            'kkm' => $kkm,
        ])->layout('layouts.app', ['header' => 'Rekapitulasi Nilai Formatif']);
    }
}

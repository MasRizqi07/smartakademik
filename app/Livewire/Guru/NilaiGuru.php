<?php

namespace App\Livewire\Guru;

use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\NilaiFormatif;
use App\Models\PengaturanAkademik;
use App\Models\Siswa;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class NilaiGuru extends Component
{
    use AuthorizesRequests;

    public $kombinasiKelasMapel = []; // list of unique kelas & mapel pairs for the guru

    public $selectedKombinasi = ''; // Will hold "kelasId_mapelId"

    public $jenis = 'tugas';

    public $tanggal = '';

    public $siswas = [];

    public $nilaiData = []; // [siswa_id => nilai]

    public function mount()
    {
        $this->tanggal = date('Y-m-d');
        $this->loadKombinasi();

        $requestedKombinasi = (string) request()->query('kombinasi', '');
        if ($requestedKombinasi !== '' && array_key_exists($requestedKombinasi, $this->kombinasiKelasMapel)) {
            $this->selectedKombinasi = $requestedKombinasi;
            $this->loadSiswas();
        }
    }

    public function loadKombinasi()
    {
        $guru = Guru::where('user_id', auth()->id())->first();
        if (! $guru) {
            return;
        }

        // Get unique combinations of Kelas and Mapel taught by this Guru, ordered by class & subject
        $jadwals = JadwalPelajaran::query()
            ->join('kelas', 'jadwal_pelajaran.kelas_id', '=', 'kelas.id')
            ->join('mapel', 'jadwal_pelajaran.mapel_id', '=', 'mapel.id')
            ->where('jadwal_pelajaran.guru_id', $guru->id)
            ->orderBy('kelas.nama_kelas')
            ->orderBy('mapel.nama_mapel')
            ->select([
                'jadwal_pelajaran.kelas_id',
                'jadwal_pelajaran.mapel_id',
                'kelas.nama_kelas',
                'mapel.nama_mapel',
            ])
            ->get();

        $kombinasi = [];
        foreach ($jadwals as $j) {
            $kelasIdVal = (int) $j->getAttribute('kelas_id');
            $mapelIdVal = (int) $j->getAttribute('mapel_id');
            $key = $kelasIdVal.'_'.$mapelIdVal;

            if (! isset($kombinasi[$key])) {
                $kombinasi[$key] = [
                    'kelas_id' => $kelasIdVal,
                    'mapel_id' => $mapelIdVal,
                    'kelas_nama' => (string) $j->getAttribute('nama_kelas'),
                    'mapel_nama' => (string) $j->getAttribute('nama_mapel'),
                ];
            }
        }

        $this->kombinasiKelasMapel = $kombinasi;
    }

    public function updatedSelectedKombinasi()
    {
        $this->loadSiswas();
    }

    public function updatedJenis()
    {
        $this->loadSiswas();
    }

    public function updatedTanggal()
    {
        $this->loadSiswas();
    }

    private function resolveAuthorizedJadwal(int $guruId, int $kelasId, int $mapelId): JadwalPelajaran
    {
        $jadwal = JadwalPelajaran::where('guru_id', $guruId)
            ->where('kelas_id', $kelasId)
            ->where('mapel_id', $mapelId)
            ->first()
            ?? JadwalPelajaran::where('kelas_id', $kelasId)
                ->where('mapel_id', $mapelId)
                ->first();

        abort_unless($jadwal instanceof JadwalPelajaran, 404, 'Jadwal tidak ditemukan');
        $this->authorize('create', [NilaiFormatif::class, $jadwal]);

        return $jadwal;
    }

    public function loadSiswas()
    {
        if (! $this->selectedKombinasi || ! $this->tanggal || ! $this->jenis) {
            $this->siswas = [];
            $this->nilaiData = [];

            return;
        }

        $guru = Guru::where('user_id', auth()->id())->first();
        abort_unless($guru !== null, 403);

        [$kelasId, $mapelId] = array_map('intval', explode('_', $this->selectedKombinasi));
        $this->resolveAuthorizedJadwal($guru->id, $kelasId, $mapelId);

        $this->siswas = Siswa::where('kelas_id', $kelasId)->orderBy('nama')->get();

        $existing = NilaiFormatif::where('mapel_id', $mapelId)
            ->where('jenis', $this->jenis)
            ->whereDate('tanggal', $this->tanggal)
            ->whereIn('siswa_id', $this->siswas->pluck('id'))
            ->get()
            ->keyBy('siswa_id');

        $this->nilaiData = [];
        foreach ($this->siswas as $siswa) {
            if ($existing->has($siswa->id)) {
                // Remove trailing zeros for display (e.g. 85.00 -> 85)
                $this->nilaiData[$siswa->id] = (float) $existing[$siswa->id]->nilai;
            } else {
                $this->nilaiData[$siswa->id] = '';
            }
        }
    }

    public function save()
    {
        $guru = Guru::where('user_id', auth()->id())->first();
        abort_unless($guru !== null, 403);

        if (! $this->selectedKombinasi || ! $this->tanggal || ! $this->jenis) {
            return;
        }

        $this->validate([
            'selectedKombinasi' => ['required', 'string', 'regex:/^\d+_\d+$/'],
            'jenis' => ['required', 'in:tugas,ulangan_harian'],
            'tanggal' => ['required', 'date', 'before_or_equal:'.today()->toDateString()],
        ]);

        [$start, $end] = PengaturanAkademik::activeSemesterWindow();
        if (($start && $this->tanggal < $start) || ($end && $this->tanggal > $end)) {
            $this->addError('tanggal', 'Tanggal penilaian berada di luar rentang semester aktif.');

            return;
        }

        [$kelasId, $mapelId] = array_map('intval', explode('_', $this->selectedKombinasi));
        $this->resolveAuthorizedJadwal($guru->id, $kelasId, $mapelId);

        if (empty($this->siswas)) {
            $this->siswas = Siswa::where('kelas_id', $kelasId)->orderBy('nama')->get();
        }

        $scoreRules = [];
        foreach ($this->siswas as $siswa) {
            $nilaiStr = $this->nilaiData[$siswa->id] ?? '';
            if (trim((string) $nilaiStr) !== '') {
                $scoreRules["nilaiData.{$siswa->id}"] = ['numeric', 'min:0', 'max:100'];
            }
        }

        if ($scoreRules !== []) {
            $this->validate($scoreRules);
        }

        foreach ($this->siswas as $siswa) {
            $nilaiStr = $this->nilaiData[$siswa->id] ?? '';
            if (trim((string) $nilaiStr) === '') {
                continue; // Skip empty values
            }

            $nilai = round((float) $nilaiStr, 2);

            NilaiFormatif::updateOrCreate(
                [
                    'siswa_id' => $siswa->id,
                    'mapel_id' => $mapelId,
                    'jenis' => $this->jenis,
                    'tanggal' => $this->tanggal,
                ],
                [
                    'nilai' => $nilai,
                    'guru_id' => $guru->id,
                ]
            );
        }

        session()->flash('message', 'Nilai berhasil disimpan!');
    }

    public function render()
    {
        $setting = PengaturanAkademik::current();
        $kkm = (int) ($setting ? ($setting->kkm_default ?? 75) : 75);
        $filledValues = collect($this->nilaiData)
            ->filter(fn ($val) => trim((string) $val) !== '' && is_numeric($val))
            ->map(fn ($val) => (float) $val);
        $classAverage = $filledValues->isNotEmpty() ? round($filledValues->avg(), 1) : null;
        $passedCount = $filledValues->filter(fn ($val) => $val >= $kkm)->count();
        $activeMeta = $this->kombinasiKelasMapel[$this->selectedKombinasi] ?? null;

        return view('livewire.guru.nilai-guru', [
            'kkm' => $kkm,
            'filledCount' => $filledValues->count(),
            'classAverage' => $classAverage,
            'passedCount' => $passedCount,
            'activeMeta' => $activeMeta,
        ])->layout('layouts.app', ['header' => 'Input Nilai Formatif']);
    }
}

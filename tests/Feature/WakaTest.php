<?php

namespace Tests\Feature;

use App\Livewire\Waka\JadwalManager;
use App\Livewire\Waka\LaporanAkademik;
use App\Livewire\Waka\RekapAbsensi;
use App\Livewire\Waka\RekapNilai;
use App\Models\Absensi;
use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\NilaiFormatif;
use App\Models\Siswa;
use App\Models\User;
use Database\Seeders\RoleAndUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class WakaTest extends TestCase
{
    use RefreshDatabase;

    protected $wakaUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndUserSeeder::class);
        $this->wakaUser = User::where('email', 'waka@smartakademik.test')->first();
    }

    public function test_waka_can_access_jadwal_manager()
    {
        $response = $this->actingAs($this->wakaUser)->get(route('waka.jadwal'));
        $response->assertStatus(200);

        Livewire::actingAs($this->wakaUser)
            ->test(JadwalManager::class)
            ->assertStatus(200);
    }

    public function test_waka_can_access_rekap_absensi()
    {
        $response = $this->actingAs($this->wakaUser)->get(route('waka.rekap-absensi'));
        $response->assertStatus(200);

        Livewire::actingAs($this->wakaUser)
            ->test(RekapAbsensi::class)
            ->assertStatus(200);
    }

    public function test_rekap_absensi_has_constant_queries_with_multiple_students()
    {
        $kelas = Kelas::first();
        for ($i = 1; $i <= 15; $i++) {
            $siswa = Siswa::create([
                'nisn' => '001000'.str_pad($i, 4, '0', STR_PAD_LEFT),
                'nama' => "Siswa Test {$i}",
                'kelas_id' => $kelas->id,
            ]);

            Absensi::create([
                'siswa_id' => $siswa->id,
                'jadwal_id' => 1,
                'tanggal' => date('Y-m-d'),
                'status' => 'hadir',
                'dicatat_oleh' => $this->wakaUser->id,
            ]);
        }

        DB::flushQueryLog();
        DB::enableQueryLog();

        Livewire::actingAs($this->wakaUser)
            ->test(RekapAbsensi::class)
            ->assertStatus(200);

        $queries = DB::getQueryLog();
        // With 15 students, N+1 would execute 15+ queries. The collapsed query runs in <= 5 queries.
        $this->assertLessThanOrEqual(6, count($queries), 'Query count is '.count($queries).', which should be constant.');
    }

    public function test_rekap_nilai_has_constant_queries_with_multiple_students()
    {
        $kelas = Kelas::first();
        $mapel = Mapel::first();
        $guru = Guru::first();

        for ($i = 1; $i <= 15; $i++) {
            $siswa = Siswa::create([
                'nisn' => '002000'.str_pad($i, 4, '0', STR_PAD_LEFT),
                'nama' => "Siswa Nilai {$i}",
                'kelas_id' => $kelas->id,
            ]);

            NilaiFormatif::create([
                'siswa_id' => $siswa->id,
                'guru_id' => $guru->id,
                'mapel_id' => $mapel->id,
                'jenis' => 'tugas',
                'tanggal' => date('Y-m-d'),
                'nilai' => 85,
            ]);
        }

        DB::flushQueryLog();
        DB::enableQueryLog();

        Livewire::actingAs($this->wakaUser)
            ->test(RekapNilai::class)
            ->assertStatus(200);

        $queries = DB::getQueryLog();
        // With 15 students, N+1 would execute 15+ queries. The collapsed queries run in <= 6 queries.
        $this->assertLessThanOrEqual(7, count($queries), 'Query count is '.count($queries).', which should be constant.');
    }

    public function test_waka_can_export_rekap_absensi_csv()
    {
        $kelas = Kelas::first();
        $siswa = Siswa::create([
            'nisn' => '0010009999',
            'nama' => 'Siswa Export Test',
            'kelas_id' => $kelas->id,
        ]);

        // Seed 2 hadir, 1 izin, 1 sakit, 1 alfa with explicit dates
        $statuses = ['hadir', 'hadir', 'izin', 'sakit', 'alfa'];
        foreach ($statuses as $idx => $status) {
            $day = sprintf('%02d', 10 + $idx);
            Absensi::create([
                'siswa_id' => $siswa->id,
                'jadwal_id' => 1,
                'tanggal' => "2026-08-{$day}",
                'status' => $status,
                'dicatat_oleh' => $this->wakaUser->id,
            ]);
        }

        $test = Livewire::actingAs($this->wakaUser)
            ->test(RekapAbsensi::class)
            ->set('search', 'Siswa Export Test')
            ->set('startDate', '2026-08-01')
            ->set('endDate', '2026-08-31')
            ->call('exportCsv');

        $test->assertFileDownloaded();

        $content = base64_decode(data_get($test->effects, 'download.content'));
        $lines = array_values(array_filter(explode("\n", trim($content))));
        $this->assertCount(2, $lines); // Header + exactly 1 filtered student row

        $header = str_getcsv($lines[0]);
        $this->assertEquals(['NISN', 'Nama Siswa', 'Kelas', 'Hadir', 'Izin', 'Sakit', 'Alfa', 'Total JP', 'Persentase Kehadiran (%)'], $header);

        $row = str_getcsv($lines[1]);
        $this->assertEquals('0010009999', $row[0]);
        $this->assertEquals('Siswa Export Test', $row[1]);
        $this->assertEquals('2', $row[3]); // Hadir
        $this->assertEquals('1', $row[4]); // Izin
        $this->assertEquals('1', $row[5]); // Sakit
        $this->assertEquals('1', $row[6]); // Alfa
        $this->assertEquals('5', $row[7]); // Total
        $this->assertEquals('40%', $row[8]); // Persentase (2/5 * 100)
    }

    public function test_rekap_absensi_renders_computed_kpi_and_no_fabricated_literals()
    {
        // 1. Empty database state
        Livewire::actingAs($this->wakaUser)
            ->test(RekapAbsensi::class)
            ->assertSee('-')
            ->assertDontSee('96.8%')
            ->assertDontSee('+1.4% MoM');

        // 2. Seed known rows
        $kelas = Kelas::first();
        $siswa = Siswa::create([
            'nisn' => '0088880001',
            'nama' => 'Siswa Rekap KPI',
            'kelas_id' => $kelas->id,
        ]);

        // 8 hadir, 1 izin, 1 sakit, 0 alfa = 10 total -> 80.0%
        for ($i = 1; $i <= 8; $i++) {
            Absensi::create([
                'siswa_id' => $siswa->id,
                'jadwal_id' => 1,
                'tanggal' => '2026-08-'.sprintf('%02d', $i),
                'status' => 'hadir',
                'dicatat_oleh' => $this->wakaUser->id,
            ]);
        }
        Absensi::create([
            'siswa_id' => $siswa->id,
            'jadwal_id' => 1,
            'tanggal' => '2026-08-09',
            'status' => 'izin',
            'dicatat_oleh' => $this->wakaUser->id,
        ]);
        Absensi::create([
            'siswa_id' => $siswa->id,
            'jadwal_id' => 1,
            'tanggal' => '2026-08-10',
            'status' => 'sakit',
            'dicatat_oleh' => $this->wakaUser->id,
        ]);

        Livewire::actingAs($this->wakaUser)
            ->test(RekapAbsensi::class)
            ->set('startDate', '2026-08-01')
            ->set('endDate', '2026-08-31')
            ->assertSee('80.0%')
            ->assertDontSee('96.8%')
            ->assertDontSee('+1.4% MoM');
    }

    public function test_rekap_nilai_renders_computed_kpi_and_no_fabricated_literals()
    {
        // 1. Empty database state
        Livewire::actingAs($this->wakaUser)
            ->test(RekapNilai::class)
            ->assertSee('-')
            ->assertDontSee('84.8')
            ->assertDontSee('94.2%')
            ->assertDontSee('5.8%')
            ->assertDontSee('Sangat Baik');

        // 2. Seed known rows: 1 student grade 80 (tuntas >= 75), 1 student grade 60 (remedial < 75)
        // Average: 70.0, Tuntas: 50.0%, Remedial: 50.0%
        $kelas = Kelas::first();
        $mapel = Mapel::first();
        $guru = Guru::first();

        $siswa1 = Siswa::create(['nisn' => '0099990001', 'nama' => 'Siswa 1', 'kelas_id' => $kelas->id]);
        $siswa2 = Siswa::create(['nisn' => '0099990002', 'nama' => 'Siswa 2', 'kelas_id' => $kelas->id]);

        NilaiFormatif::create([
            'siswa_id' => $siswa1->id,
            'guru_id' => $guru->id,
            'mapel_id' => $mapel->id,
            'jenis' => 'tugas',
            'tanggal' => date('Y-m-d'),
            'nilai' => 80,
        ]);
        NilaiFormatif::create([
            'siswa_id' => $siswa2->id,
            'guru_id' => $guru->id,
            'mapel_id' => $mapel->id,
            'jenis' => 'tugas',
            'tanggal' => date('Y-m-d'),
            'nilai' => 60,
        ]);

        Livewire::actingAs($this->wakaUser)
            ->test(RekapNilai::class)
            ->assertSee('70')
            ->assertSee('50.0%')
            ->assertDontSee('84.8')
            ->assertDontSee('94.2%')
            ->assertDontSee('5.8%')
            ->assertDontSee('Sangat Baik');
    }

    public function test_rekap_absensi_monthly_matrix_mode_renders_daily_cells(): void
    {
        $kelas = Kelas::first();
        $siswa = Siswa::create([
            'nisn' => '0077770001',
            'nama' => 'Siswa Matriks Bulanan',
            'kelas_id' => $kelas->id,
        ]);

        Absensi::create([
            'siswa_id' => $siswa->id,
            'jadwal_id' => 1,
            'tanggal' => '2026-08-05',
            'status' => 'hadir',
            'dicatat_oleh' => $this->wakaUser->id,
        ]);
        Absensi::create([
            'siswa_id' => $siswa->id,
            'jadwal_id' => 1,
            'tanggal' => '2026-08-12',
            'status' => 'alfa',
            'dicatat_oleh' => $this->wakaUser->id,
        ]);

        Livewire::actingAs($this->wakaUser)
            ->test(RekapAbsensi::class)
            ->set('viewMode', 'matrix')
            ->set('matrixMonth', '2026-08')
            ->assertSet('viewMode', 'matrix')
            ->assertSee('Matriks Kehadiran Harian')
            ->assertSee('Siswa Matriks Bulanan')
            ->assertViewHas('matrixDays', 31)
            ->assertViewHas('dailyMatrix', fn (array $m) => ($m[$siswa->id][5] ?? null) === 'hadir' && ($m[$siswa->id][12] ?? null) === 'alfa');
    }

    public function test_laporan_akademik_renders_weekly_trend_attention_classes_and_subject_breakdown(): void
    {
        $kelas = Kelas::create(['tingkat' => 'XII', 'nama_kelas' => 'XII-Attention']);
        $mapel = Mapel::first();
        $guru = Guru::first();
        $siswa = Siswa::create(['nisn' => '0077770099', 'nama' => 'Siswa Analitik', 'kelas_id' => $kelas->id]);

        Absensi::create([
            'siswa_id' => $siswa->id,
            'jadwal_id' => 1,
            'tanggal' => now()->toDateString(),
            'status' => 'alfa',
            'dicatat_oleh' => $this->wakaUser->id,
        ]);
        NilaiFormatif::create([
            'siswa_id' => $siswa->id,
            'guru_id' => $guru->id,
            'mapel_id' => $mapel->id,
            'jenis' => 'tugas',
            'tanggal' => now()->toDateString(),
            'nilai' => 60,
        ]);

        Livewire::actingAs($this->wakaUser)
            ->test(LaporanAkademik::class)
            ->assertSee('Tren Kehadiran 6 Minggu Terakhir')
            ->assertSee('Perlu Perhatian')
            ->assertSee('XII-Attention')
            ->assertSee($mapel->nama_mapel)
            ->assertViewHas('hasTrendData', true);
    }

    public function test_jadwal_manager_weekly_grid_mode_renders_and_scopes_for_guru(): void
    {
        $guruUser = User::where('email', 'guru@smartakademik.test')->first();
        $otherGuru = Guru::where('user_id', '!=', $guruUser->id)->first();
        $kelas = Kelas::first();
        $mapelForeign = Mapel::create(['kode_mapel' => 'GEO-GRID', 'nama_mapel' => 'Geografi Eksklusif']);

        if ($otherGuru) {
            JadwalPelajaran::create([
                'kelas_id' => $kelas->id,
                'mapel_id' => $mapelForeign->id,
                'guru_id' => $otherGuru->id,
                'hari' => 'Jumat',
                'jam_ke' => 4,
                'waktu_mulai' => '09:30',
                'waktu_selesai' => '11:00',
            ]);
        }

        // Waka sees Grid Mingguan with all classes/subjects
        Livewire::actingAs($this->wakaUser)
            ->test(JadwalManager::class)
            ->set('viewMode', 'grid')
            ->assertSee('Senin')
            ->assertSee('Jam 1');

        // Guru in grid mode only sees own schedules, never another guru's exclusive subject
        Livewire::actingAs($guruUser)
            ->test(JadwalManager::class)
            ->set('viewMode', 'grid')
            ->assertDontSee('Geografi Eksklusif');
    }
}

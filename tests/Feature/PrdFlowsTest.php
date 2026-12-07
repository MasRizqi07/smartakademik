<?php

namespace Tests\Feature;

use App\Livewire\Admin\GuruManager;
use App\Livewire\Admin\KelasManager;
use App\Livewire\Admin\MapelManager;
use App\Livewire\Admin\PengaturanManager;
use App\Livewire\Admin\SiswaManager;
use App\Livewire\Guru\AbsensiGuru;
use App\Livewire\Guru\NilaiGuru;
use App\Livewire\Siswa\SiswaDashboard;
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
use App\Models\PengaturanAkademik;
use App\Models\Siswa;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class PrdFlowsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $waka;

    private User $guruUser;

    private User $guru2User;

    private User $siswaUser;

    private Guru $guru;

    private Guru $guru2;

    private Kelas $kelas;

    private Mapel $mapel;

    private Siswa $siswa;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);

        $this->admin = User::factory()->create(['must_change_password' => false]);
        $this->admin->assignRole('admin_tu');

        $this->waka = User::factory()->create(['must_change_password' => false]);
        $this->waka->assignRole('waka_kurikulum');

        $this->guruUser = User::factory()->create(['must_change_password' => false]);
        $this->guruUser->assignRole('guru');
        $this->guru = Guru::create([
            'user_id' => $this->guruUser->id,
            'nip_nuptk' => '198701012015011001',
            'nama' => 'Guru Satu',
        ]);

        $this->guru2User = User::factory()->create(['must_change_password' => false]);
        $this->guru2User->assignRole('guru');
        $this->guru2 = Guru::create([
            'user_id' => $this->guru2User->id,
            'nip_nuptk' => '198702022015011002',
            'nama' => 'Guru Dua',
        ]);

        $this->kelas = Kelas::create(['nama_kelas' => 'X-A', 'tingkat' => 'X']);
        $this->mapel = Mapel::create(['kode_mapel' => 'MTK', 'nama_mapel' => 'Matematika']);

        $this->siswaUser = User::factory()->create([
            'password' => Hash::make('Password123'),
            'must_change_password' => false,
        ]);
        $this->siswaUser->assignRole('siswa');
        $this->siswa = Siswa::create([
            'user_id' => $this->siswaUser->id,
            'nisn' => '20260001',
            'nama' => 'Siswa PRD',
            'kelas_id' => $this->kelas->id,
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_prd_attendance_is_restricted_to_todays_weekday_on_saturday_and_empty_on_sunday(): void
    {
        $jadwalSenin = JadwalPelajaran::create([
            'hari' => 'Senin',
            'jam_ke' => 1,
            'waktu_mulai' => '07:00',
            'waktu_selesai' => '08:30',
            'kelas_id' => $this->kelas->id,
            'mapel_id' => $this->mapel->id,
            'guru_id' => $this->guru->id,
        ]);

        $mapelSabtu = Mapel::create(['kode_mapel' => 'BIND', 'nama_mapel' => 'Bahasa Indonesia']);
        $jadwalSabtu = JadwalPelajaran::create([
            'hari' => 'Sabtu',
            'jam_ke' => 1,
            'waktu_mulai' => '07:00',
            'waktu_selesai' => '08:30',
            'kelas_id' => $this->kelas->id,
            'mapel_id' => $mapelSabtu->id,
            'guru_id' => $this->guru->id,
        ]);

        // Saturday 2026-12-05 -> only Sabtu jadwal shown and writable; Senin rejected with 422
        Carbon::setTestNow('2026-12-05 08:00:00');

        Livewire::actingAs($this->guruUser)
            ->test(AbsensiGuru::class)
            ->assertCount('jadwals', 1)
            ->assertSet('selectedJadwalId', $jadwalSabtu->id)
            ->set("absensiData.{$this->siswa->id}", 'hadir')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('absensi', [
            'siswa_id' => $this->siswa->id,
            'jadwal_id' => $jadwalSabtu->id,
            'tanggal' => '2026-12-05 00:00:00',
            'status' => 'hadir',
        ]);

        Livewire::actingAs($this->guruUser)
            ->test(AbsensiGuru::class)
            ->set('selectedJadwalId', $jadwalSenin->id)
            ->call('setPresence', $this->siswa->id, 'hadir')
            ->assertStatus(422);

        $this->actingAs($this->guruUser)
            ->get(route('guru.dashboard'))
            ->assertOk()
            ->assertSee('Bahasa Indonesia')
            ->assertDontSee('Matematika');

        // Sunday 2026-12-06 -> empty jadwal list and 422 on attempted write
        Carbon::setTestNow('2026-12-06 08:00:00');

        Livewire::actingAs($this->guruUser)
            ->test(AbsensiGuru::class)
            ->assertCount('jadwals', 0)
            ->assertSet('selectedJadwalId', null);

        Livewire::actingAs($this->guruUser)
            ->test(AbsensiGuru::class)
            ->set('selectedJadwalId', $jadwalSabtu->id)
            ->call('save')
            ->assertStatus(422);

        $this->actingAs($this->guruUser)
            ->get(route('guru.dashboard'))
            ->assertOk()
            ->assertSee('Belum ada jadwal mengajar aktif untuk Anda.');
    }

    public function test_prd_nilai_guru_validates_decimals_rejects_out_of_range_and_scopes_to_own_schedule(): void
    {
        Carbon::setTestNow('2026-12-07 09:00:00');

        // Schedule 1 owned by Guru 1, Schedule 2 (same kelas & mapel!) owned by Guru 2
        JadwalPelajaran::create([
            'hari' => 'Senin',
            'jam_ke' => 1,
            'waktu_mulai' => '07:00',
            'waktu_selesai' => '08:30',
            'kelas_id' => $this->kelas->id,
            'mapel_id' => $this->mapel->id,
            'guru_id' => $this->guru->id,
        ]);

        JadwalPelajaran::create([
            'hari' => 'Selasa',
            'jam_ke' => 1,
            'waktu_mulai' => '07:00',
            'waktu_selesai' => '08:30',
            'kelas_id' => $this->kelas->id,
            'mapel_id' => $this->mapel->id,
            'guru_id' => $this->guru2->id,
        ]);

        $kombinasi = $this->kelas->id.'_'.$this->mapel->id;

        // Guru 2 can access & save even though Guru 1 created the first schedule for same (kelas, mapel)
        Livewire::actingAs($this->guru2User)
            ->test(NilaiGuru::class)
            ->set('selectedKombinasi', $kombinasi)
            ->set('jenis', 'ulangan_harian')
            ->set('tanggal', '2026-12-07')
            ->set("nilaiData.{$this->siswa->id}", 87.5)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('nilai_formatif', [
            'siswa_id' => $this->siswa->id,
            'mapel_id' => $this->mapel->id,
            'guru_id' => $this->guru2->id,
            'jenis' => 'ulangan_harian',
            'nilai' => 87.5,
        ]);

        // Negative score rejected without clamping to 0
        Livewire::actingAs($this->guru2User)
            ->test(NilaiGuru::class)
            ->set('selectedKombinasi', $kombinasi)
            ->set('jenis', 'tugas')
            ->set('tanggal', '2026-12-07')
            ->set("nilaiData.{$this->siswa->id}", -5)
            ->call('save')
            ->assertHasErrors(["nilaiData.{$this->siswa->id}"]);

        // > 100 score rejected without clamping to 100
        Livewire::actingAs($this->guru2User)
            ->test(NilaiGuru::class)
            ->set('selectedKombinasi', $kombinasi)
            ->set('jenis', 'tugas')
            ->set('tanggal', '2026-12-07')
            ->set("nilaiData.{$this->siswa->id}", 150)
            ->call('save')
            ->assertHasErrors(["nilaiData.{$this->siswa->id}"]);

        // Future tanggal rejected
        Livewire::actingAs($this->guru2User)
            ->test(NilaiGuru::class)
            ->set('selectedKombinasi', $kombinasi)
            ->set('jenis', 'tugas')
            ->set('tanggal', '2026-12-08')
            ->set("nilaiData.{$this->siswa->id}", 80)
            ->call('save')
            ->assertHasErrors(['tanggal']);

        $this->assertDatabaseMissing('nilai_formatif', [
            'siswa_id' => $this->siswa->id,
            'jenis' => 'tugas',
        ]);
    }

    public function test_prd_semester_window_filters_reports_and_allows_explicit_historical_query(): void
    {
        Carbon::setTestNow('2026-10-12 08:00:00');

        // PengaturanManager validates tanggal_selesai after tanggal_mulai
        Livewire::actingAs($this->admin)
            ->test(PengaturanManager::class)
            ->set('tanggalMulai', '2026-07-01')
            ->set('tanggalSelesai', '2026-06-30')
            ->call('saveSettings')
            ->assertHasErrors(['tanggalSelesai']);

        Livewire::actingAs($this->admin)
            ->test(PengaturanManager::class)
            ->set('tahunAjaran', '2026/2027')
            ->set('semesterAktif', 'Ganjil')
            ->set('tanggalMulai', '2026-07-01')
            ->set('tanggalSelesai', '2026-12-31')
            ->call('saveSettings')
            ->assertHasNoErrors();

        $jadwal = JadwalPelajaran::create([
            'hari' => 'Senin',
            'jam_ke' => 1,
            'waktu_mulai' => '07:00',
            'waktu_selesai' => '08:30',
            'kelas_id' => $this->kelas->id,
            'mapel_id' => $this->mapel->id,
            'guru_id' => $this->guru->id,
        ]);

        // Historical record (previous semester: 2026-02-10)
        Absensi::create([
            'siswa_id' => $this->siswa->id,
            'jadwal_id' => $jadwal->id,
            'tanggal' => '2026-02-10',
            'status' => 'alfa',
            'dicatat_oleh' => $this->guruUser->id,
        ]);
        NilaiFormatif::create([
            'siswa_id' => $this->siswa->id,
            'guru_id' => $this->guru->id,
            'mapel_id' => $this->mapel->id,
            'jenis' => 'ulangan_harian',
            'tanggal' => '2026-02-10',
            'nilai' => 60,
        ]);

        // Active semester record (2026-10-12)
        Absensi::create([
            'siswa_id' => $this->siswa->id,
            'jadwal_id' => $jadwal->id,
            'tanggal' => '2026-10-12',
            'status' => 'hadir',
            'dicatat_oleh' => $this->guruUser->id,
        ]);
        NilaiFormatif::create([
            'siswa_id' => $this->siswa->id,
            'guru_id' => $this->guru->id,
            'mapel_id' => $this->mapel->id,
            'jenis' => 'ulangan_harian',
            'tanggal' => '2026-10-12',
            'nilai' => 90,
        ]);

        // Default RekapAbsensi sees only active semester (100% hadir, 1/1)
        $rekapAbs = Livewire::actingAs($this->waka)->test(RekapAbsensi::class);
        $this->assertSame('100.0%', $rekapAbs->viewData('summaryStats')['tingkatHadir']);
        $this->assertSame(1, $rekapAbs->viewData('summaryStats')['total']);

        // Overriding startDate/endDate includes historical semester record (50.0% hadir, 2/2)
        $rekapAbsHistory = Livewire::actingAs($this->waka)
            ->test(RekapAbsensi::class)
            ->set('startDate', '2026-01-01')
            ->set('endDate', '2026-12-31');
        $this->assertSame('50.0%', $rekapAbsHistory->viewData('summaryStats')['tingkatHadir']);
        $this->assertSame(2, $rekapAbsHistory->viewData('summaryStats')['total']);

        // RekapNilai sees only active semester UH (90) and maps 'ulangan_harian' properly
        $rekapNilai = Livewire::actingAs($this->waka)->test(RekapNilai::class);
        $this->assertSame(90.0, $rekapNilai->viewData('rekapNilai')[$this->siswa->id]['uh']);
        $this->assertSame('90', $rekapNilai->viewData('kpiRataRata'));

        // Explicit prior-semester filter shows 60
        $rekapNilaiHistory = Livewire::actingAs($this->waka)
            ->test(RekapNilai::class)
            ->set('startDate', '2026-02-01')
            ->set('endDate', '2026-02-28');
        $this->assertSame(60.0, $rekapNilaiHistory->viewData('rekapNilai')[$this->siswa->id]['uh']);

        // LaporanAkademik & SiswaDashboard & Dashboards honor active semester window
        $laporan = Livewire::actingAs($this->waka)->test(LaporanAkademik::class);
        $this->assertSame(100.0, $laporan->viewData('overallAttendanceRate'));
        $this->assertSame(90.0, $laporan->viewData('overallAvgGrade'));

        Livewire::actingAs($this->siswaUser)
            ->test(SiswaDashboard::class)
            ->assertViewHas('attendanceRate', '100.0%')
            ->assertViewHas('avgGrade', '90');

        Livewire::actingAs($this->siswaUser)
            ->test(SiswaDashboard::class)
            ->set('startDate', '')
            ->set('endDate', '')
            ->assertViewHas('attendanceRate', '50.0%')
            ->assertViewHas('avgGrade', '75');

        $this->actingAs($this->admin)->get(route('admin.dashboard'))->assertSee('100.0%');
        $this->actingAs($this->waka)->get(route('waka.dashboard'))
            ->assertOk();

        // NilaiGuru rejects dates outside active semester window
        Livewire::actingAs($this->guruUser)
            ->test(NilaiGuru::class)
            ->set('selectedKombinasi', $this->kelas->id.'_'.$this->mapel->id)
            ->set('jenis', 'tugas')
            ->set('tanggal', '2026-02-10')
            ->set("nilaiData.{$this->siswa->id}", 80)
            ->call('save')
            ->assertHasErrors(['tanggal']);

        // Clean up date window from singleton settings not needed (RefreshDatabase resets per test)
        $this->assertNotNull(PengaturanAkademik::first());
    }

    public function test_prd_end_to_end_flows_and_performance_indexes_exist(): void
    {
        Carbon::setTestNow('2026-10-12 08:00:00'); // Monday

        // Admin creates master data (Kelas, Mapel, Guru, Siswa)
        Livewire::actingAs($this->admin)->test(KelasManager::class)
            ->set('nama_kelas', 'XI-IPA')
            ->set('tingkat', 'XI')
            ->call('store')
            ->assertHasNoErrors();
        Livewire::actingAs($this->admin)->test(MapelManager::class)
            ->set('kode_mapel', 'BIO')
            ->set('nama_mapel', 'Biologi')
            ->call('store')
            ->assertHasNoErrors();
        Livewire::actingAs($this->admin)->test(GuruManager::class)
            ->set('nip_nuptk', '198812122019011005')
            ->set('nama', 'Guru End To End')
            ->call('store')
            ->assertHasNoErrors();

        $newKelas = Kelas::where('nama_kelas', 'XI-IPA')->firstOrFail();
        $newMapel = Mapel::where('kode_mapel', 'BIO')->firstOrFail();
        $newGuru = Guru::where('nip_nuptk', '198812122019011005')->firstOrFail();

        Livewire::actingAs($this->admin)->test(SiswaManager::class)
            ->set('nisn', '3030404050')
            ->set('nama', 'Siswa End To End')
            ->set('kelas_id', $newKelas->id)
            ->call('store')
            ->assertHasNoErrors();

        // Waka schedules lesson & detects slot clash
        Livewire::actingAs($this->waka)->test(JadwalManager::class)
            ->set('hari', 'Senin')
            ->set('jam_ke', 2)
            ->set('waktu_mulai', '08:30')
            ->set('waktu_selesai', '10:00')
            ->set('kelas_id', $newKelas->id)
            ->set('mapel_id', $newMapel->id)
            ->set('guru_id', $newGuru->id)
            ->call('store')
            ->assertHasNoErrors();

        Livewire::actingAs($this->waka)->test(JadwalManager::class)
            ->set('hari', 'Senin')
            ->set('jam_ke', 2)
            ->set('waktu_mulai', '08:30')
            ->set('waktu_selesai', '10:00')
            ->set('kelas_id', $this->kelas->id)
            ->set('mapel_id', $this->mapel->id)
            ->set('guru_id', $newGuru->id)
            ->call('store')
            ->assertHasErrors(['guru_id']);

        // Verify V3 performance indexes exist in schema
        $absIndexes = collect(Schema::getIndexes('absensi'))->pluck('name')->all();
        $nilaiIndexes = collect(Schema::getIndexes('nilai_formatif'))->pluck('name')->all();
        $siswaIndexes = collect(Schema::getIndexes('siswa'))->pluck('name')->all();

        $this->assertContains('absensi_jadwal_tanggal_idx', $absIndexes);
        $this->assertContains('nilai_siswa_mapel_tanggal_idx', $nilaiIndexes);
        $this->assertContains('siswa_kelas_idx', $siswaIndexes);
    }
}

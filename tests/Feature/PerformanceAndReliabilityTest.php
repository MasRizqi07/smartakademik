<?php

namespace Tests\Feature;

use App\Livewire\Admin\EventUjianManager;
use App\Livewire\Admin\GuruManager;
use App\Livewire\Admin\KelasManager;
use App\Livewire\Admin\MapelManager;
use App\Livewire\Admin\SiswaManager;
use App\Livewire\Admin\UserRoleManager;
use App\Livewire\Waka\JadwalManager;
use App\Livewire\Waka\LaporanAkademik;
use App\Livewire\Waka\RekapAbsensi;
use App\Livewire\Waka\RekapNilai;
use App\Models\Absensi;
use App\Models\EventUjian;
use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\NilaiFormatif;
use App\Models\Siswa;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\LazyLoadingViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class PerformanceAndReliabilityTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $waka;

    private User $guruUser;

    private Guru $guru;

    private User $siswaUser;

    private Kelas $kelas;

    private Mapel $mapel;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin_tu');

        $this->waka = User::factory()->create();
        $this->waka->assignRole('waka_kurikulum');

        $this->guruUser = User::factory()->create();
        $this->guruUser->assignRole('guru');
        $this->guru = Guru::create([
            'user_id' => $this->guruUser->id,
            'nama' => 'Guru Uji V5',
            'nip_nuptk' => '198801012015011001',
        ]);

        $this->kelas = Kelas::create(['tingkat' => 'X', 'nama_kelas' => 'X-V5', 'wali_kelas_id' => $this->guru->id]);
        $this->mapel = Mapel::create(['kode_mapel' => 'MTK5', 'nama_mapel' => 'Matematika V5']);

        $this->siswaUser = User::factory()->create();
        $this->siswaUser->assignRole('siswa');
        Siswa::create([
            'user_id' => $this->siswaUser->id,
            'kelas_id' => $this->kelas->id,
            'nisn' => '0055005500',
            'nama' => 'Siswa Uji V5',
        ]);
    }

    public function test_dashboard_redirect_controller_routes_each_role_and_handles_no_role(): void
    {
        $this->actingAs($this->admin)->get(route('dashboard'))->assertRedirect(route('admin.dashboard'));
        $this->actingAs($this->waka)->get(route('dashboard'))->assertRedirect(route('waka.dashboard'));
        $this->actingAs($this->guruUser)->get(route('dashboard'))->assertRedirect(route('guru.dashboard'));
        $this->actingAs($this->siswaUser)->get(route('dashboard'))->assertRedirect(route('siswa.dashboard'));

        $unroled = User::factory()->create();
        $this->actingAs($unroled)->get(route('dashboard'))->assertOk();
    }

    public function test_dashboards_execute_within_strict_query_budgets(): void
    {
        foreach ([
            [$this->admin, 'admin.dashboard', 25],
            [$this->waka, 'waka.dashboard', 20],
            [$this->guruUser, 'guru.dashboard', 20],
            [$this->siswaUser, 'siswa.dashboard', 20],
        ] as [$user, $routeName, $budget]) {
            DB::flushQueryLog();
            DB::enableQueryLog();

            $this->actingAs($user)->get(route($routeName))->assertOk();

            $count = count(DB::getQueryLog());
            DB::disableQueryLog();

            $this->assertLessThanOrEqual($budget, $count, "{$routeName} ran {$count} queries (budget {$budget}).");
        }
    }

    public function test_managers_and_reports_have_constant_query_counts_as_data_scales(): void
    {
        $jadwal = JadwalPelajaran::create([
            'kelas_id' => $this->kelas->id,
            'mapel_id' => $this->mapel->id,
            'guru_id' => $this->guru->id,
            'hari' => 'Senin',
            'jam_ke' => 1,
            'waktu_mulai' => '07:00',
            'waktu_selesai' => '07:45',
        ]);

        // Measure with small dataset, then add 25 more siswa/attendance/grades/events and compare
        $measure = function (callable $fn): int {
            DB::flushQueryLog();
            DB::enableQueryLog();
            $fn();
            $c = count(DB::getQueryLog());
            DB::disableQueryLog();

            return $c;
        };

        EventUjian::create([
            'nama' => 'Ujian Baseline',
            'jenis' => 'PTS Ganjil',
            'tanggal' => now()->toDateString(),
            'waktu' => '07:30 - 09:00',
            'ruangan' => 'Ruang Baseline',
            'pengawas_nama' => $this->guru->nama,
            'status' => 'Terjadwal',
        ]);

        // Warm once so container-scoped PengaturanAkademik & Spatie role caches are primed identically for small and large runs
        Livewire::actingAs($this->admin)->test(SiswaManager::class);
        Livewire::actingAs($this->waka)->test(LaporanAkademik::class);
        Livewire::actingAs($this->admin)->test(EventUjianManager::class);

        $smallSiswaQ = $measure(fn () => Livewire::actingAs($this->admin)->test(SiswaManager::class));
        $smallLaporanQ = $measure(fn () => Livewire::actingAs($this->waka)->test(LaporanAkademik::class));
        $smallEventQ = $measure(fn () => Livewire::actingAs($this->admin)->test(EventUjianManager::class));

        for ($i = 1; $i <= 25; $i++) {
            $s = Siswa::create([
                'kelas_id' => $this->kelas->id,
                'nisn' => sprintf('9900%06d', $i),
                'nama' => "Siswa Skala {$i}",
            ]);
            Absensi::create([
                'siswa_id' => $s->id,
                'jadwal_id' => $jadwal->id,
                'tanggal' => now()->toDateString(),
                'status' => 'hadir',
                'dicatat_oleh' => $this->guruUser->id,
            ]);
            NilaiFormatif::create([
                'siswa_id' => $s->id,
                'mapel_id' => $this->mapel->id,
                'guru_id' => $this->guru->id,
                'jenis' => 'tugas',
                'nilai' => 80 + ($i % 20),
                'tanggal' => now()->toDateString(),
            ]);
            EventUjian::create([
                'nama' => "Ujian Skala {$i}",
                'jenis' => 'PTS Ganjil',
                'tanggal' => now()->addDays($i)->toDateString(),
                'waktu' => '07:30 - 09:00',
                'ruangan' => 'Ruang '.$i,
                'pengawas_nama' => $this->guru->nama,
                'status' => 'Terjadwal',
            ]);
        }

        $largeSiswaQ = $measure(fn () => Livewire::actingAs($this->admin)->test(SiswaManager::class));
        $largeLaporanQ = $measure(fn () => Livewire::actingAs($this->waka)->test(LaporanAkademik::class));
        $largeEventQ = $measure(fn () => Livewire::actingAs($this->admin)->test(EventUjianManager::class));

        $this->assertEquals($smallSiswaQ, $largeSiswaQ, 'SiswaManager should maintain constant query count via pagination & eager loading.');
        $this->assertEquals($smallLaporanQ, $largeLaporanQ, 'LaporanAkademik should aggregate per class in constant queries.');
        $this->assertEquals($smallEventQ, $largeEventQ, 'EventUjianManager should maintain constant query count via pagination.');
    }

    public function test_all_listing_components_paginate_large_datasets(): void
    {
        for ($i = 1; $i <= 16; $i++) {
            $u = User::factory()->create(['name' => sprintf('User Paginate %02d', $i)]);
            $g = Guru::create(['user_id' => $u->id, 'nama' => sprintf('Guru Paginate %02d', $i), 'nip_nuptk' => sprintf('1999%014d', $i)]);
            $k = Kelas::create(['tingkat' => 'XI', 'nama_kelas' => sprintf('XI-P%02d', $i)]);
            $m = Mapel::create(['kode_mapel' => sprintf('MP%02d', $i), 'nama_mapel' => sprintf('Mapel Paginate %02d', $i)]);
            Siswa::create(['kelas_id' => $k->id, 'nisn' => sprintf('8888%06d', $i), 'nama' => sprintf('Siswa Paginate %02d', $i)]);
            JadwalPelajaran::create([
                'kelas_id' => $k->id,
                'mapel_id' => $m->id,
                'guru_id' => $g->id,
                'hari' => 'Selasa',
                'jam_ke' => ($i % 8) + 1,
                'waktu_mulai' => '08:00',
                'waktu_selesai' => '08:45',
            ]);
            EventUjian::create([
                'nama' => sprintf('Event Paginate %02d', $i),
                'jenis' => 'PTS Ganjil',
                'tanggal' => now()->addDays($i)->toDateString(),
                'waktu' => '07:30 - 09:00',
                'ruangan' => 'Ruang 01',
                'pengawas_nama' => $g->nama,
                'status' => 'Terjadwal',
            ]);
        }

        // First page of 10 or 15 items hides item #16 (sorted ASC by nama/kode/hari)
        Livewire::actingAs($this->admin)->test(SiswaManager::class)->assertDontSee('Siswa Paginate 16');
        Livewire::actingAs($this->admin)->test(GuruManager::class)->assertDontSee('Guru Paginate 16');
        Livewire::actingAs($this->admin)->test(KelasManager::class)->assertDontSee('XI-P16');
        Livewire::actingAs($this->admin)->test(MapelManager::class)->assertDontSee('Mapel Paginate 16');
        Livewire::actingAs($this->admin)->test(EventUjianManager::class)->assertDontSee('Event Paginate 16');
        Livewire::actingAs($this->admin)->test(UserRoleManager::class)->assertSee('User Paginate');
        Livewire::actingAs($this->waka)->test(JadwalManager::class)->assertViewHas('jadwals', fn ($p) => $p->total() >= 16 && $p->count() === 10);
        Livewire::actingAs($this->waka)->test(RekapAbsensi::class)->assertDontSee('Siswa Paginate 16');
        Livewire::actingAs($this->waka)->test(RekapNilai::class)->assertDontSee('Siswa Paginate 16');
    }

    public function test_prevent_lazy_loading_guard_is_enabled_outside_production(): void
    {
        $this->assertTrue(Model::preventsLazyLoading());

        Siswa::create([
            'kelas_id' => $this->kelas->id,
            'nisn' => '0055005501',
            'nama' => 'Siswa Uji Lazy 2',
        ]);

        // Hydrate a multi-row collection without eager-loading `kelas`
        $siswa = Siswa::all()->firstOrFail();

        $this->expectException(LazyLoadingViolationException::class);
        $siswa->kelas->nama_kelas;
    }
}

<?php

namespace Tests\Feature;

use App\Livewire\Admin\EventUjianManager;
use App\Livewire\Admin\GuruManager;
use App\Livewire\Admin\ImportExcel;
use App\Livewire\Admin\KelasManager;
use App\Livewire\Admin\MapelManager;
use App\Livewire\Admin\PengaturanManager;
use App\Livewire\Admin\SiswaManager;
use App\Livewire\Admin\UserRoleManager;
use App\Livewire\Guru\ProfilGuru;
use App\Livewire\Waka\JadwalManager;
use App\Livewire\Waka\LaporanAkademik;
use App\Livewire\Waka\RekapAbsensi;
use App\Models\EventUjian;
use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\PengaturanAkademik;
use App\Models\Siswa;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Livewire\Volt\Volt;
use Tests\TestCase;

class AccessMatrixTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $waka;

    private User $guruUser;

    private User $siswaUser;

    private Guru $guru;

    private Siswa $siswa;

    private Kelas $kelas;

    private Mapel $mapel;

    private JadwalPelajaran $jadwal;

    private EventUjian $eventUjian;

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

        $this->siswaUser = User::factory()->create(['must_change_password' => false]);
        $this->siswaUser->assignRole('siswa');

        $this->guru = Guru::create([
            'user_id' => $this->guruUser->id,
            'nip_nuptk' => '198801012015011001',
            'nama' => 'Guru Uji',
        ]);

        $this->kelas = Kelas::create([
            'nama_kelas' => 'X-A',
            'tingkat' => 'X',
            'wali_kelas_id' => $this->guru->id,
        ]);

        $this->mapel = Mapel::create([
            'kode_mapel' => 'MTK',
            'nama_mapel' => 'Matematika',
        ]);

        $this->siswa = Siswa::create([
            'user_id' => $this->siswaUser->id,
            'nisn' => '1234567890',
            'nama' => 'Siswa Uji',
            'kelas_id' => $this->kelas->id,
        ]);

        $this->jadwal = JadwalPelajaran::create([
            'hari' => 'Senin',
            'jam_ke' => 1,
            'waktu_mulai' => '07:00',
            'waktu_selesai' => '08:30',
            'kelas_id' => $this->kelas->id,
            'mapel_id' => $this->mapel->id,
            'guru_id' => $this->guru->id,
        ]);

        $this->eventUjian = EventUjian::create([
            'nama' => 'PTS Uji',
            'jenis' => 'PTS Ganjil',
            'tanggal' => date('Y-m-d'),
            'waktu' => '07:30 - 09:30',
            'ruangan' => 'Ruang 01',
            'pengawas_nama' => 'Guru Uji',
            'status' => 'Terjadwal',
        ]);
    }

    public function test_route_access_matrix_enforced_across_all_roles_and_guests(): void
    {
        $routesByAllowedRoles = [
            'admin.dashboard' => ['admin_tu'],
            'admin.users' => ['admin_tu'],
            'admin.siswa' => ['admin_tu'],
            'admin.guru' => ['admin_tu'],
            'admin.kelas' => ['admin_tu'],
            'admin.mapel' => ['admin_tu'],
            'admin.jadwal' => ['admin_tu'],
            'admin.import' => ['admin_tu'],
            'admin.pengaturan' => ['admin_tu'],
            'admin.laporan' => ['admin_tu'],
            'admin.event-ujian' => ['admin_tu'],
            'waka.dashboard' => ['waka_kurikulum'],
            'waka.jadwal' => ['waka_kurikulum'],
            'waka.rekap-absensi' => ['waka_kurikulum'],
            'waka.rekap-nilai' => ['waka_kurikulum'],
            'waka.laporan' => ['waka_kurikulum'],
            'waka.event-ujian' => ['waka_kurikulum'],
            'guru.dashboard' => ['guru'],
            'guru.absensi' => ['guru'],
            'guru.nilai' => ['guru'],
            'guru.jadwal' => ['guru'],
            'guru.profil' => ['guru'],
            'siswa.dashboard' => ['siswa'],
        ];

        $users = [
            'admin_tu' => $this->admin,
            'waka_kurikulum' => $this->waka,
            'guru' => $this->guruUser,
            'siswa' => $this->siswaUser,
        ];

        foreach ($routesByAllowedRoles as $routeName => $allowedRoles) {
            // Guest must redirect to login
            Auth::logout();
            $this->get(route($routeName))->assertRedirect(route('login'));

            foreach ($users as $roleName => $user) {
                $response = $this->actingAs($user)->get(route($routeName));
                if (in_array($roleName, $allowedRoles, true)) {
                    $response->assertOk();
                } else {
                    $response->assertForbidden();
                }
            }
        }
    }

    public function test_admin_only_livewire_mutations_deny_non_admins_with_403_and_unchanged_db(): void
    {
        $nonAdmins = [$this->waka, $this->guruUser, $this->siswaUser];

        foreach ($nonAdmins as $actor) {
            // UserRoleManager
            $userCountBefore = User::count();
            Livewire::actingAs($actor)
                ->test(UserRoleManager::class)
                ->call('openCreateModal')
                ->assertForbidden();
            Livewire::actingAs($actor)
                ->test(UserRoleManager::class)
                ->set('name', 'Attacker')
                ->set('email', 'attacker@example.com')
                ->set('password', 'Password123')
                ->set('role', 'admin_tu')
                ->call('save')
                ->assertForbidden();
            Livewire::actingAs($actor)
                ->test(UserRoleManager::class)
                ->call('deleteUser', $this->siswaUser->id)
                ->assertForbidden();
            $this->assertSame($userCountBefore, User::count());

            // SiswaManager
            $siswaCountBefore = Siswa::count();
            Livewire::actingAs($actor)
                ->test(SiswaManager::class)
                ->set('nisn', '9999999999')
                ->set('nama', 'Unauthorized')
                ->set('kelas_id', $this->kelas->id)
                ->call('store')
                ->assertForbidden();
            Livewire::actingAs($actor)
                ->test(SiswaManager::class)
                ->call('delete', $this->siswa->id)
                ->assertForbidden();
            $this->assertSame($siswaCountBefore, Siswa::count());

            // GuruManager
            $guruCountBefore = Guru::count();
            Livewire::actingAs($actor)
                ->test(GuruManager::class)
                ->set('nip_nuptk', '999999999999')
                ->set('nama', 'Unauthorized Guru')
                ->call('store')
                ->assertForbidden();
            Livewire::actingAs($actor)
                ->test(GuruManager::class)
                ->call('delete', $this->guru->id)
                ->assertForbidden();
            $this->assertSame($guruCountBefore, Guru::count());

            // KelasManager
            $kelasCountBefore = Kelas::count();
            Livewire::actingAs($actor)
                ->test(KelasManager::class)
                ->set('nama_kelas', 'XII-Z')
                ->set('tingkat', 'XII')
                ->call('store')
                ->assertForbidden();
            Livewire::actingAs($actor)
                ->test(KelasManager::class)
                ->call('delete', $this->kelas->id)
                ->assertForbidden();
            $this->assertSame($kelasCountBefore, Kelas::count());

            // MapelManager
            $mapelCountBefore = Mapel::count();
            Livewire::actingAs($actor)
                ->test(MapelManager::class)
                ->set('kode_mapel', 'BAD')
                ->set('nama_mapel', 'Unauthorized Mapel')
                ->call('store')
                ->assertForbidden();
            Livewire::actingAs($actor)
                ->test(MapelManager::class)
                ->call('delete', $this->mapel->id)
                ->assertForbidden();
            $this->assertSame($mapelCountBefore, Mapel::count());

            // PengaturanManager & ImportExcel guard on mount
            $pengaturanBefore = PengaturanAkademik::first()?->toArray();
            $pengaturanCountBefore = PengaturanAkademik::count();
            Livewire::actingAs($actor)
                ->test(PengaturanManager::class)
                ->assertForbidden();
            $this->assertSame($pengaturanCountBefore, PengaturanAkademik::count());
            $this->assertSame($pengaturanBefore, PengaturanAkademik::first()?->toArray());

            Livewire::actingAs($actor)
                ->test(ImportExcel::class)
                ->assertForbidden();
        }
    }

    public function test_waka_and_admin_mutations_deny_guru_and_siswa_and_allow_authorized_roles(): void
    {
        foreach ([$this->guruUser, $this->siswaUser] as $actor) {
            $eventCountBefore = EventUjian::count();
            Livewire::actingAs($actor)
                ->test(EventUjianManager::class)
                ->set('namaUjian', 'Unauthorized Event')
                ->set('tanggalUjian', date('Y-m-d'))
                ->call('saveEvent')
                ->assertForbidden();
            Livewire::actingAs($actor)
                ->test(EventUjianManager::class)
                ->call('deleteEvent', $this->eventUjian->id)
                ->assertForbidden();
            $this->assertSame($eventCountBefore, EventUjian::count());

            $jadwalCountBefore = JadwalPelajaran::count();
            Livewire::actingAs($actor)
                ->test(JadwalManager::class)
                ->call('create')
                ->assertForbidden();
            Livewire::actingAs($actor)
                ->test(JadwalManager::class)
                ->set('hari', 'Selasa')
                ->set('jam_ke', 2)
                ->set('waktu_mulai', '08:30')
                ->set('waktu_selesai', '10:00')
                ->set('kelas_id', $this->kelas->id)
                ->set('mapel_id', $this->mapel->id)
                ->set('guru_id', $this->guru->id)
                ->call('store')
                ->assertForbidden();
            Livewire::actingAs($actor)
                ->test(JadwalManager::class)
                ->call('delete', $this->jadwal->id)
                ->assertForbidden();
            $this->assertSame($jadwalCountBefore, JadwalPelajaran::count());

            Livewire::actingAs($actor)
                ->test(RekapAbsensi::class)
                ->assertForbidden();
            Livewire::actingAs($actor)
                ->test(LaporanAkademik::class)
                ->assertForbidden();
        }
    }

    public function test_profil_guru_denies_non_guru_and_does_not_leak_other_guru_when_record_missing(): void
    {
        foreach ([$this->admin, $this->waka, $this->siswaUser] as $actor) {
            Livewire::actingAs($actor)
                ->test(ProfilGuru::class)
                ->assertForbidden();
        }

        $orphanGuruUser = User::factory()->create([
            'name' => 'Guru Tanpa Profil',
            'password' => Hash::make('Password123'),
            'must_change_password' => false,
        ]);
        $orphanGuruUser->assignRole('guru');

        Livewire::actingAs($orphanGuruUser)
            ->test(ProfilGuru::class)
            ->assertOk()
            ->assertSet('guru', null)
            ->assertSet('nip', '')
            ->assertSet('nama', 'Guru Tanpa Profil')
            ->assertDontSee('198801012015011001')
            ->assertDontSee('198501012010011001');
    }

    public function test_switch_role_blocked_in_production_environment(): void
    {
        app()->detectEnvironment(fn () => 'production');

        $this->actingAs($this->siswaUser);

        Volt::test('layout.navigation')
            ->assertDontSee('Uji Coba Peran:')
            ->call('switchRole', 'admin')
            ->assertForbidden();

        $this->assertSame($this->siswaUser->id, auth()->id());
    }
}

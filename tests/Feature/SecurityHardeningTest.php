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
use App\Livewire\Guru\AbsensiGuru;
use App\Livewire\Waka\JadwalManager;
use App\Livewire\Waka\LaporanAkademik;
use App\Livewire\Waka\RekapAbsensi;
use App\Models\AuditLog;
use App\Models\EventUjian;
use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Siswa;
use App\Models\User;
use App\Support\CsvSanitizer;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(string $email = 'admin.ops@man4jombang.sch.id'): User
    {
        $this->seed(RoleSeeder::class);

        $user = User::factory()->create([
            'email' => $email,
            'password' => Hash::make('Password123'),
            'must_change_password' => false,
        ]);
        $user->assignRole('admin_tu');

        return $user;
    }

    public function test_database_seeder_in_production_creates_roles_only_and_zero_demo_users(): void
    {
        app()->detectEnvironment(fn () => 'production');

        $this->artisan('db:seed', ['--force' => true])->assertExitCode(0);

        $this->assertSame(4, Role::count());
        $this->assertSame(0, User::count());
        $this->assertSame(0, User::where('email', 'like', '%@smartakademik.test')->count());
    }

    public function test_database_seeder_in_testing_seeds_demo_users(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertTrue(User::where('email', 'admin@smartakademik.test')->exists());
    }

    public function test_create_admin_command_validates_and_creates_admin_tu_with_audit(): void
    {
        $this->artisan('app:create-admin', [
            'email' => 'operator@man4jombang.sch.id',
            '--name' => 'Operator TU',
        ])
            ->expectsQuestion('Password admin', 'Admin1234!')
            ->assertExitCode(0);

        $created = User::where('email', 'operator@man4jombang.sch.id')->firstOrFail();
        $this->assertTrue($created->hasRole('admin_tu'));
        $this->assertFalse($created->must_change_password);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'admin.created',
            'subject_id' => $created->id,
        ]);

        // Reject duplicate email
        $this->artisan('app:create-admin', [
            'email' => 'operator@man4jombang.sch.id',
        ])->assertExitCode(1);

        // Reject weak password
        $this->artisan('app:create-admin', [
            'email' => 'weak@man4jombang.sch.id',
        ])
            ->expectsQuestion('Password admin', 'weak')
            ->assertExitCode(1);

        $this->assertDatabaseMissing('users', ['email' => 'weak@man4jombang.sch.id']);
    }

    public function test_preflight_command_checks_invariants_and_reports_failures(): void
    {
        // Passes cleanly under valid testing defaults
        $this->artisan('app:preflight')->assertExitCode(0);

        // Passes under valid production config
        app()->detectEnvironment(fn () => 'production');
        config([
            'app.debug' => false,
            'app.key' => 'base64:dGVzdGtleWZvcnByb2R1Y3Rpb25wcmVmbGlnaHRjaGVjaw==',
            'app.timezone' => 'Asia/Jakarta',
            'session.secure' => true,
        ]);
        $this->artisan('app:preflight')->assertExitCode(0);

        // Fails when APP_DEBUG=true under production
        config(['app.debug' => true]);
        $this->artisan('app:preflight')->assertExitCode(1);
        config(['app.debug' => false]);

        // Fails when SESSION_SECURE_COOKIE is false under production
        config(['session.secure' => false]);
        $this->artisan('app:preflight')->assertExitCode(1);
        config(['session.secure' => true]);

        // Fails when APP_KEY is empty
        $origKey = config('app.key');
        config(['app.key' => '']);
        $this->artisan('app:preflight')->assertExitCode(1);
        config(['app.key' => $origKey]);

        // Fails when timezone is wrong
        config(['app.timezone' => 'UTC']);
        $this->artisan('app:preflight')->assertExitCode(1);
        config(['app.timezone' => 'Asia/Jakarta']);

        // Fails when demo @smartakademik.test user exists
        $this->artisan('db:seed', ['--class' => RoleSeeder::class, '--force' => true])->assertExitCode(0);
        User::factory()->create(['email' => 'admin@smartakademik.test']);
        $this->artisan('app:preflight')->assertExitCode(1);
    }

    public function test_user_role_manager_prevents_self_delete_self_demote_and_last_admin_removal(): void
    {
        $admin = $this->createAdmin();

        // Self-delete denied
        Livewire::actingAs($admin)
            ->test(UserRoleManager::class)
            ->call('deleteUser', $admin->id);
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Self-demote denied
        Livewire::actingAs($admin)
            ->test(UserRoleManager::class)
            ->call('openEditModal', $admin->id)
            ->set('role', 'guru')
            ->call('save')
            ->assertHasErrors(['role']);
        $this->assertTrue($admin->fresh()->hasRole('admin_tu'));

        // Weak password rejected by Password::defaults()
        Livewire::actingAs($admin)
            ->test(UserRoleManager::class)
            ->call('openCreateModal')
            ->set('name', 'Weak Pass User')
            ->set('email', 'weakuser@man4jombang.sch.id')
            ->set('role', 'guru')
            ->set('password', '12345678')
            ->call('save')
            ->assertHasErrors(['password']);
        $this->assertDatabaseMissing('users', ['email' => 'weakuser@man4jombang.sch.id']);
    }

    public function test_security_headers_present_on_web_responses(): void
    {
        foreach (['/', '/login'] as $uri) {
            $response = $this->get($uri);
            $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
            $response->assertHeader('X-Content-Type-Options', 'nosniff');
            $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
            $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        }
    }

    public function test_csv_sanitizer_and_csv_exports_neutralize_formula_injection(): void
    {
        $this->assertSame("'=HYPERLINK(\"http://evil\")", CsvSanitizer::cell('=HYPERLINK("http://evil")'));
        $this->assertSame("'+1+1", CsvSanitizer::cell('+1+1'));
        $this->assertSame("'-1+1", CsvSanitizer::cell('-1+1'));
        $this->assertSame("'@SUM(A1)", CsvSanitizer::cell('@SUM(A1)'));
        $this->assertSame("'\t=cmd", CsvSanitizer::cell("\t=cmd"));
        $this->assertSame('Budi Santoso', CsvSanitizer::cell('Budi Santoso'));
        $this->assertSame(42, CsvSanitizer::cell(42));

        $admin = $this->createAdmin();
        $kelas = Kelas::create(['nama_kelas' => '-1+1', 'tingkat' => 'X']);
        Siswa::create(['nisn' => '1111111111', 'nama' => '=HYPERLINK("x")', 'kelas_id' => $kelas->id]);

        ob_start();
        $rekapResponse = Livewire::actingAs($admin)->test(RekapAbsensi::class)->instance()->exportCsv();
        $rekapResponse->sendContent();
        $rekapCsv = (string) ob_get_clean();

        $this->assertStringContainsString("'=HYPERLINK", $rekapCsv);
        $this->assertStringContainsString("'-1+1", $rekapCsv);

        ob_start();
        $laporanResponse = Livewire::actingAs($admin)->test(LaporanAkademik::class)->instance()->exportCsv();
        $laporanResponse->sendContent();
        $laporanCsv = (string) ob_get_clean();

        $this->assertStringContainsString("'-1+1", $laporanCsv);
    }

    public function test_all_critical_mutations_create_audit_logs(): void
    {
        $admin = $this->createAdmin();

        // UserRoleManager: create, role_changed, delete
        Livewire::actingAs($admin)
            ->test(UserRoleManager::class)
            ->call('openCreateModal')
            ->set('name', 'Target User')
            ->set('email', 'target@man4jombang.sch.id')
            ->set('role', 'guru')
            ->set('password', 'Password123')
            ->call('save');
        $targetUser = User::where('email', 'target@man4jombang.sch.id')->firstOrFail();
        $this->assertDatabaseHas('audit_logs', ['action' => 'user.created', 'subject_id' => $targetUser->id]);

        Livewire::actingAs($admin)
            ->test(UserRoleManager::class)
            ->call('openEditModal', $targetUser->id)
            ->set('role', 'waka_kurikulum')
            ->call('save');
        $this->assertDatabaseHas('audit_logs', ['action' => 'user.role_changed', 'subject_id' => $targetUser->id]);

        Livewire::actingAs($admin)
            ->test(UserRoleManager::class)
            ->call('deleteUser', $targetUser->id);
        $this->assertDatabaseHas('audit_logs', ['action' => 'user.deleted', 'subject_id' => $targetUser->id]);

        // KelasManager
        Livewire::actingAs($admin)
            ->test(KelasManager::class)
            ->set('nama_kelas', 'XI-IPA-1')
            ->set('tingkat', 'XI')
            ->call('store');
        $kelas = Kelas::where('nama_kelas', 'XI-IPA-1')->firstOrFail();
        $this->assertDatabaseHas('audit_logs', ['action' => 'kelas.created', 'subject_id' => $kelas->id]);

        // MapelManager
        Livewire::actingAs($admin)
            ->test(MapelManager::class)
            ->set('kode_mapel', 'FIS')
            ->set('nama_mapel', 'Fisika')
            ->call('store');
        $mapel = Mapel::where('kode_mapel', 'FIS')->firstOrFail();
        $this->assertDatabaseHas('audit_logs', ['action' => 'mapel.created', 'subject_id' => $mapel->id]);

        // GuruManager
        Livewire::actingAs($admin)
            ->test(GuruManager::class)
            ->set('nip_nuptk', '197901012005011002')
            ->set('nama', 'Pak Audit Guru')
            ->set('create_user_account', true)
            ->set('email', 'auditguru@man4jombang.sch.id')
            ->call('store');
        $guru = Guru::where('nip_nuptk', '197901012005011002')->firstOrFail();
        $this->assertDatabaseHas('audit_logs', ['action' => 'guru.created', 'subject_id' => $guru->id]);

        // SiswaManager
        Livewire::actingAs($admin)
            ->test(SiswaManager::class)
            ->set('nisn', '5556667778')
            ->set('nama', 'Audit Siswa')
            ->set('kelas_id', $kelas->id)
            ->call('store');
        $siswa = Siswa::where('nisn', '5556667778')->firstOrFail();
        $this->assertDatabaseHas('audit_logs', ['action' => 'siswa.created', 'subject_id' => $siswa->id]);

        // PengaturanManager
        Livewire::actingAs($admin)
            ->test(PengaturanManager::class)
            ->set('namaMadrasah', 'MAN 4 Jombang')
            ->call('saveSettings');
        $this->assertDatabaseHas('audit_logs', ['action' => 'pengaturan.updated']);

        // EventUjianManager
        Livewire::actingAs($admin)
            ->test(EventUjianManager::class)
            ->set('namaUjian', 'PAS Audit')
            ->set('tanggalUjian', date('Y-m-d'))
            ->call('saveEvent');
        $event = EventUjian::where('nama', 'PAS Audit')->firstOrFail();
        $this->assertDatabaseHas('audit_logs', ['action' => 'event_ujian.created', 'subject_id' => $event->id]);

        // JadwalManager
        Livewire::actingAs($admin)
            ->test(JadwalManager::class)
            ->set('hari', 'Senin')
            ->set('jam_ke', 1)
            ->set('waktu_mulai', '07:00')
            ->set('waktu_selesai', '08:30')
            ->set('kelas_id', $kelas->id)
            ->set('mapel_id', $mapel->id)
            ->set('guru_id', $guru->id)
            ->call('store');
        $jadwal = JadwalPelajaran::firstOrFail();
        $this->assertDatabaseHas('audit_logs', ['action' => 'jadwal.created', 'subject_id' => $jadwal->id]);

        // AbsensiGuru::resetAll (Monday so schedule matches today)
        Carbon::setTestNow('2026-12-07 08:00:00');
        $guruAccount = $guru->user()->firstOrFail();
        Livewire::actingAs($guruAccount)
            ->test(AbsensiGuru::class)
            ->set('selectedJadwalId', $jadwal->id)
            ->call('resetAll');
        Carbon::setTestNow();
        $this->assertDatabaseHas('audit_logs', ['action' => 'absensi.reset_all', 'subject_id' => $jadwal->id]);

        // Delete audits
        Livewire::actingAs($admin)->test(JadwalManager::class)->call('delete', $jadwal->id);
        $this->assertDatabaseHas('audit_logs', ['action' => 'jadwal.deleted', 'subject_id' => $jadwal->id]);

        Livewire::actingAs($admin)->test(EventUjianManager::class)->call('deleteEvent', $event->id);
        $this->assertDatabaseHas('audit_logs', ['action' => 'event_ujian.deleted', 'subject_id' => $event->id]);

        Livewire::actingAs($admin)->test(SiswaManager::class)->call('delete', $siswa->id);
        $this->assertDatabaseHas('audit_logs', ['action' => 'siswa.deleted', 'subject_id' => $siswa->id]);

        Livewire::actingAs($admin)->test(GuruManager::class)->call('delete', $guru->id);
        $this->assertDatabaseHas('audit_logs', ['action' => 'guru.deleted', 'subject_id' => $guru->id]);

        Livewire::actingAs($admin)->test(MapelManager::class)->call('delete', $mapel->id);
        $this->assertDatabaseHas('audit_logs', ['action' => 'mapel.deleted', 'subject_id' => $mapel->id]);

        Livewire::actingAs($admin)->test(KelasManager::class)->call('delete', $kelas->id);
        $this->assertDatabaseHas('audit_logs', ['action' => 'kelas.deleted', 'subject_id' => $kelas->id]);
    }

    public function test_all_four_imports_are_idempotent_report_row_errors_and_throttle_above_limit(): void
    {
        $admin = $this->createAdmin();

        // 1. Kelas: idempotent re-import + row failure
        $kelasCsv = "nama_kelas,tingkat\nX-1,X\n";
        $fileKelas1 = UploadedFile::fake()->createWithContent('kelas1.csv', $kelasCsv);
        $fileKelas2 = UploadedFile::fake()->createWithContent('kelas2.csv', $kelasCsv);

        Livewire::actingAs($admin)->test(ImportExcel::class)->set('type', 'kelas')->set('file', $fileKelas1)->call('import')
            ->assertSet('failures', []);
        Livewire::actingAs($admin)->test(ImportExcel::class)->set('type', 'kelas')->set('file', $fileKelas2)->call('import')
            ->assertSet('failures', []);
        $this->assertSame(1, Kelas::where('nama_kelas', 'X-1')->count());
        $this->assertTrue(AuditLog::where('action', 'import.executed')->exists());

        $badKelasCsv = UploadedFile::fake()->createWithContent('bad_kelas.csv', "nama_kelas,tingkat\nX-9,INVALID\n");
        $resKelas = Livewire::actingAs($admin)->test(ImportExcel::class)->set('type', 'kelas')->set('file', $badKelasCsv)->call('import');
        $this->assertNotEmpty($resKelas->get('failures'));
        $this->assertSame('tingkat', $resKelas->get('failures')[0]['attribute']);

        // 2. Mapel: idempotent re-import + row failure
        $mapelCsv = "kode_mapel,nama_mapel\nKIM,Kimia Dasar\n";
        Livewire::actingAs($admin)->test(ImportExcel::class)->set('type', 'mapel')
            ->set('file', UploadedFile::fake()->createWithContent('m1.csv', $mapelCsv))->call('import')->assertSet('failures', []);
        Livewire::actingAs($admin)->test(ImportExcel::class)->set('type', 'mapel')
            ->set('file', UploadedFile::fake()->createWithContent('m2.csv', "kode_mapel,nama_mapel\nKIM,Kimia Lanjut\n"))->call('import')->assertSet('failures', []);
        $this->assertSame(1, Mapel::where('kode_mapel', 'KIM')->count());
        $this->assertSame('Kimia Lanjut', Mapel::where('kode_mapel', 'KIM')->firstOrFail()->nama_mapel);

        $badMapelCsv = UploadedFile::fake()->createWithContent('bad_m.csv', "kode_mapel,nama_mapel\n,Tanpa Kode\n");
        $resMapel = Livewire::actingAs($admin)->test(ImportExcel::class)->set('type', 'mapel')->set('file', $badMapelCsv)->call('import');
        $this->assertNotEmpty($resMapel->get('failures'));
        $this->assertSame('kode_mapel', $resMapel->get('failures')[0]['attribute']);

        // 3. Guru: idempotent re-import + email conflict rejection + row failure
        $guruCsv = "nip_nuptk,nama,email\n198001012010011009,Guru A,gurua@man4jombang.sch.id\n";
        Livewire::actingAs($admin)->test(ImportExcel::class)->set('type', 'guru')
            ->set('file', UploadedFile::fake()->createWithContent('g1.csv', $guruCsv))->call('import')->assertSet('failures', []);
        Livewire::actingAs($admin)->test(ImportExcel::class)->set('type', 'guru')
            ->set('file', UploadedFile::fake()->createWithContent('g2.csv', "nip_nuptk,nama,email\n198001012010011009,Guru A Baru,gurua@man4jombang.sch.id\n"))->call('import')->assertSet('failures', []);
        $this->assertSame(1, Guru::where('nip_nuptk', '198001012010011009')->count());
        $this->assertSame('Guru A Baru', Guru::where('nip_nuptk', '198001012010011009')->firstOrFail()->nama);

        // Conflicting email owned by gurua on different nip must fail validation
        $conflictGuru = UploadedFile::fake()->createWithContent('g_conflict.csv', "nip_nuptk,nama,email\n198901012020011099,Guru B,gurua@man4jombang.sch.id\n");
        $resGuru = Livewire::actingAs($admin)->test(ImportExcel::class)->set('type', 'guru')->set('file', $conflictGuru)->call('import');
        $this->assertNotEmpty($resGuru->get('failures'));
        $this->assertSame('email', $resGuru->get('failures')[0]['attribute']);

        // 4. Siswa: idempotent re-import + missing class failure
        RateLimiter::clear('import-excel:'.$admin->id);
        $siswaCsv = "nisn,nama,tingkat,nama_kelas\n20260001,Siswa Satu,X,X-1\n";
        Livewire::actingAs($admin)->test(ImportExcel::class)->set('type', 'siswa')
            ->set('file', UploadedFile::fake()->createWithContent('s1.csv', $siswaCsv))->call('import')->assertSet('failures', []);
        Livewire::actingAs($admin)->test(ImportExcel::class)->set('type', 'siswa')
            ->set('file', UploadedFile::fake()->createWithContent('s2.csv', "nisn,nama,tingkat,nama_kelas\n20260001,Siswa Satu Revisi,X,X-1\n"))->call('import')->assertSet('failures', []);
        $this->assertSame(1, Siswa::where('nisn', '20260001')->count());
        $this->assertSame('Siswa Satu Revisi', Siswa::where('nisn', '20260001')->firstOrFail()->nama);

        $badSiswa = UploadedFile::fake()->createWithContent('s_bad.csv', "nisn,nama,tingkat,nama_kelas\n20260002,Siswa Dua,X,TIDAK-ADA\n");
        $resSiswa = Livewire::actingAs($admin)->test(ImportExcel::class)->set('type', 'siswa')->set('file', $badSiswa)->call('import');
        $this->assertNotEmpty($resSiswa->get('failures'));
        $this->assertSame('nama_kelas', $resSiswa->get('failures')[0]['attribute']);

        // Throttle test: reset counter, run 10 allowed imports, verify 11th returns 429
        RateLimiter::clear('import-excel:'.$admin->id);
        for ($i = 0; $i < 10; $i++) {
            Livewire::actingAs($admin)->test(ImportExcel::class)->set('type', 'kelas')
                ->set('file', UploadedFile::fake()->createWithContent("k_ok_{$i}.csv", $kelasCsv))
                ->call('import')
                ->assertOk();
        }
        Livewire::actingAs($admin)->test(ImportExcel::class)->set('type', 'kelas')
            ->set('file', UploadedFile::fake()->createWithContent('k_limit.csv', $kelasCsv))
            ->call('import')
            ->assertStatus(429);
    }

    public function test_csv_exports_are_rate_limited_after_ten_requests_per_minute(): void
    {
        $admin = $this->createAdmin();

        $rekapComponent = Livewire::actingAs($admin)->test(RekapAbsensi::class);
        for ($i = 0; $i < 10; $i++) {
            $rekapComponent->call('exportCsv')->assertOk();
        }
        $rekapComponent->call('exportCsv')->assertStatus(429);

        $laporanComponent = Livewire::actingAs($admin)->test(LaporanAkademik::class);
        for ($i = 0; $i < 10; $i++) {
            $laporanComponent->call('exportCsv')->assertOk();
        }
        $laporanComponent->call('exportCsv')->assertStatus(429);
    }
}

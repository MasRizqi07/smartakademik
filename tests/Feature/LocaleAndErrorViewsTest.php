<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\PengaturanAkademik;
use App\Models\Siswa;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleAndErrorViewsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_application_and_carbon_locale_are_indonesian(): void
    {
        $this->assertSame('id', config('app.locale'));
        $this->assertSame('id', app()->getLocale());
        $this->assertSame('id', Carbon::getLocale());

        $this->assertStringContainsString('Kredensial', __('auth.failed'));
        $this->assertStringContainsString('wajib diisi', __('validation.required', ['attribute' => 'nama']));
    }

    public function test_error_pages_render_custom_indonesian_views_without_stack_traces_or_raw_hues(): void
    {
        $cases = [
            '403' => 'Akses Ditolak',
            '404' => 'Halaman Tidak Ditemukan',
            '419' => 'Sesi Berakhir',
            '429' => 'Terlalu Banyak Permintaan',
            '500' => 'Terjadi Kesalahan Server',
            '503' => 'Layanan Sedang Pemeliharaan',
        ];

        foreach ($cases as $code => $title) {
            $html = view("errors.{$code}")->render();

            $this->assertStringContainsString((string) $code, $html);
            $this->assertStringContainsString($title, $html);
            $this->assertStringContainsString('Kembali ke Beranda', $html);
            $this->assertDoesNotMatchRegularExpression('/#[0-9a-fA-F]{3,6}\b|bg-(red|blue|slate|gray|emerald|green|amber|rose|indigo)-/', $html);
            $this->assertStringNotContainsString('Stack trace', $html);
        }

        // HTTP 404 from unknown URL
        $this->get('/halaman-tidak-ada-smartakademik-v4')
            ->assertStatus(404)
            ->assertSee('Halaman Tidak Ditemukan');

        // HTTP 403 when siswa hits admin route
        $siswaUser = User::factory()->create();
        $siswaUser->assignRole('siswa');

        $this->actingAs($siswaUser)
            ->get(route('admin.dashboard'))
            ->assertStatus(403)
            ->assertSee('Akses Ditolak');
    }

    public function test_authenticated_dashboards_render_offline_banner_and_real_data_without_leaked_strings(): void
    {
        PengaturanAkademik::updateOrCreate(
            ['id' => 1],
            [
                'tahun_ajaran' => '2026/2027',
                'semester_aktif' => 'Ganjil',
                'nama_madrasah' => 'MAN 4 Jombang',
                'tanggal_mulai' => now()->subMonth()->toDateString(),
                'tanggal_selesai' => now()->addMonths(4)->toDateString(),
            ]
        );

        $admin = User::factory()->create();
        $admin->assignRole('admin_tu');

        $waka = User::factory()->create();
        $waka->assignRole('waka_kurikulum');

        $guruUser = User::factory()->create(['name' => 'Ust. Ahmad Test']);
        $guruUser->assignRole('guru');
        $guru = Guru::create([
            'user_id' => $guruUser->id,
            'nama' => 'Ust. Ahmad Test',
            'nip_nuptk' => '9988776655',
        ]);

        $kelas = Kelas::create(['tingkat' => 'X', 'nama_kelas' => 'X-V4', 'wali_kelas_id' => $guru->id]);
        $siswaUser = User::factory()->create(['name' => 'Ananda Siswa V4']);
        $siswaUser->assignRole('siswa');
        Siswa::create([
            'user_id' => $siswaUser->id,
            'kelas_id' => $kelas->id,
            'nisn' => '0099112233',
            'nama' => 'Ananda Siswa V4',
        ]);

        $leakedStrings = [
            'Teacher Dashboard',
            'Academic Portal',
            'touch target',
            'TP 1-5',
            'Asesmen Sumatif',
            'EMIS Terhubung',
            '198501012010011001',
        ];

        foreach ([
            [$admin, 'admin.dashboard'],
            [$waka, 'waka.dashboard'],
            [$guruUser, 'guru.dashboard'],
            [$siswaUser, 'siswa.dashboard'],
        ] as [$user, $routeName]) {
            $response = $this->actingAs($user)->get(route($routeName));
            $response->assertOk();
            $response->assertSee('wire:offline', false);
            $response->assertSee('2026/2027');

            foreach ($leakedStrings as $leaked) {
                $response->assertDontSee($leaked);
            }
        }
    }
}

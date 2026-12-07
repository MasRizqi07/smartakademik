<?php

namespace Tests\Feature;

use App\Livewire\KalenderAkademik;
use App\Livewire\KontakSupport;
use App\Livewire\PrestasiGaleri;
use App\Models\EventUjian;
use App\Models\PrestasiSiswa;
use App\Models\SupportTicket;
use Database\Seeders\RoleAndUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Tests\TestCase;

class PublicPagesHardeningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndUserSeeder::class);
    }

    public function test_kontak_support_persists_ticket_to_database_and_looks_up_real_status(): void
    {
        RateLimiter::clear('support-ticket:127.0.0.1');

        $component = Livewire::test(KontakSupport::class)
            ->set('nama', 'Ahmad Guru')
            ->set('emailOrId', '198705122019031002')
            ->set('kategori', 'login')
            ->set('pesan', 'Mohon bantu reset kata sandi akun portal guru saya.')
            ->call('submitTicket')
            ->assertHasNoErrors();

        $code = $component->get('submittedTicketId');
        $this->assertNotNull($code);
        $this->assertStringStartsWith('TK-', $code);

        $this->assertDatabaseHas('support_tickets', [
            'ticket_code' => $code,
            'nama' => 'Ahmad Guru',
            'kategori' => 'login',
            'status' => 'open',
        ]);

        // Real ticket lookup returns real DB status; unknown code sets ticketNotFound=true
        Livewire::test(KontakSupport::class)
            ->set('ticketSearch', $code)
            ->call('checkTicket')
            ->assertSet('ticketNotFound', false)
            ->assertSee($code)
            ->assertSee('Menunggu Tindak Lanjut')
            ->set('ticketSearch', 'TK-DOESNOTEXIST')
            ->call('checkTicket')
            ->assertSet('ticketNotFound', true)
            ->assertSet('searchResult', null);
    }

    public function test_kontak_support_rate_limits_excessive_ticket_submissions(): void
    {
        RateLimiter::clear('support-ticket:127.0.0.1');

        for ($i = 0; $i < 5; $i++) {
            Livewire::test(KontakSupport::class)
                ->set('nama', "User {$i}")
                ->set('emailOrId', "user{$i}@test.local")
                ->set('kategori', 'other')
                ->set('pesan', 'Pesan pengujian pembatasan laju pengiriman tiket.')
                ->call('submitTicket')
                ->assertHasNoErrors();
        }

        Livewire::test(KontakSupport::class)
            ->set('nama', 'Blocked User')
            ->set('emailOrId', 'blocked@test.local')
            ->set('kategori', 'other')
            ->set('pesan', 'Tiket ke-6 seharusnya ditolak oleh rate limiter.')
            ->call('submitTicket')
            ->assertHasErrors(['rateLimit']);

        $this->assertSame(5, SupportTicket::count());
    }

    public function test_kalender_akademik_reads_real_events_without_public_write_mutations(): void
    {
        EventUjian::create([
            'nama' => 'PAS Matematika Wajib XII',
            'jenis' => 'PAS Ganjil',
            'tanggal' => now()->addDays(10)->toDateString(),
            'waktu' => '07:30 - 09:30',
            'ruangan' => 'Ruang 05',
            'pengawas_nama' => 'Budi Santoso',
            'status' => 'Terjadwal',
        ]);

        Livewire::test(KalenderAkademik::class)
            ->assertSee('PAS Matematika Wajib XII')
            ->assertDontSee('Tambah Agenda Kegiatan');
    }

    public function test_prestasi_galeri_reads_database_without_public_write_mutations_or_fake_growth(): void
    {
        PrestasiSiswa::create([
            'judul' => 'Juara 1 KSM Matematika Terintegrasi',
            'nama_siswa' => 'Siti Aisyah',
            'kelas_nama' => 'XI MIPA 1',
            'kategori' => 'Akademik',
            'tingkat' => 'Nasional',
            'tanggal' => now()->subDays(5)->toDateString(),
            'deskripsi' => 'Meraih peringkat pertama pada Kompetisi Sains Madrasah tingkat nasional.',
        ]);

        Livewire::test(PrestasiGaleri::class)
            ->assertSee('Juara 1 KSM Matematika Terintegrasi')
            ->assertSee('Siti Aisyah')
            ->assertDontSee('+15% Tahun Ajaran Ini')
            ->assertDontSee('Tambah Prestasi');
    }

    public function test_welcome_and_fitur_render_no_fabricated_metrics_or_ai_slop(): void
    {
        $welcomeHtml = view('welcome')->render();
        $this->assertStringNotContainsString('1.250+', $welcomeHtml);
        $this->assertStringNotContainsString('glass-card', $welcomeHtml);
        $this->assertStringNotContainsString('animate-ping', $welcomeHtml);
        $this->assertStringNotContainsString('hover-lift', $welcomeHtml);
        $this->assertStringContainsString('images/man4jombang/logo-man4-jombang.jpg', $welcomeHtml);
        $this->assertStringContainsString('images/man4jombang/gerbang-man4-jombang.jpg', $welcomeHtml);
        $this->assertStringContainsString('images/man4jombang/gedung-pembelajaran-terpadu.webp', $welcomeHtml);

        $portalHtml = view('portal')->render();
        $this->assertStringContainsString('images/man4jombang/logo-man4-jombang.jpg', $portalHtml);
        $this->assertStringContainsString('images/man4jombang/gedung-pembelajaran-terpadu.webp', $portalHtml);

        $fiturHtml = view('fitur')->render();
        $this->assertStringNotContainsString('98.2%', $fiturHtml);
        $this->assertStringNotContainsString('TP 1 sampai TP 6', $fiturHtml);
    }
}

<?php

namespace App\Livewire;

use App\Models\PengaturanAkademik;
use App\Models\SupportTicket;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class KontakSupport extends Component
{
    public string $nama = '';

    public string $emailOrId = '';

    public string $kategori = 'login';

    public string $pesan = '';

    public string $ticketSearch = '';

    /** @var array{ticket_code: string, kategori: string, status: string, status_label: string, created_at: string}|null */
    public ?array $searchResult = null;

    public bool $ticketNotFound = false;

    public ?string $submittedTicketId = null;

    public function submitTicket(): void
    {
        $rateKey = 'support-ticket:'.request()->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $seconds = RateLimiter::availableIn($rateKey);
            $this->addError('rateLimit', "Terlalu banyak pengiriman tiket. Silakan coba lagi dalam {$seconds} detik.");

            return;
        }

        $this->validate([
            'nama' => 'required|string|max:255',
            'emailOrId' => 'required|string|max:255',
            'kategori' => 'required|in:login,attendance,grades,schedule,other',
            'pesan' => 'required|string|min:10|max:2000',
        ]);

        RateLimiter::hit($rateKey, 600);

        $ticket = SupportTicket::create([
            'ticket_code' => SupportTicket::generateCode(),
            'nama' => $this->nama,
            'email_or_id' => $this->emailOrId,
            'kategori' => $this->kategori,
            'pesan' => $this->pesan,
            'status' => 'open',
            'user_id' => auth()->id(),
        ]);

        $this->submittedTicketId = $ticket->ticket_code;
        session()->flash(
            'ticket_success',
            "Tiket bantuan berhasil dikirim dengan kode #{$ticket->ticket_code}. Simpan kode ini untuk memantau status tiket Anda."
        );

        $this->reset(['nama', 'emailOrId', 'pesan']);
        $this->kategori = 'login';
    }

    public function checkTicket(): void
    {
        $this->ticketNotFound = false;
        $code = strtoupper(trim($this->ticketSearch));

        if ($code === '') {
            $this->searchResult = null;

            return;
        }

        $ticket = SupportTicket::where('ticket_code', $code)
            ->first(['ticket_code', 'kategori', 'status', 'created_at']);

        if (! $ticket) {
            $this->searchResult = null;
            $this->ticketNotFound = true;

            return;
        }

        $statusLabel = match ($ticket->status) {
            'in_progress' => 'Sedang Diproses',
            'resolved' => 'Selesai Ditangani',
            default => 'Menunggu Tindak Lanjut',
        };

        $this->searchResult = [
            'ticket_code' => $ticket->ticket_code,
            'kategori' => $ticket->kategori,
            'status' => $ticket->status,
            'status_label' => $statusLabel,
            'created_at' => $ticket->created_at ? $ticket->created_at->diffForHumans() : '-',
        ];
    }

    public function render()
    {
        $setting = PengaturanAkademik::current();

        return view('livewire.kontak-support', [
            'emailMadrasah' => $setting?->email_madrasah ?: '-',
            'teleponMadrasah' => $setting?->telepon_madrasah ?: '-',
            'alamatMadrasah' => $setting?->alamat_madrasah ?: 'PP. Mamba\'ul Ma\'arif Denanyar, Jombang',
        ]);
    }
}

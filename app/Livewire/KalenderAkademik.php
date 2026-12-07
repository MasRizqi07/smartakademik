<?php

namespace App\Livewire;

use App\Models\EventUjian;
use App\Models\PengaturanAkademik;
use Livewire\Component;

class KalenderAkademik extends Component
{
    public string $selectedCategory = 'Semua';

    public function render()
    {
        $setting = PengaturanAkademik::current();
        $activeSemester = $setting->semester_aktif ?? 'Ganjil';
        $activeYear = $setting->tahun_ajaran ?? '-';

        $events = EventUjian::query()
            ->when($this->selectedCategory !== 'Semua', fn ($q) => $q->where('jenis', $this->selectedCategory))
            ->orderBy('tanggal')
            ->get(['id', 'nama', 'jenis', 'tanggal', 'waktu', 'ruangan', 'status']);

        return view('livewire.kalender-akademik', [
            'activeSemester' => $activeSemester,
            'activeYear' => $activeYear,
            'tanggalMulai' => $setting->tanggal_mulai,
            'tanggalSelesai' => $setting->tanggal_selesai,
            'events' => $events,
        ]);
    }
}

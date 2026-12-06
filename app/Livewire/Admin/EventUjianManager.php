<?php

namespace App\Livewire\Admin;

use App\Models\EventUjian;
use App\Models\Guru;
use Livewire\Component;
use Livewire\WithPagination;

class EventUjianManager extends Component
{
    use WithPagination;

    public $search = '';

    public $filterJenis = '';

    public $isAddOpen = false;

    public $namaUjian = '';

    public $jenisUjian = 'PTS Ganjil'; // PTS Ganjil, PAS Ganjil, PTS Genap, PAT/AAT, Asesmen Madrasah

    public $tanggalUjian = '';

    public $waktuUjian = '07:30 - 09:30';

    public $ruangan = 'Ruang 01';

    public $pengawasNama = 'Ahmad Fauzi, S.Pd.';

    public $status = 'Terjadwal';

    private function ensureCanManage(): void
    {
        abort_unless(auth()->user()?->hasAnyRole(['admin_tu', 'waka_kurikulum']) ?? false, 403);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterJenis(): void
    {
        $this->resetPage();
    }

    public function openAddModal()
    {
        $this->ensureCanManage();
        $this->namaUjian = '';
        $this->jenisUjian = 'PTS Ganjil';
        $this->tanggalUjian = date('Y-m-d');
        $this->waktuUjian = '07:30 - 09:30';
        $this->ruangan = 'Ruang 01';
        $this->pengawasNama = Guru::first()?->nama ?? 'Ahmad Fauzi, S.Pd.';
        $this->isAddOpen = true;
    }

    public function saveEvent()
    {
        $this->ensureCanManage();
        $this->validate([
            'namaUjian' => 'required|string|max:255',
            'jenisUjian' => 'required|in:PTS Ganjil,PAS Ganjil,PTS Genap,PAT/AAT,Asesmen Madrasah',
            'tanggalUjian' => 'required|date',
            'waktuUjian' => 'required|string|max:255',
            'ruangan' => 'required|string|max:255',
            'pengawasNama' => 'required|string|max:255',
        ]);

        $event = EventUjian::create([
            'nama' => $this->namaUjian,
            'jenis' => $this->jenisUjian,
            'tanggal' => $this->tanggalUjian,
            'waktu' => $this->waktuUjian,
            'ruangan' => $this->ruangan,
            'pengawas_nama' => $this->pengawasNama,
            'peserta' => null,
            'status' => 'Terjadwal',
        ]);

        audit('event_ujian.created', $event, ['nama' => $event->nama, 'jenis' => $event->jenis]);

        $this->isAddOpen = false;
        session()->flash('message', 'Jadwal event ujian & asesmen berhasil ditambahkan!');
    }

    public function deleteEvent($id)
    {
        $this->ensureCanManage();
        $event = EventUjian::findOrFail($id);
        audit('event_ujian.deleted', $event, ['nama' => $event->nama]);
        $event->delete();
        session()->flash('message', 'Event asesmen berhasil dihapus.');
    }

    public function render()
    {
        $query = EventUjian::query();

        if (! empty($this->search)) {
            $query->where(function ($q) {
                $q->where('nama', 'like', '%'.$this->search.'%')
                    ->orWhere('ruangan', 'like', '%'.$this->search.'%')
                    ->orWhere('pengawas_nama', 'like', '%'.$this->search.'%');
            });
        }

        if (! empty($this->filterJenis)) {
            $query->where('jenis', $this->filterJenis);
        }

        $eventList = $query->orderBy('tanggal')->paginate(10);

        return view('livewire.admin.event-ujian-manager', [
            'eventList' => $eventList,
            'gurus' => $this->isAddOpen ? Guru::orderBy('nama')->get(['id', 'nama']) : collect(),
        ])->layout('layouts.app', ['header' => 'Manajemen Event & Ujian']);
    }
}

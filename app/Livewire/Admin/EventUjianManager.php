<?php

namespace App\Livewire\Admin;

use App\Models\EventUjian;
use App\Models\Guru;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class EventUjianManager extends Component
{
    use WithPagination;

    public $search = '';

    public $filterJenis = '';

    public $isAddOpen = false;

    #[Locked]
    public ?int $eventId = null;

    public $namaUjian = '';

    public $jenisUjian = 'PTS Ganjil'; // PTS Ganjil, PAS Ganjil, PTS Genap, PAT/AAT, Asesmen Madrasah

    public $tanggalUjian = '';

    public $waktuUjian = '07:30 - 09:30';

    public $ruangan = 'Ruang 01';

    public $pengawasNama = 'Ahmad Fauzi, S.Pd.';

    public $peserta = null;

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
        $this->resetValidation();
        $this->eventId = null;
        $this->namaUjian = '';
        $this->jenisUjian = 'PTS Ganjil';
        $this->tanggalUjian = date('Y-m-d');
        $this->waktuUjian = '07:30 - 09:30';
        $this->ruangan = 'Ruang 01';
        $this->pengawasNama = Guru::first()?->nama ?? 'Ahmad Fauzi, S.Pd.';
        $this->peserta = null;
        $this->status = 'Terjadwal';
        $this->isAddOpen = true;
    }

    public function openEditModal(int $id): void
    {
        $this->ensureCanManage();
        $this->resetValidation();
        $event = EventUjian::findOrFail($id);
        $this->eventId = $event->id;
        $this->namaUjian = $event->nama;
        $this->jenisUjian = $event->jenis;
        $this->tanggalUjian = Carbon::parse($event->tanggal)->toDateString();
        $this->waktuUjian = $event->waktu;
        $this->ruangan = $event->ruangan;
        $this->pengawasNama = $event->pengawas_nama ?? '';
        $this->peserta = $event->peserta;
        $this->status = $event->status;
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
            'peserta' => 'nullable|integer|min:1|max:500',
            'status' => 'required|in:Terjadwal,Persiapan',
        ]);

        $isUpdate = (bool) $this->eventId;
        $event = EventUjian::updateOrCreate(
            ['id' => $this->eventId],
            [
                'nama' => $this->namaUjian,
                'jenis' => $this->jenisUjian,
                'tanggal' => $this->tanggalUjian,
                'waktu' => $this->waktuUjian,
                'ruangan' => $this->ruangan,
                'pengawas_nama' => $this->pengawasNama,
                'peserta' => $this->peserta !== '' && $this->peserta !== null ? (int) $this->peserta : null,
                'status' => $this->status,
            ]
        );

        audit($isUpdate ? 'event_ujian.updated' : 'event_ujian.created', $event, ['nama' => $event->nama, 'jenis' => $event->jenis]);

        $this->isAddOpen = false;
        $this->eventId = null;
        session()->flash('message', $isUpdate ? 'Jadwal event ujian berhasil diperbarui!' : 'Jadwal event ujian & asesmen berhasil ditambahkan!');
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

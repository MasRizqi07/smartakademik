<?php

namespace App\Livewire;

use App\Models\PrestasiSiswa;
use Illuminate\Support\Carbon;
use Livewire\Component;

class PrestasiGaleri extends Component
{
    public string $search = '';

    public string $category = 'Semua';

    public bool $isModalOpen = false;

    public string $modalTitle = '';

    public string $modalStudent = '';

    public string $modalCategory = '';

    public string $modalLevel = '';

    public string $modalDate = '';

    public string $modalDesc = '';

    public function openDetail(int $id): void
    {
        $item = PrestasiSiswa::find($id);
        if (! $item) {
            return;
        }

        $this->modalTitle = $item->judul;
        $this->modalStudent = $item->nama_siswa.' ('.$item->kelas_nama.')';
        $this->modalCategory = $item->kategori;
        $this->modalLevel = $item->tingkat;
        $this->modalDate = Carbon::parse($item->tanggal)->translatedFormat('d M Y');
        $this->modalDesc = $item->deskripsi ?? '-';
        $this->isModalOpen = true;
    }

    public function render()
    {
        $items = PrestasiSiswa::query()
            ->when($this->category !== 'Semua', fn ($q) => $q->where('kategori', $this->category))
            ->when(trim($this->search) !== '', function ($q) {
                $term = '%'.trim($this->search).'%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('judul', 'like', $term)
                        ->orWhere('nama_siswa', 'like', $term)
                        ->orWhere('kategori', 'like', $term)
                        ->orWhere('tingkat', 'like', $term);
                });
            })
            ->orderByDesc('tanggal')
            ->get();

        $summary = PrestasiSiswa::query()
            ->selectRaw("COUNT(*) as total_count, SUM(CASE WHEN tingkat = 'Nasional' THEN 1 ELSE 0 END) as national_count, SUM(CASE WHEN tingkat = 'Provinsi' THEN 1 ELSE 0 END) as provincial_count")
            ->first();

        return view('livewire.prestasi-galeri', [
            'items' => $items,
            'totalCount' => $summary ? (int) $summary->getAttribute('total_count') : 0,
            'nationalCount' => $summary ? (int) $summary->getAttribute('national_count') : 0,
            'provincialCount' => $summary ? (int) $summary->getAttribute('provincial_count') : 0,
        ]);
    }
}

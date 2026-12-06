<?php

namespace App\Livewire\Guru;

use App\Models\Guru;
use App\Models\JadwalPelajaran;
use Livewire\Component;

class ProfilGuru extends Component
{
    public $guru;

    public $nama;

    public $nip;

    public $email;

    public $phone = '+62 812-3456-7890';

    public $golongan = 'PNS Gol. IV/a';

    public $isEditOpen = false;

    public function mount()
    {
        $this->ensureGuru();

        $user = auth()->user();
        $this->guru = Guru::where('user_id', $user->id)->first();

        if ($this->guru) {
            $this->nama = $this->guru->nama;
            $this->nip = $this->guru->nip_nuptk;
            $this->email = $user->email;
        } else {
            $this->nama = $user->name;
            $this->nip = '';
            $this->email = $user->email;
        }
    }

    public function openEdit()
    {
        $this->ensureGuru();
        $this->isEditOpen = true;
    }

    public function updateProfile()
    {
        $this->ensureGuru();

        $guru = Guru::where('user_id', auth()->id())->first();

        $this->validate([
            'nama' => 'required|string|max:255',
            'nip' => ($guru ? 'required' : 'nullable').'|string|max:30',
            'phone' => 'required|string|max:20',
        ]);

        if ($guru) {
            $guru->update([
                'nama' => $this->nama,
                'nip_nuptk' => $this->nip,
            ]);
            $this->guru = $guru;
        }

        auth()->user()->update(['name' => $this->nama]);

        $this->isEditOpen = false;
        session()->flash('message', 'Profil tenaga pendidik berhasil diperbarui.');
    }

    private function ensureGuru(): void
    {
        abort_unless(auth()->user()?->hasRole('guru') ?? false, 403);
    }

    public function render()
    {
        $guru = Guru::where('user_id', auth()->id())->first();
        $jadwals = $guru
            ? JadwalPelajaran::with(['kelas', 'mapel'])->where('guru_id', $guru->id)->get()
            : collect([]);

        return view('livewire.guru.profil-guru', [
            'jadwals' => $jadwals,
        ])->layout('layouts.app', ['header' => 'Profil Pendidik']);
    }
}

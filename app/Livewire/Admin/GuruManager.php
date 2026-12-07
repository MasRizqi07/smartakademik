<?php

namespace App\Livewire\Admin;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class GuruManager extends Component
{
    use WithPagination;

    public $search = '';

    public $isFormOpen = false;

    #[Locked]
    public $guruId = null;

    // Form fields
    public $nip_nuptk = '';

    public $nama = '';

    public $create_user_account = false;

    public $email = '';

    protected $rules = [
        'nip_nuptk' => 'required|string|max:50',
        'nama' => 'required|string|max:255',
    ];

    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->hasRole('admin_tu') ?? false, 403);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->ensureAdmin();
        $this->resetForm();
        $this->isFormOpen = true;
    }

    public function edit($id)
    {
        $this->ensureAdmin();
        $this->resetForm();
        $guru = Guru::findOrFail($id);
        $this->guruId = $guru->id;
        $this->nip_nuptk = $guru->nip_nuptk;
        $this->nama = $guru->nama;
        $this->isFormOpen = true;
    }

    public function store()
    {
        $this->ensureAdmin();
        $rules = $this->rules;
        if (! $this->guruId && $this->create_user_account) {
            $rules['email'] = 'required|email|unique:users,email';
        }
        $this->validate($rules);

        $wasEditing = (bool) $this->guruId;
        $userId = null;
        if (! $this->guruId && $this->create_user_account) {
            $user = User::create([
                'name' => $this->nama,
                'email' => $this->email,
                'password' => Hash::make($this->nip_nuptk), // Default password is NIP/NUPTK
                'must_change_password' => true,
            ]);
            $user->assignRole('guru');
            $userId = $user->id;
        }

        $guru = Guru::updateOrCreate(
            ['id' => $this->guruId],
            [
                'nip_nuptk' => $this->nip_nuptk,
                'nama' => $this->nama,
                'user_id' => $this->guruId ? Guru::findOrFail($this->guruId)->user_id : $userId,
            ]
        );

        audit($wasEditing ? 'guru.updated' : 'guru.created', $guru, [
            'nip_nuptk' => $guru->nip_nuptk,
            'nama' => $guru->nama,
        ]);

        $this->resetForm();
        session()->flash('message', $wasEditing ? 'Guru updated successfully.' : 'Guru created successfully.');
    }

    public function delete($id)
    {
        $this->ensureAdmin();
        $guru = Guru::findOrFail($id);
        audit('guru.deleted', $guru, ['nip_nuptk' => $guru->nip_nuptk, 'nama' => $guru->nama]);
        $guru->delete();
        session()->flash('message', 'Guru deleted successfully.');
    }

    public function resetForm()
    {
        $this->guruId = null;
        $this->nip_nuptk = '';
        $this->nama = '';
        $this->create_user_account = false;
        $this->email = '';
        $this->isFormOpen = false;
        $this->resetValidation();
    }

    public function render()
    {
        $query = Guru::with('user');

        if ($this->search) {
            $query->where('nama', 'like', '%'.$this->search.'%')
                ->orWhere('nip_nuptk', 'like', '%'.$this->search.'%');
        }

        return view('livewire.admin.guru-manager', [
            'gurus' => $query->paginate(10),
        ])->layout('layouts.app', ['header' => 'Kelola Data Guru']);
    }
}

<?php

namespace App\Livewire\Admin;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class SiswaManager extends Component
{
    use WithPagination;

    public $search = '';

    public $filterKelas = '';

    public $filterStatus = '';

    public $isFormOpen = false;

    #[Locked]
    public $siswaId = null;

    // Form fields
    public $nisn = '';

    public $nama = '';

    public $kelas_id = '';

    public $create_user_account = false;

    public $email = '';

    protected $rules = [
        'nisn' => 'required|string|max:20',
        'nama' => 'required|string|max:255',
        'kelas_id' => 'required|exists:kelas,id',
    ];

    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->hasRole('admin_tu') ?? false, 403);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterKelas()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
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
        $siswa = Siswa::findOrFail($id);
        $this->siswaId = $siswa->id;
        $this->nisn = $siswa->nisn;
        $this->nama = $siswa->nama;
        $this->kelas_id = $siswa->kelas_id;
        $this->isFormOpen = true;
    }

    public function store()
    {
        $this->ensureAdmin();
        $rules = $this->rules;
        if (! $this->siswaId && $this->create_user_account) {
            $rules['email'] = 'required|email|unique:users,email';
        }
        $this->validate($rules);

        $wasEditing = (bool) $this->siswaId;
        $userId = null;
        if (! $this->siswaId && $this->create_user_account) {
            $user = User::create([
                'name' => $this->nama,
                'email' => $this->email,
                'password' => Hash::make($this->nisn),
                'must_change_password' => true,
            ]);
            $user->assignRole('siswa');
            $userId = $user->id;
        }

        $siswa = Siswa::updateOrCreate(
            ['id' => $this->siswaId],
            [
                'nisn' => $this->nisn,
                'nama' => $this->nama,
                'kelas_id' => $this->kelas_id,
                'user_id' => $this->siswaId ? Siswa::findOrFail($this->siswaId)->user_id : $userId,
            ]
        );

        audit($wasEditing ? 'siswa.updated' : 'siswa.created', $siswa, [
            'nisn' => $siswa->nisn,
            'nama' => $siswa->nama,
            'kelas_id' => $siswa->kelas_id,
        ]);

        $this->resetForm();
        session()->flash('message', $wasEditing ? 'Data siswa berhasil diperbarui.' : 'Data siswa baru berhasil ditambahkan.');
    }

    public function createUserAccount($id)
    {
        $this->ensureAdmin();
        $siswa = Siswa::findOrFail($id);
        if ($siswa->user_id) {
            session()->flash('message', 'Siswa sudah memiliki akun portal.');

            return;
        }

        $email = $siswa->nisn.'@siswa.smartakademik.local';
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $siswa->nama,
                'password' => Hash::make($siswa->nisn),
                'must_change_password' => true,
            ]
        );
        $user->assignRole('siswa');

        $siswa->update(['user_id' => $user->id]);
        audit('siswa.account_created', $siswa, ['user_id' => $user->id]);
        session()->flash('message', "Akun login berhasil dibuat untuk siswa {$siswa->nama}.");
    }

    public function generateMissingAccounts()
    {
        $this->ensureAdmin();
        $unprovisioned = Siswa::whereNull('user_id')->get();
        $count = 0;
        foreach ($unprovisioned as $siswa) {
            $email = $siswa->nisn.'@siswa.smartakademik.local';
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $siswa->nama,
                    'password' => Hash::make($siswa->nisn),
                    'must_change_password' => true,
                ]
            );
            $user->assignRole('siswa');
            $siswa->update(['user_id' => $user->id]);
            $count++;
        }

        session()->flash('message', "Berhasil membuat {$count} akun login siswa secara massal.");
    }

    public function delete($id)
    {
        $this->ensureAdmin();
        $siswa = Siswa::findOrFail($id);
        audit('siswa.deleted', $siswa, ['nisn' => $siswa->nisn, 'nama' => $siswa->nama]);
        $siswa->delete();
        session()->flash('message', 'Data siswa berhasil dihapus.');
    }

    public function resetForm()
    {
        $this->siswaId = null;
        $this->nisn = '';
        $this->nama = '';
        $this->kelas_id = '';
        $this->create_user_account = false;
        $this->email = '';
        $this->isFormOpen = false;
        $this->resetValidation();
    }

    public function render()
    {
        $query = Siswa::with(['kelas', 'user']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nama', 'like', '%'.$this->search.'%')
                    ->orWhere('nisn', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->filterKelas) {
            $query->where('kelas_id', $this->filterKelas);
        }

        if ($this->filterStatus === 'active') {
            $query->whereNotNull('user_id');
        } elseif ($this->filterStatus === 'inactive') {
            $query->whereNull('user_id');
        }

        return view('livewire.admin.siswa-manager', [
            'siswas' => $query->paginate(10),
            'kelases' => Kelas::all(),
        ])->layout('layouts.app', ['header' => 'Kelola Data Siswa']);
    }
}

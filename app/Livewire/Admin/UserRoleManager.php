<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

#[Layout('layouts.app')]
class UserRoleManager extends Component
{
    use WithPagination;

    public string $search = '';

    public string $filterRole = '';

    // Modal Create / Edit
    public bool $isModalOpen = false;

    #[Locked]
    public ?int $userId = null;

    public string $name = '';

    public string $email = '';

    public string $role = 'guru';

    public string $password = '';

    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->hasRole('admin_tu') ?? false, 403);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$this->userId,
            'role' => 'required|string|exists:roles,name',
            'password' => $this->userId
                ? ['nullable', 'string', Password::defaults()]
                : ['required', 'string', Password::defaults()],
        ];
    }

    public function openCreateModal(): void
    {
        $this->ensureAdmin();
        $this->reset(['userId', 'name', 'email', 'role', 'password']);
        $this->role = 'guru';
        $this->isModalOpen = true;
    }

    public function openEditModal(int $id): void
    {
        $this->ensureAdmin();
        $user = User::with('roles')->findOrFail($id);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->roles->first()?->name ?? 'guru';
        $this->password = '';
        $this->isModalOpen = true;
    }

    public function save(): void
    {
        $this->ensureAdmin();
        $this->validate();

        if ($this->userId) {
            $user = User::with('roles')->findOrFail($this->userId);
            $oldRole = $user->getRoleNames()->first();

            if ($user->hasRole('admin_tu') && $this->role !== 'admin_tu') {
                if ($user->id === auth()->id()) {
                    $this->addError('role', 'Anda tidak dapat menurunkan peran admin Anda sendiri.');
                    session()->flash('error', 'Anda tidak dapat menurunkan peran admin Anda sendiri.');

                    return;
                }

                if (User::role('admin_tu')->count() <= 1) {
                    $this->addError('role', 'Tidak dapat menurunkan peran Admin TU terakhir.');
                    session()->flash('error', 'Tidak dapat menurunkan peran Admin TU terakhir.');

                    return;
                }
            }

            $user->name = $this->name;
            $user->email = $this->email;
            if (! empty($this->password)) {
                $user->password = Hash::make($this->password);
            }
            $user->save();
            $user->syncRoles([$this->role]);

            audit(
                $oldRole !== $this->role ? 'user.role_changed' : 'user.updated',
                $user,
                ['old_role' => $oldRole, 'new_role' => $this->role]
            );

            session()->flash('message', "Pengguna {$this->name} berhasil diperbarui.");
        } else {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'email_verified_at' => now(),
            ]);
            $user->assignRole($this->role);

            audit('user.created', $user, ['email' => $user->email, 'role' => $this->role]);

            session()->flash('message', "Pengguna {$this->name} berhasil ditambahkan.");
        }

        $this->isModalOpen = false;
        $this->reset(['userId', 'name', 'email', 'role', 'password']);
    }

    public function deleteUser(int $id): void
    {
        $this->ensureAdmin();

        if ($id === auth()->id()) {
            session()->flash('error', 'Anda tidak dapat menghapus akun Anda sendiri.');

            return;
        }

        $user = User::with('roles')->findOrFail($id);

        if ($user->hasRole('admin_tu') && User::role('admin_tu')->count() <= 1) {
            session()->flash('error', 'Tidak dapat menghapus Admin TU terakhir.');

            return;
        }

        $name = $user->name;
        audit('user.deleted', $user, [
            'email' => $user->email,
            'roles' => $user->roles->pluck('name')->all(),
        ]);
        $user->delete();

        session()->flash('message', "Pengguna {$name} berhasil dihapus dari sistem.");
    }

    public function render()
    {
        $roles = Role::all();

        $users = User::with('roles')
            ->when(! empty($this->search), function ($q) {
                $q->where(function ($sub) {
                    $sub->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('email', 'like', '%'.$this->search.'%');
                });
            })
            ->when(! empty($this->filterRole), function ($q) {
                $q->whereHas('roles', fn ($r) => $r->where('name', $this->filterRole));
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.admin.user-role-manager', [
            'users' => $users,
            'roles' => $roles,
            'totalUsers' => User::count(),
            'adminCount' => User::role('admin_tu')->count(),
            'guruCount' => User::role('guru')->count(),
            'siswaCount' => User::role('siswa')->count(),
            'wakaCount' => User::role('waka_kurikulum')->count(),
        ]);
    }
}

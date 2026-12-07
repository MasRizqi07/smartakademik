<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class CreateAdminCommand extends Command
{
    protected $signature = 'app:create-admin {email : Email administrator} {--name=Admin TU : Nama lengkap administrator}';

    protected $description = 'Create an admin_tu user interactively with Password::defaults() validation';

    public function handle(): int
    {
        $email = trim((string) $this->argument('email'));
        $name = trim((string) $this->option('name'));

        if (User::where('email', $email)->exists()) {
            $this->error("Pengguna dengan email {$email} sudah terdaftar.");

            return self::FAILURE;
        }

        $password = (string) $this->secret('Password admin');

        $validator = Validator::make([
            'email' => $email,
            'name' => $name,
            'password' => $password,
        ], [
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', Password::defaults()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        Role::findOrCreate('admin_tu', 'web');

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'email_verified_at' => now(),
            'must_change_password' => false,
        ]);

        $user->assignRole('admin_tu');

        audit('admin.created', $user, ['email' => $user->email], $user->id);

        $this->info("Akun admin_tu berhasil dibuat untuk {$user->email}.");

        return self::SUCCESS;
    }
}

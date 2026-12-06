<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['admin_tu', 'waka_kurikulum', 'guru', 'siswa'];

        foreach ($roles as $role) {
            Role::findOrCreate($role, 'web');
        }
    }
}

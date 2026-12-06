<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            DemoSeeder::class,
        ]);
    }
}

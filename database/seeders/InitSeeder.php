<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class InitSeeder extends Seeder
{
    public function run(): void
    {
        // roles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $recep = Role::firstOrCreate(['name' => 'recepcionista']);

        // admin user
        $user = User::firstOrCreate(
            ['email' => 'admin@lodge.test'],
            ['name' => 'Admin', 'password' => bcrypt('12345678')]
        );

        $user->assignRole($admin);
    }
}


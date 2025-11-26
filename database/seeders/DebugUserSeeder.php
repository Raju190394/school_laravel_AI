<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DebugUserSeeder extends Seeder
{
    public function run()
    {
        $user = User::firstOrCreate(
            ['email' => 'debug_admin@example.com'],
            [
                'name' => 'Debug Admin',
                'password' => Hash::make('password'),
            ]
        );

        $role = Role::where('name', 'admin')->first();
        if ($role) {
            $user->assignRole($role);
        }
    }
}

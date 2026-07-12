<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Staff User',    'email' => 'staff@test.com',    'role' => 'Staff'],
            ['name' => 'yoga',    'email' => 'yoga@test.com',    'role' => 'Staff'],
            ['name' => 'SPV User',      'email' => 'spv@test.com',      'role' => 'SPV'],
            ['name' => 'Manager User',  'email' => 'manager@test.com',  'role' => 'Manager'],
            ['name' => 'Direktur User', 'email' => 'direktur@test.com', 'role' => 'Director'],
            ['name' => 'Finance User',  'email' => 'finance@test.com',  'role' => 'Finance'],
        ];

        foreach ($users as $u) {
            $role = Role::where('name', $u['role'])->first();
            User::firstOrCreate(
                ['email' => $u['email']],
                [
                    'name'     => $u['name'],
                    'password' => Hash::make('test123'),
                    'role_id'  => $role->id,
                ]
            );
        }
    }
}

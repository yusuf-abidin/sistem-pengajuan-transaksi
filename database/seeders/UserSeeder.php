<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Staff 1',
                'email' => 'staff@test.com',
                'password' => \Hash::make('staff123'),
                'role_id' => Role::where('slug', 'staff')->first()->id
            ],
            [
                'name' => 'Supervisor 1',
                'email' => 'supervisor@test.com',
                'password' => \Hash::make('supervisor123'),
                'role_id' => Role::where('slug', 'supervisor')->first()->id
            ],
            [
                'name' => 'Manager 1',
                'email' => 'manager@test.com',
                'password' => \Hash::make('manager123'),
                'role_id' => Role::where('slug', 'manager')->first()->id
            ],
            [
                'name' => 'Direktur 1',
                'email' => 'direktur@test.com',
                'password' => \Hash::make('direktur123'),
                'role_id' => Role::where('slug', 'direktur')->first()->id
            ],
            [
                'name' => 'Finance 1',
                'email' => 'finance@test.com',
                'password' => \Hash::make('finance123'),
                'role_id' => Role::where('slug', 'finance')->first()->id
            ],
        ];

        foreach ($users as $user) {
            \App\Models\User::create($user);
        }
    }
}

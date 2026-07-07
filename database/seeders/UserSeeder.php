<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cari role Administrator
        $adminRole = \App\Models\Role::where('name', 'Administrator')->first();
        $warehouseStaffRole = \App\Models\Role::where('name', 'Warehouse Staff')->first();
        $managerRole = \App\Models\Role::where('name', 'Manager')->first();

        \App\Models\User::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'name' => 'Admin',
            'role_id' => $adminRole->id,
            'phone' => '081234567890',
            'email' => 'admin@test.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'remember_token' => \Illuminate\Support\Str::random(10),
        ]);

        \App\Models\User::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'name' => 'Budi',
            'role_id' => $warehouseStaffRole->id,
            'phone' => '081234567891',
            'email' => 'budi@test.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'remember_token' => \Illuminate\Support\Str::random(10),
        ]);

        \App\Models\User::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'name' => 'Andi',
            'role_id' => $managerRole->id,
            'phone' => '081234567892',
            'email' => 'andi@test.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'remember_token' => \Illuminate\Support\Str::random(10),
        ]);
    }
}

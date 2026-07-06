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
        \App\Models\User::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'name' => 'Admin',
            'role_id' => 1,
            'phone' => '081234567890',
            'email' => 'admin@test.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'remember_token' => \Illuminate\Support\Str::random(10),
        ]);

        \App\Models\User::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'name' => 'Budi',
            'role_id' => 2,
            'phone' => '081234567891',
            'email' => 'budi@test.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'remember_token' => \Illuminate\Support\Str::random(10),
        ]);

        \App\Models\User::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'name' => 'Andi',
            'role_id' => 3,
            'phone' => '081234567892',
            'email' => 'andi@test.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'remember_token' => \Illuminate\Support\Str::random(10),
        ]);
    }
}

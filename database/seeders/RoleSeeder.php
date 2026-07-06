<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['id' => \Illuminate\Support\Str::uuid(), 'name' => 'Administrator'],
            ['id' => \Illuminate\Support\Str::uuid(), 'name' => 'Warehouse Staff'],
            ['id' => \Illuminate\Support\Str::uuid(), 'name' => 'Manager'],
        ];

        foreach ($roles as $role) {
            \App\Models\Role::create($role);
        }
    }
}

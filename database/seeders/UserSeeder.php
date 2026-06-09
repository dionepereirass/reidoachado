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
        \App\Models\User::factory()->create([
            'name' => 'Admin do Sistema',
            'email' => 'admin@reidoachado.shop',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Editor do Sistema',
            'email' => 'editor@reidoachado.shop',
            'password' => bcrypt('password'),
            'role' => 'editor',
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Operador do Sistema',
            'email' => 'operador@reidoachado.shop',
            'password' => bcrypt('password'),
            'role' => 'operador',
        ]);
    }
}

<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
         \App\Models\User::factory(10)->create();

         \App\Models\User::factory()->create([
            'name' => 'Admin Desa',
            'email' => 'admin@desa.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081111111',
        ]);
    
        // Petugas
        \App\Models\User::factory()->create([
            'name' => 'Petugas Desa',
            'email' => 'petugas@desa.com',
            'password' => Hash::make('password'),
            'role' => 'petugas',
            'phone' => '081111112',
        ]);
    
        // Masyarakat
        \App\Models\User::factory()->create([
            'name' => 'Masyarakat Desa',
            'email' => 'masyarakat@desa.com',
            'password' => Hash::make('password'),
            'role' => 'masyarakat',
            'phone' => '081111113',
        ]);
    }
}

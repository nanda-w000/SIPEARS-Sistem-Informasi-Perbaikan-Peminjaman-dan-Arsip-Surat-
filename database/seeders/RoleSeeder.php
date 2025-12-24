<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role; // <-- Jangan lupa import Role

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat role untuk setiap modul
        Role::firstOrCreate(['name' => 'peminjam']);
        Role::firstOrCreate(['name' => 'admin-peminjaman']);
        Role::firstOrCreate(['name' => 'admin-service']);
        Role::firstOrCreate(['name' => 'admin-arsip']);
        Role::firstOrCreate(['name' => 'co-admin-arsip']);
        Role::firstOrCreate(['name' => 'user-arsip']);
    }
}
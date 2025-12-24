<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class ServiceAdminSeeder extends Seeder
{
    public function run()
    {
        $admin = User::create([
            'name' => 'Admin Service',
            'email' => 'admin@service.com',
            'password' => bcrypt('password'),
        ]);
        
        $admin->assignRole('admin-service');
    }
}

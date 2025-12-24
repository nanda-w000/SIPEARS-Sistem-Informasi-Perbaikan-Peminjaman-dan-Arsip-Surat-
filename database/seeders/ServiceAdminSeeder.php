<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class ServiceAdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'service@admin.com'],
            [
                'name' => 'Bambang Arliman AK',
                'nip' => '12345678',
                'password' => 'adminservice',
            ]
        );

        // Berikan peran 'admin-service' ke user tersebut
        $user->assignRole('admin-service');
    }
}
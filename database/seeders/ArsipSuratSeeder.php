<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use App\Models\Arsip\MailClassification; 
use App\Models\Arsip\LetterType;

class ArsipSuratSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        //Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        //Definisikan semua hak akses (permissions)
        $permissions = [
            'arsip view all',       // Melihat semua surat (termasuk Rahasia & Sangat Rahasia)
            'arsip view public',    // Hanya melihat surat 'Biasa'
            'arsip create',         // Menambah surat
            'arsip delete',         // Menghapus surat (soft delete / ke trash)
            'arsip manage trash',   // Mengelola trash (restore, force delete)
            'arsip manage users',   // Mengelola pengguna (CRUD, promote, demote)
            'arsip manage types',   // Mengelola Klasifikasi & Jenis Surat
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
            
        }

        //Role untuk User Arsip
        $userRole = Role::firstOrCreate(['name' => 'user-arsip']);
        $userRole->givePermissionTo([
            'arsip view public',
            'arsip create',
        ]);

        //Role untuk Co-Admin Arsip
        $coAdminRole = Role::firstOrCreate(['name' => 'co-admin-arsip']);
        $coAdminRole->givePermissionTo([
            'arsip view all',
            'arsip create',
            'arsip delete',
        ]);

        //Role untuk Admin Arsip (Super power)
        $adminRole = Role::firstOrCreate(['name' => 'admin-arsip']);
        $adminRole->givePermissionTo(Permission::all());

        //Reset cached roles and permissions
        //app()[PermissionRegistrar::class]->forgetCachedPermissions();

        //BUAT DATA KLASIFIKASI SURAT
        $classifications = [
            ['code' => 'B', 'name' => 'Biasa', 'is_default' => true],
            ['code' => 'R', 'name' => 'Rahasia', 'is_default' => true],
            ['code' => 'SR', 'name' => 'Sangat Rahasia', 'is_default' => true],
        ];
        foreach ($classifications as $classification) {
            MailClassification::firstOrCreate(['code' => $classification['code']], $classification);
        }

        //BUAT DATA JENIS SURAT
        $letterTypes = [
            ['code' => 'ND', 'name' => 'Nota Dinas', 'is_default' => true],
            ['code' => 'SPRIN', 'name' => 'Surat Perintah', 'is_default' => true],
            ['code' => 'ST', 'name' => 'Surat Telegram', 'is_default' => true],
            ['code' => 'Bratel', 'name' => 'Berita Telepon', 'is_default' => true],
            ['code' => 'SE', 'name' => 'Surat Edaran', 'is_default' => true],
            ['code' => 'SKep', 'name' => 'Surat Keputusan', 'is_default' => true],
            ['code' => 'Kep', 'name' => 'Keputusan', 'is_default' => true],
            ['code' => 'K', 'name' => 'Konfidensial', 'is_default' => true],
        ];
        foreach ($letterTypes as $type) {
            LetterType::firstOrCreate(['code' => $type['code']], $type);
        }
        
        //BUAT PERMISSIONS
        $permissions = [
            'arsip view all', 'arsip view public', 'arsip create', 'arsip delete',
            'arsip manage trash', 'arsip manage users', 'arsip manage types',
        ];
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        //BUAT ROLES DAN BERIKAN PERMISSIONS
        Role::firstOrCreate(['name' => 'user-arsip'])->givePermissionTo(['arsip view public', 'arsip create']);
        Role::firstOrCreate(['name' => 'co-admin-arsip'])->givePermissionTo(['arsip view all', 'arsip create', 'arsip delete']);
        Role::firstOrCreate(['name' => 'admin-arsip'])->givePermissionTo(Permission::all());
    
    }
}
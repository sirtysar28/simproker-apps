<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

/**
 * Membuat role-role yang digunakan oleh SIMPROKER:
 * - super_admin: akses penuh, kelola user
 * - admin: supervisor, verifikasi pekerjaan, kelola master data
 * - pic: pelaksana pekerjaan, update progress
 * - viewer: management, hanya lihat dashboard & laporan
 */
class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('roles')) {
            $this->command->error('❌ Tabel roles belum dibuat! Jalankan migration terlebih dahulu.');
            return;
        }

        try {
            app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

            // Buat roles sesuai kebutuhan SIMPROKER
            $roles = [
                'super_admin' => 'Super Admin — akses penuh termasuk kelola user',
                'admin'       => 'Admin / Supervisor — verifikasi pekerjaan, master data',
                'pic'         => 'PIC / Pelaksana — mengerjakan pekerjaan',
                'viewer'      => 'Viewer / Management — monitoring & laporan',
            ];

            foreach ($roles as $name => $desc) {
                \Spatie\Permission\Models\Role::firstOrCreate(
                    ['name' => $name],
                    ['guard_name' => 'web']
                );
                $this->command->info("✅ Role: {$name}");
            }

            $this->command->info('✅ Roles seeded successfully!');

        } catch (\Exception $e) {
            $this->command->error('❌ Error: ' . $e->getMessage());
        }
    }
}

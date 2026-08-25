<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Region;
use App\Models\WorkType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // CEK STRUKTUR TABEL
        $this->checkStructure();

        // Divisi
        $departments = [
            ['code' => 'IT', 'name' => 'Teknologi Informasi'],
            ['code' => 'NET', 'name' => 'Jaringan & Komunikasi'],
            ['code' => 'MTC', 'name' => 'Maintenance'],
            ['code' => 'GA', 'name' => 'General Affairs'],
            ['code' => 'PROJ', 'name' => 'Project & Development'],
        ];
        
        foreach ($departments as $d) {
            Department::updateOrCreate(
                ['code' => $d['code']], 
                ['code' => $d['code'], 'name' => $d['name']]
            );
        }
        $this->command->info('✅ Departments seeded: ' . count($departments));

        // Jenis Pekerjaan
        $workTypes = [
            ['code' => 'MNT', 'name' => 'Maintenance', 'description' => 'Pemeliharaan berkala'],
            ['code' => 'INS', 'name' => 'Instalasi', 'description' => 'Pemasangan perangkat/sistem'],
            ['code' => 'SRV', 'name' => 'Survey', 'description' => 'Survei lokasi/kebutuhan'],
            ['code' => 'RPR', 'name' => 'Perbaikan', 'description' => 'Perbaikan kerusakan'],
            ['code' => 'CHK', 'name' => 'Pemeriksaan', 'description' => 'Inspeksi dan audit'],
            ['code' => 'PRC', 'name' => 'Pengadaan', 'description' => 'Procurement'],
            ['code' => 'BLD', 'name' => 'Pembangunan', 'description' => 'Konstruksi/pembangunan'],
            ['code' => 'OTH', 'name' => 'Lainnya', 'description' => 'Pekerjaan lainnya'],
        ];
        
        foreach ($workTypes as $t) {
            WorkType::updateOrCreate(
                ['code' => $t['code']], 
                $t
            );
        }
        $this->command->info('✅ Work Types seeded: ' . count($workTypes));

        // ============================================
        // REGIONS - TAMBAHKAN PENGECEKAN
        // ============================================
        if (Schema::hasTable('regions')) {
            $regions = [
                ['code' => 'JK-S', 'province' => 'DKI Jakarta', 'city' => 'Jakarta Selatan'],
                ['code' => 'JK-P', 'province' => 'DKI Jakarta', 'city' => 'Jakarta Pusat'],
                ['code' => 'JK-T', 'province' => 'DKI Jakarta', 'city' => 'Jakarta Timur'],
                ['code' => 'JK-B', 'province' => 'DKI Jakarta', 'city' => 'Jakarta Barat'],
                ['code' => 'JK-U', 'province' => 'DKI Jakarta', 'city' => 'Jakarta Utara'],
                ['code' => 'BGR', 'province' => 'Jawa Barat', 'city' => 'Bogor'],
                ['code' => 'DPK', 'province' => 'Jawa Barat', 'city' => 'Depok'],
                ['code' => 'TNG', 'province' => 'Banten', 'city' => 'Tangerang'],
                ['code' => 'BKS', 'province' => 'Jawa Barat', 'city' => 'Bekasi'],
            ];
            
            foreach ($regions as $r) {
                Region::updateOrCreate(
                    ['code' => $r['code']], 
                    $r
                );
            }
            $this->command->info('✅ Regions seeded: ' . count($regions));
        } else {
            $this->command->warn('⚠️  Tabel regions tidak ditemukan, skip seeding regions');
        }
        
        $this->command->info('🎉 All master data seeded successfully!');
    }

    private function checkStructure(): void
    {
        $tables = ['departments', 'work_types', 'regions'];
        
        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                $columns = Schema::getColumnListing($table);
                $this->command->info("📋 {$table}: " . implode(', ', $columns));
            } else {
                $this->command->warn("⚠️  Tabel {$table} tidak ditemukan, akan dibuat...");
            }
        }
    }
}
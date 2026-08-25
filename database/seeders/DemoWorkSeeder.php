<?php

namespace Database\Seeders;

use App\Enums\WorkPriority;
use App\Enums\WorkStatus;
use App\Models\ActivityLog;
use App\Models\User;
use App\Models\Work;
use App\Models\WorkProgress;
use App\Models\WorkVerification;
use App\Models\WorkType;
use App\Models\Department;
use App\Models\Region;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DemoWorkSeeder extends Seeder
{
    public function run(): void
    {
        // CEK APAKAH TABEL YANG DIBUTUHKAN ADA
        if (!$this->checkRequiredTables()) {
            return;
        }

        // CEK KOLOM DI TABEL WORKS
        $workColumns = Schema::getColumnListing('works');
        $this->command->info('📋 Kolom works: ' . implode(', ', $workColumns));

        // CEK APAKAH work_number ADA
        if (!in_array('work_number', $workColumns)) {
            $this->command->error('❌ Kolom work_number tidak ditemukan di tabel works!');
            $this->command->info('💡 Jalankan: php artisan make:migration add_work_number_to_works_table');
            $this->command->info('💡 Kemudian: php artisan migrate');
            return;
        }

        // CEK ROLE YANG ADA
        $availableRoles = \Spatie\Permission\Models\Role::pluck('name')->toArray();
        $this->command->info('📋 Available roles: ' . implode(', ', $availableRoles));

        // Tentukan role yang akan digunakan
        $picRoleName = in_array('pic', $availableRoles) ? 'pic' : (in_array('staff', $availableRoles) ? 'staff' : null);
        $adminRoleName = in_array('admin', $availableRoles) ? 'admin' : (in_array('manager', $availableRoles) ? 'manager' : null);
        $superAdminRoleName = in_array('super_admin', $availableRoles) ? 'super_admin' : (in_array('admin', $availableRoles) ? 'admin' : null);

        if (!$picRoleName) {
            $this->command->error('❌ Tidak ada role yang sesuai untuk PIC!');
            return;
        }

        // Ambil user berdasarkan role
        $pics = User::role($picRoleName)->get();
        $supervisor = $adminRoleName ? User::role($adminRoleName)->first() : null;
        $creator = $superAdminRoleName ? User::role($superAdminRoleName)->first() : ($supervisor ?? $pics->first());

        if ($pics->isEmpty()) {
            $this->command->warn('⚠️  Tidak ada user dengan role PIC/Staff, buat user terlebih dahulu!');
            $this->command->info('💡 Jalankan: php artisan db:seed --class=UserSeeder');
            return;
        }

        if (!$supervisor) {
            $this->command->warn('⚠️  Tidak ada supervisor (role admin/manager), akan menggunakan user pertama sebagai creator');
            $supervisor = $pics->first();
        }

        if (!$creator) {
            $creator = $pics->first();
        }

        $this->command->info('✅ PIC count: ' . $pics->count());
        $this->command->info('✅ Supervisor: ' . ($supervisor ? $supervisor->name : 'None'));
        $this->command->info('✅ Creator: ' . ($creator ? $creator->name : 'None'));

        // Data templates
        $templates = [
            ['Perbaikan Jaringan Area A', 'Perbaikan kabel fiber optic yang terputus di area A', 'RPR', 'NET', 'JK-S', -6.2416, 106.8009, 'Gedung A, Lt. 3'],
            ['Instalasi CCTV Parkir', 'Pemasangan 8 unit CCTV area parkir', 'INS', 'GA', 'JK-S', -6.2295, 106.8127, 'Area Parkir Utama'],
            ['Maintenance Server Bulanan', 'Pemeliharaan rutin server produksi', 'MNT', 'IT', 'JK-P', -6.1754, 106.8272, 'Data Center'],
            ['Survey Lokasi Cabang Baru', 'Survey kesiapan lokasi cabang Depok', 'SRV', 'PROJ', 'DPK', -6.4025, 106.8295, 'Jl. Margonda Raya'],
            ['Pemeriksaan UPS Ruang Server', 'Inspeksi kondisi UPS dan baterai', 'CHK', 'IT', 'JK-P', -6.1810, 106.8286, 'Ruang UPS'],
            ['Perbaikan AC Ruang Kerja', 'Perbaikan AC split yang tidak dingin', 'RPR', 'MTC', 'JK-T', -6.1944, 106.8729, 'Ruang Kerja Lt. 2'],
            ['Pengadaan Perangkat Jaringan', 'Proses pengadaan switch dan router baru', 'PRC', 'IT', 'JK-B', -6.1447, 106.7982, 'Gudang IT'],
            ['Pembangunan Shelter Generator', 'Pembangunan shelter untuk generator baru', 'BLD', 'PROJ', 'TNG', -6.1783, 106.6319, 'Sisi Barat Gedung'],
            ['Instalasi Access Point Lt. 4', 'Pemasangan 4 access point tambahan', 'INS', 'NET', 'JK-S', -6.2352, 106.8048, 'Lt. 4'],
            ['Maintenance Genset', 'Service rutin generator set 500 kVA', 'MNT', 'MTC', 'BKS', -6.2382, 106.9755, 'Ruang Genset'],
            ['Survey Kabel Underground', 'Survey jalur kabel bawah tanah Bogor', 'SRV', 'NET', 'BGR', -6.5950, 106.8165, 'Jalur Bogor Timur'],
            ['Perbaikan Pintu Otomatis', 'Perbaikan sensor pintu otomatis lobby', 'RPR', 'GA', 'JK-U', -6.1256, 106.8562, 'Lobby Utama'],
            ['Pemeriksaan Instalasi Listrik', 'Audit instalasi listrik panel utama', 'CHK', 'MTC', 'JK-T', -6.2088, 106.8451, 'Panel Utama'],
            ['Instalasi Jaringan Cabang', 'Setup jaringan cabang baru Bekasi', 'INS', 'NET', 'BKS', -6.2607, 106.9810, 'Cabang Bekasi'],
            ['Maintenance Sistem CCTV', 'Pengecekan 32 kamera existing', 'MNT', 'GA', 'JK-B', -6.1403, 106.8206, 'Seluruh Area'],
            ['Perbaikan UPS Kantor', 'Penggantian modul UPS rusak', 'RPR', 'IT', 'DPK', -6.3912, 106.8230, 'Ruang IT'],
            ['Pembangunan Ruang Server Baru', 'Konstruksi ruang server lantai dasar', 'BLD', 'PROJ', 'JK-S', -6.2468, 106.7991, 'Lt. Dasar'],
            ['Survey Kebutuhan Bandwidth', 'Analisis kebutuhan bandwidth kantor', 'SRV', 'IT', 'TNG', -6.2203, 106.6605, 'Kantor Pusat'],
            ['Instalasi Fire Alarm', 'Pemasangan sistem fire alarm gedung B', 'INS', 'PROJ', 'JK-P', -6.1696, 106.8187, 'Gedung B'],
            ['Maintenance Lift Gedung', 'Service rutin 4 unit lift', 'MNT', 'GA', 'JK-U', -6.1320, 106.8407, 'Lift 1-4'],
            ['Perbaikan Kabel Fiber Optic', 'Splicing kabel FO jalur utara', 'RPR', 'NET', 'BGR', -6.5747, 106.8274, 'Jalur Utara'],
            ['Pengadaan Unit AC Baru', 'Pengadaan 6 unit AC untuk ruang meeting', 'PRC', 'GA', 'JK-S', -6.2289, 106.7972, 'Ruang Meeting'],
            ['Pemeriksaan Sistem Proteksi Petir', 'Audit sistem penangkal petir', 'CHK', 'MTC', 'BKS', -6.2460, 106.9920, 'Atap Gedung'],
            ['Instalasi Sistem Antrian', 'Pemasangan sistem antrian digital', 'INS', 'IT', 'JK-T', -6.2000, 106.8600, 'Lobby Layanan'],
            ['Maintenance UPS Data Center', 'Penggantian baterai UPS data center', 'MNT', 'IT', 'JK-P', -6.1710, 106.8260, 'Data Center'],
            ['Pembangunan Kanopi Parkir', 'Konstruksi kanopi parkir belakang', 'BLD', 'PROJ', 'DPK', -6.4100, 106.8200, 'Parkir Belakang'],
            ['Perbaikan Jaringan Area C', 'Perbaikan switch rusak area C', 'RPR', 'NET', 'JK-B', -6.1550, 106.7900, 'Area C'],
            ['Survey Lokasi Tower', 'Survey calon lokasi tower komunikasi', 'SRV', 'NET', 'TNG', -6.1900, 106.6500, 'Perimeter Timur'],
            ['Instalasi Pintu Akses Kartu', 'Pemasangan door access system', 'INS', 'GA', 'JK-S', -6.2400, 106.8100, 'Pintu Utama'],
            ['Maintenance Sistem Broadcast', 'Pengecekan sistem paging/broadcast', 'MNT', 'GA', 'JK-U', -6.1300, 106.8500, 'Seluruh Gedung'],
        ];

        $statuses = [
            'selesai', 'selesai', 'selesai', 'dalam_proses', 'dalam_proses', 'dalam_proses',
            'dalam_proses', 'dalam_proses', 'dalam_proses', 'menunggu_verifikasi',
            'menunggu_verifikasi', 'pending', 'ditugaskan', 'ditugaskan', 'belum_dimulai',
            'menunggu_penugasan', 'draft', 'dalam_proses', 'selesai', 'dalam_proses',
            'pending', 'selesai', 'dalam_proses', 'ditugaskan', 'selesai',
            'dalam_proses', 'menunggu_verifikasi', 'ditugaskan', 'dalam_proses', 'selesai',
        ];

        $i = 0;
        $createdCount = 0;
        $skippedCount = 0;

        foreach ($templates as $index => $t) {
            try {
                [$title, $desc, $typeCode, $deptCode, $regionCode, $lat, $lng, $locName] = $t;
                
                // Get models dengan pengecekan
                $workType = WorkType::where('code', $typeCode)->first();
                $department = Department::where('code', $deptCode)->first();
                $region = Region::where('code', $regionCode)->first();

                // Skip jika data master tidak lengkap
                if (!$workType || !$department || !$region) {
                    $this->command->warn("⚠️  Skip: Data master tidak lengkap untuk {$title}");
                    $skippedCount++;
                    continue;
                }

                // Status
                $statusString = $statuses[$index % count($statuses)];
                $status = WorkStatus::tryFrom($statusString);
                
                if (!$status) {
                    $this->command->warn("⚠️  Status tidak valid: {$statusString}");
                    $skippedCount++;
                    continue;
                }

                $pic = $pics[$index % $pics->count()];
                $daysAgo = random_int(5, 90);
                $startOffset = random_int(1, 10);

                $progress = match ($status) {
                    WorkStatus::Selesai, WorkStatus::MenungguVerifikasi => 100,
                    WorkStatus::Draft, WorkStatus::MenungguPenugasan, WorkStatus::Ditugaskan, WorkStatus::BelumDimulai => 0,
                    WorkStatus::Pending => random_int(20, 70),
                    default => random_int(10, 90),
                };

                $statusNeedsPic = !in_array($status, [WorkStatus::Draft, WorkStatus::MenungguPenugasan]);
                $targetPast = in_array($status, [WorkStatus::DalamProses, WorkStatus::Pending, WorkStatus::MenungguVerifikasi])
                    && $index % 4 === 0;

                // Generate work number
                $year = now()->year;
                $lastWork = Work::whereYear('created_at', $year)->orderBy('id', 'desc')->first();
                $lastNumber = $lastWork ? (int) substr($lastWork->work_number, -6) : 0;
                $newNumber = str_pad((string) ($lastNumber + 1), 6, '0', STR_PAD_LEFT);
                $workNumber = 'SIMPROKER-' . $year . '-' . $newNumber;

                // Siapkan data work
                $workData = [
                    'work_number' => $workNumber,
                    'title' => $title,
                    'description' => $desc,
                    'work_type_id' => $workType->id,
                    'department_id' => $department->id,
                    'created_by' => $creator->id,
                    'start_date' => now()->subDays($daysAgo)->toDateString(),
                    'status' => $status->value,
                    'is_active' => true,
                    'created_at' => now()->subDays($daysAgo + $startOffset),
                    'updated_at' => now()->subDays(random_int(0, 3)),
                ];

                // Tambahkan field opsional jika ada di tabel
                if (in_array('region_id', $workColumns)) {
                    $workData['region_id'] = $region->id;
                }
                if (in_array('pic_user_id', $workColumns)) {
                    $workData['pic_user_id'] = $statusNeedsPic ? $pic->id : null;
                }
                if (in_array('priority', $workColumns)) {
                    $workData['priority'] = WorkPriority::cases()[array_rand(WorkPriority::cases())];
                }
                if (in_array('progress', $workColumns)) {
                    $workData['progress'] = $progress;
                }
                if (in_array('location_name', $workColumns)) {
                    $workData['location_name'] = $locName;
                }
                if (in_array('address', $workColumns)) {
                    $workData['address'] = $locName . ', ' . ($region->city ?? '');
                }
                if (in_array('latitude', $workColumns)) {
                    $workData['latitude'] = $lat + (mt_rand(-100, 100) / 10000);
                }
                if (in_array('longitude', $workColumns)) {
                    $workData['longitude'] = $lng + (mt_rand(-100, 100) / 10000);
                }
                if (in_array('target_date', $workColumns)) {
                    $workData['target_date'] = $targetPast
                        ? now()->subDays(random_int(1, 15))->toDateString()
                        : now()->addDays(random_int(5, 40))->toDateString();
                }
                if (in_array('started_at', $workColumns) && $statusNeedsPic) {
                    $workData['started_at'] = now()->subDays($daysAgo - 1);
                }
                if (in_array('completed_at', $workColumns) && $status === WorkStatus::Selesai) {
                    $workData['completed_at'] = now()->subDays(random_int(0, 10));
                }
                if (in_array('source', $workColumns)) {
                    $workData['source'] = 'manual';
                }

                // Hanya gunakan kolom yang ada di tabel
                $filteredData = array_intersect_key($workData, array_flip($workColumns));
                
                // Buat work
                $work = Work::create($filteredData);

                $this->command->info("✅ Work created: {$work->work_number} - {$work->title}");

                // Riwayat progress untuk pekerjaan yang sudah berjalan
                if ($progress > 0 && $statusNeedsPic && Schema::hasTable('work_progress')) {
                    $steps = [10, 25, 40, 60, 80, 100];
                    $history = array_filter($steps, fn ($s) => $s <= $progress);
                    $stepIndex = 0;
                    foreach (array_values($history) as $step) {
                        if ($stepIndex < count($history) - 1 || $step === 100) {
                            $progressData = [
                                'work_id' => $work->id,
                                'user_id' => $pic->id,
                                'progress' => $step,
                                'description' => match (true) {
                                    $step <= 25 => 'Survey lokasi & persiapan material',
                                    $step <= 50 => 'Pengerjaan tahap awal selesai',
                                    $step <= 75 => 'Pengerjaan tahap utama berjalan',
                                    $step < 100 => 'Finishing & testing',
                                    default => 'Pekerjaan selesai dikerjakan',
                                },
                                'created_at' => now()->subDays($daysAgo - $stepIndex - 1),
                            ];
                            
                            // Tambahkan latitude/longitude jika ada
                            if (in_array('latitude', Schema::getColumnListing('work_progress'))) {
                                $progressData['latitude'] = $workData['latitude'] ?? null;
                            }
                            if (in_array('longitude', Schema::getColumnListing('work_progress'))) {
                                $progressData['longitude'] = $workData['longitude'] ?? null;
                            }
                            if (in_array('accuracy', Schema::getColumnListing('work_progress'))) {
                                $progressData['accuracy'] = random_int(5, 25);
                            }
                            
                            WorkProgress::create($progressData);
                        }
                        $stepIndex++;
                    }
                }

                // Verifikasi untuk yang selesai
                if ($status === WorkStatus::Selesai && $supervisor && Schema::hasTable('work_verifications')) {
                    WorkVerification::create([
                        'work_id' => $work->id,
                        'verified_by' => $supervisor->id,
                        'status' => 'approved',
                        'notes' => 'Pekerjaan sesuai spesifikasi. Terima kasih.',
                        'created_at' => $work->completed_at ?? now(),
                    ]);
                }

                // Activity Log - Create
                if (Schema::hasTable('activity_logs')) {
                    ActivityLog::create([
                        'user_id' => $creator->id,
                        'action' => 'create',
                        'module' => 'works',
                        'description' => "Membuat pekerjaan {$work->work_number} — {$work->title}.",
                        'work_id' => $work->id,
                        'created_at' => $work->created_at,
                    ]);

                    // Activity Log - Assign
                    if ($statusNeedsPic) {
                        ActivityLog::create([
                            'user_id' => $creator->id,
                            'action' => 'assign',
                            'module' => 'works',
                            'description' => "Menugaskan {$pic->name} sebagai PIC pekerjaan {$work->work_number}.",
                            'work_id' => $work->id,
                            'created_at' => $work->created_at->addHour(),
                        ]);
                    }
                }

                $createdCount++;
                $i++;

            } catch (\Exception $e) {
                $this->command->error("❌ Error creating work '{$templates[$index][0]}': " . $e->getMessage());
                $skippedCount++;
                continue;
            }
        }

        $this->command->info("✅ Demo works seeded: {$createdCount} created, {$skippedCount} skipped");
    }

    private function checkRequiredTables(): bool
    {
        $requiredTables = ['works'];
        $allExist = true;

        foreach ($requiredTables as $table) {
            if (!Schema::hasTable($table)) {
                $this->command->error("❌ Tabel {$table} tidak ditemukan!");
                $allExist = false;
            }
        }

        if (!$allExist) {
            $this->command->info('💡 Jalankan migration terlebih dahulu: php artisan migrate');
            return false;
        }

        return true;
    }
}
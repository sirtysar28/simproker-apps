<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('users') || !Schema::hasTable('model_has_roles')) {
            $this->command->error('❌ Tabel users atau roles belum siap.');
            return;
        }

        $availableRoles = Role::pluck('name')->toArray();
        $this->command->info('📋 Available roles: ' . implode(', ', $availableRoles));

        // Fallback: jika role SIMPROKER belum ada, buat manual
        $requiredRoles = ['super_admin', 'admin', 'pic', 'viewer'];
        foreach ($requiredRoles as $r) {
            if (!in_array($r, $availableRoles)) {
                Role::firstOrCreate(['name' => $r, 'guard_name' => 'web']);
                $this->command->warn("⚠️  Role {$r} belum ada, dibuat otomatis.");
            }
        }
        $availableRoles = Role::pluck('name')->toArray();

        $it  = Department::where('code', 'IT')->first();
        $net = Department::where('code', 'NET')->first();
        $mtc = Department::where('code', 'MTC')->first();

        $users = [
            [
                'name'         => 'Super Admin',
                'username'     => 'admin',
                'email'        => 'admin@simproker.test',
                'password'     => 'password',
                'role'         => 'super_admin',
                'department_id'=> $it?->id,
                'position'     => 'System Administrator',
                'phone'        => '081200000001',
            ],
            [
                'name'         => 'Andi Pratama',
                'username'     => 'supervisor',
                'email'        => 'supervisor@simproker.test',
                'password'     => 'password',
                'role'         => 'admin',
                'department_id'=> $net?->id,
                'position'     => 'Supervisor Jaringan',
                'phone'        => '081200000002',
            ],
            [
                'name'         => 'Budi Santoso',
                'username'     => 'budi',
                'email'        => 'budi@simproker.test',
                'password'     => 'password',
                'role'         => 'pic',
                'department_id'=> $net?->id,
                'position'     => 'Teknisi Jaringan',
                'phone'        => '081200000003',
            ],
            [
                'name'         => 'Citra Maharani',
                'username'     => 'citra',
                'email'        => 'citra@simproker.test',
                'password'     => 'password',
                'role'         => 'pic',
                'department_id'=> $it?->id,
                'position'     => 'IT Support',
                'phone'        => '081200000004',
            ],
            [
                'name'         => 'Dedi Kurniawan',
                'username'     => 'dedi',
                'email'        => 'dedi@simproker.test',
                'password'     => 'password',
                'role'         => 'pic',
                'department_id'=> $mtc?->id,
                'position'     => 'Teknisi Maintenance',
                'phone'        => '081200000005',
            ],
            [
                'name'         => 'Eko Nugroho',
                'username'     => 'eko',
                'email'        => 'eko@simproker.test',
                'password'     => 'password',
                'role'         => 'pic',
                'department_id'=> $mtc?->id,
                'position'     => 'Teknisi Lapangan',
                'phone'        => '081200000006',
            ],
            [
                'name'         => 'Management',
                'username'     => 'viewer',
                'email'        => 'viewer@simproker.test',
                'password'     => 'password',
                'role'         => 'viewer',
                'department_id'=> $it?->id,
                'position'     => 'Management',
                'phone'        => '081200000007',
            ],
        ];

        foreach ($users as $u) {
            $roleName = $u['role'];

            $userData = [
                'name'         => $u['name'],
                'username'     => $u['username'],
                'email'        => $u['email'],
                'password'     => Hash::make($u['password']),
                'department_id'=> $u['department_id'],
                'position'     => $u['position'],
                'phone'        => $u['phone'],
                'is_active'    => true,
            ];

            $user = User::updateOrCreate(
                ['email' => $u['email']],
                $userData
            );

            if (in_array($roleName, $availableRoles)) {
                $user->syncRoles([$roleName]);
                $this->command->info("✅ {$user->name} → role: {$roleName}");
            } else {
                // Fallback ke pic
                $user->syncRoles(['pic']);
                $this->command->warn("⚠️  Role {$roleName} tidak ada, {$user->name} → role: pic");
            }
        }

        $this->command->info('✅ Users seeded successfully!');
    }
}

<?php

namespace Tests;

use App\Models\Department;
use App\Models\WorkType;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Buat user dengan role tertentu + master data dasar.
     */
    protected function createUser(string $role, array $attributes = []): User
    {
        $user = User::factory()->create(array_merge([
            'department_id' => Department::query()->first()?->id,
        ], $attributes));

        $user->assignRole($role);

        return $user->fresh();
    }

    protected function superAdmin(array $attributes = []): User
    {
        return $this->createUser('super_admin', $attributes);
    }

    protected function admin(array $attributes = []): User
    {
        return $this->createUser('admin', $attributes);
    }

    protected function pic(array $attributes = []): User
    {
        return $this->createUser('pic', $attributes);
    }

    protected function viewer(array $attributes = []): User
    {
        return $this->createUser('viewer', $attributes);
    }

    /**
     * Pastikan master data minimal tersedia (divisi & jenis pekerjaan).
     */
    protected function ensureMasterData(): void
    {
        if (Department::query()->count() === 0) {
            Department::create(['code' => 'IT', 'name' => 'Teknologi Informasi', 'is_active' => true]);
        }
        if (WorkType::query()->count() === 0) {
            WorkType::create(['code' => 'MNT', 'name' => 'Maintenance', 'is_active' => true]);
        }
    }

    /**
     * Payload pekerjaan valid untuk create/update.
     */
    protected function validWorkPayload(array $overrides = []): array
    {
        $this->ensureMasterData();

        return array_merge([
            'title' => 'Perbaikan Jaringan Area A',
            'description' => 'Deskripsi uji coba',
            'work_type_id' => WorkType::query()->first()->id,
            'department_id' => Department::query()->first()->id,
            'priority' => 'normal',
            'address' => 'Jl. Sudirman No. 1, Jakarta',
            'latitude' => -6.2088,
            'longitude' => 106.8456,
            'start_date' => now()->toDateString(),
            'target_date' => now()->addDays(7)->toDateString(),
        ], $overrides);
    }
}

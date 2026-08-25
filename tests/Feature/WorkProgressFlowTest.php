<?php

namespace Tests\Feature;

use App\Models\Work;
use App\Models\WorkLocation;
use App\Models\WorkProgress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkProgressFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
    }

    private function assignedWork(): array
    {
        $pic = $this->pic();
        $work = Work::create($this->validWorkPayload([
            'work_number' => 'SPK-2026-000100',
            'pic_user_id' => $pic->id,
            'status' => 'ditugaskan',
            'created_by' => $this->admin()->id,
        ]));

        return [$work, $pic];
    }

    public function test_pic_memulai_pekerjaan(): void
    {
        [$work, $pic] = $this->assignedWork();

        $this->actingAs($pic)->post("/works/{$work->id}/start")->assertRedirect();

        $work->refresh();
        $this->assertEquals('dalam_proses', $work->status->value);
        $this->assertNotNull($work->started_at);
    }

    public function test_update_progress_mencatat_history_gps_dan_status(): void
    {
        [$work, $pic] = $this->assignedWork();

        $this->actingAs($pic)->post("/works/{$work->id}/progress", [
            'progress' => 40,
            'description' => 'Material datang, mulai instalasi',
            'latitude' => -6.1751,
            'longitude' => 106.8650,
            'accuracy' => 12.5,
        ])->assertRedirect();

        $work->refresh();

        $this->assertEquals(40, $work->progress);
        $this->assertEquals('dalam_proses', $work->status->value);

        // Progress history tercatat
        $this->assertDatabaseHas('work_progress', [
            'work_id' => $work->id,
            'user_id' => $pic->id,
            'progress' => 40,
            'description' => 'Material datang, mulai instalasi',
        ]);

        // Lokasi GPS tercatat
        $this->assertDatabaseHas('work_locations', [
            'work_id' => $work->id,
            'user_id' => $pic->id,
            'location_type' => 'PROGRESS',
        ]);
    }

    public function test_progress_tidak_boleh_mundur(): void
    {
        [$work, $pic] = $this->assignedWork();
        $work->update(['progress' => 50, 'status' => 'dalam_proses']);

        $this->actingAs($pic)
            ->post("/works/{$work->id}/progress", ['progress' => 30])
            ->assertSessionHas('error');

        $this->assertEquals(50, $work->fresh()->progress);
    }

    public function test_progress_validasi_rentang(): void
    {
        [$work, $pic] = $this->assignedWork();

        $this->actingAs($pic)
            ->post("/works/{$work->id}/progress", ['progress' => 150])
            ->assertSessionHasErrors('progress');
    }

    public function test_checkin_mencatat_lokasi_dan_memulai_pekerjaan(): void
    {
        [$work, $pic] = $this->assignedWork();

        $this->actingAs($pic)->post("/works/{$work->id}/check-in", [
            'latitude' => -6.2000,
            'longitude' => 106.8100,
            'accuracy' => 8,
        ])->assertRedirect();

        $this->assertDatabaseHas('work_locations', [
            'work_id' => $work->id,
            'location_type' => 'CHECKIN',
        ]);

        $this->assertEquals('dalam_proses', $work->fresh()->status->value);
    }

    public function test_checkout_mencatat_lokasi(): void
    {
        [$work, $pic] = $this->assignedWork();

        $this->actingAs($pic)->post("/works/{$work->id}/check-out", [
            'latitude' => -6.2000,
            'longitude' => 106.8100,
        ])->assertRedirect();

        $this->assertDatabaseHas('work_locations', [
            'work_id' => $work->id,
            'location_type' => 'CHECKOUT',
        ]);
    }

    public function test_submit_verifikasi_membutuhkan_progress_100(): void
    {
        [$work, $pic] = $this->assignedWork();
        $work->update(['progress' => 80, 'status' => 'dalam_proses']);

        $this->actingAs($pic)
            ->post("/works/{$work->id}/submit-verification")
            ->assertSessionHas('error');

        $this->assertEquals('dalam_proses', $work->fresh()->status->value);
    }

    public function test_alur_lengkap_sampai_selesai(): void
    {
        [$work, $pic] = $this->assignedWork();
        $admin = $this->admin();

        // PIC: mulai
        $this->actingAs($pic)->post("/works/{$work->id}/start");
        // PIC: progress 100
        $this->actingAs($pic)->post("/works/{$work->id}/progress", [
            'progress' => 100,
            'description' => 'Pekerjaan selesai',
            'latitude' => -6.2,
            'longitude' => 106.8,
        ]);
        // PIC: submit verifikasi
        $this->actingAs($pic)->post("/works/{$work->id}/submit-verification");

        $work->refresh();
        $this->assertEquals('menunggu_verifikasi', $work->status->value);

        // Admin mendapat notifikasi
        $this->assertGreaterThan(0, $admin->unreadNotifications()->count());

        // Admin: approve
        $this->actingAs($admin)
            ->post("/works/{$work->id}/verify", ['decision' => 'approved', 'notes' => 'Sesuai'])
            ->assertRedirect();

        $work->refresh();
        $this->assertEquals('selesai', $work->status->value);
        $this->assertNotNull($work->completed_at);
        $this->assertDatabaseHas('work_verifications', [
            'work_id' => $work->id,
            'verified_by' => $admin->id,
            'status' => 'approved',
        ]);

        // PIC mendapat notifikasi hasil verifikasi
        $this->assertGreaterThan(0, $pic->notifications()->count());
    }

    public function test_reject_mengembalikan_ke_pic(): void
    {
        [$work, $pic] = $this->assignedWork();
        $admin = $this->admin();

        $work->update(['progress' => 100, 'status' => 'menunggu_verifikasi']);

        // Penolakan tanpa alasan gagal
        $this->actingAs($admin)
            ->post("/works/{$work->id}/verify", ['decision' => 'rejected'])
            ->assertSessionHas('error');

        // Dengan alasan berhasil
        $this->actingAs($admin)
            ->post("/works/{$work->id}/verify", ['decision' => 'rejected', 'notes' => 'Foto bukti tidak lengkap'])
            ->assertRedirect();

        $work->refresh();
        $this->assertEquals('ditolak', $work->status->value);
        $this->assertNull($work->completed_at);
    }

    public function test_pic_bisa_update_progress_setelah_ditolak(): void
    {
        [$work, $pic] = $this->assignedWork();
        $work->update(['progress' => 100, 'status' => 'ditolak']);

        // Setelah ditolak progress boleh "mundur" untuk rework
        $this->actingAs($pic)
            ->post("/works/{$work->id}/progress", ['progress' => 70, 'description' => 'Rework sesuai catatan'])
            ->assertRedirect();

        $this->assertEquals(70, $work->fresh()->progress);
    }

    public function test_pic_lain_tidak_bisa_update_progress(): void
    {
        [$work] = $this->assignedWork();
        $other = $this->pic(['username' => 'piclain']);

        $this->actingAs($other)
            ->post("/works/{$work->id}/progress", ['progress' => 50])
            ->assertStatus(403);
    }

    public function test_pic_tidak_bisa_memverifikasi(): void
    {
        [$work, $pic] = $this->assignedWork();
        $work->update(['progress' => 100, 'status' => 'menunggu_verifikasi']);

        $this->actingAs($pic)
            ->post("/works/{$work->id}/verify", ['decision' => 'approved'])
            ->assertStatus(403);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Work;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
    }

    public function test_pic_tidak_bisa_akses_master_data(): void
    {
        $pic = $this->pic();

        $this->actingAs($pic)->get('/master/users')->assertStatus(403);
        $this->actingAs($pic)->get('/master/departments')->assertStatus(403);
        $this->actingAs($pic)->get('/master/regions')->assertStatus(403);
        $this->actingAs($pic)->get('/master/work-types')->assertStatus(403);
    }

    public function test_pic_tidak_bisa_akses_activity_log_dan_integrasi(): void
    {
        $pic = $this->pic();

        $this->actingAs($pic)->get('/activity-logs')->assertStatus(403);
        $this->actingAs($pic)->get('/integration/google-form')->assertStatus(403);
    }

    public function test_pic_tidak_bisa_membuat_pekerjaan(): void
    {
        $this->actingAs($this->pic())
            ->post('/works', $this->validWorkPayload())
            ->assertStatus(403);
    }

    public function test_viewer_hanya_bisa_melihat(): void
    {
        $viewer = $this->viewer();

        // Bisa membaca
        $this->actingAs($viewer)->get('/works')->assertOk();
        $this->actingAs($viewer)->get('/monitoring/map')->assertOk();
        $this->actingAs($viewer)->get('/reports')->assertOk();

        // Tidak bisa mengubah
        $this->actingAs($viewer)->post('/works', $this->validWorkPayload())->assertStatus(403);
        $this->actingAs($viewer)->get('/master/users')->assertStatus(403);
    }

    public function test_admin_bisa_akses_manajemen(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/master/departments')->assertOk();
        $this->actingAs($admin)->get('/integration/google-form')->assertOk();
        $this->actingAs($admin)->get('/activity-logs')->assertOk();
    }

    public function test_hanya_super_admin_yang_bisa_kelola_user(): void
    {
        $this->actingAs($this->admin())->get('/master/users')->assertStatus(403);
        $this->actingAs($this->superAdmin())->get('/master/users')->assertOk();
    }

    public function test_pic_hanya_melihat_pekerjaannya_sendiri_di_index(): void
    {
        $picA = $this->pic(['username' => 'pica']);
        $picB = $this->pic(['username' => 'picb']);

        $workA = Work::create($this->validWorkPayload([
            'work_number' => 'SPK-2026-000001',
            'pic_user_id' => $picA->id,
            'status' => 'ditugaskan',
            'created_by' => $picA->id,
        ]));
        Work::create($this->validWorkPayload([
            'work_number' => 'SPK-2026-000002',
            'title' => 'Pekerjaan milik B',
            'pic_user_id' => $picB->id,
            'status' => 'ditugaskan',
            'created_by' => $picB->id,
        ]));

        $response = $this->actingAs($picA)->get('/works');

        $response->assertOk()
            ->assertSee($workA->title)
            ->assertDontSee('Pekerjaan milik B');
    }

    public function test_pic_tidak_bisa_melihat_detail_pekerjaan_orang_lain(): void
    {
        $picA = $this->pic(['username' => 'pica']);
        $picB = $this->pic(['username' => 'picb']);

        $workB = Work::create($this->validWorkPayload([
            'work_number' => 'SPK-2026-000003',
            'pic_user_id' => $picB->id,
            'status' => 'ditugaskan',
            'created_by' => $picB->id,
        ]));

        $this->actingAs($picA)->get("/works/{$workB->id}")->assertStatus(403);
    }

    public function test_hanya_super_admin_bisa_hapus_pekerjaan(): void
    {
        $work = Work::create($this->validWorkPayload([
            'work_number' => 'SPK-2026-000004',
            'status' => 'menunggu_penugasan',
            'created_by' => $this->admin()->id,
        ]));

        $this->actingAs($this->admin())->delete("/works/{$work->id}")->assertStatus(403);
        $this->assertDatabaseHas('works', ['id' => $work->id]);

        $this->actingAs($this->superAdmin())->delete("/works/{$work->id}")->assertRedirect();
        $this->assertDatabaseMissing('works', ['id' => $work->id]);
    }
}

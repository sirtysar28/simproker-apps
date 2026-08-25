<?php

namespace Tests\Feature;

use App\Models\Work;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
    }

    public function test_admin_membuat_pekerjaan_tanpa_pic(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post('/works', $this->validWorkPayload());

        $work = Work::query()->latest('id')->first();

        $response->assertRedirect("/works/{$work->id}");
        $this->assertEquals('menunggu_penugasan', $work->status->value);
        $this->assertEquals($admin->id, $work->created_by);
        $this->assertNotEmpty($work->work_number);
    }

    public function test_admin_membuat_pekerjaan_dengan_pic_otomatis_ditugaskan(): void
    {
        $pic = $this->pic();

        $this->actingAs($this->admin())
            ->post('/works', $this->validWorkPayload(['pic_user_id' => $pic->id]));

        $work = Work::query()->latest('id')->first();

        $this->assertEquals('ditugaskan', $work->status->value);
        $this->assertEquals($pic->id, $work->pic_user_id);
        $this->assertEquals(0, $work->progress);
    }

    public function test_validasi_form_pekerjaan(): void
    {
        $this->actingAs($this->admin())
            ->post('/works', ['title' => ''])
            ->assertSessionHasErrors(['title', 'work_type_id', 'department_id', 'priority']);
    }

    public function test_latitude_longitude_divalidasi_rentangnya(): void
    {
        $this->actingAs($this->admin())
            ->post('/works', $this->validWorkPayload(['latitude' => 999, 'longitude' => 999]))
            ->assertSessionHasErrors(['latitude', 'longitude']);
    }

    public function test_target_tanggal_harus_setelah_mulai(): void
    {
        $this->actingAs($this->admin())
            ->post('/works', $this->validWorkPayload([
                'start_date' => now()->addDays(7)->toDateString(),
                'target_date' => now()->toDateString(),
            ]))
            ->assertSessionHasErrors('target_date');
    }

    public function test_admin_mengedit_pekerjaan(): void
    {
        $work = Work::create($this->validWorkPayload([
            'work_number' => 'SPK-2026-000010',
            'status' => 'menunggu_penugasan',
            'created_by' => $this->admin()->id,
        ]));

        $this->actingAs($this->admin())
            ->put("/works/{$work->id}", $this->validWorkPayload(['title' => 'Judul Baru Setelah Edit']))
            ->assertRedirect("/works/{$work->id}");

        $this->assertDatabaseHas('works', ['id' => $work->id, 'title' => 'Judul Baru Setelah Edit']);
    }

    public function test_assign_pic_mengubah_status_dan_mengirim_notifikasi(): void
    {
        $admin = $this->admin();
        $pic = $this->pic();

        $work = Work::create($this->validWorkPayload([
            'work_number' => 'SPK-2026-000011',
            'status' => 'menunggu_penugasan',
            'created_by' => $admin->id,
        ]));

        $this->actingAs($admin)
            ->post("/works/{$work->id}/assign", ['pic_user_id' => $pic->id])
            ->assertRedirect();

        $work->refresh();
        $this->assertEquals('ditugaskan', $work->status->value);
        $this->assertEquals($pic->id, $work->pic_user_id);
        $this->assertGreaterThan(0, $pic->unreadNotifications()->count());
    }

    public function test_filter_dan_pencarian_pekerjaan(): void
    {
        $admin = $this->admin();
        $this->ensureMasterData();
        $typeId = \App\Models\WorkType::query()->first()->id;

        Work::create($this->validWorkPayload(['work_number' => 'SPK-2026-000020', 'title' => 'Instalasi CCTV Gudang', 'created_by' => $admin->id]));
        Work::create($this->validWorkPayload(['work_number' => 'SPK-2026-000021', 'title' => 'Perbaikan AC Kantor', 'work_type_id' => $typeId, 'created_by' => $admin->id]));

        $this->actingAs($admin)->get('/works?q=CCTV')->assertOk()->assertSee('Instalasi CCTV Gudang')->assertDontSee('Perbaikan AC Kantor');
        $this->actingAs($admin)->get('/works?q=SPK-2026-000021')->assertOk()->assertSee('Perbaikan AC Kantor');
    }
}

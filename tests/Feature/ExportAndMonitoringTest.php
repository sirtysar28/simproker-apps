<?php

namespace Tests\Feature;

use App\Models\Work;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportAndMonitoringTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
    }

    public function test_export_excel_menghasilkan_file_xlsx(): void
    {
        $admin = $this->admin();
        Work::create($this->validWorkPayload(['work_number' => 'SPK-2026-000300', 'created_by' => $admin->id]));

        $response = $this->actingAs($admin)
            ->get('/reports/export/excel?start_date=' . now()->startOfMonth()->toDateString() . '&end_date=' . now()->endOfMonth()->toDateString());

        $response->assertOk();
        $this->assertEquals(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            $response->headers->get('Content-Type')
        );
    }

    public function test_export_pdf_menghasilkan_file_pdf(): void
    {
        $admin = $this->admin();
        Work::create($this->validWorkPayload(['work_number' => 'SPK-2026-000301', 'created_by' => $admin->id]));

        $response = $this->actingAs($admin)
            ->get('/reports/export/pdf?start_date=' . now()->startOfMonth()->toDateString() . '&end_date=' . now()->endOfMonth()->toDateString());

        $response->assertOk();
        $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_detail_pekerjaan_pdf(): void
    {
        $admin = $this->admin();
        $work = Work::create($this->validWorkPayload(['work_number' => 'SPK-2026-000302', 'created_by' => $admin->id]));

        $response = $this->actingAs($admin)->get("/works/{$work->id}/pdf");

        $response->assertOk();
        $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_halaman_monitoring(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/monitoring/map')->assertOk();
        $this->actingAs($admin)->get('/monitoring/overdue')->assertOk();
        $this->actingAs($admin)->get('/monitoring/performance')->assertOk();
    }

    public function test_peta_menampilkan_pekerjaan_berkoordinat(): void
    {
        $admin = $this->admin();
        $work = Work::create($this->validWorkPayload([
            'work_number' => 'SPK-2026-000303',
            'status' => 'dalam_proses',
            'created_by' => $admin->id,
            'latitude' => -6.2088,
            'longitude' => 106.8456,
        ]));

        $response = $this->actingAs($admin)->get('/monitoring/map');

        $response->assertOk()->assertSee((string) $work->latitude);
    }

    public function test_pekerjaan_overdue_tampil_di_monitoring(): void
    {
        $admin = $this->admin();
        Work::create($this->validWorkPayload([
            'work_number' => 'SPK-2026-000304',
            'status' => 'dalam_proses',
            'created_by' => $admin->id,
            'target_date' => now()->subDays(5)->toDateString(),
        ]));

        $this->actingAs($admin)
            ->get('/monitoring/overdue')
            ->assertOk()
            ->assertSee('SPK-2026-000304');
    }

    public function test_dashboard_admin_dan_pic_render(): void
    {
        $admin = $this->admin();
        $pic = $this->pic();

        Work::create($this->validWorkPayload([
            'work_number' => 'SPK-2026-000305',
            'pic_user_id' => $pic->id,
            'status' => 'dalam_proses',
            'created_by' => $admin->id,
        ]));

        $this->actingAs($admin)->get('/dashboard')->assertOk();
        $this->actingAs($pic)->get('/dashboard')->assertOk()->assertSee('Pekerjaan Aktif');
    }

    public function test_dashboard_executive_untuk_viewer(): void
    {
        $this->actingAs($this->viewer())->get('/dashboard')->assertOk();
    }
}

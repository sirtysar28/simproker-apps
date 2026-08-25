<?php

namespace Tests\Feature;

use App\Models\GoogleFormSyncLog;
use App\Models\Setting;
use App\Models\Work;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GoogleFormIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
        $this->ensureMasterData();
    }

    public function test_webhook_tanpa_token_unauthorized(): void
    {
        $this->postJson('/webhooks/google-form', ['judul' => 'Test'])
            ->assertStatus(401);
    }

    public function test_webhook_dengan_token_salah_unauthorized(): void
    {
        Setting::set('google_form_webhook_token', 'token-rahasia');

        $this->postJson('/webhooks/google-form?token=salah', ['judul' => 'Test'])
            ->assertStatus(401);
    }

    public function test_webhook_valid_membuat_pekerjaan(): void
    {
        Setting::set('google_form_webhook_token', 'token-rahasia');

        $response = $this->postJson('/webhooks/google-form?token=token-rahasia', [
            'data' => [
                'judul' => 'Pemasangan Router Cabang',
                'deskripsi' => 'Permintaan dari form',
                'jenis_pekerjaan' => 'Instalasi',
                'divisi' => 'Jaringan & Komunikasi',
                'prioritas' => 'high',
                'latitude' => '-6.2',
                'longitude' => '106.8',
            ],
        ]);

        $response->assertOk()->assertJson(['inserted' => 1]);

        $work = Work::query()->latest('id')->first();
        $this->assertEquals('Pemasangan Router Cabang', $work->title);
        $this->assertEquals('high', $work->priority->value);
        $this->assertEquals('google_form', $work->source);
        $this->assertEquals('menunggu_penugasan', $work->status->value);
        $this->assertEquals(-6.2, (float) $work->latitude);

        // Sync log tercatat sukses
        $this->assertDatabaseHas('google_form_sync_logs', [
            'source' => 'webhook',
            'status' => 'success',
        ]);
    }

    public function test_webhook_data_kosong_ditolak(): void
    {
        Setting::set('google_form_webhook_token', 'token-rahasia');

        $this->postJson('/webhooks/google-form?token=token-rahasia', ['data' => []])
            ->assertStatus(422);
    }

    public function test_webhook_data_baris_gagal_dilog(): void
    {
        Setting::set('google_form_webhook_token', 'token-rahasia');

        // Tanpa judul -> gagal
        $this->postJson('/webhooks/google-form?token=token-rahasia', [
            'data' => ['deskripsi' => 'Tanpa judul'],
        ])->assertOk()->assertJson(['inserted' => 0]);

        $this->assertDatabaseHas('google_form_sync_logs', ['status' => 'failed']);
    }

    public function test_webhook_duplikat_dilewati(): void
    {
        Setting::set('google_form_webhook_token', 'token-rahasia');
        $payload = ['data' => ['judul' => 'Pekerjaan Duplikat']];

        $this->postJson('/webhooks/google-form?token=token-rahasia', $payload)->assertOk();
        $this->postJson('/webhooks/google-form?token=token-rahasia', $payload)
            ->assertOk()->assertJson(['inserted' => 0]);

        $this->assertEquals(1, Work::where('title', 'Pekerjaan Duplikat')->count());
    }

    public function test_halaman_integrasi_tidak_bisa_diakses_pic(): void
    {
        $this->actingAs($this->pic())->get('/integration/google-form')->assertStatus(403);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Work;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WorkAttachmentAndIssueTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
        Storage::fake('public');
    }

    private function picWork(): array
    {
        $pic = $this->pic();
        $work = Work::create($this->validWorkPayload([
            'work_number' => 'SPK-2026-000200',
            'pic_user_id' => $pic->id,
            'status' => 'dalam_proses',
            'created_by' => $this->admin()->id,
        ]));

        return [$work, $pic];
    }

    public function test_pic_upload_foto_dengan_kategori(): void
    {
        [$work, $pic] = $this->picWork();

        $this->actingAs($pic)->post("/works/{$work->id}/files", [
            'category' => 'PROGRESS',
            'caption' => 'Instalasi 50%',
            'file' => UploadedFile::fake()->image('progres.jpg', 800, 600),
        ])->assertRedirect();

        $this->assertDatabaseHas('work_files', [
            'work_id' => $work->id,
            'user_id' => $pic->id,
            'category' => 'PROGRESS',
            'file_name' => 'progres.jpg',
        ]);

        Storage::disk('public')->assertExists(
            \App\Models\WorkFile::where('work_id', $work->id)->value('file_path')
        );
    }

    public function test_upload_file_tidak_valid_ditolak(): void
    {
        [$work, $pic] = $this->picWork();

        $this->actingAs($pic)->post("/works/{$work->id}/files", [
            'category' => 'OTHER',
            'file' => UploadedFile::fake()->create('script.exe', 100),
        ])->assertSessionHasErrors('file');
    }

    public function test_hapus_file_menghapus_dari_storage(): void
    {
        [$work, $pic] = $this->picWork();

        $path = 'work-files/test/hapus.jpg';
        Storage::disk('public')->put($path, 'dummy');
        $file = $work->files()->create([
            'user_id' => $pic->id,
            'category' => 'AFTER',
            'file_name' => 'hapus.jpg',
            'file_path' => $path,
            'file_type' => 'image/jpeg',
            'file_size' => 5,
        ]);

        $this->actingAs($pic)->delete("/works/{$work->id}/files/{$file->id}")->assertRedirect();

        $this->assertDatabaseMissing('work_files', ['id' => $file->id]);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_pic_melaporkan_kendala(): void
    {
        [$work, $pic] = $this->picWork();
        $admin = $this->admin();

        $this->actingAs($pic)->post("/works/{$work->id}/issues", [
            'issue_type' => 'Material',
            'description' => 'Material kabel belum tersedia',
            'estimated_date' => now()->addDays(2)->toDateString(),
        ])->assertRedirect();

        $this->assertDatabaseHas('work_issues', [
            'work_id' => $work->id,
            'issue_type' => 'Material',
            'status' => 'open',
        ]);

        // Admin/supervisor mendapat notifikasi kendala
        $this->assertGreaterThan(0, $admin->unreadNotifications()->count());
    }

    public function test_selesaikan_kendala(): void
    {
        [$work, $pic] = $this->picWork();
        $admin = $this->admin();

        $issue = $work->issues()->create([
            'user_id' => $pic->id,
            'issue_type' => 'Teknis',
            'description' => 'Alat rusak',
            'status' => 'open',
        ]);

        $this->actingAs($admin)
            ->post("/works/{$work->id}/issues/{$issue->id}/resolve", ['resolution_note' => 'Alat sudah diganti'])
            ->assertRedirect();

        $this->assertDatabaseHas('work_issues', [
            'id' => $issue->id,
            'status' => 'resolved',
        ]);
    }

    public function test_pic_menambah_catatan(): void
    {
        [$work, $pic] = $this->picWork();

        $this->actingAs($pic)->post("/works/{$work->id}/notes", [
            'note' => 'Menunggu konfirmasi vendor',
        ])->assertRedirect();

        $this->assertDatabaseHas('work_notes', [
            'work_id' => $work->id,
            'user_id' => $pic->id,
            'note' => 'Menunggu konfirmasi vendor',
        ]);
    }
}

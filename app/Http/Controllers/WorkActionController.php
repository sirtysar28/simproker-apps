<?php

namespace App\Http\Controllers;

use App\Enums\WorkStatus;
use App\Models\User;
use App\Models\Work;
use App\Models\WorkLocation;
use App\Models\WorkProgress;
use App\Models\WorkVerification;
use App\Notifications\WorkSubmittedForVerification;
use App\Notifications\WorkVerified;
use App\Support\ActivityLogger;
use App\Support\ResolvesAdminRoles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class WorkActionController extends Controller
{
    use ResolvesAdminRoles;
    /**
     * PIC memulai pekerjaan (status ditugaskan/belum dimulai -> dalam_proses).
     */
    public function start(Request $request, Work $work)
    {
        $this->authorize('updateProgress', $work);

        if (!in_array($work->status, [WorkStatus::Ditugaskan, WorkStatus::BelumDimulai, WorkStatus::Ditolak])) {
            return back()->with('error', 'Pekerjaan tidak dapat dimulai pada status saat ini.');
        }

        $work->update([
            'status' => WorkStatus::DalamProses,
            'started_at' => $work->started_at ?? now(),
        ]);

        $this->recordLocation($work, $request, 'START');

        ActivityLogger::log('start', "PIC memulai pengerjaan {$work->work_number}.", 'works', $work->id);

        return back()->with('success', 'Pekerjaan dimulai. Selamat bekerja!');
    }

    /**
     * Update progress + catatan + opsional GPS + opsional foto.
     */
    public function storeProgress(Request $request, Work $work)
    {
        $this->authorize('updateProgress', $work);

        $data = $request->validate([
            'progress' => ['required', 'integer', 'between:0,100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'accuracy' => ['nullable', 'numeric'],
            'photo' => ['nullable', 'image', 'max:10240'],
            'photo_category' => ['nullable', 'in:BEFORE,PROGRESS,AFTER,OTHER'],
        ], [
            'progress.required' => 'Progress wajib diisi.',
            'progress.between' => 'Progress harus antara 0 sampai 100.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.max' => 'Ukuran foto maksimal 10MB.',
        ]);

        $progress = (int) $data['progress'];

        // Progress tidak boleh mundur kecuali hasil penolakan (rework)
        if ($progress < $work->progress && $work->status !== WorkStatus::Ditolak) {
            return back()->with('error', "Progress tidak boleh mundur (progress saat ini {$work->progress}%).");
        }

        if ($work->status === WorkStatus::MenungguVerifikasi) {
            return back()->with('error', 'Pekerjaan sedang menunggu verifikasi.');
        }

        $oldProgress = $work->progress;

        WorkProgress::create([
            'work_id' => $work->id,
            'user_id' => $request->user()->id,
            'progress' => $progress,
            'description' => $data['description'] ?? null,
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'accuracy' => $data['accuracy'] ?? null,
        ]);

        if (!empty($data['latitude']) && !empty($data['longitude'])) {
            $this->recordLocation($work, $request, 'PROGRESS');
        }

        // Upload foto opsional saat update progress
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $path = $file->store("work-files/{$work->id}", 'public');
            $work->files()->create([
                'user_id' => $request->user()->id,
                'category' => $data['photo_category'] ?? 'PROGRESS',
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'caption' => "Foto progress {$progress}%",
            ]);
        }

        // Update status pekerjaan
        $update = ['progress' => $progress];
        if (in_array($work->status, [WorkStatus::Ditugaskan, WorkStatus::BelumDimulai, WorkStatus::Ditolak, WorkStatus::Pending])) {
            $update['status'] = WorkStatus::DalamProses;
        }
        $work->update($update);

        ActivityLogger::log('progress', "Update progress {$oldProgress}% → {$progress}% ({$work->work_number})." . (!empty($data['description']) ? ' Catatan: ' . $data['description'] : ''), 'works', $work->id);

        return back()->with('success', "Progress berhasil diperbarui: {$oldProgress}% → {$progress}%.");
    }

    /**
     * Check-in di lokasi kerja.
     */
    public function checkIn(Request $request, Work $work)
    {
        $this->authorize('updateProgress', $work);

        $data = $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'accuracy' => ['nullable', 'numeric'],
        ], [
            'latitude.required' => 'Lokasi GPS wajib diambil saat check-in.',
            'longitude.required' => 'Lokasi GPS wajib diambil saat check-in.',
        ]);

        $this->recordLocation($work, $request, 'CHECKIN');

        if (in_array($work->status, [WorkStatus::Ditugaskan, WorkStatus::BelumDimulai])) {
            $work->update([
                'status' => WorkStatus::DalamProses,
                'started_at' => $work->started_at ?? now(),
            ]);
        }

        ActivityLogger::log('checkin', "Check-in di lokasi kerja {$work->work_number}.", 'works', $work->id);

        return back()->with('success', 'Check-in berhasil. Lokasi dan waktu tercatat.');
    }

    /**
     * Check-out dari lokasi kerja.
     */
    public function checkOut(Request $request, Work $work)
    {
        $this->authorize('updateProgress', $work);

        $data = $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'accuracy' => ['nullable', 'numeric'],
        ], [
            'latitude.required' => 'Lokasi GPS wajib diambil saat check-out.',
        ]);

        $this->recordLocation($work, $request, 'CHECKOUT');

        ActivityLogger::log('checkout', "Check-out dari lokasi kerja {$work->work_number}.", 'works', $work->id);

        return back()->with('success', 'Check-out berhasil. Terima kasih.');
    }

    /**
     * PIC submit pekerjaan untuk verifikasi (progress harus 100%).
     */
    public function submitVerification(Request $request, Work $work)
    {
        $this->authorize('updateProgress', $work);

        if ($work->progress < 100) {
            return back()->with('error', 'Progress harus mencapai 100% sebelum submit verifikasi.');
        }
        if (!in_array($work->status, [WorkStatus::DalamProses, WorkStatus::Pending, WorkStatus::Ditolak])) {
            return back()->with('error', 'Pekerjaan tidak dapat disubmit pada status saat ini.');
        }

        $work->update(['status' => WorkStatus::MenungguVerifikasi]);

        $verifiers = $this->adminUsersQuery()->get();
        Notification::send($verifiers, new WorkSubmittedForVerification($work));

        ActivityLogger::log('submit_verification', "Submit pekerjaan {$work->work_number} untuk verifikasi.", 'works', $work->id);

        return back()->with('success', 'Pekerjaan telah disubmit dan menunggu verifikasi supervisor.');
    }

    /**
     * Supervisor verifikasi: approve / reject.
     */
    public function verify(Request $request, Work $work)
    {
        $this->authorize('verify', $work);

        $data = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($work->status !== WorkStatus::MenungguVerifikasi) {
            return back()->with('error', 'Pekerjaan tidak dalam status menunggu verifikasi.');
        }

        if ($data['decision'] === 'rejected' && empty($data['notes'])) {
            return back()->with('error', 'Alasan penolakan wajib diisi.');
        }

        WorkVerification::create([
            'work_id' => $work->id,
            'verified_by' => $request->user()->id,
            'status' => $data['decision'],
            'notes' => $data['notes'] ?? null,
        ]);

        $approved = $data['decision'] === 'approved';
        $work->update([
            'status' => $approved ? WorkStatus::Selesai : WorkStatus::Ditolak,
            'completed_at' => $approved ? now() : null,
        ]);

        if ($work->pic) {
            $work->pic->notify(new WorkVerified($work, $approved, $data['notes'] ?? null));
        }

        ActivityLogger::log(
            $approved ? 'approve' : 'reject',
            ($approved ? 'Approve' : 'Reject') . " pekerjaan {$work->work_number}." . (!empty($data['notes']) ? " Catatan: {$data['notes']}" : ''),
            'works',
            $work->id
        );

        return back()->with('success', $approved
            ? 'Pekerjaan telah DISETUJUI dan dinyatakan selesai.'
            : 'Pekerjaan DITOLAK dan dikembalikan ke PIC untuk perbaikan.');
    }

    /**
     * Assign / ganti PIC pekerjaan.
     */
    public function assign(Request $request, Work $work)
    {
        $this->authorize('assign', $work);

        $data = $request->validate([
            'pic_user_id' => ['required', 'exists:users,id'],
        ], [
            'pic_user_id.required' => 'PIC wajib dipilih.',
        ]);

        $oldPic = $work->pic_user_id;
        $work->update([
            'pic_user_id' => $data['pic_user_id'],
            'status' => in_array($work->status, [WorkStatus::Draft, WorkStatus::MenungguPenugasan, WorkStatus::Ditugaskan])
                ? WorkStatus::Ditugaskan
                : $work->status,
        ]);

        $pic = User::find($data['pic_user_id']);
        if ($pic && $pic->id !== $oldPic) {
            $pic->notify(new \App\Notifications\WorkAssigned($work));
        }

        ActivityLogger::log('assign', "Menugaskan {$pic?->name} sebagai PIC pekerjaan {$work->work_number}.", 'works', $work->id);

        return back()->with('success', "Pekerjaan ditugaskan kepada {$pic?->name}.");
    }

    /**
     * Ubah status manual oleh admin (mis. pending, dibatalkan).
     */
    public function changeStatus(Request $request, Work $work)
    {
        $this->authorize('verify', $work);

        $data = $request->validate([
            'status' => ['required', 'in:draft,menunggu_penugasan,pending,dibatalkan'],
        ]);

        $work->update(['status' => WorkStatus::from($data['status'])]);

        ActivityLogger::log('status', "Mengubah status {$work->work_number} menjadi {$work->status->label()}.", 'works', $work->id);

        return back()->with('success', 'Status pekerjaan diubah menjadi ' . $work->status->label() . '.');
    }

    private function recordLocation(Work $work, Request $request, string $type): void
    {
        if ($request->filled('latitude') && $request->filled('longitude')) {
            WorkLocation::create([
                'work_id' => $work->id,
                'user_id' => $request->user()->id,
                'latitude' => $request->input('latitude'),
                'longitude' => $request->input('longitude'),
                'accuracy' => $request->input('accuracy'),
                'location_type' => $type,
                'recorded_at' => now(),
            ]);
        }
    }
}

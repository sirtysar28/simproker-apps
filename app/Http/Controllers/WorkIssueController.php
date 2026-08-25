<?php

namespace App\Http\Controllers;

use App\Enums\WorkStatus;
use App\Models\User;
use App\Models\Work;
use App\Models\WorkIssue;
use App\Notifications\IssueReported;
use App\Support\ActivityLogger;
use App\Support\ResolvesAdminRoles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class WorkIssueController extends Controller
{
    use ResolvesAdminRoles;
    public function store(Request $request, Work $work)
    {
        $this->authorize('view', $work);

        $data = $request->validate([
            'issue_type' => ['required', 'in:Material,Teknis,Perizinan,Cuaca,Vendor,Lainnya'],
            'description' => ['required', 'string', 'max:1000'],
            'estimated_date' => ['nullable', 'date', 'after_or_equal:today'],
        ], [
            'issue_type.required' => 'Jenis kendala wajib dipilih.',
            'description.required' => 'Deskripsi kendala wajib diisi.',
            'estimated_date.after_or_equal' => 'Estimasi penyelesaian minimal hari ini.',
        ]);

        $issue = $work->issues()->create([
            'user_id' => $request->user()->id,
            'issue_type' => $data['issue_type'],
            'description' => $data['description'],
            'estimated_date' => $data['estimated_date'] ?? null,
        ]);

        // Jika pekerjaan sedang berjalan -> pending
        if ($work->status === WorkStatus::DalamProses) {
            $work->update(['status' => WorkStatus::Pending]);
        }

        $admins = $this->adminUsersQuery()->get();
        Notification::send($admins, new IssueReported($issue));

        ActivityLogger::log('issue', "Melaporkan kendala {$issue->issue_type} pada {$work->work_number}: {$issue->description}", 'works', $work->id);

        return back()->with('success', 'Kendala berhasil dilaporkan. Supervisor telah diberi notifikasi.');
    }

    public function resolve(Request $request, Work $work, WorkIssue $issue)
    {
        $this->authorize('verify', $work);

        $data = $request->validate([
            'resolution_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $issue->update([
            'status' => 'resolved',
            'resolved_at' => now(),
            'resolved_by' => $request->user()->id,
            'resolution_note' => $data['resolution_note'] ?? null,
        ]);

        // Jika tidak ada kendala terbuka lagi, kembalikan ke dalam proses
        if ($work->status === WorkStatus::Pending && $work->openIssues()->count() === 0) {
            $work->update(['status' => WorkStatus::DalamProses]);
        }

        ActivityLogger::log('issue_resolved', "Kendala \"{$issue->issue_type}\" pada {$work->work_number} telah diselesaikan.", 'works', $work->id);

        return back()->with('success', 'Kendala ditandai selesai.');
    }
}

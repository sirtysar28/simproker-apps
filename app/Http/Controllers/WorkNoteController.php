<?php

namespace App\Http\Controllers;

use App\Models\Work;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;

class WorkNoteController extends Controller
{
    public function store(Request $request, Work $work)
    {
        $this->authorize('view', $work);

        $data = $request->validate([
            'note' => ['required', 'string', 'max:2000'],
            'is_internal' => ['nullable', 'boolean'],
        ], [
            'note.required' => 'Catatan wajib diisi.',
        ]);

        // Catatan internal hanya untuk admin
        $isInternal = !empty($data['is_internal']) && $request->user()->isAdminLevel();

        $work->notes()->create([
            'user_id' => $request->user()->id,
            'note' => $data['note'],
            'is_internal' => $isInternal,
        ]);

        ActivityLogger::log('note', "Menambahkan catatan pada {$work->work_number}.", 'works', $work->id);

        return back()->with('success', 'Catatan berhasil ditambahkan.');
    }
}

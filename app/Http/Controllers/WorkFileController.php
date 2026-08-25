<?php

namespace App\Http\Controllers;

use App\Models\Work;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;

class WorkFileController extends Controller
{
    public function store(Request $request, Work $work)
    {
        $this->authorize('uploadFile', $work);

        $data = $request->validate([
            'category' => ['required', 'in:BEFORE,PROGRESS,AFTER,DOCUMENT,OTHER'],
            'caption' => ['nullable', 'string', 'max:255'],
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif,pdf,doc,docx,xls,xlsx,zip', 'max:10240'],
        ], [
            'file.required' => 'File wajib dipilih.',
            'file.mimes' => 'Format file harus: jpg, png, webp, gif, pdf, doc, docx, xls, xlsx, atau zip.',
            'file.max' => 'Ukuran file maksimal 10MB.',
            'category.required' => 'Kategori file wajib dipilih.',
        ]);

        $file = $request->file('file');
        $path = $file->store("work-files/{$work->id}", 'public');

        $workFile = $work->files()->create([
            'user_id' => $request->user()->id,
            'category' => $data['category'],
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'caption' => $data['caption'] ?? null,
        ]);

        ActivityLogger::log('upload', "Upload file \"{$workFile->file_name}\" ({$workFile->getCategoryLabelAttribute()}) pada {$work->work_number}.", 'works', $work->id);

        return back()->with('success', 'File berhasil diupload.');
    }

    public function destroy(Request $request, Work $work, int $file)
    {
        $workFile = $work->files()->findOrFail($file);

        $this->authorize('deleteFile', [$work, $workFile]);

        \Storage::disk('public')->delete($workFile->file_path);
        ActivityLogger::log('delete', "Menghapus file \"{$workFile->file_name}\" dari {$work->work_number}.", 'works', $work->id);
        $workFile->delete();

        return back()->with('success', 'File telah dihapus.');
    }
}

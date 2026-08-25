<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\GoogleFormSubmission;
use App\Models\GoogleFormSyncLog;
use App\Models\Region;
use App\Models\Setting;
use App\Models\User;
use App\Models\Work;
use App\Models\WorkType;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GoogleFormController extends Controller
{
    /**
     * Halaman integrasi: setting URL CSV, sync, riwayat.
     */
    public function index()
    {
        abort_unless(auth()->user()->isAdminLevel(), 403);

        return view('integration.google-form', [
            'csvUrl' => Setting::get('google_form_csv_url'),
            'webhookToken' => Setting::get('google_form_webhook_token'),
            'logs' => GoogleFormSyncLog::with('user')->latest()->limit(15)->get(),
            'submissions' => GoogleFormSubmission::with('work')->latest()->limit(20)->get(),
            'lastSyncAt' => Setting::get('google_form_last_sync'),
        ]);
    }

    /**
     * Simpan konfigurasi.
     */
    public function saveSettings(Request $request)
    {
        abort_unless(auth()->user()->isAdminLevel(), 403);

        $data = $request->validate([
            'csv_url' => ['nullable', 'url', 'max:500'],
            'webhook_token' => ['nullable', 'string', 'max:100'],
        ], [
            'csv_url.url' => 'URL harus valid (diawali http/https).',
        ]);

        Setting::set('google_form_csv_url', $data['csv_url'] ?? null);
        if (!empty($data['webhook_token'])) {
            Setting::set('google_form_webhook_token', $data['webhook_token']);
        } elseif (is_null(Setting::get('google_form_webhook_token'))) {
            Setting::set('google_form_webhook_token', bin2hex(random_bytes(16)));
        }

        ActivityLogger::log('settings', 'Memperbarui konfigurasi integrasi Google Form.', 'integration');

        return back()->with('success', 'Konfigurasi Google Form tersimpan.');
    }

    /**
     * Sync data dari Google Sheets CSV (File > Publish to web > CSV).
     */
    public function sync(Request $request)
    {
        abort_unless(auth()->user()->isAdminLevel(), 403);

        $csvUrl = Setting::get('google_form_csv_url');
        if (empty($csvUrl)) {
            return back()->with('error', 'URL Google Sheets (CSV) belum dikonfigurasi.');
        }

        $response = Http::timeout(30)->get($csvUrl);
        if (!$response->successful()) {
            return back()->with('error', 'Gagal mengambil data dari URL. Pastikan Google Sheets dipublish sebagai CSV dan dapat diakses publik.');
        }

        $rows = $this->parseCsv($response->body());
        if (empty($rows)) {
            return back()->with('error', 'Tidak ada data ditemukan pada sheet.');
        }

        $log = GoogleFormSyncLog::create([
            'source' => 'csv',
            'status' => 'running',
            'user_id' => $request->user()->id,
            'started_at' => now(),
        ]);

        [$inserted, $updated, $failed, $duplicates, $errors] = $this->processRows($rows, $log->id);

        $log->update([
            'total_rows' => count($rows),
            'inserted' => $inserted,
            'updated' => $updated,
            'failed' => $failed,
            'duplicates' => $duplicates,
            'status' => $failed > 0 ? 'partial' : 'success',
            'error_message' => $errors ?: null,
            'finished_at' => now(),
        ]);

        Setting::set('google_form_last_sync', now()->toDateTimeString());
        ActivityLogger::log('sync', "Sinkronisasi Google Form: {$inserted} baru, {$updated} update, {$failed} gagal, {$duplicates} duplikat.", 'integration');

        return back()->with('success', "Sinkronisasi selesai: {$inserted} data baru, {$updated} diperbarui, {$duplicates} duplikat dilewati, {$failed} gagal.");
    }

    /**
     * Webhook endpoint (opsional): POST JSON dari Apps Script / automation.
     */
    public function webhook(Request $request)
    {
        $token = Setting::get('google_form_webhook_token');
        if (empty($token) || $request->query('token') !== $token) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $payload = $request->all();
        $row = $payload['data'] ?? $payload;
        if (!is_array($row) || empty(array_filter($row, fn ($v) => $v !== null && $v !== ''))) {
            return response()->json(['message' => 'Data kosong'], 422);
        }

        $log = GoogleFormSyncLog::create([
            'source' => 'webhook',
            'status' => 'running',
            'started_at' => now(),
        ]);

        [$inserted, $updated, $failed] = [0, 0, 0];
        $errorMessage = null;

        try {
            [$inserted, $updated, $failed] = $this->processRow($row, $log->id);
        } catch (\Throwable $e) {
            $failed = 1;
            $errorMessage = $e->getMessage();

            GoogleFormSubmission::create([
                'submission_key' => 'err-' . md5(json_encode($row) . microtime()),
                'raw_data' => $row,
                'status' => 'failed',
                'error_message' => $errorMessage,
                'sync_log_id' => $log->id,
            ]);
        }

        $log->update([
            'total_rows' => 1,
            'inserted' => $inserted,
            'updated' => $updated,
            'failed' => $failed,
            'status' => $failed > 0 ? 'failed' : 'success',
            'error_message' => $errorMessage,
            'finished_at' => now(),
        ]);

        return response()->json(['message' => 'OK', 'inserted' => $inserted, 'updated' => $updated]);
    }

    private function parseCsv(string $csv): array
    {
        $lines = preg_split('/\r\n|\r|\n/', trim($csv));
        if (count($lines) < 2) {
            return [];
        }

        $headers = array_map(
            fn ($h) => \Illuminate\Support\Str::slug(trim($h, " \t\"'"), '_'),
            str_getcsv(array_shift($lines))
        );

        $rows = [];
        foreach ($lines as $line) {
            if (trim($line) === '') {
                continue;
            }
            $values = str_getcsv($line);
            $rows[] = array_combine($headers, array_pad($values, count($headers), null));
        }
        return $rows;
    }

    private function processRows(array $rows, $logId): array
    {
        $inserted = $updated = $failed = $duplicates = 0;
        $errors = [];

        foreach ($rows as $i => $row) {
            try {
                [$didInsert, $didUpdate, $wasDuplicate] = $this->processRow($row, $logId, $i + 1);
                $inserted += $didInsert ? 1 : 0;
                $updated += $didUpdate ? 1 : 0;
                $duplicates += $wasDuplicate ? 1 : 0;
            } catch (\Throwable $e) {
                $failed++;
                $errors[] = 'Baris ' . ($i + 1) . ': ' . $e->getMessage();

                GoogleFormSubmission::create([
                    'submission_key' => 'err-' . md5(json_encode($row) . microtime()),
                    'raw_data' => $row,
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                    'sync_log_id' => $logId,
                ]);
            }
        }

        return [$inserted, $updated, $failed, $duplicates, implode(' | ', array_slice($errors, 0, 10))];
    }

    /**
     * Proses satu baris data. Kolom yang dikenali (slug):
     * judul/title, deskripsi/description, jenis_pekerjaan, divisi/department,
     * wilayah/kota, nama_lokasi, latitude, longitude, prioritas/priority,
     * tanggal_mulai, target_selesai, requester_email.
     */
    private function processRow(array $row, $logId, ?int $rowNo = null): array
    {
        $get = function (...$keys) use ($row) {
            foreach ($keys as $k) {
                $k = \Illuminate\Support\Str::slug($k, '_');
                if (isset($row[$k]) && $row[$k] !== '' && $row[$k] !== null) {
                    return trim((string) $row[$k]);
                }
            }
            return null;
        };

        $title = $get('judul', 'title', 'nama_pekerjaan', 'nama pekerjaan');
        if (empty($title)) {
            throw new \RuntimeException('Kolom judul/title tidak ditemukan.');
        }

        $submissionKey = 'gf-' . md5(json_encode($row));
        $existing = GoogleFormSubmission::where('submission_key', $submissionKey)->first();
        if ($existing && $existing->processed) {
            return [false, false, true]; // duplikat, lewati
        }

        // Lookup master data dengan fallback
        $workType = $this->findOrCreate(WorkType::class, $get('jenis_pekerjaan', 'jenis'), 'Lainnya');
        $department = $this->findOrCreate(Department::class, $get('divisi', 'department'), 'Umum');
        $region = Region::whereRaw('LOWER(city) LIKE ?', ['%' . strtolower((string) $get('wilayah', 'kota', 'kabupaten')) . '%'])->first();

        $priority = strtolower((string) $get('prioritas', 'priority', 'low normal high urgent')) ?: 'normal';
        if (!in_array($priority, ['low', 'normal', 'high', 'urgent'])) {
            $priority = 'normal';
        }

        $parseDate = function ($val) {
            if (empty($val)) {
                return null;
            }
            try {
                return \Carbon\Carbon::parse($val)?->toDateString();
            } catch (\Throwable) {
                return null;
            }
        };

        $attributes = [
            'title' => $title,
            'description' => $get('deskripsi', 'description', 'keterangan'),
            'work_type_id' => $workType->id,
            'department_id' => $department->id,
            'region_id' => $region?->id,
            'priority' => $priority,
            'location_name' => $get('nama_lokasi', 'lokasi', 'location'),
            'latitude' => is_numeric($get('latitude', 'lat')) ? (float) $get('latitude', 'lat') : null,
            'longitude' => is_numeric($get('longitude', 'lng', 'long')) ? (float) $get('longitude', 'lng', 'long') : null,
            'start_date' => $parseDate($get('tanggal_mulai', 'tanggal mulai', 'start_date', 'start date')),
            'target_date' => $parseDate($get('target_selesai', 'target selesai', 'target_date', 'target date', 'deadline')),
        ];

        // Email requester -> cocokkan user PIC jika ada
        $picEmail = $get('pic_email', 'email_pic', 'email pic', 'requester_email');
        if ($picEmail) {
            $attributes['pic_user_id'] = User::where('email', $picEmail)->value('id');
        }

        if ($existing?->work_id) {
            $work = Work::find($existing->work_id);
            $work?->update($attributes);
            $updated = (bool) $work;
        } else {
            $attributes['work_number'] = Work::generateWorkNumber();
            $attributes['status'] = !empty($attributes['pic_user_id']) ? 'ditugaskan' : 'menunggu_penugasan';
            $attributes['source'] = 'google_form';
            $attributes['created_by'] = auth()->id();
            $work = Work::create($attributes);

            if ($work->pic) {
                $work->pic->notify(new \App\Notifications\WorkAssigned($work));
            }
            $updated = false;
        }

        GoogleFormSubmission::updateOrCreate(
            ['submission_key' => $submissionKey],
            [
                'raw_data' => $row,
                'processed' => true,
                'status' => $updated ? 'updated' : 'inserted',
                'work_id' => $work->id ?? null,
                'sync_log_id' => $logId,
            ]
        );

        return [!$updated && isset($work), $updated, false];
    }

    private function findOrCreate(string $modelClass, ?string $name, string $fallback)
    {
        $name = trim((string) $name);
        if ($name === '') {
            $name = $fallback;
        }
        $instance = $modelClass::whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($name) . '%'])->first();
        if ($instance) {
            return $instance;
        }
        // Buat baru dengan kode unik
        $code = strtoupper(\Illuminate\Support\Str::slug($name, '')); 
        $code = substr($code, 0, 15) ?: 'AUTO';
        $base = $code;
        $i = 1;
        while ($modelClass::where('code', $code)->exists()) {
            $code = $base . $i++;
        }

        return $modelClass::create(\App\Support\ColumnFilter::onlyExisting(
            ['code' => $code, 'name' => $name, 'is_active' => true],
            (new $modelClass)->getTable()
        ));
    }
}

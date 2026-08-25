<?php

namespace App\Exports;

use App\Enums\WorkStatus;
use App\Models\Work;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class WorksExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    public function __construct(protected array $filters = [])
    {
    }

    public function query()
    {
        $query = Work::query()->with(['pic', 'department', 'region', 'workType']);

        if (!empty($this->filters['date_from'])) {
            $query->whereDate('created_at', '>=', $this->filters['date_from']);
        }
        if (!empty($this->filters['date_to'])) {
            $query->whereDate('created_at', '<=', $this->filters['date_to']);
        }
        if (!empty($this->filters['department_id'])) {
            $query->where('department_id', $this->filters['department_id']);
        }
        if (!empty($this->filters['pic_user_id'])) {
            $query->where('pic_user_id', $this->filters['pic_user_id']);
        }
        if (!empty($this->filters['status']) && WorkStatus::tryFrom($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        return $query->orderByDesc('created_at');
    }

    public function headings(): array
    {
        return [
            'Nomor Pekerjaan',
            'Judul',
            'Jenis',
            'Divisi',
            'Wilayah',
            'PIC',
            'Prioritas',
            'Status',
            'Progress (%)',
            'Lokasi',
            'Latitude',
            'Longitude',
            'Mulai',
            'Target Selesai',
            'Selesai Pada',
            'Overdue',
            'Dibuat',
        ];
    }

    public function map($work): array
    {
        return [
            $work->work_number,
            $work->title,
            $work->workType?->name,
            $work->department?->name,
            $work->region?->full_label,
            $work->pic?->name,
            $work->priority->label(),
            $work->status->label(),
            $work->progress,
            $work->location_name,
            $work->latitude,
            $work->longitude,
            $work->start_date?->format('d/m/Y'),
            $work->target_date?->format('d/m/Y'),
            $work->completed_at?->format('d/m/Y H:i'),
            $work->is_overdue ? 'YA (' . ($work->target_date ? $work->target_date->diffInDays(now()) : '?') . ' hari)' : 'TIDAK',
            $work->created_at->format('d/m/Y H:i'),
        ];
    }
}

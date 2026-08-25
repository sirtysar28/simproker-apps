<?php

namespace App\Exports;

use App\Models\User;
use App\Models\Work;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PicSummaryExport implements FromArray, WithHeadings, ShouldAutoSize
{
    use Exportable;

    public function __construct(protected array $filters = [])
    {
    }

    public function array(): array
    {
        // Cari role yang digunakan sebagai PIC (paling pertama: 'pic', lalu 'staff')
        $picRole = 'pic';
        $availableRoles = \Spatie\Permission\Models\Role::pluck('name')->toArray();
        if (!in_array('pic', $availableRoles) && in_array('staff', $availableRoles)) {
            $picRole = 'staff';
        }

        $pics = User::role($picRole)->orderBy('name')->get();

        return $pics->map(function ($pic) {
            $q = $pic->assignedWorks();
            if (!empty($this->filters['date_from'])) {
                $q->whereDate('created_at', '>=', $this->filters['date_from']);
            }
            if (!empty($this->filters['date_to'])) {
                $q->whereDate('created_at', '<=', $this->filters['date_to']);
            }

            $total = (clone $q)->count();
            $selesai = (clone $q)->where('status', 'selesai')->count();
            $overdue = (clone $q)->overdue()->count();
            $avg = round((clone $q)->avg('progress') ?? 0, 1);

            return [
                'PIC' => $pic->name,
                'Divisi' => $pic->department?->name ?? '-',
                'Total Pekerjaan' => $total,
                'Selesai' => $selesai,
                'Overdue' => $overdue,
                'Rata-rata Progress (%)' => $avg,
                'Penyelesaian (%)' => $total > 0 ? round($selesai / $total * 100, 1) : 0,
            ];
        })->toArray();
    }

    public function headings(): array
    {
        return [
            'PIC',
            'Divisi',
            'Total Pekerjaan',
            'Selesai',
            'Overdue',
            'Rata-rata Progress (%)',
            'Penyelesaian (%)',
        ];
    }
}

<?php

namespace App\Enums;

enum WorkStatus: string
{
    case Draft = 'draft';
    case MenungguPenugasan = 'menunggu_penugasan';
    case Ditugaskan = 'ditugaskan';
    case BelumDimulai = 'belum_dimulai';
    case DalamProses = 'dalam_proses';
    case Pending = 'pending';
    case MenungguVerifikasi = 'menunggu_verifikasi';
    case Ditolak = 'ditolak';
    case Selesai = 'selesai';
    case Dibatalkan = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::MenungguPenugasan => 'Menunggu Penugasan',
            self::Ditugaskan => 'Ditugaskan',
            self::BelumDimulai => 'Belum Dimulai',
            self::DalamProses => 'Dalam Proses',
            self::Pending => 'Pending',
            self::MenungguVerifikasi => 'Menunggu Verifikasi',
            self::Ditolak => 'Ditolak',
            self::Selesai => 'Selesai',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Draft => 'secondary',
            self::MenungguPenugasan => 'info',
            self::Ditugaskan => 'primary',
            self::BelumDimulai => 'secondary',
            self::DalamProses => 'primary',
            self::Pending => 'warning',
            self::MenungguVerifikasi => 'info',
            self::Ditolak => 'danger',
            self::Selesai => 'success',
            self::Dibatalkan => 'dark',
        };
    }

    public function markerColor(): string
    {
        return match ($this) {
            self::Draft, self::BelumDimulai, self::MenungguPenugasan => '#6c757d',
            self::Ditugaskan, self::DalamProses => '#0d6efd',
            self::Pending => '#ffc107',
            self::MenungguVerifikasi => '#0dcaf0',
            self::Ditolak => '#dc3545',
            self::Selesai => '#198754',
            self::Dibatalkan => '#212529',
        };
    }

    public static function options(): array
    {
        $opts = [];
        foreach (self::cases() as $case) {
            $opts[$case->value] = $case->label();
        }
        return $opts;
    }
}

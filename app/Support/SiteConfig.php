<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Konfigurasi situs yang tersimpan di tabel settings (dikelola Super Admin
 * melalui halaman Pengaturan): nama aplikasi, logo, favicon, konten homepage,
 * dan konfigurasi SMTP.
 */
class SiteConfig
{
    /**
     * Nama aplikasi (untuk sidebar, landing page, title).
     */
    public static function appName(): string
    {
        try {
            return Setting::get('site_name', 'SIMPROKER') ?: 'SIMPROKER';
        } catch (\Throwable) {
            return 'SIMPROKER';
        }
    }

    /**
     * Tagline singkat di bawah nama aplikasi pada sidebar.
     */
    public static function appTagline(): string
    {
        try {
            return Setting::get('site_tagline', 'MONITORING PROGRES KERJA') ?: 'MONITORING PROGRES KERJA';
        } catch (\Throwable) {
            return 'MONITORING PROGRES KERJA';
        }
    }

    /**
     * URL logo aplikasi. Jika Super Admin mengganti logo lewat pengaturan,
     * gunakan file upload; jika tidak pakai logo default.
     */
    public static function logoUrl(): string
    {
        $path = self::safeGet('site_logo');
        if ($path && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }

        return asset('logo_simproker.png');
    }

    /**
     * URL favicon aplikasi.
     */
    public static function faviconUrl(): string
    {
        $path = self::safeGet('site_favicon');
        if ($path && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }

        return asset('favicon.png');
    }

    /**
     * Seluruh konten homepage (landing page) dengan nilai default.
     */
    public static function homepage(): array
    {
        return [
            'hero_badge'       => self::safeGet('homepage_hero_badge', 'Sistem Monitoring Modern'),
            'hero_title'       => self::safeGet('homepage_hero_title', 'Kelola Pekerjaan dengan *Monitoring Real-Time*'),
            'hero_subtitle'    => self::safeGet('homepage_hero_subtitle', 'SIMPROKER membantu organisasi memantau progres pekerjaan secara transparan, terstruktur, dan akurat — dari penugasan hingga verifikasi selesai.'),
            'hero_cta_text'    => self::safeGet('homepage_hero_cta_text', 'Mulai Sekarang'),

            'features_label'   => self::safeGet('homepage_features_label', 'FITUR UNGGULAN'),
            'features_title'   => self::safeGet('homepage_features_title', 'Semua yang Anda Butuhkan'),
            'features_subtitle'=> self::safeGet('homepage_features_subtitle', 'Fitur lengkap untuk mengelola, memantau, dan melaporkan progres pekerjaan tim Anda secara efisien.'),

            'steps_label'      => self::safeGet('homepage_steps_label', 'CARA KERJA'),
            'steps_title'      => self::safeGet('homepage_steps_title', 'Proses yang Simpel & Efektif'),
            'steps_subtitle'   => self::safeGet('homepage_steps_subtitle', 'Alur kerja SIMPROKER dirancang agar mudah dipahami dan digunakan oleh seluruh tim.'),

            'cta_title'        => self::safeGet('homepage_cta_title', 'Siap Memantau Pekerjaan Tim Anda?'),
            'cta_text'         => self::safeGet('homepage_cta_text', 'Mulai gunakan SIMPROKER sekarang dan tingkatkan efisiensi manajemen pekerjaan organisasi Anda.'),
            'cta_button_text'  => self::safeGet('homepage_cta_button_text', 'Masuk ke SIMPROKER'),

            'footer_text'      => self::safeGet('homepage_footer_text', 'Sistem Monitoring Progres Kerja'),
        ];
    }

    /**
     * Daftar kartu fitur pada homepage (icon, title, description).
     */
    public static function homepageFeatures(): array
    {
        return self::jsonList('homepage_features', [
            ['icon' => 'bi-briefcase', 'color' => 'blue', 'title' => 'Manajemen Pekerjaan', 'description' => 'Buat, assign, dan kelola pekerjaan dengan alur kerja yang terstruktur dari awal hingga selesai.'],
            ['icon' => 'bi-bar-chart-line', 'color' => 'green', 'title' => 'Tracking Progres', 'description' => 'Pantau persentase penyelesaian pekerjaan secara real-time dengan update progres dari PIC.'],
            ['icon' => 'bi-geo-alt', 'color' => 'orange', 'title' => 'GPS & Peta Monitoring', 'description' => 'Lacak lokasi pekerjaan melalui peta interaktif dengan check-in/check-out berbasis GPS.'],
            ['icon' => 'bi-shield-check', 'color' => 'purple', 'title' => 'Verifikasi & Approval', 'description' => 'Sistem verifikasi berjenjang memastikan setiap pekerjaan telah sesuai standar selesai.'],
            ['icon' => 'bi-bell', 'color' => 'red', 'title' => 'Notifikasi Otomatis', 'description' => 'Terima notifikasi real-time untuk update pekerjaan, deadline, dan permintaan verifikasi.'],
            ['icon' => 'bi-file-earmark-bar-graph', 'color' => 'cyan', 'title' => 'Laporan & Ekspor', 'description' => 'Generate laporan komprehensif dan ekspor data ke Excel atau PDF untuk kebutuhan analisis.'],
        ]);
    }

    /**
     * Daftar langkah "Cara Kerja" pada homepage.
     */
    public static function homepageSteps(): array
    {
        return self::jsonList('homepage_steps', [
            ['title' => 'Buat Pekerjaan', 'description' => 'Admin membuat pekerjaan baru dan assign ke PIC yang bertanggung jawab.'],
            ['title' => 'Kerjakan & Update', 'description' => 'PIC mengerjakan dan memperbarui progres beserta bukti foto di lapangan.'],
            ['title' => 'Verifikasi', 'description' => 'Supervisor memverifikasi hasil pekerjaan dan memberikan persetujuan.'],
            ['title' => 'Selesai & Laporan', 'description' => 'Pekerjaan ditandai selesai dan data tersedia untuk laporan & analisis.'],
        ]);
    }

    /**
     * Daftar item statistik pada homepage.
     */
    public static function homepageStats(): array
    {
        return self::jsonList('homepage_stats', [
            ['value' => '+6', 'label' => 'Fitur Utama'],
            ['value' => '100%', 'label' => 'Monitoring Real-Time'],
            ['value' => 'GPS', 'label' => 'Tracking Lokasi'],
            ['value' => '∞', 'label' => 'Skalabilitas'],
        ]);
    }

    /**
     * Terapkan konfigurasi SMTP dari database ke runtime Laravel
     * sehingga email (reset password, notifikasi) memakai SMTP yang
     * dikonfigurasi Super Admin tanpa perlu mengubah file .env.
     */
    public static function applyMailConfig(): void
    {
        if (!self::settingsTableExists()) {
            return;
        }

        $mailer = self::safeGet('mail_mailer', 'log');
        if (!in_array($mailer, ['smtp', 'log', 'sendmail'], true)) {
            $mailer = 'log';
        }

        $encryption = self::safeGet('mail_encryption', config('mail.mailers.smtp.encryption'));
        if ($encryption === 'none' || $encryption === '') {
            $encryption = null;
        }

        config([
            'mail.default' => $mailer,
            'mail.mailers.smtp.host' => self::safeGet('mail_host', config('mail.mailers.smtp.host')),
            'mail.mailers.smtp.port' => (int) (self::safeGet('mail_port', config('mail.mailers.smtp.port')) ?: 587),
            'mail.mailers.smtp.encryption' => $encryption,
            'mail.mailers.smtp.username' => self::safeGet('mail_username'),
            'mail.mailers.smtp.password' => self::safeGet('mail_password'),
            'mail.from.address' => self::safeGet('mail_from_address', config('mail.from.address')),
            'mail.from.name' => self::safeGet('mail_from_name', self::appName()),
        ]);
    }

    /**
     * Nilai default untuk form pengaturan SMTP.
     */
    public static function mailSettings(): array
    {
        return [
            'mail_mailer'       => self::safeGet('mail_mailer', config('mail.default', 'log')),
            'mail_host'         => self::safeGet('mail_host', config('mail.mailers.smtp.host', '')),
            'mail_port'         => self::safeGet('mail_port', (string) config('mail.mailers.smtp.port', '587')),
            'mail_encryption'   => self::safeGet('mail_encryption', 'tls'),
            'mail_username'     => self::safeGet('mail_username', ''),
            'mail_from_address' => self::safeGet('mail_from_address', config('mail.from.address', '')),
            'mail_from_name'    => self::safeGet('mail_from_name', self::appName()),
            'mail_password_set' => !empty(self::safeGet('mail_password')),
        ];
    }

    /**
     * Reset konten homepage ke nilai bawaan.
     */
    public static function resetHomepage(): void
    {
        foreach ([
            'homepage_hero_badge', 'homepage_hero_title', 'homepage_hero_subtitle', 'homepage_hero_cta_text',
            'homepage_features_label', 'homepage_features_title', 'homepage_features_subtitle',
            'homepage_steps_label', 'homepage_steps_title', 'homepage_steps_subtitle',
            'homepage_cta_title', 'homepage_cta_text', 'homepage_cta_button_text',
            'homepage_footer_text', 'homepage_features', 'homepage_steps', 'homepage_stats',
        ] as $key) {
            Setting::where('key', $key)->delete();
            \Illuminate\Support\Facades\Cache::forget("setting_{$key}");
        }
    }

    /**
     * Ambil list JSON dari settings dengan fallback default.
     */
    private static function jsonList(string $key, array $default): array
    {
        $raw = self::safeGet($key);

        if ($raw) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded) && !empty($decoded)) {
                return $decoded;
            }
        }

        return $default;
    }

    private static function safeGet(string $key, ?string $default = null): ?string
    {
        try {
            return Setting::get($key, $default);
        } catch (\Throwable) {
            return $default;
        }
    }

    private static function settingsTableExists(): bool
    {
        try {
            return Schema::hasTable('settings');
        } catch (\Throwable) {
            return false;
        }
    }
}

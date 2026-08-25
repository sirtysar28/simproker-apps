<?php

namespace App\Providers;

use App\Support\SiteConfig;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Terapkan konfigurasi SMTP dari database (dikelola Super Admin
        // di halaman Pengaturan) ke runtime — tanpa perlu ubah .env.
        try {
            SiteConfig::applyMailConfig();
        } catch (\Throwable) {
            // Abaikan jika tabel settings belum ada (sebelum migration).
        }
    }
}

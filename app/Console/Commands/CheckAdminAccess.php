<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Diagnostic & perbaikan untuk menu "Pengaturan Aplikasi" yang tidak muncul.
 *
 * Cek: role super_admin, penugasan role ke user, dan cache yang stale.
 *
 * Jalankan di server:
 *   php artisan simproker:check-admin            → hanya diagnosis
 *   php artisan simproker:check-admin --fix      → perbaiki otomatis
 */
class CheckAdminAccess extends Command
{
    protected $signature = 'simproker:check-admin {--fix : Perbaiki masalah yang ditemukan}';

    protected $description = 'Diagnosis & perbaiki menu Pengaturan (manage website) yang tidak muncul untuk Super Admin';

    public function handle(): int
    {
        $this->info('🔍 DIAGNOSIS MENU "PENGATURAN APLIKASI"');
        $this->line(str_repeat('─', 60));

        $problems = [];

        // 1. Cek tabel roles
        $this->line('');
        $this->info('1️⃣  Cek tabel roles...');
        if (!\Illuminate\Support\Facades\Schema::hasTable('roles')) {
            $this->error('   ❌ Tabel roles TIDAK ADA — jalankan: php artisan migrate');
            return self::FAILURE;
        }
        $superRole = Role::where('name', 'super_admin')->first();
        if (!$superRole) {
            $this->warn('   ⚠️  Role "super_admin" belum ada di database.');
            if ($this->option('fix')) {
                Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
                $this->info('   ✅ Role "super_admin" dibuat.');
            } else {
                $problems[] = 'Role super_admin tidak ada';
            }
        } else {
            $this->info('   ✅ Role "super_admin" ada (id: ' . $superRole->id . ')');
        }

        // 2. Cek user admin
        $this->line('');
        $this->info('2️⃣  Cek user admin...');
        $admin = User::where('email', 'admin@simproker.test')
            ->orWhere('username', 'admin')
            ->first();

        if (!$admin) {
            $this->error('   ❌ User admin (username "admin") TIDAK DITEMUKAN di database!');
            $this->line('      Jalankan seeder: php artisan db:seed --class=UserSeeder');
            return self::FAILURE;
        }

        $roles = $admin->getRoleNames();
        $this->line('   User   : ' . $admin->name . ' (' . $admin->username . ' / ' . $admin->email . ')');
        $this->line('   Role   : ' . ($roles->isEmpty() ? '(TIDAK ADA ROLE!)' : $roles->implode(', ')));
        $this->line('   Aktif  : ' . ($admin->is_active ? 'Ya' : 'TIDAK'));

        if (!$admin->hasRole('super_admin')) {
            $this->error('   ❌ User admin TIDAK punya role super_admin → menu Pengaturan tidak akan muncul!');
            if ($this->option('fix')) {
                $admin->syncRoles(['super_admin']);
                $this->info('   ✅ Role super_admin DITETAPKAN ke user admin.');
            } else {
                $problems[] = 'User admin tidak punya role super_admin';
            }
        } else {
            $this->info('   ✅ User admin sudah punya role super_admin.');
        }

        // 3. Cek route settings
        $this->line('');
        $this->info('3️⃣  Cek route /settings...');
        if (\Illuminate\Support\Facades\Route::has('settings.index')) {
            $this->info('   ✅ Route settings.index terdaftar.');
        } else {
            $this->error('   ❌ Route settings.index TIDAK ADA — file routes/web.php belum ter-update di server!');
            $problems[] = 'Route settings tidak ada (deploy belum lengkap)';
        }

        // 4. Cek view settings
        $this->line('');
        $this->info('4️⃣  Cek file view...');
        if (view()->exists('settings.index')) {
            $this->info('   ✅ View resources/views/settings/index.blade.php ada.');
        } else {
            $this->error('   ❌ View settings/index.blade.php TIDAK ADA — upload file ke server!');
            $problems[] = 'View settings tidak ada';
        }

        // 5. Cek sidebar punya menu Pengaturan
        $this->line('');
        $this->info('5️⃣  Cek menu sidebar di layout...');
        $layout = @file_get_contents(resource_path('views/layouts/app.blade.php'));
        if ($layout && str_contains($layout, "route('settings.index')")) {
            $this->info('   ✅ Layout app.blade.php sudah berisi menu Pengaturan.');
        } else {
            $this->error('   ❌ Layout app.blade.php di server belum berisi menu Pengaturan — upload file terbaru!');
            $problems[] = 'Layout belum berisi menu Pengaturan';
        }

        // 6. Bersihkan cache (paling sering jadi biang keladi!)
        $this->line('');
        $this->info('6️⃣  Cache...');
        if ($this->option('fix')) {
            app()[PermissionRegistrar::class]->forgetCachedPermissions();
            Artisan::call('permission:cache-reset');
            $this->line('   ' . trim(Artisan::output()));
            Artisan::call('view:clear');
            $this->info('   ✅ View cache dibersihkan.');
            Artisan::call('route:clear');
            $this->info('   ✅ Route cache dibersihkan.');
            Artisan::call('config:clear');
            $this->info('   ✅ Config cache dibersihkan.');
        } else {
            $this->warn('   ⚠️  Cache view/route/permission bisa stale — jalankan dengan --fix untuk dibersihkan.');
        }

        // Kesimpulan
        $this->line('');
        $this->line(str_repeat('─', 60));
        if (empty($problems) && !$this->option('fix')) {
            $this->info('✅ Semua pengecekan OK. Jika menu masih belum muncul:');
            $this->line('   → Jalankan: php artisan simproker:check-admin --fix');
            $this->line('   → LOGOUT lalu LOGIN ULANG (session lama menyimpan data role).');
            $this->line('   → Hard refresh browser: Ctrl+Shift+R / Cmd+Shift+R');
        } elseif (!empty($problems)) {
            $this->error('❌ MASALAH DITEMUKAN:');
            foreach ($problems as $p) {
                $this->line('   • ' . $p);
            }
            $this->line('');
            $this->info('👉 Jalankan untuk perbaiki otomatis: php artisan simproker:check-admin --fix');
            return self::FAILURE;
        } else {
            $this->info('🎉 Selesai! Silakan LOGOUT → LOGIN ULANG sebagai admin,');
            $this->info('   lalu hard refresh browser (Ctrl+Shift+R).');
            $this->line('   Menu "Pengaturan Aplikasi" akan muncul di bagian bawah sidebar.');
        }

        return self::SUCCESS;
    }
}

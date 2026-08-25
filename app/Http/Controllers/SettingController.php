<?php

namespace App\Http\Controllers;

use App\Support\ActivityLogger;
use App\Support\SiteConfig;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Pengaturan aplikasi — khusus Super Admin:
 * - Umum (nama aplikasi, tagline, logo, favicon)
 * - Halaman Homepage (konten landing page)
 * - SMTP (konfigurasi email + test kirim)
 */
class SettingController extends Controller
{
    public function index()
    {
        $this->requireSuperAdmin();

        return view('settings.index', [
            'siteName'    => SiteConfig::appName(),
            'siteTagline' => SiteConfig::appTagline(),
            'logoUrl'     => SiteConfig::logoUrl(),
            'faviconUrl'  => SiteConfig::faviconUrl(),
            'hasCustomLogo'    => (bool) Setting::get('site_logo'),
            'hasCustomFavicon' => (bool) Setting::get('site_favicon'),
            'homepage'    => SiteConfig::homepage(),
            'features'    => SiteConfig::homepageFeatures(),
            'steps'       => SiteConfig::homepageSteps(),
            'stats'       => SiteConfig::homepageStats(),
            'mail'        => SiteConfig::mailSettings(),
        ]);
    }

    /* ================= UMUM & LOGO ================= */

    public function updateGeneral(Request $request)
    {
        $this->requireSuperAdmin();

        $data = $request->validate([
            'site_name'    => ['required', 'string', 'max:50'],
            'site_tagline' => ['nullable', 'string', 'max:100'],
            'logo'         => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'favicon'      => ['nullable', 'image', 'mimes:png,ico', 'max:1024'],
        ], [
            'site_name.required' => 'Nama aplikasi wajib diisi.',
            'logo.image'   => 'Logo harus berupa gambar (PNG/JPG/WEBP/SVG).',
            'logo.max'     => 'Ukuran logo maksimal 2MB.',
            'favicon.image'=> 'Favicon harus berupa gambar (PNG/ICO).',
            'favicon.max'  => 'Ukuran favicon maksimal 1MB.',
        ]);

        Setting::set('site_name', trim($data['site_name']));
        Setting::set('site_tagline', strtoupper(trim($data['site_tagline'] ?? '')) ?: null);

        // Ganti logo
        if ($request->hasFile('logo')) {
            $this->deleteFile(Setting::get('site_logo'));
            Setting::set('site_logo', $request->file('logo')->store('settings', 'public'));
        }

        // Ganti favicon
        if ($request->hasFile('favicon')) {
            $this->deleteFile(Setting::get('site_favicon'));
            Setting::set('site_favicon', $request->file('favicon')->store('settings', 'public'));
        }

        ActivityLogger::log('settings', 'Memperbarui pengaturan umum (nama aplikasi/logo).', 'settings');

        return redirect()->route('settings.index', ['tab' => 'umum'])
            ->with('success', 'Pengaturan umum berhasil disimpan.');
    }

    public function resetLogo(Request $request)
    {
        $this->requireSuperAdmin();

        $this->deleteFile(Setting::get('site_logo'));
        Setting::set('site_logo', null);
        $this->deleteFile(Setting::get('site_favicon'));
        Setting::set('site_favicon', null);

        ActivityLogger::log('settings', 'Mengembalikan logo & favicon ke bawaan.', 'settings');

        return back()->with('success', 'Logo & favicon dikembalikan ke bawaan.');
    }

    /* ================= HOMEPAGE ================= */

    public function updateHomepage(Request $request)
    {
        $this->requireSuperAdmin();

        $data = $request->validate([
            'hero_badge'        => ['nullable', 'string', 'max:100'],
            'hero_title'        => ['required', 'string', 'max:150'],
            'hero_subtitle'     => ['nullable', 'string', 'max:500'],
            'hero_cta_text'     => ['nullable', 'string', 'max:50'],

            'features_label'    => ['nullable', 'string', 'max:50'],
            'features_title'    => ['required', 'string', 'max:100'],
            'features_subtitle' => ['nullable', 'string', 'max:300'],
            'features'          => ['nullable', 'array', 'max:12'],
            'features.*.icon'   => ['nullable', 'string', 'max:60'],
            'features.*.color'  => ['nullable', 'string', 'max:20'],
            'features.*.title'  => ['required_with:features', 'string', 'max:100'],
            'features.*.description' => ['nullable', 'string', 'max:300'],

            'steps_label'       => ['nullable', 'string', 'max:50'],
            'steps_title'       => ['required', 'string', 'max:100'],
            'steps_subtitle'    => ['nullable', 'string', 'max:300'],
            'steps'             => ['nullable', 'array', 'max:8'],
            'steps.*.title'     => ['required_with:steps', 'string', 'max:100'],
            'steps.*.description' => ['nullable', 'string', 'max:300'],

            'stats'             => ['nullable', 'array', 'max:8'],
            'stats.*.value'     => ['required_with:stats', 'string', 'max:20'],
            'stats.*.label'     => ['required_with:stats', 'string', 'max:50'],

            'cta_title'         => ['nullable', 'string', 'max:150'],
            'cta_text'          => ['nullable', 'string', 'max:300'],
            'cta_button_text'   => ['nullable', 'string', 'max:50'],
            'footer_text'       => ['nullable', 'string', 'max:150'],
        ], [
            'hero_title.required'    => 'Judul utama (hero) wajib diisi.',
            'features_title.required'=> 'Judul section fitur wajib diisi.',
            'steps_title.required'   => 'Judul section cara kerja wajib diisi.',
        ]);

        $map = [
            'homepage_hero_badge'     => 'hero_badge',
            'homepage_hero_title'     => 'hero_title',
            'homepage_hero_subtitle'  => 'hero_subtitle',
            'homepage_hero_cta_text'  => 'hero_cta_text',
            'homepage_features_label' => 'features_label',
            'homepage_features_title' => 'features_title',
            'homepage_features_subtitle' => 'features_subtitle',
            'homepage_steps_label'    => 'steps_label',
            'homepage_steps_title'    => 'steps_title',
            'homepage_steps_subtitle' => 'steps_subtitle',
            'homepage_cta_title'      => 'cta_title',
            'homepage_cta_text'       => 'cta_text',
            'homepage_cta_button_text'=> 'cta_button_text',
            'homepage_footer_text'    => 'footer_text',
        ];
        foreach ($map as $key => $field) {
            Setting::set($key, trim($data[$field] ?? '') ?: null);
        }

        // List dinamis disimpan sebagai JSON
        Setting::set('homepage_features', !empty($data['features']) ? json_encode(array_values($data['features'])) : null);
        Setting::set('homepage_steps', !empty($data['steps']) ? json_encode(array_values($data['steps'])) : null);
        Setting::set('homepage_stats', !empty($data['stats']) ? json_encode(array_values($data['stats'])) : null);

        ActivityLogger::log('settings', 'Memperbarui konten halaman homepage.', 'settings');

        return redirect()->route('settings.index', ['tab' => 'homepage'])
            ->with('success', 'Konten homepage berhasil disimpan.');
    }

    public function resetHomepage()
    {
        $this->requireSuperAdmin();

        SiteConfig::resetHomepage();

        ActivityLogger::log('settings', 'Mereset konten homepage ke bawaan.', 'settings');

        return redirect()->route('settings.index', ['tab' => 'homepage'])
            ->with('success', 'Konten homepage dikembalikan ke bawaan.');
    }

    /* ================= SMTP ================= */

    public function updateSmtp(Request $request)
    {
        $this->requireSuperAdmin();

        $data = $request->validate([
            'mail_mailer'       => ['required', 'in:smtp,log'],
            'mail_host'         => ['nullable', 'string', 'max:150'],
            'mail_port'         => ['nullable', 'integer', 'between:1,65535'],
            'mail_encryption'   => ['nullable', 'in:none,tls,ssl'],
            'mail_username'     => ['nullable', 'string', 'max:150'],
            'mail_password'     => ['nullable', 'string', 'max:200'],
            'mail_from_address' => ['nullable', 'email', 'max:150'],
            'mail_from_name'    => ['nullable', 'string', 'max:100'],
        ], [
            'mail_mailer.required' => 'Mailer wajib dipilih.',
            'mail_mailer.in'       => 'Mailer harus SMTP atau Log (development).',
            'mail_port.integer'    => 'Port harus berupa angka.',
            'mail_port.between'    => 'Port harus antara 1 - 65535.',
            'mail_from_address.email' => 'Alamat email pengirim tidak valid.',
        ]);

        Setting::set('mail_mailer', $data['mail_mailer']);
        Setting::set('mail_host', trim($data['mail_host'] ?? '') ?: null);
        Setting::set('mail_port', $data['mail_port'] ?? null);
        Setting::set('mail_encryption', $data['mail_encryption'] ?? 'tls');
        Setting::set('mail_username', trim($data['mail_username'] ?? '') ?: null);
        Setting::set('mail_from_address', trim($data['mail_from_address'] ?? '') ?: null);
        Setting::set('mail_from_name', trim($data['mail_from_name'] ?? '') ?: null);

        // Password: kosong = pertahankan yang lama
        if (!empty($data['mail_password'])) {
            Setting::set('mail_password', $data['mail_password']);
        }

        // Terapkan langsung ke runtime
        SiteConfig::applyMailConfig();

        ActivityLogger::log('settings', 'Memperbarui konfigurasi SMTP.', 'settings');

        return redirect()->route('settings.index', ['tab' => 'smtp'])
            ->with('success', 'Konfigurasi SMTP berhasil disimpan.');
    }

    public function testSmtp(Request $request)
    {
        $this->requireSuperAdmin();

        $data = $request->validate([
            'test_email_to' => ['required', 'email'],
        ], [
            'test_email_to.required' => 'Alamat email tujuan wajib diisi.',
            'test_email_to.email'    => 'Alamat email tujuan tidak valid.',
        ]);

        // Terapkan konfigurasi tersimpan sebelum kirim
        SiteConfig::applyMailConfig();

        if (config('mail.default') !== 'smtp') {
            return back()->with('error', 'Mailer aktif bukan SMTP. Aktifkan SMTP terlebih dahulu, lalu simpan.');
        }

        try {
            Mail::raw(
                "Ini adalah email percobaan dari " . SiteConfig::appName() . ".\n\n"
                . "Jika Anda menerima email ini, konfigurasi SMTP sudah benar.\n\n"
                . "Waktu kirim: " . now()->format('d-m-Y H:i:s'),
                function ($message) use ($data) {
                    $message->to($data['test_email_to'])
                        ->subject('[' . SiteConfig::appName() . '] Test Email SMTP');
                }
            );

            ActivityLogger::log('settings', 'Mengirim email percobaan SMTP ke ' . $data['test_email_to'] . '.', 'settings');

            return back()->with('success', 'Email percobaan berhasil dikirim ke ' . $data['test_email_to'] . '. Periksa inbox (atau folder spam).');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal mengirim email: ' . $e->getMessage());
        }
    }

    /* ================= Helper ================= */

    private function requireSuperAdmin(): void
    {
        abort_unless(auth()->user() && auth()->user()->hasRole('super_admin'), 403, 'Hanya Super Admin yang dapat mengakses pengaturan.');
    }

    private function deleteFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}

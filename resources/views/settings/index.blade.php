@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
    <div class="mb-3">
        <h1 class="page-title mb-0"><i class="bi bi-gear-fill me-2 text-primary"></i>Pengaturan</h1>
        <div class="text-muted small">Kelola aplikasi: umum & logo, halaman homepage, dan SMTP email</div>
    </div>

    @php $activeTab = request('tab', 'umum'); @endphp

    <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $activeTab === 'umum' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-umum" type="button" role="tab">
                <i class="bi bi-sliders me-1"></i>Umum & Logo
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $activeTab === 'homepage' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-homepage" type="button" role="tab">
                <i class="bi bi-window-desktop me-1"></i>Halaman Homepage
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $activeTab === 'smtp' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-smtp" type="button" role="tab">
                <i class="bi bi-envelope-gear me-1"></i>SMTP / Email
            </button>
        </li>
    </ul>

    <div class="tab-content">
        {{-- ============ TAB: UMUM & LOGO ============ --}}
        <div class="tab-pane fade {{ $activeTab === 'umum' ? 'show active' : '' }}" id="tab-umum" role="tabpanel">
            <div class="row g-3">
                <div class="col-lg-8">
                    <div class="card h-100">
                        <div class="card-header py-3"><i class="bi bi-sliders me-2 text-primary"></i>Identitas Aplikasi</div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('settings.general') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label small fw-600">Nama Aplikasi <span class="text-danger">*</span></label>
                                    <input type="text" name="site_name" value="{{ old('site_name', $siteName) }}" class="form-control" maxlength="50" required>
                                    <div class="form-text">Ditampilkan di sidebar, halaman login, dan homepage.</div>
                                    @error('site_name')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-600">Tagline</label>
                                    <input type="text" name="site_tagline" value="{{ old('site_tagline', $siteTagline) }}" class="form-control" maxlength="100" placeholder="MONITORING PROGRES KERJA">
                                    <div class="form-text">Teks kecil di bawah nama aplikasi pada sidebar.</div>
                                    @error('site_tagline')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-600">Logo Aplikasi</label>
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <img src="{{ $logoUrl }}" alt="Logo" class="border rounded bg-light" style="width:56px;height:56px;object-fit:contain;padding:4px">
                                        <input type="file" name="logo" class="form-control" accept=".png,.jpg,.jpeg,.webp,.svg">
                                    </div>
                                    <div class="form-text">Format PNG/JPG/WEBP/SVG, maksimal 2MB. Disarankan rasio 1:1 (persegi).</div>
                                    @error('logo')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-600">Favicon</label>
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <img src="{{ $faviconUrl }}" alt="Favicon" class="border rounded bg-light" style="width:32px;height:32px;object-fit:contain;padding:2px">
                                        <input type="file" name="favicon" class="form-control" accept=".png,.ico">
                                    </div>
                                    <div class="form-text">Ikon kecil pada tab browser. Format PNG/ICO, maksimal 1MB.</div>
                                    @error('favicon')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Pengaturan Umum</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-header py-3"><i class="bi bi-arrow-counterclockwise me-2 text-primary"></i>Reset Logo</div>
                        <div class="card-body">
                            <p class="small text-muted">
                                Mengembalikan logo &amp; favicon ke file bawaan aplikasi
                                (<code>logo_simproker.png</code>).
                            </p>
                            <form method="POST" action="{{ route('settings.general.reset-logo') }}"
                                  onsubmit="return confirm('Kembalikan logo & favicon ke bawaan?')">
                                @csrf
                                <button class="btn btn-outline-danger btn-sm {{ $hasCustomLogo || $hasCustomFavicon ? '' : 'disabled' }}">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset ke Bawaan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============ TAB: HOMEPAGE ============ --}}
        <div class="tab-pane fade {{ $activeTab === 'homepage' ? 'show active' : '' }}" id="tab-homepage" role="tabpanel">
            <form method="POST" action="{{ route('settings.homepage') }}" id="homepageForm">
                @csrf

                <div class="card mb-3">
                    <div class="card-header py-3"><i class="bi bi-box-arrow-in-down-left me-2 text-primary"></i>Bagian Hero (Pembuka)</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-600">Teks Badge</label>
                                <input type="text" name="hero_badge" value="{{ old('hero_badge', $homepage['hero_badge']) }}" class="form-control" maxlength="100">
                            </div>
                            <div class="col-md-8">
                                <label class="form-label small fw-600">Judul Utama <span class="text-danger">*</span></label>
                                <input type="text" name="hero_title" value="{{ old('hero_title', $homepage['hero_title']) }}" class="form-control" maxlength="150" required>
                                <div class="form-text">Gunakan <code>*teks*</code> untuk mewarnai bagian tertentu, contoh: Kelola Pekerjaan dengan <code>*Real-Time*</code></div>
                                @error('hero_title')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-600">Deskripsi</label>
                                <textarea name="hero_subtitle" rows="2" class="form-control" maxlength="500">{{ old('hero_subtitle', $homepage['hero_subtitle']) }}</textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-600">Teks Tombol CTA</label>
                                <input type="text" name="hero_cta_text" value="{{ old('hero_cta_text', $homepage['hero_cta_text']) }}" class="form-control" maxlength="50">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-stars me-2 text-primary"></i>Bagian Fitur</span>
                    </div>
                    <div class="card-body">
                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="form-label small fw-600">Label Kecil</label>
                                <input type="text" name="features_label" value="{{ old('features_label', $homepage['features_label']) }}" class="form-control" maxlength="50">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-600">Judul Section <span class="text-danger">*</span></label>
                                <input type="text" name="features_title" value="{{ old('features_title', $homepage['features_title']) }}" class="form-control" maxlength="100" required>
                                @error('features_title')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small fw-600">Sub Judul</label>
                                <input type="text" name="features_subtitle" value="{{ old('features_subtitle', $homepage['features_subtitle']) }}" class="form-control" maxlength="300">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label small fw-600 mb-0">Kartu Fitur</label>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="addFeatureBtn">
                                <i class="bi bi-plus-lg me-1"></i>Tambah Fitur
                            </button>
                        </div>
                        <div id="featureRows" class="row g-2"></div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header py-3"><i class="bi bi-arrow-repeat me-2 text-primary"></i>Bagian Cara Kerja</div>
                    <div class="card-body">
                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="form-label small fw-600">Label Kecil</label>
                                <input type="text" name="steps_label" value="{{ old('steps_label', $homepage['steps_label']) }}" class="form-control" maxlength="50">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-600">Judul Section <span class="text-danger">*</span></label>
                                <input type="text" name="steps_title" value="{{ old('steps_title', $homepage['steps_title']) }}" class="form-control" maxlength="100" required>
                                @error('steps_title')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small fw-600">Sub Judul</label>
                                <input type="text" name="steps_subtitle" value="{{ old('steps_subtitle', $homepage['steps_subtitle']) }}" class="form-control" maxlength="300">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label small fw-600 mb-0">Langkah-langkah</label>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="addStepBtn">
                                <i class="bi bi-plus-lg me-1"></i>Tambah Langkah
                            </button>
                        </div>
                        <div id="stepRows" class="row g-2"></div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-lg-7">
                        <div class="card h-100">
                            <div class="card-header py-3"><i class="bi bi-123 me-2 text-primary"></i>Bagian Statistik</div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label small fw-600 mb-0">Item Statistik</label>
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="addStatBtn">
                                        <i class="bi bi-plus-lg me-1"></i>Tambah Statistik
                                    </button>
                                </div>
                                <div id="statRows" class="row g-2"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="card h-100">
                            <div class="card-header py-3"><i class="bi bi-megaphone me-2 text-primary"></i>Bagian CTA & Footer</div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label small fw-600">Judul CTA</label>
                                    <input type="text" name="cta_title" value="{{ old('cta_title', $homepage['cta_title']) }}" class="form-control" maxlength="150">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-600">Teks CTA</label>
                                    <textarea name="cta_text" rows="2" class="form-control" maxlength="300">{{ old('cta_text', $homepage['cta_text']) }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-600">Teks Tombol CTA</label>
                                    <input type="text" name="cta_button_text" value="{{ old('cta_button_text', $homepage['cta_button_text']) }}" class="form-control" maxlength="50">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-600">Teks Footer</label>
                                    <input type="text" name="footer_text" value="{{ old('footer_text', $homepage['footer_text']) }}" class="form-control" maxlength="150">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-3">
                    <button class="btn btn-primary" type="submit"><i class="bi bi-save me-1"></i>Simpan Konten Homepage</button>
                    <a href="{{ route('landing') }}" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-eye me-1"></i>Lihat Hasil</a>
                </div>
            </form>

            <form method="POST" action="{{ route('settings.homepage.reset') }}" class="mt-2"
                  onsubmit="return confirm('Reset seluruh konten homepage ke bawaan? Perubahan Anda akan hilang.')">
                @csrf
                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset Homepage ke Bawaan</button>
            </form>
        </div>

        {{-- ============ TAB: SMTP ============ --}}
        <div class="tab-pane fade {{ $activeTab === 'smtp' ? 'show active' : '' }}" id="tab-smtp" role="tabpanel">
            <div class="row g-3">
                <div class="col-lg-8">
                    <div class="card h-100">
                        <div class="card-header py-3"><i class="bi bi-envelope-gear me-2 text-primary"></i>Konfigurasi SMTP</div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('settings.smtp') }}">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label small fw-600">Mailer <span class="text-danger">*</span></label>
                                        <select name="mail_mailer" class="form-select" required>
                                            <option value="smtp" {{ old('mail_mailer', $mail['mail_mailer']) === 'smtp' ? 'selected' : '' }}>SMTP (production)</option>
                                            <option value="log" {{ old('mail_mailer', $mail['mail_mailer']) === 'log' ? 'selected' : '' }}>Log (development)</option>
                                        </select>
                                        <div class="form-text">Pilih <b>Log</b> untuk men-testing tanpa kirim email asli.</div>
                                        @error('mail_mailer')<div class="text-danger small">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label small fw-600">SMTP Host</label>
                                        <input type="text" name="mail_host" value="{{ old('mail_host', $mail['mail_host']) }}" class="form-control" placeholder="smtp.gmail.com / mail.domain.com">
                                        @error('mail_host')<div class="text-danger small">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small fw-600">Port</label>
                                        <input type="number" name="mail_port" value="{{ old('mail_port', $mail['mail_port']) }}" class="form-control" placeholder="587">
                                        @error('mail_port')<div class="text-danger small">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-600">Enkripsi</label>
                                        <select name="mail_encryption" class="form-select">
                                            <option value="tls" {{ old('mail_encryption', $mail['mail_encryption']) === 'tls' ? 'selected' : '' }}>TLS (587)</option>
                                            <option value="ssl" {{ old('mail_encryption', $mail['mail_encryption']) === 'ssl' ? 'selected' : '' }}>SSL (465)</option>
                                            <option value="none" {{ old('mail_encryption', $mail['mail_encryption']) === 'none' ? 'selected' : '' }}>Tanpa Enkripsi (25)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-600">Username</label>
                                        <input type="text" name="mail_username" value="{{ old('mail_username', $mail['mail_username']) }}" class="form-control" placeholder="email@domain.com">
                                        @error('mail_username')<div class="text-danger small">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-600">Password</label>
                                        <input type="password" name="mail_password" value="" class="form-control" placeholder="{{ $mail['mail_password_set'] ? '•••••• (tersimpan, biarkan kosong jika tidak diubah)' : 'Belum diset' }}" autocomplete="new-password">
                                        @error('mail_password')<div class="text-danger small">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-600">Email Pengirim (From Address)</label>
                                        <input type="email" name="mail_from_address" value="{{ old('mail_from_address', $mail['mail_from_address']) }}" class="form-control" placeholder="noreply@domain.com">
                                        @error('mail_from_address')<div class="text-danger small">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-600">Nama Pengirim (From Name)</label>
                                        <input type="text" name="mail_from_name" value="{{ old('mail_from_name', $mail['mail_from_name']) }}" class="form-control">
                                        @error('mail_from_name')<div class="text-danger small">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <button class="btn btn-primary mt-3"><i class="bi bi-save me-1"></i>Simpan Konfigurasi SMTP</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-header py-3"><i class="bi bi-send-check me-2 text-primary"></i>Test Kirim Email</div>
                        <div class="card-body">
                            <p class="small text-muted">Simpan konfigurasi terlebih dahulu, lalu kirim email percobaan untuk memastikan SMTP bekerja.</p>
                            <form method="POST" action="{{ route('settings.smtp.test') }}">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label small fw-600">Kirim Test Ke <span class="text-danger">*</span></label>
                                    <input type="email" name="test_email_to" value="{{ old('test_email_to') }}" class="form-control" placeholder="email@tujuan.com" required>
                                    @error('test_email_to')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                <button class="btn btn-warning w-100"><i class="bi bi-send me-1"></i>Kirim Email Percobaan</button>
                            </form>
                            <hr>
                            <div class="small text-muted">
                                <div class="fw-600 mb-1"><i class="bi bi-info-circle me-1"></i>Catatan:</div>
                                <ul class="mb-0 ps-3">
                                    <li>SMTP digunakan untuk reset password &amp; notifikasi email.</li>
                                    <li>Gmail: aktifkan <b>App Password</b> (2FA), gunakan port 587/TLS.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        /* ============ Dynamic rows: FEATURES ============ */
        const featureColors = ['blue', 'green', 'orange', 'purple', 'red', 'cyan'];
        const features = @json(old('features', $features));
        const featureRows = document.getElementById('featureRows');
        const featureTpl = document.getElementById('featureRowTpl');

        function addFeature(data = {}) {
            const idx = featureRows.children.length;
            const node = featureTpl.content.cloneNode(true);
            node.querySelector('[data-color]').name = `features[${idx}][color]`;
            node.querySelector('[data-color]').value = data.color || 'blue';
            node.querySelector('[data-icon]').name = `features[${idx}][icon]`;
            node.querySelector('[data-icon]').value = data.icon || '';
            node.querySelector('[data-title]').name = `features[${idx}][title]`;
            node.querySelector('[data-title]').value = data.title || '';
            node.querySelector('[data-desc]').name = `features[${idx}][description]`;
            node.querySelector('[data-desc]').value = data.description || '';
            featureRows.appendChild(node);
        }
        features.length ? features.forEach(f => addFeature(f)) : addFeature();

        featureRows.addEventListener('click', e => {
            if (e.target.closest('.remove-row')) {
                e.target.closest('.row-item').remove();
                reindex(featureRows, 'features');
            }
        });
        document.getElementById('addFeatureBtn').addEventListener('click', () => addFeature());

        /* ============ Dynamic rows: STEPS ============ */
        const steps = @json(old('steps', $steps));
        const stepRows = document.getElementById('stepRows');
        const stepTpl = document.getElementById('stepRowTpl');

        function addStep(data = {}) {
            const idx = stepRows.children.length;
            const node = stepTpl.content.cloneNode(true);
            node.querySelector('[data-num]').textContent = idx + 1;
            node.querySelector('[data-title]').name = `steps[${idx}][title]`;
            node.querySelector('[data-title]').value = data.title || '';
            node.querySelector('[data-desc]').name = `steps[${idx}][description]`;
            node.querySelector('[data-desc]').value = data.description || '';
            stepRows.appendChild(node);
        }
        steps.length ? steps.forEach(s => addStep(s)) : addStep();

        stepRows.addEventListener('click', e => {
            if (e.target.closest('.remove-row')) {
                e.target.closest('.row-item').remove();
                reindex(stepRows, 'steps');
            }
        });
        document.getElementById('addStepBtn').addEventListener('click', () => addStep());

        /* ============ Dynamic rows: STATS ============ */
        const stats = @json(old('stats', $stats));
        const statRows = document.getElementById('statRows');
        const statTpl = document.getElementById('statRowTpl');

        function addStat(data = {}) {
            const idx = statRows.children.length;
            const node = statTpl.content.cloneNode(true);
            node.querySelector('[data-value]').name = `stats[${idx}][value]`;
            node.querySelector('[data-value]').value = data.value || '';
            node.querySelector('[data-label]').name = `stats[${idx}][label]`;
            node.querySelector('[data-label]').value = data.label || '';
            statRows.appendChild(node);
        }
        stats.length ? stats.forEach(s => addStat(s)) : addStat();

        statRows.addEventListener('click', e => {
            if (e.target.closest('.remove-row')) {
                e.target.closest('.row-item').remove();
                reindex(statRows, 'stats');
            }
        });
        document.getElementById('addStatBtn').addEventListener('click', () => addStat());

        /* ============ Reindex field names setelah remove ============ */
        function reindex(container, prefix) {
            [...container.querySelectorAll('.row-item')].forEach((item, i) => {
                item.querySelectorAll('[name]').forEach(el => {
                    el.name = el.name.replace(new RegExp(`^${prefix}\\[\\d+\\]`), `${prefix}[${i}]`);
                });
                const num = item.querySelector('[data-num]');
                if (num) num.textContent = i + 1;
            });
        }

        /* ============ Validasi minimal 1 baris ============ */
        document.getElementById('homepageForm').addEventListener('submit', function (e) {
            e.preventDefault();
            let invalid = false;
            this.querySelectorAll('input[required], textarea[required]').forEach(el => {
                if (!el.value.trim()) { invalid = true; }
            });
            if (invalid) {
                e.stopPropagation();
                this.reportValidity();
                return;
            }
            this.submit();
        });
    });
</script>
@endpush

@once
    @push('scripts')
        <template id="featureRowTpl">
            <div class="col-12 row-item">
                <div class="border rounded p-2 bg-light">
                    <div class="row g-2 align-items-center">
                        <div class="col-auto">
                            <button type="button" class="btn btn-outline-danger btn-sm remove-row" title="Hapus"><i class="bi bi-x-lg"></i></button>
                        </div>
                        <div class="col-auto" style="min-width:110px">
                            <select data-color class="form-select form-select-sm">
                                @foreach(['blue' => 'Biru', 'green' => 'Hijau', 'orange' => 'Oranye', 'purple' => 'Ungu', 'red' => 'Merah', 'cyan' => 'Cyan'] as $val => $label)
                                    <option value="{{ $val }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-auto" style="min-width:180px">
                            <input type="text" data-icon class="form-control form-control-sm" placeholder="ikon: bi-briefcase" maxlength="60">
                        </div>
                        <div class="col" style="min-width:150px">
                            <input type="text" data-title class="form-control form-control-sm" placeholder="Judul fitur *" maxlength="100">
                        </div>
                        <div class="col-12">
                            <textarea data-desc rows="1" class="form-control form-control-sm" placeholder="Deskripsi singkat" maxlength="300"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <template id="stepRowTpl">
            <div class="col-md-6 row-item">
                <div class="border rounded p-2 bg-light">
                    <div class="d-flex gap-2 align-items-start">
                        <span class="badge bg-primary rounded-pill mt-1" data-num>1</span>
                        <div class="flex-grow-1">
                            <input type="text" data-title class="form-control form-control-sm mb-1" placeholder="Judul langkah *" maxlength="100">
                            <textarea data-desc rows="1" class="form-control form-control-sm" placeholder="Deskripsi" maxlength="300"></textarea>
                        </div>
                        <button type="button" class="btn btn-outline-danger btn-sm remove-row" title="Hapus"><i class="bi bi-x-lg"></i></button>
                    </div>
                </div>
            </div>
        </template>

        <template id="statRowTpl">
            <div class="col-md-6 row-item">
                <div class="border rounded p-2 bg-light d-flex gap-2 align-items-center">
                    <input type="text" data-value class="form-control form-control-sm" style="max-width:100px" placeholder="+6" maxlength="20">
                    <input type="text" data-label class="form-control form-control-sm" placeholder="Label statistik *" maxlength="50">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-row" title="Hapus"><i class="bi bi-x-lg"></i></button>
                </div>
            </div>
        </template>
    @endpush
@endonce

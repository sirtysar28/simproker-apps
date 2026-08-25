@php
    use App\Support\SiteConfig;

    $siteName = SiteConfig::appName();
    $siteLogo = SiteConfig::logoUrl();
    $homepage = SiteConfig::homepage();
    $features = SiteConfig::homepageFeatures();
    $steps = SiteConfig::homepageSteps();
    $stats = SiteConfig::homepageStats();

    // Parsing *teks* pada judul hero → highlight biru
    $heroTitleParts = preg_split('/\*([^*]+)\*/', $homepage['hero_title'], -1, PREG_SPLIT_DELIM_CAPTURE);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ SiteConfig::faviconUrl() }}">
    <title>{{ $siteName }} — {{ $homepage['footer_text'] ?: 'Sistem Monitoring Progres Kerja' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sp-primary: #1a3a6b;
            --sp-primary-dark: #122a4f;
            --sp-accent: #2f6fed;
            --sp-bg: #f2f5fa;
            --sp-glow: rgba(47,111,237,.15);
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #2c3e50;
            overflow-x: hidden;
        }

        /* ---- Navbar ---- */
        .landing-nav {
            position: fixed; top: 0; left: 0; right: 0;
            z-index: 1050;
            padding: .75rem 0;
            transition: background .3s, box-shadow .3s;
        }
        .landing-nav.scrolled {
            background: rgba(26,58,107,.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,.15);
        }
        .nav-brand { display: flex; align-items: center; gap: .55rem; text-decoration: none; }
        .nav-brand img { width: 34px; height: 34px; object-fit: contain; }
        .nav-brand span { color: #fff; font-weight: 700; font-size: 1.1rem; letter-spacing: .5px; }
        .nav-links a {
            color: rgba(255,255,255,.78);
            text-decoration: none;
            font-size: .88rem;
            font-weight: 500;
            padding: .4rem .85rem;
            border-radius: .45rem;
            transition: color .2s, background .2s;
        }
        .nav-links a:hover { color: #fff; background: rgba(255,255,255,.1); }
        .btn-login-nav {
            background: var(--sp-accent);
            color: #fff !important;
            font-weight: 600;
            padding: .45rem 1.3rem !important;
            border-radius: .5rem !important;
            transition: transform .15s, box-shadow .15s;
        }
        .btn-login-nav:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(47,111,237,.4); }

        /* ---- Hero ---- */
        .hero {
            min-height: 100vh;
            background: linear-gradient(160deg, var(--sp-primary) 0%, var(--sp-primary-dark) 55%, #0c1f3d 100%);
            display: flex; align-items: center;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, var(--sp-glow) 0%, transparent 70%);
            top: -120px; right: -120px;
            border-radius: 50%;
        }
        .hero::after {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(47,111,237,.08) 0%, transparent 70%);
            bottom: -80px; left: -80px;
            border-radius: 50%;
        }
        .hero-content { position: relative; z-index: 2; }
        .hero-badge {
            display: inline-flex; align-items: center; gap: .45rem;
            background: rgba(47,111,237,.15);
            border: 1px solid rgba(47,111,237,.3);
            color: #8db8ff;
            padding: .35rem 1rem;
            border-radius: 999px;
            font-size: .78rem;
            font-weight: 600;
            letter-spacing: .5px;
            margin-bottom: 1.25rem;
        }
        .hero h1 {
            color: #fff;
            font-weight: 800;
            font-size: 3rem;
            line-height: 1.15;
            margin-bottom: 1rem;
        }
        .hero h1 span { color: var(--sp-accent); }
        .hero-sub {
            color: rgba(255,255,255,.65);
            font-size: 1.1rem;
            max-width: 520px;
            margin-bottom: 2rem;
            line-height: 1.7;
        }
        .hero-actions { display: flex; gap: .85rem; flex-wrap: wrap; }
        .btn-cta {
            display: inline-flex; align-items: center; gap: .5rem;
            padding: .75rem 1.8rem;
            border-radius: .6rem;
            font-weight: 700;
            font-size: .95rem;
            text-decoration: none;
            transition: transform .15s, box-shadow .15s;
        }
        .btn-cta:hover { transform: translateY(-2px); color: #fff; }
        .btn-cta-primary {
            background: var(--sp-accent);
            color: #fff;
            box-shadow: 0 4px 20px rgba(47,111,237,.35);
        }
        .btn-cta-primary:hover { box-shadow: 0 6px 28px rgba(47,111,237,.5); }
        .btn-cta-outline {
            background: transparent;
            color: #fff;
            border: 2px solid rgba(255,255,255,.25);
        }
        .btn-cta-outline:hover { border-color: rgba(255,255,255,.5); background: rgba(255,255,255,.05); }
        .hero-visual {
            position: relative;
            z-index: 2;
        }
        .hero-mockup {
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 1rem;
            padding: 1.5rem;
            backdrop-filter: blur(6px);
        }
        .mockup-bar {
            display: flex; gap: .4rem; margin-bottom: 1rem;
        }
        .mockup-dot { width: 10px; height: 10px; border-radius: 50%; }
        .mockup-dot:nth-child(1) { background: #ff5f57; }
        .mockup-dot:nth-child(2) { background: #febc2e; }
        .mockup-dot:nth-child(3) { background: #28c840; }
        .mockup-row {
            height: 12px;
            border-radius: 6px;
            background: rgba(255,255,255,.08);
            margin-bottom: .65rem;
        }
        .mockup-row:nth-child(2) { width: 80%; }
        .mockup-row:nth-child(3) { width: 65%; }
        .mockup-card-row {
            display: flex; gap: .65rem; margin-top: 1rem;
        }
        .mockup-card {
            flex: 1;
            height: 80px;
            border-radius: .6rem;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.08);
        }
        .mockup-card.accent { background: rgba(47,111,237,.15); border-color: rgba(47,111,237,.25); }
        .mockup-stat-row {
            display: flex; gap: .5rem; margin-top: .75rem;
        }
        .mockup-stat {
            flex: 1; height: 50px; border-radius: .5rem;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.08);
        }

        /* Floating elements */
        .float-badge {
            position: absolute;
            background: rgba(255,255,255,.95);
            border-radius: .65rem;
            padding: .55rem .85rem;
            box-shadow: 0 8px 30px rgba(0,0,0,.15);
            display: flex; align-items: center; gap: .5rem;
            font-size: .8rem; font-weight: 600;
            color: #1a3a6b;
            animation: floatBounce 3s ease-in-out infinite;
            z-index: 3;
        }
        .float-badge i { font-size: 1.1rem; }
        .float-badge.badge-green i { color: #28c840; }
        .float-badge.badge-blue i { color: var(--sp-accent); }
        .float-badge.badge-orange i { color: #f59e0b; }
        .float-1 { top: 15%; right: -10px; animation-delay: 0s; }
        .float-2 { bottom: 20%; left: -20px; animation-delay: 1s; }
        .float-3 { top: 55%; right: -30px; animation-delay: 2s; }
        @keyframes floatBounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        /* ---- Section common ---- */
        .section-title {
            font-weight: 800;
            font-size: 2rem;
            color: var(--sp-primary);
            margin-bottom: .5rem;
        }
        .section-sub {
            color: #6b7c93;
            font-size: 1.05rem;
            max-width: 560px;
            margin: 0 auto 3rem;
        }
        .section-label {
            display: inline-flex; align-items: center; gap: .4rem;
            color: var(--sp-accent);
            font-weight: 700;
            font-size: .8rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: .6rem;
        }

        /* ---- Features ---- */
        .features { padding: 5.5rem 0; background: #fff; }
        .feature-card {
            background: #fff;
            border: 1px solid #e8edf5;
            border-radius: 1rem;
            padding: 2rem 1.5rem;
            text-align: center;
            transition: transform .2s, box-shadow .2s, border-color .2s;
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 36px rgba(26,58,107,.1);
            border-color: var(--sp-accent);
        }
        .feature-icon {
            width: 60px; height: 60px;
            border-radius: 14px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        .feature-icon.blue { background: #eef4ff; color: var(--sp-accent); }
        .feature-icon.green { background: #ecfdf5; color: #059669; }
        .feature-icon.orange { background: #fff7ed; color: #ea580c; }
        .feature-icon.purple { background: #f5f3ff; color: #7c3aed; }
        .feature-icon.red { background: #fef2f2; color: #dc2626; }
        .feature-icon.cyan { background: #ecfeff; color: #0891b2; }
        .feature-card h5 { font-weight: 700; font-size: 1.05rem; margin-bottom: .5rem; color: var(--sp-primary); }
        .feature-card p { color: #6b7c93; font-size: .88rem; line-height: 1.6; margin: 0; }

        /* ---- How it works ---- */
        .how-it-works { padding: 5.5rem 0; background: var(--sp-bg); }
        .step-card {
            text-align: center;
            position: relative;
            padding: 0 1rem;
        }
        .step-number {
            width: 48px; height: 48px;
            border-radius: 50%;
            background: var(--sp-accent);
            color: #fff;
            font-weight: 800;
            font-size: 1.2rem;
            display: inline-flex; align-items: center; justify-content: center;
            margin-bottom: 1rem;
            box-shadow: 0 4px 14px rgba(47,111,237,.3);
        }
        .step-card h5 { font-weight: 700; color: var(--sp-primary); margin-bottom: .4rem; }
        .step-card p { color: #6b7c93; font-size: .88rem; }
        .step-connector {
            position: absolute;
            top: 24px;
            left: calc(50% + 32px);
            width: calc(100% - 64px);
            height: 2px;
            background: linear-gradient(90deg, var(--sp-accent), rgba(47,111,237,.15));
        }
        .step-connector::after {
            content: '';
            position: absolute;
            right: -3px; top: -3px;
            border: 4px solid transparent;
            border-left: 6px solid rgba(47,111,237,.2);
        }

        /* ---- Stats ---- */
        .stats-section {
            padding: 4.5rem 0;
            background: linear-gradient(135deg, var(--sp-primary) 0%, var(--sp-primary-dark) 100%);
        }
        .stat-item { text-align: center; padding: 1rem; }
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #fff;
        }
        .stat-number span { color: var(--sp-accent); }
        .stat-label { color: rgba(255,255,255,.6); font-size: .88rem; font-weight: 500; margin-top: .2rem; }

        /* ---- CTA ---- */
        .cta-section { padding: 5.5rem 0; background: #fff; }
        .cta-box {
            background: linear-gradient(135deg, var(--sp-primary), var(--sp-primary-dark));
            border-radius: 1.25rem;
            padding: 3.5rem 2.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .cta-box::before {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(47,111,237,.2), transparent 70%);
            top: -100px; right: -100px;
            border-radius: 50%;
        }
        .cta-box h2 { color: #fff; font-weight: 800; font-size: 1.9rem; margin-bottom: .75rem; position: relative; }
        .cta-box p { color: rgba(255,255,255,.65); font-size: 1.05rem; max-width: 500px; margin: 0 auto 2rem; position: relative; }
        .cta-box .btn-cta { position: relative; }

        /* ---- Footer ---- */
        .landing-footer {
            background: #0c1f3d;
            padding: 2.5rem 0;
            text-align: center;
        }
        .landing-footer .footer-brand {
            display: flex; align-items: center; justify-content: center; gap: .5rem;
            margin-bottom: .6rem;
        }
        .landing-footer .footer-brand img { width: 28px; height: 28px; object-fit: contain; }
        .landing-footer .footer-brand span { color: #fff; font-weight: 700; font-size: 1rem; }
        .landing-footer .footer-text { color: rgba(255,255,255,.4); font-size: .8rem; }
        .landing-footer .footer-text a { color: var(--sp-accent); text-decoration: none; font-weight: 600; }
        .landing-footer .footer-text a:hover { text-decoration: underline; }

        /* ---- Responsive ---- */
        @media (max-width: 991.98px) {
            .hero h1 { font-size: 2.2rem; }
            .hero-visual { margin-top: 3rem; }
            .float-badge { display: none; }
            .step-connector { display: none; }
        }
        @media (max-width: 575.98px) {
            .hero h1 { font-size: 1.75rem; }
            .hero-sub { font-size: .95rem; }
            .section-title { font-size: 1.5rem; }
            .stat-number { font-size: 1.8rem; }
            .cta-box { padding: 2.5rem 1.5rem; }
            .cta-box h2 { font-size: 1.4rem; }
        }
    </style>
</head>
<body>

<!-- ========== NAVBAR ========== -->
<nav class="landing-nav" id="landingNav">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <a href="/" class="nav-brand">
                <img src="{{ $siteLogo }}" alt="{{ $siteName }}" style="width:34px;height:34px;object-fit:contain">
                <span>{{ $siteName }}</span>
            </a>
            <div class="d-none d-md-flex align-items-center gap-1 nav-links">
                <a href="#fitur">Fitur</a>
                <a href="#cara-kerja">Cara Kerja</a>
                <a href="#statistik">Keunggulan</a>
                <a href="{{ route('login') }}" class="btn-login-nav">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </a>
            </div>
            <a href="{{ route('login') }}" class="btn-login-nav d-md-none" style="padding:.4rem 1rem !important;font-size:.85rem">
                <i class="bi bi-box-arrow-in-right"></i>
            </a>
        </div>
    </div>
</nav>

<!-- ========== HERO ========== -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-content">
                <div class="hero-badge">
                    <i class="bi bi-lightning-charge-fill"></i> {{ $homepage['hero_badge'] }}
                </div>
                <h1>
                    @foreach ($heroTitleParts as $i => $part)
                        @if ($part !== '')
                            @if ($i % 2 === 1)<span>{{ $part }}</span>@else{{ $part }}@endif
                        @endif
                    @endforeach
                </h1>
                <p class="hero-sub">{{ $homepage['hero_subtitle'] }}</p>
                <div class="hero-actions">
                    <a href="{{ route('login') }}" class="btn-cta btn-cta-primary">
                        <i class="bi bi-box-arrow-in-right"></i> {{ $homepage['hero_cta_text'] ?: 'Mulai Sekarang' }}
                    </a>
                    <a href="#fitur" class="btn-cta btn-cta-outline">
                        <i class="bi bi-grid-3x3-gap"></i> Lihat Fitur
                    </a>
                </div>
            </div>
            <div class="col-lg-6 hero-visual">
                <div class="hero-mockup">
                    <div class="mockup-bar">
                        <div class="mockup-dot"></div>
                        <div class="mockup-dot"></div>
                        <div class="mockup-dot"></div>
                    </div>
                    <div class="mockup-row" style="width:45%"></div>
                    <div class="mockup-row"></div>
                    <div class="mockup-row"></div>
                    <div class="mockup-card-row">
                        <div class="mockup-card accent"></div>
                        <div class="mockup-card"></div>
                        <div class="mockup-card"></div>
                    </div>
                    <div class="mockup-stat-row">
                        <div class="mockup-stat"></div>
                        <div class="mockup-stat"></div>
                        <div class="mockup-stat"></div>
                        <div class="mockup-stat"></div>
                    </div>
                    <div class="mockup-row" style="width:90%;margin-top:1rem"></div>
                    <div class="mockup-row" style="width:75%"></div>
                </div>
                <!-- Floating badges -->
                <div class="float-badge badge-green float-1">
                    <i class="bi bi-check-circle-fill"></i> Selesai 100%
                </div>
                <div class="float-badge badge-blue float-2">
                    <i class="bi bi-geo-alt-fill"></i> GPS Tracking
                </div>
                <div class="float-badge badge-orange float-3">
                    <i class="bi bi-bell-fill"></i> Notifikasi
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== FEATURES ========== -->
<section class="features" id="fitur">
    <div class="container">
        <div class="text-center">
            <div class="section-label"><i class="bi bi-stars"></i> {{ $homepage['features_label'] }}</div>
            <h2 class="section-title">{{ $homepage['features_title'] }}</h2>
            <p class="section-sub">{{ $homepage['features_subtitle'] }}</p>
        </div>
        <div class="row g-4">
            @foreach ($features as $feature)
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon {{ $feature['color'] ?? 'blue' }}"><i class="bi {{ $feature['icon'] ?? 'bi-star' }}"></i></div>
                        <h5>{{ $feature['title'] }}</h5>
                        <p>{{ $feature['description'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ========== HOW IT WORKS ========== -->
<section class="how-it-works" id="cara-kerja">
    <div class="container">
        <div class="text-center">
            <div class="section-label"><i class="bi bi-arrow-repeat"></i> {{ $homepage['steps_label'] }}</div>
            <h2 class="section-title">{{ $homepage['steps_title'] }}</h2>
            <p class="section-sub">{{ $homepage['steps_subtitle'] }}</p>
        </div>
        <div class="row g-4 mt-2">
            @foreach ($steps as $i => $step)
                <div class="col-md-3 col-6">
                    <div class="step-card">
                        <div class="step-number">{{ $i + 1 }}</div>
                        <h5>{{ $step['title'] }}</h5>
                        <p>{{ $step['description'] }}</p>
                        @if ($i < count($steps) - 1)
                            <div class="step-connector d-none d-md-block"></div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ========== STATS ========== -->
<section class="stats-section" id="statistik">
    <div class="container">
        <div class="row">
            @foreach ($stats as $stat)
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">{{ $stat['value'] }}</div>
                        <div class="stat-label">{{ $stat['label'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ========== CTA ========== -->
<section class="cta-section">
    <div class="container">
        <div class="cta-box">
            <h2>{{ $homepage['cta_title'] }}</h2>
            <p>{{ $homepage['cta_text'] }}</p>
            <a href="{{ route('login') }}" class="btn-cta btn-cta-primary">
                <i class="bi bi-box-arrow-in-right"></i> {{ $homepage['cta_button_text'] ?: 'Masuk' }}
            </a>
        </div>
    </div>
</section>

<!-- ========== FOOTER ========== -->
<footer class="landing-footer">
    <div class="container">
        <div class="footer-brand">
            <img src="{{ $siteLogo }}" alt="{{ $siteName }}" style="width:28px;height:28px;object-fit:contain">
            <span>{{ $siteName }}</span>
        </div>
        <div class="footer-text">
            &copy; {{ date('Y') }} {{ $siteName }} — {{ $homepage['footer_text'] }} | Development by <a href="https://trijayasolution.com" target="_blank" rel="noopener noreferrer">Trijaya Solution</a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Navbar scroll effect
    const nav = document.getElementById('landingNav');
    window.addEventListener('scroll', () => {
        nav.classList.toggle('scrolled', window.scrollY > 50);
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
</script>
</body>
</html>
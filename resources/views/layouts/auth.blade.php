<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ \App\Support\SiteConfig::faviconUrl() }}">
    <title>@yield('title', 'Login') — {{ \App\Support\SiteConfig::appName() }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
<div class="auth-wrapper">
    <div class="card auth-card shadow-lg">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <img src="{{ \App\Support\SiteConfig::logoUrl() }}" alt="{{ \App\Support\SiteConfig::appName() }} Logo" style="width:54px;height:54px;object-fit:contain;display:block;margin:0 auto .75rem;border-radius:14px">
                <h4 class="fw-bold mb-0">{{ \App\Support\SiteConfig::appName() }}</h4>
                <div class="text-muted small">{{ \App\Support\SiteConfig::appTagline() }}</div>
            </div>

            @if (session('success'))
                <div class="alert alert-success py-2 small">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
            @endif

            @yield('content')

            <div class="text-center text-muted mt-4 mb-1" style="font-size:.75rem">
                &copy; {{ date('Y') }} {{ \App\Support\SiteConfig::appName() }} &mdash; Development by <a href="https://trijayasolution.com" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-600">Trijaya Solution</a>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

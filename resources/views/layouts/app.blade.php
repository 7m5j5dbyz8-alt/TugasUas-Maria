<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'UNIMA') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root { --unima-blue: #072146; --unima-blue-2: #0b4a6f; --text-strong: #102a4a; --surface: #ffffff; }
        body {
            font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: radial-gradient(circle at top left, #eef6ff 0%, #f6f8fb 35%, #f4f7fb 100%);
            color: var(--text-strong);
        }
        .site-header {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: rgba(7, 33, 70, .95);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255,255,255,.08);
            padding: 1rem 0;
        }
        .site-header .navbar-brand {
            gap: 0.9rem;
            font-size: 1rem;
            letter-spacing: 0.04em;
        }
        .site-header .navbar-brand span {
            font-size: 1rem;
            font-weight: 700;
        }
        .site-header .navbar-nav {
            align-items: center;
        }
        .site-header .nav-link,
        .site-header .navbar-text {
            color: rgba(255,255,255,.95);
            transition: color .2s ease;
        }
        .site-header .nav-link:hover,
        .site-header .nav-link.active {
            color: #f7f8fc;
        }
        .site-header .btn-outline-light {
            border-color: rgba(255,255,255,.45);
            color: #fff;
            background: rgba(255,255,255,.08);
            backdrop-filter: blur(8px);
        }
        .site-header .btn-light {
            color: var(--unima-blue);
            background: #ffffff;
            border-color: rgba(255,255,255,.22);
        }
        .site-header .btn {
            min-width: 125px;
            font-weight: 600;
            border-radius: 999px;
        }
        .navbar-toggler-icon {
            filter: brightness(0) invert(1);
        }
        .hero {
            background-size: cover;
            background-position: center;
            color: #fff;
            border-radius: 1.25rem;
            min-height: 420px;
            position: relative;
        }
        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(7,33,70,0.40) 0%, rgba(7,33,70,0.60) 100%);
        }
        .hero .hero-card {
            position: relative;
            z-index: 2;
            color: var(--text-strong);
        }
        .hero .hero-card h1,
        .hero .hero-card p,
        .hero .hero-card .badge {
            color: inherit;
        }
        .hero .btn {
            min-width: 170px;
        }
        .card-activity, .news-card, .card {
            border-radius: 1rem;
        }
        .card {
            border: 0;
        }
        .section-title {
            color: var(--unima-blue);
            font-weight: 700;
            letter-spacing: 0.02em;
        }
        .login-page {
            min-height: calc(100vh - 120px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 0;
        }
        .login-panel {
            max-width: 960px;
            width: 100%;
            overflow: hidden;
            border-radius: 1.5rem;
            box-shadow: 0 24px 60px rgba(15, 75, 125, .12);
        }
        .login-aside {
            min-height: 100%;
            background: linear-gradient(180deg, rgba(7,33,70,1) 0%, rgba(11,74,111,1) 100%);
            color: #fff;
        }
        .login-aside h2,
        .login-aside p {
            color: #fff;
        }
        .login-aside .small {
            color: rgba(255,255,255,.72);
        }
        .form-control {
            border-radius: 0.9rem;
            border: 1px solid #e4e9f3;
            padding: 1rem 1rem;
            box-shadow: inset 0 1px 2px rgba(16,42,74,.05);
        }
        .form-control:focus {
            border-color: #0b4a6f;
            box-shadow: 0 0 0 0.15rem rgba(11,74,111,.12);
        }
        .btn-primary {
            background: linear-gradient(135deg, #0b4a6f 0%, #114c83 100%);
            border: none;
            box-shadow: 0 14px 28px rgba(11,74,111,.18);
        }
        .btn-outline-secondary {
            border-radius: 0.9rem;
        }

        @if(request()->routeIs('admin.*'))
            .admin-dashboard {
                background: #eef2f7;
            }
            .admin-sidebar {
                width: 340px;
                min-height: 100vh;
                position: sticky;
                top: 0;
            }
            .admin-sidebar .nav-link {
                color: #1f2937;
                border-radius: 0.85rem;
                padding: 0.75rem 1rem;
                transition: background .2s ease, color .2s ease;
            }
            .admin-sidebar .nav-link:hover {
                background: rgba(13,110,253,.08);
                color: #0d6efd;
            }
            .admin-sidebar .nav-link.active,
            .admin-sidebar .nav-link.active:hover {
                background: rgba(13,110,253,.14);
                color: #0d6efd;
                font-weight: 600;
            }
            .admin-topbar {
                border: 1px solid rgba(15, 23, 42, .08);
            }
            .admin-topbar .breadcrumb .breadcrumb-item.active {
                color: #6b7280;
            }
            .admin-topbar .breadcrumb a {
                color: #0d6efd;
            }
            .admin-topbar .btn-outline-primary {
                border-color: rgba(13,110,253,.5);
                color: #0d6efd;
            }
            .admin-topbar .btn-outline-primary:hover {
                background: rgba(13,110,253,.06);
            }
            .table-responsive .table th,
            .table-responsive .table td {
                vertical-align: middle;
                border-top: 1px solid #e9ecef;
            }
            .table-responsive .table thead th {
                border-bottom: 2px solid #dee2e6;
            }
            .table-responsive .btn-info {
                background: #0dcaf0;
                border-color: #0dcaf0;
            }
            .table-responsive .btn-info:hover {
                background: #31d2f2;
                border-color: #31d2f2;
            }
            .icon-btn {
                width: 38px;
                height: 38px;
                padding: 0;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
        @endif
    </style>
</head>
<body>
@if(!request()->routeIs('admin.*'))
    <nav class="navbar navbar-expand-lg site-header shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center text-white" href="/">
                <img src="{{ asset('logo-kampus.png') }}" alt="UNIMA" style="width:40px; height:auto; object-fit:contain;">
                <span>Universitas Negeri Manado</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav me-3 align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/#kegiatan">Kegiatan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/#berita">Berita</a>
                    </li>
                    <li class="nav-item d-lg-none">
                        <a class="nav-link" href="{{ route('login') }}">Admin Login</a>
                    </li>
                </ul>
                <div class="navbar-nav align-items-center gap-2">
                    <a class="btn btn-outline-light btn-sm d-none d-lg-inline" href="{{ route('login') }}">Admin Login</a>
                    <a class="btn btn-light btn-sm" href="https://unima.ac.id/" target="_blank">Situs Resmi</a>
                </div>
            </div>
        </div>
    </nav>
@endif

<main class="py-4">
    @yield('content')
</main>

@if(!request()->routeIs('admin.*'))
    <footer class="py-3 bg-white mt-auto">
        <div class="container text-center small text-muted">&copy; {{ date('Y') }} Universitas Negeri Manado — Sistem Informasi</div>
    </footer>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // mark active nav link based on current path
    (function(){
        try{
            const links = document.querySelectorAll('.site-header .nav-link');
            const path = location.pathname.replace(/\/+$/,'') || '/';
            links.forEach(a=>{
                const href = a.getAttribute('href') || '';
                if(href===path || (href!=='/' && path.startsWith(href))){
                    a.classList.add('active');
                }
            });
        }catch(e){/* noop */}
    })();
</script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name', 'Laravel'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root {
            color-scheme: light;
            font-family: 'Inter', sans-serif;
            --bg: #f8fafc;
            --surface: #ffffff;
            --surface-soft: #eef2ff;
            --text-primary: #0f172a;
            --text-muted: #64748b;
            --accent: #2563eb;
            --accent-dark: #1d4ed8;
            --border: rgba(148, 163, 184, 0.18);
            --shadow: 0 24px 60px rgba(15, 23, 42, 0.09);
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            background: radial-gradient(circle at top left, rgba(59, 130, 246, 0.12), transparent 25%), radial-gradient(circle at bottom right, rgba(99, 102, 241, 0.08), transparent 20%), var(--bg);
            color: var(--text-primary);
            min-height: 100vh;
        }
        a {
            color: var(--accent-dark);
        }
        a:hover {
            color: #1e3a8a;
        }
        .navbar-custom {
            background: transparent;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .navbar-inner {
            background: rgba(255, 255, 255, 0.94);
            border-radius: 1.75rem;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            padding: 1rem 1.5rem;
        }
        .hero-banner {
            min-height: 64vh;
            position: relative;
            overflow: hidden;
            border-radius: 2rem;
        }
        .hero-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.7), rgba(37, 99, 235, 0.3));
            z-index: 1;
        }
        .hero-banner .container {
            position: relative;
            z-index: 2;
        }
        .hero-banner .badge {
            background: rgba(255, 255, 255, 0.92);
            color: var(--accent-dark);
            font-weight: 600;
        }
        .btn-admin-primary {
            background: var(--accent-dark);
            border-color: var(--accent-dark);
            color: #fff;
            border-radius: 1rem;
            padding: 0.9rem 1.6rem;
            box-shadow: 0 14px 30px rgba(59, 130, 246, 0.16);
        }
        .btn-admin-primary:hover {
            background: #1e40af;
            border-color: #1e40af;
        }
        .btn-admin-secondary {
            background: #eff6ff;
            border-color: #dbeafe;
            color: #1e3a8a;
            border-radius: 1rem;
            padding: 0.9rem 1.6rem;
        }
        .card-kegiatan,
        .card-stats,
        .card-dashboard {
            background: var(--surface);
            border-radius: 1.5rem;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
        }
        .list-group-item.active {
            background: #dbeafe;
            border-color: #bfdbfe;
            color: #1d4ed8;
            font-weight: 600;
        }
        .card-kegiatan {
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-kegiatan:hover,
        .card-stats:hover,
        .card-dashboard:hover {
            transform: translateY(-6px);
            box-shadow: 0 30px 76px rgba(15, 23, 42, 0.14);
        }
        .section-headline h2 {
            letter-spacing: -0.025em;
            font-weight: 700;
        }
        .section-headline p {
            color: var(--text-muted);
        }
        .form-control {
            border-radius: 1rem;
            border: 1px solid #d1d5db;
            padding: 0.95rem 1rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.18);
        }
        .table thead th {
            border-bottom-width: 2px;
            border-bottom-color: #e2e8f0;
        }
        .table tbody tr:hover {
            background: #f8fafc;
        }
        .chart-card {
            min-height: 420px;
        }
        .chart-canvas {
            width: 100% !important;
            height: 300px !important;
        }
        .modal-content {
            border-radius: 1.5rem;
        }
        .footer-portal {
            background: #0f172a;
            color: #e2e8f0;
        }
        .footer-portal a {
            color: #93c5fd;
        }
        .footer-portal a:hover {
            color: #bfdcff;
        }
        .text-muted {
            color: var(--text-muted) !important;
        }
    </style>
    @stack('styles')
</head>
<body>
    @if(request()->routeIs('admin.*'))
        <div class="app-shell">
            <aside class="admin-sidebar d-none d-md-block">
                @include('admin.partials.sidebar')
            </aside>
            <main class="app-main">
                @yield('content')
            </main>
        </div>
        <style>
            .app-shell { display: flex; gap: 1.5rem; padding: 1.5rem; }
            .admin-sidebar { width: 260px; }
            .app-main { flex: 1; }
            @media (max-width: 767.98px) {
                .app-shell { padding: 0; }
                .admin-sidebar { display: none !important; }
            }
        </style>
    @else
        <div class="app-main-full">
            @yield('content')
        </div>
    @endif
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

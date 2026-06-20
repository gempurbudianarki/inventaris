<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inventory & Warehouse Manager')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 250px;
        }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #f5f7fa;
        }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #1a1f36 0%, #252d4a 100%);
            color: #fff;
            z-index: 1000;
            overflow-y: auto;
        }
        .sidebar .brand {
            padding: 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar .brand h5 {
            margin: 0;
            font-weight: 700;
            font-size: 1.1rem;
            color: #fff;
        }
        .sidebar .brand small {
            font-size: 0.7rem;
            opacity: 0.6;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 0.75rem 1.25rem;
            border-left: 3px solid transparent;
            transition: all 0.2s;
            font-size: 0.9rem;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,0.08);
            border-left-color: #6366f1;
        }
        .sidebar .nav-link i {
            width: 20px;
            margin-right: 10px;
            text-align: center;
        }
        .sidebar .nav-section {
            padding: 0.5rem 1.25rem 0.25rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.35);
            margin-top: 0.5rem;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            padding: 1.5rem;
        }
        .stat-card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 1px 3px rgba(0,0,0,0.07);
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }
        .bg-soft-primary { background-color: #eef2ff; color: #4f46e5; }
        .bg-soft-success { background-color: #ecfdf5; color: #059669; }
        .bg-soft-warning { background-color: #fffbeb; color: #d97706; }
        .bg-soft-danger { background-color: #fef2f2; color: #dc2626; }
        .bg-soft-info { background-color: #f0f9ff; color: #0284c7; }
        .bg-soft-purple { background-color: #f5f3ff; color: #7c3aed; }
        .badge-status {
            font-size: 0.75rem;
            padding: 0.3em 0.65em;
            border-radius: 6px;
        }
        .alert-banner {
            border-radius: 12px;
            border: none;
            box-shadow: 0 1px 3px rgba(0,0,0,0.07);
        }
        .table-card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 1px 3px rgba(0,0,0,0.07);
        }
        .table-card .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(0,0,0,0.08);
            font-weight: 600;
            border-radius: 12px 12px 0 0 !important;
        }
        .page-header {
            margin-bottom: 1.5rem;
        }
        .page-header h4 {
            font-weight: 700;
            margin: 0;
        }
        .breadcrumb-nav {
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="brand">
            <h5><i class="bi bi-box-seam-fill me-2"></i>Inventory</h5>
            <small>Warehouse Manager</small>
        </div>
        <nav class="mt-2">
            <div class="nav-section">Menu Utama</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('items.index') }}" class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
                <i class="bi bi-box"></i> Data Barang
            </a>
            <a href="{{ route('suppliers.index') }}" class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Supplier
            </a>
            <a href="{{ route('transactions.index') }}" class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i> Riwayat Transaksi
            </a>
        </nav>
        <div class="mt-auto" style="padding: 1.25rem; border-top: 1px solid rgba(255,255,255,0.1);">
            <div class="d-flex align-items-center mb-2">
                <i class="bi bi-person-circle fs-5 me-2"></i>
                <div>
                    <small class="d-block text-white">{{ auth()->user()->name ?? 'Guest' }}</small>
                    <small style="font-size: 0.7rem; opacity: 0.5;">{{ auth()->user()->email ?? '' }}</small>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light w-100" style="border-color: rgba(255,255,255,0.2);">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
    </aside>
    <main class="main-content">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @yield('content')
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

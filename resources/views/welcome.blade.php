<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory & Warehouse Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
        }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            overflow-x: hidden;
        }
        .navbar-welcome {
            background: rgba(26, 31, 54, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
        }
        .navbar-welcome .navbar-brand {
            font-weight: 700;
            font-size: 1.25rem;
            color: #fff;
        }
        .hero {
            background: linear-gradient(135deg, #1a1f36 0%, #252d4a 50%, #1e2444 100%);
            color: #fff;
            padding: 6rem 0 5rem;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, transparent 70%);
            border-radius: 50%;
        }
        .hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.12) 0%, transparent 70%);
            border-radius: 50%;
        }
        .hero h1 {
            font-weight: 800;
            font-size: 2.8rem;
            line-height: 1.2;
            position: relative;
            z-index: 1;
        }
        .hero p {
            font-size: 1.15rem;
            opacity: 0.85;
            position: relative;
            z-index: 1;
            max-width: 600px;
        }
        .hero .badge-pill {
            background: rgba(99, 102, 241, 0.2);
            color: #a5b4fc;
            border: 1px solid rgba(99, 102, 241, 0.3);
            padding: 0.35rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            color: #fff;
            transition: transform 0.15s, box-shadow 0.15s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
            color: #fff;
        }
        .btn-outline-custom {
            border: 2px solid rgba(255,255,255,0.3);
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            color: #fff;
            transition: all 0.15s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-outline-custom:hover {
            background: rgba(255,255,255,0.1);
            border-color: rgba(255,255,255,0.5);
            color: #fff;
        }
        .features {
            padding: 5rem 0;
            background: #f8fafc;
        }
        .feature-card {
            background: #fff;
            border-radius: 16px;
            padding: 2rem 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            transition: transform 0.2s, box-shadow 0.2s;
            height: 100%;
            text-align: center;
        }
        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.1);
        }
        .feature-icon {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 1.25rem;
        }
        .feature-card h5 {
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }
        .feature-card p {
            font-size: 0.88rem;
            color: #64748b;
            margin: 0;
        }
        .oop-section {
            padding: 5rem 0;
            background: linear-gradient(135deg, #1a1f36 0%, #252d4a 100%);
            color: #fff;
        }
        .oop-card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            height: 100%;
            transition: transform 0.2s;
        }
        .oop-card:hover {
            transform: translateY(-3px);
            background: rgba(255,255,255,0.08);
        }
        .oop-card .oop-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        .oop-card h5 {
            font-weight: 700;
            color: #a5b4fc;
        }
        .cta-section {
            padding: 5rem 0;
            background: #f8fafc;
        }
        .footer-welcome {
            background: #1a1f36;
            color: rgba(255,255,255,0.6);
            padding: 2rem 0;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<nav class="navbar-welcome sticky-top">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('welcome') }}" class="navbar-brand text-decoration-none">
                <i class="bi bi-box-seam-fill me-2"></i>Inventory Manager
            </a>
            <div>
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-custom btn-sm py-2 px-4">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-primary-custom btn-sm py-2 px-4 ms-2">
                        <i class="bi bi-person-plus me-1"></i> Daftar
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-primary-custom btn-sm py-2 px-4">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                @endguest
            </div>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge-pill mb-3 d-inline-block">
                    <i class="bi bi-boxes me-1"></i> WAREHOUSE MANAGEMENT SYSTEM
                </span>
                <h1>Manajemen Inventaris Modern & Akurat</h1>
                <p class="mt-3 mb-4">
                    Platform sistem manajemen gudang berbasis web yang mengotomatisasi pencatatan inventaris,
                    memfasilitasi pelacakan stok real-time, dan merekam setiap riwayat transaksi secara digital.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-primary-custom">
                            <i class="bi bi-rocket-takeoff me-2"></i>Mulai Sekarang
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-custom">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-primary-custom">
                            <i class="bi bi-speedometer2 me-2"></i>Buka Dashboard
                        </a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-5 text-center mt-4 mt-lg-0">
                <i class="bi bi-box-seam-fill" style="font-size: 14rem; color: rgba(99,102,241,0.15);"></i>
            </div>
        </div>
    </div>
</section>

<section class="features">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Fitur Utama</h2>
            <p class="text-muted">Dibangun dengan arsitektur modern untuk efisiensi maksimal</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon bg-soft-primary" style="background:#eef2ff; color:#4f46e5;">
                        <i class="bi bi-upc-scan"></i>
                    </div>
                    <h5>Kode SKU Unik</h5>
                    <p>Setiap barang memiliki kode SKU unik yang digenerate otomatis untuk identifikasi akurat.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#ecfdf5; color:#059669;">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <h5>Stok Real-Time</h5>
                    <p>Pantau tingkat stok secara real-time dengan notifikasi otomatis ketika stok rendah.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#fffbeb; color:#d97706;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h5>Manajemen Supplier</h5>
                    <p>Kelola database supplier lengkap dengan informasi kontak untuk kemudahan reorder.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#fef2f2; color:#dc2626;">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <h5>Riwayat Transaksi</h5>
                    <p>Setiap transaksi masuk dan keluar tercatat digital untuk audit trail yang lengkap.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="oop-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Arsitektur Object-Oriented Programming</h2>
            <p style="opacity: 0.75;">Sistem dibangun dengan tiga pilar utama OOP</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="oop-card">
                    <div class="oop-icon"><i class="bi bi-diagram-3"></i></div>
                    <h5>Inheritance (Pewarisan)</h5>
                    <p style="opacity: 0.75;">
                        Kelas induk <code>InventoryItem</code> menjadi basis yang menurunkan sifat dan perilaku
                        ke kelas anak <code>PerishableItem</code> (barang mudah rusak) dan
                        <code>DurableItem</code> (barang tahan lama).
                    </p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="oop-card">
                    <div class="oop-icon"><i class="bi bi-shield-lock"></i></div>
                    <h5>Encapsulation (Enkapsulasi)</h5>
                    <p style="opacity: 0.75;">
                        Validasi internal ketat mencegah stok minus dan transaksi barang kedaluwarsa.
                        Metode <code>addStock()</code> dan <code>removeStock()</code> memproteksi
                        manipulasi data secara langsung.
                    </p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="oop-card">
                    <div class="oop-icon"><i class="bi bi-puzzle"></i></div>
                    <h5>Polymorphism (Polimorfisme)</h5>
                    <p style="opacity: 0.75;">
                        Metode <code>getConditionStatus()</code> dioverride berbeda:
                        <code>PerishableItem</code> mengecek tanggal kedaluwarsa,
                        <code>DurableItem</code> mengevaluasi usia barang di gudang.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Siap Mengelola Inventaris Anda?</h2>
        <p class="text-muted mb-4">Daftar sekarang dan mulai kelola gudang dengan sistem modern</p>
        @guest
            <a href="{{ route('register') }}" class="btn btn-primary-custom btn-lg">
                <i class="bi bi-rocket-takeoff me-2"></i>Daftar Gratis
            </a>
        @else
            <a href="{{ route('dashboard') }}" class="btn btn-primary-custom btn-lg">
                <i class="bi bi-speedometer2 me-2"></i>Buka Dashboard
            </a>
        @endguest
    </div>
</section>

<footer class="footer-welcome">
    <div class="container text-center">
        <p class="mb-0">
            &copy; {{ date('Y') }} Inventory & Warehouse Manager &mdash;
            Dibangun dengan Laravel Framework &mdash; <a href="https://github.com/anomalyco/opencode" class="text-decoration-none" style="color: rgba(255,255,255,0.5);">Open Source</a>
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

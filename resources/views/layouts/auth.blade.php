<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inventory & Warehouse Manager')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #1a1f36 0%, #252d4a 50%, #1a1f36 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-card {
            width: 100%;
            max-width: 450px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }
        .auth-header {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            padding: 2rem 2rem 1.5rem;
            text-align: center;
            color: #fff;
        }
        .auth-header .brand-icon {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        .auth-header h4 {
            font-weight: 700;
            margin: 0;
        }
        .auth-header p {
            opacity: 0.85;
            font-size: 0.85rem;
            margin: 0.25rem 0 0;
        }
        .auth-body {
            padding: 2rem;
        }
        .form-control {
            border-radius: 8px;
            padding: 0.6rem 0.9rem;
            border: 1px solid #dee2e6;
            font-size: 0.9rem;
        }
        .form-control:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.2);
        }
        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #374151;
            margin-bottom: 0.35rem;
        }
        .btn-primary {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none;
            border-radius: 8px;
            padding: 0.65rem;
            font-weight: 600;
            font-size: 0.95rem;
            transition: opacity 0.2s;
        }
        .btn-primary:hover {
            opacity: 0.9;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
        }
        .auth-footer {
            text-align: center;
            padding: 0 2rem 1.5rem;
            font-size: 0.85rem;
        }
        .auth-footer a {
            color: #6366f1;
            text-decoration: none;
            font-weight: 600;
        }
        .auth-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-header">
            <div class="brand-icon"><i class="bi bi-box-seam-fill"></i></div>
            <h4>Inventory Manager</h4>
            <p>Warehouse Management System</p>
        </div>
        <div class="auth-body">
            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif
            @yield('content')
        </div>
        <div class="auth-footer">
            @yield('footer')
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

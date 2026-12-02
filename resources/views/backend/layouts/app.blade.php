<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - Quản Lý Admin</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="upload-url" content="{{ route('admin.upload.ckeditor') }}">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-bg: #f3f4f6; /* softer than pure white */
            --secondary-bg: #e9edf3; /* subtle page background */
            --dark-bg: #212529;
            --border-color: #dee2e6;
            --text-primary: #212529;
            --text-secondary: #495057;
            --accent-color: #0d6efd;
            --success-color: #198754;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
        }

        body {
            background-color: var(--secondary-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Header */
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--dark-bg) !important;
        }
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1040;
            padding: 8px 16px !important;
            background: rgba(255,255,255,0.95) !important;
            backdrop-filter: saturate(180%) blur(8px);
            border-bottom: 1px solid var(--border-color);
            box-shadow: 0 1px 8px rgba(0,0,0,0.06);
        }
        .navbar-title {
            font-weight: 700;
            color: var(--text-secondary);
            margin-left: 12px;
        }

        .navbar-nav .nav-link {
            color: var(--text-secondary) !important;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: var(--accent-color) !important;
        }

        /* Sidebar */
        .sidebar {
            background: linear-gradient(180deg, #1f2937 0%, #111827 100%);
            border-right: none;
            min-height: calc(100vh - 76px);
            box-shadow: 2px 0 10px rgba(0,0,0,0.25);
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.85);
            padding: 12px 20px;
            border-radius: 8px;
            margin: 4px 12px;
            transition: all 0.3s ease;
            border: none;
            background: transparent;
            font-weight: 600;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.12);
            color: #ffffff !important;
            transform: translateX(5px);
        }

        .sidebar .nav-link i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }

        .sidebar .nav-item {
            margin-bottom: 8px;
        }

        .sidebar .nav-section {
            margin: 20px 0 10px 20px;
            font-size: 0.75rem;
            font-weight: 700;
            color: rgba(255,255,255,0.55);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Main Content */
        .main-content {
            background: var(--primary-bg);
            border-radius: 12px;
            margin: 20px;
            padding: 30px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.10);
            min-height: calc(100vh - 120px);
        }

        .page-header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--border-color);
        }

        .page-title {
            font-size: 2.25rem;
            font-weight: 800;
            color: var(--dark-bg);
            margin: 0;
        }

        .page-subtitle {
            color: var(--text-secondary);
            margin: 8px 0 0 0;
            font-size: 1.125rem;
            font-weight: 500;
        }

        /* Cards */
        .card {
            border: 1px solid rgba(0,0,0,0.04);
            border-radius: 12px;
            background: #f7f8fb; /* soften card fill */
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .card-header {
            background: var(--primary-bg);
            border-bottom: 1px solid var(--border-color);
            border-radius: 12px 12px 0 0 !important;
            padding: 20px 25px;
        }

        .card-body {
            padding: 25px;
        }

        /* Buttons */
        .btn {
            border-radius: 8px;
            font-weight: 600;
            padding: 10px 20px;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary {
            background: var(--accent-color);
            color: white;
        }

        .btn-primary:hover {
            background: #0b5ed7;
            transform: translateY(-1px);
        }

        .btn-success {
            background: var(--success-color);
            color: white;
        }

        .btn-danger {
            background: var(--danger-color);
            color: white;
        }

        .btn-warning {
            background: var(--warning-color);
            color: var(--dark-bg);
        }

        /* Tables */
        .table {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .table thead th {
            background: #e7ecf2;
            border: none;
            padding: 15px 20px;
            font-weight: 700;
            color: var(--text-primary);
            text-transform: uppercase;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
        }

        .table tbody td {
            padding: 15px 20px;
            border: none;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
            font-size: 0.98rem;
            background-color: #fbfcfe; /* reduce glare for large cells */
        }
        .table tbody tr:nth-child(even) td { background-color: #f6f8fb; }
        .table tbody tr:hover td { background-color: var(--secondary-bg); }

        .table tbody tr:hover {
            background: var(--secondary-bg);
        }

        /* Forms */
        .form-control, .form-select {
            border-radius: 8px;
            border: 2px solid var(--border-color);
            padding: 12px 16px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }

        .form-label {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        /* Badges */
        .badge {
            border-radius: 6px;
            font-weight: 500;
            padding: 6px 12px;
        }

        /* Pagination */
        .pagination .page-link {
            border-radius: 6px;
            margin: 0 2px;
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            padding: 8px 12px;
            font-weight: 600;
        }

        .pagination .page-item.active .page-link {
            background: var(--accent-color);
            border-color: var(--accent-color);
            color: #fff;
        }

        .pagination {
            --bs-pagination-border-color: var(--border-color);
            --bs-pagination-hover-color: var(--accent-color);
            --bs-pagination-focus-box-shadow: 0 0 0 0.2rem rgba(13,110,253,.15);
        }

        /* Utilities */
        .shadow-sm {
            box-shadow: 0 2px 10px rgba(0,0,0,0.08) !important;
        }

        .rounded-lg {
            border-radius: 12px !important;
        }

        /* Product table customizations */
        .price-strong {
            color: #111827;
            font-weight: 800;
        }

        .status-text {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 700;
        }
        .status-active { color: #198754; }
        .status-inactive { color: #dc3545; }

        .btn-icon {
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 1rem;
        }

        .cell-strong {
            color: #111827;
            font-weight: 700;
        }

        /* Category detail sizing tweaks */
        .category-detail .table td, .category-detail .table th {
            font-size: 1.05rem;
        }
        .category-detail .page-title {
            font-size: 2.4rem;
        }
        .category-detail .product-thumb {
            width: 96px;
            height: 96px;
            object-fit: cover;
            border-radius: 10px;
        }
        .order-page .table tbody td,
        .order-page .table thead th {
            color: #111827;
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -100%;
                transition: left 0.3s ease;
                z-index: 1000;
            }

            .sidebar.show {
                left: 0;
            }

            .main-content {
                margin: 10px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Top Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white">
        <div class="container-fluid">
            <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-gear-fill text-primary me-2"></i>
                Quản Lý Admin
            </a>
            <span class="navbar-title d-none d-md-inline">@yield('title', 'Dashboard')</span>

            <div class="ms-auto d-none d-md-flex align-items-center gap-2">
                <a href="{{ route('admin.product.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Sản phẩm
                </a>
                <a href="{{ route('admin.order.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-cart me-1"></i> Đơn hàng
                </a>

                @auth
                    <div class="dropdown">
                        <a class="btn btn-sm btn-outline-dark dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i>
                            {{ Auth::user()->fullname ?? Auth::user()->username ?? 'Tài khoản' }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.logout') }}">
                                    <i class="bi bi-box-arrow-right me-2"></i>Đăng xuất
                                </a>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('admin.login') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-person-circle me-1"></i> Đăng nhập
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-lg-3 col-xl-2 sidebar collapse d-lg-block" id="sidebar">
            <div class="pt-3">
                <a class="nav-section text-decoration-none d-block" href="{{ route('admin.dashboard') }}">Quản trị</a>
                <ul class="nav flex-column">
                <ul class="nav flex-column">
    <!-- Sản phẩm -->
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/product*') ? 'active' : '' }}" href="{{ route('admin.product.index') }}">
            <i class="bi bi-box"></i>
            Tất cả sản phẩm
        </a>
    </li>
    
    <!-- Tồn kho -->
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/inventory*') ? 'active' : '' }}" href="{{ route('admin.inventory.index') }}">
            <i class="bi bi-boxes"></i>
            Quản lý Tồn kho
        </a>
    </li>

    <!-- Danh mục -->
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/category*') ? 'active' : '' }}" href="{{ route('admin.category.index') }}">
            <i class="bi bi-tags"></i>
            Danh mục
        </a>
    </li>

    <!-- Đơn hàng -->
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/order*') ? 'active' : '' }}" href="{{ route('admin.order.index') }}">
            <i class="bi bi-cart"></i>
            Đơn Hàng
        </a>
    </li>

    <!-- Banner -->
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/banner*') ? 'active' : '' }}" href="{{ route('admin.banner.index') }}">
            <i class="bi bi-image"></i>
            Banner
        </a>
    </li>

    <!-- Người Dùng -->
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/user*') ? 'active' : '' }}" href="{{ route('admin.user.index') }}">
            <i class="bi bi-people"></i>
            Người Dùng
        </a>
    </li>

    <!-- Liên Hệ -->
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/contact*') ? 'active' : '' }}" href="{{ route('admin.contact.index') }}">
            <i class="bi bi-envelope"></i>
            Liên Hệ
        </a>
    </li>

    <!-- Bài viết -->
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/post*') ? 'active' : '' }}" href="{{ route('admin.post.index') }}">
            <i class="bi bi-file-earmark-text"></i>
            Bài Viết
        </a>
    </li>

    <!-- Menu -->
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/menu*') ? 'active' : '' }}" href="{{ route('admin.menu.index') }}">
            <i class="bi bi-list"></i>
            Menu
        </a>
    </li>

    <!-- Chủ Đề -->
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/topic*') ? 'active' : '' }}" href="{{ route('admin.topic.index') }}">
            <i class="bi bi-journal-text"></i>
            Chủ Đề
        </a>
    </li>

    <!-- Doanh Thu -->
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/revenue*') ? 'active' : '' }}" href="{{ route('admin.revenue.index') }}">
            <i class="bi bi-graph-up-arrow"></i>
            Doanh Thu
        </a>
    </li>

    <!-- Voucher -->
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/voucher*') ? 'active' : '' }}" href="{{ route('admin.voucher.index') }}">
            <i class="bi bi-ticket-perforated"></i>
            Voucher
        </a>
    </li>

    <!-- Brand -->
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/brand*') ? 'active' : '' }}" href="{{ route('admin.brand.index') }}">
            <i class="bi bi-shop"></i>
            Shop / Brand
        </a>
    </li>

    <!-- Đánh giá -->
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/review*') ? 'active' : '' }}" href="{{ route('admin.review.index') }}">
            <i class="bi bi-star"></i>
            Đánh giá
        </a>
    </li>
            </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="col-lg-9 col-xl-10">
            @yield('content')
        </main>
    </div>
</div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Toggle sidebar on mobile
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.querySelector('[data-bs-toggle="collapse"]');
            const sidebar = document.getElementById('sidebar');
            
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                });
            }

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 768) {
                    if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                        sidebar.classList.remove('show');
                    }
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>

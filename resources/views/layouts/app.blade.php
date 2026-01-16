<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Peminjaman Barang')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        
        /* Layout Container */
        .app-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        /* Header yang menyatu dengan sidebar */
        .app-header {
            background: linear-gradient(135deg, #2c3e50 0%, #1a252f 100%);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            z-index: 1050;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        /* Bagian kiri header (logo dan toggle) */
        .header-left {
            display: flex;
            align-items: center;
            width: 250px;
            padding-left: 20px;
            background-color: rgba(0, 0, 0, 0.1);
            height: 60px;
        }
        
        /* Bagian kanan header (user info) */
        .header-right {
            flex: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            height: 60px;
        }
        
        /* Logo dan brand */
        .navbar-brand {
            color: white !important;
            font-size: 1.25rem;
            font-weight: 600;
            margin: 0;
            padding: 0;
        }
        
        .navbar-brand i {
            font-size: 1.3rem;
            margin-right: 10px;
        }
        
        /* Sidebar toggle button */
        .sidebar-toggle {
            background: none;
            border: none;
            color: white;
            font-size: 1.25rem;
            margin-right: 15px;
            cursor: pointer;
            padding: 5px 10px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        
        .sidebar-toggle:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        /* Sidebar */
        .app-sidebar {
            width: 250px;
            position: fixed;
            top: 60px;
            left: 0;
            bottom: 0;
            z-index: 1040;
            background: linear-gradient(180deg, #2c3e50 0%, #1a252f 100%);
            overflow-y: auto;
            transition: transform 0.3s ease;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }
        
        /* Sidebar hidden state */
        .sidebar-hidden .app-sidebar {
            transform: translateX(-250px);
        }
        
        .sidebar-hidden .main-content {
            margin-left: 0 !important;
        }
        
        /* Sidebar content */
        .sidebar-content {
            padding: 20px 0;
        }
        
        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }
        
        .sidebar-header h5 {
            color: white;
            font-size: 1.1rem;
            margin: 0;
            text-align: center;
        }
        
        /* Navigation links */
        .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            margin: 2px 15px;
            border-radius: 6px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
        }
        
        .nav-link:hover {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }
        
        .nav-link.active {
            color: white;
            background-color: #3498db !important;
            box-shadow: 0 2px 5px rgba(52, 152, 219, 0.3);
        }
        
        .nav-link i {
            width: 20px;
            margin-right: 10px;
            font-size: 1rem;
        }
        
        /* User info in sidebar */
        .sidebar-user {
            padding: 15px 20px;
            background-color: rgba(0, 0, 0, 0.2);
            margin: 20px 15px;
            border-radius: 8px;
            color: white;
        }
        
        .sidebar-user h6 {
            margin-bottom: 5px;
            font-size: 0.95rem;
        }
        
        .sidebar-user small {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.85rem;
        }
        
        .badge {
            font-size: 0.7rem;
            padding: 0.25rem 0.5rem;
            margin-left: 5px;
        }
        
        /* Main content area */
        .main-content {
            flex: 1;
            padding: 20px;
            margin-top: 60px;
            margin-left: 250px;
            transition: margin-left 0.3s ease;
            min-height: calc(100vh - 60px);
        }
        
        /* User dropdown in header */
        .user-dropdown {
            color: white;
            background: none;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            transition: background-color 0.3s;
        }
        
        .user-dropdown:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .user-info {
            text-align: right;
            margin-right: 10px;
        }
        
        .user-info .fw-bold {
            font-size: 0.9rem;
        }
        
        .user-info small {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.8);
        }
        
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: #3498db;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 10px;
        }
        
        .user-avatar i {
            font-size: 1.2rem;
        }
        
        /* Dropdown menu */
        .dropdown-menu {
            min-width: 250px;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .dropdown-item {
            padding: 8px 15px;
            font-size: 0.9rem;
        }
        
        .dropdown-item-text {
            font-size: 0.85rem;
            color: #6c757d;
        }
        
        /* Card styling */
        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .card-header {
            background-color: #fff;
            border-bottom: 2px solid #f8f9fa;
            font-weight: 600;
            padding: 1rem 1.5rem;
        }
        
        /* Form styling */
        .form-label {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        /* Buttons */
        .btn-primary {
            background-color: #3498db;
            border-color: #3498db;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }
        
        .btn-outline-light {
            border-color: rgba(255, 255, 255, 0.3);
        }
        
        .btn-outline-light:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.5);
        }
        
        /* Alerts */
        .alert {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }
        
        /* Responsive styles */
        @media (max-width: 768px) {
            .header-left {
                width: auto;
                padding-left: 15px;
                background: none;
            }
            
            .app-sidebar {
                transform: translateX(-250px);
            }
            
            .sidebar-visible .app-sidebar {
                transform: translateX(0);
            }
            
            .sidebar-visible .main-content {
                margin-left: 0;
            }
            
            .main-content {
                margin-left: 0 !important;
                width: 100%;
            }
            
            .user-info {
                display: none;
            }
            
            .user-avatar {
                margin-left: 0;
            }
        }
        
        @media (min-width: 769px) {
            .sidebar-toggle {
                display: none;
            }
        }
        
        /* Page title styling */
        .page-title {
            color: #2c3e50;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        /* Table styling */
        .table th {
            font-weight: 600;
            background-color: #f8f9fa;
            border-top: none;
        }
    </style>
    @yield('styles')
</head>
<body class="@auth @if(request()->is('admin*')) admin-layout @endif @endauth">
    <div class="app-container">
        <!-- Header yang menyatu dengan sidebar -->
        <header class="app-header">
            <div class="header-left">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <a class="navbar-brand" href="{{ Auth::check() ? (Auth::user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard')) : '/' }}">
                    <i class="fas fa-box-open me-2"></i>Sistem Peminjaman
                </a>
            </div>
            
            <div class="header-right">
                <div class="d-flex align-items-center">
                    <!-- Optional: Page title or breadcrumb can go here -->
                </div>
                
                @auth
                <div class="dropdown">
                    <button class="user-dropdown d-flex align-items-center" type="button" 
                            id="userDropdown" data-bs-toggle="dropdown">
                        <div class="user-info d-none d-md-block">
                            <div class="fw-bold">{{ Auth::user()->name }}</div>
                            <small>{{ Auth::user()->email }}</small>
                        </div>
                        <div class="user-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <i class="fas fa-chevron-down ms-2"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text fw-bold">
                            <i class="fas fa-user me-2"></i>{{ Auth::user()->name }}
                        </span></li>
                        <li><span class="dropdown-item-text small">
                            <i class="fas fa-envelope me-2"></i>{{ Auth::user()->email }}
                        </span></li>
                        <li><span class="dropdown-item-text small">
                            <i class="fas fa-user-tag me-2"></i>{{ Auth::user()->isAdmin() ? 'Administrator' : 'User' }}
                        </span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
                @endauth
            </div>
        </header>

        @auth
            <!-- Sidebar -->
            <aside class="app-sidebar">
                <div class="sidebar-content">
                    <div class="sidebar-header">
                        <h5>{{ Auth::user()->isAdmin() ? 'Admin Panel' : 'User Panel' }}</h5>
                    </div>
                    
                    @if(Auth::user()->isAdmin())
                        <!-- Admin Sidebar Menu -->
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
                                   href="{{ route('admin.dashboard') }}">
                                    <i class="fas fa-tachometer-alt"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.barang.*') ? 'active' : '' }}" 
                                   href="{{ route('admin.barang.index') }}">
                                    <i class="fas fa-box"></i> Kelola Barang
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}" 
                                   href="{{ route('admin.peminjaman.index') }}">
                                    <i class="fas fa-clipboard-list"></i> Kelola Peminjaman
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.barang.create') ? 'active' : '' }}" 
                                   href="{{ route('admin.barang.create') }}">
                                    <i class="fas fa-plus-circle"></i> Tambah Barang
                                </a>
                            </li>
                        </ul>
                    @else
                        <!-- User Sidebar Menu -->
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" 
                                   href="{{ route('user.dashboard') }}">
                                    <i class="fas fa-tachometer-alt"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('user.barang') ? 'active' : '' }}" 
                                   href="{{ route('user.barang') }}">
                                    <i class="fas fa-boxes"></i> Daftar Barang
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('user.riwayat') ? 'active' : '' }}" 
                                   href="{{ route('user.riwayat') }}">
                                    <i class="fas fa-history"></i> Riwayat Peminjaman
                                </a>
                            </li>
                        </ul>
                    @endif
                    
                    <hr class="border-light mx-3 my-4">
                    
                    <!-- User Info in Sidebar -->
                    <div class="sidebar-user">
                        <h6 class="mb-1">{{ Auth::user()->name }}
                            <span class="badge {{ Auth::user()->isAdmin() ? 'bg-success' : 'bg-info' }}">
                                {{ Auth::user()->isAdmin() ? 'Admin' : 'User' }}
                            </span>
                        </h6>
                        <small>{{ Auth::user()->email }}</small>
                    </div>
                    
                    <!-- Logout Button in Sidebar -->
                    <div class="px-3">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm w-100">
                                <i class="fas fa-sign-out-alt me-1"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </aside>
        @endauth

        <!-- Main Content -->
        <main class="main-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @yield('content')
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar on mobile
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const body = document.body;
            
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    if (window.innerWidth < 769) {
                        body.classList.toggle('sidebar-visible');
                    } else {
                        body.classList.toggle('sidebar-hidden');
                    }
                });
            }
            
            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(event) {
                if (window.innerWidth < 769 && 
                    body.classList.contains('sidebar-visible') &&
                    !event.target.closest('.app-sidebar') &&
                    !event.target.closest('.sidebar-toggle')) {
                    body.classList.remove('sidebar-visible');
                }
            });
            
            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                var alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    if (alert.classList.contains('alert-dismissible')) {
                        var bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }
                });
            }, 5000);
            
            // Set active sidebar links
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                const href = link.getAttribute('href');
                if (href && currentPath.startsWith(href)) {
                    link.classList.add('active');
                }
            });
            
            // Initialize dropdowns
            var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
            var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
                return new bootstrap.Dropdown(dropdownToggleEl);
            });
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 769) {
                document.body.classList.remove('sidebar-visible');
            }
        });
    </script>
    
    @yield('scripts')
</body>
</html>
<!-- resources/views/layouts/admin-sidebar.blade.php -->
<nav class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse" style="min-height: calc(100vh - 56px);">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'active bg-primary' : '' }}" 
                   href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('admin.barang.*') ? 'active bg-primary' : '' }}" 
                   href="{{ route('admin.barang.index') }}">
                    <i class="fas fa-box me-2"></i> Kelola Barang
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('admin.peminjaman.*') ? 'active bg-primary' : '' }}" 
                   href="{{ route('admin.peminjaman.index') }}">
                    <i class="fas fa-clipboard-list me-2"></i> Kelola Peminjaman
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('admin.barang.create') ? 'active bg-primary' : '' }}" 
                   href="{{ route('admin.barang.create') }}">
                    <i class="fas fa-plus-circle me-2"></i> Tambah Barang
                </a>
            </li>
        </ul>

        <hr class="border-light my-4">

        <div class="px-3 mb-3">
            <div class="text-white">
                <h6 class="mb-1">{{ Auth::user()->name }}</h6>
                <small class="text-muted">{{ Auth::user()->email }}</small>
                <span class="badge bg-success ms-2">Admin</span>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm w-100 mx-3">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </button>
        </form>
    </div>
</nav>

<style>
    .sidebar {
        background: linear-gradient(180deg, #2c3e50 0%, #1a252f 100%);
    }
    .nav-link {
        border-radius: 5px;
        margin: 2px 10px;
        transition: all 0.3s;
    }
    .nav-link:hover {
        background-color: rgba(255,255,255,0.1);
        transform: translateX(5px);
    }
    .nav-link.active {
        background-color: #3498db !important;
        box-shadow: 0 4px 6px rgba(50, 50, 93, 0.11);
    }
</style>
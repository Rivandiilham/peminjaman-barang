<!-- resources/views/layouts/user-sidebar.blade.php -->
<nav class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse" style="min-height: calc(100vh - 56px);">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('user.dashboard') ? 'active bg-primary' : '' }}" 
                   href="{{ route('user.dashboard') }}">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('user.barang') ? 'active bg-primary' : '' }}" 
                   href="{{ route('user.barang') }}">
                    <i class="fas fa-boxes me-2"></i> Daftar Barang
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('user.riwayat') ? 'active bg-primary' : '' }}" 
                   href="{{ route('user.riwayat') }}">
                    <i class="fas fa-history me-2"></i> Riwayat Peminjaman
                </a>
            </li>
        </ul>

        <hr class="border-light my-4">

        <div class="px-3 mb-3">
            <div class="text-white">
                <h6 class="mb-1">{{ Auth::user()->name }}</h6>
                <small class="text-muted">{{ Auth::user()->email }}</small>
                <span class="badge bg-info ms-2">User</span>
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
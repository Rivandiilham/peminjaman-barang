<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - Sistem Peminjaman Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Sidebar Styles */
        .sidebar {
            background: linear-gradient(180deg, #2c3e50 0%, #1a252f 100%);
            color: white;
            min-height: 100vh;
            padding: 0;
            position: fixed;
            width: 250px;
            box-shadow: 3px 0 15px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }
        
        .sidebar-brand {
            padding: 20px 15px;
            background-color: rgba(0, 0, 0, 0.2);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-brand h4 {
            margin: 0;
            font-weight: 600;
            text-align: center;
        }
        
        .sidebar-content {
            padding: 20px 0;
        }
        
        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .sidebar-nav li {
            margin: 0;
        }
        
        .sidebar-nav a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 20px;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .sidebar-nav a:hover {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
            border-left-color: #3498db;
            padding-left: 25px;
        }
        
        .sidebar-nav a.active {
            color: white;
            background-color: rgba(52, 152, 219, 0.2);
            border-left-color: #3498db;
        }
        
        .sidebar-nav i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
            font-size: 1.1em;
        }
        
        .sidebar-divider {
            height: 1px;
            background-color: rgba(255, 255, 255, 0.1);
            margin: 15px 20px;
        }
        
        .sidebar-user {
            padding: 20px 15px;
            background-color: rgba(0, 0, 0, 0.2);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            position: absolute;
            bottom: 0;
            width: 100%;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background-color: #3498db;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 18px;
            margin-right: 10px;
        }
        
        .logout-btn {
            color: rgba(255, 255, 255, 0.8);
            background-color: transparent;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 8px 15px;
            border-radius: 5px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-top: 10px;
        }
        
        .logout-btn:hover {
            color: white;
            background-color: rgba(231, 76, 60, 0.2);
            border-color: #e74c3c;
        }
        
        /* Main Content Styles */
        .main-content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
        }
        
        /* Rest of your existing dashboard styles remain the same */
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 20px;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        
        .card-title {
            color: #2c3e50;
            font-weight: 600;
        }
        
        .badge {
            padding: 6px 12px;
            font-weight: 500;
            border-radius: 20px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .sidebar-user {
                position: relative;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-brand">
                <h4>Sistem Peminjaman Barang</h4>
                <p class="small text-center mb-0 text-muted">Menu User</p>
            </div>
            
            <div class="sidebar-content">
                <ul class="sidebar-nav">
                    <li>
                        <a href="{{ route('user.dashboard') }}" class="active">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('user.barang') }}">
                            <i class="fas fa-boxes"></i>
                            <span>Daftar Barang</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('user.riwayat') }}">
                            <i class="fas fa-history"></i>
                            <span>Riwayat Peminjaman</span>
                        </a>
                    </li>
                </ul>
                
                <div class="sidebar-divider"></div>
                
                <!-- User Info -->
                <div class="sidebar-user">
                    <div class="d-flex align-items-center">
                        <div class="user-avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="mb-0"><strong>{{ Auth::user()->name }}</strong></p>
                            <p class="small mb-0 text-muted">{{ Auth::user()->email }}</p>
                            <span class="badge bg-info mt-1">User</span>
                        </div>
                    </div>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content (keep your existing dashboard content) -->
        <div class="main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Dashboard User</h2>
                <div class="alert alert-info mb-0">
                    Selamat datang, <strong>{{ Auth::user()->name }}</strong>!
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <h5 class="card-title">Barang Tersedia</h5>
                            <p class="card-text display-6">
                                {{ \App\Models\Barang::where('status', 'tersedia')->count() }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-success">
                        <div class="card-body">
                            <h5 class="card-title">Peminjaman Aktif</h5>
                            <p class="card-text display-6">
                                {{ \App\Models\Peminjaman::where('user_id', Auth::id())
                                    ->where('status', 'dipinjam')
                                    ->count() }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-warning">
                        <div class="card-body">
                            <h5 class="card-title">Total Dipinjam</h5>
                            <p class="card-text display-6">
                                {{ \App\Models\Peminjaman::where('user_id', Auth::id())->count() }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Aksi Cepat</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <h5>Pinjam Barang</h5>
                                            <p>Lihat dan pinjam barang yang tersedia</p>
                                            <a href="{{ route('user.barang') }}" class="btn btn-primary">
                                                Lihat Barang
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <h5>Riwayat</h5>
                                            <p>Lihat riwayat peminjaman Anda</p>
                                            <a href="{{ route('user.riwayat') }}" class="btn btn-success">
                                                Lihat Riwayat
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Peminjaman -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Peminjaman Terakhir</h5>
                </div>
                <div class="card-body">
                    @php
                        $peminjamanTerakhir = \App\Models\Peminjaman::with('barang')
                            ->where('user_id', Auth::id())
                            ->latest()
                            ->limit(5)
                            ->get();
                    @endphp

                    @if($peminjamanTerakhir->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Barang</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Tanggal Kembali</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($peminjamanTerakhir as $peminjaman)
                                    <tr>
                                        <td>{{ $peminjaman->barang->nama_barang }}</td>
                                        <td>{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
                                        <td>{{ $peminjaman->tanggal_kembali->format('d/m/Y') }}</td>
                                        <td>
                                            @if($peminjaman->status == 'dipinjam')
                                                <span class="badge bg-warning">Dipinjam</span>
                                            @elseif($peminjaman->status == 'dikembalikan')
                                                <span class="badge bg-success">Dikembalikan</span>
                                            @else
                                                <span class="badge bg-danger">Terlambat</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            Belum ada riwayat peminjaman. <a href="{{ route('user.barang') }}">Pinjam barang sekarang</a>.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Barang - Sistem Peminjaman Barang</title>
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
        
        .content-header {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-left: 4px solid #3498db;
        }
        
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
        
        /* Status Badges */
        .badge-available {
            background-color: #d4edda;
            color: #155724;
        }
        
        .badge-unavailable {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .stat-card {
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .stat-card i {
            font-size: 2.5em;
            margin-bottom: 15px;
            opacity: 0.8;
        }
        
        .stat-card .count {
            font-size: 2em;
            font-weight: bold;
            margin: 10px 0;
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
                        <a href="{{ route('user.dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('user.barang') }}" class="active">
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

        <!-- Main Content -->
        <div class="main-content">
            <!-- Content Header -->
            <div class="content-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-1">Daftar Barang Tersedia</h2>
                        <p class="text-muted mb-0">Pilih barang yang ingin Anda pinjam</p>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="badge bg-primary me-3">
                            <i class="fas fa-box me-1"></i> Total: {{ $barangs->count() }} barang
                        </span>
                        <a href="{{ route('user.dashboard') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </div>

            <!-- Alerts -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Barang List -->
            @if($barangs->count() > 0)
                <div class="row">
                    @foreach($barangs as $barang)
                        @php
                            $stokTersedia = $barang->stok_tersedia ?? $barang->stok;
                            $dapatDipinjam = $barang->status == 'tersedia' && $stokTersedia > 0;
                        @endphp
                        
                        <div class="col-md-4 col-lg-3 mb-4">
                            <div class="card h-100">
                                <div class="card-body">
                                    <!-- Status Badge -->
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h5 class="card-title mb-0">{{ $barang->nama_barang }}</h5>
                                        @if($dapatDipinjam)
                                            <span class="badge badge-available">Tersedia</span>
                                        @else
                                            <span class="badge badge-unavailable">Tidak Tersedia</span>
                                        @endif
                                    </div>
                                    
                                    <!-- Deskripsi -->
                                    <p class="card-text text-muted small mb-3">
                                        {{ Str::limit($barang->deskripsi, 80) }}
                                    </p>
                                    
                                    <!-- Stok Info -->
                                    <div class="bg-light p-3 rounded mb-3">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="text-muted">Stok Total:</span>
                                            <span class="fw-bold">{{ $barang->stok }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Stok Tersedia:</span>
                                            <span class="fw-bold text-success">{{ $stokTersedia }}</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Action Button -->
                                <div class="card-footer bg-transparent border-top-0 pt-0">
                                    @if($dapatDipinjam)
                                        <button type="button" class="btn btn-primary w-100" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#pinjamModal{{ $barang->id }}">
                                            <i class="fas fa-cart-plus me-2"></i> Pinjam Barang
                                        </button>
                                    @else
                                        <button class="btn btn-secondary w-100" disabled>
                                            <i class="fas fa-times-circle me-2"></i> Tidak Dapat Dipinjam
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Modal Pinjam -->
                        <div class="modal fade" id="pinjamModal{{ $barang->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">
                                            <i class="fas fa-cart-plus me-2"></i>
                                            Pinjam {{ $barang->nama_barang }}
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('user.pinjam', $barang->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <!-- Stok Info -->
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle me-2"></i>
                                                <strong>Stok tersedia:</strong> {{ $stokTersedia }} unit
                                            </div>
                                            
                                            <!-- Jumlah -->
                                            <div class="mb-3">
                                                <label for="jumlah{{ $barang->id }}" class="form-label">
                                                    <i class="fas fa-box me-1"></i> Jumlah yang dipinjam
                                                </label>
                                                <input type="number" 
                                                       class="form-control" 
                                                       id="jumlah{{ $barang->id }}" 
                                                       name="jumlah" 
                                                       min="1" 
                                                       max="{{ $stokTersedia }}" 
                                                       value="1" 
                                                       required
                                                       onchange="validateJumlah(this, {{ $stokTersedia }})">
                                                <div class="form-text">Maksimal {{ $stokTersedia }} unit</div>
                                            </div>
                                            
                                            <!-- Tanggal Kembali -->
                                            <div class="mb-3">
                                                <label for="tanggal_kembali{{ $barang->id }}" class="form-label">
                                                    <i class="fas fa-calendar-alt me-1"></i> Tanggal Pengembalian
                                                </label>
                                                <input type="date" 
                                                       class="form-control" 
                                                       id="tanggal_kembali{{ $barang->id }}" 
                                                       name="tanggal_kembali" 
                                                       required 
                                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                                       max="{{ date('Y-m-d', strtotime('+30 days')) }}">
                                                <div class="form-text">Maksimal 30 hari dari sekarang</div>
                                            </div>
                                            
                                            <!-- Keperluan -->
                                            <div class="mb-3">
                                                <label for="keperluan{{ $barang->id }}" class="form-label">
                                                    <i class="fas fa-sticky-note me-1"></i> Keperluan (Opsional)
                                                </label>
                                                <textarea class="form-control" 
                                                          id="keperluan{{ $barang->id }}" 
                                                          name="keperluan" 
                                                          rows="2" 
                                                          placeholder="Untuk keperluan apa barang ini dipinjam?"></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                <i class="fas fa-times me-1"></i> Batal
                                            </button>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-check me-1"></i> Konfirmasi Peminjaman
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Info jika tidak ada barang tersedia -->
                @php
                    $barangTersediaCount = $barangs->filter(function($barang) {
                        $stokTersedia = $barang->stok_tersedia ?? $barang->stok;
                        return $barang->status == 'tersedia' && $stokTersedia > 0;
                    })->count();
                @endphp
                
                @if($barangTersediaCount == 0 && $barangs->count() > 0)
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Perhatian!</strong> Saat ini tidak ada barang yang tersedia untuk dipinjam. 
                        Silakan coba lagi nanti atau hubungi administrator.
                    </div>
                @endif
                
                <!-- Statistik -->
                @if($barangs->count() > 0)
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="stat-card bg-primary text-white">
                                <i class="fas fa-box"></i>
                                <div class="count">{{ $barangs->count() }}</div>
                                <p class="mb-0">Total Barang</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card bg-success text-white">
                                <i class="fas fa-check-circle"></i>
                                <div class="count">{{ $barangTersediaCount ?? 0 }}</div>
                                <p class="mb-0">Barang Tersedia</p>
                            </div>
                        </div>
                    </div>
                @endif
                
            @else
                <!-- Empty State -->
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-box-open fa-4x text-muted mb-4"></i>
                        <h4 class="text-muted mb-3">Belum ada barang tersedia</h4>
                        <p class="text-muted mb-4">Silahkan hubungi administrator untuk menambahkan barang.</p>
                        <a href="{{ route('user.dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Set min and max dates for return date inputs
            const today = new Date();
            const minDate = new Date(today);
            minDate.setDate(today.getDate() + 1);
            
            const maxDate = new Date(today);
            maxDate.setDate(today.getDate() + 30);
            
            const formatDate = (date) => {
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            };
            
            document.querySelectorAll('input[type="date"][name="tanggal_kembali"]').forEach(input => {
                input.min = formatDate(minDate);
                input.max = formatDate(maxDate);
                
                const defaultDate = new Date(today);
                defaultDate.setDate(today.getDate() + 7);
                if (!input.value) {
                    input.value = formatDate(defaultDate);
                }
            });
            
            // Auto-dismiss alerts after 5 seconds
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    if (alert.classList.contains('alert-dismissible')) {
                        const bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }
                });
            }, 5000);
        });
        
        function validateJumlah(input, maxStok) {
            const value = parseInt(input.value);
            if (value < 1) {
                input.value = 1;
                showToast('warning', 'Jumlah minimal 1');
            } else if (value > maxStok) {
                input.value = maxStok;
                showToast('warning', `Jumlah maksimal ${maxStok}`);
            }
        }
        
        function showToast(type, message) {
            const toast = document.createElement('div');
            toast.className = `toast align-items-center text-white bg-${type} border-0`;
            toast.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999;';
            toast.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-${type === 'warning' ? 'exclamation-triangle' : 'info-circle'} me-2"></i>
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            `;
            
            document.body.appendChild(toast);
            const bsToast = new bootstrap.Toast(toast, { delay: 3000 });
            bsToast.show();
            
            toast.addEventListener('hidden.bs.toast', function () {
                document.body.removeChild(toast);
            });
        }
        
        // Form submission handling
        document.querySelectorAll('form[action*="pinjam"]').forEach(form => {
            form.addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                
                // Show loading state
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
                submitBtn.disabled = true;
                
                // Re-enable after 5 seconds if something goes wrong
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }, 5000);
            });
        });
    </script>
</body>
</html>
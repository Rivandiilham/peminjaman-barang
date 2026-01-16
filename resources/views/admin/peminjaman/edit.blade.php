@extends('layouts.app')

@section('title', 'Ubah Status Peminjaman - Admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Ubah Status Peminjaman</h4>
                </div>
                <div class="card-body">
                    <!-- Informasi Peminjaman -->
                    <div class="mb-4 p-3 bg-light rounded">
                        <h5>Informasi Peminjaman</h5>
                        <table class="table table-sm">
                            <tr>
                                <th width="30%">Peminjam</th>
                                <td>{{ $peminjaman->user->name }}</td>
                            </tr>
                            <tr>
                                <th>Barang</th>
                                <td>{{ $peminjaman->barang->nama_barang }}</td>
                            </tr>
                            <tr>
                                <th>Jumlah</th>
                                <td>{{ $peminjaman->jumlah }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Pinjam</th>
                                <td>{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Kembali</th>
                                <td>{{ $peminjaman->tanggal_kembali->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <th>Status Saat Ini</th>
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
                        </table>
                    </div>

                    <!-- Form Ubah Status -->
                    <form action="{{ route('admin.peminjaman.update', $peminjaman->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Status Baru</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="dipinjam" {{ $peminjaman->status == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                <option value="dikembalikan" {{ $peminjaman->status == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                                <option value="terlambat" {{ $peminjaman->status == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                            </select>
                        </div>
                        
                        <div class="mb-3" id="tanggalDikembalikanGroup">
                            <label for="tanggal_dikembalikan" class="form-label">Tanggal Dikembalikan</label>
                            <input type="date" class="form-control" id="tanggal_dikembalikan" 
                                   name="tanggal_dikembalikan" 
                                   value="{{ old('tanggal_dikembalikan', $peminjaman->tanggal_dikembalikan ? $peminjaman->tanggal_dikembalikan->format('Y-m-d') : date('Y-m-d')) }}">
                            <div class="form-text">Isi jika status "Dikembalikan"</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $peminjaman->keterangan) }}</textarea>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelect = document.getElementById('status');
        const tanggalGroup = document.getElementById('tanggalDikembalikanGroup');
        
        // Fungsi untuk menampilkan/menyembunyikan tanggal dikembalikan
        function toggleTanggalField() {
            if (statusSelect.value === 'dikembalikan') {
                tanggalGroup.style.display = 'block';
            } else {
                tanggalGroup.style.display = 'none';
            }
        }
        
        // Initial state
        toggleTanggalField();
        
        // Event listener untuk perubahan status
        statusSelect.addEventListener('change', toggleTanggalField);
    });
</script>
@endsection
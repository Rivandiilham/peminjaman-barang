<?php
// app/Http/Controllers/AdminController.php
namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function dashboard()
    {
        $data = [
            'total_barang' => Barang::count(),
            'total_peminjaman' => Peminjaman::count(),
            'peminjaman_aktif' => Peminjaman::where('status', 'dipinjam')->count(),
            'total_users' => User::where('role', 'user')->count(),
            'peminjaman_terbaru' => Peminjaman::with(['user', 'barang'])
                ->latest()
                ->limit(5)
                ->get()
        ];
        
        return view('admin.dashboard', compact('data'));
    }

    // ==================== BARANG METHODS ====================
    
    public function barangIndex()
    {
        $barangs = Barang::all();
        return view('admin.barang.index', compact('barangs'));
    }

    public function barangCreate()
    {
        return view('admin.barang.create');
    }

    public function barangStore(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:1',
            'status' => 'required|in:tersedia,tidak tersedia'
        ]);

        Barang::create([
            'nama_barang' => $request->nama_barang,
            'deskripsi' => $request->deskripsi,
            'stok' => $request->stok,
            'status' => $request->status
        ]);

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    // Method show yang hilang
    public function barangShow(Barang $barang)
    {
        $peminjamanTerbaru = $barang->peminjamans()
            ->with('user')
            ->latest()
            ->limit(5)
            ->get();
            
        return view('admin.barang.show', compact('barang', 'peminjamanTerbaru'));
    }

    public function barangEdit(Barang $barang)
    {
        return view('admin.barang.edit', compact('barang'));
    }

    public function barangUpdate(Request $request, Barang $barang)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'status' => 'required|in:tersedia,tidak tersedia'
        ]);

        $barang->update([
            'nama_barang' => $request->nama_barang,
            'deskripsi' => $request->deskripsi,
            'stok' => $request->stok,
            'status' => $request->status
        ]);

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function barangDestroy(Barang $barang)
    {
        // Cek apakah barang sedang dipinjam
        $sedangDipinjam = $barang->peminjamans()
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->exists();
            
        if ($sedangDipinjam) {
            return redirect()->route('admin.barang.index')
                ->with('error', 'Tidak dapat menghapus barang yang sedang dipinjam.');
        }
        
        $barang->delete();

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil dihapus.');
    }

    // ==================== PEMINJAMAN METHODS ====================
    
    public function peminjamanIndex()
    {
        $peminjamans = Peminjaman::with(['user', 'barang'])->latest()->get();
        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    // Method show yang hilang
    public function peminjamanShow(Peminjaman $peminjaman)
    {
        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    public function showUpdateStatus(Peminjaman $peminjaman)
    {
        return view('admin.peminjaman.edit', compact('peminjaman'));
    }

    public function updatePeminjamanStatus(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'status' => 'required|in:dipinjam,dikembalikan,terlambat',
            'tanggal_dikembalikan' => 'nullable|date',
            'keterangan' => 'nullable|string|max:500'
        ]);

        $oldStatus = $peminjaman->status;
        $newStatus = $request->status;

        $data = [
            'status' => $newStatus,
            'keterangan' => $request->keterangan
        ];

        // Jika status berubah dari 'dipinjam' ke 'dikembalikan'
        if ($oldStatus == 'dipinjam' && $newStatus == 'dikembalikan') {
            $data['tanggal_dikembalikan'] = $request->tanggal_dikembalikan ?? now();
            
            // Kembalikan stok barang
            $barang = $peminjaman->barang;
            $barang->stok += $peminjaman->jumlah;
            if ($barang->status == 'tidak tersedia') {
                $barang->status = 'tersedia';
            }
            $barang->save();
        }

        // Jika status berubah dari 'dipinjam' ke 'terlambat'
        if ($oldStatus == 'dipinjam' && $newStatus == 'terlambat') {
            $data['tanggal_dikembalikan'] = null;
        }

        $peminjaman->update($data);

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Status peminjaman berhasil diperbarui.');
    }

    public function destroyPeminjaman(Peminjaman $peminjaman)
    {
        // Jika peminjaman masih aktif, kembalikan stok
        if ($peminjaman->status == 'dipinjam') {
            $barang = $peminjaman->barang;
            $barang->stok += $peminjaman->jumlah;
            if ($barang->status == 'tidak tersedia') {
                $barang->status = 'tersedia';
            }
            $barang->save();
        }

        $peminjaman->delete();

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }

    // ==================== QUICK ACTION METHODS ====================
    
    public function setujuiPeminjaman(Peminjaman $peminjaman)
    {
        // Tidak perlu kurangi stok lagi karena sudah dikurangi saat user pinjam
        $peminjaman->update([
            'status' => 'dipinjam',
            'tanggal_dipinjam' => now()
        ]);

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Peminjaman berhasil disetujui.');
    }

    public function tolakPeminjaman(Peminjaman $peminjaman)
    {
        // Kembalikan stok barang karena ditolak
        $barang = $peminjaman->barang;
        $barang->stok += $peminjaman->jumlah;
        if ($barang->status == 'tidak tersedia') {
            $barang->status = 'tersedia';
        }
        $barang->save();

        $peminjaman->update([
            'status' => 'ditolak'
        ]);

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Peminjaman berhasil ditolak.');
    }

    public function kembalikanPeminjaman(Peminjaman $peminjaman)
    {
        // Kembalikan stok barang
        $barang = $peminjaman->barang;
        $barang->stok += $peminjaman->jumlah;
        if ($barang->status == 'tidak tersedia') {
            $barang->status = 'tersedia';
        }
        $barang->save();

        $peminjaman->update([
            'status' => 'dikembalikan',
            'tanggal_dikembalikan' => now()
        ]);

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Barang berhasil dikembalikan.');
    }

    // ==================== LAPORAN METHODS ====================
    
    public function laporan()
    {
        $totalPeminjaman = Peminjaman::count();
        $peminjamanAktif = Peminjaman::where('status', 'dipinjam')->count();
        $peminjamanSelesai = Peminjaman::where('status', 'dikembalikan')->count();
        $peminjamanTerlambat = Peminjaman::where('status', 'terlambat')->count();
        
        $data = [
            'total' => $totalPeminjaman,
            'aktif' => $peminjamanAktif,
            'selesai' => $peminjamanSelesai,
            'terlambat' => $peminjamanTerlambat,
            'peminjaman' => Peminjaman::with(['user', 'barang'])->latest()->paginate(10)
        ];
        
        return view('admin.laporan.index', compact('data'));
    }

    public function exportLaporan()
    {
        // Implementasi export PDF/Excel
        return back()->with('success', 'Fitur export akan segera tersedia.');
    }

    // ==================== USER MANAGEMENT (Optional) ====================
    
    public function userIndex()
    {
        $users = User::where('role', 'user')->latest()->get();
        return view('admin.user.index', compact('users'));
    }

    public function userEdit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    public function userUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'status' => 'required|in:active,inactive'
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'status' => $request->status
        ]);

        return redirect()->route('admin.user.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function userDestroy($id)
    {
        $user = User::findOrFail($id);
        
        // Cek apakah user memiliki peminjaman aktif
        $peminjamanAktif = Peminjaman::where('user_id', $id)
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->exists();
            
        if ($peminjamanAktif) {
            return redirect()->route('admin.user.index')
                ->with('error', 'Tidak dapat menghapus user yang masih memiliki peminjaman aktif.');
        }
        
        $user->delete();

        return redirect()->route('admin.user.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
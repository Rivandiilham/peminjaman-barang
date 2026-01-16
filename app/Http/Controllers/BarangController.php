<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BarangController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Ambil barang yang statusnya tersedia
        $barangs = Barang::where('status', 'tersedia')->get();
        
        // Tambahkan stok_tersedia ke setiap barang
        foreach ($barangs as $barang) {
            $barang->stok_tersedia = $this->hitungStokTersedia($barang);
        }
        
        return view('user.barang.index', compact('barangs'));
    }

    // Method untuk form pinjam
    public function showPinjamForm(Barang $barang)
    {
        $stokTersedia = $this->hitungStokTersedia($barang);
        return view('user.barang.pinjam', compact('barang', 'stokTersedia'));
    }

    private function hitungStokTersedia($barang)
    {
        // Hitung jumlah yang sedang dipinjam
        $dipinjam = Peminjaman::where('barang_id', $barang->id)
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->sum('jumlah');
            
        return $barang->stok - $dipinjam;
    }

    public function pinjam(Request $request, Barang $barang)
    {
        // Hitung stok tersedia
        $stokTersedia = $this->hitungStokTersedia($barang);
        
        $request->validate([
            'jumlah' => 'required|integer|min:1|max:' . $stokTersedia,
            'tanggal_kembali' => 'required|date|after:today'
        ]);

        // Kurangi stok barang
        $barang->stok -= $request->jumlah;
        
        // Update status jika stok habis
        if ($barang->stok <= 0) {
            $barang->status = 'tidak tersedia';
        }
        $barang->save();

        // Buat data peminjaman
        Peminjaman::create([
            'user_id' => Auth::id(),
            'barang_id' => $barang->id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'dipinjam'
        ]);

        return redirect()->route('user.riwayat')
            ->with('success', 'Barang berhasil dipinjam.');
    }

    public function riwayatPeminjaman()
    {
        $peminjamans = Peminjaman::where('user_id', Auth::id())
            ->with('barang')
            ->latest()
            ->get();
            
        return view('user.riwayat.index', compact('peminjamans'));
    }

    // Method untuk kembalikan barang
    public function kembalikanBarang(Peminjaman $peminjaman)
    {
        // Pastikan hanya pemilik yang bisa mengembalikan
        if ($peminjaman->user_id != Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki akses.');
        }

        // Update stok barang
        $barang = $peminjaman->barang;
        $barang->stok += $peminjaman->jumlah;
        if ($barang->status == 'tidak tersedia') {
            $barang->status = 'tersedia';
        }
        $barang->save();

        // Update status peminjaman
        $peminjaman->update([
            'status' => 'dikembalikan',
            'tanggal_dikembalikan' => now()
        ]);

        return redirect()->route('user.riwayat')
            ->with('success', 'Barang berhasil dikembalikan.');
    }
}
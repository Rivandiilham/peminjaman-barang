<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_barang',
        'deskripsi',
        'stok',
        'status'
    ];

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function getStokTersediaAttribute()
    {
        $dipinjam = $this->peminjamans()
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->sum('jumlah');
        
        return $this->stok - $dipinjam;
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();
        
        // Observer untuk update status berdasarkan stok
        static::saving(function ($barang) {
            if ($barang->stok <= 0) {
                $barang->status = 'tidak tersedia';
            } elseif ($barang->status == 'tidak tersedia' && $barang->stok > 0) {
                $barang->status = 'tersedia';
            }
        });
    }
}
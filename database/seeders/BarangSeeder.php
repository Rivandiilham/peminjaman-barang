<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $barangs = [
            [
                'nama_barang' => 'Laptop Dell XPS 13',
                'deskripsi' => 'Laptop dengan spesifikasi tinggi untuk kebutuhan programming dan desain',
                'stok' => 5,
                'status' => 'tersedia'
            ],
            [
                'nama_barang' => 'Proyektor Epson',
                'deskripsi' => 'Proyektor HD untuk presentasi dan meeting',
                'stok' => 3,
                'status' => 'tersedia'
            ],
            [
                'nama_barang' => 'Kamera Canon EOS 90D',
                'deskripsi' => 'Kamera DSLR untuk fotografi profesional',
                'stok' => 2,
                'status' => 'tersedia'
            ],
            [
                'nama_barang' => 'Mikrofon Blue Yeti',
                'deskripsi' => 'Mikrofon USB untuk recording dan podcast',
                'stok' => 4,
                'status' => 'tersedia'
            ],
            [
                'nama_barang' => 'Speaker JBL Flip 5',
                'deskripsi' => 'Speaker bluetooth portable dengan sound berkualitas',
                'stok' => 6,
                'status' => 'tersedia'
            ],
            [
                'nama_barang' => 'Tablet Samsung S7',
                'deskripsi' => 'Tablet untuk kebutuhan design dan note taking',
                'stok' => 2,
                'status' => 'tersedia'
            ],
            [
                'nama_barang' => 'Drone DJI Mavic Air 2',
                'deskripsi' => 'Drone untuk fotografi udara dan videografi',
                'stok' => 1,
                'status' => 'tersedia'
            ],
            [
                'nama_barang' => 'Harddisk Eksternal WD 2TB',
                'deskripsi' => 'Penyimpanan eksternal untuk backup data',
                'stok' => 8,
                'status' => 'tersedia'
            ],
            [
                'nama_barang' => 'Monitor LG 24 inch',
                'deskripsi' => 'Monitor full HD untuk kebutuhan kerja',
                'stok' => 4,
                'status' => 'tersedia'
            ],
            [
                'nama_barang' => 'Keyboard Mechanical Logitech',
                'deskripsi' => 'Keyboard mechanical dengan switch blue',
                'stok' => 7,
                'status' => 'tersedia'
            ]
        ];

        foreach ($barangs as $barang) {
            Barang::create($barang);
        }
    }
}
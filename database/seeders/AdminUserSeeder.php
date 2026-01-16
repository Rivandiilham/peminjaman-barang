<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus user admin jika sudah ada
        User::where('email', 'admin@example.com')->delete();
        
        // Buat user admin baru
        User::create([
            'name' => 'Admin Sistem',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'), // Gunakan 'password' saja (lebih mudah)
            'role' => 'admin'
        ]);
        
        echo "Admin user created:\n";
        echo "Email: admin@example.com\n";
        echo "Password: password\n";
    }
}
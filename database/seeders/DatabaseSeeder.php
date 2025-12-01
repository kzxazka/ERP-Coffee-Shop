<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. DATA USER (WAJIB ADA BIAR BISA LOGIN)
        
        // Akun Admin (Owner)
        User::create([
            'name' => 'Owner Sore', 
            'email' => 'admin@sorecoffee.com', 
            'phone' => '085718406768', // Wajib isi nomor HP
            'role' => 'admin', 
            'password' => Hash::make('password')
        ]);

        // Akun Customer Dummy (Buat tes checkout tamu)
        User::create([
            'name' => 'kaza', 
            'email' => 'kaza@gmail.com', 
            'phone' => '085718406768',
            'role' => 'customer', 
            'password' => Hash::make('password')
        ]);

        // 2. KOSONGKAN SISANYA
        // Kita gak bikin Category, Ingredient, Product, Recipe disini.
        // Semua nanti lu input manual lewat Dashboard Admin.
    }
}
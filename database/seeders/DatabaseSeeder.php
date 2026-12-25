<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Workshop;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Sesuaikan dengan nama kolom asli di tabel workshops Anda
        Workshop::create([
            'id' => 1,
            'nama_bengkel' => 'MotoFix Pro Bengkel', // Ubah jika nama kolomnya bukan 'name'
            'alamat' => 'Jepara',
            'telepon' => '088888888'
        ]);

        User::create([
            'name' => 'Izza Maziatur17',
            'email' => 'izzamaziatur17@gmail.com',
            'password' => Hash::make('password'),
            'workshop_id' => 1,
            'role' => 'admin'
        ]);
    }
}
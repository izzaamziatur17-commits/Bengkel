<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WorkshopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    // Mengisi data dummy workshop dengan ID 1 agar relasi sparepart aman
    \DB::table('workshops')->insert([
        'id' => 1,
        'nama_bengkel' => 'MotoFix Pusat',
        'nama_pemilik' => 'Zia', 
        'email' => 'pusat@motofix.com',
        'no_telepon' => '08123456789',
        'alamat' => 'Jepara',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}
}

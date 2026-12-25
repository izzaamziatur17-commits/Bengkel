<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory;

    // Daftarkan semua kolom agar diizinkan masuk ke database (Mass Assignment)
    protected $fillable = [
        'subtitle',
        'title',
        'description',
        'image',
        
        // Statistik 1 & 2
        'stat_count_3',
        'stat_label_3',
        'stat_count_4',
        'stat_label_4',
        ];      
}
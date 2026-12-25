<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Workshop extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_bengkel', 
        'nama_pemilik', 
        'email', 
        'no_telepon', 
        'alamat'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
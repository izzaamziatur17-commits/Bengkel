<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SparePart extends Model
{
    use HasFactory;

    // Menegaskan nama tabel di database Anda agar sinkron
    protected $table = 'spare_parts';

    protected $fillable = [
        'workshop_id',
        'sku',
        'nama_part',
        'kategori',
        'stok',
        'harga_beli',
        'harga_jual',
        'deskripsi',
        'icon',
    ];

    public function workshop()
    {
        return $this->belongsTo(Workshop::class);
    }
}
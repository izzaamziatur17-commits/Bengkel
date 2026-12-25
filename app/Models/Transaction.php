<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'workshop_id',
        'customer_id',
        'mechanic_id',
        'nama_pelanggan',
        'no_hp',            // <-- TAMBAHKAN INI
        'plat_kendaraan',
        'model_kendaraan',  // <-- TAMBAHKAN INI
        'total',
        'status',
        'tanggal',
    ];

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }
}
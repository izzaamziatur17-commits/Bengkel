<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    use HasFactory;

    // TAMBAHKAN BARIS INI UNTUK MENYANGGA ERROR updated_at / created_at
    public $timestamps = false;

    protected $fillable = [
        'transaction_id',
        'spare_part_id',
        'deskripsi',
        'qty',
        'harga',
        'subtotal',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function sparePart()
    {
        return $this->belongsTo(SparePart::class);
    }
}
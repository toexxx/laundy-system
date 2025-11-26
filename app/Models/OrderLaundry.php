<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderLaundry extends Model
{
    use HasFactory;

    protected $table = 'order_laundry';
    protected $primaryKey = 'id_order';
    
    protected $fillable = [
        'id_pelanggan',
        'no_order',
        'tanggal_masuk',
        'tanggal_selesai',
        'jenis_laundry',
        'berat',
        'total_harga',
        'status',
        'catatan'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }
}
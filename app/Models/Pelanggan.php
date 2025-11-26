<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    // PERBAIKI INI:
    protected $table = 'pelanggan';        // TANPA 's'
    protected $primaryKey = 'id_pelanggan'; // SESUAIKAN
    
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama',
        'no_telepon', 
        'alamat',
        'tanggal_daftar'
    ];

    protected $casts = [
        'tanggal_daftar' => 'date',
    ];
}
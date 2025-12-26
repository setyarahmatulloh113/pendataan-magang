<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendataan extends Model
{
    use HasFactory;

    protected $table = 'pendataan'; // nama tabel sesuai database

    protected $fillable = [
        'universitas',
        'jumlah',
        'bulan_masuk',
        'bulan_keluar',
    ];
}

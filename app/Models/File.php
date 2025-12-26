<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'sertifikat',
        'cv',
        'surat_magang',
        'status',
        'komentar' // tambahkan kalau ada komentar
    ];

    // relasi ke user
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}

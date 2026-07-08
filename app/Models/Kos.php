<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kos extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kos',
        'deskripsi',
        'harga',
        'alamat',
        'fasilitas',
        'no_whatsapp',
        'foto',
        'latitude',
        'longitude',
        'user_id'
    ];
    protected $casts = [
        'foto' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

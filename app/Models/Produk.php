<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = [
        'nama',
        'kategori',
        'warna',
        'ukuran',
        'deskripsi',
        'harga',
        'harga_diskon',
        'stok',
        'foto',
    ];
}
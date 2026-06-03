<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $guarded = ['id'];

    public function kategori()
    {
        // Pastikan nama kolom di tabel produk adalah kategori_id
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
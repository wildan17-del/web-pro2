<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $guarded = ['id'];

    // UBAH: tambahkan huruf 's' agar sesuai dengan database
    protected $table = 'kategoris'; 

    public function produks()
    {
        return $this->hasMany(Produk::class);
    }
}
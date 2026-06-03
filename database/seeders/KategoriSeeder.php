<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        Kategori::create(['nama' => 'Makanan']);
        Kategori::create(['nama' => 'Perlengkapan Rumah Tangga']);
        Kategori::create(['nama' => 'Alat Belajar']);
    }
}
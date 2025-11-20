<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            ['nama_kategori' => 'Minuman', 'deskripsi' => 'Berbagai jenis minuman'],
            ['nama_kategori' => 'Makanan Ringan', 'deskripsi' => 'Snack dan camilan'],
            ['nama_kategori' => 'Makanan Berat', 'deskripsi' => 'Makanan utama'],
            ['nama_kategori' => 'Dessert', 'deskripsi' => 'Kue dan pudding'],
            ['nama_kategori' => 'Peralatan', 'deskripsi' => 'Peralatan makan dan minum'],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }
    }
}

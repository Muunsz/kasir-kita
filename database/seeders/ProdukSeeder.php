<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $produks = [
            ['kode_produk' => 'MIN001', 'nama_produk' => 'Es Teh Manis', 'kategori_id' => 1, 'stok' => 50, 'harga_beli' => 2000, 'harga_jual' => 5000],
            ['kode_produk' => 'MIN002', 'nama_produk' => 'Kopi Hitam', 'kategori_id' => 1, 'stok' => 40, 'harga_beli' => 3000, 'harga_jual' => 7000],
            ['kode_produk' => 'MIN003', 'nama_produk' => 'Jus Jeruk', 'kategori_id' => 1, 'stok' => 30, 'harga_beli' => 3500, 'harga_jual' => 8000],
            ['kode_produk' => 'SNK001', 'nama_produk' => 'Keripik Singkong', 'kategori_id' => 2, 'stok' => 25, 'harga_beli' => 5000, 'harga_jual' => 12000],
            ['kode_produk' => 'SNK002', 'nama_produk' => 'Kacang Goreng', 'kategori_id' => 2, 'stok' => 20, 'harga_beli' => 7000, 'harga_jual' => 15000],
            ['kode_produk' => 'MKN001', 'nama_produk' => 'Nasi Goreng Telur', 'kategori_id' => 3, 'stok' => 15, 'harga_beli' => 8000, 'harga_jual' => 18000],
            ['kode_produk' => 'MKN002', 'nama_produk' => 'Mie Ayam', 'kategori_id' => 3, 'stok' => 12, 'harga_beli' => 7000, 'harga_jual' => 16000],
            ['kode_produk' => 'DES001', 'nama_produk' => 'Puding Cokelat', 'kategori_id' => 4, 'stok' => 10, 'harga_beli' => 4000, 'harga_jual' => 10000],
            ['kode_produk' => 'DES002', 'nama_produk' => 'Es Krim Vanila', 'kategori_id' => 4, 'stok' => 8, 'harga_beli' => 5000, 'harga_jual' => 12000],
            ['kode_produk' => 'PRL001', 'nama_produk' => 'Gelas Plastik (10pc)', 'kategori_id' => 5, 'stok' => 100, 'harga_beli' => 1500, 'harga_jual' => 3500],
        ];

        foreach ($produks as $produk) {
            Produk::create($produk);
        }
    }
}

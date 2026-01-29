<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Produk::create([
            'nama' => 'Beras platinum 5kg',
            'kategori_id' => 2,
            'deskripsi' => 'Beras Pulen',
            'harga' => 50000,
            'stock' => 14,
            'tanggal' => '2026-01-01',
            'berat' => 100,

            'foto' => 'fotoKue/beras.jpg'
        ]);
        Produk::create([
            'nama' => 'Minyak Goreng Bimoli',
            'kategori_id' => 1,
            'deskripsi' => 'Bimoli 2liter',
            'harga' => 15000,
            'stock' => 17,
            'tanggal' => '2026-01-01',
            'berat' => 100,

            'foto' => 'fotoKue/bimoli.jpg'
        ]);
    }
}

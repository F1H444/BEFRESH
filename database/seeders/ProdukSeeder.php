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
            'nama' => 'Bento Cake',
            'kategori_id' => 3,
            'deskripsi' => 'Amanda Kiyowoooooo',
            'harga' => 50000,
            'stock' => 14,
            'berat' => 200,
            'foto' => 'fotoKue/5k7NtGgAD2s3GusCJ0hKObewAGHQq7Lij4xDhrJu.jpg'
        ]);
        Produk::create([
            'nama' => 'Croisant',
            'kategori_id' => 5,
            'deskripsi' => 'Amanda Lucuuuu Bocillll',
            'harga' => 15000,
            'stock' => 17,
            'berat' => 100,
            'foto' => 'fotoKue/jsTr11VHzqQaf5vwvzYJp7TBwPeCcI9OHJCMe86i.jpg'
        ]);
    }
}

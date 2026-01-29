<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Kategori::create([
            'nama' => 'Minyak goreng'
        ]);
        Kategori::create([
            'nama' => 'Beras'
        ]);
       
          Kategori::create([
            'nama' => 'Kopi'
        ]);
        Kategori::create([
            'nama' => 'Garam'
        ]);
          Kategori::create([
            'nama' => 'Detergen'
        ]);
        Kategori::create([
            'nama' => 'Minuman'
        ]);
    }
}

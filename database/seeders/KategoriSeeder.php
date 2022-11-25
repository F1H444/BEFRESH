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
            'nama' => 'Slice Cake'
        ]);
        Kategori::create([
            'nama' => 'Donuts'
        ]);
        Kategori::create([
            'nama' => 'Whole Cake'
        ]);
        Kategori::create([
            'nama' => 'Traditional Snack'
        ]);
        Kategori::create([
            'nama' => 'Pastry'
        ]);
    }
}

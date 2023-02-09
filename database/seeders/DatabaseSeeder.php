<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Kecamatan;
use Illuminate\Database\Seeder;
use App\Models\User;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(
            UserSeeder::class,
        );
        $this->call(
            KategoriSeeder::class,
        );
        $this->call(
            ProdukSeeder::class
        );
        $this->call(
            KecamatanSeeder::class,
        );
        // User::create([
        //     'name' => 'Administrator',
        //     'email' => 'admin@gmail.com',
        //     'password' => bcrypt('1sampek8'),
        //     'level' => 'admin'
        // ]);
    }
}

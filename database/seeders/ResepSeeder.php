<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ResepSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {


    $this->call(ResepSeeder::class);
    $this->call(ObatSeeder::class);
    $this->call(PegawaiSeeder::class);
    $this->call(PembelianSeeder::class);
     $this->call(PembelianDetailSeeder::class);
     $this->call(KategoriSeeder::class);
    }
}

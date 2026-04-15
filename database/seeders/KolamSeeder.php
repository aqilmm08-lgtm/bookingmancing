<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kolam;

class KolamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Kolam::insert([
        [
            'nama' => 'Kolam A',
            'deskripsi' => 'Kolam santai cocok pemula',
            'harga' => 50000,
            'gambar' => 'kolam1.jpg'
        ],
        [
            'nama' => 'Kolam B',
            'deskripsi' => 'Kolam sedang',
            'harga' => 60000,
            'gambar' => 'kolam2.jpg'
        ],
        [
            'nama' => 'Kolam C',
            'deskripsi' => 'Kolam profesional',
            'harga' => 75000,
            'gambar' => 'kolam3.jpg'
        ],
    ]);
    }
}

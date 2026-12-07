<?php

namespace Database\Seeders;

use App\Models\Destinasi;
use Illuminate\Database\Seeder;

class DestinasiSeeder extends Seeder
{
    public function run(): void
    {
        $lokasi = ['Bali', 'Yogyakarta', 'Lombok', 'Bandung', 'Malang'];
        $jenis  = ['Pantai', 'Air Terjun', 'Candi', 'Bukit', 'Danau', 'Taman'];

        for ($i = 0; $i < 20; $i++) {
            Destinasi::create([
                'nama_destinasi' => fake()->randomElement($jenis) . ' ' . fake()->words(2, true),
                'lokasi'         => fake()->randomElement($lokasi),
                'deskripsi'      => fake()->paragraph(),
                'harga_tiket'    => fake()->numberBetween(10000, 150000),
                'gambar'         => null,
            ]);
        }
    }
}

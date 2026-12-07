<?php

namespace Database\Seeders;

use App\Models\Destinasi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'galenhbrt@gmail.com')->first() ?? new User();
        $admin->name              = 'Admin Pariwisata';
        $admin->email             = 'galenhbrt@gmail.com';
        $admin->password          = Hash::make(env('ADMIN_PASSWORD', 'admin12345'));
        $admin->level             = 'admin';
        $admin->email_verified_at = now();
        $admin->save();

        if (Destinasi::count() === 0) {
            Destinasi::create([
                'nama_destinasi' => 'Candi Borobudur',
                'lokasi'         => 'Magelang',
                'deskripsi'      => 'Candi Buddha terbesar di dunia peninggalan abad ke-9.',
                'harga_tiket'    => 50000,
                'kategori'       => 'Budaya',
            ]);
            Destinasi::create([
                'nama_destinasi' => 'Pantai Parangtritis',
                'lokasi'         => 'Bantul',
                'deskripsi'      => 'Pantai selatan dengan pemandangan matahari terbenam.',
                'harga_tiket'    => 10000,
                'kategori'       => 'Alam',
            ]);
            Destinasi::create([
                'nama_destinasi' => 'Taman Pintar',
                'lokasi'         => 'Yogyakarta',
                'deskripsi'      => 'Wahana edukasi sains interaktif untuk keluarga.',
                'harga_tiket'    => 25000,
                'kategori'       => 'Buatan',
            ]);
        }
    }
}
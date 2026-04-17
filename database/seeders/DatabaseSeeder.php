<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker; // Menggunakan Faker untuk data acak

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat 1 Akun Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
        ]);

        // 2. Buat Data Jurusan Dummy
        $jurusan1 = Jurusan::create(['nama_jurusan' => 'Teknik Informatika', 'akreditasi' => 'A']);
        $jurusan2 = Jurusan::create(['nama_jurusan' => 'Teknik Industri', 'akreditasi' => 'A']);
        $jurusan3 = Jurusan::create(['nama_jurusan' => 'Bisnis Digital', 'akreditasi' => 'A']);

        // 3. Buat Data Mahasiswa dan Matakuliah Dummy dengan Faker
        $faker = Faker::create('id_ID'); // Gunakan format nama Indonesia

        // Buat 15 Mahasiswa secara acak
        for ($i = 0; $i < 15; $i++) {
            Mahasiswa::create([
                'nim' => $faker->unique()->numerify('1010###'),
                'nama' => $faker->name,
                'id_jurusan' => $faker->randomElement([$jurusan1->id_jurusan, $jurusan2->id_jurusan, $jurusan3->id_jurusan])
            ]);
        }

        // Buat beberapa Matakuliah
        Matakuliah::create(['nama_matakuliah' => 'Pemrograman Web 2', 'sks' => 3, 'id_jurusan' => $jurusan1->id_jurusan]);
        Matakuliah::create(['nama_matakuliah' => 'Basis Data', 'sks' => 3, 'id_jurusan' => $jurusan2->id_jurusan]);
        Matakuliah::create(['nama_matakuliah' => 'Keamanan Jaringan', 'sks' => 2, 'id_jurusan' => $jurusan1->id_jurusan]);
        Matakuliah::create(['nama_matakuliah' => 'E-Commerce', 'sks' => 2, 'id_jurusan' => $jurusan3->id_jurusan]);
        Matakuliah::create(['nama_matakuliah' => 'Algoritma Pemrograman', 'sks' => 4, 'id_jurusan' => $jurusan1->id_jurusan]);
        Matakuliah::create(['nama_matakuliah' => 'Analisis Sistem', 'sks' => 3, 'id_jurusan' => $jurusan2->id_jurusan]);
    }
}
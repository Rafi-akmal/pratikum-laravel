<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::create([
            'nama' => 'Ali Nuranto',
            'nim' => '1001401',
            'jurusan' => 'TIK'
        ]);

        Mahasiswa::create([
            'nama' => 'Tiara',
            'nim' => '1011401',
            'jurusan' => 'Teknik Sipil'
        ]);

        Mahasiswa::create([
            'nama' => 'Adela',
            'nim' => '1101',
            'jurusan' => 'SI'
        ]);

        Mahasiswa::create([
            'nama' => 'Betha',
            'nim' => '1201',
            'jurusan' => 'IF'
        ]);
    }
}
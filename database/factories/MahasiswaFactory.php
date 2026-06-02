<?php

namespace Database\Factories;

use App\Models\Mahasiswa;
use Illuminate\Database\Eloquent\Factories\Factory;

class MahasiswaFactory extends Factory
{
    public function definition()
    {
        return [
            'nama' => $this->faker->name(),
            'nim' => $this->faker->unique()->numerify('########'),
            'jurusan' => $this->faker->randomElement(['Teknik Informatika', 'Sistem Informasi', 'Ilmu Komputer']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}

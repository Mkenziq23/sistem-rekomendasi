<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Perusahaan;
use Faker\Factory as Faker;

class PerusahaanSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        $posisi = ['Backend Developer', 'Frontend Developer', 'Fullstack Developer', 'Data Engineer', 'DevOps Engineer'];
        $skills = [
            'PHP', 'Laravel', 'MySQL', 'JavaScript', 'React', 'Node.js',
            'Python', 'Django', 'PostgreSQL', 'HTML', 'CSS', 'CodeIgniter'
        ];

        $pendidikan = ['D3', 'S1', 'S2'];
        $lokasi = ['Jakarta', 'Bandung', 'Surabaya', 'Medan', 'Yogyakarta'];

        for ($i = 0; $i < 5; $i++) {
            $requiredSkills = $faker->randomElements($skills, rand(2, 4));
            Perusahaan::create([
                'posisi' => $faker->randomElement($posisi),
                'keahlian_dibutuhkan' => implode(', ', $requiredSkills),
                'pengalaman_minimal' => rand(1, 5),
                'pendidikan_terakhir' => $faker->randomElement($pendidikan),
                'lokasi_kerja' => $faker->randomElement($lokasi),
            ]);
        }
    }
}

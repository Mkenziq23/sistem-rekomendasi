<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kandidat;
use Faker\Factory as Faker;

class KandidatSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        $skills =  $skills = [
            'HTML',
            'CSS',
            'JavaScript',
            'PHP',
            'Laravel',
            'Node.js',
            'Python',
            'Django',
            'React',
            'Vue.js',
            'Angular',
            'MySQL',
            'MongoDB',
            'Flutter',
            'Kotlin',
            'Docker',
            'AWS',
            'Git',
            'Figma',
            'REST API',
            'Scrum',
        ];

        $pendidikan = ['SMA/SMK', 'D3', 'S1', 'S2'];
        $lokasi = [
                    'Jakarta', 'Bandung', 'Surabaya', 'Medan', 'Yogyakarta', 'Makassar', 'Denpasar',
                    'Palembang', 'Semarang', 'Balikpapan', 'Pekanbaru', 'Manado', 'Padang',
                    'Malang', 'Banjarmasin', 'Pontianak', 'Batam', 'Samarinda', 'Kupang', 'Jayapura',
                    'Cirebon', 'Tasikmalaya', 'Mataram', 'Kendari', 'Ambon', 'Jambi', 'Ternate',
                    'Palu', 'Sukabumi', 'Banda Aceh', 'Tangerang', 'Depok', 'Bekasi', 'Bogor',
                    'Serang', 'Cilegon', 'Solo', 'Magelang', 'Blitar', 'Probolinggo', 'Cianjur'
                ];
        for ($i = 0; $i < 50; $i++) {
            $kandidatSkills = $faker->randomElements($skills, rand(2, 4));

            Kandidat::create([
                'nama' => $faker->name,
                'keahlian' => json_encode($kandidatSkills), // <== perbaikan di sini
                'pendidikan' => $faker->randomElement($pendidikan),
                'pengalaman' => rand(0, 7),
                'lokasi' => $faker->randomElement($lokasi),
            ]);
        }
    }
}

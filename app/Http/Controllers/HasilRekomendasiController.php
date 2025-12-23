<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kandidat;
use App\Models\Rekomendasi;

class HasilRekomendasiController extends Controller
{
    public function index()
    {
        $rekomendasiLowongan = Rekomendasi::latest()->first();
        $kandidats = Kandidat::all();

        // Hitung DF (document frequency)
        $skillDocumentCount = [];
        $totalDocuments = count($kandidats);

        foreach ($kandidats as $kandidat) {
            $skills = is_array($kandidat->keahlian) 
                ? $kandidat->keahlian 
                : json_decode($kandidat->keahlian, true);

            if (is_array($skills)) {
                $uniqueSkills = array_unique(array_map(fn($s) => strtolower(trim($s)), $skills));
                foreach ($uniqueSkills as $skill) {
                    $skillDocumentCount[$skill] = ($skillDocumentCount[$skill] ?? 0) + 1;
                }
            }
        }

        // Hitung IDF log(N/df)
        $idf = [];
        foreach ($skillDocumentCount as $skill => $df) {
            $idf[$skill] = log($totalDocuments / $df);
        }

        // Skill lowongan
        $rekomendasiSkills = is_array($rekomendasiLowongan->keahlian_dibutuhkan)
            ? $rekomendasiLowongan->keahlian_dibutuhkan
            : json_decode($rekomendasiLowongan->keahlian_dibutuhkan, true);
        $rekomendasiSkills = array_map(fn($s) => strtolower(trim($s)), $rekomendasiSkills ?? []);

        // Vektor lowongan
        $rekomendasiVector = [];
        foreach ($rekomendasiSkills as $skill) {
            $rekomendasiVector[$skill] = $idf[$skill] ?? 0;
        }

        // Proses kandidat
        $hasil = $kandidats->map(function ($kandidat) use ($rekomendasiLowongan, $idf, $rekomendasiVector, $rekomendasiSkills) {
            $kandidatSkills = is_array($kandidat->keahlian) 
                ? $kandidat->keahlian 
                : json_decode($kandidat->keahlian, true);
            $kandidatSkillsLower = array_map(fn($s) => strtolower(trim($s)), $kandidatSkills ?? []);

            $kandidatVector = [];
            $tfidfDetail = [];

            foreach ($kandidatSkillsLower as $skill) {
                if (in_array($skill, $rekomendasiSkills)) {
                    $tfidf = $idf[$skill] ?? 0;
                    $kandidatVector[$skill] = $tfidf;
                    $tfidfDetail[$skill] = round($tfidf, 3);
                }
            }

            // Hitung dot product dan magnitude
            $dotProduct = 0;
            $kandidatMagnitude = 0;
            $rekomendasiMagnitude = 0;
            $allSkills = array_unique(array_merge(array_keys($kandidatVector), array_keys($rekomendasiVector)));

            foreach ($allSkills as $skill) {
                $kVal = $kandidatVector[$skill] ?? 0;
                $pVal = $rekomendasiVector[$skill] ?? 0;

                $dotProduct += $kVal * $pVal;
                $kandidatMagnitude += $kVal ** 2;
                $rekomendasiMagnitude += $pVal ** 2;
            }

            $cosineSimilarity = 0;
            if ($kandidatMagnitude > 0 && $rekomendasiMagnitude > 0) {
                $cosineSimilarity = $dotProduct / (sqrt($kandidatMagnitude) * sqrt($rekomendasiMagnitude));
            }

            // Skor dasar + bonus
            $skor = $cosineSimilarity * 10;
            if (strtolower(trim($kandidat->pendidikan)) == strtolower(trim($rekomendasiLowongan->pendidikan_terakhir))) {
                $skor += 2;
            }
            if ((int)$kandidat->pengalaman >= (int)$rekomendasiLowongan->pengalaman_minimal) {
                $skor += 1;
            }
            if (strtolower(trim($kandidat->lokasi)) == strtolower(trim($rekomendasiLowongan->lokasi_kerja))) {
                $skor += 1;
            }

            return (object) [
                'nama' => $kandidat->nama,
                'keahlian' => $kandidatSkills,
                'pendidikan' => $kandidat->pendidikan,
                'pengalaman' => $kandidat->pengalaman,
                'lokasi' => $kandidat->lokasi,
                'score' => number_format($skor, 3, '.', ''), // tampilkan 10.137 persis
                'cosine_similarity' => number_format($cosineSimilarity, 3, '.', ''),
                'tfidf_detail' => $tfidfDetail
            ];
        })
        ->sort(function ($a, $b) {
            // Urutkan: skor desc → pengalaman desc → nama asc
            if ($a->score != $b->score) {
                return $b->score <=> $a->score;
            }
            if ($a->pengalaman != $b->pengalaman) {
                return $b->pengalaman <=> $a->pengalaman;
            }
            return strcmp($a->nama, $b->nama);
        })
        ->values();

        return view('rekomendasi.hasil', [
            'kandidat' => $hasil,
            'posisi' => $rekomendasiLowongan->posisi,
        ]);
    }
}

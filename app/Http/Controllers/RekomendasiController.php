<?php

namespace App\Http\Controllers;

use App\Models\Rekomendasi;
use App\Models\Kandidat;
use Illuminate\Http\Request;
use League\Csv\Reader;


class RekomendasiController extends Controller
{
    public function index()
    {
        $rekomendasiLowongan = Rekomendasi::latest()->first();

        if (! $rekomendasiLowongan) {
            $posisi  = '-';
            $kandidat = collect();
            return view('rekomendasi.index', compact('kandidat', 'posisi'));
        }

        $kandidats = Kandidat::all();
        $skillDocumentCount = [];
        $totalDocuments = max(1, $kandidats->count());

        // Hitung DF untuk setiap skill
        foreach ($kandidats as $k) {
            $skills = is_array($k->keahlian) ? $k->keahlian : json_decode($k->keahlian, true);
            if (!is_array($skills)) continue;

            $uniqueSkills = array_unique(array_map('strtolower', array_filter($skills, fn($s) => trim((string)$s) !== '')));
            foreach ($uniqueSkills as $skill) {
                $skillDocumentCount[$skill] = ($skillDocumentCount[$skill] ?? 0) + 1;
            }
        }

        // Hitung IDF (tanpa +1 biar konsisten dengan rumus Anda)
        $idf = [];
        foreach ($skillDocumentCount as $skill => $df) {
            $idf[$skill] = log($totalDocuments / $df); // pakai ln
        }

        // Ambil skill dari lowongan
        $rekomendasiSkills = is_array($rekomendasiLowongan->keahlian_dibutuhkan)
            ? $rekomendasiLowongan->keahlian_dibutuhkan
            : json_decode($rekomendasiLowongan->keahlian_dibutuhkan, true);
        $rekomendasiSkills = array_map('strtolower', $rekomendasiSkills ?? []);

        // Buat vektor lowongan
        $rekomendasiVector = [];
        foreach ($rekomendasiSkills as $skill) {
            $rekomendasiVector[$skill] = $idf[$skill] ?? 0;
        }

        // Proses setiap kandidat
        $hasil = $kandidats->map(function ($kandidat) use ($idf, $rekomendasiVector, $rekomendasiLowongan, $rekomendasiSkills) {
            $kandidatSkills = is_array($kandidat->keahlian) ? $kandidat->keahlian : json_decode($kandidat->keahlian, true);
            $kandidatSkillsLower = array_map('strtolower', $kandidatSkills ?? []);

            $kandidatVector = [];
            $tfidfDetail = [];

            // hanya hitung TF-IDF utk skill yang match dengan lowongan
            foreach ($kandidatSkillsLower as $skill) {
                if (in_array($skill, $rekomendasiSkills)) {
                    $tfidf = $idf[$skill] ?? 0;
                    $kandidatVector[$skill] = $tfidf;
                    $tfidfDetail[$skill] = round($tfidf, 3);
                }
            }

            $allSkills = array_unique(array_merge(array_keys($kandidatVector), array_keys($rekomendasiVector)));

            $dotProduct = 0; $kMagnitude = 0; $rMagnitude = 0;
            foreach ($allSkills as $skill) {
                $kVal = $kandidatVector[$skill] ?? 0;
                $rVal = $rekomendasiVector[$skill] ?? 0;

                $dotProduct += $kVal * $rVal;
                $kMagnitude += $kVal * $kVal;
                $rMagnitude += $rVal * $rVal;
            }

            $cosine = 0;
            if ($kMagnitude > 0 && $rMagnitude > 0) {
                $cosine = $dotProduct / (sqrt($kMagnitude) * sqrt($rMagnitude));
            }

            // Skor dasar + bonus
            $skor = $cosine * 10;
            if (strtolower($kandidat->pendidikan) == strtolower($rekomendasiLowongan->pendidikan_terakhir)) $skor += 2;
            if ((int)$kandidat->pengalaman >= (int)$rekomendasiLowongan->pengalaman_minimal) $skor += 1;
            if (strtolower($kandidat->lokasi) == strtolower($rekomendasiLowongan->lokasi_kerja)) $skor += 1;

            return (object) [
                'nama' => $kandidat->nama,
                'keahlian' => $kandidatSkills,
                'pendidikan' => $kandidat->pendidikan,
                'pengalaman' => $kandidat->pengalaman,
                'lokasi' => $kandidat->lokasi,
                'score' => round($skor, 3),
                'cosine_similarity' => round($cosine, 3),
                'dot_product' => round($dotProduct, 3),
                'magnitude_kandidat' => round(sqrt($kMagnitude), 3),
                'magnitude_lowongan' => round(sqrt($rMagnitude), 3),
                'tfidf_detail' => $tfidfDetail, // hanya skill yang cocok
            ];
        })
        ->sortByDesc('score')
        ->values();

        $posisi = $rekomendasiLowongan->posisi;

        return view('rekomendasi.index', [
            'kandidat' => $hasil,
            'posisi' => $posisi,
        ]);
    }

    public function create()
    {
        return view('perusahaan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'posisi' => 'required|string',
            'keahlian_dibutuhkan' => 'required|array',
            'pendidikan_terakhir' => 'required|string',
            'pengalaman_minimal' => 'required|integer',
            'lokasi_kerja' => 'required|string',
        ]);

        Rekomendasi::create($request->all());

        return redirect()->route('rekomendasi.index');
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv' => 'required|file|mimes:csv,txt',
        ]);

        $file = $request->file('csv');
        $csv = Reader::createFromPath($file->getPathname(), 'r');
        $csv->setHeaderOffset(0);

        foreach ($csv as $record) {
            Rekomendasi::create([
                'posisi' => $record['Posisi'],
                'keahlian_dibutuhkan' => array_map('trim', explode(',', $record['Keahlian Dibutuhkan'])),
                'pendidikan_terakhir' => $record['Pendidikan Terakhir'],
                'pengalaman_minimal' => (int) $record['Pengalaman Minimal'],
                'lokasi_kerja' => $record['Lokasi Kerja'],
            ]);
        }

        return redirect()->route('import.page')->with('success', 'Data rekomendasi berhasil diimpor.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Kandidat;
use Illuminate\Http\Request;
use League\Csv\Reader;
use League\Csv\Exception;

class KandidatController extends Controller
{
    public function index()
    {
        $kandidats = Kandidat::all();
        return view('kandidat.index', compact('kandidats'));
    }

    public function create()
    {
        return view('kandidat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'keahlian' => 'required|array',
            'pendidikan' => 'required|string|max:100',
            'pengalaman' => 'required|integer|min:0',
            'lokasi' => 'required|string|max:100',
        ]);

        $validated['keahlian'] = json_encode($validated['keahlian']);

        Kandidat::create($validated);

        return redirect()->route('kandidat.index')->with('success', 'Kandidat berhasil ditambahkan.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv' => 'required|file|mimes:csv,txt',
        ]);

        try {
            $file = $request->file('csv');
            $csv = Reader::createFromPath($file->getPathname(), 'r');
            $csv->setHeaderOffset(0);
            $records = $csv->getRecords();

            foreach ($records as $record) {
                if (!isset($record['nama'], $record['keahlian'], $record['pendidikan_terakhir'], $record['pengalaman_kerja'], $record['lokasi_domisili'])) {
                    continue;
                }

                // Bersihkan nama
                $nama = trim($record['nama']);

                // Skip jika nama sudah ada di database
                if (Kandidat::where('nama', $nama)->exists()) {
                    continue;
                }

                // Konversi keahlian
                $keahlian = $record['keahlian'];
                if (is_string($keahlian)) {
                    $keahlian = trim($keahlian, "[]");
                    $keahlian = array_map('trim', explode(',', str_replace("'", "", $keahlian)));
                    $keahlian = array_unique($keahlian);
                }

                // Ambil angka dari pengalaman
                preg_match('/\d+/', $record['pengalaman_kerja'], $match);
                $pengalaman = isset($match[0]) ? (int) $match[0] : 0;

                Kandidat::create([
                    'nama' => $nama,
                    'keahlian' => json_encode($keahlian),
                    'pendidikan' => trim($record['pendidikan_terakhir']),
                    'pengalaman' => $pengalaman,
                    'lokasi' => trim($record['lokasi_domisili']),
                ]);
            }

            return redirect()->route('import.page')->with('success', 'Data kandidat berhasil diimpor.');
        } catch (Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat mengimpor data: ' . $e->getMessage());
        }
    }
}

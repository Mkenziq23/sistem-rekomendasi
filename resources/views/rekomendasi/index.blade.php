@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="card shadow border-0">
            <div class="card-body">
                <h4 class="mb-4 text-primary d-flex align-items-center">
                    <i class="bi bi-stars me-2 fs-4"></i>
                    <span>Rekomendasi Kandidat untuk Posisi:</span>
                    <span class="ms-2 text-dark fw-semibold">{{ $posisi }}</span>
                </h4>

                @if ($kandidat->isEmpty())
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                        <div>Belum ada kandidat yang sesuai dengan kriteria.</div>
                    </div>
                @else
                    <div class="table-responsive" style="max-height: 80vh; overflow-y: auto;">
                        <table class="table table-bordered table-hover table-sm align-middle shadow-sm">
                            <thead class="table-primary text-center sticky-top">
                                <tr>
                                    <th style="width:50px">No</th>
                                    <th style="min-width:150px">Nama</th>
                                    <th style="min-width:220px">Skill</th>
                                    <th style="min-width:200px">Pendidikan</th>
                                    <th style="width:120px">Pengalaman</th>
                                    <th style="min-width:150px">Lokasi</th>
                                    <th style="width:100px">Skor</th>
                                    <th style="min-width:250px">TF-IDF (Skill Cocok)</th>
                                    <th style="width:120px">Cosine Sim</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($kandidat as $k)
                                    <tr>
                                        <td class="text-center fw-semibold">{{ $loop->iteration }}</td>
                                        <td class="fw-semibold text-nowrap">{{ $k->nama }}</td>
                                        <td style="white-space: normal;">
                                            @if (is_array($k->keahlian))
                                                <div class="d-flex flex-wrap gap-1">
                                                    @foreach ($k->keahlian as $skill)
                                                        <span class="badge bg-secondary">{{ $skill }}</span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td style="white-space: normal;">{{ $k->pendidikan }}</td>
                                        <td class="text-center">{{ $k->pengalaman }} <small>tahun</small></td>
                                        <td style="white-space: normal;">{{ $k->lokasi }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-success fs-6">
                                                {{ number_format($k->score, 3) }}
                                            </span>
                                        </td>
                                        <td style="white-space: normal;">
                                            @if (!empty($k->tfidf_detail))
                                                <div class="row row-cols-1 row-cols-sm-2 g-1">
                                                    @foreach ($k->tfidf_detail as $skill => $tfidf)
                                                        <div class="col small">
                                                            <span class="fw-bold text-dark">{{ ucfirst($skill) }}</span>:
                                                            <span class="text-success">{{ number_format($tfidf, 3) }}</span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ number_format($k->cosine_similarity, 3) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

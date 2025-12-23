@extends('layouts.app')

@section('content')
    <div class="card p-4 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-primary mb-0">
                <i class="bi bi-people-fill me-1"></i>Data Kandidat
            </h4>
            <a href="{{ route('kandidat.create') }}" class="btn btn-sm btn-success">
                <i class="bi bi-plus-circle me-1"></i>Tambah Kandidat
            </a>
        </div>

        @if ($kandidats->isEmpty())
            <div class="alert alert-info">
                <i class="bi bi-info-circle-fill me-1"></i>Tidak ada data kandidat.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Keahlian</th>
                            <th>Pendidikan</th>
                            <th>Pengalaman</th>
                            <th>Lokasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kandidats as $index => $k)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ $k->nama }}</td>
                                <td>
                                    @php
                                        $keahlianArray = is_array($k->keahlian)
                                            ? $k->keahlian
                                            : json_decode($k->keahlian, true);
                                    @endphp

                                    @if (is_array($keahlianArray))
                                        @foreach ($keahlianArray as $skill)
                                            <span class="badge bg-secondary me-1">{{ $skill }}</span>
                                        @endforeach
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $k->pendidikan }}</td>
                                <td class="text-center">{{ $k->pengalaman }} thn</td>
                                <td>{{ $k->lokasi }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

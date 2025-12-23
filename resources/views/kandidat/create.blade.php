@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="card shadow-sm p-4">
            <h4 class="mb-4">Tambah Data Kandidat</h4>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Oops!</strong> Ada kesalahan dalam input Anda:
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('kandidat.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" value="{{ old('nama') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keahlian</label>
                    <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                        <div class="row">
                            @php
                                $skills = [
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
                            @endphp
                            @foreach ($skills as $skill)
                                <div class="col-sm-6 col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="keahlian[]"
                                            value="{{ $skill }}" id="skill_{{ $loop->index }}">
                                        <label class="form-check-label"
                                            for="skill_{{ $loop->index }}">{{ $skill }}</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <small class="text-muted">Pilih satu atau lebih keahlian.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pendidikan Terakhir</label>
                    <input type="text" class="form-control" name="pendidikan" value="{{ old('pendidikan') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pengalaman Kerja (tahun)</label>
                    <input type="number" class="form-control" name="pengalaman" min="0"
                        value="{{ old('pengalaman') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi Domisili</label>
                    <input type="text" class="form-control" name="lokasi" value="{{ old('lokasi') }}" required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-success">Simpan Kandidat</button>
                </div>
            </form>
        </div>
    </div>
@endsection

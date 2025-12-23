@extends('layouts.app')

@section('content')
    <div class="card p-4 shadow-sm">
        <h4 class="mb-4 text-primary">
            <i class="bi bi-upload me-2"></i>Import Data CSV
        </h4>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="mb-5">
            <h5 class="mb-3 text-dark">
                <i class="bi bi-person-lines-fill me-1 text-secondary"></i>Import Data Kandidat
            </h5>
            <form action="{{ route('kandidat.import') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                @csrf
                <div class="col-md-8">
                    <input type="file" name="csv" id="kandidat_csv" class="form-control" accept=".csv" required>
                </div>
                <div class="col-md-4 d-grid">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-file-earmark-arrow-up me-1"></i>Upload Kandidat
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

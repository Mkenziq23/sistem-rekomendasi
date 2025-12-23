<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Sistem Rekomendasi Kandidat IT</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Custom Styles -->
    <style>
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(90deg, #0d6efd, #0dcaf0);
        }

        .navbar-brand {
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .nav-link {
            position: relative;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: #fff3cd;
        }

        .nav-link::after {
            content: "";
            display: block;
            width: 0%;
            height: 2px;
            background: #fff3cd;
            transition: width 0.3s;
            position: absolute;
            bottom: 0;
            left: 0;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* Card */
        .card {
            border-radius: 1rem;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        /* Buttons */
        .btn {
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        /* Footer */
        footer {
            margin-top: 80px;
            padding: 20px 0;
            background: #0d6efd;
            color: white;
            font-size: 0.9rem;
        }

        footer a {
            color: #ffc107;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        .nav-link.active,
        .nav-link.active:hover {
            color: #fff3cd !important;
        }

        .nav-link.active::after {
            width: 100%;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="bi bi-stars me-2"></i>Rekomendasi Kandidat IT
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto fw-semibold">
                    <li class="nav-item">
                        <a href="{{ route('perusahaan.create') }}"
                            class="nav-link {{ Request::routeIs('perusahaan.create') ? 'active' : '' }}">
                            Input Kriteria
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('kandidat.index') }}"
                            class="nav-link {{ Request::routeIs('kandidat.index') ? 'active' : '' }}">
                            Data Kandidat
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('import.page') }}"
                            class="nav-link {{ Request::routeIs('import.page') ? 'active' : '' }}">
                            Import Data
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('rekomendasi.index') }}"
                            class="nav-link {{ Request::routeIs('rekomendasi.index') ? 'active' : '' }}">
                            Rekomendasi
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-5">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container text-center">
            <p class="mb-1 fw-semibold">Sistem Rekomendasi Kandidat IT</p>
            <p class="mb-2">Membantu perusahaan menemukan kandidat terbaik dengan teknologi terbaru.</p>
            <small>&copy; {{ date('Y') }} Dibuat oleh Abrorul
                Hasan Hakiki.</small>
        </div>
    </footer>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

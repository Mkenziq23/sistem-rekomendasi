@extends('layouts.app')

@section('content')
    <div class="card p-4 shadow-sm">
        <h4 class="mb-4 text-primary"><i class="bi bi-building-gear me-2"></i>Input Kriteria Perusahaan</h4>
        <form method="POST" action="{{ route('perusahaan.store') }}">
            @csrf

            <!-- Posisi -->
            <div class="mb-3">
                <label for="posisi" class="form-label">Posisi yang Dibutuhkan</label>
                <input type="text" id="posisi" name="posisi" class="form-control"
                    placeholder="Contoh: Backend Developer" required>
            </div>

            <!-- Keahlian Dibutuhkan -->
            <div class="mb-3">
                <label class="form-label">Keahlian Dibutuhkan</label>

                <!-- Search box -->
                <input type="text" id="skillSearch" class="form-control mb-3" placeholder="Cari keahlian...">

                <div class="border rounded p-3 bg-light" style="max-height: 300px; overflow-y: auto;">
                    <div class="row" id="skillList">
                        @php
                            $skills = [
                                // Frontend
                                'HTML',
                                'CSS',
                                'SASS',
                                'LESS',
                                'JavaScript',
                                'TypeScript',
                                'React',
                                'Vue.js',
                                'Angular',
                                'Svelte',
                                'Bootstrap',
                                'Tailwind CSS',
                                'Material UI',
                                'Chakra UI',
                                'jQuery',

                                // Backend
                                'PHP',
                                'Laravel',
                                'CodeIgniter',
                                'Symfony',
                                'Node.js',
                                'Express.js',
                                'NestJS',
                                'Python',
                                'Django',
                                'Flask',
                                'FastAPI',
                                'Ruby on Rails',
                                'Java',
                                'Spring Boot',
                                'Kotlin',
                                'Scala',
                                'C#',
                                '.NET Core',
                                'Go',
                                'Rust',

                                // Mobile
                                'Flutter',
                                'Dart',
                                'React Native',
                                'Swift',
                                'Objective-C',
                                'Java (Android)',
                                'Kotlin (Android)',

                                // Database
                                'MySQL',
                                'PostgreSQL',
                                'MariaDB',
                                'MongoDB',
                                'SQLite',
                                'Redis',
                                'Elasticsearch',
                                'Cassandra',
                                'Oracle DB',

                                // DevOps & Cloud
                                'Docker',
                                'Kubernetes',
                                'AWS',
                                'Azure',
                                'Google Cloud Platform',
                                'CI/CD',
                                'Jenkins',
                                'GitLab CI',
                                'Ansible',
                                'Terraform',
                                'Vagrant',

                                // Data Science & AI
                                'SQL',
                                'Pandas',
                                'NumPy',
                                'Matplotlib',
                                'Seaborn',
                                'Scikit-Learn',
                                'TensorFlow',
                                'PyTorch',
                                'Keras',
                                'NLTK',
                                'OpenCV',
                                'Hadoop',
                                'Spark',
                                'Power BI',
                                'Tableau',
                                'QlikView',

                                // Cybersecurity
                                'Ethical Hacking',
                                'Penetration Testing',
                                'Cybersecurity',
                                'OWASP',
                                'Network Security',
                                'Cryptography',

                                // Tools & Version Control
                                'Git',
                                'GitHub',
                                'GitLab',
                                'Bitbucket',
                                'Jira',
                                'Trello',
                                'Confluence',
                                'Figma',
                                'Adobe XD',
                                'Canva',

                                // API & Testing
                                'REST APIs',
                                'GraphQL',
                                'Postman',
                                'Swagger',
                                'Agile Methodology',
                                'Scrum',
                                'Kanban',
                                'TDD',
                                'Unit Testing',
                                'Integration Testing',
                                'System Design',
                                'Microservices Architecture',

                                // Lainnya
                                'Blockchain',
                                'Solidity',
                                'Web3.js',
                                'SEO',
                                'Content Writing',
                                'UI/UX Design',
                            ];
                        @endphp

                        @foreach ($skills as $skill)
                            <div class="col-md-4 col-sm-6 skill-item">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="keahlian_dibutuhkan[]"
                                        value="{{ $skill }}" id="skill_{{ $loop->index }}">
                                    <label class="form-check-label"
                                        for="skill_{{ $loop->index }}">{{ $skill }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <small class="text-muted">Pilih satu atau lebih keahlian yang relevan.</small>
            </div>

            <!-- Pendidikan Terakhir -->
            <div class="mb-3">
                <label for="pendidikan" class="form-label">Pendidikan Terakhir</label>
                <input type="text" id="pendidikan" name="pendidikan_terakhir" class="form-control"
                    placeholder="Contoh: S1 Teknik Informatika" required>
            </div>

            <!-- Pengalaman Minimal -->
            <div class="mb-3">
                <label for="pengalaman" class="form-label">Pengalaman Minimal (tahun)</label>
                <input type="number" id="pengalaman" name="pengalaman_minimal" class="form-control" min="0"
                    placeholder="Contoh: 2" required>
            </div>

            <!-- Lokasi Kerja -->
            <div class="mb-4">
                <label for="lokasi" class="form-label">Lokasi Kerja</label>
                <input type="text" id="lokasi" name="lokasi_kerja" class="form-control"
                    placeholder="Contoh: Jakarta, Bandung, Remote" required>
            </div>

            <!-- Tombol Simpan -->
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Kriteria
                </button>
            </div>
        </form>
    </div>

    <!-- Script pencarian -->
    <script>
        document.getElementById('skillSearch').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let items = document.querySelectorAll('.skill-item');

            items.forEach(function(item) {
                let text = item.textContent.toLowerCase();
                if (text.includes(filter)) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    </script>
@endsection

@extends('layouts.emateri', ['title' => 'Dashboard'])

@section('content')
{{-- Header Sambutan + Streak + Notifikasi + Dosen Pengajar --}}
<div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 mb-4">
    <div>
        <div class="text-muted small">Selamat datang kembali,</div>
        <h3 class="fw-bold mb-0 text-dark">{{ auth()->user()->name }}! 👋</h3>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2 gap-md-3">
        <div class="pill-top d-flex align-items-center gap-2 fw-semibold small">
            <span>🔥</span>
            <span>5 Hari Beruntun</span>
        </div>

        <div class="pill-top position-relative d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
            <i class="bi bi-bell text-secondary fs-5"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">1</span>
        </div>

        <div class="pill-top d-flex align-items-center gap-2">
            <img src="https://ui-avatars.com/api/?name=Ahmad+Zaki&background=3b66f5&color=fff&rounded=true" alt="Dosen" width="34" height="34">
            <div class="lh-sm">
                <div class="text-muted" style="font-size: 0.72rem;">Dosen Pengajar:</div>
                <div class="fw-bold small text-dark">Ahmad Zaki, M.Kom</div>
            </div>
            <span class="badge bg-primary bg-opacity-10 text-primary rounded-circle p-2 ms-1">
                <i class="bi bi-mortarboard-fill"></i>
            </span>
        </div>
    </div>
</div>

{{-- 4 Kartu Statistik Pastel Gradasi --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-glass stat-card-blue p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-secondary small fw-medium">Total Mata Pelajaran</div>
                    <div class="fs-2 fw-bold text-primary my-1">{{ $totalMapel }}</div>
                    <div class="text-muted" style="font-size: 0.78rem;">1 Baru ditambahkan minggu ini</div>
                </div>
                <div class="stat-icon-box" style="background: #5b8def;">
                    <i class="bi bi-book-half"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-glass stat-card-teal p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-secondary small fw-medium">Total Dokumen Materi</div>
                    <div class="fs-2 fw-bold text-success my-1">{{ $totalMateri }}</div>
                    <div class="text-muted" style="font-size: 0.78rem;">PDF, Modul & Bahan Ajar</div>
                </div>
                <div class="stat-icon-box" style="background: #22b89b;">
                    <i class="bi bi-file-earmark-text-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-glass stat-card-amber p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-secondary small fw-medium">Kategori Materi</div>
                    <div class="fs-2 fw-bold text-warning my-1">{{ $totalKategori }}</div>
                    <div class="text-muted" style="font-size: 0.78rem;">Teori, Praktikum, Tugas</div>
                </div>
                <div class="stat-icon-box" style="background: #f59e0b;">
                    <i class="bi bi-diagram-3-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-glass stat-card-purple p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-secondary small fw-medium">Progress Belajar</div>
                    <div class="fw-bold text-dark fs-6 mt-1">Tugas Selesai</div>
                </div>
                <div class="rounded-circle border border-4 border-primary d-flex align-items-center justify-content-center fw-bold text-primary bg-white"
                     style="width: 48px; height: 48px; font-size: 0.8rem;">
                    75%
                </div>
            </div>
            <div class="progress my-2" style="height: 6px; border-radius: 10px;">
                <div class="progress-bar" style="width: 75%; background: linear-gradient(90deg, #4b74f6, #9b51e0);"></div>
            </div>
            <div class="text-muted" style="font-size: 0.78rem;">
                Poin Belajar: <strong class="text-dark">1,250 XP</strong> 🏆
            </div>
        </div>
    </div>
</div>

{{-- Bagian Tengah: Grafik Statistik + Materi Terbaru Diunggah --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-lg-7">
        <div class="card-glass p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Statistik Belajar per Mata Pelajaran</h6>
                <a href="{{ route('materi.pdf') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Laporan PDF
                </a>
            </div>
            <div style="height: 250px;">
                <canvas id="statistikChart"></canvas>
            </div>
            <div class="text-center text-muted small mt-2">
                <span class="badge bg-primary me-1">&nbsp;</span> Aktivitas Belajar Terbanyak
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card-glass p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Materi Terbaru Diunggah</h6>
                <a href="{{ route('materi.create') }}" class="btn btn-sm btn-primary rounded-pill px-3">+ Upload</a>
            </div>

            @forelse ($materiTerbaru as $idx => $materi)
                @php
                    $badgeStyles = [
                        ['bg' => '#ef4444', 'icon' => 'bi-filetype-pdf', 'pillBg' => '#3b82f6', 'progress' => 80],
                        ['bg' => '#8b5cf6', 'icon' => 'bi-file-earmark-code-fill', 'pillBg' => '#8b5cf6', 'progress' => 65],
                        ['bg' => '#f59e0b', 'icon' => 'bi-journal-check', 'pillBg' => '#f59e0b', 'progress' => 90],
                    ];
                    $st = $badgeStyles[$idx % 3];
                @endphp
                <div class="border rounded-4 p-3 mb-2 bg-white shadow-sm">
                    <div class="d-flex align-items-start justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 text-white d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width: 40px; height: 40px; background: {{ $st['bg'] }};">
                                <i class="bi {{ $st['icon'] }} fs-5"></i>
                            </div>
                            <div>
                                <a href="{{ asset('storage/' . $materi->file_materi) }}" target="_blank"
                                   class="fw-bold text-dark text-decoration-none d-block small">
                                    {{ $materi->judul }}
                                </a>
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    {{ $materi->mataPelajaran->nama_mapel }} • {{ $materi->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                        <span class="badge rounded-pill text-white" style="background: {{ $st['pillBg'] }}; font-size: 0.7rem;">
                            {{ $materi->kategori->nama_kategori }}
                        </span>
                    </div>
                    <div class="d-flex align-items-center gap-2 mt-2">
                        <div class="progress flex-grow-1" style="height: 5px;">
                            <div class="progress-bar" style="width: {{ $st['progress'] }}%; background: {{ $st['pillBg'] }};"></div>
                        </div>
                        <span class="text-muted" style="font-size: 0.72rem;">{{ $st['progress'] }}% Selesai</span>
                    </div>
                </div>
            @empty
                <div class="border rounded-4 p-4 text-center text-muted small">
                    Belum ada materi diunggah. Klik <strong>+ Upload</strong> untuk menambahkan file materi pertama.
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Bagian Bawah: 3 Kolom (Aktivitas Belajar, Ruang Diskusi, Papan Peringkat) --}}
<div class="row g-3">
    <div class="col-12 col-lg-4">
        <div class="card-glass p-4 h-100">
            <h6 class="fw-bold mb-3">Aktivitas Belajar Hari Ini</h6>
            <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-light mb-2">
                <span class="small fw-medium"><i class="bi bi-check-circle-fill text-primary me-2"></i>Bahasa Pemrograman</span>
                <span class="badge bg-primary-subtle text-primary">Selesai</span>
            </div>
            <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-light">
                <span class="small fw-medium"><i class="bi bi-check-circle-fill text-success me-2"></i>Basis Data & Laravel</span>
                <span class="badge bg-success-subtle text-success">Aktif</span>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card-glass p-4 h-100">
            <h6 class="fw-bold mb-3">Ruang Diskusi & Tanya Jawab</h6>
            <div id="chatBox" class="mb-2" style="max-height: 95px; overflow-y: auto;">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge rounded-circle bg-primary p-2"><i class="bi bi-person-fill"></i></span>
                    <div class="bg-light rounded-pill px-3 py-1 small flex-grow-1">
                        Izin bertanya Pak, untuk upload laporan PDF formatnya bebas?
                    </div>
                </div>
            </div>
            <div class="input-group input-group-sm">
                <input type="text" id="chatInput" class="form-control rounded-start-pill" placeholder="Tulis pertanyaan diskusi...">
                <button type="button" onclick="kirimDiskusi()" class="btn btn-primary rounded-end-pill px-3">Kirim</button>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card-glass p-4 h-100">
            <h6 class="fw-bold mb-3">Papan Peringkat / Leaderboard</h6>
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-warning text-dark rounded-pill">1</span>
                    <span class="small fw-semibold">{{ auth()->user()->name }}</span>
                </div>
                <span class="small fw-bold text-primary">1,250 XP</span>
            </div>
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-secondary-subtle text-dark rounded-pill">2</span>
                    <span class="small">Mahasiswa PTIK 5</span>
                </div>
                <span class="small text-muted">1,120 XP</span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labelsMapel = {!! json_encode($statistikMapel->pluck('nama_mapel')->isNotEmpty() ? $statistikMapel->pluck('nama_mapel') : ['Bahasa Pemrograman', 'Desain Grafis', 'Basis Data']) !!};
    const dataMateri = {!! json_encode($statistikMapel->pluck('materis_count')->isNotEmpty() ? $statistikMapel->pluck('materis_count') : [5, 4, 3]) !!};

    new Chart(document.getElementById('statistikChart'), {
        type: 'bar',
        data: {
            labels: labelsMapel,
            datasets: [
                {
                    label: 'Materi Diunggah',
                    data: dataMateri,
                    backgroundColor: ['#4b74f6', '#22b89b', '#f59e0b'],
                    borderRadius: 8
                },
                {
                    label: 'Progress Tugas',
                    data: dataMateri.map(v => Math.max(1, v - 1)),
                    backgroundColor: ['#9b51e0', '#fbbf24', '#fb7185'],
                    borderRadius: 8
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#eef2f6' } },
                x: { grid: { display: false } }
            }
        }
    });

    function kirimDiskusi() {
        const input = document.getElementById('chatInput');
        if (!input.value.trim()) return;
        const box = document.getElementById('chatBox');
        box.innerHTML += `<div class="d-flex align-items-center gap-2 mb-2">
            <span class="badge rounded-circle bg-success p-2"><i class="bi bi-person-fill"></i></span>
            <div class="bg-primary-subtle rounded-pill px-3 py-1 small flex-grow-1">${input.value}</div>
        </div>`;
        input.value = '';
        box.scrollTop = box.scrollHeight;
    }
</script>
@endpush
@extends('layouts.emateri', ['title' => 'Jadwal Belajar'])

@section('content')
<style>
    .jadwal-row-card {
        border-radius: 16px;
        padding: 16px 18px;
        margin-bottom: 12px;
        border: 1px solid rgba(148, 163, 184, 0.22);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .jadwal-row-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(75, 116, 246, 0.12);
    }
    .jadwal-bg-0 {
        background: linear-gradient(135deg, #e8f1ff 0%, #f4efff 100%);
    }
    .jadwal-bg-1 {
        background: linear-gradient(135deg, #e6fbf5 0%, #effaff 100%);
    }
    .jadwal-bg-2 {
        background: linear-gradient(135deg, #fff4e0 0%, #fffaf0 100%);
    }
    .jadwal-bg-3 {
        background: linear-gradient(135deg, #f3ecff 0%, #ebf2ff 100%);
    }
    .teks-bg-jadwal-mapel {
        background: rgba(255, 255, 255, 0.88);
        padding: 7px 14px;
        border-radius: 12px;
        border-left: 4px solid #4b74f6;
        display: inline-block;
    }
    .teks-bg-jadwal-dosen {
        background: rgba(255, 255, 255, 0.80);
        padding: 6px 12px;
        border-radius: 10px;
        color: #334155;
        display: inline-block;
    }
    .badge-waktu-jadwal {
        background: rgba(255, 255, 255, 0.92);
        color: #1e293b;
        border: 1px solid rgba(99, 102, 241, 0.22);
        padding: 6px 12px;
        border-radius: 999px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
</style>

@php
    $jadwals = [
        [
            'hari' => 'Senin',
            'kode' => 'PTIK 5D',
            'mapel' => 'Bahasa Pemrograman III (PHP/MySQL)',
            'dosen' => 'Ahmad Zaki, M.Kom',
            'waktu' => '08:00 - 10:30 WIB',
            'ruang' => 'Lab Komputer 1',
            'warna_hari' => '#4b74f6',
        ],
        [
            'hari' => 'Rabu',
            'kode' => 'PTIK 5D',
            'mapel' => 'Basis Data & Pengembangan Web',
            'dosen' => 'Ahmad Zaki, M.Kom',
            'waktu' => '10:30 - 12:00 WIB',
            'ruang' => 'Lab Basis Data',
            'warna_hari' => '#0ea5e9',
        ],
        [
            'hari' => 'Kamis',
            'kode' => 'PTIK 5D',
            'mapel' => 'Rekayasa Perangkat Lunak & UI/UX',
            'dosen' => 'Ahmad Zaki, M.Kom',
            'waktu' => '13:30 - 15:10 WIB',
            'ruang' => 'Ruang Teori B2',
            'warna_hari' => '#8b5cf6',
        ],
        [
            'hari' => 'Jumat',
            'kode' => 'PTIK 5D',
            'mapel' => 'Praktikum Proyek E-Materi & Presentasi',
            'dosen' => 'Ahmad Zaki, M.Kom',
            'waktu' => '09:00 - 11:00 WIB',
            'ruang' => 'Lab Multimedia',
            'warna_hari' => '#10b981',
        ],
    ];
@endphp

{{-- Header Halaman --}}
<div class="card-glass p-4 mb-4" style="background: linear-gradient(135deg, rgba(255,255,255,0.95), rgba(238,242,255,0.92));">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-1 mb-2">
                <i class="bi bi-calendar2-week-fill me-1"></i> Agenda Perkuliahan & Praktikum
            </span>
            <h4 class="fw-bold mb-1 text-dark">Jadwal Belajar Mingguan</h4>
            <p class="text-muted small mb-0">Pantau jadwal kelas, ruang praktikum, dan sesi belajar mandiri secara teratur.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" onclick="filterHari('Semua', this)" class="btn btn-dark btn-sm rounded-pill px-3 fw-semibold filter-hari-btn">Semua Hari</button>
            <button type="button" onclick="filterHari('Senin', this)" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold filter-hari-btn">Senin</button>
            <button type="button" onclick="filterHari('Rabu', this)" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold filter-hari-btn">Rabu</button>
            <button type="button" onclick="filterHari('Kamis', this)" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold filter-hari-btn">Kamis</button>
            <button type="button" onclick="filterHari('Jumat', this)" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold filter-hari-btn">Jumat</button>
        </div>
    </div>
</div>

{{-- Daftar Jadwal dengan Background di Belakang Teks --}}
<div id="daftarJadwal">
    @foreach ($jadwals as $index => $jd)
        <div class="jadwal-row-card jadwal-bg-{{ $index % 4 }} item-jadwal" data-hari="{{ $jd['hari'] }}">
            <div class="row align-items-center g-3">
                {{-- Hari & Kode --}}
                <div class="col-12 col-md-4 col-lg-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge rounded-circle bg-dark text-white d-flex align-items-center justify-content-center flex-shrink-0"
                              style="width: 28px; height: 28px;">
                            {{ $index + 1 }}
                        </span>
                        <span class="badge rounded-pill px-3 py-2 text-white fw-semibold" style="background: {{ $jd['warna_hari'] }};">
                            <i class="bi bi-calendar-day me-1"></i>{{ $jd['hari'] }}
                        </span>
                        <span class="badge bg-white text-dark border rounded-pill px-2 py-1 small">{{ $jd['kode'] }}</span>
                    </div>
                </div>

                {{-- Nama Mata Pelajaran dengan Background --}}
                <div class="col-12 col-md-8 col-lg-4">
                    <div class="teks-bg-jadwal-mapel">
                        <span class="fw-bold text-dark">{{ $jd['mapel'] }}</span>
                    </div>
                </div>

                {{-- Dosen & Ruang dengan Background --}}
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="teks-bg-jadwal-dosen small fw-medium">
                        <i class="bi bi-person-video3 text-primary me-1"></i>{{ $jd['dosen'] }}
                        <span class="text-muted">• {{ $jd['ruang'] }}</span>
                    </div>
                </div>

                {{-- Badge Waktu --}}
                <div class="col-12 col-md-6 col-lg-2 text-md-end">
                    <span class="badge-waktu-jadwal small">
                        <i class="bi bi-clock-fill text-primary"></i>
                        {{ $jd['waktu'] }}
                    </span>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection

@push('scripts')
<script>
    function filterHari(hari, btn) {
        document.querySelectorAll('.filter-hari-btn').forEach(el => {
            el.classList.remove('btn-dark', 'text-white');
            el.classList.add('btn-outline-primary');
        });
        btn.classList.remove('btn-outline-primary');
        btn.classList.add('btn-dark', 'text-white');

        document.querySelectorAll('.item-jadwal').forEach(card => {
            if (hari === 'Semua' || card.dataset.hari === hari) {
                card.classList.remove('d-none');
            } else {
                card.classList.add('d-none');
            }
        });
    }
</script>
@endpush
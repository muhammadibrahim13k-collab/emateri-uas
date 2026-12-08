@extends('layouts.emateri', ['title' => 'Sertifikat & Prestasi'])

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Sertifikat & Prestasi Belajar</h4>
        <p class="text-muted small mb-0">Apresiasi pencapaian modul dan poin keaktifan belajar siswa.</p>
    </div>
    <button type="button" onclick="window.print()" class="btn btn-primary rounded-pill px-4">
        <i class="bi bi-printer me-1"></i> Cetak Sertifikat
    </button>
</div>

<div class="row g-4">
    <div class="col-12 col-xl-8">
        <div class="card-glass p-4 p-md-5 position-relative overflow-hidden"
             style="border: 2px solid rgba(75, 116, 246, 0.22); background: linear-gradient(135deg, #ffffff 0%, #f5f7ff 100%);">

            <div class="row align-items-center g-4">
                {{-- Gambar Ilustrasi Medali & Sertifikat --}}
                <div class="col-12 col-md-4 text-center">
                    <div class="p-3 rounded-4 d-inline-block" style="background: linear-gradient(135deg, #eef2ff, #f3e8ff);">
                        <svg width="130" height="130" viewBox="0 0 140 140" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Ilustrasi Penghargaan Sertifikat">
                            <circle cx="70" cy="62" r="38" fill="#FEF3C7" stroke="#F59E0B" stroke-width="4"/>
                            <circle cx="70" cy="62" r="28" fill="#FBBF24"/>
                            <path d="M70 43L75.2 53.6L86.9 55.3L78.4 63.5L80.4 75.2L70 69.7L59.6 75.2L61.6 63.5L53.1 55.3L64.8 53.6L70 43Z" fill="#FFFFFF"/>
                            <path d="M50 94L40 124L56 117L64 128L72 98" fill="#4B74F6"/>
                            <path d="M90 94L100 124L84 117L76 128L68 98" fill="#8B5CF6"/>
                        </svg>
                    </div>
                    <div class="mt-2">
                        <span class="badge rounded-pill bg-warning-subtle text-dark px-3 py-2">
                            <i class="bi bi-patch-check-fill text-warning me-1"></i> Terverifikasi E-Materi
                        </span>
                    </div>
                </div>

                {{-- Detail Sertifikat --}}
                <div class="col-12 col-md-8">
                    <div class="text-uppercase fw-bold small mb-1" style="color: #4b74f6; letter-spacing: 1px;">
                        Sertifikat Penghargaan Belajar
                    </div>
                    <h3 class="fw-bold text-dark mb-2">{{ auth()->user()->name }}</h3>
                    <p class="text-muted small mb-3">
                        Telah menyelesaikan pembelajaran interaktif dan aktif berkontribusi pada modul
                        <strong>Pengembangan Web & Pengelolaan Materi Pembelajaran</strong>.
                    </p>

                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">
                            🏆 Poin Belajar: 1,250 XP
                        </span>
                        <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
                            🔥 5 Hari Beruntun
                        </span>
                        <span class="badge bg-info-subtle text-dark px-3 py-2 rounded-pill">
                            ✅ Progress 75%
                        </span>
                    </div>

                    <div class="border-top pt-3 d-flex justify-content-between align-items-center small text-muted">
                        <span>Dosen Pengampu: <strong class="text-dark">Ahmad Zaki, M.Kom</strong></span>
                        <span>Tanggal: <strong class="text-dark">{{ now()->format('d M Y') }}</strong></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu Lencana Tambahan --}}
    <div class="col-12 col-xl-4">
        <div class="card-glass p-4 h-100">
            <h6 class="fw-bold mb-3">Koleksi Lencana Siswa</h6>
            <div class="d-flex align-items-center gap-3 p-3 rounded-4 mb-3" style="background: #eef4ff;">
                <div class="stat-icon-box" style="background: #4b74f6;"><i class="bi bi-code-slash"></i></div>
                <div>
                    <div class="fw-semibold small">Web Explorer</div>
                    <div class="text-muted" style="font-size: 0.78rem;">Aktif mengeksplorasi materi & modul</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-3 p-3 rounded-4" style="background: #ecfdf5;">
                <div class="stat-icon-box" style="background: #10b981;"><i class="bi bi-lightning-charge-fill"></i></div>
                <div>
                    <div class="fw-semibold small">Konsisten Belajar</div>
                    <div class="text-muted" style="font-size: 0.78rem;">Mempertahankan streak harian</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
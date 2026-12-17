@extends('layouts.emateri', ['title' => 'Kelola Materi'])

@section('content')
<style>
    .materi-row-card {
        border-radius: 16px;
        padding: 16px 18px;
        margin-bottom: 12px;
        border: 1px solid rgba(148, 163, 184, 0.22);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .materi-row-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(75, 116, 246, 0.12);
    }
    .materi-bg-0 {
        background: linear-gradient(135deg, #eef4ff 0%, #f6f3ff 100%);
    }
    .materi-bg-1 {
        background: linear-gradient(135deg, #e8fbf6 0%, #f1fcff 100%);
    }
    .materi-bg-2 {
        background: linear-gradient(135deg, #fff6e5 0%, #fffaf0 100%);
    }
    .materi-bg-3 {
        background: linear-gradient(135deg, #f5efff 0%, #eef4ff 100%);
    }
    .teks-bg-judul {
        background: rgba(255, 255, 255, 0.85);
        padding: 6px 12px;
        border-radius: 12px;
        border-left: 4px solid #4b74f6;
        display: inline-block;
    }
    .teks-bg-mapel {
        background: rgba(255, 255, 255, 0.78);
        padding: 6px 12px;
        border-radius: 10px;
        font-weight: 600;
        color: #1e293b;
        display: inline-block;
    }
</style>

{{-- Header Halaman --}}
<div class="card-glass p-4 mb-4" style="background: linear-gradient(135deg, rgba(255,255,255,0.95), rgba(238,242,255,0.92));">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-1 mb-2">
                <i class="bi bi-collection-play-fill me-1"></i> Pusat Bahan Ajar Siswa
            </span>
            <h4 class="fw-bold mb-1 text-dark">Kelola Materi Pembelajaran</h4>
            <p class="text-muted small mb-0">Cari, filter, unduh dokumen materi, dan cetak laporan PDF dengan cepat.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('materi.pdf') }}" class="btn btn-outline-danger rounded-pill px-3 fw-semibold">
                <i class="bi bi-file-earmark-pdf me-1"></i> Cetak PDF
            </a>
            <a href="{{ route('materi.create') }}" class="btn btn-primary rounded-pill px-4 fw-semibold">
                <i class="bi bi-plus-lg me-1"></i> Tambah Materi
            </a>
        </div>
    </div>
</div>

{{-- Form Pencarian & Filter --}}
<div class="card-glass p-3 p-md-4 mb-4">
    <form method="GET" action="{{ route('materi.index') }}" class="row g-2 align-items-center">
        <div class="col-12 col-md-4">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control rounded-3" placeholder="Cari judul materi...">
        </div>
        <div class="col-6 col-md-3">
            <select name="kategori_id" class="form-select rounded-3">
                <option value="">Semua Kategori</option>
                @foreach ($kategoris ?? [] as $kat)
                    <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-3">
            <select name="mata_pelajaran_id" class="form-select rounded-3">
                <option value="">Semua Mapel</option>
                @foreach ($mapels ?? [] as $mp)
                    <option value="{{ $mp->id }}" {{ request('mata_pelajaran_id') == $mp->id ? 'selected' : '' }}>
                        {{ $mp->nama_mapel }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-dark rounded-3 flex-grow-1 fw-semibold">Filter</button>
            <a href="{{ route('materi.index') }}" class="btn btn-outline-secondary rounded-3">Reset</a>
        </div>
    </form>
</div>

{{-- Daftar Materi dengan Background Warna di Belakang Teks --}}
@forelse ($materis as $index => $item)
    @php
        $bgClass = 'materi-bg-' . ($index % 4);
        $nomorUrut = method_exists($materis, 'firstItem') ? $materis->firstItem() + $index : $index + 1;
        $kategoriNama = strtolower($item->kategori->nama_kategori ?? '');
        $badgeColor = str_contains($kategoriNama, 'praktikum')
            ? 'background: #0ea5e9; color: #fff;'
            : (str_contains($kategoriNama, 'tugas')
                ? 'background: #8b5cf6; color: #fff;'
                : 'background: #10b981; color: #fff;');
    @endphp

    <div class="materi-row-card {{ $bgClass }}">
        <div class="row align-items-center g-3">
            {{-- Nomor & Judul dengan Background --}}
            <div class="col-12 col-lg-5">
                <div class="d-flex align-items-center gap-3">
                    <span class="badge rounded-circle bg-dark text-white d-flex align-items-center justify-content-center flex-shrink-0"
                          style="width: 30px; height: 30px;">
                        {{ $nomorUrut }}
                    </span>
                    <div class="teks-bg-judul">
                        <span class="fw-bold text-dark">{{ $item->judul }}</span>
                    </div>
                </div>
            </div>

            {{-- Mata Pelajaran dengan Background --}}
            <div class="col-12 col-md-6 col-lg-3">
                <div class="teks-bg-mapel small">
                    <i class="bi bi-journal-bookmark-fill text-primary me-1"></i>
                    {{ $item->mataPelajaran->nama_mapel ?? '-' }}
                </div>
            </div>

            {{-- Kategori Badge --}}
            <div class="col-6 col-md-3 col-lg-2">
                <span class="badge rounded-pill px-3 py-2 fw-semibold" style="{{ $badgeColor }}">
                    {{ $item->kategori->nama_kategori ?? 'Umum' }}
                </span>
            </div>

            {{-- Nama File, Tombol Buka File & Aksi Edit/Hapus --}}
            <div class="col-12 col-md-3 col-lg-2 text-md-end">
                <div class="d-flex flex-column align-items-md-end gap-1">
                    @if ($item->file_materi)
                        <span class="small text-muted text-truncate" style="max-width: 190px;" title="{{ basename($item->file_materi) }}">
                            <i class="bi bi-file-earmark-text me-1"></i>{{ basename($item->file_materi) }}
                        </span>
                        <div class="d-flex flex-wrap justify-content-md-end gap-1">
                            <a href="{{ route('materi.file', $item->id) }}" target="_blank"
                               class="btn btn-sm bg-white text-primary border border-primary-subtle rounded-3 px-2 py-1 fw-semibold">
                                <i class="bi bi-box-arrow-up-right me-1"></i>Buka File
                            </a>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary">Tanpa File</span>
                        <div class="d-flex flex-wrap justify-content-md-end gap-1">
                    @endif
                            <a href="{{ route('materi.edit', $item->id) }}" class="btn btn-sm btn-warning rounded-3 px-2 py-1" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('materi.destroy', $item->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus materi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger rounded-3 px-2 py-1" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="card-glass p-5 text-center text-muted">
        <i class="bi bi-folder-x fs-2 d-block mb-2"></i>
        Tidak ada data materi ditemukan.
    </div>
@endforelse

{{-- Pagination --}}
@if (method_exists($materis, 'links'))
    <div class="mt-3">
        {{ $materis->withQueryString()->links() }}
    </div>
@endif
@endsection
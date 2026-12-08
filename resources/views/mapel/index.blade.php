@extends('layouts.emateri', ['title' => 'Mata Pelajaran'])

@section('content')
<style>
    .mapel-row-card {
        border-radius: 16px;
        padding: 16px 18px;
        margin-bottom: 12px;
        border: 1px solid rgba(148, 163, 184, 0.22);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .mapel-row-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(75, 116, 246, 0.12);
    }
    .mapel-bg-0 {
        background: linear-gradient(135deg, #e8f1ff 0%, #f4efff 100%);
    }
    .mapel-bg-1 {
        background: linear-gradient(135deg, #e6fbf5 0%, #effaff 100%);
    }
    .mapel-bg-2 {
        background: linear-gradient(135deg, #fff4e0 0%, #fffaf0 100%);
    }
    .mapel-bg-3 {
        background: linear-gradient(135deg, #f3ecff 0%, #ebf2ff 100%);
    }
    .teks-bg-mapel-nama {
        background: rgba(255, 255, 255, 0.88);
        padding: 7px 14px;
        border-radius: 12px;
        border-left: 4px solid #4b74f6;
        display: inline-block;
    }
    .teks-bg-dosen {
        background: rgba(255, 255, 255, 0.80);
        padding: 6px 12px;
        border-radius: 10px;
        color: #334155;
        display: inline-block;
    }
    .badge-jumlah-materi {
        background: rgba(255, 255, 255, 0.92);
        color: #1e293b;
        border: 1px solid rgba(99, 102, 241, 0.2);
        padding: 6px 12px;
        border-radius: 999px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
</style>

{{-- Header Halaman --}}
<div class="card-glass p-4 mb-4" style="background: linear-gradient(135deg, rgba(255,255,255,0.95), rgba(238,242,255,0.92));">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-1 mb-2">
                <i class="bi bi-journal-code me-1"></i> Kurikulum & Kelas Aktif
            </span>
            <h4 class="fw-bold mb-1 text-dark">Manajemen Mata Pelajaran</h4>
            <p class="text-muted small mb-0">Kelola daftar mata pelajaran, dosen pengampu, serta pantau jumlah materi tiap kelas.</p>
        </div>
        <a href="{{ route('mapel.create') }}" class="btn btn-primary rounded-pill px-4 fw-semibold">
            <i class="bi bi-plus-lg me-1"></i> Tambah Mata Pelajaran
        </a>
    </div>
</div>

{{-- Form Pencarian --}}
<div class="card-glass p-3 p-md-4 mb-4">
    <form method="GET" action="{{ route('mapel.index') }}" class="row g-2 align-items-center">
        <div class="col-12 col-md-8">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control rounded-3" placeholder="Cari kode, nama mata pelajaran, atau dosen...">
        </div>
        <div class="col-12 col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-dark rounded-3 flex-grow-1 fw-semibold">Cari</button>
            <a href="{{ route('mapel.index') }}" class="btn btn-outline-secondary rounded-3">Reset</a>
        </div>
    </form>
</div>

{{-- Daftar Mata Pelajaran dengan Background di Belakang Teks --}}
@forelse ($mapels as $index => $mapel)
    @php
        $bgClass = 'mapel-bg-' . ($index % 4);
        $nomorUrut = method_exists($mapels, 'firstItem') ? $mapels->firstItem() + $index : $index + 1;
        $kodeColors = ['#4b74f6', '#0ea5e9', '#8b5cf6', '#10b981'];
        $kodeBg = $kodeColors[$index % count($kodeColors)];
    @endphp

    <div class="mapel-row-card {{ $bgClass }}">
        <div class="row align-items-center g-3">
            {{-- Nomor & Kode Mapel --}}
            <div class="col-12 col-md-4 col-lg-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge rounded-circle bg-dark text-white d-flex align-items-center justify-content-center flex-shrink-0"
                          style="width: 28px; height: 28px;">
                        {{ $nomorUrut }}
                    </span>
                    <span class="badge rounded-pill px-3 py-2 text-white fw-semibold" style="background: {{ $kodeBg }};">
                        {{ $mapel->kode_mapel }}
                    </span>
                </div>
            </div>

            {{-- Nama Mata Pelajaran dengan Background --}}
            <div class="col-12 col-md-8 col-lg-4">
                <div class="teks-bg-mapel-nama">
                    <span class="fw-bold text-dark">{{ $mapel->nama_mapel }}</span>
                </div>
            </div>

            {{-- Dosen Pengajar dengan Background --}}
            <div class="col-12 col-md-6 col-lg-2">
                <div class="teks-bg-dosen small fw-medium">
                    <i class="bi bi-person-video3 text-primary me-1"></i>
                    {{ $mapel->dosen_pengajar }}
                </div>
            </div>

            {{-- Jumlah Materi & Tombol Aksi --}}
            <div class="col-12 col-md-6 col-lg-3 text-md-end">
                <div class="d-flex flex-wrap align-items-center justify-content-start justify-content-md-end gap-2">
                    <span class="badge-jumlah-materi small">
                        <i class="bi bi-files text-primary"></i>
                        {{ $mapel->materis_count ?? $mapel->materis->count() }} Materi
                    </span>

                    <a href="{{ route('mapel.edit', $mapel->id) }}" class="btn btn-sm btn-warning rounded-3 px-2 py-1" title="Edit">
                        <i class="bi bi-pencil-square"></i>
                    </a>

                    <form action="{{ route('mapel.destroy', $mapel->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin ingin menghapus mata pelajaran ini?')">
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
@empty
    <div class="card-glass p-5 text-center text-muted">
        <i class="bi bi-book fs-2 d-block mb-2"></i>
        Belum ada data mata pelajaran.
    </div>
@endforelse

{{-- Pagination --}}
@if (method_exists($mapels, 'links'))
    <div class="mt-3">
        {{ $mapels->withQueryString()->links() }}
    </div>
@endif
@endsection
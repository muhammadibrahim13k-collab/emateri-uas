@extends('layouts.emateri', ['title' => 'Tambah Mata Pelajaran'])

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Tambah Mata Pelajaran</h4>
    <a href="{{ route('mapel.index') }}" class="small text-decoration-none">&larr; Kembali ke daftar</a>
</div>

<div class="card card-soft p-4" style="max-width: 650px;">
    <form action="{{ route('mapel.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Kode Mata Pelajaran</label>
            <input type="text" name="kode_mapel" value="{{ old('kode_mapel') }}" class="form-control" placeholder="Contoh: PTIK501" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Mata Pelajaran</label>
            <input type="text" name="nama_mapel" value="{{ old('nama_mapel') }}" class="form-control" placeholder="Contoh: Pemrograman Web Lanjut" required>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Dosen Pengajar</label>
            <input type="text" name="dosen_pengajar" value="{{ old('dosen_pengajar') }}" class="form-control" placeholder="Contoh: Ahmad Zaki, M.Kom" required>
        </div>
        <button type="submit" class="btn btn-primary rounded-3 px-4">Simpan</button>
    </form>
</div>
@endsection
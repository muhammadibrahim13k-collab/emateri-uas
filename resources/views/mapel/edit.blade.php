@extends('layouts.emateri', ['title' => 'Edit Mata Pelajaran'])

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Edit Mata Pelajaran</h4>
    <a href="{{ route('mapel.index') }}" class="small text-decoration-none">&larr; Kembali ke daftar</a>
</div>

<div class="card card-soft p-4" style="max-width: 650px;">
    <form action="{{ route('mapel.update', $mapel) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-semibold">Kode Mata Pelajaran</label>
            <input type="text" name="kode_mapel" value="{{ old('kode_mapel', $mapel->kode_mapel) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Mata Pelajaran</label>
            <input type="text" name="nama_mapel" value="{{ old('nama_mapel', $mapel->nama_mapel) }}" class="form-control" required>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Dosen Pengajar</label>
            <input type="text" name="dosen_pengajar" value="{{ old('dosen_pengajar', $mapel->dosen_pengajar) }}" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary rounded-3 px-4">Update</button>
    </form>
</div>
@endsection
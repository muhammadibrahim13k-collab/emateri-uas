@extends('layouts.emateri', ['title' => 'Edit Materi'])

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Edit Materi Pembelajaran</h4>
    <a href="{{ route('materi.index') }}" class="small text-decoration-none">&larr; Kembali ke daftar</a>
</div>

<div class="card card-soft p-4" style="max-width: 700px;">
    <form action="{{ route('materi.update', $materi) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-semibold">Mata Pelajaran</label>
            <select name="mata_pelajaran_id" class="form-select" required>
                @foreach ($mapels as $mapel)
                    <option value="{{ $mapel->id }}" {{ old('mata_pelajaran_id', $materi->mata_pelajaran_id) == $mapel->id ? 'selected' : '' }}>
                        {{ $mapel->kode_mapel }} - {{ $mapel->nama_mapel }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Kategori Materi</label>
            <select name="kategori_id" class="form-select" required>
                @foreach ($kategoris as $kat)
                    <option value="{{ $kat->id }}" {{ old('kategori_id', $materi->kategori_id) == $kat->id ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Judul Materi</label>
            <input type="text" name="judul" value="{{ old('judul', $materi->judul) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi Singkat</label>
            <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $materi->deskripsi) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Ganti File Materi (Opsional)</label>
            <input type="file" name="file_materi" class="form-control" accept=".pdf,.doc,.docx,.ppt,.pptx">
            <div class="form-text">
                File saat ini: <a href="{{ asset('storage/' . $materi->file_materi) }}" target="_blank">{{ basename($materi->file_materi) }}</a>
            </div>
        </div>

        <button type="submit" class="btn btn-primary rounded-3 px-4">Update Materi</button>
    </form>
</div>
@endsection
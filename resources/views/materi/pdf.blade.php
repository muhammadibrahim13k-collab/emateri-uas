<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Daftar Materi</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; }
        h2 { text-align: center; margin-bottom: 4px; }
        p.sub { text-align: center; margin-top: 0; color: #6b7280; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 7px 8px; text-align: left; vertical-align: top; }
        th { background-color: #eef2ff; font-weight: bold; }
    </style>
</head>
<body>
    <h2>LAPORAN DAFTAR MATERI PEMBELAJARAN</h2>
    <p class="sub">Sistem Informasi E-Materi • Dicetak: {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 24%;">Judul Materi</th>
                <th style="width: 20%;">Mata Pelajaran</th>
                <th style="width: 13%;">Kategori</th>
                <th style="width: 20%;">File</th>
                <th style="width: 18%;">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($materis as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->judul }}</td>
                    <td>{{ $row->mataPelajaran->nama_mapel ?? '-' }}</td>
                    <td>{{ $row->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $row->file_materi ? basename($row->file_materi) : '-' }}</td>
                    <td>{{ $row->deskripsi ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Belum ada data materi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
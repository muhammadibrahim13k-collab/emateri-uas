<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\MataPelajaran;
use App\Models\Materi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    public function index(Request $request)
    {
        $query = Materi::with(['mataPelajaran', 'kategori', 'user']);

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('mata_pelajaran_id')) {
            $query->where('mata_pelajaran_id', $request->mata_pelajaran_id);
        }

        $materis = $query->latest()->paginate(6)->withQueryString();
        $kategoris = Kategori::all();
        $mapels = MataPelajaran::all();

        return view('materi.index', compact('materis', 'kategoris', 'mapels'));
    }

    public function create()
    {
        $mapels = MataPelajaran::all();
        $kategoris = Kategori::all();
        return view('materi.create', compact('mapels', 'kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'kategori_id' => 'required|exists:kategoris,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file_materi' => 'required|file|mimes:pdf,doc,docx,ppt,pptx|max:10240',
        ]);

        $path = $request->file('file_materi')->store('materi', 'public');

        Materi::create([
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'kategori_id' => $request->kategori_id,
            'user_id' => auth()->id(),
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file_materi' => $path,
        ]);

        return redirect()->route('materi.index')->with('success', 'Materi berhasil diunggah.');
    }

    public function edit(Materi $materi)
    {
        $mapels = MataPelajaran::all();
        $kategoris = Kategori::all();
        return view('materi.edit', compact('materi', 'mapels', 'kategoris'));
    }

    public function update(Request $request, Materi $materi)
    {
        $request->validate([
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'kategori_id' => 'required|exists:kategoris,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file_materi' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx|max:10240',
        ]);

        $data = [
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'kategori_id' => $request->kategori_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ];

        if ($request->hasFile('file_materi')) {
            if ($materi->file_materi && Storage::disk('public')->exists($materi->file_materi)) {
                Storage::disk('public')->delete($materi->file_materi);
            }
            $data['file_materi'] = $request->file('file_materi')->store('materi', 'public');
        }

        $materi->update($data);
        return redirect()->route('materi.index')->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(Materi $materi)
    {
        if ($materi->file_materi && Storage::disk('public')->exists($materi->file_materi)) {
            Storage::disk('public')->delete($materi->file_materi);
        }

        $materi->delete();
        return redirect()->route('materi.index')->with('success', 'Materi berhasil dihapus.');
    }

    public function bukaFile(Materi $materi)
    {
        if ($materi->file_materi && Storage::disk('public')->exists($materi->file_materi)) {
            $fullPath = Storage::disk('public')->path($materi->file_materi);
            $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));

            if ($ext === 'pdf') {
                $header = @file_get_contents($fullPath, false, null, 0, 5);
                if ($header === '%PDF-') {
                    return response()->file($fullPath);
                }
            } elseif (in_array($ext, ['doc', 'docx', 'ppt', 'pptx'])) {
                return response()->download($fullPath);
            }
        }

        $materi->load(['mataPelajaran', 'kategori', 'user']);
        $materis = collect([$materi]);
        $pdf = Pdf::loadView('materi.pdf', compact('materis'));
        $namaFile = str($materi->judul)->slug() . '.pdf';

        return $pdf->stream($namaFile);
    }

    public function exportPdf(Request $request)
    {
        $query = Materi::with(['mataPelajaran', 'kategori', 'user']);

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('mata_pelajaran_id')) {
            $query->where('mata_pelajaran_id', $request->mata_pelajaran_id);
        }

        $materis = $query->latest()->get();
        $pdf = Pdf::loadView('materi.pdf', compact('materis'));
        return $pdf->download('laporan-daftar-materi.pdf');
    }
}
@extends('layouts.emateri', ['title' => 'Tugas & Kuis'])

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Tugas & Kuis Pembelajaran</h4>
        <p class="text-muted small mb-0">Pelajari ringkasan materi, kerjakan kuis interaktif, dan lihat pembahasan jawabannya.</p>
    </div>
    <span class="badge rounded-pill px-3 py-2 text-white" style="background: linear-gradient(135deg, #4b74f6, #9b51e0);">
        <i class="bi bi-stars me-1"></i> Modul Interaktif Aktif
    </span>
</div>

{{-- Navigasi Tab Materi & Kuis vs Tugas Proyek --}}
<ul class="nav nav-pills gap-2 mb-4" id="pills-tab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active rounded-pill px-4 fw-semibold" id="tab-kuis-btn" data-bs-toggle="pill" data-bs-target="#tab-kuis" type="button">
            <i class="bi bi-journal-check me-1"></i> Materi & Kuis Pilihan Ganda
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link rounded-pill px-4 fw-semibold" id="tab-tugas-btn" data-bs-toggle="pill" data-bs-target="#tab-tugas" type="button">
            <i class="bi bi-folder-check me-1"></i> Tugas Proyek & Jawaban
        </button>
    </li>
</ul>

<div class="tab-content">
    {{-- TAB 1: MATERI + KUIS INTERAKTIF + KUNCI JAWABAN --}}
    <div class="tab-pane fade show active" id="tab-kuis">
        <div class="row g-4">
            {{-- Kolom Kiri: Ringkasan Materi --}}
            <div class="col-12 col-lg-5">
                <div class="card-glass p-4 h-100">
                    <span class="badge bg-primary-subtle text-primary rounded-pill mb-2">Ringkasan Materi</span>
                    <h5 class="fw-bold text-dark">Arsitektur MVC, CRUD & Relasi Database Laravel</h5>
                    <p class="text-muted small">Dosen Pengampu: <strong>Ahmad Zaki, M.Kom</strong></p>

                    <div class="p-3 rounded-4 mb-3" style="background: #f4f7ff;">
                        <h6 class="fw-bold small text-primary mb-1">1. Konsep MVC (Model-View-Controller)</h6>
                        <p class="small text-secondary mb-0">
                            <strong>Model</strong> mengelola struktur & relasi tabel database, <strong>View</strong> (Blade) menampilkan antarmuka pengguna, dan <strong>Controller</strong> mengatur alur logika permintaan HTTP.
                        </p>
                    </div>

                    <div class="p-3 rounded-4 mb-3" style="background: #ecfdf5;">
                        <h6 class="fw-bold small text-success mb-1">2. Relasi Eloquent (One-to-Many)</h6>
                        <p class="small text-secondary mb-0">
                            Satu <code>MataPelajaran</code> memiliki banyak <code>Materi</code> (<code>hasMany</code>), sedangkan setiap <code>Materi</code> terhubung ke satu mata pelajaran (<code>belongsTo</code>).
                        </p>
                    </div>

                    <div class="p-3 rounded-4" style="background: #fffbeb;">
                        <h6 class="fw-bold small text-warning mb-1">3. Keamanan & Upload File</h6>
                        <p class="small text-secondary mb-0">
                            Middleware <code>auth</code> melindungi halaman dari akses tanpa login, dan <code>storage:link</code> menghubungkan folder upload agar file dapat diakses publik.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Soal Kuis + Penilaian Otomatis + Kunci Jawaban --}}
            <div class="col-12 col-lg-7">
                <div class="card-glass p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Kuis Pemrograman Web Laravel (5 Soal)</h5>
                        <button type="button" onclick="toggleKunciJawaban()" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            <i class="bi bi-key me-1"></i> Lihat Kunci Jawaban
                        </button>
                    </div>

                    <form id="formKuis">
                        {{-- Soal 1 --}}
                        <div class="border rounded-4 p-3 mb-3 bg-white">
                            <div class="fw-semibold small mb-2">1. Komponen pada Laravel yang bertugas menjembatani logika antara View dan Model adalah...</div>
                            <div class="form-check small"><input class="form-check-input" type="radio" name="q1" value="A"> <label class="form-check-label">A. Migration</label></div>
                            <div class="form-check small"><input class="form-check-input" type="radio" name="q1" value="B"> <label class="form-check-label">B. Controller</label></div>
                            <div class="form-check small"><input class="form-check-input" type="radio" name="q1" value="C"> <label class="form-check-label">C. Seeder</label></div>
                            <div class="kunci-box alert alert-success py-2 px-3 mt-2 mb-0 small d-none">
                                <strong>Jawaban Benar: B (Controller).</strong> Controller menerima request dari route, memproses data lewat Model, lalu mengirimkannya ke View.
                            </div>
                        </div>

                        {{-- Soal 2 --}}
                        <div class="border rounded-4 p-3 mb-3 bg-white">
                            <div class="fw-semibold small mb-2">2. Perintah Artisan yang digunakan untuk membuat shortcut folder penyimpanan agar file upload di <code>storage/app/public</code> bisa diakses di browser adalah...</div>
                            <div class="form-check small"><input class="form-check-input" type="radio" name="q2" value="A"> <label class="form-check-label">A. php artisan storage:link</label></div>
                            <div class="form-check small"><input class="form-check-input" type="radio" name="q2" value="B"> <label class="form-check-label">B. php artisan db:seed</label></div>
                            <div class="form-check small"><input class="form-check-input" type="radio" name="q2" value="C"> <label class="form-check-label">C. php artisan route:list</label></div>
                            <div class="kunci-box alert alert-success py-2 px-3 mt-2 mb-0 small d-none">
                                <strong>Jawaban Benar: A (php artisan storage:link).</strong> Perintah ini membuat symbolic link dari <code>public/storage</code> ke <code>storage/app/public</code>.
                            </div>
                        </div>

                        {{-- Soal 3 --}}
                        <div class="border rounded-4 p-3 mb-3 bg-white">
                            <div class="fw-semibold small mb-2">3. Method relasi Eloquent yang tepat pada model <code>Materi</code> untuk menghubungkan ke satu <code>MataPelajaran</code> adalah...</div>
                            <div class="form-check small"><input class="form-check-input" type="radio" name="q3" value="A"> <label class="form-check-label">A. hasMany()</label></div>
                            <div class="form-check small"><input class="form-check-input" type="radio" name="q3" value="B"> <label class="form-check-label">B. belongsTo()</label></div>
                            <div class="form-check small"><input class="form-check-input" type="radio" name="q3" value="C"> <label class="form-check-label">C. morphMany()</label></div>
                            <div class="kunci-box alert alert-success py-2 px-3 mt-2 mb-0 small d-none">
                                <strong>Jawaban Benar: B (belongsTo()).</strong> Karena tabel <code>materis</code> menyimpan foreign key <code>mata_pelajaran_id</code>.
                            </div>
                        </div>

                        {{-- Soal 4 --}}
                        <div class="border rounded-4 p-3 mb-3 bg-white">
                            <div class="fw-semibold small mb-2">4. Fitur Laravel yang digunakan untuk melindungi halaman dashboard agar hanya bisa dibuka setelah pengguna login adalah...</div>
                            <div class="form-check small"><input class="form-check-input" type="radio" name="q4" value="A"> <label class="form-check-label">A. Middleware auth</label></div>
                            <div class="form-check small"><input class="form-check-input" type="radio" name="q4" value="B"> <label class="form-check-label">B. Pagination</label></div>
                            <div class="form-check small"><input class="form-check-input" type="radio" name="q4" value="C"> <label class="form-check-label">C. Blade Component</label></div>
                            <div class="kunci-box alert alert-success py-2 px-3 mt-2 mb-0 small d-none">
                                <strong>Jawaban Benar: A (Middleware auth).</strong> Middleware memeriksa status autentikasi pengguna sebelum mengizinkan akses ke route tujuan.
                            </div>
                        </div>

                        {{-- Soal 5 --}}
                        <div class="border rounded-4 p-3 mb-3 bg-white">
                            <div class="fw-semibold small mb-2">5. Paket library Laravel yang digunakan pada aplikasi E-Materi ini untuk mencetak laporan ke format PDF adalah...</div>
                            <div class="form-check small"><input class="form-check-input" type="radio" name="q5" value="A"> <label class="form-check-label">A. Laravel Breeze</label></div>
                            <div class="form-check small"><input class="form-check-input" type="radio" name="q5" value="B"> <label class="form-check-label">B. barryvdh/laravel-dompdf</label></div>
                            <div class="form-check small"><input class="form-check-input" type="radio" name="q5" value="C"> <label class="form-check-label">C. Laravel Tinker</label></div>
                            <div class="kunci-box alert alert-success py-2 px-3 mt-2 mb-0 small d-none">
                                <strong>Jawaban Benar: B (barryvdh/laravel-dompdf).</strong> Library ini merender tampilan HTML Blade menjadi dokumen PDF siap unduh.
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" onclick="hitungSkorKuis()" class="btn btn-primary rounded-pill px-4">
                                <i class="bi bi-send-check me-1"></i> Kirim & Cek Nilai
                            </button>
                            <button type="reset" onclick="resetKuis()" class="btn btn-outline-secondary rounded-pill px-3">
                                Ulangi Kuis
                            </button>
                        </div>
                    </form>

                    {{-- Kotak Hasil Nilai --}}
                    <div id="hasilKuis" class="alert alert-primary rounded-4 mt-3 d-none"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB 2: TUGAS PROYEK & JAWABAN --}}
    <div class="tab-pane fade" id="tab-tugas">
        <div class="row g-4">
            <div class="col-12 col-lg-6">
                <div class="card-glass p-4 h-100">
                    <span class="badge bg-warning text-dark rounded-pill mb-2">Tugas Proyek UAS</span>
                    <h5 class="fw-bold">Pengembangan Sistem Informasi Pengelolaan Materi (E-Materi)</h5>
                    <p class="text-muted small">Checklist kelengkapan tugas yang harus dikumpulkan:</p>
                    <ul class="small text-secondary ps-3 mb-0">
                        <li class="mb-2">Database MySQL minimal 4 tabel berelasi (<code>users</code>, <code>mata_pelajarans</code>, <code>kategoris</code>, <code>materis</code>).</li>
                        <li class="mb-2">2 Modul CRUD lengkap (Mata Pelajaran & Kelola Materi) + Upload File.</li>
                        <li class="mb-2">Pencarian (Search), Filter kategori/mapel, Pagination, dan Cetak Laporan PDF.</li>
                        <li class="mb-2">Source code diunggah ke repositori GitHub dan aplikasi dipublikasikan secara online.</li>
                        <li>Media penyajian grafis satu lembar (poster infografis) beserta QR Code tautan aplikasi.</li>
                    </ul>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="card-glass p-4 h-100">
                    <h5 class="fw-bold mb-3">Lembar Pengumpulan Jawaban Tugas</h5>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Mahasiswa</label>
                        <input type="text" class="form-control rounded-3" value="{{ auth()->user()->name }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tautan Repository GitHub</label>
                        <input type="url" id="linkGithub" class="form-control rounded-3" placeholder="https://github.com/username/emateri-uas">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tautan Hosting Online Aplikasi</label>
                        <input type="url" id="linkHosting" class="form-control rounded-3" placeholder="https://emateri-kamu.domain.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan / Ringkasan Jawaban</label>
                        <textarea id="catatanTugas" rows="3" class="form-control rounded-3" placeholder="Tuliskan ringkasan fitur inovasi yang telah dibuat..."></textarea>
                    </div>
                    <button type="button" onclick="simpanJawabanTugas()" class="btn btn-success rounded-pill px-4">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Jawaban Tugas
                    </button>
                    <div id="alertTugas" class="alert alert-success rounded-4 mt-3 small d-none"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const kunciJawaban = { q1: 'B', q2: 'A', q3: 'B', q4: 'A', q5: 'B' };

    function hitungSkorKuis() {
        let benar = 0;
        const total = Object.keys(kunciJawaban).length;

        for (const [soal, kunci] of Object.entries(kunciJawaban)) {
            const dipilih = document.querySelector(`input[name="${soal}"]:checked`);
            if (dipilih && dipilih.value === kunci) {
                benar++;
            }
        }

        const nilai = Math.round((benar / total) * 100);
        const hasilBox = document.getElementById('hasilKuis');
        hasilBox.classList.remove('d-none');
        hasilBox.innerHTML = `
            <div class="fw-bold">Hasil Kuis Kamu: Nilai ${nilai} / 100 (${benar} dari ${total} soal benar)</div>
            <div class="small mt-1">Kunci jawaban dan pembahasan setiap soal sudah dibuka di bawah masing-masing pertanyaan.</div>
        `;

        document.querySelectorAll('.kunci-box').forEach(el => el.classList.remove('d-none'));
    }

    function toggleKunciJawaban() {
        document.querySelectorAll('.kunci-box').forEach(el => el.classList.toggle('d-none'));
    }

    function resetKuis() {
        document.getElementById('hasilKuis').classList.add('d-none');
        document.querySelectorAll('.kunci-box').forEach(el => el.classList.add('d-none'));
    }

    function simpanJawabanTugas() {
        const gh = document.getElementById('linkGithub').value.trim();
        const host = document.getElementById('linkHosting').value.trim();
        const alertBox = document.getElementById('alertTugas');

        alertBox.classList.remove('d-none');
        alertBox.innerHTML = `
            <strong>Jawaban tugas tersimpan!</strong><br>
            GitHub: ${gh || '-'}<br>
            Hosting: ${host || '-'}
        `;
    }
</script>
@endpush
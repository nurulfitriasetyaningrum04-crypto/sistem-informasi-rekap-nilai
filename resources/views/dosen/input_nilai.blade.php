@extends('adminlte::page')

@section('title', 'Input Nilai')

@section('css')
<style>
    :root {
        --primary: #6f42c1;
        --primary-light: #f3e8ff;
        --primary-dark: #5a32a3;
        --slate-50: #f8fafc;
        --slate-100: #f1f5f9;
        --slate-200: #e2e8f0;
        --slate-500: #64748b;
        --slate-700: #334155;
        --slate-800: #1e293b;
        /* Status Colors */
        --success-bg: #dcfce7; --success-text: #15803d; --success-border: #bbf7d0;
        --warning-bg: #fef9c3; --warning-text: #854d0e; --warning-border: #fef08a;
        --danger-bg: #fee2e2; --danger-text: #b91c1c; --danger-border: #fecaca;
    }

    body {
        background-color: var(--slate-50) !important;
        font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;
    }

    .card-modern {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        background: #ffffff;
        overflow: hidden;
    }

    .card-modern-header {
        background: #fff;
        padding: 25px 30px;
        border-bottom: 1px solid var(--slate-100);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .card-modern-title {
        font-weight: 800;
        color: var(--slate-800);
        font-size: 1.15rem;
        margin: 0;
    }

    /* Form Fields */
    .label-modern {
        font-weight: 700;
        color: var(--slate-700);
        margin-bottom: 8px;
        font-size: 0.85rem;
        display: block;
    }

    .form-control-modern {
        border-radius: 12px;
        border: 2px solid var(--slate-100);
        padding: 12px 16px;
        font-size: 0.95rem;
        transition: all 0.2s ease;
        background-color: var(--slate-50);
    }

    .form-control-modern:focus {
        background-color: #fff;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(111, 66, 193, 0.1);
        outline: none;
    }

    /* Section Wrapper */
    .section-scoring {
        background: var(--primary-light);
        padding: 30px;
        border-radius: 18px;
        border: 1px solid rgba(111, 66, 193, 0.1);
        margin-top: 20px;
    }

    .section-scoring-title {
        color: var(--primary-dark);
        font-weight: 800;
        font-size: 0.95rem;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Score Inputs Grid */
    .score-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
    }

    .score-card {
        background: #fff;
        padding: 15px;
        border-radius: 14px;
        border: 1px solid var(--slate-200);
        transition: transform 0.2s;
    }

    .score-card:focus-within {
        transform: translateY(-3px);
        border-color: var(--primary);
    }

    /* Preview Component */
    .final-score-display {
        margin-top: 25px;
        padding: 25px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        transition: all 0.5s ease;
        text-align: center;
        border: 2px solid transparent;
    }

    .final-score-value {
        font-size: 3.5rem;
        font-weight: 900;
        line-height: 1;
        margin: 5px 0;
    }

    .final-score-label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        opacity: 0.8;
    }

    /* Alert Styling */
    .lock-banner {
        background: var(--danger-bg);
        color: var(--danger-text);
        padding: 18px 25px;
        border-radius: 14px;
        border: 1px solid var(--danger-border);
        font-weight: 700;
        display: flex;
        align-items: center;
        margin-bottom: 25px;
    }

    /* Buttons */
    .btn-save {
        background-color: var(--primary);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 14px 30px;
        font-weight: 700;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(111, 66, 193, 0.3);
    }

    .btn-save:hover:not(:disabled) {
        background-color: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(111, 66, 193, 0.4);
        color: white;
    }

    .btn-back {
        background-color: #fff;
        color: var(--slate-700);
        border: 2px solid var(--slate-200);
        border-radius: 12px;
        padding: 12px 25px;
        font-weight: 700;
        transition: all 0.2s;
    }

    .btn-back:hover {
        background-color: var(--slate-50);
        border-color: var(--slate-500);
    }
</style>
@stop

@section('content_header')
<div class="px-3">
    <h1 class="font-weight-bold">Masukkan Nilai Mahasiswa</h1>
    <p class="text-muted">Masukkan rincian nilai untuk menghitung hasil akhir secara otomatis.</p>
</div>
@stop

@section('content')
<div class="container-fluid pb-5">
    
    @if(session('error') || session('success'))
        <div class="mb-4">
            @if(session('error'))
                <div class="alert alert-danger shadow-sm border-0">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert-success shadow-sm border-0">{{ session('success') }}</div>
            @endif
        </div>
    @endif

    @php
        // Logika Laravel tetap dipertahankan
        $selectedMahasiswa = old('mahasiswa_id')
            ?? request('mahasiswa_id')
            ?? optional($nilaiExisting)->mahasiswa_id;

        $selectedKelas = old('kelas_id')
            ?? request('kelas_id')
            ?? optional($nilaiExisting)->kelas_id;

        // logic simulasi locked status
        $isLocked = false; 
        $disableInput = $isLocked ? 'readonly' : '';

        $tahun = date('Y');
        $bulan = date('n');

        if ($bulan >= 8) {
            $semester = 'Ganjil';
            $tahunAkademik = $tahun . '/' . ($tahun + 1);
        } else {
            $semester = 'Genap';
            $tahunAkademik = ($tahun - 1) . '/' . $tahun;
        }

        $semesterText = "Semester $semester $tahunAkademik";
    @endphp

    <div class="card-modern shadow-sm">
        <div class="card-modern-header">
            <h3 class="card-modern-title"><i class="fas fa-edit text-primary mr-2"></i> Masukkan Nilai Mahasiswa</h3>
            <span class="badge badge-pill badge-light text-muted p-2 px-3 border"> Tahun Akademik {{ $semesterText }}</span>
        </div>

        <div class="card-body p-4 p-md-5">
            
            @if($isLocked)
            <div class="lock-banner">
                <i class="fas fa-lock fa-2x mr-3"></i>
                <div>
                    <div style="font-size: 1.1rem">Data Terkunci</div>
                    <div style="font-weight: 500; opacity: 0.9">Nilai sudah divalidasi dan tidak dapat diubah kembali.</div>
                </div>
            </div>
            @endif

            <form action="{{ route('dosen.simpan') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="label-modern">Nama Mahasiswa</label>
                        <select name="mahasiswa_id" id="mahasiswa_id" class="form-control-modern w-100" required {{ $isLocked ? 'disabled' : '' }}>
                            <option value="">Cari Mahasiswa...</option>
                            @if(isset($mahasiswa))
                                @foreach($mahasiswa as $m)
                                <option value="{{ $m->id }}" {{ $selectedMahasiswa == $m->id ? 'selected' : '' }}>
                                    {{ $m->nim }} — {{ $m->nama }}
                                </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="label-modern">Mata Kuliah dan Kelas</label>
                        <select name="kelas_id" id="kelas_id" class="form-control-modern w-100" required {{ $isLocked ? 'disabled' : '' }}>
                            <option value="">Pilih Mata Kuliah dan Kelas </option>
                            @if(isset($kelas))
                                @foreach($kelas as $k)
                                <option value="{{ $k->id }}" {{ $selectedKelas == $k->id ? 'selected' : '' }}>
                                    {{ $k->kode_kelas }} — {{ $k->matakuliah->nama_mk ?? '-' }}
                                </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>

                <div class="section-scoring">
                    <div class="section-scoring-title">
                        <i class="fas fa-calculator mr-2"></i> Komponen Penilaian
                    </div>

                    <div class="score-grid">
                        @php
                        $fields = [
                            'nilai_tugas' => ['Tugas', '20%', 'fa-clipboard-list'],
                            'nilai_kuis'  => ['Kuis', '10%', 'fa-bolt'],
                            'responsi1'   => ['Responsi 1', '5%', 'fa-vial'],
                            'responsi2'   => ['Responsi 2', '5%', 'fa-vial'],
                            'nilai_uts'   => ['UTS', '30%', 'fa-file-signature'],
                            'nilai_uas'   => ['UAS', '30%', 'fa-graduation-cap']
                        ];
                        @endphp

                        @foreach($fields as $field => $info)
                        <div class="score-card shadow-sm">
                            <label class="label-modern d-flex justify-content-between">
                                <span><i class="fas {{ $info[2] }} mr-1 text-muted"></i> {{ $info[0] }}</span>
                                <span class="text-primary">{{ $info[1] }}</span>
                            </label>
                            <input type="number" 
                                    name="{{ $field }}" 
                                    id="{{ $field }}"
                                    value="{{ old($field, data_get($nilaiExisting, $field, 0)) }}"
                                    class="form-control-modern w-100 nilai-input" 
                                    min="0" max="100" 
                                    step="0.01"
                                    required
                                    {{ $disableInput }}>
                        </div>
                        @endforeach
                    </div>

                    <div id="previewBox" class="final-score-display preview-mid shadow-sm">
                        <span class="final-score-label">Estimasi Nilai Akhir</span>
                        <div class="final-score-value" id="previewNilai">0.00</div>
                        <div id="gradeLabel" style="font-weight: 800; text-transform: uppercase; font-size: 1.2rem;">-</div>
                    </div>
                </div>

                <div class="mt-5 d-flex align-items-center justify-content-between flex-wrap">
                    <a href="{{ route('dosen.rekap') }}" class="btn btn-back">
                        <i class="fas fa-chevron-left mr-2"></i> Kembali ke Rekap
                    </a>
                    
                    <div class="d-flex gap-2">
                        <button type="reset" class="btn btn-light btn-modern mr-2 font-weight-bold" {{ $isLocked ? 'disabled' : '' }}>
                            Atur Ulang
                        </button>
                        <button type="submit" class="btn btn-save" {{ $isLocked ? 'disabled' : '' }}>
                            <i class="fas fa-cloud-upload-alt mr-2"></i> Simpan Data Nilai
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.nilai-input').forEach(input => {
        input.addEventListener('input', hitungPreview);
    });

    function hitungPreview() {
        // Helper function with safety check
        const getV = (id) => {
            const el = document.getElementById(id);
            return el ? (parseFloat(el.value) || 0) : 0;
        };

        // Perhitungan berdasarkan bobot
        let hasil = (getV('nilai_tugas') * 0.20) + 
                    (getV('nilai_kuis') * 0.10) + 
                    (getV('responsi1') * 0.05) + 
                    (getV('responsi2') * 0.05) + 
                    (getV('nilai_uts') * 0.30) + 
                    (getV('nilai_uas') * 0.30);

        const scoreEl = document.getElementById('previewNilai');
        const box = document.getElementById('previewBox');
        const gradeLabel = document.getElementById('gradeLabel');

        if (!scoreEl || !box || !gradeLabel) return;

        scoreEl.innerText = hasil.toFixed(2);
        
        // Add a small pulse effect
        box.style.transform = "scale(1.01)";
        setTimeout(() => box.style.transform = "scale(1)", 100);
        
        // Tentukan nilai huruf dan warna
        if (hasil >= 85) {
            box.style.backgroundColor = "var(--success-bg)";
            box.style.color = "var(--success-text)";
            box.style.borderColor = "var(--success-border)";
            gradeLabel.innerText = "Nilai Huruf: A";
        } else if (hasil >= 70) {
            box.style.backgroundColor = "var(--success-bg)";
            box.style.color = "var(--success-text)";
            box.style.borderColor = "var(--success-border)";
            gradeLabel.innerText = "Nilai Huruf: B";
        } else if (hasil >= 55) {
            box.style.backgroundColor = "var(--warning-bg)";
            box.style.color = "var(--warning-text)";
            box.style.borderColor = "var(--warning-border)";
            gradeLabel.innerText = "Nilai Huruf: C";
        } else if (hasil >= 40) {
            box.style.backgroundColor = "var(--danger-bg)";
            box.style.color = "var(--danger-text)";
            box.style.borderColor = "var(--danger-border)";
            gradeLabel.innerText = "Nilai Huruf: D";
        } else {
            box.style.backgroundColor = "var(--danger-bg)";
            box.style.color = "var(--danger-text)";
            box.style.borderColor = "var(--danger-border)";
            gradeLabel.innerText = "Nilai Huruf: E";
        }
    }

    // Run initial calculation after DOM is fully loaded
    document.addEventListener('DOMContentLoaded', hitungPreview);
</script>
@stop
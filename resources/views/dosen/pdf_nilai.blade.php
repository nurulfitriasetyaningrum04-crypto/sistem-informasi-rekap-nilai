<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Nilai Hasil Studi</title>
    <style>
        /* Setup Page A4 */
        @page {
            size: A4;
            margin: 1.5cm 2cm;
        }
        
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12px;
            color: #333;
            line-height: 1.5;
            margin: 0;
            padding: 0;
            background-color: #fff;
        }

        /* Kop Surat Modern & Bersih */
        .header-container {
            border-bottom: 2px solid #000;
            padding-bottom: 5px;
            margin-bottom: 2px;
            text-align: center;
        }
        .header-line-thin {
            border-bottom: 1px solid #000;
            margin-bottom: 20px;
        }
        .institution-name {
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
            letter-spacing: 1px;
        }
        .faculty-name {
            font-size: 16px;
            font-weight: bold;
            margin: 2px 0;
            color: #000;
        }
        .address-text {
            font-size: 10px;
            font-style: italic;
            margin: 5px 0;
            color: #555;
        }

        /* Judul Dokumen */
        .document-title {
            text-align: center;
            margin: 25px 0 20px 0;
        }
        .document-title h2 {
            text-transform: uppercase;
            font-size: 16px;
            margin: 0;
            padding: 0;
            font-weight: bold;
        }
        .document-title .doc-number {
            font-size: 11px;
            margin-top: 5px;
        }

        /* Grid Informasi Mahasiswa/Waktu */
        .meta-info {
            width: 100%;
            margin-bottom: 15px;
            border: none;
        }
        .meta-info td {
            border: none;
            text-align: left;
            padding: 3px 0;
            vertical-align: top;
        }
        .label {
            font-weight: normal;
            width: 120px;
        }
        .separator {
            width: 10px;
        }
        .value {
            font-weight: bold;
        }

        /* Tabel Utama */
        table.main-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            table-layout: fixed;
        }
        table.main-table th, table.main-table td {
            border: 1px solid #000;
            word-wrap: break-word;
        }
        table.main-table th {
            background-color: #f2f2f2;
            padding: 10px 5px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
            text-align: center;
        }
        table.main-table td {
            padding: 8px 5px;
            font-size: 11px;
            text-align: center;
            vertical-align: middle;
        }
        .text-left {
            text-align: left !important;
            padding-left: 8px !important;
        }
        .highlight-row {
            background-color: #fafafa;
        }

        /* Signature Section */
        .signature-wrapper {
            margin-top: 40px;
            width: 100%;
        }
        .signature-table {
            width: 100%;
            border: none;
        }
        .signature-table td {
            border: none;
            width: 50%;
            text-align: center;
            vertical-align: top;
        }
        .sig-space {
            height: 80px;
        }
        .signature-name {
            text-decoration: underline;
            font-weight: bold;
            display: block;
            margin-bottom: 2px;
        }

        .summary {
            width: 100%;
            margin-top: 20px;
            border: none;
        }

        .summary td {
            border: none;
            padding: 0;
        }
    </style>
</head>

@php
    $tahun = date('Y');
    $bulan = date('m');

    if ($bulan >= 8) {
        $tahunAkademik = $tahun . '/' . ($tahun + 1);
        $semester = 'Ganjil';
    } else {
        $tahunAkademik = ($tahun - 1) . '/' . $tahun;
        $semester = 'Genap';
    }
@endphp

<body>

    <!-- Kop Surat Kampus -->
    <div class="header-container">
        <p class="institution-name">Universitas Amikom Yogyakarta</p>
        <p class="faculty-name">Fakultas Ilmu Komputer</p>
        <p class="address-text">Jl. Ring Road Utara, Condong Catur, Depok, Sleman. Telp. (0274) 884201 - 206, Faks: (0274) 884208</p>
    </div>
    <div class="header-line-thin"></div>

    <div class="document-title">
        <h2>Daftar Nilai Hasil Studi</h2>
    </div>

    <!-- Informasi Atas -->
    <table class="meta-info">
        <tr>
            <td class="label">Semester</td>
            <td class="separator">:</td>
            <td class="value">{{ $semester }}</td>

            <td class="label" style="padding-left: 50px;">Tanggal Cetak</td>
            <td class="separator">:</td>
            <td class="value">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Tahun Akademik</td>
            <td class="separator">:</td>
            <td class="value">{{ $tahunAkademik }}</td>

            <td></td>
            <td></td>
            <td></td>
        </tr>
    </table>

    <!-- Tabel Nilai -->
    <table class="main-table">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 24%;">Mahasiswa</th>
                <th style="width: 22%;">Mata Kuliah</th>
                <th style="width: 8%;">Tugas</th>
                <th style="width: 6%;">Kuis</th>
                <th style="width: 6%;">R1</th>
                <th style="width: 6%;">R2</th>
                <th style="width: 6%;">UTS</th>
                <th style="width: 6%;">UAS</th>
                <th style="width: 8%;">Nilai Akhir</th>
                <th style="width: 8%;">Nilai Huruf</th>
            </tr>
        </thead>
        <tbody>
            @forelse($nilais as $i => $n)
            <tr class="{{ $i % 2 == 0 ? '' : 'highlight-row' }}">
                <td>{{ $i+1 }}</td>
                <td class="text-left">
                    <strong>{{ optional($n->mahasiswa)->nama ?? '-' }}</strong><br>
                    <span style="font-size: 10px; color: #666;">{{ optional($n->mahasiswa)->nim ?? '' }}</span>
                </td>
                <td class="text-left">
                    {{ optional(optional($n->kelas)->matakuliah)->nama_mk ?? '-' }}
                </td>
                <td>{{ is_numeric($n->nilai_tugas) ? number_format($n->nilai_tugas,0) : '-' }}</td>
                <td>{{ is_numeric($n->nilai_kuis) ? number_format($n->nilai_kuis,0) : '-' }}</td>
                <td>{{ number_format($n->responsi1 ?? 0,0) }}</td>
                <td>{{ number_format($n->responsi2 ?? 0,0) }}</td>
                <td>{{ is_numeric($n->nilai_uts) ? number_format($n->nilai_uts,0) : '-' }}</td>
                <td>{{ is_numeric($n->nilai_uas) ? number_format($n->nilai_uas,0) : '-' }}</td>
                <td>
                    <strong>{{ is_numeric($n->nilai_akhir) ? number_format($n->nilai_akhir,2) : '-' }}</strong>
                </td>
                <td><strong>{{ $n->grade ?? '-' }}</strong></td>
            </tr>
            @empty
            <tr>
                <td colspan="11" style="padding: 20px; font-style: italic; color: #999;">Data nilai belum tersedia untuk periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

        <!-- Ringkasan -->
    <table class="summary">
        <tr>
            <td style="text-align:left;">
                <strong>Total Mahasiswa : {{ $nilais->count() }}</strong>
            </td>
        </tr>
    </table>

    <!-- Tanda Tangan -->
    <div class="signature-section">
        <table class="signature-table" style="width:100%;">
            <tr>

                <!-- KIRI: KAPRODI -->
                <td style="text-align:center;">
                    Mengetahui,<br>
                    Ketua Program Studi D3 Teknik Informatika
                    <div class="sig-space"></div>

                    <strong>Dr. Barka Satya, S.Kom., M.Kom.</strong><br>
                    NIP. 190302126
                </td>

                <!-- KANAN: DOSEN PENGAMPU -->
                <td style="text-align:center;">
                    Yogyakarta, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}<br>
                    Dosen Pengampu

                    <div class="sig-space"></div>

                    <strong>{{ Auth::user()->name }}</strong><br>
                    NIP : {{ Auth::user()->username }}
                </td>

            </tr>
        </table>
    </div>

</body>
</html>
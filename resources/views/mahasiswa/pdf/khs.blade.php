<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KHS - Universitas Amikom Yogyakarta</title>
    <style>
        /* Standar Resmi Dokumen Kampus */
        :root {
            --primary-color: #4b0082; /* Ungu Amikom */
            --accent-color: #ffd700; /* Emas Amikom */
            --border-dark: #333333;
            --text-dark: #1a1a1a;
            --text-muted: #555555;
        }

        @page {
            size: A4;
            margin: 1.5cm;
        }

    body{
        font-family: Arial, Helvetica, sans-serif;
        font-size:11px;
        color:#222;
        margin:0;
        padding:0;
        line-height:1.4;
    }

        .page-container{
            width:100%;
            background:#fff;
        }

        /* Kop Surat */
        .header {
            display: flex;
            align-items: center;
            border-bottom: 3px solid var(--primary-color);
            padding-bottom: 12px;
            margin-bottom: 25px;
        }

        .header-content {
            text-align: center;
            width: 100%;
        }

        .header h2 {
            margin: 0;
            font-size: 20px;
            color: var(--primary-color);
            letter-spacing: 0.5px;
            font-weight: bold;
        }

        .header h4 {
            margin: 4px 0;
            font-size: 14px;
            font-weight: 600;
            color: #333;
            text-transform: uppercase;
        }

        .header p {
            margin: 1px 0;
            font-size: 10px;
            color: var(--text-muted);
        }

        /* Judul Dokumen */
        .title-section {
            text-align: center;
            margin: 25px 0;
        }

        .title-text {
            font-size: 16px;
            font-weight: bold;
            display: inline-block;
            border-bottom: 2px solid var(--text-dark);
            padding-bottom: 2px;
            text-transform: uppercase;
            text-align: left !important;
            padding-left: 8px !important;
        }

        /* Informasi Mahasiswa */
        .info-grid{
            width:100%;
            display:table;
            margin-bottom:20px;
        }

        .info-grid > div{
            display:table-cell;
            width:50%;
            vertical-align:top;
            padding-right:15px;
        }

        .info-item {
            display: flex;
            margin-bottom:6px;
        }

        .info-label {
            display:inline-block;
            width:110px;
            font-weight:bold;
        }

        .info-value {
            font-weight: bold;
            color: var(--text-dark);
        }

        /* Tabel Data */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        table.data-table th {
            background-color: var(--primary-color);
            color: white;
            border: 1px solid var(--primary-color);
            padding: 4px 2px;
            font-size: 8px;
            line-height: 1.2;
            text-transform: uppercase;
            text-align: center;
            vertical-align: middle;
        }
        table.data-table td {
            border:1px solid #000;
            padding: 4px 2px;
            text-align: center;
            font-size: 8px;
            word-break: break-word;
        }

        table.data-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .data-table th:nth-child(1),
        .data-table td:nth-child(1){
            width:4%;
        }

        .data-table th:nth-child(2),
        .data-table td:nth-child(2){
            width:34%;
            text-align:left;
            word-break: break-word;
            white-space: normal;
        }

        .data-table th:nth-child(n+3),
        .data-table td:nth-child(n+3){
            width:6%;
        }

        .text-left{
            text-align:left !important;
            padding-left:4px !important;
        }

        .bold {
            font-weight: bold;
        }

        .table{
            page-break-inside:auto;
        }

        .tr{
            page-break-inside:avoid;
        }

        .thead{
            display:table-header-group;
        }

        /* Ringkasan IPK */
        .summary-container {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 40px;
        }

        .summary-box {
            width: 220px;
            border: 2px solid var(--primary-color);
            border-radius: 4px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 12px;
            border-bottom: 1px solid #eee;
        }

        .summary-row.total {
            background-color: var(--primary-color);
            color: white;
            font-weight: bold;
        }

        .summary-row:last-child{
            border-bottom:none;
        }

        /* Tanda Tangan */
        .ttd-section {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
        }

        .ttd-box {
            text-align: center;
            width: 260px;
        }

        .signature-space {
            height: 75px;
        }

        .signature-line {
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            font-size: 12px;
        }

        .footer-note {
            margin-top:35px;
            bottom: 1.5cm;
            left: 2cm;
            right: 2cm;
            text-align:center;
            font-size: 9px;
            font-style: italic;
            color: #888;
            border-top:1px solid #999;
            padding-top:5px;
        }

        /* Aturan Cetak */
        @media print{
            body{
                margin:0;
                padding:0;
            }

            .page-container{
                width:100%;
            }
        };
    </style>
</head>
<body>

<div class="page-container">
    <!-- Header / Kop Surat -->
    <div class="header">
        <div class="header-content">
            <h2>UNIVERSITAS AMIKOM YOGYAKARTA</h2>
            <h4>FAKULTAS ILMU KOMPUTER</h4>
            <p>Program Studi D3 Teknik Informatika</p>
            <p>Jl. Ring Road Utara, Condong Catur, Depok, Sleman, Yogyakarta</p>
            <p>Telp. (0274) 884201 - 206 | Fax. (0274) 884208 | www.amikom.ac.id</p>
        </div>
    </div>

    <!-- Judul -->
    <div class="title-section">
        <span class="title-text">Kartu Hasil Studi (KHS)</span>
    </div>

    <!-- Informasi Mahasiswa -->
    <div class="info-grid">
        <div>
            <div class="info-item">
                <span class="info-label">NAMA</span>
                <span class="info-value">: {{ $mahasiswa->nama ?? 'BUDI SANTOSO' }}</span>
            </div>

            <div class="info-item">
                <span class="info-label">NIM</span>
                <span class="info-value">: {{ $mahasiswa->nim ?? '22.01.48xx' }}</span>
            </div>

            <div class="info-item">
                <span class="info-label">PROGRAM STUDI</span>
                <span class="info-value">: D3 Teknik Informatika</span>
            </div>
        </div>

        <div>
            <div class="info-item">
                <span class="info-label">TAHUN AKD.</span>
                <span class="info-value">: {{ $tahunAkademik ?? '2023/2024' }}</span>
            </div>

            <div class="info-item">
                <span class="info-label">TANGGAL CETAK</span>
                <span class="info-value">: {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }} </span>
            </div>
        </div>
    </div>

    <!-- Tabel Nilai -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:4%;">No</th>
                <th style="width:20%;" class="text-left">Mata Kuliah</th>
                <th style="width:5%;">SKS</th>
                <th style="width:5%;">Tugas</th>
                <th style="width:5%;">Kuis</th>
                <th style="width:5%;">Resp.1</th>
                <th style="width:5%;">Resp2.</th>
                <th style="width:6%;">UTS</th>
                <th style="width:6%;">UAS</th>
                <th style="width:8%;">Nilai Akhir</th>
                <th style="width:10%;">Nilai Huruf</th>
            </tr>
        </thead>
        <tbody>
            @forelse($nilai as $n)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td class="text-left">{{ $n->kelas->matakuliah->nama_mk ?? '-' }}</td>
                <td>{{ $n->kelas->matakuliah->sks ?? 0 }}</td>
                <td>{{ $n->nilai_tugas ?? 0 }}</td>
                <td>{{ $n->nilai_kuis ?? 0 }}</td>
                <td>{{ $n->responsi1 ?? 0 }}</td>
                <td>{{ $n->responsi2 ?? 0 }}</td>
                <td>{{ $n->nilai_uts ?? 0 }}</td>
                <td>{{ $n->nilai_uas ?? 0 }}</td>
                <td class="bold">{{ $n->nilai_akhir ?? 0 }}</td>
                <td class="bold">{{ $n->grade ?? '-' }}</td>
            </tr>
            @empty
            <!-- Mock Data untuk Visualisasi -->
            <tr>
                <td>1</td>
                <td class="text-left">Struktur Data & Algoritma</td>
                <td>4</td>
                <td>85</td>
                <td>80</td>
                <td>80</td>
                <td>85</td>
                <td>78</td>
                <td>82</td>
                <td class="bold">81.5</td>
                <td class="bold">A</td>
            </tr>
            <tr>
                <td>2</td>
                <td class="text-left">Pemrograman Web Framework</td>
                <td>4</td>
                <td>90</td>
                <td>88</td>
                <td>-</td>
                <td>-</td>
                <td>85</td>
                <td>92</td>
                <td class="bold">89.2</td>
                <td class="bold">A</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Summary IPK -->
    <div class="summary-container">
        <div class="summary-box">
            <div class="summary-row">
                <span>Total SKS Diambil</span>
                <span class="bold">{{ $totalSKS ?? '8' }}</span>
            </div>
            <div class="summary-row">
                <span>IP Semester</span>
                <span class="bold">{{ number_format($ipSemester ?? 4.00, 2) }}</span>
            </div>
            <div class="summary-row total">
                <span>IP Kumulatif (IPK)</span>
                <span>{{ number_format($ipk ?? 3.92, 2) }}</span>
            </div>
        </div>
    </div>

<!-- Tanda Tangan -->
<div class="ttd-section" style="width:100%; margin-top:60px;">
    <table style="width:100%;">
        <tr>
            <!-- KIRI -->
            <td style="width:50%; text-align:center; vertical-align:top;">
                Mengetahui,<br>
                Dosen Wali Mahasiswa

                <div style="height:80px;"></div>

                <div style="font-weight:bold; text-transform:uppercase;">
                    {{ $mahasiswa->dosenWali->nama ?? 'DRS. NAMA DOSEN, M.KOM' }}
                </div>

                <div>
                    NIP: {{ $mahasiswa->dosenWali->nip ?? '190302xxx' }}
                </div>
            </td>

            <!-- KANAN -->
            <td style="width:50%; text-align:center; vertical-align:top;">
                Yogyakarta, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}<br>
                Mahasiswa Bersangkutan

                <div style="height:80px;"></div>

                <div style="font-weight:bold; text-transform:uppercase;">
                    {{ $mahasiswa->nama ?? 'BUDI SANTOSO' }}
                </div>

                <div>
                    NIM: {{ $mahasiswa->nim ?? '22.01.48xx' }}
                </div>
            </td>
        </tr>
    </table>
</div>

    <!-- Footer Note -->
    <div class="footer-note">
        * Dokumen ini diterbitkan secara resmi oleh Sistem Informasi Akademik Universitas Amikom Yogyakarta.
    </div>
</div>

</body>
</html>
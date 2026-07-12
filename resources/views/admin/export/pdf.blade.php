<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Nilai Mahasiswa</title>
    <style>
        /* Modern Reset & Amikom Branding */
        :root {
            --amikom-purple: #4e2a84;
            --text-dark: #333;
        }

        @page{
            size:A4 landscape;
            margin:10mm;
        }

        :root{
            --amikom-purple:#4e2a84;
            --text:#333;
        }

        body{
            font-family:DejaVu Sans,sans-serif;
            font-size:9px;
            color:var(--text);
            margin:0;
            padding:10px;
        }

        .header{
            text-align:center;
            border-bottom:3px solid var(--amikom-purple);
            padding-bottom:8px;
            margin-bottom:18px;
        }

        .header h2{
            margin:0;
            font-size:18pt;
            color:var(--amikom-purple);
        }

        .header h4{
            margin:3px 0;
            font-size:11pt;
        }

        .header p{
            margin:0;
            font-size:9pt;
        }

        .title{
            text-align:center;
            font-size:13pt;
            font-weight:bold;
            margin:18px 0;
            text-decoration:underline;
        }

        .meta{
            width:100%;
            margin-bottom:12px;
            border-collapse:collapse;
        }

        .meta td{
            border:none;
            padding:3px 0;
            font-size:9pt;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th,td{
            border:1px solid #444;
            padding:5px;
            font-size:8.5px;
            text-align:center;
        }

        th{
            background:#4e2a84;
            color:#fff;
            font-weight:bold;
        }

        tbody tr:nth-child(even){
            background:#f7f4fb;
        }

        .text-left{
            text-align:left;
        }

        .nowrap{
            white-space:nowrap;
        }

        .summary{
            margin-top:10px;
            font-weight:bold;
            font-size:9pt;
        }

        .ttd{
            width:100%;
            margin-top:35px;
            page-break-inside:avoid;
            text-align:center;
        }

        .space{
            height:65px;
        }

        .name-line{
            display:inline-block;
            min-width:220px;
            border-top:1px solid #000;
            padding-top:3px;
            font-weight:bold;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>UNIVERSITAS AMIKOM YOGYAKARTA</h2>
    <h4>Program Studi D3 Teknik Informatika</h4>
    <p>Jl. Ring Road Utara, Condongcatur, Depok, Sleman, Yogyakarta</p>
</div>

<div class="title">LAPORAN REKAPITULASI NILAI MAHASISWA</div>

<table class="meta">
    <tr>
        <td>
            <strong>Tahun Akademik :</strong>
            {{ $tahun ?? '2026/2027' }} (Ganjil)
        </td>
        <td style="text-align:right">
            <strong>Tanggal Cetak :</strong>
            {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}
        </td>
    </tr>
</table>

<table>
    <thead>
        <tr>
            <th width="4%">No</th>
            <th width="10%">NIM</th>
            <th width="18%">Nama</th>
            <th width="18%">Mata Kuliah</th>
            <th width="6%">Tugas</th>
            <th width="6%">Responsi 1</th>
            <th width="6%">Responsi 2</th>
            <th width="6%">UTS</th>
            <th width="6%">UAS</th>
            <th width="8%">Nilai Akhir</th>
            <th width="6%">Nilai Huruf</th>
        </tr>
    </thead>
    <tbody>
        @forelse($nilais as $n)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ optional($n->mahasiswa)->nim ?? '-' }}</td>
            <td class="text-left nowrap">{{ optional($n->mahasiswa)->nama ?? '-' }}</td>
            <td class="text-left">{{ optional(optional($n->kelas)->matakuliah)->nama_mk ?? '-' }}</td>
            <td>{{ $n->nilai_tugas ?? '-' }}</td>
            <td>{{ $n->responsi1 ?? '-' }}</td>
            <td>{{ $n->responsi2 ?? '-' }}</td>
            <td>{{ $n->nilai_uts ?? '-' }}</td>
            <td>{{ $n->nilai_uas ?? '-' }}</td>
            <td><strong style="color: #000;">{{ number_format($n->nilai_akhir ?? 0,2) }}</strong></td>
            <td><strong>{{ $n->grade ?? '-' }}</strong></td>
        </tr>
        @empty
        <tr>
            <td colspan="11">Data tidak tersedia</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="summary">
    Total Data: {{ $nilais->count() }} Record
</div>

    <div class="ttd">
        <div style="width:35%; float:right; text-align:center;">
            Yogyakarta,
            {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}
            <br>
            Admin Akademik
            <br>
            Program Studi D3 Teknik Informatika

            <div class="space"></div>

            <strong>{{ Auth::user()->name }}</strong><br>
            NIP : {{ Auth::user()->username }}
        </div>
    </div>

</body>
</html>
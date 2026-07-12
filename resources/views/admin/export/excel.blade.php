<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Nilai Mahasiswa</title>
    <style>
        body{
            font-family: Calibri, Arial, sans-serif;
            font-size:11pt;
            color:#000;
        }

        .header{
            text-align:center;
            margin-bottom:15px;
        }

        .header h2{
            margin:0;
            font-size:18pt;
            font-weight:bold;
            color:#000;
        }

        .header h4{
            margin:2px 0;
            font-size:13pt;
            font-weight:bold;
            color:#000;
        }

        .header p{
            margin:2px 0;
            font-size:11pt;
            color:#000;
        }

        .title{
            text-align:center;
            font-size:15pt;
            font-weight:bold;
            margin:15px 0;
            text-decoration:underline;
        }

        .meta{
            width:100%;
            border-collapse:collapse;
            margin-bottom:12px;
        }

        .meta td{
            border:none;
            padding:3px 0;
            font-size:11pt;
        }

        table{
            width:100%;
            border-collapse:collapse;
            font-family:Calibri, Arial, sans-serif;
            font-size:11pt;
        }

        th,
        td{
            border:1px solid #000;
            padding:5px;
            text-align:center;
            vertical-align:middle;
        }

        th{
            background:#D9EAD3;
            color:#000;
            font-weight:bold;
        }

        td{
            background:#FFFFFF;
        }

        .text-left{
            text-align:left;
        }

        .nowrap{
            white-space:nowrap;
        }

        .bold{
            font-weight:bold;
        }

        .summary{
            margin-top:10px;
            font-size:11pt;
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

<table class="meta" width="100%">
    <tr>
        <td width="15%"><strong>Tahun Akademik</strong></td>
        <td width="2%">:</td>
        <td width="33%">
            {{ $tahun ?? '2026/2027' }} (Ganjil)
        </td>

        <td width="30%"></td>

        <td width="12%" style="text-align:right;">
            <strong>Tanggal Cetak</strong>
        </td>
        <td width="2%">:</td>
        <td width="16%">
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
</body>
</html>
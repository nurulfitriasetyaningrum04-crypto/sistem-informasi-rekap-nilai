<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Rekap Nilai Mahasiswa</title>

<style>
    @page {
        size: A4 landscape;
        margin: 15px;
    }

    body{
        font-family: Arial, Helvetica, sans-serif;
        font-size: 10px;
        color:#000;
    }

    h2{
        margin:0;
        text-align:center;
        font-size:18px;
    }

    .subjudul{
        text-align:center;
        margin-top:4px;
        margin-bottom:15px;
        font-size:11px;
    }

    .info{
        width:100%;
        margin-bottom:10px;
        border-collapse:collapse;
    }

    .info td{
        border:none;
        padding:2px 0;
        font-size:10px;
    }

    .info .right{
        text-align:right;
    }

    table{
        width:100%;
        border-collapse:collapse;
        table-layout:fixed;
    }

    th, td{
        border:1px solid #000;
        padding:5px;
        word-wrap:break-word;
    }

    th{
        background:#eaeaea;
        text-align:center;
        font-weight:bold;
    }

    td{
        text-align:center;
    }

    .text-left{
        text-align:left;
    }

    .footer{
        margin-top:10px;
        font-size:10px;
    }

    .ttd{
        margin-top:35px;
        width:100%;
        border-collapse:collapse;
    }

    .ttd td{
        border:none;
        text-align:center;
        vertical-align:top;
    }
</style>

</head>
<body>

<h2>LAPORAN REKAP NILAI MAHASISWA</h2>

<div class="subjudul">
    Program Studi D3 Teknik Informatika<br>
    Universitas Amikom Yogyakarta
</div>

<table class="info">
    <tr>
        <td><strong>Tahun Akademik</strong> : {{ $tahun }}</td>
        <td class="right">
            <strong>Tanggal Cetak</strong> :
            {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
        </td>
    </tr>
</table>

<table>
    <thead>
        <tr>
            <th width="35">No</th>
            <th width="85">NIM</th>
            <th width="170">Nama Mahasiswa</th>
            <th width="150">Mata Kuliah</th>
            <th width="55">Tugas</th>
            <th width="60">Responsi 1</th>
            <th width="60">Responsi 2</th>
            <th width="55">UTS</th>
            <th width="55">UAS</th>
            <th width="65">Nilai Akhir</th>
            <th width="55">Grade</th>
        </tr>
    </thead>

    <tbody>
    @forelse($nilais as $n)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ optional($n->mahasiswa)->nim ?? '-' }}</td>
            <td class="text-left">{{ optional($n->mahasiswa)->nama ?? '-' }}</td>
            <td class="text-left">
                {{ optional(optional($n->kelas)->matakuliah)->nama_mk ?? '-' }}
            </td>
            <td>{{ $n->nilai_tugas ?? '-' }}</td>
            <td>{{ $n->responsi1 ?? '-' }}</td>
            <td>{{ $n->responsi2 ?? '-' }}</td>
            <td>{{ $n->nilai_uts ?? '-' }}</td>
            <td>{{ $n->nilai_uas ?? '-' }}</td>
            <td>{{ number_format($n->nilai_akhir ?? 0, 2) }}</td>
            <td>{{ $n->grade ?? '-' }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="11">
                Data rekap nilai belum tersedia.
            </td>
        </tr>
    @endforelse
    </tbody>
</table>

<div class="footer">
    <strong>Total Data :</strong> {{ $nilais->count() }} Mahasiswa
</div>

<table class="ttd">
    <tr>
        <td width="60%"></td>
        <td>
            Yogyakarta, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
            Admin / Program Studi
            <br><br><br><br><br>
            <strong>(........................................)</strong>
        </td>
    </tr>
</table>

</body>
</html>
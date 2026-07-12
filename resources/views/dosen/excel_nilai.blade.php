<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Nilai Hasil Studi</title>

    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            font-family: Calibri, Arial, sans-serif;
            font-size: 11pt;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px;
            vertical-align: middle;
        }

        .judul {
            border: none;
            text-align: center;
            font-size: 18pt;
            font-weight: bold;
        }

        .subjudul {
            border: none;
            text-align: center;
            font-size: 13pt;
            font-weight: bold;
        }

        .judul,
        .subjudul {
            color: #000;
        }

        .kosong {
            border: none;
            height: 10px;
        }

        .info td {
            border: none;
            padding: 3px;
        }

        .header {
            background: #D9EAD3;
            text-align: center;
            font-weight: bold;
        }

        .center {
            text-align: center;
        }

        .left {
            text-align: left;
        }

        .bold {
            font-weight: bold;
        }

        .ttd td {
            border: none;
            text-align: center;
            vertical-align: top;
        }

        .space {
            height: 70px;
        }
    </style>
</head>

@php
    $tahun = date('Y');
    $bulan = date('m');

    if ($bulan >= 8) {
        $semester = 'Ganjil';
        $tahunAkademik = $tahun . '/' . ($tahun + 1);
    } else {
        $semester = 'Genap';
        $tahunAkademik = ($tahun - 1) . '/' . $tahun;
    }
@endphp

<body>

<table>

    <tr>
        <td colspan="11" class="judul">
            UNIVERSITAS AMIKOM YOGYAKARTA
        </td>
    </tr>

    <tr>
        <td colspan="11" class="subjudul">
            FAKULTAS ILMU KOMPUTER
        </td>
    </tr>

    <tr>
        <td colspan="11" class="subjudul">
            DAFTAR NILAI HASIL STUDI
        </td>
    </tr>

    <tr>
        <td colspan="11" class="kosong"></td>
    </tr>

</table>

<table class="info">

    <tr>
        <td width="15%"><b>Semester</b></td>
        <td width="2%">:</td>
        <td width="28%">{{ $semester }}</td>

        <td width="18%"><b>Tahun Akademik</b></td>
        <td width="2%">:</td>
        <td>{{ $tahunAkademik }}</td>
    </tr>

    <tr>
        <td><b>Tanggal Cetak</b></td>
        <td>:</td>
        <td colspan="4">
            {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}
        </td>
    </tr>

</table>

<br>

<table>

    <thead>

    <tr class="header">
        <th width="5%">No</th>
        <th width="12%">NIM</th>
        <th width="20%">Nama Mahasiswa</th>
        <th width="22%">Mata Kuliah</th>
        <th width="6%">Tugas</th>
        <th width="6%">R1</th>
        <th width="6%">R2</th>
        <th width="6%">UTS</th>
        <th width="6%">UAS</th>
        <th width="8%">Nilai Akhir</th>
        <th width="7%">Nilai Huruf</th>
    </tr>

    </thead>

    <tbody>

    @forelse($nilais as $n)

    <tr>

        <td class="center">{{ $loop->iteration }}</td>

        <td class="center">
            {{ optional($n->mahasiswa)->nim ?? '-' }}
        </td>

        <td class="left">
            {{ optional($n->mahasiswa)->nama ?? '-' }}
        </td>

        <td class="left">
            {{ optional(optional($n->kelas)->matakuliah)->nama_mk ?? '-' }}
        </td>

        <td class="center">
            {{ is_numeric($n->nilai_tugas) ? number_format($n->nilai_tugas,0) : '-' }}
        </td>

        <td class="center">
            {{ is_numeric($n->responsi1) ? number_format($n->responsi1,0) : '-' }}
        </td>

        <td class="center">
            {{ is_numeric($n->responsi2) ? number_format($n->responsi2,0) : '-' }}
        </td>

        <td class="center">
            {{ is_numeric($n->nilai_uts) ? number_format($n->nilai_uts,0) : '-' }}
        </td>

        <td class="center">
            {{ is_numeric($n->nilai_uas) ? number_format($n->nilai_uas,0) : '-' }}
        </td>

        <td class="center bold">
            {{ is_numeric($n->nilai_akhir) ? number_format($n->nilai_akhir,2) : '-' }}
        </td>

        <td class="center bold">
            {{ $n->grade ?? '-' }}
        </td>

    </tr>

    @empty

    <tr>
        <td colspan="11" class="center">
            Belum terdapat data nilai.
        </td>
    </tr>

    @endforelse

    </tbody>

</table>

<br>

<table>
    <tr>
        <td style="border:none;">
            <strong>Total Mahasiswa :</strong> {{ $nilais->count() }}
        </td>
    </tr>

</table>
</body>
</html>
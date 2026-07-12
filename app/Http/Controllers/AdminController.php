<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;

class AdminController extends Controller
{
    public function dashboard()
    {
        $mahasiswa  = Mahasiswa::count();
        $dosen      = Dosen::count();
        $matakuliah = MataKuliah::count();
        $kelas      = Kelas::count();

        $rekap = Mahasiswa::with('nilais.kelas.matakuliah')
            ->get()
            ->groupBy('prodi')
            ->map(function ($items) {

                $jumlahMahasiswa = $items->count();
                $totalIPK = 0;

                foreach ($items as $mhs) {

                    $totalSKS = 0;
                    $totalBobot = 0;

                    foreach ($mhs->nilais as $nilai) {

                        if (!$nilai->kelas || !$nilai->kelas->matakuliah) {
                            continue;
                        }

                        $sks = $nilai->kelas->matakuliah->sks;

                        $bobot = match ($nilai->grade) {
                            'A' => 4,
                            'B' => 3,
                            'C' => 2,
                            'D' => 1,
                            default => 0,
                        };

                        $totalSKS += $sks;
                        $totalBobot += $bobot * $sks;
                    }

                    $ipk = $totalSKS > 0 ? $totalBobot / $totalSKS : 0;

                    $totalIPK += $ipk;
                }

                return (object)[
                    'prodi' => $items->first()->prodi,
                    'jumlah_mahasiswa' => $jumlahMahasiswa,
                    'rata_ipk' => round($jumlahMahasiswa ? $totalIPK / $jumlahMahasiswa : 0, 2),
                ];
            })
            ->values();

        return view('admin.dashboard', compact(
            'mahasiswa',
            'dosen',
            'matakuliah',
            'kelas',
            'rekap'
        ));
    }
}
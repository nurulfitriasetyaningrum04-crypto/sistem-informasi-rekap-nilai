<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Mahasiswa;
use App\Models\Kelas;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | TAMPIL DATA NILAI (ADMIN)
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $nilais = Nilai::with(['mahasiswa','kelas.matakuliah'])
            ->latest()
            ->paginate(10); // 🔥 FIX: pagination

        return view('admin.nilai.index', compact('nilais'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM INPUT
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $mahasiswa = Mahasiswa::all();
        $kelas     = Kelas::with('matakuliah')->get();

        return view('admin.nilai.create', compact('mahasiswa','kelas'));
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN NILAI
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'kelas_id'     => 'required|exists:kelas,id',
            'nilai_tugas'  => 'required|numeric|min:0|max:100',
            'nilai_kuis'   => 'required|numeric|min:0|max:100',
            'responsi1'    => 'nullable|numeric|min:0|max:100',
            'responsi2'    => 'nullable|numeric|min:0|max:100',
            'nilai_uts'    => 'required|numeric|min:0|max:100',
            'nilai_uas'    => 'required|numeric|min:0|max:100',
        ]);

        // DEFAULT VALUE
        $tugas = $request->nilai_tugas;
        $kuis  = $request->nilai_kuis;
        $r1    = $request->responsi1 ?? 0;
        $r2    = $request->responsi2 ?? 0;
        $uts   = $request->nilai_uts;
        $uas   = $request->nilai_uas;

        // HITUNG NILAI AKHIR
        $nilai_akhir =
            ($tugas * 0.20) +
            ($kuis  * 0.10) +
            ($r1    * 0.10) +
            ($r2    * 0.10) +
            ($uts   * 0.25) +
            ($uas   * 0.25);

        // HITUNG GRADE
        $grade = $this->hitungGrade($nilai_akhir);

        // SIMPAN / UPDATE
        Nilai::updateOrCreate(
            [
                'mahasiswa_id' => $request->mahasiswa_id,
                'kelas_id'     => $request->kelas_id
            ],
            [
                'nilai_tugas'  => $tugas,
                'nilai_kuis'   => $kuis,
                'responsi1'    => $r1,
                'responsi2'    => $r2,
                'nilai_uts'    => $uts,
                'nilai_uas'    => $uas,
                'nilai_akhir'  => round($nilai_akhir, 2),
                'grade'        => $grade,
                'status'       => 'terbuka'
            ]
        );

        return redirect()->back()->with('success','Nilai berhasil disimpan');
    }

    /*
    |--------------------------------------------------------------------------
    | HITUNG GRADE
    |--------------------------------------------------------------------------
    */
    private function hitungGrade($nilai)
    {
        if ($nilai >= 85) return 'A';
        elseif ($nilai >= 70) return 'B';
        elseif ($nilai >= 55) return 'C';
        elseif ($nilai >= 40) return 'D';
        else return 'E';
    }

    /*
    |--------------------------------------------------------------------------
    | KONVERSI GRADE KE BOBOT
    |--------------------------------------------------------------------------
    */
    public static function bobotGrade($grade)
    {
        return match($grade) {
            'A' => 4,
            'B' => 3,
            'C' => 2,
            'D' => 1,
            default => 0,
        };
    }
}
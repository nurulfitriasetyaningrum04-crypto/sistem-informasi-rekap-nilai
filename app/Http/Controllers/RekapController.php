<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nilai;
use Barryvdh\DomPDF\Facade\Pdf;

class RekapController extends Controller
{
    /**
     * Generate Tahun Akademik Otomatis
     */
    private function generateTahunAkademik()
    {
        $bulan = now()->month;
        $tahun = now()->year;

        if ($bulan >= 7) {
            return $tahun . '/' . ($tahun + 1);
        }

        return ($tahun - 1) . '/' . $tahun;
    }

    /**
     * Mengambil Data Rekap Nilai
     */
    private function getData()
    {
        return Nilai::with([
                'mahasiswa',
                'kelas.matakuliah'
            ])
            ->join('mahasiswas', 'nilais.mahasiswa_id', '=', 'mahasiswas.id')
            ->orderBy('mahasiswas.nim', 'asc')
            ->select('nilais.*')
            ->get();
    }

    /**
     * Halaman Rekap Nilai
     */
    public function index()
    {
        $nilais = $this->getData();

        return view('admin.rekap.index', compact('nilais'));
    }

    /**
     * Export PDF Rekap Nilai
     */
    public function cetak()
    {
        set_time_limit(300);

        $nilais = $this->getData();
        $tahun  = $this->generateTahunAkademik();

        $pdf = Pdf::loadView(
                'admin.export.pdf',
                compact('nilais', 'tahun')
            )
            ->setPaper('A4', 'landscape');

        return $pdf->download('rekap_nilai_mahasiswa.pdf');
    }
}
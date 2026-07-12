<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    /* ================= HELPER ================= */

    private function getData($request)
    {
        $query = Nilai::with([
            'mahasiswa',
            'kelas' => function ($q) {
                $q->with('matakuliah');
            }
        ]);

        if($request->search){
            $query->whereHas('mahasiswa', function($q) use ($request){
                $q->where('nama','like','%'.$request->search.'%');
            });
        }

        if($request->matkul){
            $query->whereHas('kelas.matakuliah', function($q) use ($request){
                $q->where('id',$request->matkul);
            });
        }

        return $query->orderByDesc('nilai_akhir')->get();
    }

    // 🔥 AUTO GENERATE TAHUN AKADEMIK
    private function generateTahunAkademik()
    {
        $bulan = now()->month;
        $tahun = now()->year;

        // Juli ke atas = tahun akademik baru
        if ($bulan >= 7) {
            return $tahun . '/' . ($tahun + 1);
        } else {
            return ($tahun - 1) . '/' . $tahun;
        }
    }

    /* ================= PDF DOSEN ================= */
    public function exportPdfDosen(Request $request)
    {
        $nilais = $this->getData($request);
        $tahun  = $this->generateTahunAkademik();

        $pdf = Pdf::loadView('dosen.pdf_nilai', compact('nilais','tahun'))
            ->setPaper('A4','landscape');

        return $pdf->download('rekap_nilai_dosen.pdf');
    }

    /* ================= PDF ADMIN ================= */
    public function exportPdf(Request $request)
    {
        $nilais = $this->getData($request);
        $tahun  = $this->generateTahunAkademik();

        $pdf = Pdf::loadView('admin.export.pdf', compact('nilais','tahun'))
            ->setPaper('A4','landscape');

        return $pdf->download('rekap_nilai_admin.pdf');
    }

    /* ================= EXCEL DOSEN ================= */
    public function exportExcelDosen(Request $request)
    {
        $nilais = $this->getData($request);

        $filename = 'rekap_nilai_dosen.xls';
        $content = view('dosen.excel_nilai', compact('nilais'))->render();

        return response($content)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', "attachment; filename=\"$filename\"");
    }

    /* ================= EXCEL ADMIN ================= */
public function exportExcel(Request $request)
{
    $nilais = $this->getData($request);
    $tahun  = $this->generateTahunAkademik();

    // Urutkan berdasarkan NIM hanya untuk Excel Admin
    $nilais = $nilais->sortBy(function ($item) {
        return optional($item->mahasiswa)->nim;
    });

    $filename = 'rekap_nilai_admin.xls';

    $content = view('admin.export.excel', compact(
        'nilais',
        'tahun'
    ))->render();

    return response($content)
        ->header('Content-Type', 'application/vnd.ms-excel')
        ->header('Content-Disposition', "attachment; filename=\"$filename\"");
}
};
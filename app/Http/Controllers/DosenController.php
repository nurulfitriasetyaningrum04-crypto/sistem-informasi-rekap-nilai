<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dosen;
use App\Models\Nilai;
use App\Models\Mahasiswa;
use App\Models\Kelas;
use App\Models\MataKuliah;
use Barryvdh\DomPDF\Facade\Pdf;

class DosenController extends Controller
{
    /* ================= ADMIN DOSEN ================= */

    public function index(Request $request)
    {
        $dosens = Dosen::when($request->search, function ($q) use ($request) {
                $q->where('nip','like','%'.$request->search.'%')
                    ->orWhere('nama','like','%'.$request->search.'%')
                    ->orWhere('prodi','like','%'.$request->search.'%');
            })
            ->latest()
            ->paginate(10);

        return view('admin.dosen.index', compact('dosens'));
    }

    public function create()
    {
        return view('admin.dosen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip'   => 'required|unique:dosens,nip',
            'nama'  => 'required|string|max:100',
            'prodi' => 'required|string|max:100',
        ]);

        Dosen::create($request->only('nip','nama','prodi'));

        return redirect()->route('admin.dosen.index')
            ->with('success','Data dosen berhasil ditambahkan');
    }

    public function edit($id)
    {
        $dosen = Dosen::findOrFail($id);
        return view('admin.dosen.edit', compact('dosen'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nip'   => 'required',
            'nama'  => 'required|string|max:100',
            'prodi' => 'required|string|max:100',
        ]);

        $dosen = Dosen::findOrFail($id);
        $dosen->update($request->only('nip','nama','prodi'));

        return redirect()->route('admin.dosen.index')
            ->with('success','Data dosen berhasil diperbarui');
    }

    public function destroy($id)
    {
        $dosen = Dosen::findOrFail($id);
        $dosen->delete();

        return redirect()->route('admin.dosen.index')
            ->with('success','Data dosen berhasil dihapus');
    }

    /* ================= DASHBOARD ================= */

    public function dashboard()
    {
        return view('dosen.dashboard', [
            'jumlahMahasiswa'  => Mahasiswa::count(),
            'jumlahKelas'      => Kelas::count(),
            'jumlahNilai'      => Nilai::count(),
            'jumlahMatakuliah' => MataKuliah::count()
        ]);
    }

    /* ================= INPUT NILAI ================= */

    public function input(Request $request)
    {
        $nilaiExisting = null;

        if ($request->mahasiswa_id && $request->kelas_id) {
            $nilaiExisting = Nilai::where('mahasiswa_id', $request->mahasiswa_id)
                ->where('kelas_id', $request->kelas_id)
                ->first();
        }

        return view('dosen.input_nilai', [
            'mahasiswa'      => Mahasiswa::orderBy('nama')->get(),
            'kelas'          => Kelas::with('matakuliah')->get(),
            'nilaiExisting'  => $nilaiExisting
        ]);
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'kelas_id'     => 'required|exists:kelas,id',
            'nilai_tugas'  => 'required|numeric|min:0|max:100',
            'nilai_kuis'   => 'required|numeric|min:0|max:100',
            'nilai_uts'    => 'required|numeric|min:0|max:100',
            'nilai_uas'    => 'required|numeric|min:0|max:100',
            'responsi1'    => 'nullable|numeric|min:0|max:100',
            'responsi2'    => 'nullable|numeric|min:0|max:100',
        ]);

        $r1 = $request->responsi1 ?? 0;
        $r2 = $request->responsi2 ?? 0;

        $existing = Nilai::where('mahasiswa_id', $request->mahasiswa_id)
            ->where('kelas_id', $request->kelas_id)
            ->first();

        if ($existing && $existing->status === 'terkunci') {
            return back()->with('error','Nilai sudah terkunci!');
        }

        $nilai_akhir =
            ($request->nilai_tugas * 0.20) +
            ($r1 * 0.05) +
            ($r2 * 0.05) +
            ($request->nilai_kuis * 0.10) +
            ($request->nilai_uts * 0.30) +
            ($request->nilai_uas * 0.30);

        $grade = match(true) {
            $nilai_akhir >= 85 => 'A',
            $nilai_akhir >= 70 => 'B',
            $nilai_akhir >= 55 => 'C',
            $nilai_akhir >= 40 => 'D',
            default => 'E'
        };

        Nilai::updateOrCreate(
            [
                'mahasiswa_id' => $request->mahasiswa_id,
                'kelas_id'     => $request->kelas_id
            ],
            [
                'nilai_tugas' => $request->nilai_tugas,
                'responsi1'   => $r1,
                'responsi2'   => $r2,
                'nilai_kuis'  => $request->nilai_kuis,
                'nilai_uts'   => $request->nilai_uts,
                'nilai_uas'   => $request->nilai_uas,
                'nilai_akhir' => round($nilai_akhir,2),
                'grade'       => $grade,
                'status'      => 'terbuka'
            ]
        );

        return back()->with('success','Nilai berhasil disimpan');
    }

    /* ================= REKAP NILAI ================= */

    public function rekap(Request $request)
    {
        $query = Nilai::with(['mahasiswa','kelas.matakuliah'])
            ->orderByDesc('nilai_akhir');

        if($request->search){
            $query->whereHas('mahasiswa', function($q) use ($request){
                $q->where('nama','like','%'.$request->search.'%');
            });
        }

        if($request->matkul){
            $query->whereHas('kelas.matakuliah', function($q) use ($request){
                $q->where('id', $request->matkul);
            });
        }

        $nilai = $query->paginate(10);
        $matkuls = MataKuliah::all();

        return view('dosen.rekap_nilai', compact('nilai','matkuls'));
    }

    public function editNilai($id)
    {
        $nilai = Nilai::findOrFail($id);

        return view('dosen.input_nilai', [
            'nilai'      => $nilai,
            'mahasiswa'  => Mahasiswa::orderBy('nama')->get(),
            'kelas'      => Kelas::with('matakuliah')->get()
        ]);
    }

    /* ================= LOCK SYSTEM ================= */

    public function kunci()
    {
        Nilai::query()->update(['status' => 'terkunci']);
        return back()->with('success','Semua nilai dikunci');
    }

    public function bukaKunci()
    {
        Nilai::query()->update(['status' => 'terbuka']);
        return back()->with('success','Semua nilai dibuka');
    }

   /* ================= GRAFIK ================= */

    public function grafik()
    {
        $nilais = Nilai::with('mahasiswa')
            ->join('mahasiswas', 'nilais.mahasiswa_id', '=', 'mahasiswas.id')
            ->orderBy('mahasiswas.nim', 'asc')
            ->select('nilais.*')
            ->take(60)
            ->get();

        return view('dosen.grafik', [
            'labels' => $nilais->map(function ($n) {
                return optional($n->mahasiswa)->nama.' - '.optional(optional($n->kelas)->matakuliah)->nama_mk;
            })->toArray(),

            'data' => $nilais->map(function ($n) {
                return (float) $n->nilai_akhir;
            })->toArray()
        ]);
    }

    /* ================= EXPORT EXCEL ================= */

    public function exportExcel(Request $request)
    {
        $query = Nilai::with(['mahasiswa','kelas.matakuliah']);

        if($request->search){
            $query->whereHas('mahasiswa', function($q) use ($request){
                $q->where('nama','like','%'.$request->search.'%');
            });
        }

        if($request->matkul){
            $query->whereHas('kelas.matakuliah', function($q) use ($request){
                $q->where('id', $request->matkul);
            });
        }

        $data = $query->get();

        return response()->streamDownload(function() use ($data){

            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Mahasiswa','Mata Kuliah','Tugas','Kuis','UTS','UAS','Nilai Akhir','Grade'
            ]);

            foreach($data as $n){
                fputcsv($handle, [
                    $n->mahasiswa->nama ?? '-',
                    $n->kelas->matakuliah->nama_mk ?? '-',
                    $n->nilai_tugas,
                    $n->nilai_kuis,
                    $n->nilai_uts,
                    $n->nilai_uas,
                    $n->nilai_akhir,
                    $n->grade
                ]);
            }

            fclose($handle);

        }, 'rekap_nilai.csv');
    }

    /* ================= EXPORT PDF ================= */

    public function exportPdf(Request $request)
    {
        $query = Nilai::with(['mahasiswa','kelas.matakuliah']);

        if($request->search){
            $query->whereHas('mahasiswa', function($q) use ($request){
                $q->where('nama','like','%'.$request->search.'%');
            });
        }

        if($request->matkul){
            $query->whereHas('kelas.matakuliah', function($q) use ($request){
                $q->where('id', $request->matkul);
            });
        }

        $data = $query->get();

        $pdf = Pdf::loadView('dosen.pdf_nilai', compact('data'))
                    ->setPaper('A4', 'landscape');

        return $pdf->download('rekap_nilai.pdf');
    }
}

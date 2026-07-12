<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Nilai;
use App\Models\Kelas;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $mahasiswa = Mahasiswa::when($request->search, function ($q) use ($request) {
                $q->where('nim','like','%'.$request->search.'%')
                    ->orWhere('nama','like','%'.$request->search.'%')
                    ->orWhere('prodi','like','%'.$request->search.'%')
                    ->orWhere('angkatan','like','%'.$request->search.'%');
            })
            ->orderBy('nim', 'asc')
            ->paginate(10);

        return view('admin.mahasiswa.index', compact('mahasiswa'));
    }

    public function create()
    {
        return view('admin.mahasiswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswas,nim',
            'nama' => 'required|string|max:100',
            'prodi' => 'required|string|max:100',
            'angkatan' => 'required|digits:4'
        ]);

        Mahasiswa::create($request->only('nim','nama','prodi','angkatan'));

        return redirect()->route('admin.mahasiswa.index')
            ->with('success','Data mahasiswa berhasil ditambahkan');
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('admin.mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nim' => 'required',
            'nama' => 'required|string|max:100',
            'prodi' => 'required|string|max:100',
            'angkatan' => 'required|digits:4'
        ]);

        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->update($request->only('nim','nama','prodi','angkatan'));

        return redirect()->route('admin.mahasiswa.index')
            ->with('success','Data mahasiswa berhasil diperbarui');
    }

    public function destroy($id)
    {
        Mahasiswa::findOrFail($id)->delete();

        return redirect()->route('admin.mahasiswa.index')
            ->with('success','Data mahasiswa berhasil dihapus');
    }

    public function dashboard()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(!$mahasiswa, 403, 'Data mahasiswa tidak ditemukan');

        $nilai = $mahasiswa->nilais()->with('kelas.matakuliah')->get();

        return view('mahasiswa.dashboard', [
            'mahasiswa' => $mahasiswa,
            'nilai' => $nilai,
            'totalKelas' => $nilai->count(),
            'nilaiTertinggi' => $nilai->max('nilai_akhir') ?? 0,
            'nilaiTerendah' => $nilai->min('nilai_akhir') ?? 0,
            'rataRata' => $nilai->avg('nilai_akhir') ?? 0,
        ]);
    }

    public function profil()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(!$mahasiswa, 403);

        return view('mahasiswa.profil', compact('mahasiswa'));
    }

    public function nilai()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(!$mahasiswa, 403);

        $nilai = $mahasiswa->nilais()->with('kelas.matakuliah')->get();

        $hasil = $this->hitungIP($nilai);

        return view('mahasiswa.daftar_nilai', [
            'mahasiswa' => $mahasiswa,
            'nilai' => $nilai,
            'ipk' => $hasil['ip']
        ]);
    }

    public function nilaiDetail($kelas_id)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(!$mahasiswa, 403);

        $nilai = Nilai::where('mahasiswa_id', $mahasiswa->id)
            ->where('kelas_id', $kelas_id)
            ->first();

        $kelas = Kelas::with('matakuliah')->findOrFail($kelas_id);

        $semesterText = $this->formatSemester($kelas->semester, $kelas->tahun_ajaran);

        return view('mahasiswa.nilai', compact('nilai','kelas','semesterText'));
    }

    // ✅ FINAL FIX DI SINI
    private function formatSemester($semester, $tahunAjaran)
    {
        // Jika data kosong → auto generate
        if (!$semester || !$tahunAjaran) {
            $bulan = date('n');
            $tahun = date('Y');

            if ($bulan >= 8) {
                return "Semester Ganjil $tahun/" . ($tahun + 1);
            } else {
                return "Semester Genap " . ($tahun - 1) . "/$tahun";
            }
        }

        // Jika data ada → pakai dari database
        $jenis = ($semester % 2 == 1) ? 'Ganjil' : 'Genap';

        return "Semester $jenis $tahunAjaran";
    }

    public function khs(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(!$mahasiswa, 403);

        $semester = $request->semester ?? 1;

        $nilai = $mahasiswa->nilais()
            ->with('kelas.matakuliah')
            ->whereHas('kelas', fn($q) => $q->where('semester', $semester))
            ->get();

        $ips = $this->hitungIP($nilai);
        $ipk = $this->hitungIP($mahasiswa->nilais()->with('kelas.matakuliah')->get());

        return view('mahasiswa.khs', [
            'mahasiswa' => $mahasiswa,
            'nilai' => $nilai,
            'semester' => $semester,
            'totalSKS' => $ips['sks'],
            'ipSemester' => $ips['ip'],
            'ipk' => $ipk['ip'],
        ]);
    }

    public function exportPdf($semester)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(!$mahasiswa, 403);

        $nilai = $mahasiswa->nilais()
            ->with('kelas.matakuliah')
            ->whereHas('kelas', fn($q) => $q->where('semester', $semester))
            ->get();

        $ips = $this->hitungIP($nilai);
        $ipk = $this->hitungIP(
            $mahasiswa->nilais()
                ->with('kelas.matakuliah')
                ->get()
        );

        // Menentukan Tahun Akademik secara otomatis
        $sekarang = now();

        if ($sekarang->month >= 8) {
            $tahunAkademik = $sekarang->year . '/' . ($sekarang->year + 1);
        } else {
            $tahunAkademik = ($sekarang->year - 1) . '/' . $sekarang->year;
        }

        return Pdf::loadView('mahasiswa.pdf.khs', [
            'nilai'          => $nilai,
            'mahasiswa'      => $mahasiswa,
            'semester'       => $semester,
            'tahunAkademik'  => $tahunAkademik,
            'totalSKS'       => $ips['sks'],
            'ipSemester'     => $ips['ip'],
            'ipk'            => $ipk['ip'],
        ])->download('KHS_' . $semester . '.pdf');
    }

    private function hitungIP($nilai)
    {
        $totalSKS = 0;
        $totalBobot = 0;

        foreach ($nilai as $n) {
            if (!$n->kelas || !$n->kelas->matakuliah) continue;

            $sks = $n->kelas->matakuliah->sks ?? 0;

            $bobot = match ($n->grade) {
                'A' => 4,
                'B' => 3,
                'C' => 2,
                'D' => 1,
                default => 0,
            };

            $totalSKS += $sks;
            $totalBobot += $bobot * $sks;
        }

        return [
            'ip' => $totalSKS > 0 ? round($totalBobot / $totalSKS, 2) : 0,
            'sks' => $totalSKS
        ];
    }
};
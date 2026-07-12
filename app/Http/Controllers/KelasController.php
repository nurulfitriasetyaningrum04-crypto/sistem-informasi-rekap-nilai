<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\MataKuliah;
use App\Models\Dosen;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | TAMPIL DATA KELAS
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $kelas = Kelas::with(['matakuliah','dosen'])
            ->when($request->search, function ($q) use ($request) {
                $q->where('nama_kelas','like','%'.$request->search.'%')
                ->orWhereHas('matakuliah', function($q2) use ($request){
                    $q2->where('nama_mk','like','%'.$request->search.'%');
                })
                ->orWhereHas('dosen', function($q3) use ($request){
                    $q3->where('nama','like','%'.$request->search.'%');
                });
            })
            ->orderBy('nama_kelas', 'asc')
            ->paginate(10);

        return view('admin.kelas.index', compact('kelas'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH KELAS
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $matakuliah = MataKuliah::all();
        $dosen      = Dosen::all();

        return view('admin.kelas.create', compact('matakuliah','dosen'));
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN DATA
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas'     => 'required|string|max:50',
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'dosen_id'       => 'required|exists:dosens,id'
        ]);

        Kelas::create([
            'nama_kelas'     => $request->nama_kelas,
            'mata_kuliah_id' => $request->mata_kuliah_id,
            'dosen_id'       => $request->dosen_id
        ]);

        return redirect()->route('admin.kelas.index')
            ->with('success','Data kelas berhasil ditambahkan');
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $kelas      = Kelas::findOrFail($id);
        $matakuliah = MataKuliah::all();
        $dosen      = Dosen::all();

        return view('admin.kelas.edit', compact('kelas','matakuliah','dosen'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE DATA
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kelas'     => 'required|string|max:50',
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'dosen_id'       => 'required|exists:dosens,id'
        ]);

        $kelas = Kelas::findOrFail($id);

        $kelas->update([
            'nama_kelas'     => $request->nama_kelas,
            'mata_kuliah_id' => $request->mata_kuliah_id,
            'dosen_id'       => $request->dosen_id
        ]);

        return redirect()->route('admin.kelas.index')
            ->with('success','Data kelas berhasil diperbarui');
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS DATA
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();

        return redirect()->route('admin.kelas.index')
            ->with('success','Data kelas berhasil dihapus');
    }
}
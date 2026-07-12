<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | TAMPILKAN DATA MATA KULIAH
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $matakuliah = MataKuliah::when($request->search, function ($q) use ($request) {
                $q->where('kode_mk','like','%'.$request->search.'%')
                ->orWhere('nama_mk','like','%'.$request->search.'%')
                ->orWhere('sks','like','%'.$request->search.'%');
            })
            ->orderBy('kode_mk', 'asc')
            ->paginate(10);

        return view('admin.matakuliah.index', compact('matakuliah'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('admin.matakuliah.create');
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN DATA
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'kode_mk' => 'required|unique:mata_kuliahs,kode_mk',
            'nama_mk' => 'required|string|max:100',
            'sks'     => 'required|numeric|min:1|max:6'
        ]);

        MataKuliah::create([
            'kode_mk' => $request->kode_mk,
            'nama_mk' => $request->nama_mk,
            'sks'     => $request->sks
        ]);

        return redirect()->route('admin.matakuliah.index')
            ->with('success','Data mata kuliah berhasil ditambahkan');
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $matakuliah = MataKuliah::findOrFail($id);

        return view('admin.matakuliah.edit', compact('matakuliah'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE DATA
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_mk' => 'required',
            'nama_mk' => 'required|string|max:100',
            'sks'     => 'required|numeric|min:1|max:6'
        ]);

        $matakuliah = MataKuliah::findOrFail($id);

        $matakuliah->update([
            'kode_mk' => $request->kode_mk,
            'nama_mk' => $request->nama_mk,
            'sks'     => $request->sks
        ]);

        return redirect()->route('admin.matakuliah.index')
            ->with('success','Data mata kuliah berhasil diperbarui');
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS DATA
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $matakuliah = MataKuliah::findOrFail($id);
        $matakuliah->delete();

        return redirect()->route('admin.matakuliah.index')
            ->with('success','Data mata kuliah berhasil dihapus');
    }
}
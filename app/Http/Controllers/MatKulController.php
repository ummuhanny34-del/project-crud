<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MatKulController extends Controller
{
    /**
     * Menampilkan semua data mata kuliah
     */
    public function index()
    {
        $matakuliahs = MataKuliah::all();
        return view('matakuliah.index', compact('matakuliahs'));
    }

    /**
     * Menampilkan form tambah data
     */
    public function create()
    {
        return view('matakuliah.create');
    }

    /**
     * Menyimpan data baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_mk' => 'required|unique:mata_kuliahs,kode_mk|max:10',
            'nama_mk' => 'required|max:100',
            'sks' => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:8'
        ]);

        MataKuliah::create($request->all());

        return redirect()->route('matakuliah.index')
            ->with('success', 'Data mata kuliah berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail data
     */
    public function show($kode_mk)
    {
        $matakuliah = MataKuliah::findOrFail($kode_mk);
        return view('matakuliah.show', compact('matakuliah'));
    }

    /**
     * Menampilkan form edit data
     */
    public function edit($kode_mk)
    {
        $matakuliah = MataKuliah::findOrFail($kode_mk);
        return view('matakuliah.edit', compact('matakuliah'));
    }

    /**
     * Mengupdate data
     */
    public function update(Request $request, $kode_mk)
    {
        $request->validate([
            'nama_mk' => 'required|max:100',
            'sks' => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:8'
        ]);

        $matakuliah = MataKuliah::findOrFail($kode_mk);
        $matakuliah->update($request->all());

        return redirect()->route('matakuliah.index')
            ->with('success', 'Data mata kuliah berhasil diperbarui!');
    }

    /**
     * Menghapus data
     */
    public function destroy($kode_mk)
    {
        $matakuliah = MataKuliah::findOrFail($kode_mk);
        $matakuliah->delete();

        return redirect()->route('matakuliah.index')
            ->with('success', 'Data mata kuliah berhasil dihapus!');
    }
}
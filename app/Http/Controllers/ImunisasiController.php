<?php

namespace App\Http\Controllers;

use App\Models\Imunisasi;
use App\Models\JenisImun;
use Illuminate\Http\Request;

class ImunisasiController extends Controller
{
    public function index()
    {
        $imunisasis = Imunisasi::with('jenis')->get();
        return view('imunisasi.index', compact('imunisasis')); // Konsisten dengan nama folder
    }

    public function create()
    {
        $imunisasi = new Imunisasi();
        $jenis = JenisImun::all();
        return view('imunisasi.form', compact('imunisasi','jenis')); // Konsisten dengan nama folder
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nama_ibu' => 'required',
            'nik' => 'required|numeric',
            'gender' => 'required',
            'alamat' => 'required',
            'jadwal' => 'required|date',
            'id_jenis_imun' => 'required|integer',
        ]);

        Imunisasi::create($request->all());
        return redirect()->route('imunisasi.index')->with('success', 'Data imunisasi berhasil ditambahkan.');
    }

    public function show(Imunisasi $imunisasi)
    {
        return view('imunisasi.show', compact('imunisasi')); // Konsisten dengan nama folder
    }

    public function edit($id)
    {
        $imunisasi = Imunisasi::findOrFail($id);
        $jenis = JenisImun::all();
        return view('imunisasi.form', compact('imunisasi','jenis')); // Konsisten dengan nama folder
    }

    public function update(Request $request, Imunisasi $imunisasi)
    {
        $request->validate([
            'nama' => 'required',
            'nama_ibu' => 'required',
            'nik' => 'required|numeric',
            'gender' => 'required',
            'alamat' => 'required',
            'jadwal' => 'required|date',
            'id_jenis_imun' => 'required|integer',
        ]);

        $imunisasi->update($request->all());
        return redirect()->route('imunisasi.index')->with('success', 'Data imunisasi berhasil diperbarui.');
    }

    public function destroy(Imunisasi $imunisasi)
    {
        $imunisasi->delete();
        return redirect()->route('imunisasi.index')->with('success', 'Data imunisasi berhasil dihapus.');
    }
}

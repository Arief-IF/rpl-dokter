<?php

namespace App\Http\Controllers;

use App\Models\Konsul;
use Illuminate\Http\Request;

class KonsulController extends Controller
{
    public function index()
    {
        $konsuls = Konsul::all();
        return view('konsuls.index', compact('konsuls'));
    }

    public function create()
    {
        $konsuls = new Konsul();
        return view('konsuls.form',compact('konsuls'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'nama' => 'required',
            'usia' => 'required|integer',
            'notelp' => 'required',
            'keluhan' => 'required',
            'jadwal' => 'required|date',
        ]);

        Konsul::create($request->all());
        return redirect('konsul')->with('success', 'Data konsul berhasil ditambahkan.');
    }

    public function show(Konsul $konsul)
    {
        return view('konsuls.show', compact('konsul'));
    }

    public function edit($id)
    {
        $konsuls = Konsul::find($id)->first();
        return view('konsuls.form', compact('konsuls'));
    }

    public function update(Request $request, Konsul $konsul)
    {
        $request->validate([
            'nama' => 'required',
            'usia' => 'required|integer',
            'notelp' => 'required',
            'keluhan' => 'required',
            'jadwal' => 'required|date',
        ]);

        $konsul->update($request->all());
        return redirect('konsul')->with('success', 'Data konsul berhasil diperbarui.');
    }

    public function destroy(Konsul $konsul)
    {
        $konsul->delete();
        return redirect('konsul')->with('success', 'Data konsul berhasil dihapus.');
    }
}

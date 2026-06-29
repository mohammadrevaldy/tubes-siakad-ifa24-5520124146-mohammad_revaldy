<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Dosen;
use App\Models\Matakuliah;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwal = Jadwal::with(['dosen','matakuliah'])->get();

        return view('jadwal.index', compact('jadwal'));
    }

    public function create()
    {
        $dosen = Dosen::all();
        $matakuliah = Matakuliah::all();

        return view('jadwal.create', compact('dosen','matakuliah'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dosen_id'=>'required',
            'matakuliah_id'=>'required',
            'hari'=>'required',
            'jam'=>'required',
            'kelas'=>'required',
        ]);

        Jadwal::create($request->all());

        return redirect()->route('jadwal.index')
        ->with('success','Jadwal berhasil ditambahkan');
    }

    public function edit(Jadwal $jadwal)
    {
        $dosen = Dosen::all();
        $matakuliah = Matakuliah::all();

        return view('jadwal.edit', compact('jadwal','dosen','matakuliah'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $request->validate([
            'dosen_id'=>'required',
            'matakuliah_id'=>'required',
            'hari'=>'required',
            'jam'=>'required',
            'kelas'=>'required',
        ]);

        $jadwal->update($request->all());

        return redirect()->route('jadwal.index')
        ->with('success','Jadwal berhasil diupdate');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('jadwal.index')
        ->with('success','Jadwal berhasil dihapus');
    }
}
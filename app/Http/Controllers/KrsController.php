<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Krs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KrsController extends Controller
{

   public function index()
{
    $mahasiswa = Auth::user()->mahasiswa;

    if (!$mahasiswa) {
        return redirect()->route('dashboard')
            ->with('error', 'Data mahasiswa tidak ditemukan.');
    }

    $krs = Krs::with([
            'jadwal.dosen',
            'jadwal.matakuliah'
        ])
        ->where('mahasiswa_id', $mahasiswa->id)
        ->get();

    return view('krs.index', compact('krs'));
}

    public function create()
    {
        $jadwal = Jadwal::with([

            'dosen',
            'matakuliah'

        ])->get();

        return view('krs.create',compact('jadwal'));
    }

    public function store(Request $request)
    {

        $request->validate([

            'jadwal_id'=>'required'

        ]);

        $mahasiswa = Auth::user()->mahasiswa;

        Krs::create([

            'mahasiswa_id'=>$mahasiswa->id,
            'jadwal_id'=>$request->jadwal_id

        ]);

        return redirect()

        ->route('krs.index')

        ->with('success','KRS berhasil ditambahkan');
    }

    public function destroy(Krs $krs)
    {

        $krs->delete();

        return redirect()

        ->route('krs.index')

        ->with('success','KRS berhasil dihapus');
    }

}
<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;


class MahasiswaController extends Controller
{


public function index()
{

    $mahasiswas = Mahasiswa::all();

    return view('mahasiswa.index',compact('mahasiswas'));

}





public function create()
{

    return view('mahasiswa.create');

}





public function store(Request $request)
{

    $request->validate([

        'nim'=>'required',

        'nama_mahasiswa'=>'required',

        'jurusan'=>'required',

        'angkatan'=>'required',

    ]);



    Mahasiswa::create([


        'nim'=>$request->nim,


        'nama_mahasiswa'=>$request->nama_mahasiswa,


        'jurusan'=>$request->jurusan,


        'angkatan'=>$request->angkatan,


        'user_id'=>auth()->id(),


    ]);



    return redirect()
    ->route('mahasiswa.index')
    ->with('success','Data mahasiswa berhasil ditambahkan');


}





public function edit(Mahasiswa $mahasiswa)
{

return view('mahasiswa.edit',compact('mahasiswa'));

}





public function update(Request $request,Mahasiswa $mahasiswa)
{


$request->validate([

'nim'=>'required',

'nama_mahasiswa'=>'required'

]);



$mahasiswa->update([


'nim'=>$request->nim,

'nama_mahasiswa'=>$request->nama_mahasiswa,

'jurusan'=>$request->jurusan,

'angkatan'=>$request->angkatan


]);



return redirect()
->route('mahasiswa.index');


}







public function destroy(Mahasiswa $mahasiswa)
{


$mahasiswa->delete();



return redirect()
->route('mahasiswa.index');


}



}
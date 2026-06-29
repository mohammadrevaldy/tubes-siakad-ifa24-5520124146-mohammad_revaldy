<!DOCTYPE html>

<html>


<head>

<script src="https://cdn.tailwindcss.com"></script>

</head>


<body class="bg-red-50">


<div class="container mx-auto p-10">


<div class="bg-white p-8 rounded-3xl shadow">


<h1 class="text-3xl font-bold text-red-900 mb-6">

Tambah Jadwal

</h1>



<form action="{{route('jadwal.store')}}"
method="POST">


@csrf



<select name="dosen_id"
class="border p-3 w-full mb-4">


<option>Pilih Dosen</option>


@foreach($dosen as $d)


<option value="{{$d->id}}">

{{$d->nama_dosen}}

</option>


@endforeach


</select>





<select name="matakuliah_id"
class="border p-3 w-full mb-4">


<option>Pilih Mata Kuliah</option>



@foreach($matakuliah as $m)


<option value="{{$m->id}}">

{{$m->nama_mk}}

</option>


@endforeach



</select>





<input

name="hari"

placeholder="Hari"

class="border p-3 w-full mb-4">





<input

type="time"

name="jam"

class="border p-3 w-full mb-4">





<input

name="kelas"

placeholder="Kelas"

class="border p-3 w-full mb-4">





<button

class="bg-red-900 text-white px-6 py-3 rounded-xl">


Simpan


</button>



</form>


</div>


</div>


</body>

</html>
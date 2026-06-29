<!DOCTYPE html>

<html>

<head>

<script src="https://cdn.tailwindcss.com"></script>

</head>


<body class="bg-red-50">


<div class="container mx-auto p-10">


<h1 class="text-4xl font-bold text-red-900 mb-5">

Data Mata Kuliah

</h1>



<a href="{{route('matakuliah.create')}}"
class="bg-red-900 text-white px-5 py-3 rounded-xl">

+ Tambah MK

</a>



<table class="w-full bg-white mt-6 rounded-xl">


<tr class="bg-red-900 text-white">


<th class="p-3">Kode</th>

<th>Nama</th>

<th>SKS</th>

<th>Semester</th>

<th>Aksi</th>


</tr>



@foreach($matakuliah as $mk)


<tr class="text-center border">


<td>{{$mk->kode_mk}}</td>

<td>{{$mk->nama_mk}}</td>

<td>{{$mk->sks}}</td>

<td>{{$mk->semester}}</td>



<td>


<form action="{{route('matakuliah.destroy',$mk->id)}}"
method="POST">


@csrf

@method('DELETE')


<button
class="bg-red-700 text-white px-3 py-2 rounded">


Hapus

</button>


</form>



</td>


</tr>



@endforeach


</table>



</div>


</body>

</html>
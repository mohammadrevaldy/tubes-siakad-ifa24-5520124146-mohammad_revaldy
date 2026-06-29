<!DOCTYPE html>

<html>

<head>

<title>Data Mahasiswa</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>


<body class="bg-red-50">


<div class="container mx-auto p-10">


<h1 class="text-4xl font-bold text-red-900 mb-8">

Data Mahasiswa

</h1>



<a href="{{route('mahasiswa.create')}}"

class="bg-red-900 text-white px-5 py-3 rounded">

+ Tambah Mahasiswa

</a>



<div class="bg-white mt-8 rounded-xl shadow">


<table class="w-full">


<thead class="bg-red-900 text-white">


<tr>

<th class="p-4">No</th>

<th class="p-4">NIM</th>

<th class="p-4">Nama</th>

<th class="p-4">Jurusan</th>

<th class="p-4">Angkatan</th>

<th class="p-4">Aksi</th>


</tr>


</thead>



<tbody>


@foreach($mahasiswas as $mhs)


<tr class="border">


<td class="p-4">

{{$loop->iteration}}

</td>


<td class="p-4">

{{$mhs->nim}}

</td>


<td class="p-4">

{{$mhs->nama_mahasiswa}}

</td>


<td class="p-4">

{{$mhs->jurusan}}

</td>


<td class="p-4">

{{$mhs->angkatan}}

</td>



<td class="p-4 flex gap-2">


<a href="{{route('mahasiswa.edit',$mhs->id)}}"

class="bg-yellow-500 text-white px-3 py-2 rounded">

Edit

</a>




<form action="{{route('mahasiswa.destroy',$mhs->id)}}"

method="POST">


@csrf

@method('DELETE')


<button

onclick="return confirm('Hapus data?')"

class="bg-red-800 text-white px-3 py-2 rounded">

Hapus

</button>


</form>



</td>


</tr>


@endforeach


</tbody>


</table>


</div>


</div>


</body>

</html>
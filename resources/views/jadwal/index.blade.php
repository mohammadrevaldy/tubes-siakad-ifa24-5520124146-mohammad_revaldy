<!DOCTYPE html>
<html>
<head>

<title>Data Jadwal</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-red-50">

<div class="container mx-auto p-10">

<div class="flex justify-between mb-8">

<h1 class="text-4xl font-bold text-red-900">

Data Jadwal

</h1>

<a href="{{ route('jadwal.create') }}"
class="bg-red-900 text-white px-5 py-3 rounded-xl">

+ Tambah Jadwal

</a>

</div>

@if(session('success'))

<div class="bg-green-100 text-green-700 p-4 rounded mb-4">

{{ session('success') }}

</div>

@endif

<div class="bg-white rounded-2xl shadow overflow-hidden">

<table class="w-full">

<thead class="bg-red-900 text-white">

<tr>

<th class="p-4">No</th>

<th>Dosen</th>

<th>Mata Kuliah</th>

<th>Hari</th>

<th>Jam</th>

<th>Kelas</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

@foreach($jadwal as $j)

<tr class="border-b hover:bg-red-50">

<td class="p-4">{{ $loop->iteration }}</td>

<td>{{ $j->dosen->nama_dosen }}</td>

<td>{{ $j->matakuliah->nama_mk }}</td>

<td>{{ $j->hari }}</td>

<td>{{ $j->jam }}</td>

<td>{{ $j->kelas }}</td>

<td class="flex gap-2 p-4">

<a href="{{ route('jadwal.edit',$j->id) }}"
class="bg-yellow-500 text-white px-4 py-2 rounded">

Edit

</a>

<form action="{{ route('jadwal.destroy',$j->id) }}"
method="POST">

@csrf
@method('DELETE')

<button
onclick="return confirm('Hapus jadwal?')"
class="bg-red-700 text-white px-4 py-2 rounded">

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
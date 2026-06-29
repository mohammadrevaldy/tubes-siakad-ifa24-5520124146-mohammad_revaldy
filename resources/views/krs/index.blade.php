<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data KRS</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-red-50">

<div class="container mx-auto px-10 py-10">

<div class="flex justify-between items-center mb-8">

<h1 class="text-4xl font-bold text-red-900">

Data KRS

</h1>

<a href="{{ route('krs.create') }}"
class="bg-red-900 text-white px-6 py-3 rounded-xl shadow hover:bg-red-800">

+ Ambil Mata Kuliah

</a>

</div>

@if(session('success'))

<div class="bg-green-100 border border-green-300 text-green-700 p-4 rounded-xl mb-5">

{{ session('success') }}

</div>

@endif

<div class="bg-white rounded-3xl shadow-lg overflow-hidden">

<table class="w-full">

<thead class="bg-red-900 text-white">

<tr>

<th class="px-5 py-4">No</th>

<th class="px-5 py-4">Mata Kuliah</th>

<th class="px-5 py-4">Dosen</th>

<th class="px-5 py-4">Hari</th>

<th class="px-5 py-4">Jam</th>

<th class="px-5 py-4">Kelas</th>

<th class="px-5 py-4">Aksi</th>

</tr>

</thead>

<tbody>

@foreach($krs as $item)

<tr class="border-b hover:bg-red-50">

<td class="px-5 py-4">

{{ $loop->iteration }}

</td>

<td class="px-5 py-4">

{{ $item->jadwal->matakuliah->nama_mk }}

</td>

<td class="px-5 py-4">

{{ $item->jadwal->dosen->nama_dosen }}

</td>

<td class="px-5 py-4">

{{ $item->jadwal->hari }}

</td>

<td class="px-5 py-4">

{{ $item->jadwal->jam }}

</td>

<td class="px-5 py-4">

{{ $item->jadwal->kelas }}

</td>

<td class="px-5 py-4">

<form action="{{ route('krs.destroy',$item->id) }}" method="POST">

@csrf
@method('DELETE')

<button
onclick="return confirm('Hapus mata kuliah?')"
class="bg-red-700 text-white px-4 py-2 rounded-lg">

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
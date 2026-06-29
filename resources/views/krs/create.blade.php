<!DOCTYPE html>
<html>

<head>

<script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-red-50">

<div class="container mx-auto p-10">

<div class="bg-white p-10 rounded-3xl shadow-lg">

<h1 class="text-4xl font-bold text-red-900 mb-8">

Ambil Mata Kuliah

</h1>

<form action="{{ route('krs.store') }}" method="POST">

@csrf

<label class="font-bold text-red-900">

Pilih Jadwal

</label>

<select
name="jadwal_id"
class="border w-full p-4 rounded-xl mt-2 mb-8">

@foreach($jadwal as $j)

<option value="{{ $j->id }}">

{{ $j->matakuliah->nama_mk }}

|

{{ $j->dosen->nama_dosen }}

|

{{ $j->hari }}

|

{{ $j->jam }}

|

{{ $j->kelas }}

</option>

@endforeach

</select>

<button
class="bg-red-900 text-white px-8 py-3 rounded-xl">

💾 Simpan

</button>

<a href="{{ route('krs.index') }}"
class="border border-red-900 text-red-900 px-8 py-3 rounded-xl ml-3">

Kembali

</a>

</form>

</div>

</div>

</body>

</html>
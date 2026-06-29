<!DOCTYPE html>

<html>

<head>

<script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-red-50">

<div class="container mx-auto p-10">

<div class="bg-white p-8 rounded-3xl shadow">

<h1 class="text-3xl font-bold text-red-900 mb-6">

Edit Jadwal

</h1>

<form action="{{ route('jadwal.update',$jadwal->id) }}"
method="POST">

@csrf
@method('PUT')

<select name="dosen_id"
class="border p-3 w-full mb-4">

@foreach($dosen as $d)

<option value="{{ $d->id }}"
{{ $jadwal->dosen_id==$d->id ? 'selected' : '' }}>

{{ $d->nama_dosen }}

</option>

@endforeach

</select>

<select name="matakuliah_id"
class="border p-3 w-full mb-4">

@foreach($matakuliah as $m)

<option value="{{ $m->id }}"
{{ $jadwal->matakuliah_id==$m->id ? 'selected' : '' }}>

{{ $m->nama_mk }}

</option>

@endforeach

</select>

<input
type="text"
name="hari"
value="{{ $jadwal->hari }}"
class="border p-3 w-full mb-4">

<input
type="time"
name="jam"
value="{{ $jadwal->jam }}"
class="border p-3 w-full mb-4">

<input
type="text"
name="kelas"
value="{{ $jadwal->kelas }}"
class="border p-3 w-full mb-4">

<button
class="bg-red-900 text-white px-6 py-3 rounded-xl w-full">

Update Jadwal

</button>

</form>

</div>

</div>

</body>

</html>
<!DOCTYPE html>

<html>

<head>

<script src="https://cdn.tailwindcss.com"></script>

</head>


<body class="bg-red-50">


<div class="container mx-auto p-10">


<div class="bg-white p-8 rounded-3xl shadow">


<h1 class="text-3xl font-bold text-red-900 mb-6">

Tambah Mata Kuliah

</h1>



<form action="{{ route('matakuliah.store') }}" method="POST">


@csrf



<label>Kode MK</label>

<input 
type="text"
name="kode_mk"
class="border w-full p-3 rounded mb-4">





<label>Nama MK</label>

<input 
type="text"
name="nama_mk"
class="border w-full p-3 rounded mb-4">





<label>SKS</label>

<input 
type="number"
name="sks"
class="border w-full p-3 rounded mb-4">





<label>Semester</label>

<input 
type="number"
name="semester"
class="border w-full p-3 rounded mb-4">





<button 
type="submit"

class="bg-red-900 text-white px-6 py-3 rounded-xl">


Simpan


</button>



</form>


</div>


</div>


</body>

</html>
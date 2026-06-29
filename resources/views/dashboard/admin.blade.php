<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin SIAKAD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-red-50">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-red-900 text-white p-6 space-y-4">

        <h1 class="text-2xl font-bold mb-6">SIAKAD</h1>

        <a href="/dashboard" class="block hover:bg-red-800 p-2 rounded">Dashboard</a>
        <a href="{{ route('dosen.index') }}" class="block hover:bg-red-800 p-2 rounded">Data Dosen</a>
        <a href="{{ route('mahasiswa.index') }}" class="block hover:bg-red-800 p-2 rounded">Mahasiswa</a>
        <a href="#" class="block hover:bg-red-800 p-2 rounded">Matakuliah</a>
        <a href="#" class="block hover:bg-red-800 p-2 rounded">KRS</a>

    </aside>

    <!-- CONTENT -->
    <main class="flex-1 p-8">

        @yield('content')

    </main>

</div>

</body>
</html>
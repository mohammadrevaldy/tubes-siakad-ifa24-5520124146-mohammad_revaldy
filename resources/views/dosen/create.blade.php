<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Jadwal</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-red-50 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-red-900 px-10 py-5 flex justify-between items-center text-white">

        <h1 class="text-3xl font-bold">
            SIAKAD
        </h1>

        <div class="font-semibold">
            Admin ▼
        </div>

    </nav>

    <div class="container mx-auto px-10 py-10">

        <!-- Breadcrumb -->
        <div class="mb-8 text-red-900">

            🏠 / Jadwal / Tambah Jadwal

        </div>

        <!-- Card -->
        <div class="bg-white rounded-3xl shadow-xl p-10 flex gap-10">

            <!-- Left -->
            <div class="w-1/3 border-r pr-10">

                <div
                    class="bg-red-900 text-white w-20 h-20 rounded-full flex items-center justify-center text-4xl">

                    📅

                </div>

                <h1 class="text-4xl font-bold text-red-900 mt-10">

                    Tambah Jadwal

                </h1>

                <div class="w-20 h-1 bg-red-900 mt-5 mb-8"></div>

                <p class="text-gray-600 text-lg">

                    Silakan isi form di samping untuk menambahkan jadwal perkuliahan.

                </p>

            </div>

            <!-- Form -->
            <div class="w-2/3">

                @if ($errors->any())

                    <div class="bg-red-100 border border-red-300 text-red-700 rounded-xl p-4 mb-5">

                        <ul>

                            @foreach ($errors->all() as $error)

                                <li>• {{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif

                <form action="{{ route('jadwal.store') }}" method="POST">

                    @csrf

                    <!-- Dosen -->
                    <div class="mb-5">

                        <label class="font-bold text-red-900">

                            Dosen *

                        </label>

                        <select name="dosen_id"
                            class="w-full mt-2 px-5 py-3 border border-red-300 rounded-xl">

                            <option value="">-- Pilih Dosen --</option>

                            @foreach($dosen as $d)

                                <option value="{{ $d->id }}">

                                    {{ $d->nama_dosen }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- Mata Kuliah -->
                    <div class="mb-5">

                        <label class="font-bold text-red-900">

                            Mata Kuliah *

                        </label>

                        <select name="matakuliah_id"
                            class="w-full mt-2 px-5 py-3 border border-red-300 rounded-xl">

                            <option value="">-- Pilih Mata Kuliah --</option>

                            @foreach($matakuliah as $m)

                                <option value="{{ $m->id }}">

                                    {{ $m->nama_mk }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- Hari -->
                    <div class="mb-5">

                        <label class="font-bold text-red-900">

                            Hari *

                        </label>

                        <input type="text"
                            name="hari"
                            placeholder="Contoh : Senin"
                            class="w-full mt-2 px-5 py-3 border border-red-300 rounded-xl">

                    </div>

                    <!-- Jam -->
                    <div class="mb-5">

                        <label class="font-bold text-red-900">

                            Jam *

                        </label>

                        <input type="time"
                            name="jam"
                            class="w-full mt-2 px-5 py-3 border border-red-300 rounded-xl">

                    </div>

                    <!-- Kelas -->
                    <div class="mb-5">

                        <label class="font-bold text-red-900">

                            Kelas *

                        </label>

                        <input type="text"
                            name="kelas"
                            placeholder="Contoh : TI-A"
                            class="w-full mt-2 px-5 py-3 border border-red-300 rounded-xl">

                    </div>

                    <div class="flex gap-5 mt-8">

                        <button type="submit"
                            class="bg-red-900 text-white px-8 py-3 rounded-xl hover:bg-red-800">

                            💾 Simpan

                        </button>

                        <a href="{{ route('jadwal.index') }}"
                            class="border border-red-900 text-red-900 px-8 py-3 rounded-xl">

                            ↩ Kembali

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <footer class="bg-red-900 text-white text-center py-5 mt-20">

        © 2025 SIAKAD - Sistem Informasi Akademik

    </footer>

</body>

</html>
<x-app-layout>

    <div class="bg-red-50 min-h-screen">

        <!-- HEADER -->
        <div class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-6 py-6">
                <h1 class="text-3xl font-bold text-red-900">Dashboard</h1>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="max-w-7xl mx-auto px-6 py-10">

            <div class="bg-white rounded-3xl shadow p-8">

                <h2 class="text-3xl font-bold text-red-800 mb-2">
                    Selamat Datang Admin
                </h2>

                <p class="text-gray-600 mb-8">
                    Anda berhasil login ke Sistem Informasi Akademik.
                </p>

                <!-- MENU GRID -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">

                    <!-- DOSEN -->
                    <a href="{{ url('/dosen') }}"
                        class="bg-red-900 text-white p-6 rounded-2xl shadow hover:scale-105 transition">
                        <h3 class="text-xl font-bold">Data Dosen</h3>
                        <p class="text-sm mt-2">Kelola data dosen</p>
                        <div class="mt-4 bg-white text-red-900 px-3 py-1 rounded-lg inline-block">
                            Lihat Data
                        </div>
                    </a>

                    <!-- MAHASISWA -->
                    <a href="{{ url('/mahasiswa') }}"
                        class="bg-white border-2 border-red-900 text-red-900 p-6 rounded-2xl shadow hover:scale-105 transition">
                        <h3 class="text-xl font-bold">Mahasiswa</h3>
                        <p class="text-sm mt-2">Kelola data mahasiswa</p>
                        <div class="mt-4 bg-red-900 text-white px-3 py-1 rounded-lg inline-block">
                            Lihat Data
                        </div>
                    </a>

                    <!-- MATA KULIAH -->
                    <a href="{{ url('/matakuliah') }}"
                        class="bg-red-800 text-white p-6 rounded-2xl shadow hover:scale-105 transition">
                        <h3 class="text-xl font-bold">Mata Kuliah</h3>
                        <p class="text-sm mt-2">Data mata kuliah</p>
                        <div class="mt-4 bg-white text-red-800 px-3 py-1 rounded-lg inline-block">
                            Lihat Data
                        </div>
                    </a>

                    <!-- JADWAL -->
                    <a href="{{ url('/jadwal') }}"
                        class="bg-red-700 text-white p-6 rounded-2xl shadow hover:scale-105 transition">
                        <h3 class="text-xl font-bold">Jadwal</h3>
                        <p class="text-sm mt-2">Jadwal perkuliahan</p>
                        <div class="mt-4 bg-white text-red-700 px-3 py-1 rounded-lg inline-block">
                            Lihat Data
                        </div>
                    </a>

                    <!-- KRS -->
                    <a href="{{ url('/krs') }}"
                        class="bg-red-600 text-white p-6 rounded-2xl shadow hover:scale-105 transition">
                        <h3 class="text-xl font-bold">KRS</h3>
                        <p class="text-sm mt-2">Kartu Rencana Studi</p>
                        <div class="mt-4 bg-white text-red-600 px-3 py-1 rounded-lg inline-block">
                            Lihat Data
                        </div>
                    </a>

                </div>

            </div>
        </div>
    </div>

</x-app-layout>
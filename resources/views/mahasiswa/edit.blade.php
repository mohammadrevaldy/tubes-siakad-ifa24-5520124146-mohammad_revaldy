<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>Tambah Mahasiswa</title>


<script src="https://cdn.tailwindcss.com"></script>


</head>



<body class="bg-red-50 min-h-screen">



<div class="container mx-auto px-10 py-10">



    <div class="bg-white rounded-3xl shadow-xl p-10">



        <h1 class="text-4xl font-bold text-red-900 mb-8">

            Tambah Data Mahasiswa

        </h1>





        <form action="{{ route('mahasiswa.store') }}" method="POST">


            @csrf






            <div class="mb-5">


                <label class="font-bold text-red-900">

                    NIM

                </label>


                <input

                type="text"

                name="nim"

                placeholder="Masukkan NIM"

                class="w-full mt-2 p-3 border border-red-300 rounded-xl focus:ring-2 focus:ring-red-900"

                >


            </div>







            <div class="mb-5">


                <label class="font-bold text-red-900">

                    Nama Mahasiswa

                </label>


                <input

                type="text"

                name="nama_mahasiswa"

                placeholder="Masukkan Nama Mahasiswa"

                class="w-full mt-2 p-3 border border-red-300 rounded-xl focus:ring-2 focus:ring-red-900"

                >


            </div>







            <div class="mb-5">


                <label class="font-bold text-red-900">

                    Jurusan

                </label>


                <input

                type="text"

                name="jurusan"

                placeholder="Masukkan Jurusan"

                class="w-full mt-2 p-3 border border-red-300 rounded-xl focus:ring-2 focus:ring-red-900"

                >


            </div>







            <div class="mb-5">


                <label class="font-bold text-red-900">

                    Angkatan

                </label>


                <input

                type="text"

                name="angkatan"

                placeholder="Masukkan Angkatan"

                class="w-full mt-2 p-3 border border-red-300 rounded-xl focus:ring-2 focus:ring-red-900"

                >


            </div>








            <div class="flex gap-4 mt-8">



                <button

                type="submit"

                class="bg-red-900 text-white px-8 py-3 rounded-xl hover:bg-red-800">


                    Simpan


                </button>






                <a href="{{ route('mahasiswa.index') }}"

                class="border border-red-900 text-red-900 px-8 py-3 rounded-xl">


                    Kembali


                </a>




            </div>





        </form>



    </div>




</div>



</body>


</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Dosen</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>


<body class="bg-red-50 min-h-screen">


<div class="container mx-auto px-8 py-10">


    <!-- Header -->

    <div class="flex justify-between items-center mb-8">


        <h1 class="text-4xl font-bold text-red-900">

            Data Dosen

        </h1>



        <a href="{{ route('dosen.create') }}"

        class="bg-red-900 text-white px-5 py-3 rounded-xl shadow hover:bg-red-800">

            + Tambah Dosen

        </a>


    </div>





    <!-- Card Table -->

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">


        <table class="w-full text-left">


            <thead class="bg-red-900 text-white">


                <tr>


                    <th class="px-6 py-4">
                        No
                    </th>


                    <th class="px-6 py-4">
                        NIDN
                    </th>


                    <th class="px-6 py-4">
                        Nama
                    </th>


                    <th class="px-6 py-4">
                        Email
                    </th>


                    <th class="px-6 py-4">
                        No HP
                    </th>


                    <th class="px-6 py-4">
                        
                    </th>


                </tr>


            </thead>





            <tbody>


            @foreach($dosens as $dosen)


                <tr class="border-b hover:bg-red-50 transition">


                    <td class="px-6 py-4">

                        {{ $loop->iteration }}

                    </td>


                    <td class="px-6 py-4">

                        {{ $dosen->nidn }}

                    </td>


                    <td class="px-6 py-4 font-semibold text-red-900">

                        {{ $dosen->nama_dosen }}

                    </td>


                    <td class="px-6 py-4">

                        {{ $dosen->email }}

                    </td>


                    <td class="px-6 py-4">

                        {{ $dosen->no_hp }}

                    </td>


                    <td class="px-6 py-4 flex gap-2">


                        <a href="{{ route('dosen.edit',$dosen->id) }}"

                        class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600">

                            Edit

                        </a>





                        <form action="{{ route('dosen.destroy',$dosen->id) }}"

                        method="POST">


                            @csrf

                            @method('DELETE')


                            <button

                            onclick="return confirm('Hapus data?')"

                            class="bg-red-700 text-white px-4 py-2 rounded-lg hover:bg-red-800">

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
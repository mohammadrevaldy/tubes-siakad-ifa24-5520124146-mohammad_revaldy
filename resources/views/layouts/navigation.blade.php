<nav x-data="{ open: false }" class="bg-red-900 border-b border-red-800">


    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between h-16">


            <div class="flex">


                <!-- Logo -->
                <div class="shrink-0 flex items-center">

                    <a href="{{ route('dashboard') }}">

                        <x-application-logo 
                        class="block h-9 w-auto fill-current text-white" />

                    </a>

                </div>


    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between h-16">


            <div class="flex">


                <!-- Logo -->
                <div class="shrink-0 flex items-center">

                    <a href="{{ route('dashboard') }}">

                        <x-application-logo 
                        class="block h-9 w-auto fill-current text-white" />

                    </a>

                </div>




              <!-- Navigation Links -->
<div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

    <!-- Dashboard -->
    <x-nav-link
        :href="route('dashboard')"
        :active="request()->routeIs('dashboard')"
        class="!text-white hover:!text-red-200">
        Dashboard
    </x-nav-link>

    <!-- Data Dosen -->
    <x-nav-link
        :href="route('dosen.index')"
        :active="request()->routeIs('dosen.*')"
        class="!text-white hover:!text-red-200">
        Data Dosen
    </x-nav-link>

    <!-- Mahasiswa -->
    <x-nav-link
        :href="route('mahasiswa.index')"
        :active="request()->routeIs('mahasiswa.*')"
        class="!text-white hover:!text-red-200">
        Mahasiswa
    </x-nav-link>

    <!-- Mata Kuliah -->
    <x-nav-link
        :href="route('matakuliah.index')"
        :active="request()->routeIs('matakuliah.*')"
        class="!text-white hover:!text-red-200">
        Data Kuliah
    </x-nav-link>

    <!-- Jadwal -->
    <x-nav-link
        :href="route('jadwal.index')"
        :active="request()->routeIs('jadwal.*')"
        class="!text-white hover:!text-red-200">
        Data Jadwal
    </x-nav-link>

    <!-- KRS -->
    <x-nav-link
        :href="route('krs.index')"
        :active="request()->routeIs('krs.*')"
        class="!text-white hover:!text-red-200">
        Data KRS
    </x-nav-link>

</div>







            <!-- Settings Dropdown -->

            <div class="hidden sm:flex sm:items-center sm:ms-6">


                <x-dropdown align="right" width="48">


                    <x-slot name="trigger">


                        <button 
                        class="inline-flex items-center px-4 py-2 
                        rounded-xl 
                        bg-white 
                        text-red-900
                        font-semibold
                        hover:bg-red-100">


                            <div>

                                {{ Auth::user()->name }}

                            </div>



                            <div class="ms-2">


                                <svg 
                                class="fill-current h-4 w-4" 
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 20 20">


                                <path 
                                fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd" />


                                </svg>


                            </div>


                        </button>


                    </x-slot>





                    <x-slot name="content">


                        <!-- Logout -->


                        <form method="POST" action="{{ route('logout') }}">


                            @csrf



                            <x-dropdown-link 
                            :href="route('logout')"

                            onclick="event.preventDefault();
                            this.closest('form').submit();">


                                {{ __('Log Out') }}


                            </x-dropdown-link>


                        </form>



                    </x-slot>



                </x-dropdown>



            </div>







            <!-- Hamburger Mobile -->


            <div class="-me-2 flex items-center sm:hidden">


                <button 
                @click="open = ! open"
                class="inline-flex items-center justify-center p-2 
                rounded-md text-white hover:bg-red-800">


                    <svg 
                    class="h-6 w-6"
                    stroke="currentColor"
                    fill="none"
                    viewBox="0 0 24 24">


                        <path 
                        :class="{'hidden': open, 'inline-flex': ! open }"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"/>



                        <path
                        :class="{'hidden': ! open, 'inline-flex': open }"
                        class="hidden"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M6 18L18 6M6 6l12 12"/>


                    </svg>


                </button>


            </div>



        </div>


    </div>





<div class="pt-2 pb-3 space-y-1">
    <x-responsive-nav-link
        :href="route('dashboard')"
        :active="request()->routeIs('dashboard')">
        Dashboard
    </x-responsive-nav-link>

    @if(Auth::user()->role == 'admin')

        <x-responsive-nav-link
            :href="route('dosen.index')">
            Data Dosen
        </x-responsive-nav-link>

        <x-responsive-nav-link
            :href="route('mahasiswa.index')">
            Mahasiswa
        </x-responsive-nav-link>

        <x-responsive-nav-link
            :href="route('matakuliah.index')">
            Mata Kuliah
        </x-responsive-nav-link>

        <x-responsive-nav-link
            :href="route('jadwal.index')">
            Jadwal
        </x-responsive-nav-link>

    @endif

    @if(Auth::user()->role == 'mahasiswa')

        <x-responsive-nav-link
            :href="route('krs.index')">
            KRS Saya
        </x-responsive-nav-link>

        <x-responsive-nav-link
            :href="route('krs.create')">
            Ambil KRS
        </x-responsive-nav-link>

    @endif

</div>



    <div 
    :class="{'block': open, 'hidden': ! open}"
    class="hidden sm:hidden">



       <div class="pt-2 pb-3 space-y-1">

    <x-responsive-nav-link
        :href="route('dashboard')"
        :active="request()->routeIs('dashboard')">
        Dashboard
    </x-responsive-nav-link>

    <x-responsive-nav-link
        :href="route('dosen.index')">
        Data Dosen
    </x-responsive-nav-link>

    <x-responsive-nav-link
        :href="route('mahasiswa.index')">
        Mahasiswa
    </x-responsive-nav-link>

    <x-responsive-nav-link
        :href="route('matakuliah.index')">
        Data Kuliah
    </x-responsive-nav-link>

    <x-responsive-nav-link
        :href="route('jadwal.index')">
        Data Jadwal
    </x-responsive-nav-link>

    <x-responsive-nav-link
        :href="route('krs.index')">
        Data KRS
    </x-responsive-nav-link>

</div>







        <div class="pt-4 pb-1 border-t border-red-700">


            <div class="px-4">


                <div class="font-medium text-base text-white">


                    {{ Auth::user()->name }}


                </div>



                <div class="font-medium text-sm text-red-200">


                    {{ Auth::user()->email }}


                </div>



            </div>







            <div class="mt-3 space-y-1">


                <form method="POST" action="{{ route('logout') }}">


                    @csrf



                    <x-responsive-nav-link
                    :href="route('logout')"

                    onclick="event.preventDefault();
                    this.closest('form').submit();">


                        Log Out


                    </x-responsive-nav-link>



                </form>



            </div>



        </div>



    </div>



</nav>






            <!-- Settings Dropdown -->

            <div class="hidden sm:flex sm:items-center sm:ms-6">


                <x-dropdown align="right" width="48">


                    <x-slot name="trigger">


                        <button 
                        class="inline-flex items-center px-4 py-2 
                        rounded-xl 
                        bg-white 
                        text-red-900
                        font-semibold
                        hover:bg-red-100">


                            <div>

                                {{ Auth::user()->name }}

                            </div>



                            <div class="ms-2">


                                <svg 
                                class="fill-current h-4 w-4" 
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 20 20">


                                <path 
                                fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd" />


                                </svg>


                            </div>


                        </button>


                    </x-slot>





                    <x-slot name="content">


                        <!-- Logout -->


                        <form method="POST" action="{{ route('logout') }}">


                            @csrf



                            <x-dropdown-link 
                            :href="route('logout')"

                            onclick="event.preventDefault();
                            this.closest('form').submit();">


                                {{ __('Log Out') }}


                            </x-dropdown-link>


                        </form>



                    </x-slot>



                </x-dropdown>



            </div>







            <!-- Hamburger Mobile -->


            <div class="-me-2 flex items-center sm:hidden">


                <button 
                @click="open = ! open"
                class="inline-flex items-center justify-center p-2 
                rounded-md text-white hover:bg-red-800">


                    <svg 
                    class="h-6 w-6"
                    stroke="currentColor"
                    fill="none"
                    viewBox="0 0 24 24">


                        <path 
                        :class="{'hidden': open, 'inline-flex': ! open }"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"/>



                        <path
                        :class="{'hidden': ! open, 'inline-flex': open }"
                        class="hidden"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M6 18L18 6M6 6l12 12"/>


                    </svg>


                </button>


            </div>



        </div>


    </div>







    <!-- Responsive Menu -->

        <x-nav-link 
href="{{route('krs.create')}}">

Ambil KRS

</x-nav-link>


<x-nav-link 
href="{{route('krs.index')}}">

KRS Saya

</x-nav-link>

    <div 
    :class="{'block': open, 'hidden': ! open}"
    class="hidden sm:hidden">



       <div class="pt-2 pb-3 space-y-1">

    <x-responsive-nav-link
        :href="route('dashboard')"
        :active="request()->routeIs('dashboard')">
        Dashboard
    </x-responsive-nav-link>

    <x-responsive-nav-link
        :href="route('dosen.index')">
        Data Dosen
    </x-responsive-nav-link>

    <x-responsive-nav-link
        :href="route('mahasiswa.index')">
        Mahasiswa
    </x-responsive-nav-link>

    <x-responsive-nav-link
        :href="route('matakuliah.index')">
        Data Kuliah
    </x-responsive-nav-link>

    <x-responsive-nav-link
        :href="route('jadwal.index')">
        Data Jadwal
    </x-responsive-nav-link>

    <x-responsive-nav-link
        :href="route('krs.index')">
        Data KRS
    </x-responsive-nav-link>

</div>







        <div class="pt-4 pb-1 border-t border-red-700">


            <div class="px-4">


                <div class="font-medium text-base text-white">


                    {{ Auth::user()->name }}


                </div>



                <div class="font-medium text-sm text-red-200">


                    {{ Auth::user()->email }}


                </div>



            </div>







            <div class="mt-3 space-y-1">


                <form method="POST" action="{{ route('logout') }}">


                    @csrf



                    <x-responsive-nav-link
                    :href="route('logout')"

                    onclick="event.preventDefault();
                    this.closest('form').submit();">


                        Log Out


                    </x-responsive-nav-link>



                </form>



            </div>



        </div>



    </div>



</nav>
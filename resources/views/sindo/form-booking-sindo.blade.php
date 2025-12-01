<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full pt-[130px] flex justify-center bg-gray-200 font-dmsans pb-10">
        <div class="lg:w-[80%] w-[90%]">
            <form action="/sindo-tambah-penumpang" method="POST" class="w-full">
                @csrf
                <div class="w-full">
                    <div class="">
                        <div class="mb-5">
                            <h1 class="text-xl font-bold">Form Booking Kapal Ferry</h1>
                            <p class="text-sm text-gray-500">Silahkan isi form dibawah ini</p>
                        </div>

                        <div class="bg-white mb-5">
                            <div class="px-5 py-5">
                                <h1 class="text-lg">Data Pemesan</h1>
                                <p class="text-sm text-gray-500">Silahkan masukan data pemesan tiket dibawah ini.</p>
                            </div>
                            <div class="px-5 pb-5">
                                <div class="w-full flex flex-wrap gap-5">
                                    <div class="lg:w-[45%] w-full">
                                        <input type="text" name="nama_pemesan_tiket" required
                                            class="py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400"
                                            placeholder="Masukkan nama lengkap pemesan tiket">
                                    </div>
                                    <div class="lg:w-[45%] w-full">
                                        <input type="tel" name="no_pemesan_tiket" required
                                            class="py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400"
                                            placeholder="Masukkan nomor telfon pemesan tiket">
                                    </div>
                                    <div class="lg:w-[45%] w-full">
                                        <input type="email" name="email_pemesan_tiket" required
                                            class="py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400"
                                            placeholder="Kami akan mengirim email ke email ini">
                                    </div>
                                </div>
                            </div>
                        </div>
                        @for ($i = 1; $i <= $data->dewasa; $i++)
                            <div class=" bg-white shadow-md">
                                <div class="">
                                    <div class="p-5 rounded-sm   border-b border-gray-300 flex items-center gap-2 ">
                                        <div class="">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-[30px]"
                                                viewBox="0 0 12 12">
                                                <path fill="currentColor"
                                                    d="M6 1a2 2 0 1 0 0 4a2 2 0 0 0 0-4m2.5 5h-5A1.5 1.5 0 0 0 2 7.5c0 1.116.459 2.01 1.212 2.615C3.953 10.71 4.947 11 6 11s2.047-.29 2.788-.885C9.54 9.51 10 8.616 10 7.5A1.5 1.5 0 0 0 8.5 6" />
                                            </svg>
                                        </div>
                                        <div class="">
                                            <h1 class="text-lg">Penumpang Dewasa {{ $i }} </h1>
                                            <p class="text-[12px] text-gray-500">Silahkan isi form dibawah ini</p>
                                        </div>
                                    </div>
                                    <div class="p-5 rounded-sm ">
                                        <div class="w-full flex flex-wrap gap-5">
                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Nama Lengkap</h1>
                                                <input type="text" name="dewasa[{{ $i }}][fullname]"
                                                    required
                                                    class="py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400"
                                                    placeholder="Masukkan nama lengkap anda">
                                            </div>

                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Jenis Kelamin</h1>
                                                <select name="dewasa[{{ $i }}][gender]" required
                                                    class="py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400">
                                                    <option disabled selected>Silahkan pilih gender anda</option>
                                                    <option value="0">Laki-Laki</option>
                                                    <option value="1">Perempuan</option>
                                                </select>
                                            </div>
                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Tanggal Lahir</h1>
                                                <div class="relative max-w-sm">
                                                    <div
                                                        class="absolute inset-y-0 start-0  items-center ps-3.5 pointer-events-none lg:hidden md:hidden sm:flex flex">
                                                        <svg class="w-4 h-4 " aria-hidden="true"
                                                            xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                                            viewBox="0 0 20 20">
                                                            <path
                                                                d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z" />
                                                        </svg>
                                                    </div>
                                                    <input type="date" name="dewasa[{{ $i }}][birthdate]"
                                                        required
                                                        class=" py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400">
                                                </div>

                                            </div>
                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Nomor Paspor</h1>
                                                <input type="text"
                                                    name="dewasa[{{ $i }}][passport_number] " required
                                                    class="py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400"
                                                    placeholder="Masukkan nomor passport anda ">
                                            </div>
                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Tanggal Terbit Passpor</h1>
                                                <div class="relative max-w-sm">
                                                    <div
                                                        class="absolute inset-y-0 start-0  items-center ps-3.5 pointer-events-none lg:hidden md:hidden sm:flex flex">
                                                        <svg class="w-4 h-4 " aria-hidden="true"
                                                            xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                                            viewBox="0 0 20 20">
                                                            <path
                                                                d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z" />
                                                        </svg>
                                                    </div>
                                                    <input type="date" required
                                                        name="dewasa[{{ $i }}][passport_issue_date]"
                                                        class=" py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400"
                                                        placeholder="Tanggal pembuatan passport">
                                                </div>
                                            </div>
                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Tanggal Expired Passpor</h1>
                                                <div class="relative max-w-sm">
                                                    <div
                                                        class="absolute inset-y-0 start-0  items-center ps-3.5 pointer-events-none lg:hidden md:hidden sm:flex flex">
                                                        <svg class="w-4 h-4 " aria-hidden="true"
                                                            xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                                            viewBox="0 0 20 20">
                                                            <path
                                                                d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z" />
                                                        </svg>
                                                    </div>
                                                    <input id="tanggal-expired-passport" type="date" required
                                                        name="dewasa[{{ $i }}][passport_expired_date]"
                                                        class=" py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400"
                                                        placeholder="Tanggal expired passport">
                                                </div>
                                            </div>
                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Negara Penerbit Passpor</h1>
                                                <select name="dewasa[{{ $i }}][issuance_country_id]"
                                                    required
                                                    class="py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400">
                                                    <option disabled selected>Negara pembuatan passport</option>
                                                    @foreach ($allCountry as $country)
                                                        <option value="{{ $country['id'] }}">
                                                            {{ $country['name'] }}
                                                        </option>
                                                    @endforeach

                                                </select>
                                            </div>
                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Kewarganegaraan Penumpang</h1>
                                                <select name="dewasa[{{ $i }}][nationality]" required
                                                    class="py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400">
                                                    <option disabled selected>Kewarganegaraan</option>
                                                    @foreach ($allCountry as $country)
                                                        <option value="{{ $country['id'] }}">
                                                            {{ $country['name'] }}
                                                        </option>
                                                    @endforeach


                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endfor
                        @for ($i = 1; $i <= $data->anak; $i++)
                            <div class=" bg-white shadow-md">
                                <div class="">
                                    <div class="p-5 rounded-sm   border-b border-gray-300 flex items-center gap-2 ">
                                        <div class="">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-[30px]"
                                                viewBox="0 0 12 12">
                                                <path fill="currentColor"
                                                    d="M6 1a2 2 0 1 0 0 4a2 2 0 0 0 0-4m2.5 5h-5A1.5 1.5 0 0 0 2 7.5c0 1.116.459 2.01 1.212 2.615C3.953 10.71 4.947 11 6 11s2.047-.29 2.788-.885C9.54 9.51 10 8.616 10 7.5A1.5 1.5 0 0 0 8.5 6" />
                                            </svg>
                                        </div>
                                        <div class="">
                                            <h1 class="text-lg">Penumpang Anak {{ $i }} </h1>
                                            <p class="text-[12px] text-gray-500">Silahkan isi form dibawah ini</p>
                                        </div>
                                    </div>
                                    <div class="p-5 rounded-sm ">
                                        <div class="w-full flex flex-wrap gap-5">
                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Nama Lengkap</h1>
                                                <input type="text" name="anak[{{ $i }}][fullname]"
                                                    required
                                                    class="py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400"
                                                    placeholder="Masukkan nama lengkap anda">
                                            </div>

                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Jenis Kelamin</h1>
                                                <select name="anak[{{ $i }}][gender]" required
                                                    class="py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400">
                                                    <option disabled selected>Silahkan pilih gender anda</option>
                                                    <option value="0">Laki-Laki</option>
                                                    <option value="1">Perempuan</option>
                                                </select>
                                            </div>
                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Tanggal Lahir</h1>
                                                <div class="relative max-w-sm">
                                                    <div
                                                        class="absolute inset-y-0 start-0  items-center ps-3.5 pointer-events-none lg:hidden md:hidden sm:flex flex">
                                                        <svg class="w-4 h-4 " aria-hidden="true"
                                                            xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                                            viewBox="0 0 20 20">
                                                            <path
                                                                d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z" />
                                                        </svg>
                                                    </div>
                                                    <input type="date" name="anak[{{ $i }}][birthdate]"
                                                        required
                                                        class=" py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400">
                                                </div>

                                            </div>
                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Nomor Paspor</h1>
                                                <input type="text"
                                                    name="anak[{{ $i }}][passport_number] " required
                                                    class="py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400"
                                                    placeholder="Masukkan nomor passport anda ">
                                            </div>
                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Tanggal Terbit Passpor</h1>
                                                <div class="relative max-w-sm">
                                                    <div
                                                        class="absolute inset-y-0 start-0  items-center ps-3.5 pointer-events-none lg:hidden md:hidden sm:flex flex">
                                                        <svg class="w-4 h-4 " aria-hidden="true"
                                                            xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                                            viewBox="0 0 20 20">
                                                            <path
                                                                d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z" />
                                                        </svg>
                                                    </div>
                                                    <input type="date" required
                                                        name="anak[{{ $i }}][passport_issue_date]"
                                                        class=" py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400"
                                                        placeholder="Tanggal pembuatan passport">
                                                </div>
                                            </div>
                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Tanggal Expired Passpor</h1>
                                                <div class="relative max-w-sm">
                                                    <div
                                                        class="absolute inset-y-0 start-0  items-center ps-3.5 pointer-events-none lg:hidden md:hidden sm:flex flex">
                                                        <svg class="w-4 h-4 " aria-hidden="true"
                                                            xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                                            viewBox="0 0 20 20">
                                                            <path
                                                                d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z" />
                                                        </svg>
                                                    </div>
                                                    <input id="tanggal-expired-passport" type="date" required
                                                        name="anak[{{ $i }}][passport_expired_date]"
                                                        class=" py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400"
                                                        placeholder="Tanggal expired passport">
                                                </div>
                                            </div>
                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Negara Penerbit Passpor</h1>
                                                <select name="anak[{{ $i }}][issuance_country_id]" required
                                                    class="py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400">
                                                    <option disabled selected>Negara pembuatan passport</option>
                                                    @foreach ($allCountry as $country)
                                                        <option value="{{ $country['id'] }}">
                                                            {{ $country['name'] }}
                                                        </option>
                                                    @endforeach

                                                </select>
                                            </div>
                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Kewarganegaraan Penumpang</h1>
                                                <select name="anak[{{ $i }}][nationality]" required
                                                    class="py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400">
                                                    <option disabled selected>Kewarganegaraan</option>
                                                    @foreach ($allCountry as $country)
                                                        <option value="{{ $country['id'] }}">
                                                            {{ $country['name'] }}
                                                        </option>
                                                    @endforeach


                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endfor
                        @for ($i = 1; $i <= $data->balita; $i++)
                            <div class=" bg-white shadow-md">
                                <div class="">
                                    <div class="p-5 rounded-sm   border-b border-gray-300 flex items-center gap-2 ">
                                        <div class="">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-[30px]"
                                                viewBox="0 0 12 12">
                                                <path fill="currentColor"
                                                    d="M6 1a2 2 0 1 0 0 4a2 2 0 0 0 0-4m2.5 5h-5A1.5 1.5 0 0 0 2 7.5c0 1.116.459 2.01 1.212 2.615C3.953 10.71 4.947 11 6 11s2.047-.29 2.788-.885C9.54 9.51 10 8.616 10 7.5A1.5 1.5 0 0 0 8.5 6" />
                                            </svg>
                                        </div>
                                        <div class="">
                                            <h1 class="text-lg">Penumpang Balita {{ $i }} </h1>
                                            <p class="text-[12px] text-gray-500">Silahkan isi form dibawah ini</p>
                                        </div>
                                    </div>
                                    <div class="p-5 rounded-sm ">
                                        <div class="w-full flex flex-wrap gap-5">
                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Nama Lengkap</h1>
                                                <input type="text" name="balita[{{ $i }}][fullname]"
                                                    required
                                                    class="py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400"
                                                    placeholder="Masukkan nama lengkap anda">
                                            </div>

                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Jenis Kelamin</h1>
                                                <select name="balita[{{ $i }}][gender]" required
                                                    class="py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400">
                                                    <option disabled selected>Silahkan pilih gender anda</option>
                                                    <option value="0">Laki-Laki</option>
                                                    <option value="1">Perempuan</option>
                                                </select>
                                            </div>
                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Tanggal Lahir</h1>
                                                <div class="relative max-w-sm">
                                                    <div
                                                        class="absolute inset-y-0 start-0  items-center ps-3.5 pointer-events-none lg:hidden md:hidden sm:flex flex">
                                                        <svg class="w-4 h-4 " aria-hidden="true"
                                                            xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                                            viewBox="0 0 20 20">
                                                            <path
                                                                d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z" />
                                                        </svg>
                                                    </div>
                                                    <input type="date"
                                                        name="balita[{{ $i }}][birthdate]" required
                                                        class=" py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400">
                                                </div>

                                            </div>
                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Nomor Paspor</h1>
                                                <input type="text"
                                                    name="balita[{{ $i }}][passport_number] " required
                                                    class="py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400"
                                                    placeholder="Masukkan nomor passport anda ">
                                            </div>
                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Tanggal Terbit Passpor</h1>
                                                <div class="relative max-w-sm">
                                                    <div
                                                        class="absolute inset-y-0 start-0  items-center ps-3.5 pointer-events-none lg:hidden md:hidden sm:flex flex">
                                                        <svg class="w-4 h-4 " aria-hidden="true"
                                                            xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                                            viewBox="0 0 20 20">
                                                            <path
                                                                d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z" />
                                                        </svg>
                                                    </div>
                                                    <input type="date" required
                                                        name="balita[{{ $i }}][passport_issue_date]"
                                                        class=" py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400"
                                                        placeholder="Tanggal pembuatan passport">
                                                </div>
                                            </div>
                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Tanggal Expired Passpor</h1>
                                                <div class="relative max-w-sm">
                                                    <div
                                                        class="absolute inset-y-0 start-0  items-center ps-3.5 pointer-events-none lg:hidden md:hidden sm:flex flex">
                                                        <svg class="w-4 h-4 " aria-hidden="true"
                                                            xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                                            viewBox="0 0 20 20">
                                                            <path
                                                                d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z" />
                                                        </svg>
                                                    </div>
                                                    <input id="tanggal-expired-passport" type="date" required
                                                        name="balita[{{ $i }}][passport_expired_date]"
                                                        class=" py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400"
                                                        placeholder="Tanggal expired passport">
                                                </div>
                                            </div>
                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Negara Penerbit Passpor</h1>
                                                <select name="balita[{{ $i }}][issuance_country_id]"
                                                    required
                                                    class="py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400">
                                                    <option disabled selected>Negara pembuatan passport</option>
                                                    @foreach ($allCountry as $country)
                                                        <option value="{{ $country['id'] }}">
                                                            {{ $country['name'] }}
                                                        </option>
                                                    @endforeach

                                                </select>
                                            </div>
                                            <div class="lg:w-[45%] w-full">
                                                <h1 class="mb-1 text-[12px] capitalize">Kewarganegaraan Penumpang</h1>
                                                <select name="balita[{{ $i }}][nationality]" required
                                                    class="py-2 px-3 w-full focus:outline-none rounded-sm text-[12px] border border-gray-400">
                                                    <option disabled selected>Kewarganegaraan</option>
                                                    @foreach ($allCountry as $country)
                                                        <option value="{{ $country['id'] }}">
                                                            {{ $country['name'] }}
                                                        </option>
                                                    @endforeach


                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endfor

                    </div>
                </div>
                <div class="w-full lg:block md:block sm:hidden hidden shadow-md mb-5">
                    <div class="bg-white shadow-md">
                        <div class="border-b border-gray-200 p-3  mb-2  flex items-center gap-2">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                        d="M6.72 16.64a1 1 0 1 1 .56 1.92c-.5.146-.86.3-1.091.44c.238.143.614.303 1.136.452C8.48 19.782 10.133 20 12 20s3.52-.218 4.675-.548c.523-.149.898-.309 1.136-.452c-.23-.14-.59-.294-1.09-.44a1 1 0 0 1 .559-1.92c.668.195 1.28.445 1.75.766c.435.299.97.82.97 1.594c0 .783-.548 1.308-.99 1.607c-.478.322-1.103.573-1.786.768C15.846 21.77 14 22 12 22s-3.846-.23-5.224-.625c-.683-.195-1.308-.446-1.786-.768c-.442-.3-.99-.824-.99-1.607c0-.774.535-1.295.97-1.594c.47-.321 1.082-.571 1.75-.766M12 7.5c-1.54 0-2.502 1.667-1.732 3c.357.619 1.017 1 1.732 1c1.54 0 2.502-1.667 1.732-3A2 2 0 0 0 12 7.5"
                                        class="duoicon-primary-layer" />
                                    <path fill="currentColor"
                                        d="M12 2a7.5 7.5 0 0 1 7.5 7.5c0 2.568-1.4 4.656-2.85 6.14a16.4 16.4 0 0 1-1.853 1.615c-.594.446-1.952 1.282-1.952 1.282a1.71 1.71 0 0 1-1.69 0a21 21 0 0 1-1.952-1.282A16.4 16.4 0 0 1 7.35 15.64C5.9 14.156 4.5 12.068 4.5 9.5A7.5 7.5 0 0 1 12 2"
                                        class="duoicon-secondary-layer" opacity="0.3" />
                                </svg>
                            </span>
                            <span class="text-[12px]">Rute Keberangkatan</span>
                        </div>
                        <div class="p-3">
                            <table class="w-full text-[12px]  text-gray-500">
                                <tr>
                                    <td class="pb-2">
                                        {{ \Carbon\Carbon::parse($data['tanggal_keberangkatan'])->locale('id')->isoFormat('dddd,LL') }}
                                    </td>

                                    <td class="pb-2">{{ $data['kode_keberangkatan'] }}</td>
                                    <td class="pb-2">{{ $data['trip_time_keberangkatan'] }}</td>
                                    <td class="pb-2">{{ $data['trip_time_keberangkatan_tiba'] }}</td>
                                </tr>
                                <tr>
                                    <td class="pb-2">
                                        {{ \Carbon\Carbon::parse($data['tanggal_kepulangan'])->locale('id')->isoFormat('dddd,LL') }}
                                    </td>
                                    <td class="pb-2">{{ $data['kode_kepulangan'] }}</td>

                                    <td class="pb-2">{{ $data['trip_time_kepulangan'] }}</td>
                                    <td class="pb-2">{{ $data['trip_time_kepulangan_tiba'] }}</td>
                                </tr>
                            </table>
                        </div>

                    </div>
                </div>
                <div class="w-full lg:hidden md:hidden sm:block mb-5 shadow-md ">
                    <div class="bg-white shadow-md">
                        <div class="border-b border-gray-200 p-3 bg- mb-2">
                            <h1 class="font-bold">Rute Keberangkatan</h1>
                        </div>
                        <div class="p-3">
                            <table class="w-full text-[12px] font-bold text-gray-500">
                                <tr>
                                    <td class="pb-2 w-[50%]">{{ $data['tanggal_keberangkatan'] }}</td>
                                    <td class="pb-2 w-[50%] ">
                                        <div class="flex items-center justify-center gap-5">
                                            <span
                                                class="indikator-waktu-keberangkatan-sindo">{{ $data['trip_time_keberangkatan'] }}</span>
                                            <span
                                                class="indikator-waktu-keberangkatan-tiba-sindo">{{ $data['trip_time_keberangkatan_tiba'] }}</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="pb-2 w-full" colspan="2">{{ $data['kode_keberangkatan'] }}</td>

                                </tr>
                                <tr>
                                    <td class="pb-2 w-[50%]">{{ $data['tanggal_kepulangan'] }}</td>
                                    <td class="pb-2 w-[50%] ">
                                        <div class="flex items-center justify-center gap-5">
                                            <span
                                                class="indikator-waktu-kepulangan-sindo">{{ $data['trip_time_kepulangan'] }}</span>
                                            <span
                                                class="indikator-waktu-kepulangan-tiba-sindo">{{ $data['trip_time_kepulangan_tiba'] }}</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="pb-2 w-full" colspan="2">{{ $data['kode_kepulangan'] }}</td>

                                </tr>

                            </table>
                        </div>

                    </div>

                </div>
                <input type="hidden" name="booking_code" value="{{ $data->booking_code }}">
                <div class="">
                    <button
                        class="w-full text-center py-2 bg-sky-500 text-white hover:bg-sky-700 text-[12px] cursor-pointer bg-gradient-to-rtext-[12px]">Booking
                        Tiket</button>
                </div>
            </form>
        </div>
    </div>
</x-client-layout>

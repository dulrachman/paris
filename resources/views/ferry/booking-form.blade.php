<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full mb-5 lg:pt-[120px] pt-[130px] flex justify-center font-dmsans">
        <form id="form-booking-kapal-feri" action="/kapal-feri/reserve-booking" method="POST"
            class="lg:w-[80%] w-full p-5">
            @csrf

            <input type="hidden" name="trxId" value="{{ $data->id }}">
            <div class="flex lg:flex-row flex-col w-full gap-5">
                <div class="lg:w-[40%] w-full">
                    <div class="w-full text-sm mb-3">
                        <div class="w-full flex gap-5 lg:flex-row flex-col mb-2  ">
                            <div class="  ">
                                <h1 class="text-2xl font-bold">Informasi Pemesan Tiket</h1>
                                <p class="text-sm">Silahkan isi data penerima tiket dibawah ini</p>
                            </div>

                        </div>
                        <div class="mb-2">
                            <h1 class="mb-1">Nama </h1>
                            <input type="text" required name="contactname"
                                class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                placeholder="Masukkan nama pemesan tiket">
                            @error('contactname')
                                <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <h1 class="mb-1">Email </h1>
                            <input type="email" required name="contactemail"
                                class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                placeholder="Masukkan email pemesan tiket">
                            @error('contactemail')
                                <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <h1 class="mb-1">Nomor hp </h1>
                            <input id="input-nomor-contact-pemesan-tiket-kapal-feri" type="tel" required
                                name="contactphone"
                                class="input-nohp-pemesan-tiket py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm !w-full"
                                placeholder="Masukkan no hp penerima tiket">
                            @error('contactphone')
                                <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                            @enderror
                        </div>
                    </div>

                </div>
                <div class="lg:w-[60%] w-full ">


                    @for ($i = 0; $i < $data->adult_qty; $i++)
                        <div class="w-full  rounded-md text-[12px] mb-5">
                            <div class="mb-5 px-5 py-3 rounded-sm bg-gradient-to-r from-blue-500 to-sky-500 text-white">
                                <h1 class="text-lg font-bold">Informasi Penumpang dewasa {{ $i + 1 }}</h1>
                                <p class=" text-[10px]">*Pastikan data yang anda input sudah benar</p>
                            </div>

                            <div class=" flex justify-center lg:gap-5 gap-3 flex-wrap">
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Nama Penumpang </h1>
                                    <input type="text" required name="paxs[{{ $i }}][name]"
                                        class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                        placeholder="Masukkan nama penumpang 1">
                                    @error("paxs[{{ $i }}][name]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Tanggal Lahir Penumpang</h1>
                                    <input type="date" required name="paxs[{{ $i }}][birthDate]"
                                        class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                        placeholder="Masukkan Tanggal lahir penumpang">
                                    @error("paxs[{{ $i }}][birthDate]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Asal Negara </h1>

                                    <select id="" name="paxs[{{ $i }}][nationalityId]"
                                        class="  py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full">
                                        <option value="" selected disabled>Pilih Asal Negara</option>
                                        @foreach ($daftarnegara as $negara)
                                            <option value="{{ $negara['cca2'] }}">{{ $negara['name']['common'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error("paxs[{{ $i }}][nationalityId]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Negara Tempat Tinggal </h1>

                                    <select id="" name="paxs[{{ $i }}][countryResidenceId]"
                                        class="  py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full">
                                        <option value="" selected disabled>Pilih Negara Tempat Tinggal</option>
                                        @foreach ($daftarnegara as $negara)
                                            <option value="{{ $negara['cca2'] }}">{{ $negara['name']['common'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error("paxs[{{ $i }}][countryResidenceId]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Nama Gender </h1>

                                    <select id="" name="paxs[{{ $i }}][gender]"
                                        class="  py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full">
                                        <option value="" selected disabled>Pilih gender penumpang</option>
                                        <option value="M">LAKI-LAKI</option>
                                        <option value="F">PEREMPUAN</option>
                                    </select>
                                    @error("paxs[{{ $i }}][gender]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>

                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Nomor Passport </h1>
                                    <input type="text" required name="paxs[{{ $i }}][passportNo]"
                                        class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                        placeholder="Masukkan nomor passport">
                                    @error("paxs[{{ $i }}][passportNo]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Kota Penerbitan Passport </h1>
                                    <input type="text" required name="paxs[{{ $i }}][passportPlaceIssue]"
                                        class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                        placeholder="Masukkan nomor passport">
                                    @error("paxs[{{ $i }}][passportPlaceIssue]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                                {{-- <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Asal Negara </h1>
                                    <input list="asalnegara" class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                        placeholder="Masukkan nama penumpang 1">
                                    <datalist id="asalnegara" name="paxs[{{ $i }}]['gender']"
                                        class="  py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full">
                                        <option value="" selected disabled>Pilih Asal Negara</option>
                                        @foreach ($daftarnegara as $negara)
                                            <option value="{{ $negara['cca2'] }}">{{ $negara['name']['common'] }}
                                            </option>
                                        @endforeach
                                    </datalist>
                                </div> --}}
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Jenis Kewarganegaraan Pasport</h1>
                                    <select id="" name="paxs[{{ $i }}][passportCountryIssueId]"
                                        class="  py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full">
                                        <option value="" selected disabled>Pilih Negara Tempat Tinggal</option>
                                        @foreach ($daftarnegara as $negara)
                                            <option value="{{ $negara['cca2'] }}">{{ $negara['name']['common'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error("paxs[{{ $i }}][passportCountryIssueId]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>


                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Tanggal Pembuatan Passport </h1>
                                    <input type="date" required
                                        name="paxs[{{ $i }}][passportIssueDate]"
                                        class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                        placeholder="Masukkan tanggal pembuatan passport">
                                    @error("paxs[{{ $i }}][passportIssueDate]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Tanggal Expired Passport</h1>
                                    <input type="date" required
                                        name="paxs[{{ $i }}][passportExpiryDate]"
                                        class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                        placeholder="Masukkan  tanggal expired passport">
                                    @error("paxs[{{ $i }}][passportExpiryDate]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                            </div>

                        </div>
                    @endfor
                    @for ($i = 0; $i < $data->child_qty; $i++)
                        <div class="w-full  rounded-md text-[12px] mb-5">
                            <div
                                class="mb-5 px-5 py-3 rounded-sm bg-gradient-to-r from-blue-500 to-sky-500 text-white">
                                <h1 class="text-lg font-bold">Informasi Penumpang dewasa {{ $i + 1 }}</h1>
                                <p class=" text-[10px]">*Pastikan data yang anda input sudah benar</p>
                            </div>

                            <div class=" flex justify-center lg:gap-5 gap-3 flex-wrap">
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Nama Penumpang </h1>
                                    <input type="text" required name="paxs[{{ $i }}][name]"
                                        class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                        placeholder="Masukkan nama penumpang 1">
                                    @error("paxs[{{ $i }}][name]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Tanggal Lahir Penumpang</h1>
                                    <input type="date" required name="paxs[{{ $i }}][birthDate]"
                                        class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                        placeholder="Masukkan Tanggal lahir penumpang">
                                    @error("paxs[{{ $i }}][birthDate]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Asal Negara </h1>

                                    <select id="" name="paxs[{{ $i }}][nationalityId]"
                                        class="  py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full">
                                        <option value="" selected disabled>Pilih Asal Negara</option>
                                        @foreach ($daftarnegara as $negara)
                                            <option value="{{ $negara['cca2'] }}">{{ $negara['name']['common'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error("paxs[{{ $i }}][nationalityId]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Negara Tempat Tinggal </h1>

                                    <select id="" name="paxs[{{ $i }}][countryResidenceId]"
                                        class="  py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full">
                                        <option value="" selected disabled>Pilih Negara Tempat Tinggal</option>
                                        @foreach ($daftarnegara as $negara)
                                            <option value="{{ $negara['cca2'] }}">{{ $negara['name']['common'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error("paxs[{{ $i }}][countryResidenceId]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Nama Gender </h1>

                                    <select id="" name="paxs[{{ $i }}][gender]"
                                        class="  py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full">
                                        <option value="" selected disabled>Pilih gender penumpang</option>
                                        <option value="M">LAKI-LAKI</option>
                                        <option value="F">PEREMPUAN</option>
                                    </select>
                                    @error("paxs[{{ $i }}][gender]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>

                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Nomor Passport </h1>
                                    <input type="text" required name="paxs[{{ $i }}][passportNo]"
                                        class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                        placeholder="Masukkan nomor passport">
                                    @error("paxs[{{ $i }}][passportNo]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Kota Penerbitan Passport </h1>
                                    <input type="text" required
                                        name="paxs[{{ $i }}][passportPlaceIssue]"
                                        class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                        placeholder="Masukkan nomor passport">
                                    @error("paxs[{{ $i }}][passportPlaceIssue]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                                {{-- <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Asal Negara </h1>
                                    <input list="asalnegara" class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                        placeholder="Masukkan nama penumpang 1">
                                    <datalist id="asalnegara" name="paxs[{{ $i }}]['gender']"
                                        class="  py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full">
                                        <option value="" selected disabled>Pilih Asal Negara</option>
                                        @foreach ($daftarnegara as $negara)
                                            <option value="{{ $negara['cca2'] }}">{{ $negara['name']['common'] }}
                                            </option>
                                        @endforeach
                                    </datalist>
                                </div> --}}
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Jenis Kewarganegaraan Pasport</h1>
                                    <select id="" name="paxs[{{ $i }}][passportCountryIssueId]"
                                        class="  py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full">
                                        <option value="" selected disabled>Pilih Negara Tempat Tinggal</option>
                                        @foreach ($daftarnegara as $negara)
                                            <option value="{{ $negara['cca2'] }}">{{ $negara['name']['common'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error("paxs[{{ $i }}][passportCountryIssueId]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>


                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Tanggal Pembuatan Passport </h1>
                                    <input type="date" required
                                        name="paxs[{{ $i }}][passportIssueDate]"
                                        class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                        placeholder="Masukkan tanggal pembuatan passport">
                                    @error("paxs[{{ $i }}][passportIssueDate]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Tanggal Expired Passport</h1>
                                    <input type="date" required
                                        name="paxs[{{ $i }}][passportExpiryDate]"
                                        class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                        placeholder="Masukkan  tanggal expired passport">
                                    @error("paxs[{{ $i }}][passportExpiryDate]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                            </div>

                        </div>
                    @endfor
                    @for ($i = 0; $i < $data->infant_qty; $i++)
                        <div class="w-full  rounded-md text-[12px] mb-5">
                            <div
                                class="mb-5 px-5 py-3 rounded-sm bg-gradient-to-r from-blue-500 to-sky-500 text-white">
                                <h1 class="text-lg font-bold">Informasi Penumpang dewasa {{ $i + 1 }}</h1>
                                <p class=" text-[10px]">*Pastikan data yang anda input sudah benar</p>
                            </div>

                            <div class=" flex justify-center lg:gap-5 gap-3 flex-wrap">
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Nama Penumpang </h1>
                                    <input type="text" required name="paxs[{{ $i }}][name]"
                                        class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                        placeholder="Masukkan nama penumpang 1">
                                    @error("paxs[{{ $i }}][name]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Tanggal Lahir Penumpang</h1>
                                    <input type="date" required name="paxs[{{ $i }}][birthDate]"
                                        class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                        placeholder="Masukkan Tanggal lahir penumpang">
                                    @error("paxs[{{ $i }}][birthDate]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Asal Negara </h1>

                                    <select id="" name="paxs[{{ $i }}][nationalityId]"
                                        class="  py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full">
                                        <option value="" selected disabled>Pilih Asal Negara</option>
                                        @foreach ($daftarnegara as $negara)
                                            <option value="{{ $negara['cca2'] }}">{{ $negara['name']['common'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error("paxs[{{ $i }}][nationalityId]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Negara Tempat Tinggal </h1>

                                    <select id="" name="paxs[{{ $i }}][countryResidenceId]"
                                        class="  py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full">
                                        <option value="" selected disabled>Pilih Negara Tempat Tinggal</option>
                                        @foreach ($daftarnegara as $negara)
                                            <option value="{{ $negara['cca2'] }}">{{ $negara['name']['common'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error("paxs[{{ $i }}][countryResidenceId]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Nama Gender </h1>

                                    <select id="" name="paxs[{{ $i }}][gender]"
                                        class="  py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full">
                                        <option value="" selected disabled>Pilih gender penumpang</option>
                                        <option value="M">LAKI-LAKI</option>
                                        <option value="F">PEREMPUAN</option>
                                    </select>
                                    @error("paxs[{{ $i }}][gender]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>

                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Nomor Passport </h1>
                                    <input type="text" required name="paxs[{{ $i }}][passportNo]"
                                        class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                        placeholder="Masukkan nomor passport">
                                    @error("paxs[{{ $i }}][passportNo]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Kota Penerbitan Passport </h1>
                                    <input type="text" required
                                        name="paxs[{{ $i }}][passportPlaceIssue]"
                                        class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                        placeholder="Masukkan nomor passport">
                                    @error("paxs[{{ $i }}][passportPlaceIssue]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                                {{-- <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Asal Negara </h1>
                                    <input list="asalnegara" class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                        placeholder="Masukkan nama penumpang 1">
                                    <datalist id="asalnegara" name="paxs[{{ $i }}]['gender']"
                                        class="  py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full">
                                        <option value="" selected disabled>Pilih Asal Negara</option>
                                        @foreach ($daftarnegara as $negara)
                                            <option value="{{ $negara['cca2'] }}">{{ $negara['name']['common'] }}
                                            </option>
                                        @endforeach
                                    </datalist>
                                </div> --}}
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Jenis Kewarganegaraan Pasport</h1>
                                    <select id="" name="paxs[{{ $i }}][passportCountryIssueId]"
                                        class="  py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full">
                                        <option value="" selected disabled>Pilih Negara Tempat Tinggal</option>
                                        @foreach ($daftarnegara as $negara)
                                            <option value="{{ $negara['cca2'] }}">{{ $negara['name']['common'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error("paxs[{{ $i }}][passportCountryIssueId]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>


                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Tanggal Pembuatan Passport </h1>
                                    <input type="date" required
                                        name="paxs[{{ $i }}][passportIssueDate]"
                                        class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                        placeholder="Masukkan tanggal pembuatan passport">
                                    @error("paxs[{{ $i }}][passportIssueDate]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                                <div class="mb-2 lg:w-[48%] w-full">
                                    <h1 class="mb-1">Tanggal Expired Passport</h1>
                                    <input type="date" required
                                        name="paxs[{{ $i }}][passportExpiryDate]"
                                        class="py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-500 bg-gray-200 rounded-md text-sm w-full"
                                        placeholder="Masukkan  tanggal expired passport">
                                    @error("paxs[{{ $i }}][passportExpiryDate]")
                                        <h1 class="text-red-500 mt-1 ">{{ $message }}</h1>
                                    @enderror
                                </div>
                            </div>

                        </div>
                    @endfor

                </div>

            </div>
            <div class="">
                <table class="w-full text-sm">
                    <tr>
                        <td class="py-2">Destinasi Pergi</td>
                        <td class="py-2">{{ $data->depart_port_origin_name }} -
                            {{ $data->depart_port_destination_name }}</td>
                    </tr>
                    <tr>
                        <td class="py-2">Tanggal Keberangkatan</td>
                        <td class="py-2">
                            {{ \Carbon\Carbon::parse($data->depart_date)->locale('id')->isoFormat('LL') }}</td>
                    </tr>
                    <tr>
                        <td class="py-2">Destinasi Kembali</td>
                        <td class="py-2">{{ $data->return_port_origin_name }} -
                            {{ $data->return_port_destination_name }} </td>
                    </tr>
                    <tr>
                        <td class="py-2">Tanggal Pulang</td>
                        <td class="py-2">
                            {{ \Carbon\Carbon::parse($data->depart_date)->locale('id')->isoFormat('LL') }} </td>
                    </tr>
                    <tr>
                        <td class="py-2">Harga</td>
                        <td class="py-2">{{ 'Rp.' . number_format($data->normal_price, 0, '', '.') }} </td>
                    </tr>
                    <tr>
                        <td class="py-2">diskon</td>
                        <td class="py-2">{{ $data->diskon . '%' }} </td>
                    </tr>
                    <tr>
                        <td class="py-2">Total Harga</td>
                        <td class="py-2">{{ 'Rp.' . number_format($data->total_price, 0, '', '.') }} </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <button
                                class="py-2 mt-5 w-full bg-gradient-to-tr from-blue-500 to-sky-500 text-white rounded-md hover:from-blue-500 hover:to-sky-700 transition ease-out duration-200 cursor-pointer">Bayar
                                Sekarang</button>
                        </td>
                    </tr>
                </table>
            </div>
        </form>
    </div>
</x-client-layout>
<script>
    let inputnopemesantiketkapal = document.querySelector("#input-nomor-contact-pemesan-tiket-kapal-feri");
    // input no hp booking kapalferi
    const nopemesantiketferi = window.intlTelInput(inputnopemesantiketkapal, {
        initialCountry: "id", // default Indonesia
        separateDialCode: true,
        nationalMode: false,
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/utils.js",
    });

    $('#form-booking-kapal-feri').on('submit', function(e) {
        inputnopemesantiketkapal.value = nopemesantiketferi.getNumber();
    });
</script>

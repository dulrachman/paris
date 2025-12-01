<x-client-layout>
    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <div class="w-full  pt-[120px] flex flex-col items-center bg-gray-200 font-dmsans">
        <div class="lg:w-[80%] w-[90%]">
            <div class=" px-5 py-2 rounded-full flex items-center bg-white mb-5">
                <div class="p-5 rounded-full bg-sky-500 text-white shadow">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-file-text-icon lucide-file-text">
                        <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z" />
                        <path d="M14 2v4a2 2 0 0 0 2 2h4" />
                        <path d="M10 9H8" />
                        <path d="M16 13H8" />
                        <path d="M16 17H8" />
                    </svg>
                </div>
                <div class=" border-t-4 border-gray-300 grow-2"></div>
                <div class="p-5 rounded-full bg-gray-300 text-white shadow">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-wallet-icon lucide-wallet">
                        <path
                            d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1" />
                        <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4" />
                    </svg>
                </div>

                <div class=" border-t-4 border-gray-300 grow-2"></div>
                <div class="p-5 rounded-full bg-gray-300 text-white shadow">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-tickets-plane-icon lucide-tickets-plane">
                        <path d="M10.5 17h1.227a2 2 0 0 0 1.345-.52L18 12" />
                        <path d="m12 13.5 3.75.5" />
                        <path d="m4.5 8 10.58-5.06a1 1 0 0 1 1.342.488L18.5 8" />
                        <path d="M6 10V8" />
                        <path d="M6 14v1" />
                        <path d="M6 19v2" />
                        <rect x="2" y="8" width="20" height="13" rx="2" />
                    </svg>
                </div>
            </div>

            <div class="w-full flex lg:flex-row flex-col gap-5 mb-5">
                <form action="/tiket-pesawat/booking-penerbangan" method="POST" id="form-booking-pesawat"
                    class="lg:w-[60%] order-2 lg:order-1 rounded-sm text-sm ">
                    @csrf
                    <input type="hidden" name="flightCode" value="{{ $data['flightCode'] }}">
                    <input type="hidden" name="searchId" value="{{ $data['searchId'] }}">
                    <input type="hidden" name="dewasa" value="{{ $data['dewasa'] }}">
                    <input type="hidden" name="anak" value="{{ $data['anak'] }}">
                    <input type="hidden" name="balita" value="{{ $data['balita'] }}">
                    <div class="bg-white w-full border-b border-gray-300 ">
                        <div class="w-full p-5  ">
                            <h1>Contact Details (for E-ticket/Voucher)</h1>
                        </div>
                        <div class="w-full p-5 flex lg:flex-row flex-col gap-5 flex-wrap  text-[12px] ">
                            <div class="lg:w-[40%]">
                                <h1 for="" class="mb-2 block ">Nama Lengkap</h1>
                                <input type="text" required name="nama_buyer" value="{{ old('nama_buyer') }}"
                                    class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                    placeholder="Masukkan nama lengkap">
                                @error('nama_buyer')
                                    <h1 class="text-red-500">{{ $message }}</h1>
                                @enderror
                            </div>
                            <div class="lg:w-[40%]">
                                <h1 for="" class="mb-2 block">Email</h1>
                                <input type="email" required name="email_buyer" value="{{ old('email_buyer') }}"
                                    class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                    placeholder="Masukkan email penerima e-ticket">
                                @error('email_buyer')
                                    <h1 class="text-red-500">{{ $message }}</h1>
                                @enderror
                            </div>
                            <div class="lg:w-[40%]">
                                <h1 for="" class="mb-2 block">No Handphone</h1>
                                <input type="tel" id="nomor-handphone-booking-pesawat" name="nohp_buyer" required
                                    value="{{ old('nohp_buyer') }}"
                                    class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                    placeholder="Masukkan nomor handphone penerima e-ticket">
                                @error('nohp_buyer')
                                    <h1 class="text-red-500">{{ $message }}</h1>
                                @enderror
                            </div>
                        </div>
                    </div>
                    @guest
                        <div
                            class="w-full px-5 py-3 flex items-center bg-gradient-to-r from-blue-500 to-sky-500 text-white gap-5 ">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-key-round-icon lucide-key-round">
                                    <path
                                        d="M2.586 17.414A2 2 0 0 0 2 18.828V21a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h1a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h.172a2 2 0 0 0 1.414-.586l.814-.814a6.5 6.5 0 1 0-4-4z" />
                                    <circle cx="16.5" cy="7.5" r=".5" fill="currentColor" />
                                </svg>
                            </span>
                            <h1>Log in now for easier access to your bookings</h1>
                            <a href="/login" class="py-2 px-5 border-2 rounded-sm border-white text-white">Login</a>
                        </div>
                    @endguest
                    @if ($data['dewasa'] > 0)
                        @for ($awal = 1; $awal <= $data['dewasa']; $awal++)
                            <div class="bg-white w-full border-b border-gray-300 text-[12px]">
                                <div class="w-full p-5  ">
                                    <h1>Data Penumpang Dewasa ({{ $awal }})</h1>
                                </div>
                                <div class="w-full px-5 pt-5 pb-10 flex lg:flex-row flex-col  gap-5 flex-wrap  ">
                                    <div class="lg:w-[40%]">
                                        <h1 for="" class="mb-2 block">Title / Gelar</h1>
                                        <select required name="title[dewasa][{{ $awal }}]"
                                            class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                            placeholder="Masukkan nama lengkap">
                                            <option disabled selected>Silahkan Pilih Gelar</option>
                                            <option value="Mr">Mr</option>
                                            <option value="Ms">Ms</option>
                                        </select>
                                        @error("title[dewasa][{{ $awal }}]")
                                            <h1 class="text-red-500">{{ $message }}</h1>
                                        @enderror
                                    </div>
                                    <div class="lg:w-[40%]">
                                        <h1 for="" class="mb-2 block">First Name</h1>
                                        <input type="text" required name="first_name[dewasa][{{ $awal }}]"
                                            value="{{ old("first_name[dewasa][ $awal ]") }}"
                                            class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                            placeholder="Masukkan Nama Awal">
                                        @error("first_name[dewasa][{{ $awal }}]")
                                            <h1 class="text-red-500">{{ $message }}</h1>
                                        @enderror
                                    </div>
                                    <div class="lg:w-[40%]">
                                        <h1 for="" class="mb-2 block">Last Name</h1>
                                        <input type="text" name="last_name[dewasa][{{ $awal }}]"
                                            value="{{ old("first_name[dewasa][$awal]") }}"
                                            class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                            placeholder="Masukkan Nama Akhir">
                                        @error("last_name[dewasa][{{ $awal }}]")
                                            <h1 class="text-red-500">{{ $message }}</h1>
                                        @enderror
                                    </div>
                                    <div class="lg:w-[40%]">
                                        <h1 for="" class="mb-2 block">Tanggal Lahir</h1>
                                        <input type="date" required
                                            name="tanggal_lahir[dewasa][{{ $awal }}]"
                                            value="{{ old("tanggal_lahir[dewasa][$awal]") }}"
                                            class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                            placeholder="Masukkan ">
                                        @error("tanggal_lahir[dewasa][{{ $awal }}]")
                                            <h1 class="text-red-500">{{ $message }}</h1>
                                        @enderror
                                    </div>
                                    @if ($data['isInternational'] == '1')
                                        <div class="lg:w-[40%]">
                                            <h1 for="" class="mb-2 block">Nomor Passport</h1>
                                            <input type="text" required
                                                name="passport_number[dewasa][{{ $awal }}]"
                                                class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                                placeholder="Masukkan Nama Akhir">
                                            @error("passport_number[dewasa][{{ $awal }}]")
                                                <h1 class="text-red-500">{{ $message }}</h1>
                                            @enderror
                                        </div>
                                        <div class="lg:w-[40%]">
                                            <h1 for="" class="mb-2 block">Tanggal Pembuatan Passport</h1>
                                            <input type="date" required
                                                name="passport_issue_date[dewasa][{{ $awal }}]"
                                                class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                                placeholder="Masukkan Nama Akhir">
                                            @error("passport_issue_date[dewasa][{{ $awal }}]")
                                                <h1 class="text-red-500">{{ $message }}</h1>
                                            @enderror
                                        </div>
                                        <div class="lg:w-[40%]">
                                            <h1 for="" class="mb-2 block">Tanggal Expired Passport</h1>
                                            <input type="date" required
                                                name="passport_expiry_date[dewasa][{{ $awal }}]"
                                                class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                                placeholder="Masukkan Nama Akhir">
                                            @error("passport_expiry_date[dewasa][{{ $awal }}]")
                                                <h1 class="text-red-500">{{ $message }}</h1>
                                            @enderror
                                        </div>
                                        <div class="lg:w-[40%]">
                                            <h1 class="mb-2 block">Negara Pembuatan Passport</h1>
                                            <select name="passport_issuing_country[dewasa][{{ $awal }}]"
                                                class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none ">
                                                @foreach ($daftarNegara as $negara)
                                                    <option value="{{ $negara['cca2'] }}">
                                                        {{ $negara['name']['common'] }}
                                                @endforeach
                                            </select>
                                            @error("passport_issuing_country[dewasa][{{ $awal }}]")
                                                <h1 class="text-red-500">{{ $message }}</h1>
                                            @enderror
                                        </div>
                                        <div class="lg:w-[40%]">
                                            <h1 class="mb-2 block">Kewarganegaraan</h1>
                                            <select name="nationality[dewasa][{{ $awal }}]"
                                                class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none ">
                                                @foreach ($daftarNegara as $negara)
                                                    <option value="{{ $negara['cca2'] }}">
                                                        {{ $negara['name']['common'] }}
                                                @endforeach
                                            </select>
                                            @error("nationality[dewasa][{{ $awal }}]")
                                                <h1 class="text-red-500">{{ $message }}</h1>
                                            @enderror
                                        </div>
                                    @endif
                                </div>

                            </div>
                        @endfor
                    @endif
                    @if ($data['anak'] > 0)
                        @for ($awal = 1; $awal <= $data['anak']; $awal++)
                            <div class="bg-white w-full border-b border-gray-300  text-[12px]">
                                <div class="w-full p-5  ">
                                    <h1>Data Penumpang Anak ({{ $awal }})</h1>
                                </div>
                                <div class="w-full px-5 pt-5 pb-10 flex lg:flex-row flex-col  gap-5 flex-wrap  ">
                                    <div class="lg:w-[40%]">
                                        <h1 for="" class="mb-2 block">Title / Gelar</h1>
                                        <select required name="title[anak][{{ $awal }}]"
                                            class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                            placeholder="Masukkan nama lengkap">
                                            <option disabled selected>Silahkan Pilih Gelar</option>
                                            <option value="Mr">Mr</option>
                                            <option value="Ms">Ms</option>
                                        </select>
                                    </div>
                                    <div class="lg:w-[40%]">
                                        <h1 for="" class="mb-2 block">First Name</h1>
                                        <input type="text" required name="first_name[anak][{{ $awal }}]"
                                            class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                            placeholder="Masukkan Nama Awal">
                                        @error("first_name[anak][{{ $awal }}]")
                                            <h1 class="text-red-500">{{ $message }}</h1>
                                        @enderror
                                    </div>
                                    <div class="lg:w-[40%]">
                                        <h1 for="" class="mb-2 block">Last Name</h1>
                                        <input type="text" name="last_name[anak][{{ $awal }}]"
                                            class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                            placeholder="Masukkan Nama Akhir">
                                        @error("last_name[anak][{{ $awal }}]")
                                            <h1 class="text-red-500">{{ $message }}</h1>
                                        @enderror
                                    </div>
                                    <div class="lg:w-[40%]">
                                        <h1 for="" class="mb-2 block">Tanggal Lahir</h1>
                                        <input type="date" required
                                            name="tanggal_lahir[anak][{{ $awal }}]"
                                            class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                            placeholder="Masukkan ">
                                        @error("tanggal_lahir[anak][{{ $awal }}]")
                                            <h1 class="text-red-500">{{ $message }}</h1>
                                        @enderror
                                    </div>
                                    @if ($data['isInternational'] == '1')
                                        <div class="lg:w-[40%]">
                                            <h1 for="" class="mb-2 block">Nomor Passport</h1>
                                            <input type="text" required
                                                name="passport_number[anak][{{ $awal }}]"
                                                class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                                placeholder="Masukkan Nama Akhir">
                                            @error("passport_number[anak][{{ $awal }}]")
                                                <h1 class="text-red-500">{{ $message }}</h1>
                                            @enderror
                                        </div>
                                        <div class="lg:w-[40%]">
                                            <h1 for="" class="mb-2 block">Tanggal Pembuatan Passport</h1>
                                            <input type="date" required
                                                name="passport_issue_date[anak][{{ $awal }}]"
                                                class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                                placeholder="Masukkan Nama Akhir">
                                            @error("passport_issue_date[anak][{{ $awal }}]")
                                                <h1 class="text-red-500">{{ $message }}</h1>
                                            @enderror
                                        </div>
                                        <div class="lg:w-[40%]">
                                            <h1 for="" class="mb-2 block">Tanggal Expired Passport</h1>
                                            <input type="date" required
                                                name="passport_expiry_date[anak][{{ $awal }}]"
                                                class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                                placeholder="Masukkan Nama Akhir">
                                            @error("passport_expiry_date[anak][{{ $awal }}]")
                                                <h1 class="text-red-500">{{ $message }}</h1>
                                            @enderror
                                        </div>
                                        <div class="lg:w-[40%]">
                                            <h1 class="mb-2 block">Negara Pembuatan Passport</h1>
                                            <select name="passport_issuing_country[anak][{{ $awal }}]"
                                                class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none ">
                                                @foreach ($daftarNegara as $negara)
                                                    <option value="{{ $negara['cca2'] }}">
                                                        {{ $negara['name']['common'] }}
                                                @endforeach
                                            </select>
                                            @error("passport_issuing_country[anak][{{ $awal }}]")
                                                <h1 class="text-red-500">{{ $message }}</h1>
                                            @enderror
                                        </div>
                                        <div class="lg:w-[40%]">
                                            <h1 class="mb-2 block">Kewarganegaraan</h1>
                                            <select name="nationality[anak][{{ $awal }}]"
                                                class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none ">
                                                @foreach ($daftarNegara as $negara)
                                                    <option value="{{ $negara['cca2'] }}">
                                                        {{ $negara['name']['common'] }}
                                                @endforeach
                                            </select>
                                            @error("nationality[anak][{{ $awal }}]")
                                                <h1 class="text-red-500">{{ $message }}</h1>
                                            @enderror
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endfor
                    @endif
                    @if ($data['balita'] > 0)
                        @for ($awal = 1; $awal <= $data['balita']; $awal++)
                            <div class="bg-white w-full border-b border-gray-300  text-[12px]">
                                <div class="w-full p-5  ">
                                    <h1>Data Penumpang Balita ({{ $awal }})</h1>
                                </div>
                                <div class="w-full px-5 pt-5 pb-10 flex lg:flex-row flex-col  gap-5 flex-wrap  ">
                                    <div class="lg:w-[40%]">
                                        <h1 for="" class="mb-2 block">Title / Gelar</h1>
                                        <select required name="title[balita][{{ $awal }}]"
                                            class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                            placeholder="Masukkan nama lengkap">
                                            <option disabled selected>Silahkan Pilih Gelar</option>
                                            <option value="Mr">Mr</option>
                                            <option value="Ms">Ms</option>
                                        </select>
                                    </div>
                                    <div class="lg:w-[40%]">
                                        <h1 for="" class="mb-2 block">First Name</h1>
                                        <input type="text" required name="first_name[balita][{{ $awal }}]"
                                            class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                            placeholder="Masukkan Nama Awal">
                                    </div>
                                    <div class="lg:w-[40%]">
                                        <h1 for="" class="mb-2 block">Last Name</h1>
                                        <input type="text" name="last_name[balita][{{ $awal }}]"
                                            class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                            placeholder="Masukkan Nama Akhir">
                                    </div>
                                    <div class="lg:w-[40%]">
                                        <h1 for="" class="mb-2 block">Tanggal Lahir</h1>
                                        <input type="date" required
                                            name="tanggal_lahir[balita][{{ $awal }}]"
                                            class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                            placeholder="Masukkan ">
                                    </div>
                                    @if ($data['isInternational'] == '1')
                                        <div class="lg:w-[40%]">
                                            <h1 for="" class="mb-2 block">Nomor Passport</h1>
                                            <input type="text" required
                                                name="passport_number[balita][{{ $awal }}]"
                                                class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                                placeholder="Masukkan Nama Akhir">
                                            @error("passport_number[balita][{{ $awal }}]")
                                                <h1 class="text-red-500">{{ $message }}</h1>
                                            @enderror
                                        </div>
                                        <div class="lg:w-[40%]">
                                            <h1 for="" class="mb-2 block">Tanggal Pembuatan Passport</h1>
                                            <input type="date" required
                                                name="passport_issue_date[balita][{{ $awal }}]"
                                                class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                                placeholder="Masukkan Nama Akhir">
                                            @error("passport_issue_date[balita][{{ $awal }}]")
                                                <h1 class="text-red-500">{{ $message }}</h1>
                                            @enderror
                                        </div>
                                        <div class="lg:w-[40%]">
                                            <h1 for="" class="mb-2 block">Tanggal Expired Passport</h1>
                                            <input type="date" required
                                                name="passport_expiry_date[balita][{{ $awal }}]"
                                                class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none "
                                                placeholder="Masukkan Nama Akhir">
                                            @error("passport_expiry_date[balita][{{ $awal }}]")
                                                <h1 class="text-red-500">{{ $message }}</h1>
                                            @enderror
                                        </div>
                                        <div class="lg:w-[40%]">
                                            <h1 class="mb-2 block">Negara Pembuatan Passport</h1>
                                            <select name="passport_issuing_country[balita][{{ $awal }}]"
                                                class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none ">
                                                @foreach ($daftarNegara as $negara)
                                                    <option value="{{ $negara['cca2'] }}">
                                                        {{ $negara['name']['common'] }}
                                                @endforeach
                                            </select>
                                            @error("passport_issuing_country[balita][{{ $awal }}]")
                                                <h1 class="text-red-500">{{ $message }}</h1>
                                            @enderror
                                        </div>
                                        <div class="lg:w-[40%]">
                                            <h1 class="mb-2 block">Kewarganegaraan</h1>
                                            <select name="nationality[balita][{{ $awal }}]"
                                                class="py-2 px-3 border border-sky-500 rounded-md w-full focus:outline-none ">
                                                @foreach ($daftarNegara as $negara)
                                                    <option value="{{ $negara['cca2'] }}">
                                                        {{ $negara['name']['common'] }}
                                                @endforeach
                                            </select>
                                            @error("nationality[balita][{{ $awal }}]")
                                                <h1 class="text-red-500">{{ $message }}</h1>
                                            @enderror
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endfor
                    @endif

                    <div class="p-5 text-end bg-white">
                        <button type="submit"
                            class=" py-2 px-5 rounded-full bg-sky-500 hover:bg-sky-700 text-white cursor-pointer">Lanjutkan</button>
                    </div>
                </form>
                <div class="lg:max-w-[40%] order-1 lg:order-2 ">
                    <div class="flex flex-col items-center bg-white rounded-sm p-5 mb-5">
                        <div class="">
                            <table>
                                <tr>
                                    <td colspan="3">
                                        <div class="flex items-center justify-center my-1">
                                            <img src="{{ $data['logo_maskapai'] }}" alt=""
                                                class="w-[150px] object-contain">

                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-sm  ">
                                        <h1>{{ $data['asal'] }}</h1>
                                        <h1 class="text-[10px]">
                                            {{ \Carbon\Carbon::parse($data['tanggal_keberangkatan'])->locale('id')->isoFormat('dddd,LL') }}
                                        </h1>
                                        <h1 class="text-[10px]">{{ $data['jam_keberangkatan'] }} WIB</h1>
                                    </td>
                                    <td class="px-5  text-[10px] lg:text-[12px] text-gray-500">
                                        {{ $data['waktu_penerbangan'] }}</td>
                                    <td class="text-sm  text-center">
                                        <h1>{{ $data['tujuan'] }}</h1>
                                        <h1 class="text-[10px]">
                                            {{ \Carbon\Carbon::parse($data['tanggal_kedatangan'])->locale('id')->isoFormat('dddd,LL') }}
                                        </h1>
                                        <h1 class="text-[10px]">{{ $data['jam_kedatangan'] }} WIB</h1>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="">
                                        <div class="flex items-center my-1">
                                            <div class="flex-grow border-t border-gray-200"></div>
                                            <span
                                                class="mx-3 text-[12px]  text-gray-500">{{ $data['jenis_penerbangan'] }}</span>
                                            <div class="flex-grow border-t border-gray-200"></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-center">{{ $data['kode_bandara_asal'] }}</td>
                                    <td class="text-center"></td>
                                    <td class="text-center">{{ $data['kode_bandara_tujuan'] }}</td>
                                </tr>
                            </table>
                        </div>

                    </div>
                    <div class="p-5 bg-white rounded-sm mb-5 text-[12px]">
                        <div class="py-3 border-b border-gray-300">
                            <h1 class="font-bold text-lg">Detail Harga</h1>
                        </div>
                        <div class="">
                            <table class="w-full">
                                <tr>
                                    <td class=" py-2">Harga Tiket</td>
                                    <td class=" py-2 text-right">
                                        {{ 'Rp.' . number_format($price['ticket'], 0, '', '.') . ',-' }}</td>
                                </tr>
                                <tr>
                                    <td class=" pb-2">Biaya Admin</td>
                                    <td class=" pb-2 text-right">
                                        {{ 'Rp.' . number_format($price['admin'], 0, '', '.') . ',-' }}</td>
                                </tr>
                                <tr>
                                    <td class=" pb-2 font-bold">Total Harga</td>
                                    <td class=" pb-2 font-bold text-right">
                                        {{ 'Rp.' . number_format($price['total_price'], 0, '', '.') . ',-' }}</td>
                                </tr>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-client-layout>
{{-- <script>
    let inputNoHpBookingPesawat = document.querySelector("#nomor-handphone-booking-pesawat");
    // input no hp booking pesawat
    const NoHpBookingPesawat = window.intlTelInput(inputNoHpBookingPesawat, {
        initialCountry: "id", // default Indonesia
        separateDialCode: true,
        nationalMode: false,
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/utils.js",
    });

    $('#form-booking-pesawat').on('submit', function(e) {
        inputNoHpBookingPesawat.value = NoHpBookingPesawat.getNumber();
    });
</script> --}}

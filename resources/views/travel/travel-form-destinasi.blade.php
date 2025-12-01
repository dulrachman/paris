<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full  flex justify-center pt-[120px] bg-gray-200 font-dmsans">
        <div class="lg:w-[80%] pt-5 mb-10">
            <div class="mb-5 print:hidden">
                <div class=" px-5 py-2 rounded-full flex items-center bg-white ">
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
                    <div class=" border-t-4 border-gray-200 grow-2"></div>
                    <div class="p-5 rounded-full bg-gray-200 text-white shadow">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-wallet-icon lucide-wallet">
                            <path
                                d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1" />
                            <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4" />
                        </svg>
                    </div>

                    <div class=" border-t-4 border-gray-200  grow-2"></div>
                    <div class="p-5 rounded-full bg-gray-200 text-white shadow">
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
            </div>
            <form action="/travel/menu-pembayaran/tour" method="POST" id="form-travel-tour-reservation">
                @csrf

                <input type="hidden" name="destination-id" value="{{ $destinasi->id }}">
                <div class="flex lg:flex-row flex-col gap-5">
                    <div class="lg:w-[60%] w-full">
                        <div class="mb-5 px-5  lg:px-0">
                            <h1 class="text-2xl font-bold">Pemesanan Anda</h1>
                            <h2 class="text-gray-500">isi data anda dan review pesanan anda</h2>
                        </div>
                        <div class="mb-5 bg-white  rounded-xs text-sm">
                            <div class="p-5 border-b border-b-gray-300">
                                <h1 class="text-lg font-bold text-sky-500">Kontak Pemesan</h1>
                            </div>
                            <div class="px-5 pt-5">
                                <div class="flex flex-col gap-5">
                                    <label for="">Nama Lengkap</label>
                                    <input type="text" required name="contact-name"
                                        class="px-3 py-2 focus:outline-none border rounded-xs border-gray-300"
                                        placeholder="Masukkan nama lengkap anda"></input>
                                </div>
                            </div>
                            <div class="p-5 flex lg:flex-row flex-col gap-5">
                                <div class="flex w-full flex-col gap-5">
                                    <label for="">Nomor HP</label>
                                    <input type="tel" id="nomor-handphone-booking-tour" name="nohp-booking-tour"
                                        required
                                        class="w-full px-3 py-2 focus:outline-none border rounded-xs border-gray-300"
                                        placeholder="Masukkan nama lengkap anda"></input>
                                </div>
                                <div class="flex w-full flex-col gap-5">
                                    <label for="">Email</label>
                                    <input type="email" name="email" required
                                        class="px-3 py-2 focus:outline-none border rounded-xs border-gray-300"
                                        placeholder="Masukkan email anda"></input>
                                </div>
                            </div>
                        </div>
                        <div class="mb-5 px-5 lg:px-0">
                            <h1 class="text-2xl font-bold">Data Pengunjung</h1>
                            <h2 class="text-gray-500">isi data pengunjung dibawah ini</h2>
                        </div>
                        @if ($dataturis['dewasa']['jumlah_turis'] > 0)
                            @for ($awal = 1; $awal <= $dataturis['dewasa']['jumlah_turis']; $awal++)
                                <div class="mb-5 bg-white rounded-xs text-sm">
                                    <div class="p-5 border-b border-b-gray-300">
                                        <h1 class="text-lg font-bold text-sky-500">
                                            Pengunjung Dewasa ({{ $awal }})
                                        </h1>
                                    </div>

                                    <div class="p-5">
                                        <div class="flex lg:flex-row flex-col gap-5">
                                            <div class="flex w-full flex-col gap-5 mb-5">
                                                <label for="pengunjung-dewasa-nama-{{ $awal }}">Nama</label>
                                                <input type="text" required
                                                    name="pengunjung_dewasa[{{ $awal }}][name]"
                                                    id="pengunjung-dewasa-nama-{{ $awal }}"
                                                    class="px-3 py-2 focus:outline-none border rounded-xs border-gray-300"
                                                    placeholder="Masukkan Nama">
                                            </div>
                                            <div class="flex w-full flex-col gap-5 mb-5">
                                                <label>Kategori Pengunjung</label>
                                                <input type="text" required
                                                    name="pengunjung_dewasa[{{ $awal }}][category]"
                                                    class="px-3 py-2 bg-gray-300 focus:outline-none border rounded-xs border-gray-300"
                                                    value="Dewasa" readonly>
                                            </div>
                                        </div>

                                        <div class="flex lg:flex-row flex-col gap-5">

                                            <div class="flex w-full flex-col gap-5 mb-5">
                                                <label for="pengunjung-dewasa-umur-{{ $awal }}">Umur</label>
                                                <input type="number" name="pengunjung_dewasa[{{ $awal }}][age]"
                                                    required id="pengunjung-dewasa-umur-{{ $awal }}"
                                                    class="px-3 py-2 focus:outline-none border rounded-xs border-gray-300"
                                                    placeholder="Masukkan umur">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        @endif
                        @if ($dataturis['anak']['jumlah_turis'] > 0)
                            @for ($awal = 1; $awal <= $dataturis['anak']['jumlah_turis']; $awal++)
                                <div class="mb-5 bg-white rounded-xs text-sm">
                                    <div class="p-5 border-b border-b-gray-300">
                                        <h1 class="text-lg font-bold text-sky-500">
                                            Pengunjung anak ({{ $awal }})
                                        </h1>
                                    </div>

                                    <div class="p-5">
                                        <div class="flex lg:flex-row flex-col gap-5">
                                            <div class="flex w-full flex-col gap-5 mb-5">
                                                <label for="pengunjung-anak-nama-{{ $awal }}">Nama</label>
                                                <input type="text" required
                                                    name="pengunjung_anak[{{ $awal }}][name]"
                                                    id="pengunjung-anak-nama-{{ $awal }}"
                                                    class="px-3 py-2 focus:outline-none border rounded-xs border-gray-300"
                                                    placeholder="Masukkan Nama">
                                            </div>
                                            <div class="flex w-full flex-col gap-5 mb-5">
                                                <label>Kategori Pengunjung</label>
                                                <input type="text" required
                                                    name="pengunjung_anak[{{ $awal }}][category]"
                                                    class="px-3 py-2 bg-gray-300 focus:outline-none border rounded-xs border-gray-300"
                                                    value="anak" readonly>
                                            </div>
                                        </div>

                                        <div class="flex lg:flex-row flex-col gap-5">

                                            <div class="flex w-full flex-col gap-5 mb-5">
                                                <label for="pengunjung-anak-umur-{{ $awal }}">Umur</label>
                                                <input type="number"
                                                    name="pengunjung_anak[{{ $awal }}][age]"
                                                    id="pengunjung-anak-umur-{{ $awal }}"
                                                    class="px-3 py-2 focus:outline-none border rounded-xs border-gray-300"
                                                    placeholder="Masukkan umur">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        @endif
                        @if ($dataturis['balita']['jumlah_turis'] > 0)
                            @for ($awal = 1; $awal <= $dataturis['balita']['jumlah_turis']; $awal++)
                                <div class="mb-5 bg-white rounded-xs text-sm">
                                    <div class="p-5 border-b border-b-gray-300">
                                        <h1 class="text-lg font-bold text-sky-500">
                                            Pengunjung balita ({{ $awal }})
                                        </h1>
                                    </div>

                                    <div class="p-5">
                                        <div class="flex lg:flex-row flex-col gap-5">
                                            <div class="flex w-full flex-col gap-5 mb-5">
                                                <label for="pengunjung-balita-nama-{{ $awal }}">Nama</label>
                                                <input type="text" required
                                                    name="pengunjung_balita[{{ $awal }}][name]"
                                                    id="pengunjung-balita-nama-{{ $awal }}"
                                                    class="px-3 py-2 focus:outline-none border rounded-xs border-gray-300"
                                                    placeholder="Masukkan Nama">
                                            </div>
                                            <div class="flex w-full flex-col gap-5 mb-5">
                                                <label>Kategori Pengunjung</label>
                                                <input type="text" required
                                                    name="pengunjung_balita[{{ $awal }}][category]"
                                                    class="px-3 py-2 bg-gray-300 focus:outline-none border rounded-xs border-gray-300"
                                                    value="balita" readonly>
                                            </div>
                                        </div>

                                        <div class="flex lg:flex-row flex-col gap-5">

                                            <div class="flex w-full flex-col gap-5 mb-5">
                                                <label for="pengunjung-balita-umur-{{ $awal }}">Umur</label>
                                                <input type="number"
                                                    name="pengunjung_balita[{{ $awal }}][age]"
                                                    id="pengunjung-balita-umur-{{ $awal }}"
                                                    class="px-3 py-2 focus:outline-none border rounded-xs border-gray-300"
                                                    placeholder="Masukkan umur">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        @endif
                    </div>
                    <div class="lg:w-[40%] w-full">
                        <div class="bg-white rounded-xs text-sm">
                            <div class="p-5 border-b border-gray-300 text-sky-500  flex items-center gap-5">
                                <span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-calendar-range-icon lucide-calendar-range">
                                        <rect width="18" height="18" x="3" y="4" rx="2" />
                                        <path d="M16 2v4" />
                                        <path d="M3 10h18" />
                                        <path d="M8 2v4" />
                                        <path d="M17 14h-6" />
                                        <path d="M13 18H7" />
                                        <path d="M7 14h.01" />
                                        <path d="M17 18h.01" />
                                    </svg></span>
                                <span class="text-lg font-bold">Ringkasan Pesanan</span>
                            </div>
                            <div class="flex items-center gap-5 p-5">
                                <img src="{{ asset('storage/' . $destinasi->destination_img) }}"
                                    class="w-[100px] max-h-[100px] object-cover rounded-lg" alt="">
                                <div class="">
                                    <h1 class="text-lg font-bold">{{ $destinasi->destination_name }}</h1>
                                    <h2 class="text-sm text-gray-500">{{ $destinasi->city }}</h2>
                                </div>
                            </div>
                            <div class="p-5 bg-white border-y border-gray-300">
                                <table class="w-full">
                                    <tr>
                                        <td class="py-1">
                                            <div class="flex justify-between pr-2">
                                                Tanggal Kunjungan
                                                <span>:</span>
                                            </div>
                                        </td>
                                        <td class="py-1 font-bold text-sky-500">
                                            {{ \Carbon\Carbon::parse($tanggal)->locale('id')->isoFormat('LL') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1">
                                            <div class="flex justify-between pr-2">
                                                Waktu
                                                <span>:</span>
                                            </div>
                                        </td>
                                        <td class="py-1 font-bold text-sky-500">
                                            {{ \Carbon\Carbon::parse($tanggal)->locale('id')->isoFormat('hh:mm') }} WIB
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="py-1">
                                            <div class="flex justify-between pr-2">
                                                Jumlah Tamu
                                                <span>:</span>
                                            </div>
                                        </td>
                                        <td class="py-1 font-bold text-sky-500">
                                            <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                                            <input type="hidden" name="jumlah-turis-dewasa"
                                                value={{ $dataturis['dewasa']['jumlah_turis'] }}>
                                            <input type="hidden" name="jumlah-turis-anak"
                                                value={{ $dataturis['anak']['jumlah_turis'] }}>
                                            <input type="hidden" name="jumlah-turis-balita"
                                                value={{ $dataturis['balita']['jumlah_turis'] }}>
                                            @if ($dataturis['dewasa']['jumlah_turis'] != 0)
                                                <span class="uppercase">{{ $dataturis['dewasa']['jumlah_turis'] }}
                                                    DEWASA</span>
                                            @endif
                                            @if ($dataturis['anak']['jumlah_turis'] != 0)
                                                <span class="uppercase">{{ $dataturis['anak']['jumlah_turis'] }}
                                                    ANAK</span>
                                            @endif
                                            @if ($dataturis['balita']['jumlah_turis'] != 0)
                                                <span class="uppercase">{{ $dataturis['balita']['jumlah_turis'] }}
                                                    BALITA</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>

                            </div>
                            <div class="p-5 bg-white">
                                <table class="w-full">
                                    <tr>
                                        <td colspan="2">
                                            <div class="flex justify-between  font-bold">
                                                <span class="text-lg">Total Harga</span>
                                                <span
                                                    class="text-lg text-green-500">{{ 'Rp.' . number_format($total, 0, '', '.') . ',-' }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                    @if ($dataturis['dewasa']['harga'] > 0)
                                        <tr>
                                            <td class="text-start">Dewasa
                                                x({{ $dataturis['dewasa']['jumlah_turis'] }})
                                            </td>
                                            <td class="text-end">
                                                {{ 'Rp.' . number_format($dataturis['dewasa']['harga'], 0, '', '.') . ',-' }}
                                            </td>
                                        </tr>
                                    @endif
                                    @if ($dataturis['anak']['harga'] > 0)
                                        <tr>
                                            <td class="text-start">Anak-Anak
                                                x({{ $dataturis['anak']['jumlah_turis'] }})
                                            </td>
                                            <td class="text-end">
                                                {{ 'Rp.' . number_format($dataturis['anak']['harga'], 0, '', '.') . ',-' }}
                                            </td>
                                        </tr>
                                    @endif
                                    @if ($dataturis['balita']['harga'] > 0)
                                        <tr>
                                            <td class="text-start">Balita
                                                x({{ $dataturis['balita']['jumlah_turis'] }})
                                            </td>
                                            <td class="text-end">
                                                {{ 'Rp.' . number_format($dataturis['balita']['harga'], 0, '', '.') . ',-' }}
                                            </td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td colspan="2">
                                            <div class="my-2">
                                                <button type="submit"
                                                    class="py-2 w-full bg-sky-500 hover:bg-sky-700 text-white cursor-pointer rounded-md">Lanjutkan
                                                    Pembayaran</button>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-client-layout>
<script>
    let inputNoHpBookingTour = document.querySelector("#nomor-handphone-booking-tour");
    // input no hp booking pesawat
    window.intlTelInput(inputNoHpBookingTour, {
        initialCountry: "id", // default Indonesia
        separateDialCode: true,
    });
    const nohpbookingtour = window.intlTelInput(inputNoHpBookingTour, {
        initialCountry: "id", // default Indonesia
        separateDialCode: true,
        nationalMode: false,
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/utils.js",
    });
    $('#form-travel-tour-reservation').on('submit', function(e) {

        inputNoHpBookingTour.value = nohpbookingtour.getNumber();


    });
</script>

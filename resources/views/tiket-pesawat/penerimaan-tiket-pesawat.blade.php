<x-client-layout>
    <x-slot:title>
        {{ $title ?? 'Penerimaan Tiket Pesawat' }}
    </x-slot:title>

    <div class="w-full min-h-[700px]  pt-[120px] print:pt-0 flex flex-col items-center bg-gray-200 font-dmsans ">
        <div class="lg:w-[80%] w-full lg:mb-10 relative   print:bg-white">
            <div class="mb-5 print:hidden ">
                <div class=" px-5 py-2 rounded-full flex items-center  ">
                    <div class="lg:p-5 p-2 rounded-full bg-sky-500 text-white shadow">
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
                    <div class=" border-t-4 border-sky-500 grow-2"></div>
                    <div class="lg:p-5 p-2 rounded-full bg-sky-500 text-white shadow">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-wallet-icon lucide-wallet">
                            <path
                                d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1" />
                            <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4" />
                        </svg>
                    </div>

                    <div class=" border-t-4 border-sky-500 grow-2"></div>
                    <div class="lg:p-5 p-2 rounded-full bg-sky-500 text-white shadow">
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

            <div class="bg-white relative ">
                <div class="flex justify-between border-b border-gray-200 overflow-hidden">
                    <div class="lg:p-5 p-2 ">
                        <img src="{{ $data['flightdetail'][0]['flightIcon'] }}" alt="" class="w-[150px]">
                    </div>
                    <div class="bg-gray-800 flex  lg:p-5 p-2 items-center justify-center ">
                        <img src="{{ asset('img/tiket-putih.png') }}" alt="" class="w-[80px]">
                    </div>
                </div>
                <div class=" flex lg:flex-row flex-col justify-between mb-5">
                    <div class=" border-l-4 border-l-sky-500 lg:pl-5 px-2 py-5">
                        <table class="w-full">
                            <tr class="lg:text-[15px] text-[12px] font-bold">
                                <td colspan="2">
                                    <h1 class="uppercase">Bukti Pembelian (Receipt)</h1>
                                </td>
                            </tr>
                            <tr class="lg:text-xs md:text-xs text-[10px] text-gray-500 font-light">
                                <td class=" pt-1">TRANSACTION-ID</td>
                                <td class="pl-5 pt-1">{{ $transaction->id }}</td>
                            </tr>
                            <tr class="lg:text-xs md:text-xs text-[10px] text-gray-500 font-light">
                                <td class=" pt-1">BOOKING-CODE</td>
                                <td class="pl-5 pt-1">{{ $transaction->booking_code }}</td>
                            </tr>
                            <tr class="lg:text-xs md:text-xs text-[10px] text-gray-500 font-light">
                                <td class=" pt-1">TRANSACTION STATUS</td>
                                <td
                                    class="pl-5 pt-1 uppercase {{ $transaction->status == 'lunas' ? 'text-green-500' : 'text-red-500' }}">
                                    {{ $transaction->status }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="border-l-4 lg:border-l-0 border-l-sky-500 lg:pr-5 px-2 py-5">
                        <table class="w-full">
                            <tr class="lg:text-[15px] text-[12px] font-bold">
                                <td colspan="2">
                                    <h1 class="uppercase">Data Pemesan</h1>
                                </td>
                            </tr>
                            <tr class="lg:text-xs md:text-xs text-[10px] text-gray-500 font-light">
                                <td>Nama</td>
                                <td class="pl-5 pt-1">{{ $data['buyer']['name'] }}</td>
                            </tr>
                            <tr class="lg:text-xs md:text-xs text-[10px] text-gray-500 font-light">
                                <td>No Hp</td>
                                <td class="pl-5 pt-1">{{ $data['buyer']['telp_number'] }}</td>
                            </tr>
                            <tr class="lg:text-xs md:text-xs text-[10px] text-gray-500 font-light">
                                <td>Email</td>
                                <td class="pl-5 pt-1 uppercase ">
                                    {{ $data['buyer']['email'] }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="lg:hidden md:hidden px-2 text-[12px] mb-5">
                    <table class="w-full ">
                        <tr>
                            <td class="w-[50%] py-2">Nama Maskapai</td>
                            <td class="w-[50%] py-2">{{ $data['flightdetail'][0]['flightName'] }}</td>
                        </tr>
                        <tr>
                            <td class="w-[50%] py-2">Nomor Penerbangan</td>
                            <td class="w-[50%] py-2">{{ $data['flightdetail'][0]['flightCode'] }}</td>
                        </tr>
                        <tr>
                            <td class="w-[50%] py-2">Rute Penerbangan</td>
                            <td class="w-[50%] py-2" colspan="2" class="px-3 py-2 ">
                                <h1 class="font-light">{{ $data['flightdetail'][0]['originName'] }} ->
                                    {{ $data['flightdetail'][0]['destinationName'] }}</h1>
                            </td>
                        </tr>
                        <tr>
                            <td class="w-[50%] py-2">Estimasi Waktu Penerbangan</td>
                            <td class="w-[50%] py-2">{{ $data['flightdetail'][0]['durationDetail'] }}</td>
                        </tr>
                        <tr>
                            <td class="w-[50%] py-2">Waktu Transit</td>
                            <td
                                class="w-[50%] py-2 {{ $data['flightdetail'][0]['transitTime'] != '0j0m' ? 'text-red-500' : 'text-green-500' }}">
                                {{ $data['flightdetail'][0]['transitTime'] != '0j0m' ? $data['flightdetail'][0]['transitTime'] : 'Tidak Transit' }}
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="px-5 mb-5 items-center justify-center hidden md:block lg:block ">
                    <table class="w-full">
                        <tr class="lg:text-sm md:text-xs font-bold capitalize bg-gray-200 text-black">
                            <td colspan="2" class="px-3 py-2  ">
                                <h1 class="">Nama Maskapai</h1>
                            </td>
                            <td colspan="2" class="px-3 py-2  ">
                                <h1 class="">Nomor Penerbangan</h1>
                            </td>
                            <td colspan="2" class="px-3 py-2  ">
                                <h1 class="">Rute Penerbangan</h1>
                            </td>
                            <td colspan="2" class="px-3 py-2  ">
                                <h1 class="">Estimasi Waktu Penerbangan</h1>
                            </td>
                            <td colspan="2" class="px-3 py-2  ">
                                <h1 class="">Waktu Transit</h1>
                            </td>
                        </tr>
                        <tr class="lg:text-sm md:text-xs capitalize">
                            <td colspan="2" class="px-3 py-2 ">
                                <h1 class="font-light">{{ $data['flightdetail'][0]['flightName'] }}</h1>
                            </td>
                            <td colspan="2" class="px-3 py-2 ">
                                <h1 class="font-light">{{ $data['flightdetail'][0]['flightCode'] }}</h1>
                            </td>
                            <td colspan="2" class="px-3 py-2 ">
                                <h1 class="font-light">{{ $data['flightdetail'][0]['originName'] }} ->
                                    {{ $data['flightdetail'][0]['destinationName'] }}</h1>
                            </td>
                            <td colspan="2" class="px-3 py-2 ">
                                <h1 class="font-light">{{ $data['flightdetail'][0]['durationDetail'] }}</h1>
                            </td>
                            <td colspan="2" class="px-3 py-2 ">
                                <h1 class="font-light">
                                    {{ $data['flightdetail'][0]['transitTime'] != '0j0m' ? $data['flightdetail'][0]['transitTime'] : 'Tidak Transit' }}
                                </h1>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="lg:px-5 px-2 mb-5">
                    <table class="w-full">
                        <tr class="bg-gray-200 text-black lg:text-sm md:text-xs text-[12px] font-bold">
                            <td class="px-3 py-2">Nama</td>
                            <td class="px-3 py-2">Kategori</td>
                            <td class="px-3 py-2">Tanggal Lahir</td>
                        </tr>
                        @if ($data['passengers'])
                            @if (!empty($data['passengers']['adults']))
                                @foreach ($data['passengers']['adults'] as $index => $adult)
                                    <tr>
                                        <td class="px-3 py-2 font-light lg:text-sm text-[10px]">
                                            {{ $adult['title'] . '.' . $adult['first_name'] . ' ' . (isset($adult['last_name']) ? $adult['last_name'] : '') }}
                                        </td>
                                        <td class="px-3 py-2 font-light lg:text-sm text-[10px]">Dewasa</td>
                                        <td class="px-3 py-2 font-light lg:text-sm text-[10px]">
                                            {{ $adult['date_of_birth'] }}</td>
                                    </tr>
                                @endforeach
                            @endif
                        @endif
                        @if ($data['passengers'])
                            @if (!empty($data['passengers']['children']))
                                @foreach ($data['passengers']['children'] as $index => $children)
                                    <tr>
                                        <td class="px-3 py-2 font-light lg:text-sm text-[10px]">
                                            {{ $children['title'] . '.' . $children['first_name'] . ' ' . (isset($children['last_name']) ? $children['last_name'] : '') }}
                                        </td>
                                        <td class="px-3 py-2 font-light lg:text-sm text-[10px]">Anak</td>
                                        <td class="px-3 py-2 font-light lg:text-sm text-[10px]">
                                            {{ $children['date_of_birth'] }}</td>
                                    </tr>
                                @endforeach
                            @endif
                        @endif
                        @if ($data['passengers'])
                            @if (!empty($data['passengers']['infants']))
                                @foreach ($data['passengers']['infants'] as $index => $infant)
                                    <tr>
                                        <td class="px-3 py-2 font-light lg:text-sm text-[10px]">
                                            {{ $infant['title'] . '.' . $infant['first_name'] . ' ' . (isset( $infant['last_name']) ?  $infant['last_name'] : '') }}
                                        </td>
                                        <td class="px-3 py-2 font-light lg:text-sm text-[10px]">Dewasa</td>
                                        <td class="px-3 py-2 font-light lg:text-sm text-[10px]">
                                            {{ $infant['date_of_birth'] }}</td>
                                    </tr>
                                @endforeach
                            @endif
                        @endif
                    </table>
                </div>
                <div class="lg:p-5 p-2 mb-5 lg:text-sm md:text-xs text-[12px]">
                    <div class="px-3 py-2 font-bold bg-gray-200">
                        <h1>Detail Pembelian</h1>
                    </div>
                    <div class="w-full">
                        <table class="w-full">
                            <tr class="border">
                                <td class="border p-2 border-gray-200">Total Harga</td>
                                <td class="border p-2 border-gray-200">
                                    {{ 'Rp.' . number_format($data['nominal'], 0, '', '.') . ',-' }}</td>
                            </tr>
                            <tr class="border">
                                <td class="border p-2 border-gray-200">Status Transaksi</td>
                                <td
                                    class="border p-2 border-gray-200  uppercase {{ $transaction->status == 'lunas' ? 'text-green-500' : 'text-red-500' }}">
                                    {{ $transaction->status }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="lg:px-5 lg:pb-20 pb-32  ">
                    <img src="{{ asset('img/logo/pembayaran-sukses-logo.png') }}" alt="" class="w-[150px]">
                </div>
                <div
                    class="px-5 py-2 absolute bottom-0 w-full text-center bg-sky-500 text-white font-light text-sm md:text-xs">
                    <div class="py-2">
                        <span>Syarat dan Ketentuan berlaku,Silahkan kunjungi <a
                                href="https://untuq.com/termsandconditions" class="text-gray-200 hover:underline"
                                target="_blank">https://untuq.com/termsandconditions</a></span>
                    </div>

                    @if ($transaction->status == 'lunas')
                        @if ($transaction->eticketpdf != null)
                            <a href="/cetak-tiket-pesawat/{{ $transaction->id }}"
                                class="w-full block bg-white text-sky-500 py-2 hover:bg-gray-200 cursor-pointer transition-all duration-300"
                                target="_blank">
                                <div class="">
                                    Download Tiket
                                </div>
                            </a>
                        @else
                            <div class="w-full text-center bg-white text-orange-500">
                                <h1>Tiket Sedang dalam proses,silahkan lakukan check booking secara berkala</h1>
                            </div>
                        @endif

                    @endif
                </div>
            </div>

        </div>
    </div>
</x-client-layout>

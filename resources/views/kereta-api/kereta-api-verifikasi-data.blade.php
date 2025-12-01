<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full flex justify-center pt-[120px]  bg-gray-200 pb-5">
        <div class="lg:w-[80%] w-full">
            <div data-aos="fade-up" class="w-full p-5 rounded-md bg-white text-sm shadow-md">
                <div class="w-full flex lg:flex-row flex-col gap-5 items-start mb-5  ">
                    <div class="lg:w-[40%] w-full  rounded-md p-5  bg-white border-r border-gray-200 text-[12px]">
                        <h1 class="uppercase font-bold text-sky-500">Pemesanan Anda </h1>
                        <h2 class=" text-gray-500 mb-5 text-[10px]">Berikut adalah detail pemesanan anda</h2>
                        <div class="">
                            <div class="mb-5 w-full">
                                <h1 class="mb-1">Nama Pemesan</h1>
                                <input disabled type="text"
                                    class="w-full bg-gray-200 rounded-md  py-2 px-3 focus:outline-none"
                                    value="{{ $data['customerdetail']['customername'] }}" placeholder="Nama Pemesan">
                            </div>
                            <div class="mb-5 w-full">
                                <h1 class="mb-1">Email Pemesan</h1>
                                <input disabled type="text"
                                    class="w-full bg-gray-200 rounded-md  py-2 px-3 focus:outline-none"
                                    value="{{ $data['customerdetail']['email'] }}" placeholder="Pemesan@gmail.com">
                            </div>
                            <div class="mb-5 w-full">
                                <h1 class="mb-1">NoHp </h1>
                                <input disabled type="text"
                                    class="w-full bg-gray-200 rounded-md  py-2 px-3 focus:outline-none"
                                    value="{{ $data['customerdetail']['phone'] }}" placeholder="+6287788221533">
                            </div>
                        </div>
                        <div class="border-t-2 border-gray-300 py-5">
                            <h1 class="text-md font-bold text-sky-500 uppercase ">Total Biaya</h1>
                            <table class="w-full">
                                <tr class="">
                                    <td class="p-2">Harga Tiket</td>
                                    <td class="p-2">{{ 'Rp.' . number_format($data['amount'], 0, '', '.') . ',-' }}
                                    </td>
                                </tr>
                                <tr class="">
                                    <td class="p-2">Biaya Admin</td>
                                    <td class="p-2">{{ 'Rp.' . number_format($data['admin'], 0, '', '.') . ',-' }}
                                    </td>
                                </tr>
                                <tr class="">
                                    <td class="p-2">Discount</td>
                                    <td class="p-2">{{ 'Rp.' . number_format($data['discount'], 0, '', '.') . ',-' }}
                                    </td>
                                </tr>
                                <tr class="bg-gray-200">
                                    <td class="p-2 uppercase font-bold">Total Harga</td>
                                    <td class="p-2 uppercase font-bold">
                                        {{ 'Rp.' . number_format($data['totalamount'], 0, '', '.') . ',-' }}</td>

                                </tr>
                            </table>
                            <div class="my-5">
                                <a href="/kereta-api/map-kursi-penumpang/{{ $data['bookingcode'] }}"
                                    class="w-full flex gap-5 justify-center items-center mb-3 py-2 bg-sky-500 hover:bg-sky-600 text-white rounded-sm ">
                                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]"
                                            viewBox="0 0 24 24">
                                            <path fill="currentColor"
                                                d="M7.885 6.577q-.69 0-1.192-.501t-.5-1.191t.5-1.192t1.192-.5t1.191.5t.501 1.191t-.501 1.192t-1.191.501M6.44 19L4.039 7H5.05l2.2 11H14v1zm12.636 2.385L16.523 17H8.102l-1.425-6.796q-.217-1.027.466-1.75q.684-.723 1.596-.723q.701 0 1.289.419t.749 1.146L11.992 15h4.549l3.401 5.885z" />
                                        </svg></span>
                                    <span>Ubah Kursi</span>
                                </a>
                                <a href="/kereta-api/cancel-book/{{ $data['bookingcode'] }}" onclick="return confirm('Apakah anda yakin membatalkan booking?')"
                                    class="w-full flex gap-5 justify-center items-center mb-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-sm ">
                                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 256 256"><path fill="currentColor" d="M208 32h-24v-8a8 8 0 0 0-16 0v8H88v-8a8 8 0 0 0-16 0v8H48a16 16 0 0 0-16 16v160a16 16 0 0 0 16 16h160a16 16 0 0 0 16-16V48a16 16 0 0 0-16-16M72 48v8a8 8 0 0 0 16 0v-8h80v8a8 8 0 0 0 16 0v-8h24v32H48V48Zm136 160H48V96h160zm-50.34-74.34L139.31 152l18.35 18.34a8 8 0 0 1-11.32 11.32L128 163.31l-18.34 18.35a8 8 0 0 1-11.32-11.32L116.69 152l-18.35-18.34a8 8 0 0 1 11.32-11.32L128 140.69l18.34-18.35a8 8 0 0 1 11.32 11.32"/></svg></span>
                                    <span>Batal Booking</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="lg:w-[60%] w-full ">
                        <div data-aos="fade-right"
                            class="w-full mb-5  bg-sky-500 text-white transition-all duration-300 ease-out overflow-hidden  shadow-md rounded-md  text-[12px]  ">
                            <div class="flex p-5 items-center justify-between ">
                                <div class="">
                                    <h1 class="font-bold">{{ $data['trainname'] }}</h1>
                                    <h2 class="text-sm text-gray-200">{{ $data['transactionid'] }}</h2>
                                </div>
                                <div class="  flex justify-center gap-5 ">
                                    <div class="">
                                        <h1 class="font-bold ">{{ $data['departtime'] }} WIB</h1>
                                        <h2 class="text-gray-200 text-center">{{ $data['stasiunoriginname'] }}</h2>
                                    </div>
                                    <div class=" flex flex-col items-center justify-center">
                                        <span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-move-right-icon lucide-move-right">
                                                <path d="M18 8L22 12L18 16" />
                                                <path d="M2 12H22" />
                                            </svg>
                                        </span>

                                    </div>
                                    <div class="">
                                        <h1 class="font-bold ">{{ $data['arrivaltime'] }} WIB</h1>
                                        <h2 class="text-gray-200 text-center">{{ $data['stasiundestname'] }}</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="w-full">
                            {{-- foreach --}}
                            @foreach ($data['paxes'] as $index => $passenger)
                                <div class="w-full text-[10px] mb-5">
                                    <div class="mb-2 text-sky-500  text-md">
                                        Form Penumpang {{ $index + 1 }}
                                    </div>
                                    <div class="w-full mb-3">
                                        <h1 class="mb-2">Nomor KTP</h1>
                                        <input disabled type="text" value="{{ $passenger['idnumber'] }}"
                                            class="w-full focus:outline-none bg-gray-200 rounded-md py-2 px-3"
                                            placeholder="Masukkan KTP Anda">
                                    </div>

                                    <div class="w-full mb-3">
                                        <h1 class="mb-2">Nama</h1>
                                        <input disabled type="text" value="{{ $passenger['name'] }}"
                                            class="w-full focus:outline-none bg-gray-200 rounded-md py-2 px-3"
                                            placeholder="Masukkan Nama Anda">
                                    </div>
                                    <div class="w-full mb-3">
                                        <h1 class="mb-2">Tanggal Lahir</h1>
                                        <input disabled type="date" value="{{ $passenger['birthdate'] }}"
                                            class="w-full focus:outline-none bg-gray-200 rounded-md py-2 px-3"
                                            placeholder="Masukkan KTP Anda">
                                    </div>
                                    <div class="w-full mb-3">
                                        <h1 class="mb-2">Jenis Gerbong</h1>
                                        <input disabled type="input" value="{{ $passenger['wagonCode'] }}"
                                            class="w-full focus:outline-none bg-gray-200 rounded-md py-2 px-3"
                                            placeholder="Masukkan KTP Anda">
                                    </div>
                                    <div class="w-full mb-3">
                                        <h1 class="mb-2">Nomor Gerbong</h1>
                                        <input disabled type="input" value="{{ $passenger['wagonNumber'] }}"
                                            class="w-full focus:outline-none bg-gray-200 rounded-md py-2 px-3"
                                            placeholder="Masukkan KTP Anda">
                                    </div>
                                    <div class="w-full mb-3">
                                        <h1 class="mb-2">Kolom</h1>
                                        <input disabled type="input" value="{{ $passenger['column'] }}"
                                            class="w-full focus:outline-none bg-gray-200 rounded-md py-2 px-3"
                                            placeholder="Masukkan KTP Anda">
                                    </div>
                                    <div class="w-full mb-3">
                                        <h1 class="mb-2">Baris</h1>
                                        <input disabled type="input" value="{{ $passenger['row'] }}"
                                            class="w-full focus:outline-none bg-gray-200 rounded-md py-2 px-3"
                                            placeholder="Masukkan KTP Anda">
                                    </div>
                                    <div class="w-full mb-3">
                                        <h1 class="mb-2">Total Harga</h1>
                                        <input disabled type="input" value="{{ $passenger['amount'] }}"
                                            class="w-full focus:outline-none bg-gray-200 rounded-md py-2 px-3"
                                            placeholder="Masukkan KTP Anda">
                                    </div>

                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
                <div class="">
                    <a href="/kereta-api/bayar/{{ $data['bookingcode'] }}"
                        class="w-full block py-2 px-5 text-center rounded-md cursor-pointer bg-sky-500 hover:bg-sky-700 transition ease-out duration-300 text-white">Lanjutkan
                        Pembayaran</a>
                </div>
            </div>

        </div>
    </div>
</x-client-layout>

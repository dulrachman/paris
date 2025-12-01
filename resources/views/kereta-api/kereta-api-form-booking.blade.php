<x-kereta-api-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="w-full flex justify-center pt-[170px] lg:pt-[60px]    pb-10 bg-gray-100 font-dmsans ">
        <div class="lg:w-[60%] w-full flex flex-col gap-5 items-center">
            <div data-aos="fade-up"
                class="transition-all duration-300 ease-in-out overflow-hidden p-5  lg:text-sm text-[12px]">
                <div class="flex lg:flex-row flex-col gap-10">
                    <div class="">
                        <h1 class="font-bold mb-2">Detail information</h1>

                        <div class="">
                            <h1 class="text-[12px] uppercase">{{ $data['trainname'] }}</h1>
                            <h2 class="text-[12px] uppercase">{{ $data['noka'] }}</h2>
                            <h2 class="text-[12px] uppercase">Subclass : {{ $data['subclass'] }}</h2>
                        </div>
                    </div>
                    <div class="">
                        <div class="relative  border-l-2 border-dashed border-sky-500 flex gap-5 pl-3 pb-10">
                            <div
                                class="w-[10px] h-[10px] bg-sky-500 rounded-full absolute top-0 left-0 -translate-y-[90%] -translate-x-[55%]">
                            </div>
                            <div class="">
                                <h1 class="font-bold">
                                    {{ \Carbon\Carbon::parse($data['departdatetime'])->locale('id')->isoFormat('hh:mm') }}
                                    WIB</h1>
                                <h1 class="">
                                    {{ \Carbon\Carbon::parse($data['departdatetime'])->locale('id')->isoFormat('dddd,LL') }}
                                </h1>
                            </div>
                            <div class="">
                                <h1 class="font-bold">{{ $data['stasiunorgcode'] }}</h1>
                                <h2>{{ $data['trainname'] }}</h2>
                            </div>
                        </div>
                        <div class="relative  border-l-2 border-dashed border-sky-500 flex gap-5 pl-3 pb-0">
                            <div
                                class="w-[10px] h-[10px] bg-sky-500 rounded-full absolute top-0 left-0 -translate-y-[90%] -translate-x-[55%]">
                            </div>
                            <div
                                class="w-[10px] h-[10px] border-2 border-sky-500 rounded-full absolute bottom-0 left-0 translate-y-[120%] -translate-x-[55%]">
                            </div>
                            <div class="">
                                <h1 class="font-bold">
                                    {{ \Carbon\Carbon::parse($data['arrivaldatetime'])->locale('id')->isoFormat('hh:mm') }}
                                    WIB</h1>
                                <h1 class="">
                                    {{ \Carbon\Carbon::parse($data['arrivaldatetime'])->locale('id')->isoFormat('dddd,LL') }}
                                </h1>
                            </div>
                            <div class="">
                                <h1 class="font-bold">{{ $data['stasiundestcode'] }}</h1>
                                <h2>{{ $data['trainname'] }}</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <form action="/kereta-api/createBooking" method="POST" data-aos="fade-up"
                class="w-full p-5 rounded-md bg-white text-sm shadow-md">
                @csrf
                <input required type="hidden" name="fareid" value="{{ $data['fareid'] }}">
                <input required type="hidden" name="dewasa" value="{{ $data['dewasa'] }}">
                <input required type="hidden" name="anak" value="{{ $data['anak'] }}">
                <input required type="hidden" name="balita" value="{{ $data['balita'] }}">
                <div class="w-full flex lg:flex-row flex-col gap-5 items-start mb-5  ">
                    <div
                        class="lg:w-[40%] w-full  rounded-md p-5  bg-white lg:border-r lg:border-gray-200 lg:text-sm text-[12px]">
                        <h1 class="lg:text-lg font-bold text-sm">Pemesanan Anda </h1>
                        <h2 class="text-[10px]  text-red-500 mb-5">Data pemesan harus sama dengan salah satu data penumpang</h2>
                        <div class="">
                            <div class="mb-5 w-full">
                                <h1 class="mb-1">Nama Pemesan</h1>
                                <input required type="text" name="customername"
                                    class="w-full bg-gray-200 rounded-md  py-2 px-3 focus:outline-none"
                                    placeholder="Nama Pemesan">
                                @error('customername')
                                    <h1 class="text-[10px] mt-2 text-red-500">{{ $message }}</h1>
                                @enderror
                            </div>
                            <div class="mb-5 w-full">
                                <h1 class="mb-1">NoHp </h1>
                                <input required type="text" name="customerphone"
                                    class="w-full bg-gray-200 rounded-md  py-2 px-3 focus:outline-none"
                                    placeholder="+6287788221533">
                                @error('customerphone')
                                    <h1 class="text-[10px] mt-2 text-red-500">{{ $message }}</h1>
                                @enderror
                            </div>
                            <div class="mb-5 w-full">
                                <h1 class="mb-1">Email Pemesan</h1>
                                <input required type="text" name="customeremail"
                                    class="w-full bg-gray-200 rounded-md  py-2 px-3 focus:outline-none"
                                    placeholder="Pemesan@gmail.com">
                                @error('customeremail')
                                    <h1 class="text-[10px] mt-2 text-red-500">{{ $message }}</h1>
                                @enderror
                            </div>

                        </div>
                    </div>

                    <div class="lg:w-[60%] w-full ">
                        <div data-aos="fade-right"
                            class="w-full mb-5  bg-sky-500 text-white transition-all duration-300 ease-out overflow-hidden  shadow-md rounded-md lg:text-sm text-[12px]  ">
                            <div class="flex p-5 items-center justify-between ">
                                <div class="">
                                    <h1 class="lg:text-md text-sm font-bold">
                                        {{ 'Rp.' . number_format($data['amount'], 0, '', '.') . ',-' }}</h1>
                                    <h2 class="lg:text-sm text-[12px] text-gray-200">{{ $data['noka'] }}</h2>
                                </div>
                                <div class="  flex justify-center gap-5 ">
                                    <div class="">
                                        <h1 class="font-bold ">
                                            {{ \Carbon\Carbon::parse($data['departdatetime'])->locale('id')->isoFormat('hh:mm') }}
                                            WIB</h1>
                                        <h2 class="text-gray-200 text-center">{{ $data['stasiunorgcode'] }}</h2>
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
                                        <h1 class="font-bold ">
                                            {{ \Carbon\Carbon::parse($data['arrivaldatetime'])->locale('id')->isoFormat('hh:mm') }}
                                            WIB</h1>
                                        <h2 class="text-gray-200 text-center">{{ $data['stasiundestcode'] }}</h2>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="w-full">
                            @if ($data['dewasa'] > 0)
                                @for ($i = 0; $i < $data['dewasa']; $i++)
                                    <input required type="hidden" name="passengerType[dewasa][{{ $i }}]"
                                        value="A">
                                    <div class="w-full  lg:text-sm text-[12px] mb-5">
                                        <div class="mb-2 text-sky-500  text-md">
                                            Form Penumpang Dewasa {{ $i + 1 }}
                                        </div>
                                        <div class="w-full mb-3">
                                            <h1 class="mb-2">Nomor KTP</h1>
                                            <input required type="number" name="ktp[dewasa][{{ $i }}]"
                                                class="w-full focus:outline-none bg-gray-200 rounded-md py-2 px-3"
                                                placeholder="Masukkan KTP Anda">
                                            @error('ktp[dewasa][{{ $i }}]')
                                                <h1 class="text-[10px] mt-2 text-red-500">{{ $message }}</h1>
                                            @enderror
                                        </div>

                                        <div class="w-full mb-3">
                                            <h1 class="mb-2">Nama</h1>
                                            <input required type="text" name="nama[dewasa][{{ $i }}]"
                                                class="w-full focus:outline-none bg-gray-200 rounded-md py-2 px-3"
                                                placeholder="Masukkan Nama Anda">
                                            @error('nama[dewasa][{{ $i }}]')
                                                <h1 class="text-[10px] mt-2 text-red-500">{{ $message }}</h1>
                                            @enderror
                                        </div>

                                        <div class="w-full mb-3">
                                            <h1 class="mb-2">Tanggal Lahir</h1>
                                            <input required type="date"
                                                name="tanggal_lahir[dewasa][{{ $i }}]"
                                                class="w-full focus:outline-none bg-gray-200 rounded-md py-2 px-3">
                                            @error('tanggal_lahir[dewasa][{{ $i }}]')
                                                <h1 class="text-[10px] mt-2 text-red-500">{{ $message }}</h1>
                                            @enderror
                                        </div>

                                    </div>
                                @endfor
                            @endif
                            @if ($data['anak'] > 0)
                                @for ($i = 0; $i < $data['anak']; $i++)
                                    <input required type="hidden" name="passengerType[anak][{{ $i }}]"
                                        value="C">
                                    <div class="w-full  lg:text-sm text-[12px] mb-5">

                                        <div class="mb-2 text-sky-500  text-md">
                                            Form Penumpang Anak {{ $i + 1 }}
                                        </div>
                                        <div class="w-full mb-3">
                                            <h1 class="mb-2">Nomor KTP</h1>
                                            <input required type="number" name="ktp[anak][{{ $i }}]"
                                                class="w-full focus:outline-none bg-gray-200 rounded-md py-2 px-3"
                                                placeholder="Masukkan KTP Anda">
                                        </div>

                                        <div class="w-full mb-3">
                                            <h1 class="mb-2">Nama</h1>
                                            <input required type="text" name="nama[anak][{{ $i }}]"
                                                class="w-full focus:outline-none bg-gray-200 rounded-md py-2 px-3"
                                                placeholder="Masukkan Nama Anda">
                                        </div>

                                        <div class="w-full mb-3">
                                            <h1 class="mb-2">Tanggal Lahir</h1>
                                            <input required type="date"
                                                name="tanggal_lahir[anak][{{ $i }}]"
                                                class="w-full focus:outline-none bg-gray-200 rounded-md py-2 px-3">
                                        </div>

                                    </div>
                                @endfor


                            @endif
                            @if ($data['balita'] > 0)
                                @for ($i = 0; $i < $data['balita']; $i++)
                                    <input required type="hidden" name="passengerType[balita][{{ $i }}]"
                                        value="I">
                                    <div class="w-full  lg:text-sm text-[12px] mb-5">

                                        <div class="mb-2 text-sky-500  text-md">
                                            Form Penumpang Balita {{ $i + 1 }}
                                        </div>
                                        <div class="w-full mb-3">
                                            <h1 class="mb-2">Nomor KTP</h1>
                                            <input required type="number" name="ktp[balita][{{ $i }}]"
                                                class="w-full focus:outline-none bg-gray-200 rounded-md py-2 px-3"
                                                placeholder="Masukkan KTP Anda">
                                        </div>

                                        <div class="w-full mb-3">
                                            <h1 class="mb-2">Nama</h1>
                                            <input required type="text" name="nama[balita][{{ $i }}]"
                                                class="w-full focus:outline-none bg-gray-200 rounded-md py-2 px-3"
                                                placeholder="Masukkan Nama Anda">
                                        </div>

                                        <div class="w-full mb-3">
                                            <h1 class="mb-2">Tanggal Lahir</h1>
                                            <input required type="date"
                                                name="tanggal_lahir[balita][{{ $i }}]"
                                                class="w-full focus:outline-none bg-gray-200 rounded-md py-2 px-3">
                                        </div>

                                    </div>
                                @endfor


                            @endif

                        </div>
                    </div>
                </div>
                <div class="">
                    <button type="submit"
                        class="w-full py-2 px-5 rounded-md cursor-pointer bg-sky-500 hover:bg-sky-700 transition ease-out duration-300 text-white">Lanjutkan</button>
                </div>
        </div>
    </div>
    </div>
</x-kereta-api-layout>

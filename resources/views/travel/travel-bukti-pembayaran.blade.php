<x-client-layout>
    <x-slot:title>
        {{ $title }}
    </x-slot:title>
    <div class="w-full min-h-[700px]  pt-[120px] print:pt-0 flex flex-col items-center bg-gray-200 font-dmsans ">
        <div class="lg:w-[80%] w-full mb-10" id="bukti-pembayaran-destinasi">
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
                    <div class=" border-t-4 border-sky-500 grow-2"></div>
                    <div class="p-5 rounded-full bg-sky-500 text-white shadow">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-wallet-icon lucide-wallet">
                            <path
                                d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1" />
                            <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4" />
                        </svg>
                    </div>

                    <div class=" border-t-4 border-sky-500 grow-2"></div>
                    <div class="p-5 rounded-full bg-sky-500 text-white shadow">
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

            <div class="w-full bg-white h-[1123px] relative">
                <div class="flex justify-between ">
                    <div class="p-5 border-l-4 border-l-sky-500">
                        <table class="w-full">
                            <tr class="lg:text-[15px] text-[12px] font-bold">
                                <td colspan="2">
                                    <h1>Bukti Pembayaran (Receipt)</h1>
                                </td>
                            </tr>
                            <tr class="lg:text-xs text-[8px] text-gray-500 font-light">
                                <td>TRANSACTION-ID</td>
                                <td class="pl-5 pt-1">{{ $data->id }}</td>
                            </tr>
                            <tr class="lg:text-xs text-[8px] text-gray-500 font-light">
                                <td>ACTIVITY DATE</td>
                                <td class="pl-5 pt-1">{{ $data->string_date }}</td>
                            </tr>
                            <tr class="lg:text-xs text-[8px] text-gray-500 font-light">
                                <td>TRANSACTION STATUS</td>
                                <td
                                    class="pl-5 pt-1 uppercase {{ $data->status_transaction == 'paid' ? 'text-green-500' : 'text-red-500' }}">
                                    {{ $data->status_transaction }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="bg-gray-800 flex  p-5 items-center justify-center ">
                        <img src="{{ asset('img/tiket-putih.png') }}" alt="" class="w-[80px]">
                    </div>
                </div>
                <div class="p-5 flex lg:flex-row md:flex-row flex-col gap-5">
                    <div class="lg:w-[50%] md:w-[50%] w-full">
                        <div class="w-full mb-5">
                            <table class="w-full">
                                <tr class="bg-gray-100">
                                    <td colspan="3" class="uppercase py-2  font-bold whitespace-nowrap pl-5">
                                        <h1 class="">Data Pemesan</h1>

                                </tr>
                                <tr class="text-xs text-gray-500 font-light">
                                    <td class="pl-5 py-1 whitespace-nowrap">
                                        <h1>Nama Pemesan</h1>
                                    </td>
                                    <td colspan="2" class="pl-5 py-1 whitespace-nowrap">
                                        <span>{{ $data->contact_person_name }}</span>
                                    </td>

                                </tr>
                                <tr class="text-xs text-gray-500 font-light">
                                    <td class="pl-5 py-1 whitespace-nowrap">
                                        <h1>Nomor Hp</h1>
                                    </td>
                                    <td colspan="2" class="pl-5 py-1 whitespace-nowrap">{{ $data->contact }}</td>
                                </tr>
                                <tr class="text-xs text-gray-500 font-light">
                                    <td class="pl-5 py-1 whitespace-nowrap">Email</td>
                                    <td colspan="2" class="pl-5 py-1 whitespace-nowrap">{{ $data->email }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="w-full">
                            <div class="pl-5 py-2 font- mb-2 bg-gray-100 uppercase font-bold">
                                Data Pengunjung
                            </div>
                            @foreach ($data->tourist as $dt)
                                <table class="w-full mb-5 border-b border-gray-200">
                                    <tr class="text-xs text-gray-500 font-light">
                                        <td class="pl-5 py-1 whitespace-nowrap">
                                            <h1>Nama Pengunjung</h1>
                                        </td>
                                        <td colspan="2" class="pl-5 py-1 whitespace-nowrap">
                                            <span>{{ $dt->name }}</span>
                                        </td>

                                    </tr>
                                    <tr class="text-xs text-gray-500 font-light">
                                        <td class="pl-5 py-1 whitespace-nowrap">
                                            <h1>Kategori Pengunjung</h1>
                                        </td>
                                        <td colspan="2" class="pl-5 py-1 whitespace-nowrap">{{ $dt->category }}</td>
                                    </tr>
                                    <tr class="text-xs text-gray-500 font-light">
                                        <td class="pl-5 py-1 whitespace-nowrap">Umur</td>
                                        <td colspan="2" class="pl-5 py-1 whitespace-nowrap">{{ $dt->age }}
                                            Tahun</td>

                                    </tr>
                                </table>
                            @endforeach

                        </div>

                    </div>
                    <div class="lg:w-[50%] md:w-[50%] w-full ">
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
                                <img src="{{ asset('img/destinasi/01JXP9JAKPB884CXP50B1NRNAN.jpg') }}"
                                    class="w-[100px] max-h-[100px] object-cover rounded-lg" alt="">
                                <div class="">
                                    <h1 class="text-lg font-bold">{{ $destinasi->destination_name }}</h1>
                                    <h2 class="text-[12px] text-gray-500">{{ $destinasi->city }}</h2>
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
                                            {{ \Carbon\Carbon::parse($data->activity_date)->locale('id')->isoFormat('LL') }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="py-1">
                                            <div class="flex justify-between pr-2">
                                                Waktu
                                                <span>:</span>
                                            </div>
                                        </td>
                                        <td class="py-1 font-bold text-sky-500">
                                            {{ \Carbon\Carbon::parse($data->activity_date)->locale('id')->isoFormat('hh:mm') }}
                                            WIB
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

                                            @if ($data->adult_tourist > 0)
                                                <span class="uppercase">
                                                    {{ $data->adult_tourist }} DEWASA</span>
                                            @endif
                                            @if ($data->child_tourist > 0)
                                                <span class="uppercase">
                                                    {{ $data->child_tourist }} ANAK</span>
                                            @endif
                                            @if ($data->infant_tourist > 0)
                                                <span class="uppercase">
                                                    {{ $data->infant_tourist }} BALITA</span>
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
                                                    class="text-lg text-green-500">{{ 'Rp.' . number_format($data->total_price, 0, '', '.') . ',-' }}</span>
                                            </div>
                                        </td>
                                    </tr>

                                    @if ($data->adult_tourist > 0)
                                        <tr>
                                            <td class="text-start">Dewasa
                                                x{{ $data->adult_tourist }}
                                            </td>
                                            <td class="text-end">
                                                {{ 'Rp.' . number_format($data->adult_tourist * $destinasi->price_adult, 0, '', '.') . ',-' }}
                                            </td>
                                        </tr>
                                    @endif
                                    @if ($data->child_tourist > 0)
                                        <tr>
                                            <td class="text-start">Anak
                                                x{{ $data->child_tourist }}
                                            </td>
                                            <td class="text-end">
                                                {{ 'Rp.' . number_format($data->child_tourist * $destinasi->price_child, 0, '', '.') . ',-' }}
                                            </td>
                                        </tr>
                                    @endif
                                    @if ($data->infant_tourist > 0)
                                        <tr>
                                            <td class="text-start">Balita
                                                x{{ $data->infant_tourist }}
                                            </td>
                                            <td class="text-end">
                                                {{ 'Rp.' . number_format($data->infant_tourist * $destinasi->price_infant, 0, '', '.') . ',-' }}
                                            </td>
                                        </tr>
                                    @endif
                                    <tr class="  ">
                                        <td class="" colspan="2">
                                            <div
                                                class="flex items-center gap-5 justify-center my-2 pl-5 py-2 font-bold {{ $data->status_transaction == 'paid' ? 'bg-green-500' : 'bg-red-500' }} text-white uppercase">
                                                <span>{{ $data->status_transaction == 'paid' ? 'Lunas' : $data->status_transaction }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                @if ($data->status_transaction == 'paid')
                    <div class="pl-5">
                        <img src="{{ asset('img/logo/pembayaran-sukses-logo.png') }}" alt=""
                            class="w-[150px]">
                    </div>
                @endif
                <div class="px-5 py-2 text-center lg:absolute lg:bottom-0 w-full bg-sky-500 text-white font-light lg:text-sm md:text-xs">
                    <span>Syarat dan Ketentuan berlaku,Silahkan kunjungi <a href="https://untuq.com/termsandconditions"
                            class="text-gray-200 hover:underline"
                            target="_blank">https://untuq.com/termsandconditions</a></span>
                </div>
                @if ($data->status_transaction == 'paid')
                    <div class="p-5 text-sm">
                        <button class="py-2 w-full my-2 cursor-pointer print:hidden px-5 text-white bg-sky-500"
                            onclick="printbukti()">Cetak
                            Bukti</button>
                    </div>
                @endif

            </div>
        </div>

    </div>
</x-client-layout>
<script>
    function printbukti() {
        const printContent = document.getElementById('bukti-pembayaran-destinasi').innerHTML;
        const originalContent = document.body.innerHTML;

        document.body.innerHTML = printContent;
        window.print();
        document.body.innerHTML = originalContent;
    }
</script>

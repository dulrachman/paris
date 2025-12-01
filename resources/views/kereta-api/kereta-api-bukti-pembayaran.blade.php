<x-client-layout>
    <x-slot:title>
        {{ $title }}
    </x-slot:title>
    <div class=" flex justify-center pt-[120px] lg:pt-[120px]  print:pt-0 font-dmsans bg-gray-200 print:bg-white">
        <div class="lg:w-[80%] md:w-full w-full ">
            <div class="w-full bg-white py-5">
                <div class="w-full flex justify-between ">
                    <div class="border-l-4 border-sky-500 text-[12px] p-5">
                        <h1 class="text-md font-bold">Bukti Pembayaran (Receipt)</h1>
                        <table class="w-full text-[10px]">
                            <tr>
                                <td class=" text-gray-500 font-light pr-5">Transaction ID</td>
                                <td class=" text-gray-500 font-light pr-5">{{ $databooking['transactionid'] }}</td>
                            </tr>
                            <tr>
                                <td class=" text-gray-500 font-light pr-5">Transaction Status</td>
                                <td
                                    class=" text-green-500 font-light pr-5 uppercase {{ $transaction->status == 'lunas' ? 'text-green-500' : 'text-red-500' }}    ">
                                    {{ $transaction->status }} </td>
                            </tr>
                            <tr>
                                <td class=" text-gray-500 font-light pr-5">Booking Code</td>
                                <td class=" text-gray-500 font-light pr-5">{{ $databooking['bookingcode'] }}</td>
                            </tr>
                            <tr>
                                <td class=" text-gray-500 font-light pr-5">Transaction Date</td>
                                <td class=" text-gray-500 font-light pr-5">
                                    {{ \Carbon\Carbon::parse($transaction['created_at'])->locale('id')->isoFormat('dddd,LL') }}
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="bg-gray-800 flex items-center justify-center p-5">
                        <img src="{{ asset('img/tiket-putih.png') }}" alt="" class="w-[100px]">
                    </div>
                </div>
                <div class="w-full px-5 mb-5">
                    <div class="w-full flex lg:flex-row flex-col gap-5">
                        <div class="lg:w-[50%] w-full text-[12px]">
                            <table class="w-full">
                                <tr>
                                    <td class="p-1 border border-gray-200 ">Nama Pemesan</td>
                                    <td class="p-1 border border-gray-200 ">
                                        {{ $databooking['customerdetail']['customername'] }}</td>
                                </tr>
                                <tr>
                                    <td class="p-1 border border-gray-200 ">No Hp</td>
                                    <td class="p-1 border border-gray-200 ">
                                        {{ $databooking['customerdetail']['phone'] }}</td>
                                </tr>
                                <tr>
                                    <td class="p-1 border border-gray-200 ">wagonCode</td>
                                    <td class="p-1 border border-gray-200 ">
                                        {{ $databooking['customerdetail']['email'] }}</td>
                                </tr>
                                <tr class="bg-gray-200">
                                    <td class="p-1 border border-gray-200 ">Harga Tiket</td>
                                    <td class="p-1 border border-gray-200 ">
                                        {{ 'Rp.' . number_format($databooking['amount'], 0, '', '.') . ',-' }}</td>
                                </tr>
                                <tr class="bg-sky-200">
                                    <td class="p-1 border border-gray-200 ">Discount</td>
                                    <td class="p-1 border border-gray-200 ">
                                        {{ $databooking['discount'] != '0' ? $databooking['discount'] . '%' : '-' }}
                                    </td>
                                </tr>
                                <tr class="bg-gray-200">
                                    <td class="p-1 border border-gray-200 ">Biaya Admin</td>
                                    <td class="p-1 border border-gray-200 ">
                                        {{ 'Rp.' . number_format($databooking['admin'], 0, '', '.') . ',-' }}</td>
                                </tr>
                                <tr class="bg-green-500 text-white">
                                    <td class="p-1 border border-gray-200 ">Total Harga </td>
                                    <td class="p-1 border border-gray-200 ">
                                        {{ 'Rp.' . number_format($databooking['totalamount'], 0, '', '.') . ',-' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2"
                                        class="py-2 text-center bg-sky-500 text-white font-bold uppercase {{ $transaction->status == 'lunas' ? 'text-green-500' : 'text-red-500' }}">
                                        {{ $transaction->status }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="lg:w-[50%] w-full">
                            <div data-aos="fade-up"
                                class="transition-all duration-300 ease-in-out overflow-hidden p-5  text-[12px]">
                                <div class="flex lg:flex-row flex-col gap-10">
                                    <div class="">
                                        <h1 class="font-bold mb-2">Detail information</h1>

                                        <div class="">
                                            <h1 class="text-[12px] uppercase">{{ $databooking['trainname'] }}</h1>
                                            <h2 class="text-[12px] uppercase">{{ $databooking['noka'] }}</h2>
                                            <h2 class="text-[12px] uppercase">Subclass : {{ $databooking['subclass'] }}
                                            </h2>
                                        </div>
                                    </div>
                                    <div class="">
                                        <div
                                            class="relative  border-l-2 border-dashed border-sky-500 flex gap-5 pl-3 pb-10">
                                            <div
                                                class="w-[10px] h-[10px] bg-sky-500 rounded-full absolute top-0 left-0 -translate-y-[90%] -translate-x-[55%]">
                                            </div>
                                            <div class="">
                                                <h1 class="font-bold">{{ $databooking['departtime'] }} WIB</h1>
                                                <h1 class="">
                                                    {{ \Carbon\Carbon::parse($databooking['departdate'])->locale('id')->isoFormat('dddd,LL') }}
                                                </h1>
                                            </div>
                                            <div class="">
                                                <h1 class="font-bold">{{ $databooking['stasiunoriginname'] }}</h1>
                                                <h2>{{ $databooking['trainname'] }}</h2>
                                            </div>
                                        </div>
                                        <div
                                            class="relative  border-l-2 border-dashed border-sky-500 flex gap-5 pl-3 pb-0">
                                            <div
                                                class="w-[10px] h-[10px] bg-sky-500 rounded-full absolute top-0 left-0 -translate-y-[90%] -translate-x-[55%]">
                                            </div>
                                            <div
                                                class="w-[10px] h-[10px] border-2 border-sky-500 rounded-full absolute bottom-0 left-0 translate-y-[120%] -translate-x-[55%]">
                                            </div>
                                            <div class="">
                                                <h1 class="font-bold">{{ $databooking['arrivaltime'] }} WIB</h1>
                                                <h1 class="">
                                                    {{ \Carbon\Carbon::parse($databooking['arrivaldate'])->locale('id')->isoFormat('dddd,LL') }}
                                                </h1>
                                            </div>
                                            <div class="">
                                                <h1 class="font-bold">{{ $databooking['stasiundestname'] }}</h1>
                                                <h2>{{ $databooking['trainname'] }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="w-full overflow-x-scroll  px-5 mb-5 text-[12px]">
                    <table class="w-full">
                        <tr class="bg-gray-200">
                            <td class="p-1 text-center uppercase whitespace-nowrap ">Nama</td>
                            <td class="p-1 text-center uppercase whitespace-nowrap ">Nomor KTP / KK</td>
                            <td class="p-1 text-center uppercase whitespace-nowrap ">Tanggal Lahir</td>
                            <td class="p-1 text-center uppercase whitespace-nowrap ">Kategori Penumpang</td>
                            <td class="p-1 text-center uppercase whitespace-nowrap lg:table-cell md:hidden">Wagon Code
                            </td>
                            <td class="p-1 text-center uppercase whitespace-nowrap lg:table-cell md:hidden">Wagon Number
                            </td>
                            <td class="p-1 text-center uppercase whitespace-nowrap lg:table-cell md:hidden">Kolom</td>
                            <td class="p-1 text-center uppercase whitespace-nowrap lg:table-cell md:hidden">Baris</td>
                            <td class="p-1 text-center uppercase whitespace-nowrap ">Harga Tiket</td>
                        </tr>
                        @if (!empty($databooking['paxes']))
                            @foreach ($databooking['paxes'] as $passenger)
                                <tr>
                                    <td class="p-1 text-center border-b border-gray-200">{{ $passenger['name'] }}</td>
                                    <td class="p-1 text-center border-b border-gray-200">{{ $passenger['idnumber'] }}
                                    </td>
                                    <td class="p-1 text-center border-b border-gray-200">{{ $passenger['birthdate'] }}
                                    </td>
                                    <td class="p-1 text-center border-b border-gray-200">
                                        {{ $passenger['passengertype'] }}</td>
                                    <td class="p-1 text-center border-b border-gray-200 lg:table-cell md:hidden">
                                        {{ $passenger['wagonCode'] }}
                                    </td>
                                    <td class="p-1 text-center border-b border-gray-200 lg:table-cell md:hidden">
                                        {{ $passenger['wagonNumber'] }}</td>
                                    <td class="p-1 text-center border-b border-gray-200 lg:table-cell md:hidden">
                                        {{ $passenger['column'] }}</td>
                                    <td class="p-1 text-center border-b border-gray-200 lg:table-cell md:hidden">
                                        {{ $passenger['row'] }}</td>
                                    <td class="p-1 text-center border-b border-gray-200">
                                        {{ 'Rp.' . number_format($passenger['amount'], 0, '', '.') . ',-' }}</td>
                                </tr>
                            @endforeach
                        @endif
                    </table>
                </div>
                @if ($transaction->status == 'lunas')
                    <div class="p-5">
                        <img src="{{ asset('img/logo/pembayaran-sukses-logo.png') }}" alt="" class="w-[150px]">
                    </div>
                @endif
                @if ($transaction->status == 'lunas')
                    <div class="w-full">
                        <a href="/cetak-tiket-kereta/{{ $transaction->id }}" target="_blank"
                            class="w-full py-2 block text-white bg-sky-500 text-center hover:bg-sky-700">Download
                            Tiket</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-client-layout>

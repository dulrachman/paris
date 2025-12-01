<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full flex justify-center font-dmsans bg-gray-100 print:bg-white">
        <div class="lg:w-[80%] md:w-full w-full pt-[120px] pb-10 ">
            <h1 class="print:hidden mb-2 text-[12px]"><span class="text-red-500">Note : </span>Silahkan lakukan screen
                shoot sebagai bukti pembayaran</h1>
            <div class="w-full bg-white pb-5">
                <div class="flex justify-between">
                    <div class="border-l-4 lg:w-[50%] md:w-[50%] py-5 border-sky-500 pl-5">
                        <h1 class="text-md mb-1 font-bold">Bukti Pembayaran (Receipt)</h1>
                        <table class="text-[12px] w-full">
                            <tr>
                                <td class="w-[50%] pb-0.5">Transaction ID</td>
                                <td class="w-[50%] pb-0.5 pl-2">{{ $datatransaksi->id }}</td>
                            </tr>
                            <tr>
                                <td class="w-[50%] pb-0.5">Transaction Status</td>
                                <td class="w-[50%] pb-0.5 pl-2">
                                    <h1 class="text-green-500">
                                        {{ $datatransaksi['status_transaction'] == 'paid' ? 'LUNAS' : $datatransaksi['status_transaction'] }}
                                    </h1>
                                </td>
                            </tr>
                            <tr>
                                <td class="w-[50%] pb-0.5">Booking Code</td>
                                <td class="w-[50%] pb-0.5 pl-2">{{ $databooking['data']['id'] }}</td>
                            </tr>
                            <tr>
                                <td class="w-[50%] pb-0.5">Transaction Date</td>
                                <td class="w-[50%] pb-0.5 pl-2">{{ $databooking['data']['payDate'] }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="lg:w-[50%] md:w-[50%] hidden sm:flex md:flex lg:flex justify-end">
                        <div class=" h-full flex items-center   bg-gray-900 p-5">
                            <img src="{{ asset('img/tiket-putih.png') }}" alt="" class="w-[100px]">
                        </div>
                    </div>
                </div>
                <div class="w-full flex lg:flex-row md:flex-row flex-col pb-5">
                    <div class="lg:w-[50%] w-full px-5 py-1 text-[12px]">
                        <div class="text-white bg-green-500 py-1 lg:w-[50%] md:w-[50%] text-center">
                            Departure Details
                        </div>
                        <table>
                            <tr class="">
                                <td class="py-1 capitalize ">depart Port Origin Id</td>
                                <td class="py-1 pl-2 capitalize">{{ $databooking['data']['departPortOriginId'] }}</td>
                            </tr>
                            <tr>
                                <td class="py-1 capitalize">depart Port Origin Name</td>
                                <td class="py-1 pl-2 capitalize">{{ $databooking['data']['departPortOriginName'] }}</td>
                            </tr>
                            <tr>
                                <td class="py-1 capitalize">depart Port Destination Id</td>
                                <td class="py-1 pl-2 capitalize">{{ $databooking['data']['departPortDestinationId'] }}
                                </td>
                            </tr>
                            <tr>
                                <td class="py-1 capitalize">depart Port Destination Name</td>
                                <td class="py-1 pl-2 capitalize">{{ $databooking['data']['departPortDestinationName'] }}
                                </td>
                            </tr>
                            <tr>
                                <td class="py-1 capitalize">depart Date</td>
                                <td class="py-1 pl-2 capitalize">
                                    {{ \Carbon\Carbon::parse($databooking['data']['departDate'])->locale('id')->isoFormat('LL') . ' , ' . $databooking['data']['departETD'] . ' ' . $databooking['data']['departTimeRegion'] }}
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="lg:w-[50%] w-full px-5 py-1 text-[12px]">
                        <div class="text-white bg-sky-500 py-1 lg:w-[50%] md:w-[50%] text-center">
                            Return Details
                        </div>
                        <table>
                            <tr>
                                <td class="py-1 capitalize">return Port Origin Id</td>
                                <td class="py-1 pl-2 capitalize">
                                    {{ $databooking['data']['returnPortOriginId'] ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="py-1 capitalize">return Port Origin Name</td>
                                <td class="py-1 pl-2 capitalize">
                                    {{ $databooking['data']['returnPortOriginName'] ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="py-1 capitalize">return Port Destination Id</td>
                                <td class="py-1 pl-2 capitalize">
                                    {{ $databooking['data']['returnPortDestinationId'] ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="py-1 capitalize">return Port Destination Name</td>
                                <td class="py-1 pl-2 capitalize">
                                    {{ $databooking['data']['returnPortDestinationName'] ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="py-1 capitalize">return Date</td>
                                <td class="py-1 pl-2 capitalize">
                                    {{ $databooking['data']['returnDate'] != null ? \Carbon\Carbon::parse($databooking['data']['returnDate'])->locale('id')->isoFormat('LL') . ' , ' . $databooking['data']['returnETD'] . ' ' . $databooking['data']['returnTimeRegion'] : '-' }}
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="w-full mb-5 px-5 ">
                    <table class="w-full text-[12px]">
                        <tr class="">
                            <td class=" lg:w-[5%] font-bold py-3 capitalize whitespace-nowrap text-center">id</td>
                            <td class=" lg:w-[11%] font-bold py-3 capitalize whitespace-nowrap text-center">passport
                                number</td>
                            <td class=" lg:w-[11%] font-bold py-3 capitalize whitespace-nowrap text-center">name</td>
                            <td
                                class=" lg:w-[16%] font-bold py-3 capitalize whitespace-nowrap text-center lg:table-cell md:hidden">
                                PCIN</td>
                            <td class=" lg:w-[11%] font-bold py-3 capitalize whitespace-nowrap text-center">passport
                                Expiry</td>
                            <td class=" lg:w-[11%] font-bold py-3 capitalize whitespace-nowrap text-center">gender</td>
                            <td class=" lg:w-[11%] font-bold py-3 capitalize whitespace-nowrap text-center">birth Date
                            </td>
                            <td
                                class=" lg:w-[11%] font-bold py-3 capitalize whitespace-nowrap text-center lg:table-cell md:hidden">
                                CRN</td>
                            <td class=" lg:w-[11%] font-bold py-3 capitalize whitespace-nowrap text-center">nationality
                            </td>
                        </tr>
                        @foreach ($databooking['data']['paxs'] as $passenger)
                            <tr>
                                <td class="capitalize text-center lg:w-[5%] whitespace-nowrap pb-2">
                                    {{ $passenger['id'] }}</td>
                                <td class="capitalize text-center lg:w-[11%] whitespace-nowrap pb-2">
                                    {{ $passenger['passportNo'] }}</td>
                                <td class="capitalize text-center lg:w-[11%] whitespace-nowrap pb-2">
                                    {{ $passenger['name'] }}</td>
                                <td
                                    class="capitalize text-center lg:w-[16%] whitespace-nowrap pb-2 lg:table-cell md:hidden">
                                    {{ $passenger['passportCountryIssueName'] }}</td>
                                <td class="capitalize text-center lg:w-[11%] whitespace-nowrap pb-2">
                                    {{ \Carbon\Carbon::parse($passenger['passportExpiry'])->locale('id')->isoFormat('LL') }}
                                </td>
                                <td class="capitalize text-center lg:w-[11%] whitespace-nowrap pb-2">
                                    {{ $passenger['gender'] }}</td>
                                <td class="capitalize text-center lg:w-[11%] whitespace-nowrap pb-2">
                                    {{ \Carbon\Carbon::parse($passenger['birthDate'])->locale('id')->isoFormat('LL') }}
                                </td>
                                <td
                                    class="capitalize text-center lg:w-[11%] whitespace-nowrap pb-2 lg:table-cell md:hidden">
                                    {{ $passenger['countryResidenceName'] }}</td>
                                <td class="capitalize text-center lg:w-[11%] whitespace-nowrap pb-2">
                                    {{ $passenger['nationalityName'] }}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="7"
                                class="py-1 bg-gray-200 text-center font-bold text-md lg:table-cell md:table-cell sm:hidden uppercase">
                                <h1>Total Harga</h1>
                            </td>
                            <td colspan="2"
                                class="text-center bg-green-500 text-white font-bold text-md lg:table-cell md:table-cell sm:hidden">
                                <h1>{{ 'Rp.' . number_format($datatransaksi->total_price, 0, '', '.') . ',-' }}</h1>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="9"
                                class="py-1 bg-sky-500 text-white text-center lg:table-cell md:table-cell sm:hidden font-bold">

                                {{ $datatransaksi->status_transaction == 'paid' ? 'LUNAS' : 'BELUM LUNAS' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-client-layout>

<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full flex justify-center font-dmsans bg-gray-100">
        <div class="lg:w-[80%] w-[90%] pt-[120px]">
            <form action="/kapal-feri/confirm-booking" method="POST" class="flex lg:flex-row flex-col gap-10 pt-5 pb-10">
                @csrf
                <input type="hidden" name="id" value="{{ $databooking->id }}">
                <div class="lg:w-[50%]">
                    <div
                        class="py-3 px-5 mb-5 flex items-center text-lg font-bold gap-2 bg-gradient-to-r from-blue-500 to-sky-500 shadow-lg text-white rounded-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24">
                            <path fill="currentColor" fill-rule="evenodd"
                                d="M5.586 4.586C5 5.172 5 6.114 5 8v9c0 1.886 0 2.828.586 3.414S7.114 21 9 21h6c1.886 0 2.828 0 3.414-.586S19 18.886 19 17V8c0-1.886 0-2.828-.586-3.414S16.886 4 15 4H9c-1.886 0-2.828 0-3.414.586M9 8a1 1 0 0 0 0 2h6a1 1 0 1 0 0-2zm0 4a1 1 0 1 0 0 2h6a1 1 0 1 0 0-2zm0 4a1 1 0 1 0 0 2h4a1 1 0 1 0 0-2z"
                                clip-rule="evenodd" />
                        </svg>
                        <h1> Data Pemesanan</h1>
                    </div>
                    @foreach ($databooking->passengers as $index => $passenger)
                        <div class=" mb-5 bg-white shadow-lg rounded-md overflow-hidden ">
                            <div class="p-5 border-b border-gray-300">
                                <h1 class="text-lg font-bold">Penumpang {{ $index + 1 }}</h1>
                                <p class="text-sm">Detail data diri penumpang {{ $index + 1 }}</p>
                            </div>
                            <div class="p-5">
                                <table class="w-full text-sm">
                                    <tr>
                                        <td class="py-1 ">Name</td>
                                        <td class="py-1">{{ $passenger->name }}</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1 ">Nationality</td>
                                        <td class="py-1">{{ $passenger->nationality_name }}</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1 ">Passport Number</td>
                                        <td class="py-1">{{ $passenger->passport_no }}</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1 ">Passport PlaceIssue</td>
                                        <td class="py-1">{{ $passenger->passport_place_issue }}</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1 ">Passport Country Issue</td>
                                        <td class="py-1">{{ $passenger->passport_country_issue_name }}</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1 ">Passport Expiry</td>
                                        <td class="py-1">
                                            {{ \Carbon\Carbon::parse($passenger->passport_expiry_date)->locale('id')->isoFormat('LL') }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="py-1 ">Gender</td>
                                        <td class="py-1">{{ $passenger->gender == 'M' ? 'MAN' : 'WOMAN' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1 ">birthDate</td>
                                        <td class="py-1">
                                            {{ \Carbon\Carbon::parse($passenger->birth_date)->locale('id')->isoFormat('LL') }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="py-1 ">Country Residence</td>
                                        <td class="py-1">{{ $passenger->country_residence_name }}</td>
                                    </tr>

                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="lg:w-[50%]">
                    <div class="w-full text-sm">
                        <div class="py-2 px-3 bg-sky-500 text-white flex items-center gap-3 mb-2 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M11 17h2v-6h-2zm1-8q.425 0 .713-.288T13 8t-.288-.712T12 7t-.712.288T11 8t.288.713T12 9m0 13q-2.075 0-3.9-.788t-3.175-2.137T2.788 15.9T2 12t.788-3.9t2.137-3.175T8.1 2.788T12 2t3.9.788t3.175 2.137T21.213 8.1T22 12t-.788 3.9t-2.137 3.175t-3.175 2.138T12 22m0-2q3.35 0 5.675-2.325T20 12t-2.325-5.675T12 4T6.325 6.325T4 12t2.325 5.675T12 20m0-8" />
                            </svg>
                            <h1>Info Keberangkatan</h1>
                        </div>

                        <div class="w-full text-[12px] my-2">
                            <table class="w-full">
                              
                                <tr>
                                    <td class="py-1 px-3">
                                        <h1>Kelas Kabin</h1>
                                    </td>
                                    <td class="py-1 px-3">
                                        <h1>{{ $databooking['cabin_class'] }}</h1>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-1 px-3">
                                        <h1>Harga Tiket Per Orang</h1>
                                    </td>
                                    <td class="py-1 px-3">
                                        <h1>{{ 'Rp.' . number_format($databooking->normal_price, 0, '', '.') . ',-' }}
                                        </h1>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-1 px-3">
                                        <h1>Discount</h1>
                                    </td>
                                    <td class="py-1 px-3">
                                        <h1>{{ $databooking->diskon }} %</h1>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-1 px-3">
                                        <h1>Total Harga Setelah diskon</h1>
                                    </td>
                                    <td class="py-1 px-3">
                                        <h1>{{ 'Rp.' . number_format($databooking->total_price, 0, '', '.') . ',-' }}
                                        </h1>
                                    </td>
                                </tr>

                                <tr class="">
                                    <td class="py-1 px-3">
                                        <h1>Total</h1>
                                    </td>
                                    <td class="">
                                        <div class="py-2 px-3  mb-1">
                                            <h1 class=" font-bold ">
                                                {{ 'Rp.' . number_format($databooking['total_price'], 0, '', '.') . ',-' }}
                                            </h1>
                                        </div>

                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <button type="submit"
                                            class="py-2 text-center bg-sky-500 text-white w-full cursor-pointer mb-1 hover:bg-sky-700">
                                            Booking Sekarang</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <a href=""
                                            class="py-2 inline-block text-center bg-red-500 text-white w-full cursor-pointer  hover:bg-red-700">
                                            Batalkan Booking</a>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-client-layout>

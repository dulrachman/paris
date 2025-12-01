<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full flex  justify-center bg-gray-200 py-[130px] font-dmsans">
        <div class="lg:w-[80%] w-[95%] min-h-[400px]">

            <div class="w-full flex flex-col gap-5 items-start ">
                <div class=" w-full shadow-md  bg-white  text-sm">
                    <div class="p-5 border-b border-gray-300">
                        <div class="flex items-center gap-2">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-[30px] text-sky-500" viewBox="0 0 24 24">
                                    <path fill="currentColor" fill-rule="evenodd"
                                        d="M12 4a8 8 0 0 0-6.96 11.947A4.99 4.99 0 0 1 9 14h6a4.99 4.99 0 0 1 3.96 1.947A8 8 0 0 0 12 4m7.943 14.076q.188-.245.36-.502A9.96 9.96 0 0 0 22 12c0-5.523-4.477-10-10-10S2 6.477 2 12a9.96 9.96 0 0 0 2.057 6.076l-.005.018l.355.413A9.98 9.98 0 0 0 12 22q.324 0 .644-.02a9.95 9.95 0 0 0 5.031-1.745a10 10 0 0 0 1.918-1.728l.355-.413zM12 6a3 3 0 1 0 0 6a3 3 0 0 0 0-6"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="">
                                <h1 class="text-lg">Data Pelanggan</h1>
                                <p class="text-[12px]">Berikut adalah data pelanggan</p>
                            </div>
                        </div>

                    </div>
                    <div class="w-full p-5 ">
                        <table class="w-full text-[12px] ">
                            <tr>
                                <td class="pb-2">No VA</td>
                                <td class="pb-2">{{ $data->no_va }}</td>
                            </tr>
                            <tr>
                                <td class="pb-2">Nama Pelanggan</td>
                                <td class="pb-2">{{ $data->nama }}</td>
                            </tr>
                            <tr>
                                <td class="pb-2">Nama Cabang </td>
                                <td class="pb-2">{{ $data->nama_cabang }}</td>
                            </tr>

                            <tr>
                                <td class="pb-2">Jumlah Periode</td>
                                <td class="pb-2">{{ $data->jumlah_periode }}</td>
                            </tr>
                            <tr>
                                <td class="pb-2">Jumlah Peserta</td>
                                <td class="pb-2">{{ $data->jumlah_periode }}</td>
                            </tr>

                            <tr>
                                <td class="pb-2">Customer Data</td>
                                <td class="pb-2">{{ $data->customer_data }}</td>
                            </tr>

                        </table>
                    </div>
                </div>
                <div class=" w-full shadow-md  bg-white  text-sm">
                    <div class="p-5 border-b border-gray-300">
                        <div class="flex items-center gap-2">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-[30px] text-sky-500"
                                    viewBox="0 0 56 56">
                                    <path fill="currentColor"
                                        d="M28 27.126c3.194 0 5.941-2.852 5.941-6.566c0-3.669-2.762-6.387-5.941-6.387s-5.942 2.778-5.942 6.417c0 3.684 2.748 6.536 5.942 6.536m-17.097.341c2.763 0 5.17-2.495 5.17-5.718c0-3.194-2.422-5.556-5.17-5.556c-2.763 0-5.199 2.421-5.184 5.585c0 3.194 2.406 5.69 5.184 5.69m34.194 0c2.778 0 5.184-2.495 5.184-5.689c0-3.164-2.421-5.585-5.184-5.585c-2.748 0-5.17 2.362-5.17 5.555c0 3.224 2.407 5.72 5.17 5.72M2.614 40.881h11.29c-1.545-2.243.341-6.759 3.535-9.225c-1.65-1.099-3.773-1.916-6.55-1.916C4.188 29.74 0 34.686 0 38.801c0 1.337.743 2.08 2.614 2.08m50.772 0c1.886 0 2.614-.743 2.614-2.08c0-4.115-4.189-9.061-10.888-9.061c-2.778 0-4.902.817-6.55 1.916c3.193 2.466 5.08 6.982 3.535 9.225Zm-34.73 0h18.672c2.332 0 3.164-.669 3.164-1.976c0-3.832-4.798-9.12-12.507-9.12c-7.694 0-12.492 5.288-12.492 9.12c0 1.307.832 1.976 3.164 1.976" />
                                </svg>
                            </div>
                            <div class="">
                                <h1 class="text-lg">Peserta Terdaftar</h1>
                                <p class="text-[12px]">Berikut adalah detail Peserta terdaftar</p>
                            </div>
                        </div>

                    </div>
                    <div class="w-full p-5 ">
                        <table class="w-full text-[12px] ">
                            <tr class="">
                                <td class="py-2 font-bold lg:table-cell md:table-cell sm:hidden hidden">No Peserta</td>
                                <td class="py-2 font-bold">Nama</td>
                                <td class="py-2 font-bold">Premi</td>
                                <td class="py-2 font-bold">Saldo</td>
                            </tr>
                            @foreach ($data->details as $anggota)
                                <tr>
                                    <td class="text-sm py-1 lg:table-cell md:table-cell sm:hidden hidden">{{ $anggota->no_peserta }}</td>
                                    <td class="text-sm py-1">{{ $anggota->nama }}</td>
                                    <td class="text-sm py-1">{{ 'Rp.'.number_format(((int) $anggota->premi),0,'','.')  }}</td>
                                    <td class="text-sm py-1">{{ 'Rp.'.number_format(((int) $anggota->saldo),0,'','.')  }}</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
                <form action="/ppob/bpjskes/bayar-tagihan" method="POST" class=" w-full bg-white text-sm shadow-md">
                    @csrf
                    <input type="hidden" name="transaction_id" value="{{ $data->id }}">
                    <input type="hidden" name="productCode" value="{{ $data->product_code }}">
                    <div class="px-5 pt-5 ">
                        <div class="flex items-center gap-2">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-[30px] text-sky-500"
                                    viewBox="0 0 24 24">
                                    <path fill="currentColor" fill-rule="evenodd"
                                        d="M7.245 2h9.51c1.159 0 1.738 0 2.206.163a3.05 3.05 0 0 1 1.881 1.936C21 4.581 21 5.177 21 6.37v14.004c0 .858-.985 1.314-1.608.744a.946.946 0 0 0-1.284 0l-.483.442a1.657 1.657 0 0 1-2.25 0a1.657 1.657 0 0 0-2.25 0a1.657 1.657 0 0 1-2.25 0a1.657 1.657 0 0 0-2.25 0a1.657 1.657 0 0 1-2.25 0l-.483-.442a.946.946 0 0 0-1.284 0c-.623.57-1.608.114-1.608-.744V6.37c0-1.193 0-1.79.158-2.27c.3-.913.995-1.629 1.881-1.937C5.507 2 6.086 2 7.245 2M7 6.75a.75.75 0 0 0 0 1.5h.5a.75.75 0 0 0 0-1.5zm3.5 0a.75.75 0 0 0 0 1.5H17a.75.75 0 0 0 0-1.5zM7 10.25a.75.75 0 0 0 0 1.5h.5a.75.75 0 0 0 0-1.5zm3.5 0a.75.75 0 0 0 0 1.5H17a.75.75 0 0 0 0-1.5zM7 13.75a.75.75 0 0 0 0 1.5h.5a.75.75 0 0 0 0-1.5zm3.5 0a.75.75 0 0 0 0 1.5H17a.75.75 0 0 0 0-1.5z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="">
                                <h1 class="text-lg">Rincian Biaya</h1>
                                <p class="text-[12px]">Berikut adalah rincian biaya yang harus dibayarkan</p>
                            </div>
                        </div>

                    </div>
                    <div class="w-full p-5">
                        <table class="w-full">
                            <tr class="border-b border-gray-300 whitespace-nowrap">

                                <td class="py-3 capitalize  lg:w-auto ">Tagihan</td>
                                <td class="py-3 capitalize  lg:w-auto ">Admin</td>

                                <td class="py-3 capitalize lg:w-auto  ">total</td>
                            </tr>
                            <tr class="border-b border-gray-300 text-[12px]   whitespace-nowrap">

                                <td class="py-2 lg:w-auto  ">
                                    Rp.{{ number_format($data->tagihan, 0, ',', '.') }}</td>
                                <td class="py-2 lg:w-auto  ">
                                    Rp.{{ number_format($data->admin, 0, ',', '.') }}</td>
                                <td class="py-2 lg:w-auto ">
                                    Rp.{{ number_format($data->total, 0, ',', '.') }}</td>
                            </tr>
                            <tr class="font-bold border-t border-gray-300 text-[12px] uppercase">
                                <td colspan="2" class="lg:table-cell md:table-cell sm:hidden hidden py-2">Total
                                    Keseluruhan</td>
                                <td colspan="2" class="lg:hidden md:hidden sm:table-cell table-cell py-2">Total
                                    Keseluruhan</td>
                                <td class="py-2 text-green-500 ">
                                    Rp.{{ number_format($data->total, 0, ',', '.') }}</td>
                            </tr>
                        </table>
                    </div>
                    <button class="py-2 text-center bg-sky-500 hover:bg-sky-700 cursor-pointer text-white w-full">Bayar
                        Sekarang</button>
                </form>
            </div>
        </div>

    </div>
</x-client-layout>

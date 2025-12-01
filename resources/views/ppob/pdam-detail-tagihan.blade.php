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
                                <td class="pb-2">ID Pelanggan</td>
                                <td class="pb-2">{{ $data->id_pel }}</td>
                            </tr>
                            <tr>
                                <td class="pb-2">Nama Pelanggan</td>
                                <td class="pb-2">{{ $data->nama }}</td>
                            </tr>
                            <tr>
                                <td class="pb-2">Product Code</td>
                                <td class="pb-2">{{ $data->product_code }}</td>
                            </tr>
                            <tr>
                                <td class="pb-2">Ref Id</td>
                                <td class="pb-2">{{ $data->ref_id }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                <form action="/ppob/pdam/payment" method="POST" class=" w-full bg-white text-sm shadow-md">
                    @csrf
                    <input type="hidden" name="ref_id" value="{{ $data->ref_id }}">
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
                                <td class="py-3 capitalize ">periode</td>

                                <td class="py-3 capitalize ">pemakaian</td>
                                <td class="py-3 capitalize ">meter awal</td>
                                <td class="py-3 capitalize  ">meter akhir</td>
                                <td class="py-3 capitalize  ">nilai tagihan</td>
                                <td class="py-3 capitalize  ">penalty</td>
                                <td class="py-3 capitalize  ">tagihan lain</td>
                                <td class="py-3 capitalize  ">alamat</td>
                                <td class="py-3 capitalize ">tarif</td>
                                <td class="py-3 capitalize  ">admin</td>
                                <td class="py-3 capitalize  ">fee</td>
                                <td class="py-3 capitalize  ">total</td>
                            </tr>
                            @foreach ($data->details as $tagihan)
                                <tr class="border-b border-gray-300 text-[12px]   whitespace-nowrap">
                                    <td class="py-2">
                                        {{ $tagihan->periode }}
                                    </td>
                                    <td class="py-2">
                                        {{ $tagihan->pemakaian }}
                                    </td>
                                    <td class="py-2">
                                        {{ $tagihan->meter_awal }}
                                    </td>
                                    <td class="py-2">
                                        {{ $tagihan->meter_akhir }}
                                    </td>


                                    <td class="py-2 ">
                                        Rp.{{ number_format($tagihan->nilai_tagihan, 0, ',', '.') }}</td>
                                    <td class="py-2 ">
                                        Rp.{{ number_format($tagihan->penalty, 0, ',', '.') }}</td>
                                    <td class="py-2 ">
                                        Rp.{{ number_format($tagihan->tagihan_lain, 0, ',', '.') }}</td>
                                    <td class="py-2">
                                        {{ $tagihan->alamat }}
                                    </td>
                                    <td class="py-2">
                                        {{ $tagihan->tarif }}
                                    </td>
                                    <td class="py-2 ">
                                        Rp.{{ number_format($tagihan->admin, 0, ',', '.') }}</td>

                                    <td class="py-2    ">
                                        Rp.{{ number_format($tagihan->fee, 0, ',', '.') }}</td>
                                    <td class="py-2">
                                        Rp.{{ number_format($tagihan->total, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                            <tr class="font-bold border-t border-gray-300 text-[12px] uppercase">
                                <td colspan="11" class=" py-2">Total
                                    Keseluruhan</td>
                                <td colspan="11" class="lg:hidden md:hidden sm:table-cell table-cell py-2">Total
                                    Keseluruhan</td>
                                <td class="py-2 text-green-500 ">
                                    Rp.{{ number_format($data->total_tagihan, 0, ',', '.') }}</td>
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

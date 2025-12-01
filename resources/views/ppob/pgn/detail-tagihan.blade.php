<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full flex justify-center font-dmsans">
        <form action="/ppob/pgn/payment" method="POST" class="lg:w-[80%] w-[90%] pt-[130px] mb-10 ">
          @csrf  
        <input type="hidden" name="id" value="{{ $data->id }}">
          <div class="">
                <h1 class="text-2xl font-bold">Detail Tagihan PGN</h1>
                <p class="text-sm">Berikut adalah detail tagihan pgn anda</p>
            </div>
            <div class="p-5 my-5 border border-gray-300">
                <table class="w-full lg:text-sm text-[12px] ">
                    <tr>
                        <td class="w-[50%] pb-2">Nama</td>
                        <td class="w-[50%] pb-2">{{ $data['nama'] }}</td>
                    </tr>
                    <tr>
                        <td class="w-[50%] pb-2">ID Pelanggan</td>
                        <td class="w-[50%] pb-2">{{ $data['idPel'] }}</td>
                    </tr>
                    <tr>
                        <td class="w-[50%] pb-2">Alamat</td>
                        <td class="w-[50%] pb-2">{{ $data['alamat'] }}</td>
                    </tr>
                    <tr>
                        <td class="w-[50%] pb-2">stand Awal</td>
                        <td class="w-[50%] pb-2">{{ $data['standAwal'] }}</td>
                    </tr>
                    <tr>
                        <td class="w-[50%] pb-2">stand Akhir</td>
                        <td class="w-[50%] pb-2">{{ $data['standAkhir'] }}</td>
                    </tr>

                    <tr>
                        <td class="w-[50%] pb-2">Tagihan</td>
                        <td class="w-[50%] pb-2">{{ 'Rp.'.number_format($data['totalTagihan'],0,'','.')  }}</td>
                    </tr>

                </table>
            </div>
            <div class="">
                <table class="w-full">
                    <tr class=" lg:text-sm  text-[12px] capitalize font-bold">
                        <td class="pb-2">Periode</td>
                        <td class="pb-2">tagihan</td>
                        <td class="pb-2">admin</td>
                        <td class="pb-2">total</td>
                    </tr>
                    <tr class="lg:text-sm  text-[12px]">
                        <td class="pb-2">{{ $data['periode'] }}</td>
                        <td class="pb-2">{{ 'Rp.'.number_format($data['tagihan'],0,'','.')  }}</td>
                        <td class="pb-2">{{ 'Rp.'.number_format($data['admin'],0,'','.')  }}</td>
                        <td class="pb-2">{{ 'Rp.'.number_format($data['totalTagihan'],0,'','.')  }}</td>
                    </tr>
                    <tr class="lg:text-sm  text-[12px] font-bold">
                        <td colspan="3" class="pb-2">Total Tagihan</td>
                        <td class="pb-2">{{ 'Rp.'.number_format($data['totalTagihan'],0,'','.')  }}</td>
                    </tr>
                    <tr class="lg:text-sm  text-[10px]">
                      <td colspan="4">
                        <div class="">
                          <button type="submit" class="w-full text-center py-2 bg-sky-500 hover:bg-sky-700 text-white cursor-pointer">Bayar Sekarang</button>
                        </div>
                      </td>
                    </tr>
                </table>
            </div>
        </form>
    </div>
</x-client-layout>

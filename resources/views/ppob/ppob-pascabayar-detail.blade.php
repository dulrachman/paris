<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="w-full pt-[130px] flex justify-center font-dmsans">
        <div class="lg:w-[80%] w-[90%] mb-10">
            <div class="mb-5">
                <h1 class="font-bold lg:text-2xl text-md ">Detail Tagihan PLN Pascabayar</h1>
                <p class="lg:text-sm text-[12px]">Berikut adalah detail tagihan pln pascabayar anda</p>
            </div>
            <div class="w-full ">
                <div class=" w-full flex gap-5 my-8">
                    <div class="w-full border border-gray-300 p-2">
                        <table class="w-full lg:text-sm text-[12px] ">
                            <tr>
                                <td class="py-1 ">Nama</td>
                                <td class="py-1 ">{{ $data['nama'] }}</td>
                            </tr>
                            <tr>
                                <td class="py-1 ">Subscriber ID</td>
                                <td class="py-1 ">{{ $data['subscriberID'] }}</td>
                            </tr>
                            <tr>
                                <td class="py-1 ">Tarif</td>
                                <td class="py-1 ">{{ $data['tarif'] }}</td>
                            </tr>
                            <tr>
                                <td class="py-1 ">Daya</td>
                                <td class="py-1 ">{{ $data['daya'] }}</td>
                            </tr>
                            <tr>
                                <td class="py-1 ">Total Tagihan</td>
                                <td class="py-1 ">
                                    {{ 'Rp.' . number_format($data['totalTagihan'], 0, '', '.') . ',-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class=" w-full">
                    <form action="/ppob/pln/plnpostpaidb/payment" method="POST" class="">
                      @csrf
                      <input type="hidden" name="refid" value="{{ $data['refID'] }}">
                        <table class="w-full ">
                            <tr class=" text-[12px] lg:text-sm font-bold uppercase">
                                <td class="pb-2">periode</td>
                                <td class="pb-2">nilai Tagihan</td>
                                <td class="pb-2">denda</td>
                                <td class="pb-2">admin</td>
                                <td class="pb-2">total</td>
                            </tr>
                            @foreach ($data['detilTagihan'] as $tagihan)
                                <tr class="text-[10px] lg:text-[12px] text-gray-500">
                                    <td class="pb-2">
                                        {{  \Carbon\Carbon::createFromFormat('Ym', $tagihan['periode'])->locale('id')->translatedFormat('F Y') }}
                                    </td>
                                    <td class="pb-2">
                                        {{ 'Rp.' . number_format($tagihan['nilaiTagihan'], 0, '', '.') . ',-' }}</td>
                                    <td class="pb-2">
                                        {{ 'Rp.' . number_format($tagihan['denda'], 0, '', '.') . ',-' }}</td>
                                    <td class="pb-2">
                                        {{ 'Rp.' . number_format($tagihan['admin'], 0, '', '.') . ',-' }}</td>
                                    <td class="pb-2">
                                        {{ 'Rp.' . number_format($tagihan['total'], 0, '', '.') . ',-' }}</td>
                                </tr>
                            @endforeach

                            <tr class="text-[12px] lg:text-sm font-bold uppercase">
                                <td colspan="4" class="py-2">Total Tagihan</td>
                                <td class="py-2">
                                    {{ 'Rp.' . number_format($data['totalTagihan'], 0, '', '.') . ',-' }}</td>
                            </tr>
                            <tr>

                                <td colspan="5"> <button type="submit"
                                        class="py-2 w-full cursor-pointer hover:bg-sky-700 text-center text-white bg-sky-500 text-sm">Bayar
                                        Sekarang</button></td>
                            </tr>
                        </table>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-client-layout>

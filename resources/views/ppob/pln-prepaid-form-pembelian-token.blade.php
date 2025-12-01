<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full  flex justify-center font-dmsans pt-[120px]">
        <div class="lg:w-[80%] w-full flex justify-center items-center ">
            <div class="lg:w-[70%] w-full p-5 overflow-hidden">
                <h1
                    class="text-4xl font-bold mb-3 bg-gradient-to-r from-sky-300 to-sky-500 bg-clip-text text-transparent">
                    Layanan Pembayaran PLN</h1>
                <div class="w-full h-[200px] overflow-hidden">
                    <img src="{{ asset('img/ppob/ppob.png') }}" alt="" class="w-full object-cover ">
                </div>
                <form action="/ppob/pln/prepaid/payment" method="POST" class="w-full py-5">
                    @csrf
                    <div class="w-full  mb-5 lg:mb-0 gap-5">

                        <div class="w-full mb-5">
                            <table class="w-full text-sm">
                                <tr>
                                    <td class="py-1 px-2 ">MSN</td>
                                    <td class="py-1 px-2 ">{{ $data->msn }}</td>
                                </tr>
                                <tr>
                                    <td class="py-1 px-2 ">Subscriber ID</td>
                                    <td class="py-1 px-2 ">{{ $data->subscriber_id }}</td>
                                </tr>
                                <tr class=" ">
                                    <td class="py-1 px-2 ">Nama</td>
                                    <td class="py-1 px-2 ">{{ $data->nama }}</td>
                                </tr>
                                <tr>
                                    <td class="py-1 px-2 ">Tarif</td>
                                    <td class="py-1 px-2 ">{{ $data->tarif }}</td>
                                </tr>
                                <tr class=" ">
                                    <td class="py-1 px-2 ">Daya</td>
                                    <td class="py-1 px-2 ">{{ $data->daya }}</td>
                                </tr>
                                <tr class=" ">
                                    <td class="py-1 px-2 ">Admin</td>
                                    <td class="py-1 px-2 ">{{ $data->admin }}</td>
                                </tr>
                            </table>

                        </div>
                        <div class="mb-5">
                            <div class="mb-2">
                                <h1 class="">Pilih Jumlah Token</h1>
                                <p class="text-sm text-gray-500">Silahkan pilih jumlah token yang anda inginkan</p>
                            </div>
                            <div class="flex gap-5 justify-start flex-wrap mb-5">
                                @foreach ($pilihantoken as $index => $pt)
                                    <label for="powerPurchase-{{ $index }}"
                                        class="pilihan-token w-[40%] inline-block p-2 text-[12px] rounded-lg hover:bg-sky-500 hover:text-white bg-white  border border-gray-300 cursor-pointer">
                                        <div class="flex items-center justify-center">
                                            <input type="radio" id="powerPurchase-{{ $index }}" name="powerPurchase"
                                                class="hidden" value="{{ $pt }}">
                                            <span class="">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] "
                                                    viewBox="0 0 512 512">
                                                    <path fill="currentColor" d="M376 211H256V16L136 301h120v195z" />
                                                </svg>
                                            </span>
                                            <span>{{ 'Rp.'.number_format($pt,0,'','.').',-' }}</span>
                                        </div>
                                    </label>
                                @endforeach

                            </div>
                          @error('id')
                                <h1 class="text-red-500 text-sm mb-5">{{ $message }}</h1>
                          @enderror
                          @error('powerPurchase')
                                <h1 class="text-red-500 text-sm mb-5">{{ $message }}</h1>
                          @enderror
                        </div>
                    </div>
                    <input type="hidden" name="id" value="{{ $data->ref_id }}">
                    <div class="">
                        <button type="submit"
                            class="block  bg-sky-500 text-sm cursor-pointer text-white py-2 px-5 w-full text-center hover:bg-sky-700 "
                            type="submit">Bayar Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-client-layout>

<script>
    $(document).ready(function() {
        $('.pilihan-token').on('click', function() {
            $('.pilihan-token').removeClass('bg-sky-500 text-white ').addClass(
                'border border-gray-300 bg-white')
            $(this).removeClass('border border-gray-300 bg-white').addClass('bg-sky-500 text-white')
        })
    })
</script>

<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full  flex justify-center font-dmsans pt-[120px]">
        <div class="lg:w-[80%] w-full flex justify-center items-center">
            <div class="lg:w-[70%] w-full p-5 overflow-hidden">
                <h1 class="text-4xl font-bold mb-3 bg-gradient-to-r from-sky-300 to-sky-500 bg-clip-text text-transparent">Layanan Pembayaran PLN</h1>
                <div class="w-full h-[200px] overflow-hidden">
                    <img src="{{ asset('img/ppob/ppob.png') }}" alt="" class="w-full object-cover ">
                </div>
                <form action="/ppob/pln/inquiry-request" method="GET" class="w-full py-5">
                    <div class="mb-5">
                        <h1 class="text-lg font-bold">Pilih Kategori</h1>
                        <p class="text-sm text-gray-500 mb-2">Silahkan pilih layanan yang anda inginkan</p>
                        <div class="text-sm flex gap-5 w-full overflow-x-scroll">
                            <label for="PLNPOSTPAIDB"
                                class="pln-categories py-2 px-5 whitespace-nowrap  cursor-pointer  bg-sky-500 hover:bg-sky-700 text-white rounded-full ">
                                <input id="PLNPOSTPAIDB" type="radio" name="type" value="PLNPOSTPAIDB"
                                    class="hidden">
                                PLN Pascabayar
                            </label>
                            <label for="PLNPREPAIDB"
                                class="pln-categories py-2 px-5 whitespace-nowrap  cursor-pointer  bg-sky-500 hover:bg-sky-700 text-white rounded-full ">
                                <input id="PLNPREPAIDB" type="radio" name="type" value="PLNPREPAIDB"
                                    class="hidden">
                                PLN Prepaid / Token
                            </label>
                            <label for="PLNNONTAGLISB"
                                class="pln-categories py-2 px-5 whitespace-nowrap  cursor-pointer  bg-sky-500 hover:bg-sky-700 text-white rounded-full ">
                                <input id="PLNNONTAGLISB" type="radio" name="type" value="PLNNONTAGLISB"
                                    class="hidden">
                                PLN Non-Tagihan Listrik
                            </label>
                        </div>
                        @error('type')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="w-full mb-5">
                        <div class="">
                            <h1 class="text-md text-gray-500 mb-2">ID Pelanggan</h1>
                            <input type="text" name="idPel"
                                class="py-1 px-5 focus:outline-none border border-gray-300 text-sm w-full rounded-full"
                                placeholder="Masukkan id pelanggan anda" required>
                        </div>
                    </div>
                    <div class="">
                        <button
                            class="bg-sky-500 text-sm cursor-pointer text-white py-2 px-5 w-full text-center hover:bg-sky-700 "
                            type="submit">Lanjutkan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-client-layout>
<script>
    $(document).ready(function() {
        $('.pln-categories').on('click', function() {
            $('.pln-categories').removeClass('bg-green-500').addClass('bg-sky-500');
            $(this).removeClass('bg-sky-500').addClass('bg-green-500')
        })
    });
</script>

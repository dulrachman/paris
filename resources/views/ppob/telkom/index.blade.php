<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full flex justify-center py-[130px] font-dmsans">
        <div class="lg:w-[80%] w-[90%]">
            <div class="w-full flex flex-col gap-5">
                <div class="w-full">
                    <div class=" pb-5 ">
                        <h1 class="text-3xl">Layanan Telkom</h1>
                        <p class="text-sm">Selamat datang di halaman pembayaran layanan telkom</p>
                    </div>
                    <img src="{{ asset('img/ppob/ppob.png') }}" alt="" class="w-full h-[250px] object-cover">
                </div>
                <form action="/ppob/telkom/inquiry" method="POST" class="w-full text-sm">
                    @csrf
                    <div class="mb-5">
                        <h1>Nomor Pelanggan</h1>
                        <input type="text" name="nomorPelanggan"
                            class="w-full border border-gray-300 rounded-md p-2 mt-2 focus:outline-none focus:ring-2 focus:ring-sky-500"
                            placeholder="Masukkan Nomor Pelanggan">
                    </div>
                    <div class="mb-5">
                        <h1>Pilih jenis pembayaran</h1>
                        <div class="w-full flex flex-wrap gap-3 mt-2">
                            <input type="radio" id="jenis-produk-1" name="jenisProduk" value="TELKOMPSTN"
                                class="hidden">
                            <label for="jenis-produk-1"
                                class="ppob-product-list lg:w-auto md:w-auto sm:w-full w-full whitespace-nowrap p-3 rounded-md border border-gray-300 flex flex-col items-center justify-center cursor-pointer ">
                                <h1>Telkom PSTN</h1>
                            </label>
                            <input type="radio" id="jenis-produk-2" name="jenisProduk" value="TELKOMSPEEDY"
                                class="hidden">
                            <label for="jenis-produk-2"
                                class="ppob-product-list lg:w-auto md:w-auto sm:w-full w-full whitespace-nowrap p-3 rounded-md border border-gray-300 flex flex-col items-center justify-center cursor-pointer ">
                                <h1>Telkom Speedy / Indiehome</h1>
                            </label>
                            <input type="radio" id="jenis-produk-3" name="jenisProduk" value="TELKOMFLEXI"
                                class="hidden">
                            <label for="jenis-produk-3"
                                class="ppob-product-list lg:w-auto md:w-auto sm:w-full w-full whitespace-nowrap p-3 rounded-md border border-gray-300 flex flex-col items-center justify-center cursor-pointer ">
                                <h1>Telkom Flexy</h1>
                            </label>
                            <input type="radio" id="jenis-produk-4" name="jenisProduk" value="TELKOMSELLHALO"
                                class="hidden">
                            <label for="jenis-produk-4"
                                class="ppob-product-list lg:w-auto md:w-auto sm:w-full w-full whitespace-nowrap p-3 rounded-md border border-gray-300 flex flex-col items-center justify-center cursor-pointer ">
                                <h1>Tagihan Halo</h1>
                            </label>
                        </div>
                    </div>
                    <div class="mb-5">
                        <button
                            class="w-full cursor-pointer text-white bg-sky-500 rounded-md py-2 hover:bg-sky-600">Lakukan
                            Pembayaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-client-layout>

<script>
    $('.ppob-product-list').on('click', function() {
        $('.ppob-product-list').removeClass('bg-sky-500 text-white').addClass('border-gray-500')
        $(this).removeClass('border-gray-500').addClass('bg-sky-500 text-white')
    })
</script>

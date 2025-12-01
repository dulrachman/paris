<x-customer-info-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full flex justify-center">
        @if (!empty($data))
            <div class="lg:w-full w-[90%] lg:max-h-[700px] lg:overflow-y-scroll">
                @foreach ($data as $link)
                    <x-riwayat-transaksi.link :namaTransaksi="$link['namaTransaksi']" :totalHarga="$link['totalHarga']" :waktuTransaksi="$link['waktuTransaksi']" :kategoriProduk="$link['kategoriProduk']"
                        :jenisTransaksi="$link['jenisTransaksi']" :id="$link['id']" :transactionStatus="$link['transactionStatus']" />
                @endforeach

            </div>
        @else
            <div class="w-full h-[300px] overflow-hidden flex items-center justify-center">
                <h1 class="text-gray-500 text-sm">Kamu belum memiliki transaksi apapun</h1>
            </div>
        @endif

    </div>
</x-customer-info-layout>

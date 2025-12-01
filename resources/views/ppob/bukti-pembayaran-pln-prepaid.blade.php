<x-ppob-payment-success-layout :totalprice="$data->total_tagihan">
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full flex justify-center">
        <div class=" border border-gray-300 pt-2 rounded-md overflow-hidden ">
            <table class="w-full text-sm">
                <tr>
                    <td class="pb-2 px-5">Nama</td>
                    <td class="pb-2 px-5">{{ $data->nama }}</td>
                </tr>
                <tr>
                    <td class="pb-2 px-5">Ref ID</td>
                    <td class="pb-2 px-5">{{ $data->ref_id }}</td>
                </tr>
                <tr>
                    <td class="pb-2 px-5">Total Pembayaran</td>
                    <td class="pb-2 px-5">{{'Rp.'.number_format( $data->total_tagihan,0,'','.').',-' }}</td>
                </tr>
                <tr>
                    <td class="pb-2 px-5">Token Number</td>
                    <td class="pb-2 px-5 font-bold">{{ $data->token_number }}</td>
                </tr>
            </table>
        </div>
    </div>
</x-ppob-payment-success-layout>

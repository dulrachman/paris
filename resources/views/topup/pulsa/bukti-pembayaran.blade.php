<x-ppob-payment-success-layout :totalprice="$data->total_price">
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full flex justify-center">
        <div class="p-5 bg-sky-500 text-white rounded-md">
            <table class="w-full text-sm ">
                <tr>
                    <td class="py-2 font-bold">Transaction ID</td>
                    <td class="py-2 pl-5">: {{ $data->trxID }}</td>
                </tr>
                <tr>
                    <td class="py-2 font-bold">Total Harga</td>
                    <td class="py-2  pl-5">: {{ 'Rp.' . number_format($data->total_price, 0, '', '.') }}</td>
                </tr>
                <tr>
                    <td class="py-2 font-bold">Status Transaksi</td>
                    <td class="py-2  pl-5">: <span
                            class="font-bold text-md">{{ $data->transaction_status == 'paid' ? 'Lunas' : 'Belum Dibayar' }}</span>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</x-ppob-payment-success-layout>

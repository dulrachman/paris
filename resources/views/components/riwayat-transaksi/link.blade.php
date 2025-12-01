@props([
    'namaTransaksi',
    'totalHarga',
    'waktuTransaksi',
    'kategoriProduk',
    'jenisTransaksi',
    'id',
    'transactionStatus',
])

@php
    $href = '';

    if ($kategoriProduk == 'FLIGHT') {
        $href = '/tiket-pesawat/bukti-pembayaran/' . $id;
    } elseif ($kategoriProduk == 'TRAIN') {
        $href = '/kereta-api/bukti-pembayaran/' . $id;
    } elseif ($kategoriProduk == 'FERRY') {
        $href = '/kapal-feri/bukti-pembayaran/' . $id;
    } elseif ($kategoriProduk == 'FERRYSINDO') {
        $href = '/kapal-feri-sindo/bukti-pembayaran/' . $id;
    } elseif ($kategoriProduk == 'PDAM') {
        $href = '/ppob/pdam/bukti-pembayaran/' . $id;
    } elseif ($kategoriProduk == 'PLNPASCABAYAR') {
        $href = '/ppob/pln/bukti-pembayaran/plnpostpaidb/' . $id;
    } elseif ($kategoriProduk == 'PLNPREPAID') {
        $href = '/ppob/pln/bukti-pembayaran/prepaidb/' . $id;
    } elseif ($kategoriProduk == 'PLNNONTAGLIST') {
        $href = '/ppob/pln/bukti-pembayaran/plnnontaglisb/' . $id;
    } elseif ($kategoriProduk == 'PGN') {
        $href = '/ppob/pgn/bukti-pembayaran/' . $id;
    } elseif ($kategoriProduk == 'TELKOM') {
        $href = '/ppob/telkom/bukti-pembayaran/' . $id;
    } elseif ($jenisTransaksi == 'LEASING') {
        $href = '/ppob/leasing/' . $kategoriProduk . '/bukti-pembayaran/' . $id;
    } elseif ($kategoriProduk == 'BPJSKES') {
        $href = '/ppob/bpjskes/bukti-pembayaran/' . $id;
    } elseif ($kategoriProduk == 'PBB') {
        $href = '/ppob/pbb/bukti-pembayaran/' . $id;
    } elseif ($kategoriProduk == 'TOPUP') {
        $href = '/top-up/bukti-pembayaran/' . $id;
    }
@endphp

<a href="{{ $href }}"
    class="flex cursor-pointer lg:gap-5 gap-3 mb-3 lg:px-5 lg:py-5 px-3 py-5 bg-white font-dmsans rounded-md">
    <div class="lg:w-[10%] w-[20%] flex  lg:items-center items-start justify-center">
        <div class="p-3 rounded-full bg-sky-500">
            @if ($jenisTransaksi == 'FLIGHT')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] text-white" viewBox="0 0 24 24">
                    <path fill="currentColor"
                        d="M14 8.947L22 14v2l-8-2.526v5.36l3 1.666V22l-4.5-1L8 22v-1.5l3-1.667v-5.36L3 16v-2l8-5.053V3.5a1.5 1.5 0 0 1 3 0z" />
                </svg>
            @elseif ($jenisTransaksi == 'TRAIN')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] text-white" viewBox="0 0 24 24">
                    <g fill="none" fill-rule="evenodd">
                        <path
                            d="m12.593 23.258l-.011.002l-.071.035l-.02.004l-.014-.004l-.071-.035q-.016-.005-.024.005l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427q-.004-.016-.017-.018m.265-.113l-.013.002l-.185.093l-.01.01l-.003.011l.018.43l.005.012l.008.007l.201.093q.019.005.029-.008l.004-.014l-.034-.614q-.005-.018-.02-.022m-.715.002a.02.02 0 0 0-.027.006l-.006.014l-.034.614q.001.018.017.024l.015-.002l.201-.093l.01-.008l.004-.011l.017-.43l-.003-.012l-.01-.01z" />
                        <path fill="currentColor"
                            d="M21 18a1 1 0 1 1 0 2H2a1 1 0 1 1 0-2zM12 5c3.224 0 5.942 1.075 7.868 2.589C21.759 9.075 23 11.085 23 13c0 .842-.258 1.56-.713 2.14c-.443.566-1.034.95-1.636 1.214c-1.186.518-2.597.646-3.651.646H2.994A1.995 1.995 0 0 1 1 15V7c0-1.101.89-2 1.998-2zM7 7H3v3h4zm5 0H9v3h4V7.04a12 12 0 0 0-.662-.035zm3 .383V10h4.551a8 8 0 0 0-.919-.839c-.962-.756-2.19-1.395-3.632-1.778" />
                    </g>
                </svg>
            @elseif ($jenisTransaksi == 'FERRY')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] text-white" viewBox="0 0 24 24">
                    <path fill="currentColor"
                        d="M16.997 20c-.899 0-1.288-.311-1.876-.781c-.68-.543-1.525-1.219-3.127-1.219s-2.446.676-3.125 1.22c-.587.469-.975.78-1.874.78c-.897 0-1.285-.311-1.872-.78C4.444 18.676 3.601 18 2 18v2c.898 0 1.286.311 1.873.78c.679.544 1.523 1.22 3.122 1.22c1.601 0 2.445-.676 3.124-1.219c.588-.47.976-.781 1.875-.781c.9 0 1.311.328 1.878.781c.679.543 1.524 1.219 3.125 1.219s2.446-.676 3.125-1.219C20.689 20.328 21.1 20 22 20v-2c-1.602 0-2.447.676-3.127 1.219c-.588.47-.977.781-1.876.781M6 8.5L4 9l2 8h.995c1.601 0 2.445-.676 3.124-1.219c.588-.47.976-.781 1.875-.781c.9 0 1.311.328 1.878.781c.679.543 1.524 1.219 3.125 1.219H18l.027-.107l.313-1.252L20 9l-2-.5V5.001a1 1 0 0 0-.804-.981L13 3.181V2h-2v1.181l-4.196.839A1 1 0 0 0 6 5.001zm2-2.681l4-.8l4 .8V8l-4-1l-4 1z" />
                </svg>
            @elseif ($jenisTransaksi == 'DESTINATION')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] text-white" viewBox="0 0 36 24">
                    <path fill="currentColor"
                        d="M20.912 18.228h2.091v2.091h-2.091zm7.228 0h2.091v2.091H28.14zm-1.754-7.416v-2.09h-2.898V9.74l1.081 1.073z" />
                    <path fill="currentColor"
                        d="M33.552 22.112v-4.409h.665l.618-.611l-7.322-7.322h-.909v1.269h-2.13L23.205 9.77h-3.516l-7.314 7.314l.618.618h.979v4.409h-1.911C9.203 19.377 8.443 13.176 8.71 8.563l.047-.094h.023c1.25 0 2.358.606 3.048 1.54l.007.01c.52.703.833 1.588.833 2.545c0 .66-.148 1.285-.414 1.844l.011-.026a3.84 3.84 0 0 0 1.518-.78l-.006.005a4.25 4.25 0 0 0 1.461-3.213c0-.955-.314-1.836-.844-2.546l.008.011A3.71 3.71 0 0 0 10.28 6.48l.026-.007c.265-.165.57-.311.891-.422l.032-.01a3.9 3.9 0 0 1 1.363-.241c1.083 0 2.064.433 2.781 1.134l-.001-.001a3.5 3.5 0 0 0-.093-1.685l.007.025a3.786 3.786 0 0 0-4.991-2.293l.025-.009a5 5 0 0 0-.702.303l.029-.014a4.6 4.6 0 0 0-.301-.909l.012.029C8.478.407 6.46-.525 4.847.29a3 3 0 0 0-1.09.95l-.006.01A3.66 3.66 0 0 1 6.53 3.003l.009.016a5 5 0 0 0-1.179-.417l-.034-.006C2.846 2.063.486 3.41.063 5.611a3.74 3.74 0 0 0 .109 1.812l-.007-.026a4.55 4.55 0 0 1 4.543-1.402l-.032-.007c.409.086.771.21 1.11.373l-.029-.013a4.11 4.11 0 0 0-4.117 2.04l-.011.02a4.6 4.6 0 0 0-.643 2.357c0 1.568.777 2.954 1.968 3.794l.015.01a4 4 0 0 0 1.709.648l.021.002a4.67 4.67 0 0 1-.671-2.423c0-.873.237-1.691.651-2.392l-.012.022a4.2 4.2 0 0 1 2.927-2.048l.025-.004c-1.417 6.453-1.809 10.949-.64 13.736H3.573v1.88h32.148v-1.88h-2.169zm-7.95-4.307h7.166v4.307h-7.166zm-10.861-.854l4.95-4.95l4.95 4.95v5.161h-5.435v-3.884h-2.749v3.884h-1.722v-5.161z" />
                </svg>
            @elseif ($jenisTransaksi == 'FERRYSINDO')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] text-white" viewBox="0 0 24 24">
                    <path fill="currentColor" fill-rule="evenodd"
                        d="M9 3a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2h3a1 1 0 0 1 .981 1.192l-.437 2.238l-1.327-.295l-5-1.111a1 1 0 0 0-.434 0l-5 1.11l-1.327.296l-.437-2.238A1 1 0 0 1 6 5h3zm-6.092 7.996l-.125.028a1 1 0 0 0-.677 1.423l2 4a1 1 0 0 0 1.035.543L12 16.01l6.859.98a1 1 0 0 0 1.035-.543l2-4a1 1 0 0 0-.677-1.423l-.125-.028a1 1 0 0 1-.309-.02l-4-.889L12 9.024l-4.783 1.063l-4 .89a1 1 0 0 1-.309.019m6.36 7.609a3.63 3.63 0 0 1 5.465 0l.035.04a1.57 1.57 0 0 0 2.053.273a3.57 3.57 0 0 1 3.305-.344l1.245.497a1 1 0 0 1-.742 1.857l-1.245-.498a1.57 1.57 0 0 0-1.454.152a3.57 3.57 0 0 1-4.667-.62l-.035-.04a1.63 1.63 0 0 0-2.456 0l-.035.04a3.57 3.57 0 0 1-4.667.62a1.57 1.57 0 0 0-1.454-.152l-1.245.498a1 1 0 1 1-.742-1.857l1.245-.497a3.57 3.57 0 0 1 3.305.344a1.57 1.57 0 0 0 2.053-.273l.035-.04z"
                        clip-rule="evenodd" />
                </svg>
            @elseif ($jenisTransaksi == 'PDAM')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] text-white" viewBox="0 0 24 24">
                    <path fill="currentColor" fill-opacity="0"
                        d="M12 5c0 0 5 6 5 9c0 2.76 -2.24 5 -5 5c-2.76 0 -5 -2.24 -5 -5c0 -3 5 -9 5 -9Z">
                        <animate fill="freeze" attributeName="fill-opacity" begin="0.4s" dur="0.5s"
                            values="0;1" />
                    </path>
                    <g fill="none" stroke="currentColor" stroke-dasharray="20" stroke-dashoffset="20"
                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                        <path d="M12 5c0 0 5 6 5 9c0 2.76 -2.24 5 -5 5">
                            <animate fill="freeze" attributeName="stroke-dashoffset" dur="0.4s" values="20;0" />
                        </path>
                        <path d="M12 5c0 0 -5 6 -5 9c0 2.76 2.24 5 5 5">
                            <animate fill="freeze" attributeName="stroke-dashoffset" dur="0.4s" values="20;0" />
                        </path>
                    </g>
                </svg>
            @elseif ($jenisTransaksi == 'PGN')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] text-white" viewBox="0 0 24 24">
                    <path fill="currentColor"
                        d="M17.66 11.2c-.23-.3-.51-.56-.77-.82c-.67-.6-1.43-1.03-2.07-1.66C13.33 7.26 13 4.85 13.95 3c-.95.23-1.78.75-2.49 1.32c-2.59 2.08-3.61 5.75-2.39 8.9c.04.1.08.2.08.33c0 .22-.15.42-.35.5c-.23.1-.47.04-.66-.12a.6.6 0 0 1-.14-.17c-1.13-1.43-1.31-3.48-.55-5.12C5.78 10 4.87 12.3 5 14.47c.06.5.12 1 .29 1.5c.14.6.41 1.2.71 1.73c1.08 1.73 2.95 2.97 4.96 3.22c2.14.27 4.43-.12 6.07-1.6c1.83-1.66 2.47-4.32 1.53-6.6l-.13-.26c-.21-.46-.77-1.26-.77-1.26m-3.16 6.3c-.28.24-.74.5-1.1.6c-1.12.4-2.24-.16-2.9-.82c1.19-.28 1.9-1.16 2.11-2.05c.17-.8-.15-1.46-.28-2.23c-.12-.74-.1-1.37.17-2.06c.19.38.39.76.63 1.06c.77 1 1.98 1.44 2.24 2.8c.04.14.06.28.06.43c.03.82-.33 1.72-.93 2.27" />
                </svg>
            @elseif ($jenisTransaksi == 'TELKOM')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] text-white" viewBox="0 0 24 24">
                    <path fill="currentColor"
                        d="M5 21q-.825 0-1.412-.587T3 19v-4q0-.825.588-1.412T5 13h10V9h2v4h2q.825 0 1.413.588T21 15v4q0 .825-.587 1.413T19 21zm0-2h14v-4H5zm2-1q.425 0 .713-.288T8 17t-.288-.712T7 16t-.712.288T6 17t.288.713T7 18m3.5 0q.425 0 .713-.288T11.5 17t-.288-.712T10.5 16t-.712.288T9.5 17t.288.713t.712.287m3.5 0q.425 0 .713-.288T15 17t-.288-.712T14 16t-.712.288T13 17t.288.713T14 18m.25-9.75L12.8 6.8q.65-.6 1.45-.95T16 5.5t1.75.35t1.45.95l-1.45 1.45q-.35-.35-.788-.55T16 7.5t-.963.2t-.787.55m-2.5-2.5l-1.4-1.4q1.1-1.1 2.55-1.725T16 2t3.1.625t2.55 1.725l-1.4 1.4q-.825-.825-1.912-1.287T16 4t-2.337.463T11.75 5.75M5 19v-4z" />
                </svg>
            @elseif ($jenisTransaksi == 'PLN')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] text-white" viewBox="0 0 24 24">
                    <path fill="currentColor" fill-rule="evenodd"
                        d="m14.856 15.686l-.1.25a8.7 8.7 0 0 1-5.512 0l-.1-.25c-.095-.23-.143-.346-.226-.452c-.082-.107-.226-.215-.514-.43a6 6 0 1 1 7.192 0c-.288.215-.432.323-.514.43s-.13.221-.226.452m-5.006 2.48q.13.792.148 1.598a.39.39 0 0 0 .213.342a4 4 0 0 0 3.578 0a.39.39 0 0 0 .213-.342q.018-.806.148-1.598a10.7 10.7 0 0 1-4.3 0"
                        clip-rule="evenodd" />
                </svg>
            @elseif ($jenisTransaksi == 'TV')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] text-white" viewBox="0 0 24 24">
                    <path fill="currentColor"
                        d="M4.75 4A2.75 2.75 0 0 0 2 6.75v8.5A2.75 2.75 0 0 0 4.75 18h14.5A2.75 2.75 0 0 0 22 15.25v-8.5A2.75 2.75 0 0 0 19.25 4zM3.5 6.75c0-.69.56-1.25 1.25-1.25h14.5c.69 0 1.25.56 1.25 1.25v8.5c0 .69-.56 1.25-1.25 1.25H4.75c-.69 0-1.25-.56-1.25-1.25zM5.75 19.5a.75.75 0 0 0 0 1.5h12.5a.75.75 0 0 0 0-1.5z" />
                </svg>
            @elseif ($jenisTransaksi == 'LEASING')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] text-white" viewBox="0 0 48 48">
                    <g fill="currentColor">
                        <path
                            d="M29.004 13.674L25 12.97l.346-1.97l4.136.727A3.5 3.5 0 0 1 32.5 10h3.885c.34 0 .615.275.615.615v5.77c0 .34-.276.615-.615.615H32.5a3.5 3.5 0 0 1-3.496-3.326" />
                        <path fill-rule="evenodd"
                            d="M30.805 18.563L29.875 26H23v-1.28c0-.398-.378-.72-.844-.72h-8.07C8.516 24 4 27.85 4 32.6c0 .22.21.4.47.4h4.552a5.5 5.5 0 0 0 10.956 0h.91q.057 0 .112-.002V33h10.366c.202.68.783 1.115 1.418 1.25a5.5 5.5 0 0 0 10.703-2.137c.445-.464.669-1.145.395-1.882A6.5 6.5 0 0 0 35 26.628V19h-2.5a3.5 3.5 0 0 1-1.695-.437M16.95 33h-4.9a2.5 2.5 0 0 0 4.9 0m18.944.848a2.501 2.501 0 0 0 4.546-.801z"
                            clip-rule="evenodd" />
                        <path
                            d="M9.17 20a3 3 0 0 1 .063-.162M9.17 20c-.11.313-.17.65-.17 1v1h15v-1q-.002-.507-.158-.962L23.83 20A3 3 0 0 0 21 18h-9a3 3 0 0 0-2.764 1.832" />
                    </g>
                </svg>
            @elseif ($jenisTransaksi == 'BPJSKES')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] text-white" viewBox="0 0 24 24">
                    <path fill="currentColor"
                        d="M16.125 3q2.5 0 4.188 1.85T22 9.25q0 .45-.05.888t-.175.862h-6.25L13.85 8.45h-1.8l-1.35 4.3L9.525 11h-7.3q-.125-.425-.175-.862T2 9.275Q2 6.7 3.675 4.85T7.85 3q1.2 0 2.263.475T12 4.8q.8-.85 1.863-1.325T16.125 3m-4.15 18.95L3.7 13.625q-.15-.15-.275-.3T3.175 13H8.45l1.725 2.575h1.775l1.35-4.325L14.45 13h6.35l-.25.3l-.25.3z" />
                </svg>
            @elseif ($jenisTransaksi == 'PBB')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] text-white" viewBox="0 0 24 24">
                    <g fill="currentColor">
                        <path
                            d="M11.47 3.841a.75.75 0 0 1 1.06 0l8.69 8.69a.75.75 0 1 0 1.06-1.061l-8.689-8.69a2.25 2.25 0 0 0-3.182 0l-8.69 8.69a.75.75 0 1 0 1.061 1.06z" />
                        <path
                            d="m12 5.432l8.159 8.159q.045.044.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75V21a.75.75 0 0 1-.75.75H5.625a1.875 1.875 0 0 1-1.875-1.875v-6.198l.091-.086z" />
                    </g>
                </svg>
            @elseif ($jenisTransaksi == 'TOPUP')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] text-white" viewBox="0 0 16 16">
                    <g fill="currentColor">
                        <path
                            d="M11 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zM5 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z" />
                        <path d="M8 14a1 1 0 1 0 0-2a1 1 0 0 0 0 2" />
                    </g>
                </svg>
            @endif
        </div>
    </div>
    <div class="lg:w-[95%] w-[80%] flex justify-between ">
        <div class="lg:w-[50%] w-full">
            <h1 class="text-lg">{{ $namaTransaksi }}</h1>
            <p class="text-sm text-gray-500 ">Kamu membayar {{ $namaTransaksi }} senilai
                {{ 'Rp.' . number_format($totalHarga, 0, '', '.') }}</p>
            <p class="text-[12px] ">{{ \Carbon\Carbon::parse($waktuTransaksi)->locale('id')->isoFormat('LL , HH:mm') }}
            </p>
        </div>
        <div class="lg:w-[40%]  lg:flex hidden flex-col  items-end">
            <h1 class="lg:text-lg font-bold text-md ">{{ 'Rp.' . number_format($totalHarga, 0, '', '.') }}</h1>
            <p
                class="py-1 px-5 {{ $transactionStatus == 'paid' ? 'bg-green-100 text-green-500' : 'bg-red-100 text-red-500' }} text-[12px] rounded-full">
                {{ $transactionStatus == 'paid' ? 'Berhasil' : 'Gagal' }}</p>
        </div>
    </div>
</a>

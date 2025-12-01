<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div id="modal-search-pdam"
        class="w-full fixed hidden justify-center items-center h-screen font-dmsans  backdrop-blur-sm z-[99]">
        <div class="lg:w-[30%] md:w-[40%] w-[90%] bg-white shadow-md">
            <div class="w-full shadow-md">
                <div class="px-5 flex items-center gap-2 py-3 border-b border-gray-300 text-sm ">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="M12 11.5A2.5 2.5 0 0 1 9.5 9A2.5 2.5 0 0 1 12 6.5A2.5 2.5 0 0 1 14.5 9a2.5 2.5 0 0 1-2.5 2.5M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7" />
                    </svg>
                    <span class=" font-bold uppercase">Pilih Lokasi PDAM</span>
                </div>
                <div class="py-2 px-5">
                    <input id="search-input-pdam" type="text" autofocus
                        class="py-2 px-5 w-full rounded-full focus:outline-none border-gray-300 border text-[12px]"
                        placeholder="Cari berdasarkan nama daerah " name="search">
                </div>
            </div>
            <div id="container-pilihan-kota-pdam" class="h-[400px] w-full overflow-y-scroll">


            </div>
        </div>
    </div>

    <div class="w-full  flex justify-center font-dmsans  pt-[120px]">
        <div class="lg:w-[80%] w-full flex justify-center items-center">
            <div class="lg:w-[70%] w-full p-5 overflow-hidden">
                <h1
                    class="text-4xl font-bold mb-3 bg-gradient-to-r from-sky-300 to-sky-500 bg-clip-text text-transparent">
                    Layanan Pembayaran PDAM</h1>
                <div class="w-full h-[200px] overflow-hidden">
                    <img src="{{ asset('img/ppob/ppob.png') }}" alt="" class="w-full object-cover ">
                </div>
                <form action="/ppob/pdam/inquiry-request" method="POST" class="w-full py-5">
                    @csrf
                    <input id="pdamid" type="hidden" name="pdamid">
                    <div class="mb-5">
                        <div class="mb-5">
                            <h1 class="text-lg font-bold">Pilih PDAM</h1>
                            <p class="text-sm text-gray-500 mb-2">Silahkan pilih daerah pdam yang anda inginkan</p>
                        </div>
                        <div class="">
                            <div id="modal-search-pdam-trigger"
                                class="py-2  px-5 cursor-pointer w-full rounded-full border-gray-300 border text-[12px] mb-3">
                                <h1>Klik disini untuk memilih daerah</h1>
                            </div>
                            <div class="">
                                <input type="text"
                                    class="py-2 px-5  w-full rounded-full border-gray-300 border text-[12px] focus:outline-none mb-3"
                                    name="idpel" placeholder="Masukkan ID Pelanggan anda">
                            </div>
                        </div>
                    </div>

                    <div class="">
                        <button type="submit"
                            class="bg-sky-500 text-sm cursor-pointer text-white py-2 px-5 w-full text-center hover:bg-sky-700 "
                            type="submit">Lanjutkan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-client-layout>
<script>
    $('#modal-search-pdam-trigger').on('click', function(e) {
        e.preventDefault();
        $('#modal-search-pdam').removeClass('hidden').addClass('flex');
    });

    $('#modal-search-pdam').on('click', function(e) {
        if (e.target === this) {
            $(this).removeClass('flex').addClass('hidden');
        }
    })

    let debouncepdam;
    $('#search-input-pdam').on('keyup', function() {
        clearTimeout(debouncepdam);
        debouncepdam = setTimeout(() => {
            let searchValue = $(this).val();
            $.ajax({
                url: '/ppob/pdam/ambil-list-pdam',
                type: 'GET',
                data: {
                    keyword: searchValue,
                },
                success: function(response) {


                    let data = response.data;
                    let content = '';
                    if (data.length > 0) {
                        data.forEach((e, i) => {
                            content += `
                             <div data-nama="${e.nama}" data-kode="${e.kode}" class="item-pdam px-5 py-3 cursor-pointer hover:bg-sky-500 hover:text-white border-b border-gray-300">
                            <div class="flex items-center gap-2">
                                 <div class="">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24"><circle cx="12" cy="12" r="0" fill="currentColor"><animate fill="freeze" attributeName="r" begin="0.7s" dur="0.2s" values="0;4"/></circle><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path stroke-dasharray="56" stroke-dashoffset="56" d="M12 4c4.42 0 8 3.58 8 8c0 4.42 -3.58 8 -8 8c-4.42 0 -8 -3.58 -8 -8c0 -4.42 3.58 -8 8 -8Z"><animate fill="freeze" attributeName="stroke-dashoffset" dur="0.6s" values="56;0"/></path><path stroke-dasharray="4" stroke-dashoffset="4" d="M12 4v0M20 12h0M12 20v0M4 12h0" opacity="0"><animate fill="freeze" attributeName="d" begin="1s" dur="0.2s" values="M12 4v0M20 12h0M12 20v0M4 12h0;M12 4v-2M20 12h2M12 20v2M4 12h-2"/><animate fill="freeze" attributeName="stroke-dashoffset" begin="1s" dur="0.2s" values="4;0"/><set fill="freeze" attributeName="opacity" begin="1s" to="1"/><animateTransform attributeName="transform" dur="30s" repeatCount="indefinite" type="rotate" values="0 12 12;360 12 12"/></path></g></svg>
                                </div>
                                <div class="">
                                    <h1 class="text-sm font-bold ">${e.nama}</h1>
                                    <p class="text-[12px]">${e.kode}</p>
                                </div>
                            </div>
                            </div>`
                        });
                    } else {
                        content = `  <div class="w-full h-full flex items-center justify-center text-[12px]">
                    <h1>Data pdam pada daerah ini tidak ditemukan</h1>
                </div>`
                    }


                    $('#container-pilihan-kota-pdam').html(content);
                },
                error: function(xhr, status, error) {
                    if (xhr.status == 419) {
                        alert('Sesi Anda telah habis. Silakan login kembali.');
                    } else {
                        alert('Terjadi kesalahan. Silakan coba lagi.');
                    }
                }
            });
        }, 300);
    });

    $(document).on('click', '.item-pdam', function() {
        $('#search-input-pdam').val('')
        $('#container-pilihan-kota-pdam').html('')
        $('#modal-search-pdam').removeClass('flex').addClass('hidden');
        $('#modal-search-pdam-trigger h1').text($(this).data('nama'));
        let kode = $(this).data('kode');
        $('#pdamid').val(kode)
        console.log('PDAM dipilih:', kode);
    });
</script>

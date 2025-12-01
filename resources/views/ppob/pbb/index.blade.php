<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div
        class="container-modal-pilih-daerah-pbb hidden shadow-md w-full h-screen fixed  justify-center items-center z-[99] backdrop-blur-sm font-dmsans">
        <div class="modal-pilih-daerah-pbb lg:w-[50%] md:w-[70%] sm:w-[90%] w-[90%] bg-white rounded-sm">
            <div class="py-2 px-5">
                <div class="flex gap-2 items-center">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[30px] text-sky-500" viewBox="0 0 24 24">
                            <path fill="currentColor"
                                d="M12 3s-6.186 5.34-9.643 8.232A1.04 1.04 0 0 0 2 12a1 1 0 0 0 1 1h2v7a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-4h4v4a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-7h2a1 1 0 0 0 1-1a.98.98 0 0 0-.383-.768C18.184 8.34 12 3 12 3" />
                        </svg>
                    </div>
                    <div class="">
                        <h1 class="text-lg ">Modal pilih daerah</h1>
                        <p class="text-[12px]">Silahkan ketikkan nama daerah anda didalam kolom pencarian</p>
                    </div>
                </div>
            </div>
            <div class="py-2 px-5 group">
                <input type="text" name="namaDaerah"
                    class="input-pencarian-daerah-pbb w-full border px-5 border-gray-300 rounded-full py-2  focus:outline-none text-[12px] focus:ring-2 focus:ring-sky-500"
                    placeholder="Masukkan nama daerah anda">
            </div>

            <div class="">
                <div class="py-2 px-5 flex items-center gap-2 bg-sky-500 text-white shadow">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24">
                            <path fill="currentColor"
                                d="M12 11.5A2.5 2.5 0 0 1 9.5 9A2.5 2.5 0 0 1 12 6.5A2.5 2.5 0 0 1 14.5 9a2.5 2.5 0 0 1-2.5 2.5M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7" />
                        </svg>
                    </span>
                    <span class="indikator-pencarian-daerah-pbb text-sm">
                        Silahkan ketikkan daerah anda dikolom pencarian diatas
                    </span>
                </div>
                <div
                    class="container-pilihan-modal-pbb max-h-[250px] w-full border-gray-300 overflow-x-hidden overflow-y-auto">


                </div>
            </div>
        </div>
    </div>

    <div class="w-full h-screen flex justify-center font-dmsans pt-[70px]">
        <div class="lg:w-[80%] w-full flex justify-center items-center">
            <div class="lg:w-[70%] w-full p-5 overflow-hidden">
                <h1
                    class="text-3xl font-bold mb-3 bg-gradient-to-r from-sky-300 to-sky-500 bg-clip-text text-transparent">
                    Layanan Pembayaran Pajak bumi dan bangunan</h1>
                <div class="w-full h-[200px] overflow-hidden">
                    <img src="{{ asset('img/ppob/ppob.png') }}" alt="" class="w-full object-cover ">
                </div>
                <form action="/ppob/pbb/inquiry-request" method="POST" class="w-full py-5">
                    @csrf
                    <div class="w-full mb-5">

                    </div>
                    <div class="w-full mb-5 text-sm">
                        <div class="">
                            <h1 class="text-md  mb-2">Nama Daerah</h1>
                            <input type="hidden" name="idpbb" class="input-kota-id">
                            <div
                                class="tombol-trigger-modal-ppob-pbb hover:border-2 hover:border-sky-500 hover:text-black py-2 px-5  border border-gray-300  cursor-pointer">
                                klik disini untuk mencari daerah kamu</div>
                        </div>
                    </div>
                    <div class="w-full mb-5 text-sm">
                        <div class="">
                            <h1 class="text-md  mb-2 ">ID Pelanggan</h1>

                            <input type="number" name="idPel" value="{{ old('idPel') }}"
                                class="py-2 px-5 focus:outline-none border border-gray-300 text-sm w-full "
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
    let notfoundcontent = `
         <div class="w-full flex flex-col items-center justify-center py-5">
                        <img src="{{ asset('img/not_found.png') }}" alt=""> 
                        <h1 class="text-center text-sm ">Mohon maaf data tidak ditemukan</h1>
                    </div>`
    let pbbDebounce
    $('.input-pencarian-daerah-pbb').on('keyup', function() {
        if ($(this).val() != '') {

            $('.indikator-pencarian-daerah-pbb').html(`Hasil pencarian untuk "${$(this).val()}"`);
        } else {
            $('.indikator-pencarian-daerah-pbb').html(
                `Silahkan ketikkan nama daerah anda didalam kolom pencarian`);

        }
        clearTimeout(pbbDebounce)
        var keyword = $(this).val().toLowerCase();
        pbbDebounce = setTimeout(() => {
            console.log('test');
            $.ajax({
                url: '/ppob/pbb/ambil-list-daerah-pbb',
                type: 'GET',
                data: {
                    keyword: keyword,
                },
                success: function(response) {
                    $('.container-pilihan-modal-pbb').html('');
                    let datadaerah = response.data;
                    let contentdaerahpbb = '';
                    if (datadaerah.length > 0) {
                        datadaerah.forEach(data => {
                            contentdaerahpbb += `<div data-kota-id="${data.id}" data-nama-kota="${data.kota}"
                        class="pilihan-daerah-ppob-pbb py-3 px-5  ${datadaerah.length > 1 ? 'border border-gray-300' : ''} cursor-pointer hover:bg-gray-100 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] text-sky-500" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="0" fill="currentColor">
                                <animate fill="freeze" attributeName="r" begin="0.7s" dur="0.2s"
                                    values="0;4" />
                            </circle>
                            <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2">
                                <path stroke-dasharray="56" stroke-dashoffset="56"
                                    d="M12 4c4.42 0 8 3.58 8 8c0 4.42 -3.58 8 -8 8c-4.42 0 -8 -3.58 -8 -8c0 -4.42 3.58 -8 8 -8Z">
                                    <animate fill="freeze" attributeName="stroke-dashoffset" dur="0.6s"
                                        values="56;0" />
                                </path>
                                <path stroke-dasharray="4" stroke-dashoffset="4" d="M12 4v0M20 12h0M12 20v0M4 12h0"
                                    opacity="0">
                                    <animate fill="freeze" attributeName="d" begin="1s" dur="0.2s"
                                        values="M12 4v0M20 12h0M12 20v0M4 12h0;M12 4v-2M20 12h2M12 20v2M4 12h-2" />
                                    <animate fill="freeze" attributeName="stroke-dashoffset" begin="1s"
                                        dur="0.2s" values="4;0" />
                                    <set fill="freeze" attributeName="opacity" begin="1s" to="1" />
                                    <animateTransform attributeName="transform" dur="30s" repeatCount="indefinite"
                                        type="rotate" values="0 12 12;360 12 12" />
                                </path>
                            </g>
                        </svg>
                        <span class="text-sm ">${data.kota}</span>
                    </div>`
                        })
                        $('.container-pilihan-modal-pbb').html(contentdaerahpbb);
                    } else {
                        $('.container-pilihan-modal-pbb').html(notfoundcontent);
                    }


                },
                error: function(xhr, status, error) {
                    if (xhr.status == 419) {
                        alert('Sesi Anda telah habis. Silakan login kembali.');
                    } else {
                        alert('Terjadi kesalahan. Silakan coba lagi.');
                    }
                }
            });
        }, 1000);
    });

    $(document).on('click', '.pilihan-daerah-ppob-pbb', function() {
        let kotaId = $(this).data('kota-id');
        let namaKota = $(this).data('nama-kota');
        console.log(kotaId);
        console.log(namaKota);
        $('.input-pencarian-daerah-pbb').val('');
        $('.container-modal-pilih-daerah-pbb').addClass('hidden').removeClass('flex');
        $('.tombol-trigger-modal-ppob-pbb').html(namaKota);
        $('.input-kota-id').val(kotaId);
    })

    $('.tombol-trigger-modal-ppob-pbb').on('click', function() {
        $('.container-modal-pilih-daerah-pbb').removeClass('hidden').addClass('flex');
    })

    $('.container-modal-pilih-daerah-pbb').on('click', function(e) {
        if ($(e.target).closest('.modal-pilih-daerah-pbb').length === 0) {
            $(this).addClass('hidden').removeClass('flex');
        }
    });
</script>

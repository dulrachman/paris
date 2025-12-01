const containermodalpilihpelabuhan = $('#container-modal-pilih-pelabuhan')
const contianermodalpilihjumlahpenumpang = $('#container-modal-pilih-jumlah-penumpang')
const modalpilihpelabuhan = $('#modal-pilih-pelabuhan')
const modalpilihjumlahpenumpang = $('#modal-pilih-jumlah-penumpang')


// event model binding
$(document).on('click', function (e) {
  if (!modalpilihpelabuhan.is(e.target) && modalpilihpelabuhan.has(e.target).length == 0) {
    // Tutup modal di sini
    containermodalpilihpelabuhan.removeClass('flex').addClass(
      'hidden'); // atau pakai .removeClass('active') dsb
  }
  if (!modalpilihjumlahpenumpang.is(e.target) && modalpilihjumlahpenumpang.has(e.target).length == 0) {
    // Tutup modal di sini
    contianermodalpilihjumlahpenumpang.removeClass('flex').addClass(
      'hidden'); // atau pakai .removeClass('active') dsb
  }
});


$('.tombol-trigger-penumpang-ferry').on('click', function (e) {
  e.stopPropagation()
  contianermodalpilihjumlahpenumpang.removeClass('hidden').addClass('flex')
})

$('#tombol-kurang-jumlah-penumpang-kapal-dewasa').on('click', function (e) {
  let jumlahpenumpang = $('#indikator-jumlah-penumpang-kapal-dewasa').html();
  jumlahpenumpang = parseInt(jumlahpenumpang)
  if (jumlahpenumpang < 1) return
  jumlahpenumpang -= 1
  $('.input-jumlah-penumpang-ferry-dewasa').val(jumlahpenumpang)
  $('#indikator-jumlah-penumpang-kapal-dewasa').html(jumlahpenumpang);
  updateIndikatorTotalPenumpangKereta()
})
$('#tombol-tambah-jumlah-penumpang-kapal-dewasa').on('click', function (e) {
  let jumlahpenumpang = $('#indikator-jumlah-penumpang-kapal-dewasa').html();
  jumlahpenumpang = parseInt(jumlahpenumpang)
  if (jumlahpenumpang >= 9) return
  jumlahpenumpang += 1
  $('.input-jumlah-penumpang-ferry-dewasa').val(jumlahpenumpang)
  $('#indikator-jumlah-penumpang-kapal-dewasa').html(jumlahpenumpang);
  updateIndikatorTotalPenumpangKereta()
})
$('#tombol-kurang-jumlah-penumpang-kapal-anak').on('click', function (e) {
  let jumlahpenumpang = $('#indikator-jumlah-penumpang-kapal-anak').html();
  jumlahpenumpang = parseInt(jumlahpenumpang)
  if (jumlahpenumpang < 1) return
  jumlahpenumpang -= 1
  $('.input-jumlah-penumpang-ferry-anak').val(jumlahpenumpang)
  $('#indikator-jumlah-penumpang-kapal-anak').html(jumlahpenumpang);
  updateIndikatorTotalPenumpangKereta()
})
$('#tombol-tambah-jumlah-penumpang-kapal-anak').on('click', function (e) {
  let jumlahpenumpang = $('#indikator-jumlah-penumpang-kapal-anak').html();
  jumlahpenumpang = parseInt(jumlahpenumpang)
  if (jumlahpenumpang >= 9) return
  jumlahpenumpang += 1
  $('.input-jumlah-penumpang-ferry-anak').val(jumlahpenumpang)
  $('#indikator-jumlah-penumpang-kapal-anak').html(jumlahpenumpang);
  updateIndikatorTotalPenumpangKereta()
})
$('#tombol-kurang-jumlah-penumpang-kapal-balita').on('click', function (e) {
  let jumlahpenumpang = $('#indikator-jumlah-penumpang-kapal-balita').html();
  jumlahpenumpang = parseInt(jumlahpenumpang)
  if (jumlahpenumpang < 1) return
  jumlahpenumpang -= 1
  $('.input-jumlah-penumpang-ferry-balita').val(jumlahpenumpang)
  $('#indikator-jumlah-penumpang-kapal-balita').html(jumlahpenumpang);
  updateIndikatorTotalPenumpangKereta()
})
$('#tombol-tambah-jumlah-penumpang-kapal-balita').on('click', function (e) {

  let jumlahpenumpang = $('#indikator-jumlah-penumpang-kapal-balita').html();
  jumlahpenumpang = parseInt(jumlahpenumpang)
  if (jumlahpenumpang >= 9) return
  jumlahpenumpang += 1
  $('.input-jumlah-penumpang-ferry-balita').val(jumlahpenumpang)
  $('#indikator-jumlah-penumpang-kapal-balita').html(jumlahpenumpang);
  updateIndikatorTotalPenumpangKereta()
})

function updateIndikatorTotalPenumpangKereta() {

  let dewasa = parseInt($('#indikator-jumlah-penumpang-kapal-dewasa').html()) || 0;
  let anak = parseInt($('#indikator-jumlah-penumpang-kapal-anak').html()) || 0;
  let balita = parseInt($('#indikator-jumlah-penumpang-kapal-balita').html()) || 0;

  let datajumlahpenumpang = []
  if (dewasa > 0) {
    datajumlahpenumpang.push(dewasa + ' dewasa')
  }
  if (anak > 0) {
    datajumlahpenumpang.push(anak + ' anak')
  }
  if (balita > 0) {
    datajumlahpenumpang.push(balita + ' balita')
  }
  if (datajumlahpenumpang.length == 0) {
    $('#indikator-tombol-pilih-jumlah-penumpang').html('Pilih Jumlah Penumpang')
    return false
  }

  let content = datajumlahpenumpang.join(',')
  $('#indikator-tombol-pilih-jumlah-penumpang').html(content)
}

let statejenisrute = ''
$('.tombol-trigger-modal-pelabuhan').on('click', function (e) {
  e.stopPropagation()
  $('.input-keyword-nama-pelabuhan').val('')
  statejenisrute = $(this).data('tombol-pelabuhan')
  containermodalpilihpelabuhan.removeClass('hidden').addClass('flex')
})

let timer
$('.input-keyword-nama-pelabuhan').on('keyup', function () {
  clearTimeout(timer); // reset timer setiap user ngetik
  let keyword = $(this).val();

  timer = setTimeout(() => {
    $.ajax({
      url: '/kapal-feri/get-sectors',
      type: 'GET',
      data: {
        keyword: keyword,
      },
      success: function (allSectors) {
        console.log(allSectors);
        let listSectors = "";
        if (allSectors.data.length > 0) {
          allSectors.data.forEach(function (sector) {
            listSectors += `
              <div class="">
                    <div data-id="${sector.id}" data-sector-name="${sector.name}" data-country-id="${sector.portDestination.countryId}" data-country-name="${sector.portDestination.countryName}"
                        class="list-pelabuhan p-3 cursor-pointer hover:bg-gradient-to-r from-blue-500 to-sky-500 group hover:text-white">
                        <h1 class="text-md">${sector.name}</h1>
                        <p class="uppercase text-gray-500 text-[12px] group-hover:text-white" data-country-id="${sector.portDestination.countryId}">${sector.portDestination.countryName}</p>
                    </div>
                </div>
            `
          })
        }

        if (allSectors.data.length == 0) {
          listSectors += `
           <div class="w-full h-[200px] flex items-center justify-center">
                    <div class="flex gap-3 items-center text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24">
                            <g fill="none" stroke="currentColor" stroke-width="1.5">
                                <path
                                    d="M14.706 4.313H9.294a4.98 4.98 0 0 0-4.982 4.981v5.412a4.98 4.98 0 0 0 4.982 4.982h5.412a4.98 4.98 0 0 0 4.982-4.982V9.294a4.98 4.98 0 0 0-4.982-4.982Z" />
                                <path
                                    d="M19.606 15.588h1.619a1.025 1.025 0 0 0 1.025-1.025V9.438a1.025 1.025 0 0 0-1.025-1.025h-1.62m-15.21 7.175h-1.62a1.025 1.025 0 0 1-1.025-1.025V9.438a1.025 1.025 0 0 1 1.025-1.025h1.62" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.765 8.413v-4.1m18.46 4.1l-.01-4.1m-12.3 4.45v2.698m6.15-2.698v2.698M9.95 15.588a2.89 2.89 0 0 1 4.1 0" />
                            </g>
                        </svg>
                        <h1 class="">Yah Pelabuhan Tidak Ditemukan</h1>
                    </div>

                </div>`
        }

        $('.container-list-pelabuhan').html(listSectors)
      },
      error: function (xhr, status, error) {
        if (xhr.status == 419) {
          alert('Sesi Anda telah habis. Silakan login kembali.');
        } else {
          alert('Terjadi kesalahan. Silakan coba lagi.');
        }
      }
    });
  }, 300); // tunggu 1 detik setelah berhenti ngetik
});

$(document).on('click', '.list-pelabuhan', function () {
  let sectorName = $(this).data('sector-name');
  if (statejenisrute == 'oneway') {
    $('.input-sector-id-pergi').val($(this).data('id'))
    $('.indikator-rute-pergi-ferry').html(sectorName)
  }
  if (statejenisrute == 'twoway') {
    $('.input-sector-id-pulang').val($(this).data('id'))
    $('.indikator-rute-pulang-ferry').html(sectorName)
  }
  containermodalpilihpelabuhan.removeClass('flex').addClass('hidden')
});

$('.tombol-pp-ferry').on('click', function () {
  $('.input-tipe-form').val('pp')
  $('.container-input-pulang').addClass('flex').removeClass('hidden')
  $('.container-input-tanggal-pulang').addClass('flex').removeClass('hidden')
})
$('.tombol-hide-pp-ferry').on('click', function () {
  $('.input-tipe-form').val('p')
  $('.container-input-pulang').addClass('hidden').removeClass('flex')
})
const containermodalpilihpelabuhansindo = $('#container-modal-pilih-pelabuhan-sindo')
const modalpilihpelabuhansindo = $('#modal-pilih-pelabuhan-sindo')
const contianermodalpilihjumlahpenumpangsindo = $('#container-modal-pilih-jumlah-penumpang-sindo')
const modalpilihjumlahpenumpangsindo = $('#modal-pilih-jumlah-penumpang-sindo')
let stateFormKeberangkatan = '';

// event model binding
$(document).on('click', function (e) {
  if (!modalpilihpelabuhansindo.is(e.target) && modalpilihpelabuhansindo.has(e.target).length == 0) {
    // Tutup modal di sini
    containermodalpilihpelabuhansindo.removeClass('flex').addClass(
      'hidden');
  }
  if (!modalpilihjumlahpenumpangsindo.is(e.target) && modalpilihjumlahpenumpangsindo.has(e.target).length == 0) {
    // Tutup modal di sini
    contianermodalpilihjumlahpenumpangsindo.removeClass('flex').addClass(
      'hidden'); // atau pakai .removeClass('active') dsb
  }
});


$('.tombol-trigger-modal-pilihan-rute-sindo').on('click', function (e) {
  e.stopPropagation()

  stateFormKeberangkatan = $(this).data('jenis-rute')
  containermodalpilihpelabuhansindo.addClass('flex').removeClass('hidden')
})

$('.tombol-trigger-pilih-jumlah-penumpang-sindo').on('click', function (e) {
  e.stopPropagation()
  contianermodalpilihjumlahpenumpangsindo.removeClass('hidden').addClass('flex')
})

$('#tombol-kurang-jumlah-penumpang-kapal-dewasa-sindo').on('click', function (e) {
  let jumlahpenumpang = $('#indikator-jumlah-penumpang-kapal-dewasa-sindo').html();
  jumlahpenumpang = parseInt(jumlahpenumpang)
  if (jumlahpenumpang < 1) return
  jumlahpenumpang -= 1
  $('.input-jumlah-penumpang-sindo-dewasa').val(jumlahpenumpang)
  $('#indikator-jumlah-penumpang-kapal-dewasa-sindo').html(jumlahpenumpang);
  updateIndikatorTotalPenumpangSindo()
})
$('#tombol-tambah-jumlah-penumpang-kapal-dewasa-sindo').on('click', function (e) {
  let jumlahpenumpang = $('#indikator-jumlah-penumpang-kapal-dewasa-sindo').html();
  jumlahpenumpang = parseInt(jumlahpenumpang)
  if (jumlahpenumpang >= 9) return
  jumlahpenumpang += 1
  $('.input-jumlah-penumpang-sindo-dewasa').val(jumlahpenumpang)
  $('#indikator-jumlah-penumpang-kapal-dewasa-sindo').html(jumlahpenumpang);
  updateIndikatorTotalPenumpangSindo()
})
$('#tombol-kurang-jumlah-penumpang-kapal-anak-sindo').on('click', function (e) {
  let jumlahpenumpang = $('#indikator-jumlah-penumpang-kapal-anak-sindo').html();
  jumlahpenumpang = parseInt(jumlahpenumpang)
  if (jumlahpenumpang < 1) return
  jumlahpenumpang -= 1
  $('.input-jumlah-penumpang-sindo-anak').val(jumlahpenumpang)
  $('#indikator-jumlah-penumpang-kapal-anak-sindo').html(jumlahpenumpang);
  updateIndikatorTotalPenumpangSindo()
})
$('#tombol-tambah-jumlah-penumpang-kapal-anak-sindo').on('click', function (e) {
  let jumlahpenumpang = $('#indikator-jumlah-penumpang-kapal-anak-sindo').html();
  jumlahpenumpang = parseInt(jumlahpenumpang)
  if (jumlahpenumpang >= 9) return
  jumlahpenumpang += 1
  $('.input-jumlah-penumpang-sindo-anak').val(jumlahpenumpang)
  $('#indikator-jumlah-penumpang-kapal-anak-sindo').html(jumlahpenumpang);
  updateIndikatorTotalPenumpangSindo()
})
$('#tombol-kurang-jumlah-penumpang-kapal-balita-sindo').on('click', function (e) {
  let jumlahpenumpang = $('#indikator-jumlah-penumpang-kapal-balita-sindo').html();
  jumlahpenumpang = parseInt(jumlahpenumpang)
  if (jumlahpenumpang < 1) return
  jumlahpenumpang -= 1
  $('.input-jumlah-penumpang-sindo-balita').val(jumlahpenumpang)
  $('#indikator-jumlah-penumpang-kapal-balita-sindo').html(jumlahpenumpang);
  updateIndikatorTotalPenumpangSindo()
})
$('#tombol-tambah-jumlah-penumpang-kapal-balita-sindo').on('click', function (e) {
  let jumlahpenumpang = $('#indikator-jumlah-penumpang-kapal-balita-sindo').html();
  jumlahpenumpang = parseInt(jumlahpenumpang)
  if (jumlahpenumpang >= 9) return
  jumlahpenumpang += 1
  $('.input-jumlah-penumpang-sindo-balita').val(jumlahpenumpang)
  $('#indikator-jumlah-penumpang-kapal-balita-sindo').html(jumlahpenumpang);
  updateIndikatorTotalPenumpangSindo()
})

let sindoDebounce
$('.input-keyword-nama-rute-sindo').on('keyup', function () {
  clearTimeout(sindoDebounce); // reset sindoDebounce setiap user ngetik
  let keyword = $(this).val();

  sindoDebounce = setTimeout(() => {
    $.ajax({
      url: '/cari-rute-sindo',
      type: 'GET',
      data: {
        keyword: keyword,
      },
      success: function (seluruhrute) {

        let listrute = "";
        console.log(seluruhrute)

        if (seluruhrute.data.length > 0) {
          seluruhrute.data.forEach(function (rute) {

            let namarute = limitChars(rute.name, 30)

            listrute += `
              <div class="">
                    <div data-id="${rute.id}" data-rute-code="${rute.code}" data-rute-name="${namarute}"
                        class="list-rute-sindo p-3 cursor-pointer hover:bg-gradient-to-r from-blue-500 to-sky-500 group hover:text-white">
                        <h1 class="text-md">${rute.name}</h1>
                        <p class="uppercase text-gray-500 text-[12px] group-hover:text-white" ">${rute.code}</p>
                    </div>
                </div>
            `
          })
        }

        if (seluruhrute.data.length == 0) {
          listrute += `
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

        $('.container-list-rute-sindo').html(listrute)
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

$(document).on('click', '.list-rute-sindo', function () {
  let ruteName = $(this).data('rute-name');

  if (stateFormKeberangkatan == 'keberangkatan') {
    $('.input-rute-id-keberangkatan-sindo').val($(this).data('id'))
    $('.input-kode-rute-keberangkatan-sindo').val($(this).data('rute-code'))
    $('.indikator-rute-keberangkatan-sindo').html(ruteName)
  }
  if (stateFormKeberangkatan == 'kepulangan') {
    $('.input-rute-id-kepulangan-sindo').val($(this).data('id'))
    $('.input-kode-rute-kepulangan-sindo').val($(this).data('rute-code'))
    $('.indikator-rute-kepulangan-sindo').html(ruteName)
  }
  $('.input-keyword-nama-rute-sindo').val('')
  containermodalpilihpelabuhansindo.removeClass('flex').addClass('hidden')
});

$('.tombol-pp-sindo').on('click', function () {
  $('.input-tipe-form').val('pp')
  $('.container-input-pulang-sindo').addClass('flex').removeClass('hidden')
  $('.container-input-tanggal-pulang-sindo').addClass('flex').removeClass('hidden')
})
$('.tombol-hide-pp-sindo').on('click', function () {
  $('.input-tipe-form').val('p')
  $('.container-input-pulang-sindo').addClass('hidden').removeClass('flex')
  $('.container-input-tanggal-pulang-sindo').addClass('hidden').removeClass('flex')
})



function limitWords(str, limit) {
  let words = str.split(" ");
  if (words.length > limit) {
    return words.slice(0, limit).join(" ") + "...";
  }
  return str;
}

function limitChars(str, limit) {
  if (str.length > limit) {
    return str.substring(0, limit) + "...";
  }
  return str;
}

function updateIndikatorTotalPenumpangSindo() {

  let dewasa = parseInt($('#indikator-jumlah-penumpang-kapal-dewasa-sindo').html()) || 0;
  let anak = parseInt($('#indikator-jumlah-penumpang-kapal-anak-sindo').html()) || 0;
  let balita = parseInt($('#indikator-jumlah-penumpang-kapal-balita-sindo').html()) || 0;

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
    $('#indikator-tombol-pilih-jumlah-penumpang-sindo').html('Pilih Jumlah Penumpang')
    return false
  }

  let content = datajumlahpenumpang.join(',')
  $('#indikator-tombol-pilih-jumlah-penumpang-sindo').html(content)
}

$('.tombol-informasi-detail-jadwal-sindo').on('click', function (e) {
  let container = $(this).closest('.container-list-jadwal-sindo')
    .find('.container-detail-informasi-jadwal-sindo');

  container.toggleClass('max-h-0 max-h-[100px]');
});

$('.tombol-pilih-jadwal-keberangkatan').on('click', function () {
  $('.tombol-pilih-jadwal-keberangkatan').removeClass('bg-white text-sky-500')
  $('.tombol-pilih-jadwal-keberangkatan').html('PILIH')

  let waktukeberangkatankepergian = $(this).data('departure-time')
  let waktutibakepergian = $(this).data('arrival-time')

  $('.indikator-waktu-keberangkatan-sindo').html(waktukeberangkatankepergian);
  $('.indikator-waktu-keberangkatan-tiba-sindo').html(waktutibakepergian);

  $('input[name="id_trip_keberangkatan"]').val($(this).data('trip-id'));
  $('input[name="trip_time_keberangkatan"]').val($(this).data('departure-time'));
  $('input[name="trip_time_keberangkatan_tiba"]').val($(this).data('arrival-time'));
  $('input[name="gate_open_keberangkatan"]').val($(this).data('gate-open'));
  $('input[name="gate_close_keberangkatan"]').val($(this).data('gate-close'));


  $(this).addClass('bg-white text-sky-500')
  $(this).html('DI PILIH')
  $('.container-tombol-jadwal-kepulangan-sindo')[0].scrollIntoView({
    behavior: "smooth",
    block: "start"
  });
})

$('.tombol-pilih-jadwal-kepulangan').on('click', function () {
  $('.tombol-pilih-jadwal-kepulangan').removeClass('bg-white text-sky-500')
  $('.tombol-pilih-jadwal-kepulangan').html('PILIH')

  let waktuberangkatkepulangan = $(this).data('departure-time')
  let waktutibakepulangan = $(this).data('arrival-time')

  $('input[name="id_trip_kepulangan"]').val($(this).data('trip-id'));
  $('input[name="trip_time_kepulangan"]').val($(this).data('departure-time'));
  $('input[name="trip_time_kepulangan_tiba"]').val($(this).data('arrival-time'));
  $('input[name="gate_open_kepulangan"]').val($(this).data('gate-open'));
  $('input[name="gate_close_kepulangan"]').val($(this).data('gate-close'));

  $('.indikator-waktu-kepulangan-sindo').html(waktuberangkatkepulangan);
  $('.indikator-waktu-kepulangan-tiba-sindo').html(waktutibakepulangan);

  $(this).addClass('bg-white text-sky-500')
  $(this).html('DI PILIH')
})

$('.tombol-cetal-bukti-pembayaran-sindo ').on('click', function () {
  window.print()
})


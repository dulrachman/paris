const modalPencarianStasiun = $('.modal-pencarian-stasiun');
const containerPencarianStasiun = $('.container-pencarian-stasiun');
const tombolTriggerModalStasiun = $('.tombol-trigger-modal-stasiun')
const listStasiun = $('.list-stasiun');
const tombolmodaljumlahpenumpang = $('.tombol-penumpang-kereta');
const dataTidakDitemukan = `
                     <div
                        class=" px-5 py-3 flex flex-col items-center justify-center  text-gray-500 border-y border-gray-300">
                        <img src="img/not_found.png" alt="">
                        <h1 class="text-sm">Ups! Data Tidak Ditemukan</h1>
                        <p class="text-[10px] text-gray-500">Coba kata kunci yang lain dan periksa jaringan kamu</p>
                    </div>`

let modalFor
let listKeretaTersedia = $('.list-kereta-tersedia');

// delay animation
function delayAnimation(namakelas, durasidelay) {
  let durasiawal = 0;
  $('.' + namakelas).each(function () {
    $(this).attr('data-aos-delay', durasiawal);
    durasiawal += durasidelay;
  });
}


$(document).ready(function () {

  // memunculkan modal
  tombolTriggerModalStasiun.on('click', function (e) {
    e.stopPropagation();
    modalFor = $(this).data('tombol')
    modalPencarianStasiun.toggleClass('hidden flex')
    $('.input-cari-stasiun').val('')
    setTimeout(() => {
      modalPencarianStasiun.attr('data-aos', 'up-right')
    }, 300);
  })

  // menutup modal
  $(document).on('click', function (e) {
    if (!$(e.target).closest('.container-pencarian-stasiun').length) {
      modalPencarianStasiun.removeAttr('data-aos')
      modalPencarianStasiun.addClass('hidden').removeClass('flex')
    }
  })

  // stasiun dipilih
  containerPencarianStasiun.on('click', '.list-stasiun', function () {
    let tombolPilihan = $(`[data-tombol="${modalFor}"]`);
    let namaStasiun = $(this).data("stationname");
    tombolPilihan.find("p").text(namaStasiun);
    if (tombolPilihan.data('tombol') == 'stasiun-asal') {
      $('.input-stasiun-asal').val($(this).data("stationcode"))
    } else {
      $('.input-stasiun-tujuan').val($(this).data("stationcode"))
    }
    modalPencarianStasiun.removeAttr('data-aos')
      .removeClass('flex')
      .addClass('hidden');
  });


  // cari stasiun
  let debounceTimeoutStasiun
  $('.input-cari-stasiun').on('keyup', function () {
    clearTimeout(debounceTimeoutStasiun)
    let keyword = $(this).val();
    debounceTimeoutStasiun = setTimeout(() => {
      $.ajax({
        url: '/get-data-stasiun',
        type: 'GET',
        data: {
          keyword: keyword
        },
        success: function (response) {

          let alldata = response.data
          let = content = ``;
          if (alldata.length > 0) {
            alldata.forEach(function (data) {
              content += `
                  <div data-stationcode=${data.stationcode} data-stationid=${data.id} data-stationname=${data.stationname} 
                        class="group list-stasiun px-5 py-3 cursor-pointer hover:bg-sky-500 hover:text-white group">
                        <h1 class="font-bold text-sky-500 group-hover:text-white text-sm" >${data.stationname}</h1>
                        <h2 class="text-[12px] text-gray-500 group-hover:text-white">${data.cityname}</h2>
                    </div>
              `
            })
          } else {
            content += dataTidakDitemukan
          }
          $('.container-list-stasiun').html(content)
        },
        error: function (xhr, status, error) {
          if (xhr.status == 419) {
            alert('Sesi Anda telah habis. Silakan login kembali.');
          } else {
            alert('Terjadi kesalahan. Silakan coba lagi.');
          }
        }
      });
    }, 500);
  })

  // detail kereta tersedia
  listKeretaTersedia.on('click', function (e) {
    // Kalau yang diklik atau parent-nya adalah button, skip
    if ($(e.target).closest('button').length) return;
    $(this).find('.detail-list-kereta').toggleClass('max-h-0 max-h-[500px] p-5');
  });


  // trigger modal jumlah penumpang
  tombolmodaljumlahpenumpang.on('click', function (e) {
    e.stopPropagation()
    $('.modal-jumlah-penumpang-kereta').removeClass('hidden');
    $('.modal-jumlah-penumpang-kereta').addClass('flex');
    setTimeout(() => {
      $('.container-jumlah-penumpang-kereta').removeClass('opacity-0')
      $('.container-jumlah-penumpang-kereta').addClass('opacity-100')
    }, 300);
  })

  $(document).on('click', function (e) {
    if (!$(e.target).closest('.container-jumlah-penumpang-kereta').length) {
      $('.container-jumlah-penumpang-kereta').removeClass('opacity-100')
      $('.container-jumlah-penumpang-kereta').addClass('opacity-0')

      setTimeout(() => {
        $('.modal-jumlah-penumpang-kereta').removeClass('flex');
        $('.modal-jumlah-penumpang-kereta').addClass('hidden');
      }, 300);
    }
  })




  // kontrol form jumlah penumpang dewasa


  // dewasa
  $('.tombol-kurangi-penumpang-kereta-api-dewasa').on('click', function () {
    let indikatorjumlahpenumpang = $('.indikator-jumlah-penumpang-kereta-dewasa')
    let value = parseInt(indikatorjumlahpenumpang.html())

    if (value == 0) {
      return false
    }
    let newvalue = --value
    $('.input-jumlah-penumpang-kereta-dewasa').val(newvalue)
    indikatorjumlahpenumpang.html(newvalue)
    updateIndikatorTotalPenumpangKereta()
  })
  $('.tombol-tambah-penumpang-kereta-api-dewasa').on('click', function () {
    let indikatorjumlahpenumpang = $('.indikator-jumlah-penumpang-kereta-dewasa')
    let value = parseInt(indikatorjumlahpenumpang.html())
    let newvalue = ++value
    $('.input-jumlah-penumpang-kereta-dewasa').val(newvalue)
    indikatorjumlahpenumpang.html(newvalue)
    updateIndikatorTotalPenumpangKereta()
  })

  // anak
  $('.tombol-kurangi-penumpang-kereta-api-anak').on('click', function () {
    let indikatorjumlahpenumpang = $('.indikator-jumlah-penumpang-kereta-anak')
    let value = parseInt(indikatorjumlahpenumpang.html())

    if (value == 0) {
      return false
    }
    let newvalue = --value
    $('.input-jumlah-penumpang-kereta-anak').val(newvalue)
    indikatorjumlahpenumpang.html(newvalue)
    updateIndikatorTotalPenumpangKereta()
  })
  $('.tombol-tambah-penumpang-kereta-api-anak').on('click', function () {
    let indikatorjumlahpenumpang = $('.indikator-jumlah-penumpang-kereta-anak')
    let value = parseInt(indikatorjumlahpenumpang.html())
    let newvalue = ++value
    $('.input-jumlah-penumpang-kereta-anak').val(newvalue)
    indikatorjumlahpenumpang.html(newvalue)
    updateIndikatorTotalPenumpangKereta()
  })

  // balita
  $('.tombol-kurangi-penumpang-kereta-api-balita').on('click', function () {
    let indikatorjumlahpenumpang = $('.indikator-jumlah-penumpang-kereta-balita')
    let value = parseInt(indikatorjumlahpenumpang.html())

    if (value == 0) {
      return false
    }
    let newvalue = --value
    $('.input-jumlah-penumpang-kereta-balita').val(newvalue)
    indikatorjumlahpenumpang.html(newvalue)
    updateIndikatorTotalPenumpangKereta()
  })
  $('.tombol-tambah-penumpang-kereta-api-balita').on('click', function () {
    let indikatorjumlahpenumpang = $('.indikator-jumlah-penumpang-kereta-balita')
    let value = parseInt(indikatorjumlahpenumpang.html())
    let newvalue = ++value
    $('.input-jumlah-penumpang-kereta-balita').val(newvalue)
    indikatorjumlahpenumpang.html(newvalue)
    updateIndikatorTotalPenumpangKereta()
  })



  delayAnimation('list-kereta-tersedia', 300)
})


// ubah kursi
$('.passenger-seat[data-filled="false"]').on('click', function (e) {
  const filled = $(this).data('filled')
  const seatrow = $(this).data('seat-row')
  const seatcol = $(this).data('seat-col')
  const wagoncode = $(this).data('seat-wagon-code')
  const wagonnumber = $(this).data('seat-wagon-number')
  const iduser = $(this).data('user-id');
  const bookingcodeinputhidden = $('#bookingcode-input-hidden-' + iduser)
  const wagoncodeinputhidden = $('#wagonCode-input-hidden-' + iduser)
  const wagonnumberinputhidden = $('#wagonNumber-input-hidden-' + iduser)
  const chairnumberinputhidden = $('#chairnumber-input-hidden-' + iduser)



  $('.passenger-seat[data-filled="false"]').removeClass('border-2 border-sky-500').addClass('bg-sky-300');
  $(this).removeClass('bg-sky-300').addClass('border-2 border-sky-500')
  if (filled) return

  // let message = `memilih kursi baris ${seatrow} kolom ${seatcol} wagoncode ${wagoncode} wagonnumber ${wagonnumber} diklik`
  let wagoncodecontent = $('#wagon-code-chair-content-' + iduser)
  let wagonnumbercontent = $('#wagon-number-chair-content-' + iduser)
  let chairnumbercontent = $('#chair-number-content-' + iduser)

  wagoncodecontent.html(wagoncode)
  wagonnumbercontent.html(wagonnumber)
  chairnumbercontent.html(seatrow + seatcol)

  wagoncodeinputhidden.val(wagoncode)
  wagonnumberinputhidden.val(wagonnumber)
  chairnumberinputhidden.val(seatrow+seatcol)

})

$('.user-chooser').on('click', function () {
  $('.user-chooser').removeClass('bg-sky-500 text-white').addClass('bg-white text-sky-500 ')
  $(this).addClass('bg-sky-500 text-white').removeClass('bg-white text-sky-500')
  let userchooserid = $(this).data('user-id')

  $('.passenger-seat[data-filled="false"]').each(function () {
    $(this).data('user-id', userchooserid);
    $(this).attr('data-user-id', userchooserid);
  });
})

function updateIndikatorTotalPenumpangKereta() {
  let dewasa = parseInt($('.input-jumlah-penumpang-kereta-dewasa').val()) || 0;
  let anak = parseInt($('.input-jumlah-penumpang-kereta-anak').val()) || 0;
  let balita = parseInt($('.input-jumlah-penumpang-kereta-balita').val()) || 0;

  let jumlahpengunjung = []
  if (dewasa > 0) {
    jumlahpengunjung.push(dewasa + ' dewasa')
  }
  if (anak > 0) {
    jumlahpengunjung.push(anak + ' anak')
  }
  if (balita > 0) {
    jumlahpengunjung.push(balita + ' balita')
  }
  if (jumlahpengunjung.length == 0) {
    $('.tombol-penumpang-kereta p').html('Pilih Jumlah Penumpang')
    return false
  }
  let content = jumlahpengunjung.join(',')
  $('.tombol-penumpang-kereta p').html(content)
}



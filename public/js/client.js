$(document).ready(function () {
  AOS.init();

  // delay animation
  function delayAnimation(namakelas, durasidelay) {
    let durasiawal = 0;
    $('.' + namakelas).each(function () {
      $(this).attr('data-aos-delay', durasiawal);
      durasiawal += durasidelay;
    });
  }

  delayAnimation('home-destinasi', 200)
  delayAnimation('home-why', 500)
  delayAnimation('home-metode-pembayaran', 300)


  $('.question-group').on('click', function () {
    console.log('test')
    $(this).toggleClass('active')
    $(this).find('.arrow-fq').toggleClass('rotate-90')
  })

  $('#bottom-bar-trigger').on('click', function () {
    $('#bottom-bar').toggleClass('translate-y-full')
  })
  $('#close-bottombar').on('click', function () {
    $('#bottom-bar').toggleClass('translate-y-full')
  })

  // slider travel
  $('.slider-travel').slick({
    slidesToShow: 1,
    autoplay: true,
    autoplaySpeed: 2000,
    arrows: false,

  });



  // pencarian penerbangan
  // untuk mengetahui tombol apa yang lagi di klik
  // contoh tombol asal dan tujuan pada pemilihan bandara

  let destinasi = '';
  $('.tombol-trigger-modal-cari-kota').on('click', function (e) {
    $('#list-penerbangan-tersedia').html('')
    e.stopPropagation();
    $('.modal-pencarian-penerbangan').removeClass('hidden');
    $('.modal-pencarian-penerbangan').addClass('flex');
    setTimeout(() => {
      $('.isi-modal-pencarian-penerbangan').removeClass('opacity-0 ');
      $('.isi-modal-pencarian-penerbangan').addClass('opacity-100 ');
    }, 200);
    let input = $(this).children('input[type="hidden"]')
    $('.search-bandara').val('')
    destinasi = input.attr('class');

  })


  $(window).on('click', function (e) {
    // close modal pencarian penerbangan
    if (!$(e.target).closest('.isi-modal-pencarian-penerbangan').length) {
      $('.modal-pencarian-penerbangan').removeClass('flex');
      $('.modal-pencarian-penerbangan').addClass('hidden');
      $('.isi-modal-pencarian-penerbangan').toggleClass('opacity-0 opacity-100');
    }

    // close modal jumlah penumpang penerbangan
    if (!$(e.target).closest('.isi-modal-jumlah-penumpang-penerbangan').length) {
      $('.modal-jumlah-penumpang-penerbangan').removeClass('flex').addClass('hidden');
      $('.isi-modal-jumlah-penumpang-penerbangan').toggleClass('opacity-0 opacity-100');
    }
  });

  // trigger tombol modal jumlah penumpang penerbangan
  $('.container-tombol-total-penumpang').on('click', function (e) {
    e.stopPropagation();
    $('.modal-jumlah-penumpang-penerbangan').removeClass('hidden');
    $('.modal-jumlah-penumpang-penerbangan').addClass('flex');
    setTimeout(() => {
      $('.isi-modal-jumlah-penumpang-penerbangan')
        .removeClass('opacity-0')
        .addClass('opacity-100');
    }, 10); //
  })

  // handle total penumpang dewasa
  $('.tombol-kurang-penumpang-penerbangan-dewasa').on('click', function () {
    let value = parseInt($('.total-penumpang-penerbangan-dewasa').html());
    if (value <= 0) {
      return false
    }

    value--
    $('.total-penumpang-penerbangan-dewasa').html(value)
    $('.input-total-penumpang-penerbangan-dewasa').val(value)
    updateTotalPenumpangText()
  })

  $('.tombol-tambah-penumpang-penerbangan-dewasa').on('click', function () {
    let value = parseInt($('.total-penumpang-penerbangan-dewasa').html());
    value++
    $('.total-penumpang-penerbangan-dewasa').html(value)
    $('.input-total-penumpang-penerbangan-dewasa').val(value)
    updateTotalPenumpangText()
  })
  // handle total penumpang anak
  $('.tombol-kurang-penumpang-penerbangan-anak').on('click', function () {
    let value = parseInt($('.total-penumpang-penerbangan-anak').html());
    if (value <= 0) {
      return false
    }

    value--
    $('.total-penumpang-penerbangan-anak').html(value)
    $('.input-total-penumpang-penerbangan-anak').val(value)
    updateTotalPenumpangText()
  })

  $('.tombol-tambah-penumpang-penerbangan-anak').on('click', function () {
    let value = parseInt($('.total-penumpang-penerbangan-anak').html());
    value++
    $('.total-penumpang-penerbangan-anak').html(value)
    $('.input-total-penumpang-penerbangan-anak').val(value)
    updateTotalPenumpangText()
  })
  // handle total penumpang balita
  $('.tombol-kurang-penumpang-penerbangan-balita').on('click', function () {
    let value = parseInt($('.total-penumpang-penerbangan-balita').html());
    if (value <= 0) {
      return false
    }

    value--
    $('.total-penumpang-penerbangan-balita').html(value)
    $('.input-total-penumpang-penerbangan-balita').val(value)
    updateTotalPenumpangText()
  })

  $('.tombol-tambah-penumpang-penerbangan-balita').on('click', function () {
    let value = parseInt($('.total-penumpang-penerbangan-balita').html());
    value++
    $('.total-penumpang-penerbangan-balita').html(value)
    $('.input-total-penumpang-penerbangan-balita').val(value)
    updateTotalPenumpangText()
  })


  function updateTotalPenumpangText() {
    let dewasa = parseInt($('.input-total-penumpang-penerbangan-dewasa').val());
    let anak = parseInt($('.input-total-penumpang-penerbangan-anak').val());
    let balita = parseInt($('.input-total-penumpang-penerbangan-balita').val());

    let indikatorArray = [];

    if (dewasa > 0) {
      indikatorArray.push(`${dewasa} Dewasa`);
    }
    if (anak > 0) {
      indikatorArray.push(`${anak} Anak`);
    }
    if (balita > 0) {
      indikatorArray.push(`${balita} Balita`);
    }

    let indikator = indikatorArray.length > 0
      ? indikatorArray.join(', ')
      : 'Pilih Jumlah Penumpang';

    $('.indikator-jumlah-penumpang').text(indikator);
  }



  let debounceTimeout;
  $('.search-bandara').on('keyup', function () {
    let content = ``
    $('.list-penerbangan-tersedia').html(content)
    clearTimeout(debounceTimeout); // reset timeout tiap user ngetik
    debounceTimeout = setTimeout(() => {
      let searchValue = $(this).val().toLowerCase();
      $.ajax({
        url: '/ambil-data-kota-penerbangan',
        type: 'get',
        success: function (res) {

          let data = res.data

          // Filter data
          let filtered = data.filter(function (item) {

            return item.name.toLowerCase().includes(searchValue) ||
              item.bandara.toLowerCase().includes(searchValue);
          });

          if (filtered.length > 0) {
            if (destinasi == 'input-bandara-asal') {
              filtered.forEach(e => {
                content += `<div  data-code="${e.code}" class="list-bandara-asal group hover:bg-sky-500 group-hover:text-white cursor-pointer px-5 py-3  text-gray-500 border-y border-gray-300">
                    <h1 class="text-md group-hover:text-white">${e.name}</h1>
                    <p class="text-sm text-gray-500 group-hover:text-white">${e.bandara}</p>
                </div>`
              });
            } else {
              filtered.forEach(e => {
                content += `<div data-code="${e.code}" class="list-bandara-tujuan group hover:bg-sky-500 group-hover:text-white cursor-pointer px-5 py-3  text-gray-500  border-y border-gray-300">
                    <h1 class="text-md group-hover:text-white">${e.name}</h1>
                    <p class="text-sm text-gray-500 group-hover:text-white">${e.bandara}</p>
                </div>`
              });
            }

          } else {
            content += `
                         <div 
                    class=" px-5 py-3 flex flex-col items-center justify-center  text-gray-500 border-y border-gray-300">
                    <img src="img/not_found.png" alt="">
                    <h1 class="text-sm">Ups! Data Tidak Ditemukan</h1>
                    <p class="text-[10px] text-gray-500">Coba kata kunci yang lain dan periksa jaringan kamu</p>
                </div>
                        `
          }


          $('#list-penerbangan-tersedia').html(content)

          // content
          //     <div class="list-bandara-asal hover:bg-sky-500 hover:text-white cursor-pointer px-5 py-3  text-gray-500 border-y border-gray-300">
          //     <h1 class="text-md">Jakarta,Indonesia</h1>
          //     <p class="text-sm text-gray-500">CGK - Soekarno-Hatta International Airport</p>
          // </div>


        },
        error: function (err) {
          console.error(err);
        }
      });
    }, 500); // tunggu 500ms setelah user berhenti ngetik
  });





  // event delegation
  $(document).on('click', '.list-bandara-asal', function () {
    const code = $(this).attr('data-code');
    const city = $(this).find('h1').text();
    const airport = $(this).find('p').text();
    $('.label-bandara-asal').html(airport)
    $('.input-bandara-asal').val(code)
    $('.modal-pencarian-penerbangan').removeClass('flex');
    $('.modal-pencarian-penerbangan').addClass('hidden');
    $('.isi-modal-pencarian-penerbangan').toggleClass('opacity-0 opacity-100');
  });
  $(document).on('click', '.list-bandara-tujuan', function () {
    const code = $(this).attr('data-code');
    const city = $(this).find('h1').text();
    const airport = $(this).find('p').text();
    $('.label-bandara-tujuan').html(airport)
    $('.input-bandara-tujuan').val(code)
    $('.modal-pencarian-penerbangan').removeClass('flex');
    $('.modal-pencarian-penerbangan').addClass('hidden');
    $('.isi-modal-pencarian-penerbangan').toggleClass('opacity-0 opacity-100');
  });


  // tombol kelola jumlah penumpang pesawat

  $(document).on('click', '.notification', function () {
    $(this).addClass('-translate-y-full')
  });



  $('#profile-navigation-trigger').on('click', function () {
    $('#profile-navigation').toggleClass('hidden')
  })


  // Dropdown for bottom bar
  $('.dropdown-bottombar').on('click', function () {
    $(this).children('.panah-bottombar').toggleClass('rotate-90');
    $(this).siblings('.dropdown-button-bottombar').toggleClass('max-h-0 max-h-96');
  });

  // fancy app
  Fancybox.bind("[data-fancybox]", {

  });

  Fancybox.bind("[data-fancybox=gallery-travel-detail]", {
    Carousel: {
      infinite: true,
    },
  });

  Fancybox.bind("[data-fancybox=gallery-destinasi]", {
    Carousel: {
      infinite: true,
    },
  });
  // tombol detail content destinasi

  // tombol deskripsi destinasi
  $('#deskripsi-destinasi').on('click', function () {

    let url = '/travel/get-tour-destination'
    $('.navigasi-detail-destinasi').removeClass('text-sky-500 pb-2 border-b-2 border-sky-500')
    $(this).toggleClass('text-sky-500 pb-2 border-b-2 border-sky-500 text-gray-500 ')

    $.ajax({
      url: url,
      type: 'GET',
      data: {
        id: $(this).data('tour-id'),
      },
      success: function (response) {
        console.log(response)

        $('#content-detail-destinasi').html(response.data.desc)
      },
      error: function (xhr, status, error) {
        if (xhr.status == 419) {
          alert('Sesi Anda telah habis. Silakan login kembali.');
        } else {
          console.log(error)
          console.log(status)
          console.log(xhr)

        }
      }
    });

  })


  // tombol susunan acara
  $('#susunan-acara-destinasi').on('click', function () {
    let url = '/travel/get-tour-destination'
    $('.navigasi-detail-destinasi').removeClass('text-sky-500 pb-2 border-b-2 border-sky-500')
    $(this).toggleClass('text-sky-500 pb-2 border-b-2 border-sky-500 text-gray-500 ')

    $.ajax({
      url: url,
      type: 'GET',
      data: {
        id: $(this).data('tour-id'),
      },
      success: function (response) {

        $('#content-detail-destinasi').html(response.data.rundown)
      },
      error: function (xhr, status, error) {
        if (xhr.status == 419) {
          alert('Sesi Anda telah habis. Silakan login kembali.');
        } else {
          alert('Terjadi kesalahan. Silakan coba lagi.');
        }
      }
    });

  })


})

// tombol include (rundown)
$('#includes-destinasi').on('click', function () {
  let url = '/travel/get-tour-destination'
  $('.navigasi-detail-destinasi').removeClass('text-sky-500 pb-2 border-b-2 border-sky- ')
  $(this).toggleClass('text-sky-500 pb-2 border-b-2 border-sky-500 text-gray-500 ')
  $.ajax({
    url: url,
    type: 'GET',
    data: {
      id: $(this).data('tour-id'),
    },
    success: function (response) {

      $('#content-detail-destinasi').html(response.data.include)
    },
    error: function (xhr, status, error) {
      if (xhr.status == 419) {
        alert('Sesi Anda telah habis. Silakan login kembali.');
      } else {
        alert('Terjadi kesalahan. Silakan coba lagi.');
      }
    }
  });
})

$('form').on('submit', function (e) {

  $('#loading-screen')
    .removeClass('hidden opacity-0')
    .addClass('flex opacity-100');
});

$('#galeri-destinasi').on('click', function () {
  let url = '/travel/get-tour-destination';

  $('.navigasi-detail-destinasi').removeClass('text-sky-500 pb-2 border-b-2 border-sky-500');
  $(this).addClass('text-sky-500 pb-2 border-b-2 border-sky-500');

  $.ajax({
    url: url,
    type: 'GET',
    data: {
      id: $(this).data('tour-id'),
    },
    success: function (response) {
      let semuagambar = response.data.images.image;

      let content = `<div class="columns-1 sm:columns-2 md:columns-3 lg:columns-4 gap-4 p-4">`;

      semuagambar.forEach(function (img, index) {
        content += `
          <a href="/storage/${img}" data-fancybox="gallery-travel-detail" data-caption="Gambar ${index + 1}">
            <img class="mb-4 w-full rounded-lg" src="/storage/${img}" alt="Gambar ${index + 1}">
          </a>
        `;
      });

      content += `</div>`;

      $('#content-detail-destinasi').html(content);
    },
    error: function (xhr) {
      if (xhr.status == 419) {
        alert('Sesi Anda telah habis. Silakan login kembali.');
      } else {
        alert('Terjadi kesalahan. Silakan coba lagi.');
      }
    }
  });
});




// dewasa
$('#tombol-kurang-jumlah-turis-dewasa').on('click', function () {
  let input = $('#container-jumlah-turis-dewasa').find('input[name="jumlah-turis-dewasa"]')

  value = parseInt(input.val())
  if (value == 0) {
    return false
  }
  value--
  input.val(value)
  $('#view-value-jumlah-turis-dewasa').html(value)
})

$('#tombol-tambah-jumlah-turis-dewasa').on('click', function () {
  let input = $('#container-jumlah-turis-dewasa').find('input[name="jumlah-turis-dewasa"]')
  value = parseInt(input.val())
  value++
  input.val(value)
  $('#view-value-jumlah-turis-dewasa').html(value)
})

// anak
$('#tombol-kurang-jumlah-turis-anak').on('click', function () {
  let input = $('#container-jumlah-turis-anak').find('input[name="jumlah-turis-anak"]')

  value = parseInt(input.val())
  if (value == 0) {
    return false
  }
  value--
  input.val(value)
  $('#view-value-jumlah-turis-anak').html(value)
})

$('#tombol-tambah-jumlah-turis-anak').on('click', function () {
  let input = $('#container-jumlah-turis-anak').find('input[name="jumlah-turis-anak"]')
  value = parseInt(input.val())
  value++
  input.val(value)
  $('#view-value-jumlah-turis-anak').html(value)
})
// balita
$('#tombol-kurang-jumlah-turis-balita').on('click', function () {
  let input = $('#container-jumlah-turis-balita').find('input[name="jumlah-turis-balita"]')

  value = parseInt(input.val())
  if (value == 0) {
    return false
  }
  value--
  input.val(value)
  $('#view-value-jumlah-turis-balita').html(value)
})

$('#tombol-tambah-jumlah-turis-balita').on('click', function () {
  let input = $('#container-jumlah-turis-balita').find('input[name="jumlah-turis-balita"]')
  value = parseInt(input.val())
  value++
  input.val(value)
  $('#view-value-jumlah-turis-balita').html(value)
})

// Bottombar ppob
$('#open-bottombar-ppob').on('click',function(e){
  $('#bottombar-ppob').removeClass('translate-y-full')
})
$('#close-bottombar-ppob').on('click',function(e){
  $('#bottombar-ppob').addClass('translate-y-full')
})



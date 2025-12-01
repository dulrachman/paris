<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full pt-[120px] flex justify-center font-dmsans mb-5 overflow-hidden">
        <div class="w-[80%] pt-[30px]">
            <h1 class="text-5xl font-bold bg-clip-text bg-gradient-to-r from-blue-500 to-sky-500 text-transparent">
                {{ $tour->destination_name }}</h1>
            <h2 class="text-sm"></h2>
            <div class="flex lg:flex-row flex-col gap-3 lg:gap-0 lg:items-center justify-between text-sm my-2 ">
                <div class="w-full lg:w-[50%] items-center justify-start flex gap-5 ">
                    <div class=" flex justify-center  items-center gap-1 text-sm text-gray-500">
                        <img src="{{ asset('img/star.png') }}" alt="" class="w-[20px]">
                        <span>4.7</span>
                    </div>
                    <span class="text-gray-500">{{ $tour->city }}</span>
                   
                </div>

                <div class="lg:w-[50%] text-[10px] flex lg:justify-end gap-3 flex-wrap">
                    <span
                        class="py-1 px-5 rounded-xs bg-green-100 text-green-500">{{ $tour->category->category_name }}</span>
                </div>
            </div>

            <div class=" my-5 w-full flex lg:flex-row flex-col gap-5 overflow-hidden ">
                <div class="{{ $tour->images != null ? 'lg:w-1/2' : 'w-full h-[300px]' }}">
                    <a href="{{ asset('storage/' . $tour->destination_img) }}" data-fancybox>
                        <img src="{{ asset('storage/' . $tour->destination_img) }}" alt=""
                            class="w-full h-full object-cover">
                    </a>

                </div>

                @if ($tour->images != null)
                    <div
                        class="{{ $tour->images != null ? 'lg:w-1/2 ' : 'w-0 h-0' }} grid  {{ count($tour->images->image) == 1 ? '' : 'grid-cols-2' }} gap-5 ">
                        @php $total = 0; @endphp

                        @foreach ($tour->images->image as $img)
                            @if ($total == 4)
                                @break
                            @endif

                            <a href="{{ asset('storage/' . $img) }}" data-fancybox="gallery-destinasi">
                                <img src="{{ asset('storage/' . $img) }}" alt=""
                                    class="{{ count($tour->images->image) < 3 ? 'lg:w-full lg:h-full' : 'lg:h-[300px] lg:w-[300px] md:w-full md:h-[300px] sm:w-full sm:h-[300px]' }} h-[150px] w-full object-cover">
                            </a>

                            @php $total++; @endphp
                        @endforeach

                    </div>
                @endif
            </div>
            <div class="flex lg:flex-row flex-col gap-5 mb-10">
                <div class="lg:w-[70%]">
                    <div class=" flex gap-5 mb-5 text-[10px] lg:text-sm">
                        <span id="deskripsi-destinasi" data-tour-id="{{ $tour->id }}"
                            class="navigasi-detail-destinasi  ease-out cursor-pointer  text-sky-500 border-b-2 border-sky-500 pb-2 ">Deskripsi</span>
                        <span id="susunan-acara-destinasi"
                            class="navigasi-detail-destinasi  ease-out cursor-pointer  text-gray-500"
                            data-tour-id="{{ $tour->id }}">Susunan
                            Acara</span>
                        <span id="includes-destinasi"
                            class="navigasi-detail-destinasi  ease-out cursor-pointer  text-gray-500"
                            data-tour-id="{{ $tour->id }}">Termasuk</span>
                        <span id="galeri-destinasi"
                            class="navigasi-detail-destinasi  ease-out cursor-pointer  text-gray-500"
                            data-tour-id="{{ $tour->id }}">Galery
                            Destinasi</span>
                    </div>
                    <div class="w-full text-sm text-gray-500" id="content-detail-destinasi">
                        {!! $tour->desc !!}
                    </div>
                </div>
                <div class="lg:w-[30%]">
                    <form action="/travel/buat-reservasi-tour-view" method="POST" class="w-full">
                        @csrf
                        <div class="w-full  text-sm lg:pl-10">
                            <div class="mb-5 w-full overflow-hidden h-[300px]">
                                {!! $tour->embed_gmap !!}
                            </div>

                            <div class="mb-5">
                                <input type="datetime-local" class="py-2 px-5 bg-sky-500 text-white w-full rounded-xs"
                                    name="tanggal-jam-reservasi" required>
                            </div>
                            <div class="mb-5">
                                <div class="w-full flex justify-start">
                                    <div class="flex w-full justify-between  items-center">
                                        <span id="tombol-kurang-jumlah-turis-dewasa"
                                            class="cursor-pointer py-2 px-5 bg-sky-500 hover:bg-sky-700 rounded-md text-white">-</span>
                                        <span id="container-jumlah-turis-dewasa">
                                            <input type="hidden" name="jumlah-turis-dewasa" value="0">
                                            <span><span id="view-value-jumlah-turis-dewasa">0</span> Dewasa</span>
                                        </span>
                                        <span id="tombol-tambah-jumlah-turis-dewasa"
                                            class="cursor-pointer py-2 px-5 bg-sky-500 hover:bg-sky-700 rounded-md text-white">+</span>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-5">
                                <div class="w-full flex justify-start">
                                    <div class="flex w-full justify-between  items-center">
                                        <span id="tombol-kurang-jumlah-turis-anak"
                                            class="cursor-pointer py-2 px-5 bg-sky-500 hover:bg-sky-700 rounded-md text-white">-</span>
                                        <span id="container-jumlah-turis-anak">
                                            <input type="hidden" name="jumlah-turis-anak" value="0">
                                            <span><span id="view-value-jumlah-turis-anak">0</span> Anak</span>
                                        </span>
                                        <span id="tombol-tambah-jumlah-turis-anak"
                                            class="cursor-pointer py-2 px-5 bg-sky-500 hover:bg-sky-700 rounded-md text-white">+</span>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-5">
                                <div class="w-full flex justify-start ">
                                    <div class="flex w-full justify-between  items-center">
                                        <span id="tombol-kurang-jumlah-turis-balita"
                                            class="cursor-pointer py-2 px-5 bg-sky-500 hover:bg-sky-700 rounded-md text-white">-</span>
                                        <span id="container-jumlah-turis-balita">
                                            <input type="hidden" name="jumlah-turis-balita" value="0">
                                            <span><span id="view-value-jumlah-turis-balita">0</span> Balita</span>
                                        </span>
                                        <span id="tombol-tambah-jumlah-turis-balita"
                                            class="cursor-pointer py-2 px-5 bg-sky-500 hover:bg-sky-700 rounded-md text-white">+</span>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="id-destinasi" value="{{ $tour->id }}">
                            <div class="flex  gap-5">
                                <button type="submit"
                                    class="cursor-pointer flex  items-center gap-2 py-2 px-3 bg-sky-500 hover:bg-sky-700 text-white rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-baggage-claim-icon lucide-baggage-claim">
                                        <path d="M22 18H6a2 2 0 0 1-2-2V7a2 2 0 0 0-2-2" />
                                        <path d="M17 14V4a2 2 0 0 0-2-2h-1a2 2 0 0 0-2 2v10" />
                                        <rect width="13" height="8" x="8" y="6" rx="1" />
                                        <circle cx="18" cy="20" r="2" />
                                        <circle cx="9" cy="20" r="2" />
                                    </svg>

                                    <span>{{ 'Rp.' . number_format($tour->price_adult, 0, '', '.') . ',-' }} / Person</span>
                                </button>
                                <span
                                    class="flex  items-center gap-2 py-2 px-3 bg-sky-500 hover:bg-sky-700 text-white rounded-lg">
                                    <img src="{{ asset('img/star.png') }}" alt="" class="w-[20px]">
                                    <span>5</span>
                                </span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-client-layout>

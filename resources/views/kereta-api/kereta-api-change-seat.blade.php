<x-client-layout>
    <x-slot:title>
        {{ $title }}
    </x-slot:title>
    <div class="w-full  pt-[150px] pb-10  justify-center bg-gray-100  flex font-dmsans">
        <div class="lg:w-[80%] w-full flex lg:flex-row flex-col gap-10">
            <div class="w-full lg:w-[50%] flex flex-col items-start justify-center ">
                <div id="myCarousel" class="f-carousel  flex justify-center items-center w-full relative ">
                    <div data-carousel-go-prev
                        class="bg-white flex items-center justify-center p-2 rounded-full absolute top-[50%] left-0  cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 16 16">
                            <path fill="currentColor" fill-rule="evenodd"
                                d="m5.293 8l3.854 3.854l.707-.707L6.707 8l3.147-3.146l-.707-.708z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div data-carousel-go-next
                        class="bg-white flex items-center justify-center p-2 rounded-full absolute top-[50%] right-0  cursor-pointer ">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 16 16">
                            <path fill="currentColor" fill-rule="evenodd"
                                d="m10.207 8l-3.854 3.854l-.707-.707L8.793 8L5.646 4.854l.707-.708z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    @foreach ($seatmap as $traindata)
                        <div class="f-carousel__slide seat-map flex flex-col rounded-md  ">

                            <div class="py-2 px-5  flex  gap-5 rounded-md">
                                <div
                                    class="w-[50px] h-[50px] text-sm text-sky-500 flex items-center justify-center rounded-md">
                                    A
                                </div>
                                <div
                                    class="w-[50px] h-[50px] text-sm text-sky-500 flex items-center justify-center rounded-md">
                                    B
                                </div>
                                <div
                                    class="w-[50px] h-[50px] text-sm text-sky-500 flex items-center justify-center rounded-md">
                                    C
                                </div>
                                <div
                                    class="w-[50px] h-[50px] text-sm text-sky-500 flex items-center justify-center rounded-md">
                                    D
                                </div>
                            </div>
                            <div class="w-full">
                                @foreach ($traindata['layout'] as $row => $seats)
                                    <div class="py-2 px-5  flex  gap-5 rounded-md ">
                                        @foreach ($seats as $col => $seat)
                                            @if ($seat == null)
                                                <div
                                                    class="w-[50px] h-[50px]  flex items-center justify-center rounded-md">

                                                </div>
                                                @continue
                                            @endif
                                            @if ($seat['isFilled'] == 1)
                                                <div data-user-id="0" data-filled="true"
                                                    data-seat-row={{ $row }} data-seat-col={{ $col }}
                                                    data-seat-wagon-code={{ $traindata['wagonCode'] }}
                                                    data-seat-wagon-number={{ $traindata['wagonNumber'] }}
                                                    class=" passenger-seat transition-all duration-300 ease-out w-[50px] h-[50px] bg-gray-300 flex items-center justify-center rounded-md">
                                                    <span class="text-white">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]"
                                                            viewBox="0 0 24 24">
                                                            <g fill="currentColor" fill-rule="evenodd"
                                                                clip-rule="evenodd">
                                                                <path
                                                                    d="M5.47 5.47a.75.75 0 0 1 1.06 0l12 12a.75.75 0 1 1-1.06 1.06l-12-12a.75.75 0 0 1 0-1.06" />
                                                                <path
                                                                    d="M18.53 5.47a.75.75 0 0 1 0 1.06l-12 12a.75.75 0 0 1-1.06-1.06l12-12a.75.75 0 0 1 1.06 0" />
                                                            </g>
                                                        </svg>
                                                    </span>
                                                </div>
                                            @elseif ($seat['isFilled'] == 0)
                                                <div data-user-id="{{ $data['paxes'][0]['idnumber'] }}"
                                                    data-filled="false" data-seat-row={{ $row }}
                                                    data-seat-col={{ $col }}
                                                    data-seat-wagon-code={{ $traindata['wagonCode'] }}
                                                    data-seat-wagon-number={{ $traindata['wagonNumber'] }}
                                                    class="passenger-seat transition-all duration-300 ease-out w-[50px] h-[50px] bg-sky-300 flex items-center justify-center rounded-md">
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                @endforeach



                            </div>
                            <div
                                class="pt-2 pb-5 border-b border-gray-500 border-dashed px-5 text-sm flex gap-2 items-end">
                                <span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24">
                                        <path fill="currentColor"
                                            d="M18 10H6V5h12m-6 12a2 2 0 0 1-2-2c0-1.11.89-2 2-2a2 2 0 0 1 2 2a2 2 0 0 1-2 2m-8-1.5A3.5 3.5 0 0 0 7.5 19L6 20.5v.5h12v-.5L16.5 19a3.5 3.5 0 0 0 3.5-3.5V5c0-3.5-3.58-4-8-4s-8 .5-8 4z" />
                                    </svg>
                                </span>
                                <span class="text-md font-bold">{{ $traindata['wagonCode'] }}</span>
                                <span class="text-[10px] text-gray-500">{{ $traindata['wagonNumber'] }}</span>
                            </div>
                        </div>
                    @endforeach


                </div>
                <div class="my-2 flex justify-center gap-2 w-full overflow-x-scroll">
                    @foreach ($data['paxes'] as $passenger)
                        <div data-user-id="{{ $passenger['idnumber'] }}"
                            class="user-chooser flex items-center gap-2 bg-white text-sky-500  group hover:bg-sky-500  px-5 py-2  text-[10px] hover:cursor-pointer">
                            <div class=" group-hover:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-[50px]" viewBox="0 0 64 64">
                                    <path fill="currentColor"
                                        d="M54.125 30.929c.63-.364.985-1.052.845-1.846l-.387-2.213c-.162-.915-.931-1.693-1.854-1.99l-1.22-13.536c-.199-2.209-1.997-4.017-3.994-4.017h-1.854V5.714C45.661 3.671 44.032 2 42.04 2H22.116c-1.994 0-3.625 1.671-3.625 3.714v1.613h-1.852c-1.998 0-3.796 1.808-3.994 4.017l-1.214 13.492c-.994.255-1.839 1.067-2.011 2.034l-.391 2.213c-.148.857.274 1.596 1 1.93v6.178c-.718 1.121-1.016 2.638-.717 4.306l.427 2.406c.499 2.792 2.511 5.169 4.819 5.952v4.727h-.01c-.939 0-1.87.651-2.164 1.512l-1.309 3.815c-.175.517-.102 1.047.203 1.454c.306.405.8.637 1.358.637h11.472c.561 0 1.055-.233 1.359-.641c.303-.407.376-.938.199-1.455l-1.309-3.813c-.297-.861-1.227-1.511-2.162-1.511h-.01v-4.452h19.782v4.452h-.01c-.934 0-1.863.649-2.163 1.512l-1.308 3.812c-.176.517-.104 1.047.199 1.455c.306.408.802.641 1.363.641h11.47c.56 0 1.055-.233 1.358-.641s.377-.938.199-1.455l-1.307-3.813c-.297-.861-1.228-1.511-2.163-1.511h-.011v-4.727c2.307-.783 4.32-3.16 4.818-5.952l.431-2.406c.298-1.668-.001-3.185-.719-4.307v-6.259zm-5.72.278h3.813v4.363a4.1 4.1 0 0 0-1.569-.303h-2.243zm-36.468 0h3.813v4.061h-2.245a4.1 4.1 0 0 0-1.569.303zm29.884-19.919c-.005.067.002.132-.007.2l-1.698 13.475c-.246 1.95-1.783 3.599-3.355 3.599h-9.366c-1.574 0-3.111-1.648-3.355-3.599l-1.701-13.475c-.008-.068-.001-.133-.007-.2zm-27.276.215c.111-1.24 1.09-2.329 2.094-2.329h2.222a3.7 3.7 0 0 0 1.545 1.652c-.007.291.001.586.039.886l1.701 13.475c.361 2.879 2.715 5.221 5.248 5.221h9.366c2.53 0 4.885-2.342 5.248-5.221l1.698-13.475c.038-.299.046-.594.04-.886a3.7 3.7 0 0 0 1.544-1.652h2.224c1.004 0 1.982 1.089 2.094 2.33l1.193 13.241H48.53c-1.247 0-2.437.957-2.643 2.125l-.392 2.213c-.15.857.273 1.596 1.001 1.931v4.254H17.657v-4.339c.629-.364.985-1.052.846-1.846l-.387-2.213c-.208-1.168-1.396-2.125-2.645-2.125h-2.117zm5.735 43.078h-3.813v-4.452h3.813zm23.594 0v-4.452h3.814v4.452z" />
                                </svg>
                            </div>
                            <div class="group-hover:text-white">
                                <h1 class="text-md font-bold">{{ $passenger['name'] }}</h1>
                                <p class="">{{ $passenger['wagonCode'] }}</p>
                                <p class="">{{ $passenger['wagonNumber'] }}</p>
                                <p class="">{{ $passenger['row'].$passenger['column']}}</p>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
            <div class="w-[full] lg:w-[50%] flex justify-center">

                <div  class="lg:w-full w-[90%]">
                    <div class="w-full mb-2">
                        <h1 class="text-lg font-bold">Ubah Kursi</h1>
                        <p class="text-sm text-gray-500">Silahkan lakukan perubahan kursi penumpang kereta</p>
                    </div>
                    <div class="bg-white flex gap-5 p-5 mb-2 justify-between lg:text-sm text-[10px] overflow-x-scroll ">
                        <div class=" flex gap-2 items-center">
                            <div class="h-3 w-10 bg-sky-300 rounded-full block"></div>
                            <span class="whitespace-nowrap">Kursi Tersedia</span>
                        </div>
                        <div class=" flex gap-2 items-center">
                            <div class="h-3 w-10 bg-gray-300 rounded-full block"></div>
                            <span class="whitespace-nowrap">Kursi Sudah Ditempati</span>
                        </div>
                        <div class=" flex gap-2 items-center">
                            <div class="h-3 w-10 border-2 border-sky-500  rounded-full block"></div>
                            <span class="whitespace-nowrap">Kursi Terpilih</span>
                        </div>
                    </div>
                    <div class="w-full">
                        @foreach ($data['paxes'] as $passenger)
                            <div class="w-full mb-2 flex gap-2 bg-white py-2  ">
                                <div
                                    class="flex text-lg w-[40%] lg:w-[50%] items-center gap-2 border-r border-dashed border-gray-300  lg:px-5 px-3 py-2  text-[10px]">
                                    <div class="text-sky-500 ">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[25px] lg:w-[50px]"
                                            viewBox="0 0 64 64">
                                            <path fill="currentColor"
                                                d="M54.125 30.929c.63-.364.985-1.052.845-1.846l-.387-2.213c-.162-.915-.931-1.693-1.854-1.99l-1.22-13.536c-.199-2.209-1.997-4.017-3.994-4.017h-1.854V5.714C45.661 3.671 44.032 2 42.04 2H22.116c-1.994 0-3.625 1.671-3.625 3.714v1.613h-1.852c-1.998 0-3.796 1.808-3.994 4.017l-1.214 13.492c-.994.255-1.839 1.067-2.011 2.034l-.391 2.213c-.148.857.274 1.596 1 1.93v6.178c-.718 1.121-1.016 2.638-.717 4.306l.427 2.406c.499 2.792 2.511 5.169 4.819 5.952v4.727h-.01c-.939 0-1.87.651-2.164 1.512l-1.309 3.815c-.175.517-.102 1.047.203 1.454c.306.405.8.637 1.358.637h11.472c.561 0 1.055-.233 1.359-.641c.303-.407.376-.938.199-1.455l-1.309-3.813c-.297-.861-1.227-1.511-2.162-1.511h-.01v-4.452h19.782v4.452h-.01c-.934 0-1.863.649-2.163 1.512l-1.308 3.812c-.176.517-.104 1.047.199 1.455c.306.408.802.641 1.363.641h11.47c.56 0 1.055-.233 1.358-.641s.377-.938.199-1.455l-1.307-3.813c-.297-.861-1.228-1.511-2.163-1.511h-.011v-4.727c2.307-.783 4.32-3.16 4.818-5.952l.431-2.406c.298-1.668-.001-3.185-.719-4.307v-6.259zm-5.72.278h3.813v4.363a4.1 4.1 0 0 0-1.569-.303h-2.243zm-36.468 0h3.813v4.061h-2.245a4.1 4.1 0 0 0-1.569.303zm29.884-19.919c-.005.067.002.132-.007.2l-1.698 13.475c-.246 1.95-1.783 3.599-3.355 3.599h-9.366c-1.574 0-3.111-1.648-3.355-3.599l-1.701-13.475c-.008-.068-.001-.133-.007-.2zm-27.276.215c.111-1.24 1.09-2.329 2.094-2.329h2.222a3.7 3.7 0 0 0 1.545 1.652c-.007.291.001.586.039.886l1.701 13.475c.361 2.879 2.715 5.221 5.248 5.221h9.366c2.53 0 4.885-2.342 5.248-5.221l1.698-13.475c.038-.299.046-.594.04-.886a3.7 3.7 0 0 0 1.544-1.652h2.224c1.004 0 1.982 1.089 2.094 2.33l1.193 13.241H48.53c-1.247 0-2.437.957-2.643 2.125l-.392 2.213c-.15.857.273 1.596 1.001 1.931v4.254H17.657v-4.339c.629-.364.985-1.052.846-1.846l-.387-2.213c-.208-1.168-1.396-2.125-2.645-2.125h-2.117zm5.735 43.078h-3.813v-4.452h3.813zm23.594 0v-4.452h3.814v4.452z" />
                                        </svg>
                                    </div>
                                    <div class="">
                                        <h1 id="chair-owner-name-content-{{ $passenger['idnumber'] }}"
                                            class=" text-sm whitespace-nowrap lg:text-lg font-bold ">
                                            {{ $passenger['name'] }}</h1>
                                    </div>
                                </div>
                                  
                                <form  action="/kereta-api/change-user-seat" method="GET"  class="flex flex-col  w-[60%] lg:w-[50%]  p-2 justify-center">
                                    <div class="flex text-[12px] justify-center gap-5">
                                        <span
                                            class="">{{ \Carbon\Carbon::parse($data['departdate'])->locale('id')->isoFormat('LL') }}</span>
                                        <span class="">{{ $data['departtime'] }}</span>
                                        <span class="">{{ $data['arrivaltime'] }}</span>
                                    </div>
                                    <div class="flex justify-center gap-5 font-bold">
                                        <span id="wagon-code-chair-content-{{ $passenger['idnumber'] }}"
                                            class="">{{ $passenger['wagonCode'] }}</span>
                                        <span id="wagon-number-chair-content-{{ $passenger['idnumber'] }}"
                                            class="">{{ $passenger['wagonNumber'] }}</span>
                                        <span id="chair-number-content-{{ $passenger['idnumber'] }}"
                                            class="">{{ $passenger['row'] . $passenger['column'] }}</span>
                                    </div>

                                    <input id="{{ 'bookingcode-input-hidden-'.$data['bookingcode']}}" type="hidden" name="bookingcode" value="{{ $data['bookingcode'] }}">
                                    <input id="{{ 'wagonCode-input-hidden-'.$passenger['idnumber']}}" type="hidden" name="wagonCode" value="{{ $passenger['wagonCode'] }}">
                                    <input id="{{ 'wagonNumber-input-hidden-'.$passenger['idnumber']}}" type="hidden" name="wagonNumber" value="{{ $passenger['wagonNumber'] }}">
                                    <input id="{{ 'chairnumber-input-hidden-'.$passenger['idnumber']}}" type="hidden" name="seats" value="{{ $passenger['row'] . $passenger['column'] }}">
                                    <button class="bg-sky-500 hover:bg-sky-700 text-white py-2 px-5 rounded-md text-sm my-2 cursor-pointer">Ubah Kursi</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                   
                </div>
            </div>
        </div>

    </div>
</x-client-layout>

<script>
    const container = document.getElementById("myCarousel");
    const options = {
        infinite: false,
        transition: "slide"
    };

    Carousel(container, options).init();
</script>

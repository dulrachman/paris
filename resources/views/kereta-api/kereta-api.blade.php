<x-kereta-api-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    @if (count($alltour) > 0)
        {{-- destinasi --}}
        <div class=" font-dmsans pt-[170px] lg:pt-[60px]   pb-10 bg-gray-200 ">
            <div class="p-10">
                <h1 class="text-4xl font-bold mb-10 text-center">Destinasi TiketQ</h1>
                <div
                    class="overflow-hidden flex {{ count($alltour) > 5 ? 'justify-between' : 'justify-center' }} flex-wrap gap-5 ">



                    @foreach ($alltour as $at)
                        <a href="/travel/detail-destinasi/{{ $at->id }}" class="w-full lg:w-[15%]">
                            <div class="home-destinasi w-full  overflow-hidden rounded-md " data-aos="fade-up"
                                data-aos-anchor-placement="top-bottom">
                                <img src="{{ asset('storage/' . $at->destination_img) }}" alt=""
                                    class="lg:w-[224px] lg:h-[228px] object-cover">
                                <div class="py-5 px-1">
                                    <div class="flex gap-1 justify-between pb-2 border-b border-gray-200">
                                        <div class="">
                                            <h1 class="text-md">{{ Str::limit($at->destination_name, 30) }}</h1>
                                            <h1 class="text-sm text-gray-500 font-light">
                                                {{ Str::limit($at->city, 30) }}</h1>
                                        </div>
                                        @if ($at->discount != null)
                                            <div
                                                class="border rounded-md  border-green-500 flex justify-center items-center p-2 text-sm  text-green-500 font-bold">
                                                {{ $at->discount }}%
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex justify-between pt-2">
                                        <h1 class="text-sm text-gray-500">
                                            {{ 'Rp.' . number_format($at->price_adult, 0, '', '.') . ',-' }}</h1>
                                        <div class="flex justify-center items-center gap-1 text-sm text-gray-500">
                                            <img src="{{ asset('img/star.png') }}" alt="" class="w-[20px]">
                                            <span>{{ $at->ratings }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
                @if (count($alltour) > 10)
                    <div class="w-full text-center">
                        <a href="" class="py-2 px-5 bg-sky-500 text-white rounded-md">Lihat
                            Selengkapnya</a>
                    </div>
                @endif
            </div>
        </div>
    @endif
</x-kereta-api-layout>

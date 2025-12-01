<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full flex justify-center pt-[150px] pb-[50px]">
        <div class="w-[80%]">
            @if (count($data) > 0)
                {{-- destinasi --}}
                <div class=" font-dmsans">
                    <div class="">
                        <div class="mb-10">
                            <h1 class="text-4xl font-bold text-sky-500 " data-aos="fade-right">Destinasi TiketQ</h1>
                            <p class=" text-sm"  data-aos="fade-right"  data-aos-delay="100">Jelajahi dunia baru bersama tiketq</p>
                        </div>

                        <div
                            class="overflow-hidden flex justify-between flex-wrap gap-5 ">
                            @foreach ($data as $at)
                                <a href="/travel/detail-destinasi/{{ $at->id }}" class="w-full lg:w-[17%]">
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
                                                    {{ 'Rp.' . number_format($at->price_adult, 0, '', '.') . ',-' }}
                                                </h1>
                                                <div
                                                    class="flex justify-center items-center gap-1 text-sm text-gray-500">
                                                    <img src="{{ asset('img/star.png') }}" alt=""
                                                        class="w-[20px]">
                                                    <span>{{ $at->ratings }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                    </div>
                </div>
            @endif
        </div>
    </div>
</x-client-layout>

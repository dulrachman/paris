<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full flex justify-center py-[130px] font-dmsans">
        <div class="w-[80%] h-[600px] flex flex-col justify-center items-center">
          <img src="{{ asset('img/illustration/maintenance.svg') }}" alt="" class="w-[500px]">
          <h1 class="text-lg text-gray-500 mt-5">Apps Under Maintenance</h1>
        </div>
    </div>
</x-client-layout>

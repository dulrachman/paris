<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full h-screen flex justify-center font-dmsans pt-[70px]">
        <div class="lg:w-[80%] w-full flex justify-center items-center">
            <div class="lg:w-[70%] w-full p-5 overflow-hidden">
                <h1
                    class="lg:text-4xl text-2xl font-bold mb-3 bg-gradient-to-r from-sky-300 to-sky-500 bg-clip-text text-transparent">
                    Layanan Perusahaan Gas Negara</h1>
                <div class="w-full h-[200px] overflow-hidden">
                    <img src="{{ asset('img/ppob/ppob.png') }}" alt="" class="w-full object-cover ">
                </div>
                <form action="/ppob/pgn/inquiry-request" method="POST" class="w-full py-5">
                    @csrf
                    <div class="w-full mb-5">
                        <div class="">
                            <h1 class="text-md text-gray-500 mb-2">ID Pelanggan</h1>
                            <input type="text" name="idPel"
                                class="py-1 px-5 focus:outline-none border border-gray-300 text-sm w-full rounded-full"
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

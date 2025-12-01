<x-client-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="w-full  relative h-screen font-dmsans">
        <div class="absolute z-[-1] w-full h-full ">
            <img src="{{ asset('img/ppob/ppob.png') }}" alt="" class="w-full h-full object-cover ">
        </div>
        <div class="lg:p-0 h-full flex flex-col items-center pt-[120px] backdrop-blur-sm bg-black/20 relative">

            <div class="text-center px-5 b pt-5  lg:mb-0 w-full h-full flex flex-col justify-center items-center">
                <h1 data-aos="fade-up" class="text-5xl mb-2 lg:text-6xl font-bold text-white text-shadow-lg   capitalize">
                    Nikmati Kemudahan membayar tagihan</h1>
                <h2 data-aos="fade-up" data-aos-delay="200" class="text-sm mb-5 lg:text-lg text-white text-shadow-lg   ">
                    Nikmati
                    kemudahan membayar listrik, air, pulsa, internet, dan tagihan lainnya secara online hanya dalam satu
                    platform, cepat dan aman.</h2>
                <button id="open-bottombar-ppob" data-aos="fade-up" data-aos-delay="300"
                    class="cursor-pointer hover:bg-sky-700 transition ease-out duration-300 py-2 px-5 bg-sky-500 text-white rounded-full">Buka
                    Menu</button>
            </div>
        </div>
    </div>

</x-client-layout>

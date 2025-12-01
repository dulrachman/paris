<x-auth-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="flex   font-dmsans overflow-x-hidden">
        <div class="lg:w-[50%]  lg:block hidden overflow-hidden relative ">
            <a href="/"
                class="absolute left-5 top-5 p-5 rounded-full bg-white border border-gray-500 cursor-pointer hover:bg-sky-500 hover:text-white hover:border-white">

                <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] " viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-house-icon lucide-house">
                    <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8" />
                    <path
                        d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                </svg>

            </a>
            <img src="{{ asset('img/destinasi/labuan-bajo.jpg') }}" alt=""
                class="w-full h-full object-cover object-[10%_center]">
        </div>
        <div class="lg:w-[50%] w-full  h-full relative p-5 flex justify-center items-center">

            <div class=" lg:w-[70%] lg:p-10 p-5">
                <div class="my-5 font-poppins">
                    <a href="/" class="w-full flex justify-center mb-10">
                        <img src="{{ asset('img/tiketq.png') }}" alt="" class="w-[200px]">
                    </a>
                    <h1 class=" font-bold text-lg font-poppins">Selamat Datang Di TiketQ</h1>
                    <h2 class="text-gray-600 text-[12px]">Silahkan isi form dibawah ini untuk melakukan pendaftaran
                    </h2>
                </div>

                <div class="">
                    <form action="/register" method="POST" class="flex flex-col gap-3" id="form-register">
                        @csrf

                        <div class="w-full  text-[12px] ">
                            <h1 class="mb-2">Nama </h1>
                            <input type="text" name="name" required
                                class="py-2 px-5 focus:outline-none border border-gray-500 rounded-full w-full"
                                placeholder="Masukkan nama anda">
                            @error('name')
                                <div class="py-2">
                                    <p class="text-red-500 ">{{ $message }}</p>
                                </div>
                            @enderror
                        </div>
                        <div class="w-full  text-[12px] ">
                            <h1 class="mb-2">Email</h1>
                            <input type="email" name="email" required
                                class="py-2 px-5 focus:outline-none border border-gray-500 rounded-full w-full"
                                placeholder="Masukkan email anda">
                            @error('email')
                                <div class="py-2">
                                    <p class="text-red-500 ">{{ $message }}</p>
                                </div>
                            @enderror
                        </div>
                        <div class="w-full  text-[12px] ">
                            <h1 class="mb-2">Nomor Handphone</h1>
                            <input type="tel" id="no-hp-register" name="nohp" required
                                class="py-2 px-5 focus:outline-none border border-gray-500 rounded-full w-full"
                                placeholder="Masukkan handphone anda anda">
                            @error('nohp')
                                <div class="py-2">
                                    <p class="text-red-500 ">{{ $message }}</p>
                                </div>
                            @enderror
                        </div>
                        <div class="w-full  text-[12px] ">
                            <h1 class="mb-2">Tanggal lahir</h1>
                            <input type="date" required name="tanggal_lahir"
                                class="py-2 px-5 focus:outline-none border border-gray-500 rounded-full w-full">
                            @error('tanggal_lahir')
                                <div class="py-2">
                                    <p class="text-red-500 ">{{ $message }}</p>
                                </div>
                            @enderror
                        </div>
                        <div class="w-full  text-[12px] ">
                            <h1 class="mb-2">Password</h1>
                            <input type="password" required name="password1"
                                class="py-2 px-5 focus:outline-none border border-gray-500 rounded-full w-full"
                                placeholder="Masukkan password anda">
                            @error('password1')
                                <div class="py-2">
                                    <p class="text-red-500 ">{{ $message }}</p>
                                </div>
                            @enderror
                        </div>
                        <div class="w-full  text-[12px] ">
                            <h1 class="mb-2">Ketik ulang password</h1>
                            <input type="password" required name="password2"
                                class="py-2 px-5 focus:outline-none border border-gray-500 rounded-full w-full"
                                placeholder="Ketik ulang password anda">
                            @error('password2')
                                <div class="py-2">
                                    <p class="text-red-500 ">{{ $message }}</p>
                                </div>
                            @enderror
                        </div>

                        <div class="w-full  text-[12px] ">
                            <button type="submit"
                                class="py-2 px-5 bg-sky-500 text-white rounded-full w-full cursor-pointer hover:bg-sky-600 transition ease-linear duration-200">
                                Daftar
                            </button>
                        </div>
                    </form>
                    <div class="text-center text-[12px] mt-3">
                        <p class="text-gray-500">Sudah memiliki akun? klik <a href="/login"
                                class="text-sky-500">disini</a> untuk melakukan login</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-client-footer />
</x-auth-layout>
<script>
    const inputNoHp = document.querySelector("#no-hp-register");

    const iti = window.intlTelInput(inputNoHp, {
        initialCountry: "id", // default Indonesia
        separateDialCode: true,
        nationalMode: false,
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/utils.js",
    });


    $('#form-register').on('submit', function(e) {
        inputNoHp.value = iti.getNumber();
    });
</script>

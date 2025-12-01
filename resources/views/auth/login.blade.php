<x-auth-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="flex h-screen font-dmsans overflow-x-hidden">
        <div class="lg:w-[50%] lg:block hidden h-full overflow-hidden relative">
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
            <img src="{{ asset('img/destinasi/kebun-binatang.jpg') }}" alt=""
                class="w-full h-full object-cover object-center">
        </div>
        <div class="lg:w-[50%] w-full  h-full relative p-5 flex justify-center items-center">
            <div class=" lg:w-[70%] lg:p-10 p-5">
                <div class="my-5 font-poppins">
                    <a href="/" class="w-full flex justify-center mb-10">
                        <img src="{{ asset('img/tiketq.png') }}" alt="" class="w-[200px]">
                    </a>
                    <h1 class=" font-bold text-lg font-poppins">Selamat Datang Di TiketQ</h1>
                    <h2 class="text-gray-600 text-[12px]">Silahkan masukkan username dan password untuk melakukan login
                    </h2>
                </div>
                <div class="mb-5 text-[12px] font-poppins hover:-translate-y-[5%] transition ease-linear duration-200">
                    <a href="/auth/google"
                        class="flex justify-center items-center gap-2 py-2 px-5 rounded-3xl border border-gray-500 cursor-pointer">
                        <img src="{{ asset('img/logo/google.svg') }}" alt="" class="w-[20px]">
                        <span>lanjutkan dengan google</span>
                    </a>
                </div>
                <div class="flex items-center my-6">
                    <div class="flex-grow border-t border-gray-200"></div>
                    <span class="mx-3 text-sm text-gray-400">or</span>
                    <div class="flex-grow border-t border-gray-200"></div>
                </div>
                <div class="w-full">
                    <form action="/login" method="POST" class="flex flex-col gap-3">
                        @csrf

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
                            <h1 class="mb-2">Password</h1>
                            <input type="password" name="password" required
                                class="py-2 px-5 focus:outline-none border border-gray-500 rounded-full w-full"
                                placeholder="Masukkan password anda">
                            @error('password')
                                <div class="py-2">
                                    <p class="text-red-500 ">{{ $message }}</p>
                                </div>
                            @enderror
                        </div>
                        <div class="w-full  text-[12px] py-2 text-end">
                            <a href="" class="underline ">Lupa Password </a>
                        </div>
                        <div class="w-full  text-[12px] ">
                            <button
                                class="py-2 px-5 bg-sky-500 text-white rounded-full w-full cursor-pointer hover:bg-sky-600 transition ease-linear duration-200">
                                Login
                            </button>
                        </div>
                        <div class="text-center text-[12px]">
                            <p class="text-gray-500">Belum memiliki akun? klik <a href="/register"
                                    class="text-sky-500">disini</a> untuk melakukan pendaftaran</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <x-client-footer />
</x-auth-layout>

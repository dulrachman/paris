<x-customer-info-layout>
   <x-slot:title>{{ $title }}</x-slot:title>
    <div class="bg-white">
        <div class="w-full bg-gradient-to-r from-sky-500 to-blue-500 text-white p-5">
            <h1 class="font-bold lg:text-lg">YOUR PROFILE</h1>
            <h2 class=" text-[12px] lg:text-sm">Silahkan lakukan perubahan jika diperlukan</h2>
        </div>
        <form action="/update-profile" method="post" class=" text-[12px] lg:text-sm p-5">
            @csrf
            <div class="grid grid-cols-2 gap-5">
                <div class="flex flex-col gap-2">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="{{ Auth::user()->name }}"
                        class="border border-gray-300  p-2  rounded focus:outline-none focus:border focus:border-sky-500">
                    @error('name')
                        <div class="py-2">
                            <p class="text-red-500 ">{{ $message }}</p>
                        </div>
                    @enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ Auth::user()->email }}"
                        class="border border-gray-300  p-2  rounded focus:outline-none focus:border focus:border-sky-500">
                    @error('email')
                        <div class="py-2">
                            <p class="text-red-500 ">{{ $message }}</p>
                        </div>
                    @enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="name">Nomor Handphone</label>
                    <input type="text" id="name" name="nohp" value="{{ Auth::user()->nohp }}"
                        class="border border-gray-300  p-2  rounded focus:outline-none focus:border focus:border-sky-500">
                    @error('nohp')
                        <div class="py-2">
                            <p class="text-red-500 ">{{ $message }}</p>
                        </div>
                    @enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="tanggal_lahir">tanggal lahir</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                        value="{{ Auth::user()->tanggal_lahir }}"
                        class="border border-gray-300  p-2  rounded focus:outline-none focus:border focus:border-sky-500">
                    @error('tanggal_lahir')
                        <div class="py-2">
                            <p class="text-red-500 ">{{ $message }}</p>
                        </div>
                    @enderror
                </div>
                <div class="col-span-2 text-end">
                    <button class="py-2 px-5 text-white bg-sky-500 rounded-md cursor-pointer">Ubah</button>
                </div>
            </div>
        </form>
    </div>
</x-customer-info-layout>

<x-customer-info-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="bg-white">
        <div class="w-full bg-gradient-to-r from-sky-500 to-blue-500 text-white p-5">
            <h1 class="lg:text-lg font-bold">RESET PASSWORD</h1>
            <h2 class="lg:text-sm text-[12px]">Silahkan masukkan password baru anda</h2>
        </div>
        <div class="p-5 lg:text-sm text-[12px]">
            <form action="/reset-password" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="password" class="block mb-2">Password Baru</label>
                    <input type="password" name="password" id="password"
                        class="w-full p-2 border rounded focus:outline-none border-gray-300 focus:border-sky-500"
                        required>
                    @error('password')
                        <h1 class="lg:text-sm text-[12px] text-red-500">{{ $message }}</h1>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="password_confirmation" class="block mb-2">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                        class="w-full p-2 border rounded focus:outline-none border-gray-300 focus:border-sky-500"
                        required>
                    @error('password_confirmation')
                        <h1 class="lg:text-sm text-[12px] text-red-500">{{ $message }}</h1>
                    @enderror
                </div>
                <button type="submit" class="bg-sky-500 text-white px-4 py-2 rounded">Reset Password</button>
            </form>

        </div>
    </div>

</x-customer-info-layout>

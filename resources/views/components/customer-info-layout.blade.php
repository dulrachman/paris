<x-client-layout>
    <x-slot:title>
        {{ $title }}
    </x-slot:title>
    <div class="w-full min-h-[700px]  flex justify-center py-[130px] bg-gray-200 font-dmsans">
        <div class="lg:w-[80%] w-full flex items-start gap-5 mb-5">
            <div id="sidebar-profile"
                class="lg:w-[30%] w-full rounded-md transition-all ease-out duration-300 h-screen lg:translate-0 -translate-x-full lg:h-auto md:h-auto sm:h-auto  absolute z-[98] lg:static md:static sm:static  bg-white overflow-hidden">
                <div class="flex gap-5 items-center justify-between p-5 border-b border-gray-300">
                    <div class="flex items-center gap-5">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-user-round-icon lucide-user-round">
                                <circle cx="12" cy="8" r="5" />
                                <path d="M20 21a8 8 0 0 0-16 0" />
                            </svg>
                        </span>
                        <h1 class="capitalize">{{ Auth::user()->name }}</h1>
                    </div>
                    <div id="close-sidebar-profile" class="lg:hidden flex items-center justify-center cursor-pointer">
                        <span class="w-[25px] hover:text-sky-500">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-panel-left-close-icon lucide-panel-left-close">
                                <rect width="18" height="18" x="3" y="3" rx="2" />
                                <path d="M9 3v18" />
                                <path d="m16 15-3-3 3-3" />
                            </svg>
                        </span>
                    </div>
                </div>
                <div class="  rounded-lg shadow-md">
                    <a href="/transaction-history"
                        class=" flex gap-5 w-full p-5 {{ request()->is('transaction-history') ? 'bg-sky-500 text-white' : '' }}  cursor-pointer text-sm">
                        <span class="w-[20px]"><svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]"
                                viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M12 21q-3.45 0-6.012-2.287T3.05 13H5.1q.35 2.6 2.313 4.3T12 19q2.925 0 4.963-2.037T19 12t-2.037-4.962T12 5q-1.725 0-3.225.8T6.25 8H9v2H3V4h2v2.35q1.275-1.6 3.113-2.475T12 3q1.875 0 3.513.713t2.85 1.924t1.925 2.85T21 12t-.712 3.513t-1.925 2.85t-2.85 1.925T12 21m2.8-4.8L11 12.4V7h2v4.6l3.2 3.2z" />
                            </svg></span>
                        <span>Riwayat Transaksi</span>
                    </a>
                    <a href="/profile"
                        class=" flex gap-5 w-full p-5 {{ request()->is('profile') ? 'bg-sky-500 text-white' : '' }}  cursor-pointer text-sm">
                        <span class="w-[20px]"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-user-pen-icon lucide-user-pen">
                                <path d="M11.5 15H7a4 4 0 0 0-4 4v2" />
                                <path
                                    d="M21.378 16.626a1 1 0 0 0-3.004-3.004l-4.01 4.012a2 2 0 0 0-.506.854l-.837 2.87a.5.5 0 0 0 .62.62l2.87-.837a2 2 0 0 0 .854-.506z" />
                                <circle cx="10" cy="7" r="4" />
                            </svg></span>
                        <span>Profile</span>
                    </a>
                    <a href="/reset-password"
                        class=" flex gap-5 w-full p-5 {{ request()->is('reset-password') ? 'bg-sky-500 text-white' : '' }}  cursor-pointer text-sm">
                        <span class="w-[20px]"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-key-round-icon lucide-key-round">
                                <path
                                    d="M2.586 17.414A2 2 0 0 0 2 18.828V21a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h1a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h.172a2 2 0 0 0 1.414-.586l.814-.814a6.5 6.5 0 1 0-4-4z" />
                                <circle cx="16.5" cy="7.5" r=".5" fill="currentColor" />
                            </svg></span>
                        <span>Change Password</span>
                    </a>
                    <form action="/logout" method="POST" class="w-full text-sm">
                        @csrf
                        <button
                            class="w-full flex items-center gap-5 p-5 cursor-pointer hover:bg-gray-600 bg-gray-700 text-white">
                           
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="M5 21q-.825 0-1.412-.587T3 19V5q0-.825.588-1.412T5 3h7v2H5v14h7v2zm11-4l-1.375-1.45l2.55-2.55H9v-2h8.175l-2.55-2.55L16 7l5 5z" />
                            </svg>
                             <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
            <div class="lg:w-[70%] w-full">
                <div class="    mb-5">
                    <div class="p-5 lg:hidden flex gap-5 text-sm items-center">
                        <span id="tombol-trigger-sidebar-profile" class="w-[25px] ">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-panel-right-close-icon lucide-panel-right-close">
                                <rect width="18" height="18" x="3" y="3" rx="2" />
                                <path d="M15 3v18" />
                                <path d="m8 9 3 3-3 3" />
                            </svg>
                        </span>
                    </div>
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</x-client-layout>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        $('.dropdown-button').on('click', function() {
            $(this).toggleClass('border-b border-b-gray-300');

            $(this).siblings('.dropdown-list ').toggleClass('max-h-0 max-h-[200px]');
        });

        $('#tombol-trigger-sidebar-profile').on('click', function() {
            $('#sidebar-profile').toggleClass('-translate-x-full')
        })

        $('#close-sidebar-profile').on('click', function() {
            $('#sidebar-profile').toggleClass('-translate-x-full')
        })

    });
</script>

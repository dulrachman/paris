 <div
     class="notification transition-al ease-out duration-500 w-full h-[110px]   fixed z-[100] flex justify-center items-center px-10  font-dmsans">
     <div class="px-5 py-3 rounded-md flex items-center justify-center bg-sky-500 text-white text-sm gap-3">
         <span>
             <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 class="lucide lucide-bell-icon lucide-bell">
                 <path d="M10.268 21a2 2 0 0 0 3.464 0" />
                 <path
                     d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326" />
             </svg>
         </span>
         <span>{{ $slot }}</span>
         <span class="cursor-pointer">
             <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 class="lucide lucide-x-icon lucide-x">
                 <path d="M18 6 6 18" />
                 <path d="m6 6 12 12" />
             </svg>
         </span>
     </div>
 </div>

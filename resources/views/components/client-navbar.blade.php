  {{-- navbar --}}
  <nav
      class="lg:w-[80%] w-[90%] h-[80px] print:hidden fixed  z-[99] left-1/2 -translate-x-1/2 top-[30px] shadow  bg-white rounded-md flex justify-between font-poppins px-10">
      <div class="flex items-center gap-10  ">
          <a href="/">
              <img src="{{ asset('img/tiketq.png') }}" alt="" class=" w-[100px]">
          </a>
          <div class="lg:flex hidden text-[14px]  gap-10 text-gray-500">
              <a href="/cek-booking">Cek Transaksi</a>
              <a href="/tiket-pesawat">Tiket Pesawat</a>
              <a href="/ppob">PPOB</a>
          </div>
      </div>
      @guest
          <div class="lg:flex hidden lg:gap-5 gap-2 items-center lg:text-[15px] text-sm">
              <a href="/login"
                  class=" transition ease-out duration-500 py-2 px-5 border-2 border-gray-300 text-black rounded-md">Login</a>
              <a href="/register"
                  class=" transition ease-out duration-500 py-2 px-5 bg-sky-500 text-white rounded-md hover:bg-sky-700">Daftar
                  Sekarang</a>
          </div>
      @endguest
      @auth
          <div id="profile-navigation-trigger" class="lg:flex hidden items-center gap-5 cursor-pointer">
              <span
                  class="text-[14px] text-gray-500 py-1 px-5 rounded-full border border-gray-500 hover:bg-sky-500 hover:border-sky-500 hover:text-white">Data Kamu</span>
              <div class=" flex-col  justify-center  relative text-[12px]">
                  <div class="">
                      <img src="{{ asset('img/profile/default-profile.jpeg') }}" alt=""
                          class="w-[40px] h-[40px] rounded-full border border-gray-200 ">
                      <div id="profile-navigation"
                          class="absolute hidden right-0 shadow-lg border-t border-gray-300  mt-5  bg-white w-[200px] z-[98]">
                          <div class="flex gap-5 px-5 py-3 items-center border-b border-gray-300">
                              <img src="{{ asset('img/profile/default-profile.jpeg') }}" alt=""
                                  class="w-[25px] h-[25px] rounded-full border border-gray-200">
                              <div class="">
                                  <h1>{{ Auth::user()->name }}</h1>
                              </div>
                          </div>
                          <a href="/transaction-history"
                              class="flex gap-5 items-center px-5 py-2 hover:bg-gray-100 transition ease-linear duration-200">
                              <span>
                                  <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24">
                                      <path fill="currentColor"
                                          d="M12 21q-3.45 0-6.012-2.287T3.05 13H5.1q.35 2.6 2.313 4.3T12 19q2.925 0 4.963-2.037T19 12t-2.037-4.962T12 5q-1.725 0-3.225.8T6.25 8H9v2H3V4h2v2.35q1.275-1.6 3.113-2.475T12 3q1.875 0 3.513.713t2.85 1.924t1.925 2.85T21 12t-.712 3.513t-1.925 2.85t-2.85 1.925T12 21m2.8-4.8L11 12.4V7h2v4.6l3.2 3.2z" />
                                  </svg>
                              </span>
                              <span>Riwayat Transaksi</span>
                          </a>
                          <a href="/profile"
                              class="flex gap-5 items-center px-5 py-2 hover:bg-gray-100 transition ease-linear duration-200">
                              <span>
                                  <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24"
                                      fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round" class="lucide lucide-user-icon lucide-user">
                                      <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                      <circle cx="12" cy="7" r="4" />
                                  </svg>
                              </span>
                              <span>Profile</span>
                          </a>
                          <div class="">
                              <form action="/logout" method="POST" class="">
                                  @csrf
                                  <button type="submit"
                                      class="flex w-full cursor-pointer gap-5 items-center px-5 py-2 hover:bg-gray-100 transition ease-linear duration-200">
                                      <span>
                                          <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px]" viewBox="0 0 24 24"
                                              fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                              stroke-linejoin="round" class="lucide lucide-log-out-icon lucide-log-out">
                                              <path d="m16 17 5-5-5-5" />
                                              <path d="M21 12H9" />
                                              <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                          </svg>
                                      </span>
                                      <span>Logout</span></button>
                              </form>
                          </div>

                      </div>

                  </div>
              </div>
          </div>
      @endauth
      <div class="flex lg:hidden items-center">
          <svg xmlns="http://www.w3.org/2000/svg" id="bottom-bar-trigger" width="24" height="24"
              viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" class="lucide lucide-align-justify-icon lucide-align-justify">
              <path d="M3 12h18" />
              <path d="M3 18h18" />
              <path d="M3 6h18" />
          </svg>
      </div>
  </nav>

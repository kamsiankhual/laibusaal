<nav class="sticky top-0 z-50 bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border-b dark:border-gray-800 px-4 py-3">
        <div class="max-w-[1600px] mx-auto">
            <div class="flex items-center justify-between gap-4">
                
                <a href="/dashboards" class="flex items-center gap-2 shrink-0">
                    <div class="bg-blue-600 p-1.5 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="white" class="w-5 h-5">
                            <path d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                    <span class="text-xl font-black tracking-tighter text-blue-600 dark:text-blue-500 sm:block">LaiBuSaal</span>
                </a>

                @yield('largeScreen-search-bar')

                <div class="flex items-center gap-4 shrink-0">
                    <button id="theme-toggle" class="p-2.5 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                        <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                        <svg id="theme-toggle-light-icon" class="hidden w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"></path></svg>
                    </button>

                    <div class="relative">

                        <button id="user-menu-button" class="flex items-center gap-3 p-1 pr-3 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800 transition-all">
                            <img src="https://ui-avatars.com/api/?name=User&background=2563eb&color=fff" class="w-9 h-9 rounded-full shadow-md" alt="User">
                            <div class="text-left hidden lg:block">
                                <p class="text-xs font-bold leading-none">Profile</p>
                                <p class="text-[10px] text-blue-600 font-bold uppercase tracking-tighter">Pro Plan</p>
                            </div>
                        </button>

                        <div id="user-dropdown" class="hidden absolute right-0 mt-3 w-64 bg-white dark:bg-gray-800 border dark:border-gray-700 rounded-3xl shadow-2xl z-50 overflow-hidden">
                            <div class="p-4 bg-gray-50 dark:bg-gray-800/50 border-b dark:border-gray-700">
                                <p class="font-bold">Kam</p>
                                <p class="text-xs text-gray-500">kam@gmail.com</p>
                            </div>
                            <div class="p-2">
                                <a href="{{ route('downloads.index') }}" class="flex items-center gap-3 px-4 py-3 text-sm hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-2xl transition">📂 My Downloads</a>
                                <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-2xl transition">🔖 Bookmarks</a>
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 text-sm hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-2xl transition">⚙️ My Account</a>
                            </div>
                            <div class="p-2 border-t dark:border-gray-700">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-3 text-sm text-red-500 font-bold hover:bg-red-50 dark:hover:bg-red-900/10 rounded-2xl transition">Logout</button>
                                </form>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            @yield('smallScreen-search-bar')

        </div>
        
    </nav>
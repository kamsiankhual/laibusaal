@include('layouts.adminlayouts.header')

<aside id="sidebar" class="w-64 bg-white dark:bg-gray-900 border-r dark:border-gray-800 flex flex-col shrink-0 z-50 transition-all duration-300">
    <div class="h-16 flex items-center px-6 border-b dark:border-gray-800 shrink-0">
        <div class="bg-blue-600 p-1.5 rounded-lg shadow-lg shadow-blue-500/20">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="white" class="w-5 h-5">
                <path d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
            </svg>
        </div>
        <span class="logo-text ml-3 text-xl font-black text-blue-600 tracking-tighter truncate uppercase">LaiBuSaal</span>
    </div>

    <nav class="flex-1 p-4 space-y-1 overflow-y-auto no-scrollbar">
        <p class="logo-text text-[10px] font-black text-gray-400 uppercase tracking-widest ml-4 mb-2 mt-2">Main Menu</p>
        
        <a href="#" class="flex items-center gap-4 px-4 py-3 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-2xl transition-all group">
            <svg class="w-6 h-6 shrink-0 opacity-70 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M12 4v16m8-8H4"/></svg>
            <span class="link-text font-bold">Upload Book</span>
        </a>

        <div class="pt-1">
            <button onclick="toggleAnalysisMenu()" class="w-full flex items-center justify-between gap-4 px-4 py-3 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-2xl transition-all group">
                <div class="flex items-center gap-4">
                    <svg class="w-6 h-6 shrink-0 opacity-70 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span class="link-text font-bold">Fixed Analysis</span>
                </div>
                <svg id="analysis-arrow" class="w-4 h-4 transition-transform text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div id="analysis-menu" class="hidden mt-1 space-y-1">
                <a href="{{ route('countries.index') }}" class="flex items-center px-4 py-3 pl-14 text-sm font-bold text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-2xl transition-all">
                    <span class="link-text">Countries</span>
                </a>

                <a href="{{ route('regions.index') }}" class="flex items-center px-4 py-3 pl-14 text-sm font-bold text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-2xl transition-all">
                    <span class="link-text">Regions</span>
                </a>

                <a href="{{ route('cities.index') }}" class="flex items-center px-4 py-3 pl-14 text-sm font-bold text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-2xl transition-all">
                    <span class="link-text">Cities</span>
                </a>

                <a href="{{ route('townships.index') }}" class="flex items-center px-4 py-3 pl-14 text-sm font-bold text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-2xl transition-all">
                    <span class="link-text">Townships</span>
                </a>

                <a href="{{ route('genders.index') }}" class="flex items-center px-4 py-3 pl-14 text-sm font-bold text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-2xl transition-all">
                    <span class="link-text">Genders</span>
                </a>

                <a href="#" class="flex items-center px-4 py-3 pl-14 text-sm font-bold text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-2xl transition-all">
                    <span class="link-text">Religions</span>
                </a>

                <a href="{{ route('statuses.index') }}" class="flex items-center px-4 py-3 pl-14 text-sm font-bold text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-2xl transition-all">
                    <span class="link-text">Statuses</span>
                </a>

                <a href="#" class="flex items-center px-4 py-3 pl-14 text-sm font-bold text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-2xl transition-all">
                    <span class="link-text">Stages</span>
                </a>
            </div>
        </div>

        <a href="#" class="flex items-center gap-4 px-4 py-3 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-2xl transition-all group">
            <svg class="w-6 h-6 shrink-0 opacity-70 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            <span class="link-text font-bold">Members</span>
        </a>
    </nav>
</aside>

<div class="flex-1 flex flex-col min-w-0">
    <header class="h-16 bg-white dark:bg-gray-900 border-b dark:border-gray-800 flex items-center justify-between px-6 shrink-0">
        <div class="flex items-center gap-4">
            <button id="collapse-btn" class="p-2 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-500 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
            <h2 class="font-bold text-gray-400 uppercase tracking-widest text-xs hidden sm:block">Library Management</h2>
        </div>

        <div class="flex items-center gap-2 sm:gap-4">
            <button id="theme-toggle" class="p-2.5 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-800 transition-all text-gray-500">
                <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                <svg id="theme-toggle-light-icon" class="hidden w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"></path></svg>
            </button>

            <div class="relative">
                <button id="user-menu-button" class="flex items-center gap-2 p-1 rounded-full border dark:border-gray-700 hover:ring-2 ring-blue-500/20 transition-all">
                    <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-[10px] font-bold">ADM</div>
                    <svg class="w-4 h-4 text-gray-500 mr-1 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div id="user-dropdown" class="hidden absolute right-0 mt-3 w-56 bg-white dark:bg-gray-900 border dark:border-gray-700 rounded-[2rem] shadow-2xl z-50 overflow-hidden">
                    <div class="p-5 border-b dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/50">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Admin Account</p>
                        <p class="font-bold text-sm truncate dark:text-white">admin@laibusaal.com</p>
                    </div>
                    <div class="p-2">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-gray-600 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-blue-600 rounded-xl transition">
                            <span>⚙️ Settings</span>
                        </a>
                    </div>
                    <div class="p-2 border-t dark:border-gray-700">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-black text-red-500 hover:bg-red-50 dark:hover:bg-red-900/10 rounded-xl transition">
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 overflow-y-auto p-6 md:p-10 bg-slate-50/50 dark:bg-gray-950/50">
        @yield('content-area')
    </main>
</div>

@include('layouts.adminlayouts.footer')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Hide scrollbars for the horizontal rows */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    <script>
        tailwind.config = { darkMode: 'class' }
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-slate-50 dark:bg-gray-950 text-gray-900 dark:text-gray-100 transition-colors duration-300 pb-10">

    <nav class="sticky top-0 z-50 bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border-b dark:border-gray-800 px-4 py-3">
        <div class="max-w-[1600px] mx-auto">
            <div class="flex items-center justify-between gap-4">
                
                <a href="/dashboard" class="flex items-center gap-2 shrink-0">
                    <div class="bg-blue-600 p-1.5 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="white" class="w-5 h-5">
                            <path d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                    <span class="text-xl font-black tracking-tighter text-blue-600 dark:text-blue-500 sm:block">LaiBuSaal</span>
                </a>

                <div class="hidden md:flex flex-1 max-w-2xl items-center bg-gray-100 dark:bg-gray-800 rounded-2xl px-2 py-1">
                    <input type="text" placeholder="Search books..." class="w-full bg-transparent border-none focus:ring-0 text-sm px-4 py-2">
                    <select class="bg-transparent border-none text-[10px] font-bold text-gray-400 uppercase focus:ring-0">
                        <option>All</option>
                        <option>Pro</option>
                    </select>
                </div>

                <div class="flex items-center gap-4 shrink-0">
                    <button id="theme-toggle" class="p-2.5 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                        <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                        <svg id="theme-toggle-light-icon" class="hidden w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"></path></svg>
                    </button>

                    <div class="relative">

                        <button id="user-menu-button" class="flex items-center gap-3 p-1 pr-3 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800 transition-all">
                            <img src="https://ui-avatars.com/api/?name=User&background=2563eb&color=fff" class="w-9 h-9 rounded-full shadow-md" alt="User">
                            <div class="text-left hidden lg:block">
                                <p class="text-xs font-bold leading-none">Member Name</p>
                                <p class="text-[10px] text-blue-600 font-bold uppercase tracking-tighter">Pro Plan</p>
                            </div>
                        </button>

                        <div id="user-dropdown" class="hidden absolute right-0 mt-3 w-64 bg-white dark:bg-gray-800 border dark:border-gray-700 rounded-3xl shadow-2xl z-50 overflow-hidden">
                            <div class="p-4 bg-gray-50 dark:bg-gray-800/50 border-b dark:border-gray-700">
                                <p class="font-bold">Member Account</p>
                                <p class="text-xs text-gray-500">member@example.com</p>
                            </div>
                            <div class="p-2">
                                <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-2xl transition">📂 My Downloads</a>
                                <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-2xl transition">🔖 Bookmarks</a>
                                <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-2xl transition">💳 Subscription Plans</a>
                                <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-2xl transition">⚙️ Account Information</a>
                            </div>
                            <div class="p-2 border-t dark:border-gray-700">
                                <button class="w-full text-left px-4 py-3 text-sm text-red-500 font-bold hover:bg-red-50 dark:hover:bg-red-900/10 rounded-2xl transition">Logout</button>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <div class="mt-3 md:hidden">
                <div class="relative flex items-center bg-gray-100 dark:bg-gray-800 rounded-xl px-3">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-width="2"/></svg>
                    <input type="text" placeholder="Search books..." class="w-full bg-transparent border-none focus:ring-0 text-sm px-3 py-2">
                </div>
            </div>

        </div>
        
    </nav>

    <main class="max-w-[1600px] mx-auto px-4 sm:px-6 pt-6 sm:pt-10 space-y-10">

        <section>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl sm:text-2xl font-black">Technology</h2>
                <a href="#" class="text-xs font-bold text-blue-600">See All</a>
            </div>
            
            <div class="flex overflow-x-auto gap-4 sm:gap-6 no-scrollbar pb-2 px-1">
                
                <div class="min-w-[170px] sm:min-w-[240px] md:min-w-[260px] bg-white dark:bg-gray-800 rounded-[1.5rem] sm:rounded-[2rem] border dark:border-gray-700 shadow-sm overflow-hidden group">
                    <div class="aspect-[3/4] bg-gray-200 dark:bg-gray-700 relative">
                        <div class="absolute inset-0 flex items-center justify-center text-[10px] text-gray-400 uppercase font-bold">Cover</div>
                        <div class="absolute top-2 right-2 sm:top-4 sm:right-4">
                            <span class="bg-blue-600 text-white text-[8px] sm:text-[10px] font-black px-2 py-0.5 rounded-full">PRO</span>
                        </div>
                    </div>
                    <div class="p-3 sm:p-5">
                        <h3 class="font-bold text-sm sm:text-base leading-tight truncate">Advanced CSS</h3>
                        <p class="text-[10px] sm:text-xs text-gray-500 mt-1 truncate">Adam Wathan</p>
                        
                        <div class="flex items-center justify-between mt-3 pt-3 border-t dark:border-gray-700">
                            <div class="flex items-center gap-0.5 text-yellow-500 text-[10px] sm:text-xs font-bold">
                                ★ 4.9
                            </div>
                            <div class="text-[9px] sm:text-[11px] text-gray-400 font-bold uppercase">
                                1.2K Views
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <section>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl sm:text-2xl font-black">Romance</h2>
                <a href="#" class="text-xs font-bold text-blue-600">See All</a>
            </div>
            <div class="flex overflow-x-auto gap-4 no-scrollbar">

                <div class="min-w-[170px] sm:min-w-[240px] md:min-w-[260px] bg-white dark:bg-gray-800 rounded-[1.5rem] sm:rounded-[2rem] border dark:border-gray-700 shadow-sm overflow-hidden group">
                    <div class="aspect-[3/4] bg-gray-200 dark:bg-gray-700 relative">
                        <div class="absolute inset-0 flex items-center justify-center text-[10px] text-gray-400 uppercase font-bold">Cover</div>
                        <div class="absolute top-2 right-2 sm:top-4 sm:right-4">
                            <span class="bg-blue-600 text-white text-[8px] sm:text-[10px] font-black px-2 py-0.5 rounded-full">PRO</span>
                        </div>
                    </div>
                    <div class="p-3 sm:p-5">
                        <h3 class="font-bold text-sm sm:text-base leading-tight truncate">Advanced CSS</h3>
                        <p class="text-[10px] sm:text-xs text-gray-500 mt-1 truncate">Adam Wathan</p>
                        
                        <div class="flex items-center justify-between mt-3 pt-3 border-t dark:border-gray-700">
                            <div class="flex items-center gap-0.5 text-yellow-500 text-[10px] sm:text-xs font-bold">
                                ★ 4.9
                            </div>
                            <div class="text-[9px] sm:text-[11px] text-gray-400 font-bold uppercase">
                                1.2K Views
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

    </main>

    <script>
        // Profile Dropdown Toggle
        const userBtn = document.getElementById('user-menu-button');
        const userDropdown = document.getElementById('user-dropdown');
        userBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            userDropdown.classList.toggle('hidden');
        });

        // Theme Toggle Logic
        const themeToggleBtn = document.getElementById('theme-toggle');
        const darkIcon = document.getElementById('theme-toggle-dark-icon');
        const lightIcon = document.getElementById('theme-toggle-light-icon');

        if (document.documentElement.classList.contains('dark')) {
            lightIcon.classList.remove('hidden');
        } else {
            darkIcon.classList.remove('hidden');
        }

        themeToggleBtn.addEventListener('click', () => {
            darkIcon.classList.toggle('hidden');
            lightIcon.classList.toggle('hidden');
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
        });

        // Close dropdown when clicking outside
        window.onclick = function(event) {
            if (!event.target.closest('#user-menu-button') && !userDropdown.contains(event.target)) {
                userDropdown.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' }
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-slate-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 transition-colors duration-300">

    <nav class="sticky top-0 z-50 bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm border-b dark:border-gray-700 px-6 py-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="/" class="flex items-center gap-2 group">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 font-bold text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                </svg>
                <span class="text-2xl font-bold text-blue-600 dark:text-blue-400">LaiBuSaal</span>
            </a>
            
            <div class="flex items-center space-x-2">
                <button id="theme-toggle" class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 hover:ring-2 ring-blue-500 transition-all">
                    <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                    <svg id="theme-toggle-light-icon" class="hidden w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"></path></svg>
                </button>

                <div class="hidden md:flex items-center">
                    <a href="/login" class="dark:text-white px-5 py-2 rounded-lg hover:bg-blue-700 hover:text-white transition-colors">Login</a>
                    <a href="/register" class="dark:text-white px-5 py-2 rounded-lg hover:bg-blue-700 hover:text-white transition-colors">Get Started</a>
                </div>

                <button id="mobile-menu-button" class="md:hidden p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden pb-4 pt-2">
            <a href="/login" class="block px-4 py-2 hover:bg-blue-50 dark:hover:bg-gray-700 rounded-lg">Login</a>
            <a href="/register" class="block px-4 py-2 hover:bg-blue-50 dark:hover:bg-gray-700 rounded-lg">Get Started</a>
        </div>
    </nav>

    <header class="max-w-7xl mx-auto px-6 py-12 md:py-20 text-center">
        <h1 class="text-4xl md:text-7xl font-extrabold mb-6">Read Smarter with <span class="text-blue-600">Digital SaaS.</span></h1>
        <p class="text-lg md:text-xl text-gray-500 dark:text-gray-400 mb-10 max-w-2xl mx-auto">Unlimited PDFs, real-time ratings, and high-speed downloads. Your personal library, anywhere.</p>
        <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
            <a href="/register" class="bg-blue-600 text-white px-8 py-4 rounded-xl font-bold shadow-lg shadow-blue-500/30 hover:bg-blue-700">Start Reading</a>
            <button class="bg-white dark:bg-gray-800 border dark:border-gray-700 px-8 py-4 rounded-xl font-bold hover:shadow">View Plans</button>
        </div>
    </header>

    <section class="max-w-5xl mx-auto px-6 py-10 md:py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="p-8 rounded-2xl border dark:border-gray-700 bg-white dark:bg-gray-800">
                <h3 class="text-xl font-bold mb-4">Free Plan</h3>
                <p class="text-4xl font-black mb-6">$0<span class="text-lg font-normal text-gray-400">/mo</span></p>
                <ul class="space-y-3 text-gray-600 dark:text-gray-400 mb-8">
                    <li>• 2 PDF Downloads/mo</li>
                    <li>• Star Ratings</li>
                    <li>• Dark Mode included</li>
                </ul>
                <button class="w-full py-3 border border-blue-600 text-blue-600 rounded-lg font-bold hover:bg-blue-600 hover:text-white">Stay Free</button>
            </div>

            <div class="p-8 rounded-2xl border dark:border-gray-700 bg-white dark:bg-gray-800 relative">
                <span class="absolute top-4 right-4 bg-blue-600 text-white text-xs px-3 py-1 rounded-full">POPULAR</span>
                <h3 class="text-xl font-bold mb-4">Pro Plan</h3>
                <p class="text-4xl font-black mb-6">$12<span class="text-lg font-normal text-gray-400">/mo</span></p>
                <ul class="space-y-3 text-gray-600 dark:text-gray-400 mb-8">
                    <li>• Unlimited PDF Downloads</li>
                    <li>• Early Access Books</li>
                    <li>• Ad-free Experience</li>
                </ul>
                <button class="w-full py-3 border border-blue-600 text-blue-600 rounded-lg font-bold hover:bg-blue-600 hover:text-white">Go Pro Now</button>
            </div>
        </div>
    </section>

    <script>
        // MOBILE MENU TOGGLE
        const menuBtn = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // THEME TOGGLE (Same as before)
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
    </script>
</body>
</html>
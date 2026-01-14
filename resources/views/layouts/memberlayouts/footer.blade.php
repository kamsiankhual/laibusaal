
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

    @yield('scripts')
</body>
</html>
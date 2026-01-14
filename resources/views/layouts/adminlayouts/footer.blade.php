
    <script>
        // SIDEBAR COLLAPSE LOGIC
        const sidebar = document.getElementById('sidebar');
        const collapseBtn = document.getElementById('collapse-btn');
        
        collapseBtn.addEventListener('click', () => {
            sidebar.classList.toggle('sidebar-collapsed');
        });

        // DROPDOWN LOGIC
        const userBtn = document.getElementById('user-menu-button');
        const userDropdown = document.getElementById('user-dropdown');
        userBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            userDropdown.classList.toggle('hidden');
        });

        // THEME TOGGLE LOGIC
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

        <script>
        function toggleAnalysisMenu() {
            const menu = document.getElementById('analysis-menu');
            const arrow = document.getElementById('analysis-arrow');
            menu.classList.toggle('hidden');
            arrow.classList.toggle('rotate-180');
        }
        

        window.onclick = function(event) {
            if (!event.target.closest('#user-menu-button')) {
                userDropdown.classList.add('hidden');
            }
        }
    </script>

    <!-- jQuery -->
    <script src="{{ asset('assets/libs/jquery/jquery-3.7.1.min.js') }}"></script>

    <!-- Toastr Notification CSS1 JS1 -->
    <script src="{{ asset('assets/libs/toastr-master/toastr-master/build/toastr.min.js') }}"></script>

    <!-- Sweet Alert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Toastr Notification -->
    @if( session('success') )
        <script>toastr.success("{{ session('success') }}","Success!",{timeOut:3000})</script>
    @endif

    @if( session('error') )
        <script>toastr.error("{{ session('error') }}","Error!",{timeOut:3000})</script>
    @endif

    @if( session('info') )
        <script>toastr.info("{{ session('info') }}","Information!",{timeOut:3000})</script>
    @endif

    @if( $errors )
        @foreach( $errors->all() as $err )
            <script>toastr.error("{{ $err }}","Error!",{timeOut:3000})</script>
        @endforeach
    @endif


    @yield('scripts')
</body>
</html>
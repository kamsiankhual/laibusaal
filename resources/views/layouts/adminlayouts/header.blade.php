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
    <style>
        /* Sidebar transition effect */
        #sidebar { transition: width 0.3s ease; }
        .sidebar-collapsed { width: 80px !important; }
        .sidebar-collapsed .link-text { display: none; }
        .sidebar-collapsed .logo-text { display: none; }
    </style>

    <!-- Toastr Notification CSS1 JS1 -->
    <link rel="stylesheet" href="{{ asset('assets/libs/toastr-master/toastr-master/build/toastr.min.css') }}">

    @yield('css')
</head>
<body class="bg-slate-50 dark:bg-gray-950 text-gray-900 dark:text-gray-100 flex h-screen overflow-hidden transition-colors duration-300">

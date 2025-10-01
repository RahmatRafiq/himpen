<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Material Icons CDN -->
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

        <!-- Theme Script - Must be inline to prevent flash -->
        <script>
            // Immediately set theme before page renders to prevent flash
            (function() {
                let theme = localStorage.getItem('theme');
                
                // If no saved theme, check system preference
                if (!theme) {
                    theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                    localStorage.setItem('theme', theme);
                }
                
                document.documentElement.setAttribute('data-theme', theme);
            })();
        </script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="drawer lg:drawer-open">
            <!-- Drawer Toggle -->
            <input id="drawer-toggle" type="checkbox" class="drawer-toggle" />
            
            <!-- Page content -->
            <div class="drawer-content flex flex-col">
                <!-- Navbar -->
                @include('layouts.navbar')
                
                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-base-100 shadow-sm border-b border-base-300">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="flex-1 bg-base-200">
                    {{ $slot }}
                </main>
            </div>
            
            <!-- Sidebar -->
            @include('layouts.sidebar')
        </div>

        <!-- Theme Controller Script -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const themeController = document.getElementById('theme-controller');
                
                if (themeController) {
                    // Set initial state of toggle based on current theme
                    const currentTheme = document.documentElement.getAttribute('data-theme');
                    themeController.checked = currentTheme === 'dark';
                    
                    // Theme toggle handler
                    themeController.addEventListener('change', function() {
                        const theme = this.checked ? 'dark' : 'light';
                        document.documentElement.setAttribute('data-theme', theme);
                        localStorage.setItem('theme', theme);
                    });
                }
            });
        </script>
    </body>
</html>

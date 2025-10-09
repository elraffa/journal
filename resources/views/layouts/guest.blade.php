<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Favicon -->
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-emerald-50 dark:from-gray-900 dark:via-gray-800 dark:to-emerald-950 flex flex-col">
            <!-- Top Navigation -->
            <nav class="bg-white/70 dark:bg-gray-800/70 backdrop-blur-lg border-b border-gray-200/50 dark:border-gray-700/50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex items-center">
                            <a href="/" class="flex items-center gap-2 group">
                                <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl flex items-center justify-center group-hover:scale-105 transition-transform duration-200 shadow-lg">
                                    <span class="text-white text-xl font-bold">📖</span>
                                </div>
                                <span class="text-xl font-bold bg-gradient-to-r from-emerald-600 to-teal-600 dark:from-emerald-400 dark:to-teal-400 bg-clip-text text-transparent">Journal</span>
                            </a>
                        </div>
                        <div class="flex items-center">
                            <a href="/" class="text-gray-700 dark:text-gray-300 hover:text-emerald-600 dark:hover:text-emerald-400 font-medium transition-colors">
                                ← Back to Home
                            </a>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Main Content -->
            <div class="flex-1 flex flex-col sm:justify-center items-center px-4 py-12">
                <div class="w-full sm:max-w-md">
                    <!-- Auth Card -->
                    <div class="bg-white/70 dark:bg-gray-800/70 backdrop-blur-lg shadow-xl sm:rounded-2xl border border-gray-200/50 dark:border-gray-700/50 overflow-hidden">
                        <div class="px-10 py-12">
                            {{ $slot }}
                        </div>
                    </div>

                    <!-- Inspirational Quote -->
                    <div class="mt-8 text-center">
                        <blockquote class="text-sm italic text-gray-600 dark:text-gray-400">
                            "Fill your paper with the breathings of your heart."
                            <footer class="text-xs mt-1 not-italic text-gray-500 dark:text-gray-500">— William Wordsworth</footer>
                        </blockquote>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>

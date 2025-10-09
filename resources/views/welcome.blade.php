<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Journal - Your Personal Space</title>

        <!-- Favicon -->
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-emerald-50 dark:from-gray-900 dark:via-gray-800 dark:to-emerald-950 flex flex-col">
            <!-- Navigation -->
            <nav class="bg-white/70 dark:bg-gray-800/70 backdrop-blur-lg border-b border-gray-200/50 dark:border-gray-700/50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex items-center">
                            <div class="flex items-center gap-2">
                                <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl flex items-center justify-center shadow-lg">
                                    <span class="text-white text-xl font-bold">📖</span>
                                </div>
                                <span class="text-xl font-bold bg-gradient-to-r from-emerald-600 to-teal-600 dark:from-emerald-400 dark:to-teal-400 bg-clip-text text-transparent">Journal</span>
                            </div>
                        </div>

                        @if (Route::has('login'))
                            <div class="flex items-center gap-4">
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 dark:bg-emerald-500 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 dark:hover:bg-emerald-600 transition ease-in-out duration-150">
                                        Go to Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="text-gray-700 dark:text-gray-300 hover:text-emerald-600 dark:hover:text-emerald-400 font-medium transition-colors">
                                        Log in
                                    </a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 dark:bg-emerald-500 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 dark:hover:bg-emerald-600 transition ease-in-out duration-150">
                                            Get Started
                                        </a>
                                    @endif
                                @endauth
                            </div>
                        @endif
                    </div>
                </div>
            </nav>

            <!-- Hero Section -->
            <main class="flex-1 flex items-center justify-center px-4 py-16">
                <div class="max-w-4xl mx-auto text-center">
                    <!-- Main Heading -->
                    <div class="mb-8">
                        <h1 class="text-5xl sm:text-6xl lg:text-7xl font-bold text-gray-900 dark:text-white mb-6 leading-tight">
                            Your thoughts,
                            <span class="bg-gradient-to-r from-emerald-600 to-teal-600 dark:from-emerald-400 dark:to-teal-400 bg-clip-text text-transparent">your story</span>
                        </h1>
                        <p class="text-xl sm:text-2xl text-gray-600 dark:text-gray-300 mb-8 leading-relaxed max-w-2xl mx-auto">
                            A beautiful, private space to capture your daily moments, thoughts, and reflections.
                        </p>
                    </div>

                    <!-- CTA Buttons -->
                    @if (Route::has('login'))
                        <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-8 py-4 bg-emerald-600 dark:bg-emerald-500 border border-transparent rounded-xl font-semibold text-base text-white uppercase tracking-widest hover:bg-emerald-700 dark:hover:bg-emerald-600 active:bg-emerald-900 dark:active:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 shadow-lg hover:shadow-xl">
                                    ✨ Open Your Journal
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-4 bg-emerald-600 dark:bg-emerald-500 border border-transparent rounded-xl font-semibold text-base text-white uppercase tracking-widest hover:bg-emerald-700 dark:hover:bg-emerald-600 active:bg-emerald-900 dark:active:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 shadow-lg hover:shadow-xl">
                                    🚀 Start Journaling
                                </a>
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-8 py-4 bg-white/70 dark:bg-gray-800/70 backdrop-blur-lg border border-gray-200 dark:border-gray-700 rounded-xl font-semibold text-base text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-white dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 shadow-md hover:shadow-lg">
                                    Sign In
                                </a>
                            @endauth
                        </div>
                    @endif

                    <!-- Inspirational Quote -->
                    <div class="mt-16 max-w-2xl mx-auto">
                        <blockquote class="text-lg sm:text-xl italic text-gray-600 dark:text-gray-400 border-l-4 border-emerald-600 dark:border-emerald-400 pl-6 py-2">
                            "Writing is the painting of the voice."
                            <footer class="text-sm mt-2 not-italic text-gray-500 dark:text-gray-500">— Voltaire</footer>
                        </blockquote>
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                <p>Made with 💜 for journaling enthusiasts</p>
            </footer>
        </div>
    </body>
</html>

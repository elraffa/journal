<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                📊 Writing Statistics
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Key Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Entries -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-xl border dark:border-gray-700 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Total Entries</p>
                            <p class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-1">{{ number_format($totalEntries) }}</p>
                        </div>
                        <div class="text-4xl">📝</div>
                    </div>
                </div>

                <!-- Total Words -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-xl border dark:border-gray-700 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Total Words</p>
                            <p class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-1">{{ number_format($totalWords) }}</p>
                        </div>
                        <div class="text-4xl">✍️</div>
                    </div>
                </div>

                <!-- Current Streak -->
                <div class="bg-gradient-to-r from-emerald-500 to-teal-500 overflow-hidden shadow-lg rounded-xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-white/80">Current Streak</p>
                            <p class="text-3xl font-bold text-white mt-1">{{ Auth::user()->current_streak }} days</p>
                        </div>
                        <div class="text-4xl">🔥</div>
                    </div>
                </div>

                <!-- Longest Streak -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-xl border dark:border-gray-700 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Longest Streak</p>
                            <p class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-1">{{ Auth::user()->longest_streak }} days</p>
                        </div>
                        <div class="text-4xl">🏆</div>
                    </div>
                </div>
            </div>

            <!-- Secondary Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-xl border dark:border-gray-700 p-6">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Average Words per Entry</p>
                    <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ number_format($avgWords) }}</p>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-xl border dark:border-gray-700 p-6">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Favorite Entries</p>
                    <p class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ number_format($favoriteCount) }}</p>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-xl border dark:border-gray-700 p-6">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Last 30 Days</p>
                    <p class="text-2xl font-bold text-teal-600 dark:text-teal-400">{{ number_format($recentEntries) }} entries</p>
                </div>
            </div>

            <!-- Top Tags -->
            @if($topTags->isNotEmpty())
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-xl border dark:border-gray-700 p-6 mb-8">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">🏷️ Most Used Tags</h3>
                <div class="space-y-3">
                    @foreach($topTags as $tag)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3 flex-1">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300">
                                    {{ $tag->name }}
                                </span>
                                <div class="flex-1 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-emerald-500 to-teal-500 h-2 rounded-full" style="width: {{ ($tag->entries_count / $totalEntries) * 100 }}%"></div>
                                </div>
                            </div>
                            <span class="text-sm font-medium text-gray-600 dark:text-gray-400 ml-4">{{ $tag->entries_count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Activity Chart -->
            @if($entriesByMonth->isNotEmpty())
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-xl border dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">📈 Writing Activity (Last 6 Months)</h3>
                <div class="flex items-end justify-between gap-2 h-48">
                    @php
                        $maxCount = $entriesByMonth->max() ?: 1;
                    @endphp
                    @foreach($entriesByMonth as $month => $count)
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="text-xs font-medium text-gray-600 dark:text-gray-400">{{ $count }}</div>
                            <div class="w-full bg-gradient-to-t from-emerald-500 to-teal-500 rounded-t-lg transition-all hover:opacity-80"
                                 style="height: {{ ($count / $maxCount) * 100 }}%">
                            </div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($month . '-01')->format('M') }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if($totalEntries === 0)
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-xl border dark:border-gray-700 p-12 text-center">
                <div class="text-6xl mb-4">📊</div>
                <p class="text-xl text-gray-600 dark:text-gray-400 mb-4">No statistics yet</p>
                <p class="text-gray-500 dark:text-gray-500 mb-6">Start writing to see your progress!</p>
                <a href="{{ route('entries.create') }}" class="inline-flex items-center px-6 py-3 bg-emerald-600 dark:bg-emerald-500 border border-transparent rounded-lg font-semibold text-sm text-white uppercase tracking-widest hover:bg-emerald-700 dark:hover:bg-emerald-600 transition ease-in-out duration-150">
                    Create your first entry
                </a>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>

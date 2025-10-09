<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                📖 My Journal
            </h2>
            <a href="{{ route('entries.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 dark:bg-emerald-500 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 dark:hover:bg-emerald-600 active:bg-emerald-900 dark:active:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                ✏️ New Entry
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 bg-green-50 dark:bg-green-900/20 border-l-4 border-green-500 text-green-700 dark:text-green-300 px-4 py-3 rounded shadow-sm">
                    <p class="font-medium">{{ session('success') }}</p>
                </div>
            @endif

            <!-- Search and Filter Bar -->
            <div class="mb-6">
                <form action="{{ route('entries.index') }}" method="GET" class="flex gap-2 flex-wrap">
                    @if(request('tag'))
                        <input type="hidden" name="tag" value="{{ request('tag') }}">
                    @endif
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search entries..."
                        class="flex-1 min-w-[200px] rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:focus:border-emerald-500 dark:focus:ring-emerald-500"
                    >
                    <select
                        name="mood"
                        class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:focus:border-emerald-500 dark:focus:ring-emerald-500"
                    >
                        <option value="">All Moods</option>
                        @foreach(\App\Models\Entry::$moods as $key => $label)
                            <option value="{{ $key }}" {{ request('mood') == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-6 py-2 bg-emerald-600 dark:bg-emerald-500 text-white rounded-lg hover:bg-emerald-700 dark:hover:bg-emerald-600 transition-colors font-medium">
                        Filter
                    </button>
                    @if(request('search') || request('mood'))
                        <a href="{{ route('entries.index', request()->only('tag')) }}" class="px-6 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors font-medium">
                            Clear
                        </a>
                    @endif
                </form>
            </div>

            @if($tags->isNotEmpty())
                <div class="mb-6 bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-xl border dark:border-gray-700">
                    <div class="p-6">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">🏷️ Filter by tag:</span>
                            @if(request('tag'))
                                <a href="{{ route('entries.index') }}" class="text-xs text-gray-500 dark:text-gray-400 hover:text-emerald-600 dark:hover:text-emerald-400 underline">
                                    Clear filter
                                </a>
                            @endif
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($tags as $tag)
                                <a href="{{ route('entries.index', ['tag' => $tag->slug]) }}"
                                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium transition-all duration-200
                                          {{ request('tag') === $tag->slug
                                             ? 'bg-emerald-600 dark:bg-emerald-500 text-white shadow-lg scale-105'
                                             : 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 hover:bg-emerald-200 dark:hover:bg-emerald-900/50' }}">
                                    <span>{{ $tag->name }}</span>
                                    <span class="text-xs opacity-75">({{ $tag->entries_count }})</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            @if ($entries->isEmpty())
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-xl border dark:border-gray-700">
                    <div class="p-12 text-center">
                        <div class="text-6xl mb-4">📝</div>
                        @if(request('search'))
                            <p class="text-xl text-gray-600 dark:text-gray-400 mb-4">No entries found matching "{{ request('search') }}"</p>
                            <p class="text-gray-500 dark:text-gray-500 mb-6">Try a different search term or clear the search.</p>
                        @elseif(request('tag'))
                            <p class="text-xl text-gray-600 dark:text-gray-400 mb-4">No entries found with this tag</p>
                            <p class="text-gray-500 dark:text-gray-500 mb-6">Try selecting a different tag or clear the filter.</p>
                        @else
                            <p class="text-xl text-gray-600 dark:text-gray-400 mb-4">No entries yet</p>
                            <p class="text-gray-500 dark:text-gray-500 mb-6">Start your journaling journey today!</p>
                            <a href="{{ route('entries.create') }}" class="inline-flex items-center px-6 py-3 bg-emerald-600 dark:bg-emerald-500 border border-transparent rounded-lg font-semibold text-sm text-white uppercase tracking-widest hover:bg-emerald-700 dark:hover:bg-emerald-600 transition ease-in-out duration-150">
                                Create your first entry
                            </a>
                        @endif
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($entries as $entry)
                        <article class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 sm:rounded-xl border dark:border-gray-700 flex flex-col">
                            <div class="p-6 flex flex-col flex-1">
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2 line-clamp-2">
                                        <a href="{{ route('entries.show', $entry) }}" class="hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">
                                            {{ $entry->title }}
                                        </a>
                                    </h3>
                                    <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400 mb-3">
                                        <time class="flex items-center gap-1">
                                            🕒 {{ $entry->created_at->format('M j, Y') }}
                                        </time>
                                        @if($entry->mood)
                                            <span>•</span>
                                            <span>{{ \App\Models\Entry::$moods[$entry->mood] }}</span>
                                        @endif
                                    </div>

                                    <div class="text-gray-700 dark:text-gray-300 text-sm mb-4 line-clamp-4">
                                        {!! Str::limit(strip_tags($entry->content), 200) !!}
                                    </div>

                                    @if($entry->tags->isNotEmpty())
                                        <div class="flex flex-wrap gap-1.5 mb-4">
                                            @foreach($entry->tags as $tag)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300">
                                                    {{ $tag->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <div class="flex items-center gap-2 pt-4 border-t dark:border-gray-700 mt-auto">
                                    <a href="{{ route('entries.show', $entry) }}" class="px-4 py-2 bg-emerald-600 dark:bg-emerald-500 text-white rounded-lg hover:bg-emerald-700 dark:hover:bg-emerald-600 transition-colors text-sm font-medium">
                                        Read
                                    </a>
                                    <div class="flex gap-2 ml-auto">
                                        <form action="{{ route('entries.favorite', $entry) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-2 rounded-lg transition-colors text-sm {{ $entry->is_favorite ? 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-400 hover:bg-yellow-200 dark:hover:bg-yellow-900/50' : 'bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-600' }}">
                                                {{ $entry->is_favorite ? '⭐' : '☆' }}
                                            </button>
                                        </form>
                                        <a href="{{ route('entries.edit', $entry) }}" class="px-3 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors text-sm">
                                            ✏️
                                        </a>
                                        <form action="{{ route('entries.destroy', $entry) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this entry?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-2 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-lg hover:bg-red-200 dark:hover:bg-red-900/50 transition-colors text-sm">
                                                🗑️
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if($entries->hasPages())
                    <div class="mt-8">
                        {{ $entries->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>

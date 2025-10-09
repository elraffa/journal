<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                📖 Journal Entry
            </h2>
            <a href="{{ route('entries.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-lg font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 transition ease-in-out duration-150">
                ← Back to Entries
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <article class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-xl border dark:border-gray-700">
                <div class="p-8">
                    <header class="mb-6 pb-6 border-b dark:border-gray-700">
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-3">
                            {{ $entry->title }}
                        </h1>
                        <div class="flex items-center gap-4 text-sm text-gray-500 dark:text-gray-400 mb-4">
                            <time class="flex items-center gap-1">
                                📅 {{ $entry->created_at->format('F j, Y') }}
                            </time>
                            <span>•</span>
                            <time class="flex items-center gap-1">
                                🕒 {{ $entry->created_at->format('g:i A') }}
                            </time>
                            @if($entry->mood)
                                <span>•</span>
                                <span class="flex items-center gap-1">
                                    {{ \App\Models\Entry::$moods[$entry->mood] }}
                                </span>
                            @endif
                            @if ($entry->created_at != $entry->updated_at)
                                <span>•</span>
                                <span class="italic">Updated {{ $entry->updated_at->diffForHumans() }}</span>
                            @endif
                        </div>

                        @if($entry->tags->isNotEmpty())
                            <div class="flex flex-wrap gap-2">
                                @foreach($entry->tags as $tag)
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300">
                                        🏷️ {{ $tag->name }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </header>

                    <div class="prose prose-lg dark:prose-invert max-w-none mb-8">
                        <div class="text-gray-900 dark:text-gray-100 trix-content">
                            {!! $entry->content !!}
                        </div>
                    </div>

                    <footer class="flex gap-3 border-t dark:border-gray-700 pt-6">
                        <a href="{{ route('entries.edit', $entry) }}" class="inline-flex items-center px-6 py-3 bg-emerald-600 dark:bg-emerald-500 border border-transparent rounded-lg font-semibold text-sm text-white uppercase tracking-widest hover:bg-emerald-700 dark:hover:bg-emerald-600 transition ease-in-out duration-150">
                            ✏️ Edit Entry
                        </a>
                        <form action="{{ route('entries.destroy', $entry) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this entry? This action cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-6 py-3 bg-red-600 dark:bg-red-600 border border-transparent rounded-lg font-semibold text-sm text-white uppercase tracking-widest hover:bg-red-700 dark:hover:bg-red-700 transition ease-in-out duration-150">
                                🗑️ Delete Entry
                            </button>
                        </form>
                    </footer>
                </div>
            </article>
        </div>
    </div>

    <style>
        .trix-content h1 { font-size: 2em; font-weight: bold; margin-top: 1em; margin-bottom: 0.5em; }
        .trix-content h2 { font-size: 1.5em; font-weight: bold; margin-top: 1em; margin-bottom: 0.5em; }
        .trix-content ul, .trix-content ol { margin-left: 1.5em; margin-top: 0.5em; margin-bottom: 0.5em; }
        .trix-content ul { list-style-type: disc; }
        .trix-content ol { list-style-type: decimal; }
        .trix-content blockquote { border-left: 4px solid #e5e7eb; padding-left: 1em; margin: 1em 0; font-style: italic; }
        .dark .trix-content blockquote { border-left-color: #4b5563; }
        .trix-content pre { background: #f3f4f6; padding: 1em; border-radius: 0.5rem; overflow-x: auto; }
        .dark .trix-content pre { background: #1f2937; }
        .trix-content a { color: #4f46e5; text-decoration: underline; }
        .dark .trix-content a { color: #818cf8; }
    </style>
</x-app-layout>

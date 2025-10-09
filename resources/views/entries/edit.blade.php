<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            ✏️ Edit Journal Entry
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-xl border dark:border-gray-700">
                <div class="p-8">
                    <form action="{{ route('entries.update', $entry) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-6">
                            <label for="title" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                Title
                            </label>
                            <input
                                type="text"
                                name="title"
                                id="title"
                                value="{{ old('title', $entry->title) }}"
                                class="w-full text-lg rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:focus:border-emerald-500 dark:focus:ring-emerald-500"
                                placeholder="Give your entry a title..."
                                required
                            >
                            @error('title')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="content" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                Content
                            </label>
                            <input id="content" type="hidden" name="content" value="{{ old('content', $entry->content) }}">
                            <trix-editor input="content" class="trix-content rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 min-h-[300px]"></trix-editor>
                            @error('content')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="mood" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                How are you feeling?
                            </label>
                            <select
                                name="mood"
                                id="mood"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:focus:border-emerald-500 dark:focus:ring-emerald-500"
                            >
                                <option value="">Select a mood (optional)</option>
                                @foreach(\App\Models\Entry::$moods as $key => $label)
                                    <option value="{{ $key }}" {{ old('mood', $entry->mood) == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('mood')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="tags" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                Tags <span class="text-gray-500 dark:text-gray-400 font-normal text-xs">(comma separated)</span>
                            </label>
                            <input
                                type="text"
                                name="tags"
                                id="tags"
                                value="{{ old('tags', $entry->tags->pluck('name')->join(', ')) }}"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:focus:border-emerald-500 dark:focus:ring-emerald-500"
                                placeholder="work, personal, ideas..."
                            >
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Add tags to organize your entries. Separate multiple tags with commas.</p>
                            @error('tags')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex gap-3 pt-4 border-t dark:border-gray-700">
                            <button type="submit" class="inline-flex items-center px-6 py-3 bg-emerald-600 dark:bg-emerald-500 border border-transparent rounded-lg font-semibold text-sm text-white uppercase tracking-widest hover:bg-emerald-700 dark:hover:bg-emerald-600 active:bg-emerald-900 dark:active:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                💾 Update Entry
                            </button>
                            <a href="{{ route('entries.show', $entry) }}" class="inline-flex items-center px-6 py-3 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-lg font-semibold text-sm text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 transition ease-in-out duration-150">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        trix-toolbar .trix-button-group {
            background: transparent;
        }
        trix-editor {
            background: transparent;
        }
        .dark trix-toolbar .trix-button--icon::before {
            filter: brightness(0) invert(1);
            opacity: 0.7;
        }
        .dark trix-toolbar .trix-button--icon:hover::before {
            opacity: 1;
        }
        .dark trix-toolbar .trix-button.trix-active {
            background: rgba(16, 185, 129, 0.3);
        }
        .dark trix-toolbar {
            border-color: rgb(75, 85, 99) !important;
        }
    </style>
</x-app-layout>

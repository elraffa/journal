<?php

namespace App\Http\Controllers;

use App\Models\Entry;
use App\Models\Tag;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EntryController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Entry::where('user_id', auth()->id())
            ->with('tags');

        // Search by title or content
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Filter by tag if provided
        if ($request->has('tag')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('slug', $request->tag);
            });
        }

        // Filter by mood if provided
        if ($request->filled('mood')) {
            $query->where('mood', $request->mood);
        }

        $entries = $query->latest()->paginate(15);

        // Get all tags for the current user
        $tags = Tag::where('user_id', auth()->id())
            ->withCount('entries')
            ->orderBy('name')
            ->get();

        return view('entries.index', compact('entries', 'tags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('entries.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'tags' => 'nullable|string',
            'mood' => 'nullable|string',
        ]);

        $entry = Entry::create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'content' => $validated['content'],
            'mood' => $validated['mood'] ?? null,
        ]);

        // Handle tags
        if (!empty($validated['tags'])) {
            $this->syncTags($entry, $validated['tags']);
        }

        // Update streak
        $this->updateStreak();

        return redirect()->route('entries.index')
            ->with('success', 'Entry created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Entry $entry)
    {
        $this->authorize('view', $entry);

        return view('entries.show', compact('entry'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Entry $entry)
    {
        $this->authorize('update', $entry);

        return view('entries.edit', compact('entry'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Entry $entry)
    {
        $this->authorize('update', $entry);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'tags' => 'nullable|string',
            'mood' => 'nullable|string',
        ]);

        $entry->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'mood' => $validated['mood'] ?? null,
        ]);

        // Handle tags
        $this->syncTags($entry, $validated['tags'] ?? '');

        return redirect()->route('entries.index')
            ->with('success', 'Entry updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Entry $entry)
    {
        $this->authorize('delete', $entry);

        $entry->delete();

        return redirect()->route('entries.index')
            ->with('success', 'Entry deleted successfully.');
    }

    /**
     * Sync tags for an entry
     */
    private function syncTags(Entry $entry, string $tagsString)
    {
        $tagNames = array_filter(array_map('trim', explode(',', $tagsString)));
        $tagIds = [];

        foreach ($tagNames as $tagName) {
            $tag = Tag::firstOrCreate([
                'user_id' => auth()->id(),
                'slug' => Str::slug($tagName),
            ], [
                'name' => $tagName,
            ]);

            $tagIds[] = $tag->id;
        }

        $entry->tags()->sync($tagIds);
    }

    /**
     * Display favorite entries
     */
    public function favorites(Request $request)
    {
        $query = Entry::where('user_id', auth()->id())
            ->where('is_favorite', true)
            ->with('tags');

        // Filter by tag if provided
        if ($request->has('tag')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('slug', $request->tag);
            });
        }

        $entries = $query->latest()->paginate(15);

        // Get all tags for the current user
        $tags = Tag::where('user_id', auth()->id())
            ->withCount('entries')
            ->orderBy('name')
            ->get();

        return view('entries.favorites', compact('entries', 'tags'));
    }

    /**
     * Toggle favorite status
     */
    public function toggleFavorite(Entry $entry)
    {
        $this->authorize('update', $entry);

        $entry->update([
            'is_favorite' => !$entry->is_favorite,
        ]);

        return back();
    }

    /**
     * Update user's writing streak
     */
    private function updateStreak()
    {
        $user = auth()->user();
        $today = now()->toDateString();

        // If already wrote today, don't update
        if ($user->last_entry_date === $today) {
            return;
        }

        $yesterday = now()->subDay()->toDateString();

        // If last entry was yesterday, continue streak
        if ($user->last_entry_date === $yesterday) {
            $user->current_streak += 1;
        } else {
            // Streak broken, start new one
            $user->current_streak = 1;
        }

        // Update longest streak if current is higher
        if ($user->current_streak > $user->longest_streak) {
            $user->longest_streak = $user->current_streak;
        }

        $user->last_entry_date = $today;
        $user->save();
    }

    /**
     * Display writing statistics
     */
    public function stats()
    {
        $user = auth()->user();

        // Total entries
        $totalEntries = Entry::where('user_id', $user->id)->count();

        // Total words written
        $entries = Entry::where('user_id', $user->id)->get();
        $totalWords = $entries->sum(function ($entry) {
            return str_word_count(strip_tags($entry->content));
        });

        // Average words per entry
        $avgWords = $totalEntries > 0 ? round($totalWords / $totalEntries) : 0;

        // Favorite count
        $favoriteCount = Entry::where('user_id', $user->id)->where('is_favorite', true)->count();

        // Entries by month (last 6 months)
        $sixMonthsAgo = now()->subMonths(6);

        // Use appropriate date format function based on database driver
        $driver = config('database.default');
        $dateFormat = $driver === 'sqlite'
            ? "strftime('%Y-%m', created_at)"
            : "DATE_FORMAT(created_at, '%Y-%m')";

        $entriesByMonth = Entry::where('user_id', $user->id)
            ->where('created_at', '>=', $sixMonthsAgo)
            ->selectRaw("{$dateFormat} as month, COUNT(*) as count")
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month');

        // Most used tags
        $topTags = Tag::where('user_id', $user->id)
            ->withCount('entries')
            ->orderBy('entries_count', 'desc')
            ->limit(5)
            ->get();

        // Recent activity (last 30 days)
        $thirtyDaysAgo = now()->subDays(30);
        $recentEntries = Entry::where('user_id', $user->id)
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->count();

        return view('entries.stats', compact(
            'totalEntries',
            'totalWords',
            'avgWords',
            'favoriteCount',
            'entriesByMonth',
            'topTags',
            'recentEntries'
        ));
    }
}

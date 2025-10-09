<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Entry extends Model
{
    protected $fillable = [
        'title',
        'content',
        'user_id',
        'is_favorite',
        'mood',
    ];

    public static $moods = [
        'happy' => '😊 Happy',
        'sad' => '😢 Sad',
        'excited' => '🤩 Excited',
        'anxious' => '😰 Anxious',
        'calm' => '😌 Calm',
        'grateful' => '🙏 Grateful',
        'angry' => '😠 Angry',
        'tired' => '😴 Tired',
        'motivated' => '💪 Motivated',
        'reflective' => '🤔 Reflective',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Lesson extends Model
{
    protected $fillable = [
    'topics_id',
    'title',
    'content',
    'video_path',
];

    protected $appends = ['video_size'];

    public function getVideoSizeAttribute()
    {
        return $this->video_path
        ? \Illuminate\Support\Facades\Storage::disk('public')->size($this->video_path)
        : null;
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class, 'topics_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->using(LessonProgress::class)
            ->withPivot('status', 'completed_at')
            ->withTimestamps();
    }
}

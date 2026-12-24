<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class LessonProgress extends Pivot
{
    protected $table = 'lesson_user';

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
        ];
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }
}

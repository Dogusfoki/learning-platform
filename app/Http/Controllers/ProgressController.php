<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    public function update(Request $request, Lesson $lesson)
    {
        $data = $request->validate([
            'status' => 'required|in:not_started,in_progress,completed',
        ]);

        $request->user()->lessons()->syncWithoutDetaching([
            $lesson->id => [
                'status' => $data['status'],
                'completed_at' => $data['status'] === 'completed' ? now() : null,
            ],
        ]);

        return back();
    }
}

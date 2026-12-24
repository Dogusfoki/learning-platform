<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CourseController extends Controller
{
    public function show(Request $request, Course $course)
    {
        $userLessons = $request->user()->lessons()->get()->keyBy('id');

        $lessons = $course->lessons()->orderBy('id')->get()->map(fn ($lesson) => [
            'id' => $lesson->id,
            'title' => $lesson->title,
            'status' => $userLessons[$lesson->id]->pivot->status ?? 'not_started',
        ]);

        $completed = $lessons->where('status', 'completed')->count();

        return Inertia::render('Courses/Show', [
            'course' => $course->only('id', 'title', 'description'),
            'lessons' => $lessons,
            'progress' => $lessons->count() ? round($completed / $lessons->count() * 100) : 0,
        ]);
    }
}

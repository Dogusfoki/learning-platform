<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $userLessons = $user->lessons()->get()->keyBy('id');

        $courses = Course::with(['lessons', 'topics'])->get()->map(function (Course $course) use ($userLessons, $user) {
            $total = $course->lessons->count();
            $completed = $course->lessons->filter(
                fn ($lesson) => $userLessons->get($lesson->id)?->pivot?->status === 'completed'
            )->count();

            return [
                'id' => $course->id,
                'title' => $course->title,
                'progress' => $total ? (int) round($completed / $total * 100) : 0,
                'can_manage' => $course->user_id === $user->id,
                'topics' => $course->topics->map(fn ($topic) => [
                    'id' => $topic->id,
                    'title' => $topic->title,
                ])->values(),
            ];
        })->values();

        return Inertia::render('Courses/Index', [
            'courses' => $courses,
        ]);
    }
}

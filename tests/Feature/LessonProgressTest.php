<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class LessonProgressTest extends TestCase
{
    use RefreshDatabase;

    private function makeData(int $lessonCount = 1): array
    {
        $user = User::create([
            'name' => 'Test',
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $course = Course::create([
            'title' => 'Test Kursu',
            'description' => 'Test',
            'user_id' => $user->id,
        ]);

        $topic = Topic::create([
            'title' => 'Test Konu',
            'course_id' => $course->id,
        ]);

        $lessons = collect(range(1, $lessonCount))->map(fn ($i) => Lesson::create([
            'topics_id' => $topic->id,
            'title' => "Ders {$i}",
            'content' => 'İçerik',
        ]));

        return [$user, $course, $lessons];
    }

    public function test_user_can_mark_lesson_completed(): void
    {
        [$user, , $lessons] = $this->makeData();
        $lesson = $lessons->first();

        $this->actingAs($user)
            ->patch("/lessons/{$lesson->id}/progress", ['status' => 'completed'])
            ->assertRedirect();

        $this->assertDatabaseHas('lesson_user', [
            'lesson_id' => $lesson->id,
            'user_id' => $user->id,
            'status' => 'completed',
        ]);

        $this->assertNotNull($user->lessons()->first()->pivot->completed_at);
    }

    public function test_invalid_status_is_rejected(): void
    {
        [$user, , $lessons] = $this->makeData();

        $this->actingAs($user)
            ->patch("/lessons/{$lessons->first()->id}/progress", ['status' => 'hacked'])
            ->assertSessionHasErrors('status');
    }

    public function test_guest_cannot_update_progress(): void
    {
        [, , $lessons] = $this->makeData();

        $this->patch("/lessons/{$lessons->first()->id}/progress", ['status' => 'completed'])
            ->assertRedirect();

        $this->assertDatabaseCount('lesson_user', 0);
    }

    public function test_course_progress_percentage_is_correct(): void
    {
        [$user, $course, $lessons] = $this->makeData(2);

        $this->actingAs($user)
            ->patch("/lessons/{$lessons->first()->id}/progress", ['status' => 'completed'])
            ->assertRedirect();

        $this->actingAs($user)
            ->get('/courses')
            ->assertOk()
            ->assertInertia(
                fn (AssertableInertia $page) => $page
                ->component('Courses/Index')
                ->where('courses.0.id', $course->id)
                ->where('courses.0.progress', 50)
            );
    }

    public function test_course_progress_is_100_when_all_lessons_completed(): void
    {
        [$user, $course, $lessons] = $this->makeData(2);

        foreach ($lessons as $lesson) {
            $this->actingAs($user)
                ->patch("/lessons/{$lesson->id}/progress", ['status' => 'completed'])
                ->assertRedirect();
        }

        $this->actingAs($user)
            ->get('/courses')
            ->assertOk()
            ->assertInertia(
                fn (AssertableInertia $page) => $page
                ->where('courses.0.id', $course->id)
                ->where('courses.0.progress', 100)
            );
    }
}

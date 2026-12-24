<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class CourseIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_courses_with_expected_props(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->get('/courses')
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                ->component('Courses/Index')
                ->has('courses', 1)
                ->where('courses.0.id', $course->id)
                ->where('courses.0.can_manage', true)
                ->has('courses.0.topics')
                ->has('courses.0.progress')
            );
    }

    public function test_user_cannot_manage_someone_elses_course(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $course = Course::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)
            ->get('/courses')
            ->assertInertia(
                fn (Assert $page) => $page
                ->where('courses.0.can_manage', false)
            );

        $this->actingAs($other)
            ->delete("/courses/{$course->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('courses', ['id' => $course->id]);
    }
}

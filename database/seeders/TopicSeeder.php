<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Topic;
use Illuminate\Database\Seeder;

class TopicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $course = Course::where('title', 'Laravel 11')->firstOrFail();

        foreach (['Laravel 11 Kurulum', 'Routing', 'Eloquent'] as $title) {
            Topic::firstOrCreate(
                ['course_id' => $course->id, 'title' => $title]
            );
        }
    }
}

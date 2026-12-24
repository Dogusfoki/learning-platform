<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::firstOrFail();

        $courses = [
            ['title' => 'Laravel 11', 'description' => 'Laravel 11 ile web uygulamasi gelistirin'],
            ['title' => 'Inertia.js', 'description' => 'Inertia.js ile Laravel ve Vue arasinda kopru kurun'],
            ['title' => 'Vue3', 'description' => 'Vue 3 ile reaktif kullanici arayuzleri olusturun'],
        ];

        foreach ($courses as $course) {
            Course::firstOrCreate(
                ['title' => $course['title']],
                ['description' => $course['description'], 'user_id' => $user->id]
            );
        }
    }
}

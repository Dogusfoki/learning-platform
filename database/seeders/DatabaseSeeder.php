<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CourseSeeder::class,
            TopicSeeder::class,
            LessonSeeder::class,
            LessonUserSeeder::class,
        ]);
        $lessons = Lesson::all();

        if ($lessons->isEmpty()) {
            $this->command->warn('Ders bulunamadı, pivot seed atlandı.');
            return;
        }

        User::all()->each(function (User $user) use ($lessons) {
            $picked = $lessons->random(min(3, $lessons->count()));

            foreach ($picked as $lesson) {
                $status = collect(['not_started', 'in_progress', 'completed'])->random();

                $user->lessons()->syncWithoutDetaching([
                    $lesson->id => [
                        'status' => $status,
                        'completed_at' => $status === 'completed' ? now() : null,
                    ],
                ]);
            }
        });


        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => 'password']
        );

        Course::create([
            'title' => 'Laravel 11',
            'description' => 'vue 3 ile reaktif kullanici arayuzleri olusturun',
        ]);

        Course::create([
            'title' => 'Inertia.js',
            'description' => 'Inertia.js ile Laravel ve Vue arasinda kopru kurun',
        ]);
        Course::create([
            'title' => 'Vue 3',
            'description' => 'vue 3 ile reaktif kullanici arayuzleri olusturun',
        ]);

        Topic::create([
        'course_id' => 1,
        'title' => 'Laravel 11 Kurulum',
        ]);

        Topic::create([
            'course_id' => 1,
            'title' => 'Routing',
        ]);

        Topic::create([
            'course_id' => 1,
            'title' => 'Eloquent',
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Seeder;

class LessonUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lessons = Lesson::all();

        if ($lessons->isEmpty()) {
            $this->command->warn('Ders bulunamadi, pivot seed atlandi');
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
    }
}

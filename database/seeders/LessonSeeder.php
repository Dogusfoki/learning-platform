<?php

namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\Topic;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    public function run(): void
    {
        $topics = Topic::all();

        if ($topics->isEmpty()) {
            $this->command->warn('Konu bulunamadı, ders seed atlandı.');
            return;
        }

        foreach ($topics as $topic) {
            for ($i = 1; $i <= 3; $i++) {
                Lesson::firstOrCreate(
                    ['topics_id' => $topic->id, 'title' => "{$topic->title} - Ders {$i}"],
                    ['content' => 'Ders içeriği']
                );
            }
        }
    }
}

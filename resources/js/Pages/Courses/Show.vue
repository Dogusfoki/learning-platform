<script setup>
import { router } from "@inertiajs/vue3";

defineProps(["course", "lessons", "progress"]);

function setStatus(lesson, status) {
    router.patch(
        `/lessons/${lesson.id}/progress`,
        { status },
        { preserveScroll: true },
    );
}
</script>

<template>
    <h1>{{ course.title }}</h1>
    <p>{{ progress }} : tamamlandi</p>

    <ul>
        <li v-for="lesson in lessons" :key="lessons.id">
            {{ lesson.title }} - {{ lesson.status }}
            <button @click="setStatus(lesson, 'completed')">tamamla</button>
            <button @click="setStatus(lesson, 'in_progress')">
                Devam ediyorum
            </button>
        </li>
    </ul>
</template>

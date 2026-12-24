<script setup>
import { Link } from "@inertiajs/vue3";
import { Button } from "@/components/ui/button";
import {
    Card,
    CardContent,
    CardFooter,
    CardHeader,
    CardTitle,
} from "@/components/ui/card";
import CourseProgress from "./CourseProgress.vue";

defineProps({
    course: { type: Object, required: true },
});
</script>
<template>
    <Card>
        <CardHeader>
            <CardTitle>{{ course.title }}</CardTitle>
        </CardHeader>
        <CardContent>
            <CourseProgress :percent="course.progress" />
        </CardContent>
        <CardFooter>
            <Button as-child>
                <Link :href="`/courses/${course.id}`">
                    {{ course.progress > 0 ? "Continue" : "Start" }}
                </Link>
            </Button>
        </CardFooter>
    </Card>
</template>

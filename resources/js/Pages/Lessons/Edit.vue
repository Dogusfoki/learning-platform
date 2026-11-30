<script setup>
import LessonVideo from "@/components/LessonVideo.vue";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";
import {
    Card,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from "@/components/ui/card";
import { router, useForm } from "@inertiajs/vue3";
import { ref } from "vue";

const props = defineProps({
    lesson: Object,
    topic: Object,
});

const form = ref({
    title: props.lesson.title,
    content: props.lesson.content,
    video: null,
});

function submit() {
    const data = new FormData();
    data.append("title", form.value.title);
    data.append("content", form.value.content);
    data.append("_method", "PUT");

    if (form.value.video) {
        data.append("video", form.value.video);
    }

    router.post(`/lessons/${props.lesson.id}`, data, {
        onSuccess: () => {},
    });
}
</script>

<template>
    <div class="space-y-4">
        <Card class="mx-auto max-w-2xl">
            <CardHeader>
                <CardTitle>Edit lesson</CardTitle>
                <CardDescription>
                    Update the lesson details or replace the video.
                </CardDescription>
            </CardHeader>
            <CardContent>
                <form @submit.prevent="submit" class="space-y-4">
                    <div class="space-y-2">
                        <Label for="title">Title</Label>
                        <Input
                            id="title"
                            v-model="form.title"
                            type="text"
                            required
                        />
                    </div>
                    <div class="space-y-2">
                        <Label for="content">Content</Label>
                        <Textarea
                            id="content"
                            v-model="form.content"
                            required
                        />
                    </div>
                    <div class="space-y-2">
                        <Label for="video">Replace video (optional)</Label>
                        <Input
                            id="video"
                            type="file"
                            accept="video/mp4,video/webm,video/ogg,video/quicktime"
                            @change="form.video = $event.target.files[0]"
                        />
                    </div>

                    <div v-if="lesson.video_path">
                        <p class="text-sm text-muted-foreground mb-2">
                            Currently video:
                        </p>
                        <LessonVideo :lesson="lesson" />
                    </div>

                    <CardFooter class="flex justify-between px-0 pt-4">
                        <Button
                            type="button"
                            variant="outline"
                            @click="router.get(`/topics/${props.topic.id}`)"
                        >
                            Cancel</Button
                        >
                        <Button type="submit">Update lesson</Button>
                    </CardFooter>
                </form>
            </CardContent>
        </Card>
    </div>
</template>

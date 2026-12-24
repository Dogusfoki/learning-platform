<script setup>
import { Link, router } from "@inertiajs/vue3";
import { computed, ref } from "vue";
import { Button } from "@/components/ui/button";
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from "@/components/ui/table";
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from "@/components/ui/dialog";
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
    CardFooter,
    CardDescription,
} from "@/components/ui/card";
import { Input } from "@/components/ui/input";

const props = defineProps({
    courses: {
        type: Array,
        default: () => [],
    },
});

const topicForms = ref({});
const courseToDelete = ref(null);
const topicToDelete = ref(null);

const totalTopics = computed(() =>
    props.courses.reduce((sum, course) => sum + course.topics.length, 0),
);

function createTopic(course) {
    const title = topicForms.value[course.id]?.trim();

    if (!title) return;

    router.post(
        `/courses/${course.id}/topics`,
        { title },
        {
            preserveScroll: true,
            onSuccess: () => {
                topicForms.value[course.id] = "";
            },
        },
    );
}

function confirmDeleteCourse() {
    if (!courseToDelete.value) return;

    router.delete(`/courses/${courseToDelete.value.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            courseToDelete.value = null;
        },
    });
}

function openDeleteTopicDialog(topic) {
    topicToDelete.value = topic;
}

function closeDeleteTopicDialog() {
    topicToDelete.value = null;
}

function confirmDeleteTopic() {
    if (!topicToDelete.value) return;

    router.delete(`/topics/${topicToDelete.value.id}`, {
        preserveScroll: true,
        onSuccess: () => closeDeleteTopicDialog(),
    });
}
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle>Courses: {{ courses.length }}</CardTitle>
            <CardDescription>Topics: {{ totalTopics }}</CardDescription>
        </CardHeader>

        <CardContent>
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Title</TableHead>
                        <TableHead>Progress</TableHead>
                        <TableHead>Actions</TableHead>
                        <TableHead class="w-65">Topics</TableHead>
                    </TableRow>
                </TableHeader>

                <TableBody>
                    <TableRow v-if="courses.length === 0">
                        <TableCell
                            colspan="4"
                            class="py-10 text-center text-muted-foreground"
                        >
                            No courses yet.
                        </TableCell>
                    </TableRow>

                    <TableRow v-for="course in courses" :key="course.id">
                        <TableCell>{{ course.title }}</TableCell>

                        <TableCell>
                            <div class="flex items-center gap-2">
                                <div class="h-2 w-24 rounded bg-muted">
                                    <div
                                        class="h-2 rounded bg-primary"
                                        :style="{
                                            width: course.progress + '%',
                                        }"
                                    />
                                </div>
                                <span class="text-xs text-muted-foreground">
                                    {{ course.progress }}%
                                </span>
                            </div>
                        </TableCell>

                        <TableCell>
                            <div class="flex items-center gap-2">
                                <template v-if="course.can_manage">
                                    <Button as-child variant="outline">
                                        <Link
                                            :href="`/courses/${course.id}/edit`"
                                        >
                                            Edit
                                        </Link>
                                    </Button>

                                    <Button
                                        variant="destructive"
                                        @click="courseToDelete = course"
                                    >
                                        Delete
                                    </Button>
                                </template>

                                <span
                                    v-else
                                    class="text-xs text-muted-foreground"
                                >
                                    Read only
                                </span>
                            </div>
                        </TableCell>

                        <TableCell>
                            <div class="space-y-2">
                                <div
                                    v-if="course.topics.length"
                                    class="flex flex-wrap gap-1.5"
                                >
                                    <div
                                        v-for="topic in course.topics"
                                        :key="topic.id"
                                        class="inline-flex items-center gap-1 rounded-full border bg-muted px-2.5 py-0.5 text-xs font-medium text-muted-foreground"
                                    >
                                        <Link
                                            :href="`/topics/${topic.id}`"
                                            class="hover:text-accent-foreground"
                                        >
                                            {{ topic.title }}
                                        </Link>

                                        <Button
                                            v-if="course.can_manage"
                                            variant="ghost"
                                            size="sm"
                                            type="button"
                                            class="text-muted-foreground transition hover:text-destructive"
                                            @click="
                                                openDeleteTopicDialog(topic)
                                            "
                                        >
                                            X
                                        </Button>
                                    </div>
                                </div>

                                <form
                                    v-if="course.can_manage"
                                    class="flex items-center gap-2"
                                    @submit.prevent="createTopic(course)"
                                >
                                    <Input
                                        :id="`topic-title-${course.id}`"
                                        v-model="topicForms[course.id]"
                                        placeholder="New topic"
                                        class="h-8 text-sm"
                                    />

                                    <Button
                                        type="submit"
                                        variant="outline"
                                        size="sm"
                                    >
                                        Add
                                    </Button>
                                </form>
                            </div>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </CardContent>

        <CardFooter class="justify-end">
            <Button as-child>
                <Link href="/courses/create">Create Course</Link>
            </Button>
        </CardFooter>
    </Card>

    <!-- Delete course dialog -->
    <Dialog
        :open="courseToDelete !== null"
        @update:open="(open) => !open && (courseToDelete = null)"
    >
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Delete Course</DialogTitle>
                <DialogDescription>
                    Are you sure you want to delete
                    <span class="font-medium">{{ courseToDelete?.title }}</span
                    >?
                </DialogDescription>
            </DialogHeader>

            <DialogFooter>
                <Button variant="outline" @click="courseToDelete = null">
                    Cancel
                </Button>
                <Button variant="destructive" @click="confirmDeleteCourse">
                    Delete
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>

    <!-- Delete topic dialog -->
    <Dialog
        :open="topicToDelete !== null"
        @update:open="(open) => !open && closeDeleteTopicDialog()"
    >
        <DialogContent class="sm:max-w-md">
            <DialogHeader>
                <DialogTitle>Delete topic</DialogTitle>
                <DialogDescription>
                    Are you sure you want to delete
                    <span class="font-medium">{{ topicToDelete?.title }}</span
                    >?
                </DialogDescription>
            </DialogHeader>

            <DialogFooter>
                <Button variant="outline" @click="closeDeleteTopicDialog">
                    Cancel
                </Button>
                <Button variant="destructive" @click="confirmDeleteTopic">
                    Delete
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>

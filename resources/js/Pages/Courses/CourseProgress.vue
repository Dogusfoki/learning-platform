<script setup>
import { Progress } from "reka-ui/namespaced";

defineProps({
    percent: { type: Number, default: 0 },
});
</script>

<template>
    <div class="flex items-center gap-3">
        <Progress :model-value="percent" class="h-2" />
        <span class="w-12 text-right text-sm text-muted-foreground"
            >%{{ percent }}</span
        >
    </div>
</template>

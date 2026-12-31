<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import { stageNames } from '@/types/project';

const props = defineProps<{
    project: {
        id: number;
        name: string;
        description: string | null;
        current_stage: number;
        archived_at: string | null;
    };
}>();

const selectedStage = ref(props.project.current_stage - 1);
const workspaceStages = ['Discovery & Requirements', ...stageNames.slice(1)];
</script>

<template>
    <Head :title="project.name" />
    <Button as-child variant="outline">
        <Link href="/projects"><ArrowLeft aria-hidden="true" />Projects</Link>
    </Button>
    <header class="my-6 space-y-2">
        <h1 class="text-2xl font-semibold break-words">{{ project.name }}</h1>
        <p v-if="project.description" class="break-words text-text-secondary">{{ project.description }}</p>
        <p v-if="project.archived_at" class="text-sm text-text-secondary">
            This project is archived and its workspace is read-only. Restore it from Projects to continue working.
        </p>
    </header>
    <div class="grid gap-6 md:grid-cols-[300px_minmax(0,1fr)]">
        <nav aria-label="Workflow stages" class="min-w-0">
            <ol class="space-y-1">
                <li v-for="(stage, index) in workspaceStages" :key="stage">
                    <Button
                        variant="ghost"
                        class="h-auto min-h-11 w-full justify-start text-left whitespace-normal"
                        :class="{ 'bg-action-selected-surface text-action-selected-text': selectedStage === index }"
                        :aria-current="selectedStage === index ? 'step' : undefined"
                        @click="selectedStage = index"
                    >
                        <span class="shrink-0 text-text-secondary">{{ index + 1 }}.</span>{{ stage }}
                    </Button>
                </li>
            </ol>
        </nav>
        <Card class="min-w-0 gap-3 self-start p-6" aria-labelledby="stage-heading">
            <p class="text-sm text-text-secondary">Stage {{ selectedStage + 1 }} of {{ workspaceStages.length }}</p>
            <h2 id="stage-heading" class="text-xl font-semibold">{{ workspaceStages[selectedStage] }}</h2>
            <p class="text-sm text-text-secondary">Stage forms are not available yet.</p>
        </Card>
    </div>
</template>

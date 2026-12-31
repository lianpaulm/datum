<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, Check, Folder } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { stageNames } from '@/types/project';
import DiscoveryRequirements from './DiscoveryRequirements.vue';
import type { Requirement } from './discovery';

const props = defineProps<{
    project: {
        id: number;
        name: string;
        current_stage: number;
        archived_at: string | null;
    };
    brief: Record<'problem_statement' | 'objectives' | 'target_users' | 'scope', string | null> | null;
    requirements: Requirement[];
    completedStages: number[];
}>();

const fields = [
    {
        key: 'problem_statement',
        label: 'Problem statement',
        help: 'Describe the problem and why it matters.',
        placeholder: 'What isn’t working today?',
    },
    {
        key: 'objectives',
        label: 'Project objectives',
        help: 'List the outcomes that would make this project a success.',
        placeholder: 'What should the first release achieve?',
    },
    {
        key: 'target_users',
        label: 'Target users',
        help: 'Identify the people who will use this.',
        placeholder: 'Who are you building for?',
    },
    {
        key: 'scope',
        label: 'Project scope',
        help: 'Set the boundaries for this release.',
        placeholder: 'What is in scope? What can wait?',
    },
] as const;

const brief = useForm({
    problem_statement: props.brief?.problem_statement ?? '',
    objectives: props.brief?.objectives ?? '',
    target_users: props.brief?.target_users ?? '',
    scope: props.brief?.scope ?? '',
});
const completion = useForm<{ completion?: string }>({});
const workspaceStages = ['Discovery & Requirements', ...stageNames.slice(1)];
const selectedStage = ref(props.project.current_stage);
watch(
    () => props.project.current_stage,
    (stage) => {
        selectedStage.value = stage;
    },
);

const tabs = [
    { key: 'brief', label: 'Project brief' },
    { key: 'requirements', label: 'Requirements' },
] as const;
const activeTab = ref<'brief' | 'requirements'>('brief');
const completed = computed(() => props.completedStages.includes(1));
const readOnly = computed(() => Boolean(props.project.archived_at) || completed.value);
const progress = computed(() => Math.round((100 * props.completedStages.length) / workspaceStages.length));
const projectUrl = computed(() => `/projects/${props.project.id}`);

function saveBrief() {
    completion.clearErrors();
    brief.put(`${projectUrl.value}/brief`, { preserveScroll: true });
}

function completeStage() {
    completion.post(`${projectUrl.value}/stages/1/complete`, { preserveScroll: true });
}
</script>

<template>
    <Head :title="project.name" />
    <div class="grid min-h-[calc(100svh-4rem)] md:grid-cols-[var(--spacing-project-sidebar)_minmax(0,1fr)]">
        <aside class="min-w-0 border-b bg-sidebar px-4 py-5 md:border-r md:border-b-0 md:px-6">
            <Button as-child variant="ghost" class="mb-3 text-text-secondary">
                <Link href="/projects"><ArrowLeft aria-hidden="true" />Back to Projects</Link>
            </Button>
            <div class="mb-5 flex items-center gap-3">
                <span
                    class="grid size-10 shrink-0 place-items-center rounded-md border border-accent-project-border bg-accent-project-surface text-accent-project-icon"
                    ><Folder class="size-5" aria-hidden="true"
                /></span>
                <div class="min-w-0">
                    <p class="font-semibold break-words">{{ project.name }}</p>
                    <p class="text-sm text-text-secondary">Personal Project Workflow</p>
                </div>
            </div>
            <div class="space-y-2 border-b pb-4">
                <div class="flex justify-between gap-2 text-sm text-text-secondary">
                    <span>Workflow progress</span><span>{{ progress }}%</span>
                </div>
                <div class="flex gap-1" role="progressbar" aria-label="Workflow progress" :aria-valuenow="progress">
                    <span
                        v-for="stage in workspaceStages.length"
                        :key="stage"
                        class="h-1.5 flex-1 rounded-full"
                        :class="stage <= completedStages.length ? 'bg-progress-completed' : 'bg-progress-track'"
                    />
                </div>
            </div>
            <nav aria-label="Workflow stages" class="mt-4">
                <p class="mb-2 text-sm font-medium text-text-secondary">Workflow stages</p>
                <ol class="grid grid-cols-1 gap-1 sm:grid-cols-2 md:grid-cols-1">
                    <li v-for="(stage, index) in workspaceStages" :key="stage">
                        <Button
                            variant="ghost"
                            class="h-auto min-h-11 w-full justify-start border border-transparent text-left whitespace-normal"
                            :class="{
                                'border-action-selected-border bg-action-selected-surface text-action-selected-text':
                                    selectedStage === index + 1,
                            }"
                            :aria-current="selectedStage === index + 1 ? 'step' : undefined"
                            @click="selectedStage = index + 1"
                        >
                            <Check
                                v-if="completedStages.includes(index + 1)"
                                aria-label="Completed"
                                class="text-status-success-text"
                            />
                            <span v-else class="size-4 shrink-0 rounded-full border bg-background" aria-hidden="true" />
                            {{ stage }}
                        </Button>
                    </li>
                </ol>
            </nav>
        </aside>

        <div class="flex min-w-0 flex-col bg-background">
            <section class="mx-auto w-full max-w-workspace-content flex-1 px-4 py-8 sm:px-8 lg:px-12">
                <div class="mb-3 flex flex-wrap items-center gap-3 text-sm text-text-secondary">
                    <span>Stage {{ String(selectedStage).padStart(2, '0') }} of 09</span>
                    <span
                        v-if="completedStages.includes(selectedStage)"
                        class="rounded-md bg-status-success-surface px-2 py-1 text-status-success-text"
                        >Completed</span
                    >
                </div>
                <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">
                    {{ workspaceStages[selectedStage - 1] }}
                </h1>
                <p v-if="project.archived_at" class="mt-2 text-sm text-text-secondary">
                    This project is archived and read-only.
                </p>
                <template v-if="selectedStage === 1">
                    <p class="mt-2 text-sm text-text-secondary">
                        Define the problem, who you’re building for, and what the first release should cover.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-4 border-b" role="group" aria-label="Discovery sections">
                        <Button
                            v-for="tab in tabs"
                            :key="tab.key"
                            variant="ghost"
                            class="rounded-none border-b-2 border-transparent px-1"
                            :class="{
                                'border-b-action-selected-text text-action-selected-text': activeTab === tab.key,
                            }"
                            :aria-pressed="activeTab === tab.key"
                            @click="activeTab = tab.key"
                            >{{ tab.label }}</Button
                        >
                    </div>
                    <form v-show="activeTab === 'brief'" id="project-brief" class="mt-8" @submit.prevent="saveBrief">
                        <h2 class="mb-6 text-lg font-semibold">Project brief</h2>
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div
                                v-for="(field, index) in fields"
                                :key="field.key"
                                class="space-y-2"
                                :class="{ 'sm:col-span-2': index < 2 }"
                            >
                                <Label :for="field.key">{{ field.label }}</Label>
                                <p :id="`${field.key}-help`" class="text-sm text-text-secondary">{{ field.help }}</p>
                                <Textarea
                                    :id="field.key"
                                    v-model="brief[field.key]"
                                    :placeholder="field.placeholder"
                                    :readonly="readOnly || brief.processing"
                                    :aria-invalid="Boolean(brief.errors[field.key])"
                                    :aria-describedby="`${field.key}-help ${brief.errors[field.key] ? field.key + '-error' : ''}`"
                                />
                                <p
                                    v-if="brief.errors[field.key]"
                                    :id="`${field.key}-error`"
                                    class="text-sm text-destructive"
                                    role="alert"
                                >
                                    {{ brief.errors[field.key] }}
                                </p>
                            </div>
                        </div>
                    </form>
                    <DiscoveryRequirements
                        v-if="activeTab === 'requirements'"
                        :project-url="projectUrl"
                        :requirements="requirements"
                        :read-only="readOnly"
                        @saved="completion.clearErrors()"
                    />
                </template>
                <p v-else class="mt-3 text-sm text-text-secondary">Stage forms are not available yet.</p>
            </section>
            <footer v-if="selectedStage === 1 && !readOnly" class="mt-auto border-t bg-surface-subtle">
                <div class="mx-auto w-full max-w-workspace-content px-4 py-4 sm:px-8 lg:px-12">
                    <p v-if="completion.errors.completion" role="alert" class="mb-3 text-sm text-destructive">
                        {{ completion.errors.completion }}
                    </p>
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <p class="text-sm text-text-secondary" role="status">
                            {{
                                brief.isDirty
                                    ? 'Unsaved brief changes'
                                    : brief.recentlySuccessful
                                      ? 'Project brief saved'
                                      : ''
                            }}
                        </p>
                        <div class="ml-auto flex flex-wrap gap-2">
                            <Button
                                v-if="activeTab === 'brief'"
                                type="submit"
                                form="project-brief"
                                variant="outline"
                                :disabled="!brief.isDirty || brief.processing || completion.processing"
                                >Save brief</Button
                            >
                            <Button
                                :disabled="brief.isDirty || brief.processing || completion.processing"
                                @click="completeStage"
                                >Complete &amp; Continue <ArrowRight aria-hidden="true"
                            /></Button>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
</template>

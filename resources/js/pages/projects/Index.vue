<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ArrowDownWideNarrow, Folder, LayoutGrid, List, Search, X } from '@lucide/vue';
import { onKeyStroke } from '@vueuse/core';
import { computed, ref, useTemplateRef } from 'vue';
import NewProjectDialog from '@/components/NewProjectDialog.vue';
import ProjectCard from '@/components/ProjectCard.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { projectStatuses } from '@/types/project';
import type { Project, ProjectStatus } from '@/types/project';

const props = defineProps<{ projects: Project[] }>();
const search = ref('');
const status = ref<ProjectStatus | 'all'>('all');
const view = ref<'grid' | 'list'>('grid');
const sort = ref<'updated' | 'name'>('updated');
const searchInput = useTemplateRef('searchInput');
onKeyStroke('/', (event) => {
    if (
        event.ctrlKey ||
        event.metaKey ||
        event.altKey ||
        (event.target instanceof HTMLElement &&
            event.target.closest('[role="dialog"], input, textarea, [contenteditable], [role="combobox"]'))
    )
        return;
    event.preventDefault();
    searchInput.value?.$el.focus();
});
const visible = computed(() => {
    const needle = search.value.trim().toLowerCase();
    const results = props.projects.filter(
        (p) => (status.value === 'all' || p.status === status.value) && p.name.toLowerCase().includes(needle),
    );
    return sort.value === 'name' ? results.sort((a, b) => a.name.localeCompare(b.name)) : results;
});
function clearSearch() {
    search.value = '';
    searchInput.value?.$el.focus();
}
function clearFilters() {
    search.value = '';
    status.value = 'all';
}
</script>

<template>
    <Head title="Projects" />
    <header class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl leading-tight font-semibold tracking-tight sm:text-[32px]">Projects</h1>
            <p class="mt-2 text-[15px] text-text-secondary">
                Manage your software projects from requirements to deployment.
            </p>
        </div>
        <NewProjectDialog @created="clearFilters" />
    </header>

    <div class="mt-8 flex flex-wrap items-center gap-2 border-b border-border-subtle pb-4">
        <div class="relative w-full sm:w-80">
            <Search
                class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-icon-neutral"
                aria-hidden="true"
            />
            <Input
                ref="searchInput"
                v-model="search"
                type="search"
                aria-label="Search projects"
                placeholder="Search projects…"
                class="px-10 [&::-webkit-search-cancel-button]:hidden"
            />
            <Button
                v-if="search"
                type="button"
                variant="ghost"
                size="icon"
                aria-label="Clear search"
                class="absolute top-1/2 right-1.5 -translate-y-1/2 text-text-secondary"
                @click="clearSearch"
            >
                <X aria-hidden="true" class="size-4" />
            </Button>
            <kbd
                v-else
                aria-hidden="true"
                class="pointer-events-none absolute top-1/2 right-3 -translate-y-1/2 rounded border bg-surface-subtle px-1.5 text-xs text-text-secondary"
                >/</kbd
            >
        </div>
        <Select v-model="status">
            <SelectTrigger aria-label="Filter by status"><SelectValue /></SelectTrigger>
            <SelectContent>
                <SelectItem value="all">All statuses</SelectItem>
                <SelectItem v-for="(label, key) in projectStatuses" :key="key" :value="key">{{ label }}</SelectItem>
            </SelectContent>
        </Select>
        <div
            role="group"
            aria-label="Project view"
            class="ml-auto flex min-h-11 items-center gap-1 rounded-md border bg-card p-0.5"
        >
            <Button
                v-for="mode in ['grid', 'list'] as const"
                :key="mode"
                size="icon"
                variant="ghost"
                :aria-label="mode + ' view'"
                :aria-pressed="view === mode"
                class="aria-pressed:bg-accent aria-pressed:text-accent-foreground"
                @click="view = mode"
            >
                <component :is="mode === 'grid' ? LayoutGrid : List" aria-hidden="true" />
            </Button>
        </div>
    </div>

    <section aria-labelledby="projects-heading">
        <div class="flex min-h-16 flex-wrap items-center justify-between gap-2 py-2">
            <h2 id="projects-heading" class="flex items-center gap-2 text-sm font-semibold">
                All projects
                <span class="rounded-md border bg-surface-neutral px-2 text-xs leading-5 text-text-secondary">{{
                    visible.length
                }}</span>
            </h2>
            <Select v-model="sort">
                <SelectTrigger aria-label="Sort projects" class="border-0 bg-transparent text-text-secondary"
                    ><ArrowDownWideNarrow class="size-4" /><SelectValue
                /></SelectTrigger>
                <SelectContent
                    ><SelectItem value="updated">Last updated</SelectItem
                    ><SelectItem value="name">Name</SelectItem></SelectContent
                >
            </Select>
        </div>
        <ul
            v-if="visible.length"
            :class="
                view === 'grid' ? 'grid gap-4 md:grid-cols-2' : 'divide-y overflow-hidden rounded-lg border bg-card'
            "
        >
            <li v-for="project in visible" :key="project.id" class="grid min-w-0">
                <ProjectCard :project="project" :list="view === 'list'" />
            </li>
        </ul>
        <div
            v-else
            class="grid justify-items-center gap-3 rounded-lg border border-dashed bg-card px-4 py-11 text-center"
        >
            <span
                class="mb-1 grid size-12 place-items-center rounded-lg border border-action-selected-border bg-action-selected-surface text-action-selected-text"
            >
                <Folder class="size-5" aria-hidden="true" />
            </span>
            <h3 class="text-lg font-semibold">
                {{ projects.length ? 'No matching projects' : 'Start your first project' }}
            </h3>
            <p v-if="!projects.length" class="mb-2 max-w-sm text-sm leading-5 text-muted-foreground">
                Plan your software project from discovery to deployment.
            </p>
            <Button v-if="projects.length" variant="outline" @click="clearFilters">Clear filters</Button>
            <NewProjectDialog v-else @created="clearFilters" />
        </div>
    </section>
</template>

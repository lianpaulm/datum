<script setup lang="ts">
import { router, Link } from '@inertiajs/vue3';
import { Archive, ArrowRight, Clock3, MoreHorizontal, Pencil, RotateCcw, Trash2, Workflow } from '@lucide/vue';
import { computed, ref, useTemplateRef } from 'vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import NewProjectDialog from '@/components/NewProjectDialog.vue';
import { iconColor, projectHoverColor, projectIcons, resolveIcon } from '@/lib/projectIcons';
import { projectStatuses, stageNames } from '@/types/project';
import type { Project } from '@/types/project';

const props = defineProps<{ project: Project; list?: boolean }>();
const icon = computed(() => resolveIcon(props.project.icon));
const editDialog = useTemplateRef<InstanceType<typeof NewProjectDialog>>('editDialog');
const confirmDelete = ref(false);
function changeArchive() {
    router.patch(
        `/projects/${props.project.id}/${props.project.status === 'archived' ? 'restore' : 'archive'}`,
        {},
        { preserveScroll: true },
    );
}
function deleteProject() {
    router.delete(`/projects/${props.project.id}`, {
        onSuccess: () => {
            confirmDelete.value = false;
        },
    });
}
const barColors = {
    'in-progress': 'bg-progress-active',
    completed: 'bg-progress-completed',
    archived: 'bg-progress-archived',
};
const dateFormat = new Intl.DateTimeFormat('en-US', {
    month: 'short',
    day: 'numeric',
    year: 'numeric',
    timeZone: 'UTC',
});
</script>

<template>
    <Card
        :class="[
            projectHoverColor(icon),
            'group relative transition-colors',
            list
                ? 'grid min-w-0 items-center gap-4 rounded-none border-x-0 border-t-0 px-5 py-4 lg:grid-cols-[minmax(0,1fr)_9rem_8rem_auto]'
                : 'min-w-0 gap-0 overflow-hidden py-0',
        ]"
    >
        <Link
            :href="`/projects/${project.id}`"
            class="absolute inset-0 z-0 rounded-[inherit] focus-visible:outline-2 focus-visible:outline-offset-[-3px] focus-visible:outline-ring"
            :aria-label="`Open ${project.name}`"
        />
        <div :class="list ? 'contents' : 'flex flex-1 flex-col gap-4 p-5'">
            <div
                :class="list ? 'grid min-w-0 grid-cols-[auto_minmax(0,1fr)] items-start gap-x-3.5 gap-y-2' : 'contents'"
            >
                <div :class="list ? 'contents' : 'flex items-start gap-3'">
                    <span
                        :class="[
                            'grid size-11 shrink-0 place-items-center rounded-lg border',
                            list && 'row-span-2',
                            iconColor(icon),
                        ]"
                    >
                        <component :is="projectIcons[icon]" class="size-5" aria-hidden="true" />
                    </span>
                    <div class="min-w-0">
                        <h3 class="text-base font-semibold break-words">{{ project.name }}</h3>
                        <p v-if="project.description" class="line-clamp-2 text-sm break-words text-text-secondary">
                            {{ project.description }}
                        </p>
                    </div>
                </div>
                <p class="flex items-center gap-2 text-sm text-text-secondary">
                    <Workflow class="size-4" aria-hidden="true" />Personal Project Workflow
                </p>
            </div>
            <div class="space-y-2" :class="{ 'mt-auto': !list }">
                <div class="flex justify-between gap-2 text-sm">
                    <span class="font-medium">{{ stageNames[project.current_stage - 1] }}</span>
                    <span class="text-text-secondary">{{ project.progress }}%</span>
                </div>
                <div
                    role="progressbar"
                    aria-label="Workflow progress"
                    :aria-valuenow="project.progress"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    class="flex gap-1"
                >
                    <span
                        v-for="n in stageNames.length"
                        :key="n"
                        :class="[
                            'h-1.5 flex-1 rounded-full',
                            n <= project.resolved_stages ? barColors[project.status] : 'bg-progress-track',
                        ]"
                    />
                </div>
            </div>
        </div>
        <div
            :class="
                list
                    ? 'flex flex-wrap items-center justify-between gap-3 lg:contents'
                    : 'flex items-center justify-between gap-2 border-t bg-surface-card-footer px-5 py-3'
            "
        >
            <time
                v-if="project.updated_at"
                :datetime="project.updated_at"
                :class="{ 'order-last': list }"
                class="flex items-center gap-2 text-sm text-text-secondary"
            >
                <Clock3 class="size-4" aria-hidden="true" />{{ dateFormat.format(new Date(project.updated_at)) }}
            </time>
            <Badge :class="{ 'ml-auto': !list }" :variant="project.status">{{ projectStatuses[project.status] }}</Badge>
        </div>
        <DropdownMenu>
            <DropdownMenuTrigger as-child>
                <Button
                    variant="ghost"
                    size="icon"
                    :aria-label="`Actions for ${project.name}`"
                    :class="list ? 'relative z-10 lg:col-start-4 lg:row-start-1' : 'absolute top-3 right-3 z-10'"
                >
                    <MoreHorizontal aria-hidden="true" />
                </Button>
            </DropdownMenuTrigger>
            <DropdownMenuContent align="end" class="z-50 w-48" @click.stop>
                <DropdownMenuItem as-child
                    ><Link :href="`/projects/${project.id}`"
                        ><ArrowRight aria-hidden="true" />Open project</Link
                    ></DropdownMenuItem
                >
                <DropdownMenuItem @select="editDialog?.openDialog()"
                    ><Pencil aria-hidden="true" />Edit project</DropdownMenuItem
                >
                <DropdownMenuItem @select="changeArchive"
                    ><component :is="project.status === 'archived' ? RotateCcw : Archive" aria-hidden="true" />{{
                        project.status === 'archived' ? 'Restore project' : 'Archive project'
                    }}</DropdownMenuItem
                >
                <DropdownMenuItem
                    v-if="project.status === 'archived'"
                    variant="destructive"
                    @select="confirmDelete = true"
                    ><Trash2 aria-hidden="true" />Delete permanently</DropdownMenuItem
                >
            </DropdownMenuContent>
        </DropdownMenu>
    </Card>
    <NewProjectDialog ref="editDialog" :project="project" triggerless />
    <Dialog :open="confirmDelete" @update:open="confirmDelete = $event">
        <DialogContent class="sm:max-w-md">
            <DialogHeader
                ><DialogTitle>Delete project permanently?</DialogTitle
                ><DialogDescription
                    >{{ project.name }} and its workflow history will be deleted. This cannot be
                    undone.</DialogDescription
                ></DialogHeader
            >
            <DialogFooter
                ><Button variant="outline" @click="confirmDelete = false">Cancel</Button
                ><Button variant="destructive" @click="deleteProject">Delete permanently</Button></DialogFooter
            >
        </DialogContent>
    </Dialog>
</template>

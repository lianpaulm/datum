<script setup lang="ts">
import {
    Archive,
    BriefcaseBusiness,
    Calendar,
    ChartColumn,
    ChartPie,
    Clock3,
    Code,
    CreditCard,
    Database,
    DollarSign,
    Folder,
    Globe,
    Layers,
    Package,
    ShoppingCart,
    Ticket,
    TrendingUp,
    Wallet,
    Workflow,
} from '@lucide/vue';
import type { LucideIcon } from '@lucide/vue';
import { computed } from 'vue';
import { Badge } from '@/components/ui/badge';
import { Card } from '@/components/ui/card';
import { projectStatuses, stageNames } from '@/types/project';
import type { Project } from '@/types/project';

const props = defineProps<{ project: Project }>();
const categoryStyles = {
    project: 'bg-accent-project-surface border-accent-project-border text-accent-project-icon',
    technical: 'bg-accent-blue-surface border-accent-blue-border text-accent-blue-icon',
    finance: 'bg-accent-green-surface border-accent-green-border text-accent-green-icon',
    portfolio: 'bg-accent-warm-surface border-accent-warm-border text-accent-warm-text',
};
const icons: Record<string, [LucideIcon, keyof typeof categoryStyles]> = {
    folder: [Folder, 'project'],
    package: [Package, 'project'],
    layers: [Layers, 'project'],
    calendar: [Calendar, 'project'],
    code: [Code, 'technical'],
    database: [Database, 'technical'],
    ticket: [Ticket, 'technical'],
    globe: [Globe, 'portfolio'],
    briefcase: [BriefcaseBusiness, 'portfolio'],
    archive: [Archive, 'portfolio'],
    wallet: [Wallet, 'finance'],
    'credit-card': [CreditCard, 'finance'],
    'shopping-cart': [ShoppingCart, 'finance'],
    'dollar-sign': [DollarSign, 'finance'],
    'pie-chart': [ChartPie, 'finance'],
    'bar-chart': [ChartColumn, 'finance'],
    'trending-up': [TrendingUp, 'finance'],
};
const icon = computed(() =>
    props.project.icon && Object.hasOwn(icons, props.project.icon) ? icons[props.project.icon] : icons.folder,
);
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
    <Card class="min-w-0 gap-0 overflow-hidden py-0">
        <div class="flex flex-1 flex-col gap-4 p-5">
            <div class="flex items-start gap-3">
                <span :class="['grid size-11 shrink-0 place-items-center rounded-lg border', categoryStyles[icon[1]]]">
                    <component :is="icon[0]" class="size-5" aria-hidden="true" />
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
            <div class="mt-auto space-y-2">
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
        <div class="flex items-center justify-between gap-2 border-t bg-surface-card-footer px-5 py-3">
            <time
                v-if="project.updated_at"
                :datetime="project.updated_at"
                class="flex items-center gap-2 text-sm text-text-secondary"
            >
                <Clock3 class="size-4" aria-hidden="true" />{{ dateFormat.format(new Date(project.updated_at)) }}
            </time>
            <Badge class="ml-auto" :variant="project.status">{{ projectStatuses[project.status] }}</Badge>
        </div>
    </Card>
</template>

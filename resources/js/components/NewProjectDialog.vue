<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ArrowRight, ChevronDown, Layers, Plus } from '@lucide/vue';
import { PopoverContent, PopoverPortal, PopoverRoot, PopoverTrigger } from 'reka-ui';
import { computed, ref } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { iconNames, matchesIcon, projectIcons, resolveIcon } from '@/lib/projectIcons';
import type { ProjectIcon } from '@/lib/projectIcons';
import type { Project } from '@/types/project';

const props = defineProps<{ project?: Project; triggerless?: boolean }>();
const emit = defineEmits<{ created: [] }>();
const open = ref(false);
const picking = ref(false);
const query = ref('');
const results = computed(() => iconNames.filter((name) => matchesIcon(name, query.value)));
const form = useForm<{ name: string; description: string; icon: ProjectIcon }>({
    name: '',
    description: '',
    icon: 'folder',
});
defineExpose({ openDialog: () => changeOpen(true) });

function resetDialog() {
    open.value = false;
    picking.value = false;
    query.value = '';
    form.reset();
    form.clearErrors();
}
function changeOpen(value: boolean) {
    if (value) {
        form.name = props.project?.name ?? '';
        form.description = props.project?.description ?? '';
        form.icon = resolveIcon(props.project?.icon ?? null);
        open.value = true;
    } else if (!form.processing) resetDialog();
}
function submit() {
    if (form.processing) return;
    const options = {
        preserveScroll: true,
        onSuccess: () => {
            resetDialog();
            emit('created');
        },
    };
    if (props.project) form.put(`/projects/${props.project.id}`, options);
    else form.post('/projects', options);
}
function changePicker(value: boolean) {
    picking.value = value;
    query.value = '';
}
function chooseIcon(icon: ProjectIcon) {
    form.icon = icon;
    changePicker(false);
}
</script>

<template>
    <Dialog :open="open" @update:open="changeOpen">
        <DialogTrigger v-if="!triggerless" as-child
            ><Button><Plus aria-hidden="true" />New Project</Button></DialogTrigger
        >
        <DialogContent class="sm:max-w-[480px]">
            <DialogHeader class="text-left">
                <DialogTitle class="text-2xl font-semibold">{{ project ? 'Edit project' : 'New project' }}</DialogTitle>
                <DialogDescription>{{
                    project ? 'Update this project’s details.' : 'Start with a name and a short description.'
                }}</DialogDescription>
            </DialogHeader>
            <form class="grid gap-4" @submit.prevent="submit">
                <div class="grid gap-2">
                    <Label for="project-name">Project name</Label>
                    <div class="flex gap-2">
                        <PopoverRoot :open="picking" @update:open="changePicker">
                            <PopoverTrigger as-child>
                                <Button
                                    type="button"
                                    variant="outline"
                                    class="gap-1 px-2"
                                    :aria-label="'Choose project icon: ' + form.icon"
                                    :aria-invalid="!!form.errors.icon"
                                    :aria-describedby="form.errors.icon ? 'icon-error' : undefined"
                                >
                                    <component :is="projectIcons[form.icon]" aria-hidden="true" /><ChevronDown
                                        class="size-3"
                                        aria-hidden="true"
                                    />
                                </Button>
                            </PopoverTrigger>
                            <PopoverPortal>
                                <PopoverContent
                                    align="start"
                                    :side-offset="4"
                                    :collision-padding="12"
                                    aria-label="Choose an icon"
                                    class="z-50 grid max-h-[var(--reka-popover-content-available-height)] w-72 max-w-[calc(100vw-2rem)] gap-2 overflow-y-auto rounded-md border bg-popover p-3 text-popover-foreground shadow-md"
                                >
                                    <Label for="project-icon-search">Choose an icon</Label>
                                    <Input
                                        id="project-icon-search"
                                        v-model="query"
                                        type="search"
                                        placeholder="Search icons…"
                                    />
                                    <p v-if="query.trim()" role="status" class="text-xs text-muted-foreground">
                                        {{ results.length }} {{ results.length === 1 ? 'icon' : 'icons' }}
                                    </p>
                                    <div class="grid max-h-40 grid-cols-5 gap-1 overflow-y-auto p-1">
                                        <Button
                                            v-for="icon in results"
                                            :key="icon"
                                            type="button"
                                            size="icon"
                                            variant="outline"
                                            class="w-full"
                                            :class="
                                                form.icon === icon
                                                    ? 'border-action-selected-border bg-accent text-accent-foreground hover:bg-accent'
                                                    : 'text-muted-foreground'
                                            "
                                            :aria-label="icon"
                                            :title="icon"
                                            :aria-pressed="form.icon === icon"
                                            @click="chooseIcon(icon)"
                                        >
                                            <component :is="projectIcons[icon]" aria-hidden="true" />
                                        </Button>
                                    </div>
                                </PopoverContent>
                            </PopoverPortal>
                        </PopoverRoot>
                        <Input
                            id="project-name"
                            v-model="form.name"
                            required
                            maxlength="255"
                            placeholder="e.g. Inventa"
                            :aria-invalid="!!form.errors.name"
                            :aria-describedby="form.errors.name ? 'name-error' : undefined"
                        />
                    </div>
                    <InputError v-if="form.errors.name" id="name-error" :message="form.errors.name" />
                    <InputError v-if="form.errors.icon" id="icon-error" :message="form.errors.icon" />
                </div>
                <div class="grid gap-2">
                    <Label for="project-description">Description (optional)</Label>
                    <Textarea
                        id="project-description"
                        v-model="form.description"
                        class="min-h-20"
                        placeholder="What are you building?"
                        :aria-invalid="!!form.errors.description"
                        :aria-describedby="form.errors.description ? 'description-error' : undefined"
                    />
                    <InputError
                        v-if="form.errors.description"
                        id="description-error"
                        :message="form.errors.description"
                    />
                </div>
                <div class="flex items-center gap-3 rounded-md border bg-surface-subtle p-3">
                    <Layers class="size-5 text-muted-foreground" aria-hidden="true" />
                    <div>
                        <p class="text-sm font-medium">Personal Project Workflow</p>
                        <p class="text-xs text-muted-foreground">9 workflow stages</p>
                    </div>
                </div>
                <DialogFooter>
                    <Button type="button" variant="outline" :disabled="form.processing" @click="resetDialog"
                        >Cancel</Button
                    >
                    <Button type="submit" :disabled="form.processing"
                        >{{ project ? 'Save changes' : 'Create project' }} <ArrowRight aria-hidden="true"
                    /></Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>

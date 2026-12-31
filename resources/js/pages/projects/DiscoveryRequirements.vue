<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Pencil, Plus, Trash2 } from '@lucide/vue';
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import type { Requirement, RequirementType } from './discovery';

const props = defineProps<{ projectUrl: string; requirements: Requirement[]; readOnly: boolean }>();
const emit = defineEmits<{ saved: [] }>();
const groups = [
    {
        type: 'functional',
        title: 'Functional Requirements',
        help: 'What the system must do.',
        empty: 'No functional requirements yet.',
    },
    {
        type: 'non_functional',
        title: 'Non-functional Requirements',
        help: 'How well the system must work.',
        empty: 'No non-functional requirements yet.',
    },
    {
        type: 'business_rule',
        title: 'Business Rules',
        help: 'Policies and constraints the system must enforce.',
        empty: 'No business rules yet.',
    },
] as const;

const editorOpen = ref(false);
const editingId = ref<number | null>(null);
const editor = useForm({ type: 'functional' as RequirementType, description: '' });
const deleting = ref<Requirement | null>(null);
const removal = useForm({});

function openEditor(type: RequirementType, requirement?: Requirement) {
    editingId.value = requirement?.id ?? null;
    editor.type = type;
    editor.description = requirement?.description ?? '';
    editor.clearErrors();
    editorOpen.value = true;
}

function saveRequirement() {
    const url = `${props.projectUrl}/requirements`;
    const options = {
        preserveScroll: true,
        onSuccess: () => {
            editorOpen.value = false;
            emit('saved');
        },
    };
    if (editingId.value === null) {
        editor.post(url, options);
    } else {
        editor.patch(`${url}/${editingId.value}`, options);
    }
}

function deleteRequirement() {
    if (!deleting.value) return;
    removal.delete(`${props.projectUrl}/requirements/${deleting.value.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            deleting.value = null;
            emit('saved');
        },
    });
}
</script>

<template>
    <div class="mt-8 space-y-6">
        <section v-for="group in groups" :key="group.type" :aria-labelledby="`${group.type}-heading`">
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 :id="`${group.type}-heading`" class="font-semibold">{{ group.title }}</h2>
                    <p class="mt-1 text-sm text-text-secondary">{{ group.help }}</p>
                </div>
                <Button
                    v-if="!readOnly"
                    variant="outline"
                    :aria-label="`Add to ${group.title}`"
                    @click="openEditor(group.type)"
                >
                    <Plus aria-hidden="true" />Add
                </Button>
            </div>
            <ul v-if="requirements.some((item) => item.type === group.type)" class="divide-y rounded-md border">
                <li
                    v-for="item in requirements.filter((item) => item.type === group.type)"
                    :key="item.id"
                    class="flex items-center gap-2 px-3 py-2"
                >
                    <p class="min-w-0 flex-1 text-sm break-words whitespace-pre-wrap">{{ item.description }}</p>
                    <template v-if="!readOnly">
                        <Button
                            variant="ghost"
                            size="icon"
                            aria-label="Edit requirement"
                            @click="openEditor(group.type, item)"
                            ><Pencil aria-hidden="true"
                        /></Button>
                        <Button variant="ghost" size="icon" aria-label="Delete requirement" @click="deleting = item"
                            ><Trash2 aria-hidden="true"
                        /></Button>
                    </template>
                </li>
            </ul>
            <p v-else class="rounded-md border px-3 py-3 text-sm text-text-secondary">{{ group.empty }}</p>
        </section>

        <Dialog v-model:open="editorOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ editingId === null ? 'Add requirement' : 'Edit requirement' }}</DialogTitle>
                    <DialogDescription>{{
                        groups.find((group) => group.type === editor.type)?.title
                    }}</DialogDescription>
                </DialogHeader>
                <form class="space-y-4" @submit.prevent="saveRequirement">
                    <div class="space-y-2">
                        <Label for="requirement-description">Description</Label>
                        <Textarea
                            id="requirement-description"
                            v-model="editor.description"
                            :readonly="editor.processing"
                            :aria-invalid="Boolean(editor.errors.description)"
                            :aria-describedby="editor.errors.description ? 'requirement-error' : undefined"
                        />
                        <p
                            v-if="editor.errors.description || editor.errors.type"
                            id="requirement-error"
                            role="alert"
                            class="text-sm text-destructive"
                        >
                            {{ editor.errors.description || editor.errors.type }}
                        </p>
                    </div>
                    <DialogFooter>
                        <Button
                            type="button"
                            variant="outline"
                            :disabled="editor.processing"
                            @click="editorOpen = false"
                            >Cancel</Button
                        >
                        <Button type="submit" :disabled="editor.processing">Save requirement</Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <Dialog
            :open="deleting !== null"
            @update:open="
                (open) => {
                    if (!open) deleting = null;
                }
            "
        >
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Delete requirement?</DialogTitle>
                    <DialogDescription>This removes the requirement from the project.</DialogDescription>
                </DialogHeader>
                <DialogFooter>
                    <Button variant="outline" :disabled="removal.processing" @click="deleting = null">Cancel</Button>
                    <Button variant="destructive" :disabled="removal.processing" @click="deleteRequirement"
                        >Delete requirement</Button
                    >
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </div>
</template>

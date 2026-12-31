<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { ChevronDown, LogOut, UserRound } from '@lucide/vue';
import { computed } from 'vue';
import ThemeToggle from '@/components/ThemeToggle.vue';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';

const page = usePage();
const workspace = computed(() => page.component === 'projects/Show');
const workspaceProject = computed(() => (page.props.project as { name: string } | undefined)?.name);
const name = computed(() => page.props.auth.user?.name ?? '');
const initials = computed(() =>
    name.value
        .trim()
        .split(/\s+/)
        .slice(0, 2)
        .map((part) => part.charAt(0))
        .join('')
        .toUpperCase(),
);
</script>

<template>
    <div class="min-h-svh bg-surface-workspace text-foreground">
        <header class="border-b bg-surface-default">
            <div
                class="mx-auto flex h-16 items-center justify-between gap-4 px-4 sm:px-8"
                :class="workspace ? 'max-w-workspace' : 'max-w-[1160px]'"
            >
                <div class="flex shrink-0 items-center gap-3.5">
                    <Link
                        href="/projects"
                        aria-label="Datum projects"
                        class="flex min-h-11 items-center gap-2.5 rounded-md focus-visible:outline-ring"
                    >
                        <span class="grid size-8 place-items-center rounded-lg bg-action-primary">
                            <img src="/images/landing/mark.svg" alt="" width="20" height="20" />
                        </span>
                        <span class="text-xl leading-none font-semibold tracking-[-0.055em]">Datum</span>
                    </Link>
                    <span class="hidden text-border sm:inline" aria-hidden="true">/</span>
                    <template v-if="workspace">
                        <Link href="/projects" class="hidden text-sm text-text-secondary hover:underline sm:inline"
                            >Projects</Link
                        >
                        <span class="hidden text-border sm:inline" aria-hidden="true">/</span>
                        <span class="hidden max-w-48 truncate text-sm font-medium sm:inline">{{
                            workspaceProject
                        }}</span>
                    </template>
                    <span v-else class="hidden text-sm text-text-secondary sm:inline">Personal workspace</span>
                </div>
                <div class="flex min-w-0 items-center gap-2">
                    <ThemeToggle />
                    <DropdownMenu>
                        <DropdownMenuTrigger as-child>
                            <Button
                                variant="ghost"
                                class="min-w-0 gap-2 px-1.5"
                                :aria-label="name + ', workspace options'"
                            >
                                <span
                                    class="grid size-8 shrink-0 place-items-center rounded-full border border-action-selected-border bg-action-selected-surface text-xs font-semibold text-action-selected-text"
                                    >{{ initials }}</span
                                >
                                <span class="hidden max-w-48 truncate sm:block">{{ name }}</span>
                                <ChevronDown aria-hidden="true" class="size-3.5" />
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end" class="w-44">
                            <DropdownMenuItem as-child>
                                <Link href="/settings/profile"><UserRound aria-hidden="true" />Account</Link>
                            </DropdownMenuItem>
                            <DropdownMenuItem @select="router.post('/logout')"
                                ><LogOut aria-hidden="true" />Sign out</DropdownMenuItem
                            >
                        </DropdownMenuContent>
                    </DropdownMenu>
                </div>
            </div>
        </header>
        <main class="mx-auto" :class="workspace ? 'max-w-workspace' : 'max-w-[1160px] px-4 py-8 sm:px-8 sm:py-12'">
            <slot />
        </main>
    </div>
</template>

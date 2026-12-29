<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Moon, Sun } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import { useAppearance } from '@/composables/useAppearance';

const { resolvedAppearance, updateAppearance } = useAppearance();
</script>

<template>
    <div class="flex min-h-screen flex-col bg-surface-marketing text-foreground">
        <header class="h-16 border-b border-border-subtle">
            <div class="mx-auto flex h-full max-w-[1280px] items-center justify-between px-6 xl:px-0">
                <Link href="/" class="flex min-h-11 items-center gap-2.5 rounded-md focus-visible:outline-ring" aria-label="Datum home">
                    <span class="flex size-8 items-center justify-center rounded-lg bg-action-primary">
                        <img src="/images/landing/mark.svg" alt="" width="20" height="20" />
                    </span>
                    <span class="text-xl leading-none font-semibold tracking-[-0.055em]">Datum</span>
                </Link>
                <div class="flex items-center gap-2">
                    <Button
                        type="button"
                        variant="outline"
                        size="icon"
                        class="bg-transparent text-text-secondary"
                        :aria-label="resolvedAppearance === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'"
                        @click="updateAppearance(resolvedAppearance === 'dark' ? 'light' : 'dark')"
                    >
                        <Sun v-if="resolvedAppearance === 'dark'" aria-hidden="true" />
                        <Moon v-else aria-hidden="true" />
                    </Button>
                    <slot name="header-action" />
                </div>
            </div>
        </header>

        <div class="mx-auto flex w-full max-w-[1280px] flex-1 flex-col px-6 xl:px-0">
            <slot />
            <footer class="flex min-h-14 items-center justify-center py-4 text-sm leading-6 text-text-secondary">
                © 2027 Lian Paul D. Molo
            </footer>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Moon, Sun } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import { useAppearance } from '@/composables/useAppearance';

const page = usePage();
const { resolvedAppearance, updateAppearance } = useAppearance();

const principles = [
    {
        title: 'Plan the work',
        description: 'Define scope, requirements and design before implementation.',
        icon: '/images/landing/planning.svg',
        size: 14,
    },
    {
        title: 'Keep the context',
        description: 'Preserve meaningful decisions, resources and progress as projects evolve.',
        icon: '/images/landing/context.svg',
        size: 20,
    },
    {
        title: 'Build with your tools',
        description: 'Use GitHub, Figma, your editor and AI without duplicating their work.',
        icon: '/images/landing/tools.svg',
        size: 16,
    },
];
</script>

<template>
    <Head title="Welcome" />

    <div class="flex min-h-screen flex-col bg-surface-marketing text-foreground">
        <header class="h-16 border-b border-border-subtle">
            <div class="mx-auto flex h-full max-w-[1280px] items-center justify-between px-6 xl:px-0">
                <div class="flex items-center gap-2.5" aria-label="Datum">
                    <span class="flex size-8 items-center justify-center rounded-lg bg-action-primary">
                        <img src="/images/landing/mark.svg" alt="" width="20" height="20" />
                    </span>
                    <span class="text-xl leading-none font-semibold tracking-[-0.055em]">Datum</span>
                </div>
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
                    <Button as-child>
                        <Link :href="page.props.auth.user ? '/dashboard' : '/login'">
                            {{ page.props.auth.user ? 'Dashboard' : 'Sign in' }}
                            <img src="/images/landing/arrow.svg" alt="" width="16" height="16" />
                        </Link>
                    </Button>
                </div>
            </div>
        </header>

        <div class="mx-auto flex w-full max-w-[1280px] flex-1 flex-col px-6 xl:px-0">
            <main class="flex flex-1 items-center">
                <section
                    class="grid w-full gap-10 py-14 lg:grid-cols-[540fr_560fr] lg:items-center lg:gap-[180px]"
                    aria-labelledby="welcome-heading"
                >
                    <div class="flex max-w-[540px] flex-col items-start gap-[18px]">
                        <p class="text-sm leading-5 font-medium text-action-selected-text">
                            Personal developer workspace
                        </p>
                        <h1
                            id="welcome-heading"
                            class="text-4xl leading-[1.04] font-semibold tracking-[-1.6px] sm:text-[60px] sm:leading-[62px]"
                        >
                            Build with intention.
                        </h1>
                        <p class="max-w-[500px] text-lg leading-[29px] text-text-secondary">
                            A private workspace to plan software, preserve engineering decisions, and develop with AI —
                            from first idea to deployment.
                        </p>
                        <Button as-child size="lg">
                            <Link :href="page.props.auth.user ? '/dashboard' : '/login'">
                                Open Workspace
                                <img src="/images/landing/arrow.svg" alt="" width="16" height="16" />
                            </Link>
                        </Button>
                    </div>

                    <div aria-label="Workspace principles" class="w-full max-w-[560px] divide-y divide-border-subtle">
                        <div v-for="principle in principles" :key="principle.title" class="flex items-start gap-4 py-5">
                            <span
                                class="flex size-9 shrink-0 items-center justify-center rounded-md bg-action-selected-surface"
                            >
                                <img :src="principle.icon" alt="" :width="principle.size" :height="principle.size" />
                            </span>
                            <div class="space-y-1.5">
                                <h2 class="text-xl leading-[26px] font-semibold">{{ principle.title }}</h2>
                                <p class="text-base leading-6 text-text-secondary">{{ principle.description }}</p>
                            </div>
                        </div>
                    </div>
                </section>
            </main>

            <footer class="flex min-h-14 items-center justify-center py-4 text-sm leading-6 text-text-secondary">
                © 2027 Lian Paul D. Molo
            </footer>
        </div>
    </div>
</template>

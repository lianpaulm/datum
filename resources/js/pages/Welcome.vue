<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import PublicLayout from '@/layouts/PublicLayout.vue';

const page = usePage();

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

    <PublicLayout>
        <template #header-action>
            <Button as-child>
                <Link :href="page.props.auth.user ? '/dashboard' : '/login'">
                    {{ page.props.auth.user ? 'Dashboard' : 'Sign in' }}
                </Link>
            </Button>
        </template>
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
    </PublicLayout>
</template>

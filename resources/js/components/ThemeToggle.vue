<script setup lang="ts">
import { Moon, Sun } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import { useAppearance } from '@/composables/useAppearance';

withDefaults(defineProps<{ compact?: boolean }>(), { compact: false });

const { resolvedAppearance, updateAppearance } = useAppearance();
</script>

<template>
    <Button
        type="button"
        variant="outline"
        :size="compact ? 'icon-sm' : 'icon'"
        class="bg-transparent text-text-secondary"
        :aria-label="resolvedAppearance === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'"
        @click="updateAppearance(resolvedAppearance === 'dark' ? 'light' : 'dark')"
    >
        <Sun v-if="resolvedAppearance === 'dark'" aria-hidden="true" />
        <Moon v-else aria-hidden="true" />
    </Button>
</template>

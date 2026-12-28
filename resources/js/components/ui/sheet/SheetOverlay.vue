<script setup lang="ts">
import type { DialogOverlayProps } from "reka-ui"
import type { HTMLAttributes } from "vue"
import DialogOverlay from "@/components/ui/dialog/DialogOverlay.vue"

defineProps<DialogOverlayProps & { class?: HTMLAttributes["class"] }>()
</script>

<template>
  <DialogOverlay data-slot="sheet-overlay" v-bind="$props">
    <slot />
  </DialogOverlay>
</template>

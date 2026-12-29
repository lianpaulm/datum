<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
</script>

<template>
    <Head title="Dashboard" />

    <main class="flex flex-col items-start gap-4 p-6">
        <h1 class="text-xl font-semibold">Hello</h1>
        <Form action="/logout" method="post" v-slot="{ processing }">
            <Button type="submit" :disabled="processing">Log out</Button>
        </Form>
    </main>
</template>

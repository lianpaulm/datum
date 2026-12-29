<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import PublicLayout from '@/layouts/PublicLayout.vue';

defineProps<{ status?: string; canResetPassword: boolean }>();
</script>

<template>
    <Head title="Sign in" />

    <PublicLayout>
        <main class="flex flex-1 justify-center py-8 sm:py-16 lg:pt-28">
            <section
                aria-labelledby="sign-in-heading"
                class="h-fit w-full max-w-[480px] space-y-6 rounded-[10px] border bg-card p-5 sm:p-10"
            >
                <header class="space-y-2">
                    <h1 id="sign-in-heading" class="text-2xl font-semibold sm:text-[28px]/[42px]">Welcome back.</h1>
                    <p class="text-[15px]/[22px] text-text-secondary">Sign in to your workspace.</p>
                </header>

                <p v-if="status" role="status" class="text-sm text-status-success-text">{{ status }}</p>

                <Form
                    action="/login"
                    method="post"
                    :reset-on-success="['password']"
                    v-slot="{ errors, processing }"
                    class="grid gap-6"
                >
                    <div class="grid gap-5">
                        <div class="grid gap-2">
                            <Label for="email" class="leading-5">Email address</Label>
                            <Input
                                id="email"
                                name="email"
                                type="email"
                                autocomplete="email"
                                placeholder="email@example.com"
                                required
                                :aria-invalid="!!errors.email"
                                :aria-describedby="errors.email ? 'email-error' : undefined"
                            />
                            <InputError v-if="errors.email" id="email-error" :message="errors.email" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="password" class="leading-5">Password</Label>
                            <PasswordInput
                                id="password"
                                name="password"
                                autocomplete="current-password"
                                placeholder="Enter your password"
                                required
                                :aria-invalid="!!errors.password"
                                :aria-describedby="errors.password ? 'password-error' : undefined"
                            />
                            <InputError v-if="errors.password" id="password-error" :message="errors.password" />
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-x-2">
                        <Label for="remember" class="min-h-11 cursor-pointer gap-2 font-normal">
                            <Checkbox id="remember" name="remember" />
                            Remember me
                        </Label>
                        <Button v-if="canResetPassword" as-child variant="text" class="h-11 px-2.5">
                            <Link href="/forgot-password">Forgot password?</Link>
                        </Button>
                    </div>

                    <Button type="submit" class="h-11 w-full" :disabled="processing" data-test="login-button">
                        <Spinner v-if="processing" />
                        Sign in
                    </Button>
                </Form>
            </section>
        </main>
    </PublicLayout>
</template>

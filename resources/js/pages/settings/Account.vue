<script setup lang="ts">
import { Form, Head, usePage } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

const page = usePage();
const passwordFields = [
    { name: 'current_password', label: 'Current password', autocomplete: 'current-password' },
    { name: 'password', label: 'New password', autocomplete: 'new-password' },
    { name: 'password_confirmation', label: 'Confirm new password', autocomplete: 'new-password' },
] as const;
</script>

<template>
    <Head title="Account" />
    <div class="mx-auto grid max-w-2xl gap-6">
        <h1 class="text-3xl font-semibold tracking-tight">Account</h1>
        <Card class="gap-4 p-5 sm:p-6">
            <h2 class="text-lg font-semibold">Profile</h2>
            <Form
                action="/settings/profile"
                method="patch"
                class="grid gap-4"
                v-slot="{ errors, processing, recentlySuccessful }"
            >
                <div class="grid gap-2">
                    <Label for="name">Name</Label>
                    <Input
                        id="name"
                        name="name"
                        :default-value="page.props.auth.user?.name"
                        required
                        maxlength="255"
                        autocomplete="name"
                        :aria-invalid="!!errors.name"
                        :aria-describedby="errors.name ? 'name-error' : undefined"
                    />
                    <InputError id="name-error" :message="errors.name" />
                </div>
                <div class="grid gap-2">
                    <Label for="email">Email address</Label>
                    <Input
                        id="email"
                        name="email"
                        type="email"
                        :default-value="page.props.auth.user?.email"
                        required
                        maxlength="255"
                        autocomplete="email"
                        :aria-invalid="!!errors.email"
                        :aria-describedby="errors.email ? 'email-error' : undefined"
                    />
                    <InputError id="email-error" :message="errors.email" />
                </div>
                <div class="flex items-center gap-3">
                    <Button type="submit" :disabled="processing">Save profile</Button>
                    <span role="status" class="text-sm text-status-success-text">{{
                        recentlySuccessful ? 'Profile saved.' : ''
                    }}</span>
                </div>
            </Form>
        </Card>
        <Card class="gap-4 p-5 sm:p-6">
            <h2 class="text-lg font-semibold">Change password</h2>
            <Form
                action="/settings/password"
                method="put"
                class="grid gap-4"
                reset-on-success
                reset-on-error
                :options="{ preserveScroll: true }"
                v-slot="{ errors, processing, recentlySuccessful }"
            >
                <div v-for="field in passwordFields" :key="field.name" class="grid gap-2">
                    <Label :for="field.name">{{ field.label }}</Label>
                    <PasswordInput
                        :id="field.name"
                        :name="field.name"
                        :autocomplete="field.autocomplete"
                        required
                        :aria-invalid="!!errors[field.name]"
                        :aria-describedby="errors[field.name] ? field.name + '-error' : undefined"
                    />
                    <InputError :id="field.name + '-error'" :message="errors[field.name]" />
                </div>
                <div class="flex items-center gap-3">
                    <Button type="submit" :disabled="processing">Update password</Button>
                    <span role="status" class="text-sm text-status-success-text">{{
                        recentlySuccessful ? 'Password updated.' : ''
                    }}</span>
                </div>
            </Form>
        </Card>
    </div>
</template>

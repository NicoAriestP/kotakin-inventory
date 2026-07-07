<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

// Matikan layout bawaan agar full custom sesuai desain Kotakin
defineOptions({
    layout: null,
});

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();
</script>

<template>
    <Head title="Masuk | Kotakin" />

    <!-- Menggunakan background token warm off-white (--color-bg) -->
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-[#fbf7f1] text-[#1f1a17]">

        <!-- Decorative Background Blobs -->
        <div class="absolute inset-x-0 top-0 h-[28rem] bg-[radial-gradient(circle_at_top_left,_rgba(245,104,50,0.18),_transparent_44%),radial-gradient(circle_at_top_right,_rgba(255,193,120,0.16),_transparent_36%)]"></div>
        <div class="absolute left-[-6rem] top-24 h-56 w-56 rounded-full bg-[#f7c6ab]/40 blur-3xl"></div>
        <div class="absolute right-[-4rem] top-40 h-72 w-72 rounded-full bg-[#f7a36f]/20 blur-3xl"></div>

        <div class="relative w-full max-w-md px-6 py-12">
            <!-- Header / Logo -->
            <div class="mb-8 flex flex-col items-center">
                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#f45a25] text-white shadow-lg shadow-[#f45a25]/20">
                    <span class="text-lg font-bold tracking-[0.22em]">K</span>
                </div>
                <h1 class="text-2xl font-semibold text-[#211713]">Masuk ke Kotakin Inventory</h1>
                <p class="mt-2 text-center text-sm text-[#6e615a]">
                    Kelola data master dan pergerakan stok harian.
                </p>
            </div>

            <!-- Login Card -->
            <div class="relative overflow-hidden rounded-[1.25rem] border border-[#ead8cc] bg-[#fffaf5] p-8 shadow-[0_24px_80px_rgba(85,48,28,0.12)]">

                <div
                    v-if="status"
                    class="mb-6 text-center text-sm font-medium text-green-600"
                >
                    {{ status }}
                </div>

                <Form
                    v-bind="store.form()"
                    :reset-on-success="['password']"
                    v-slot="{ errors, processing }"
                    class="flex flex-col gap-6"
                >
                    <div class="grid gap-5">

                        <!-- Email Input -->
                        <div class="grid gap-2">
                            <Label for="email" class="text-sm text-[#6e615a]">Alamat Email</Label>
                            <Input
                                id="email"
                                type="email"
                                name="email"
                                required
                                autofocus
                                :tabindex="1"
                                autocomplete="email"
                                placeholder="Masukkan alamat email"
                                class="rounded-xl border-[#ead8cc] bg-white text-[#211713] placeholder:text-[#6f625c]/70 focus:border-[#f45a25] focus:ring-[#f45a25]"
                            />
                            <InputError :message="errors.email" />
                        </div>

                        <!-- Password Input -->
                        <div class="grid gap-2">
                            <div class="flex items-center justify-between">
                                <Label for="password" class="text-sm text-[#6e615a]">Password</Label>
                                <TextLink
                                    v-if="canResetPassword"
                                    :href="request()"
                                    class="text-sm font-medium !text-[#6e615a] transition hover:!text-[#f45a25]"
                                    :tabindex="5"
                                >
                                    Lupa password?
                                </TextLink>
                            </div>
                            <PasswordInput
                                id="password"
                                name="password"
                                required
                                :tabindex="2"
                                autocomplete="current-password"
                                placeholder="Masukkan password"
                                class="rounded-xl border-[#ead8cc] bg-white text-[#211713] placeholder:text-[#6f625c]/70 focus:border-[#f45a25] focus:ring-[#f45a25]"
                            />
                            <InputError :message="errors.password" />
                        </div>

                        <!-- Remember Me -->
                        <div class="mt-1 flex items-center justify-between">
                            <Label for="remember" class="flex cursor-pointer items-center space-x-3">
                                <Checkbox
                                    id="remember"
                                    name="remember"
                                    :tabindex="3"
                                    class="border-[#ead8cc] data-[state=checked]:border-[#f45a25] data-[state=checked]:bg-[#f45a25]"
                                />
                                <span class="text-sm font-normal text-[#6e615a]">Ingat sesi saya</span>
                            </Label>
                        </div>

                        <!-- Submit Button -->
                        <Button
                            type="submit"
                            class="mt-4 w-full rounded-full bg-[#f45a25] px-6 py-6 text-sm font-semibold text-white shadow-lg shadow-[#f45a25]/20 transition hover:bg-[#dc4e1e] hover:shadow-xl"
                            :tabindex="4"
                            :disabled="processing"
                            data-test="login-button"
                        >
                            <Spinner v-if="processing" class="mr-2 h-4 w-4" />
                            Masuk
                        </Button>
                    </div>
                </Form>
            </div>

            <!-- Footer Link -->
            <div class="mt-8 text-center text-sm text-[#6f625c]">
                <Link href="/" class="font-medium transition hover:text-[#f45a25]">
                    &larr; Kembali ke Beranda
                </Link>
            </div>
        </div>
    </div>
</template>

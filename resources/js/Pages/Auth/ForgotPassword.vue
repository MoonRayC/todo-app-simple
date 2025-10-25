<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { EnvelopeIcon } from '@heroicons/vue/24/outline';

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <GuestLayout>
        <Head title="Forgot Password" />

        <div class="flex flex-col lg:flex-row items-center lg:items-start lg:gap-8">
            
            <!-- Left: Illustration (desktop only) -->
            <div class="hidden lg:block w-1/2">
                <img src="/images/forgotpassword-img.png" alt="Forgot Password Illustration" class="w-full" />
            </div>

            <!-- Right: Form -->
            <div class="w-full lg:w-1/2 bg-white p-8 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold mb-4">Forgot your password?</h2>
                <p class="text-sm text-gray-600 mb-6">
                    No problem! Just enter your email and we'll send you a password reset link.
                </p>

                <form @submit.prevent="submit" class="space-y-4">
                    <!-- Email -->
                    <div>
                        <TextInput
                            id="email"
                            type="email"
                            :icon="EnvelopeIcon"
                            placeholder="Enter your email"
                            v-model="form.email"
                            required
                            autofocus
                            :error="form.errors.email"
                        />
                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <!-- Submit Button -->
                    <PrimaryButton
                        class="w-full"
                        bgColor="bg-pink-400"
                        textColor="text-white"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                    >
                        Send Reset Link
                    </PrimaryButton>

                    <!-- Back to Login -->
                    <p class="text-sm text-gray-600 mt-4 text-center">
                        Remember your password?
                        <Link href="/login" class="text-pink-500 hover:underline">Sign In</Link>
                    </p>
                </form>
            </div>
        </div>
    </GuestLayout>
</template>

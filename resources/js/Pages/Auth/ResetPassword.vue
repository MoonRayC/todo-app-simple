<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { LockClosedIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    email: String,
    token: String,
});

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('password.store'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Reset Password" />

        <div class="flex flex-col lg:flex-row items-center lg:items-start lg:gap-8">
            
            <!-- Left: Form -->
            <div class="w-full lg:w-1/2 bg-white p-8 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold mb-4">Reset your password</h2>
                <p class="text-sm text-gray-600 mb-6">
                    Enter your new password below.
                </p>

                <form @submit.prevent="submit" class="space-y-4">
                    <!-- Email -->
                    <div>
                        <TextInput
                            id="email"
                            type="email"
                            placeholder="Email"
                            v-model="form.email"
                            required
                            autofocus
                            :error="form.errors.email"
                        />
                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <!-- New Password -->
                    <div>
                        <TextInput
                            id="password"
                            type="password"
                            :icon="LockClosedIcon"
                            placeholder="New Password"
                            v-model="form.password"
                            required
                            :error="form.errors.password"
                        />
                        <InputError class="mt-2" :message="form.errors.password" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <TextInput
                            id="password_confirmation"
                            type="password"
                            :icon="LockClosedIcon"
                            placeholder="Confirm Password"
                            v-model="form.password_confirmation"
                            required
                            :error="form.errors.password_confirmation"
                        />
                        <InputError class="mt-2" :message="form.errors.password_confirmation" />
                    </div>

                    <!-- Submit -->
                    <PrimaryButton
                        class="w-full"
                        bgColor="bg-pink-400"
                        textColor="text-white"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                    >
                        Reset Password
                    </PrimaryButton>
                </form>
            </div>

            <!-- Right: Illustration (desktop only) -->
            <div class="hidden lg:block w-1/2">
                <img src="/images/resetpassword-img.png" alt="Reset Password Illustration" class="w-full" />
            </div>
        </div>
    </GuestLayout>
</template>

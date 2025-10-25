<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    status: String,
});

const form = useForm({});

const submit = () => {
    form.post(route('verification.send'));
};
</script>

<template>
    <GuestLayout>
        <Head title="Email Verification" />

        <div class="flex flex-col lg:flex-row items-center lg:items-start lg:gap-8">

            <!-- Left: Form / Text -->
            <div class="w-full lg:w-1/2 bg-white p-8 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold mb-4">Verify your email address</h2>
                <p class="text-sm text-gray-600 mb-6">
                    Thanks for signing up! Before getting started, could you verify your email address by clicking
                    on the link we just emailed to you? If you didn’t receive the email, we’ll gladly send you another.
                </p>

                <!-- Status message -->
                <div v-if="status === 'verification-link-sent'" class="mb-4 text-sm font-medium text-green-600">
                    A new verification link has been sent to your email address.
                </div>

                <!-- Resend verification -->
                <form @submit.prevent="submit" class="space-y-4">
                    <PrimaryButton
                        class="w-full"
                        bgColor="bg-pink-400"
                        textColor="text-white"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                    >
                        Resend Verification Email
                    </PrimaryButton>
                </form>

                <!-- Logout link -->
                <div class="mt-4 text-center">
                    <Link
                        :href="route('logout')"
                        method="post"
                        as="button"
                        class="text-sm text-gray-500 underline hover:text-gray-700"
                    >
                        Log Out
                    </Link>
                </div>
            </div>

            <!-- Right: Illustration (desktop only) -->
            <div class="hidden lg:block w-1/2">
                <img src="/images/verifyemail-img.png" alt="Verify Email Illustration" class="w-full" />
            </div>
        </div>
    </GuestLayout>
</template>

<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <GuestLayout>
        <Head title="Email Verified" />

        <div class="flex flex-col lg:flex-row items-center lg:items-start lg:gap-8">

            <!-- Left: Illustration -->
            <div class="hidden lg:block w-1/2">
                <img src="/images/verified-img.png" alt="Email Verified Illustration" class="w-full" />
            </div>

            <!-- Right: Message + Button -->
            <div class="w-full lg:w-1/2 bg-white p-8 rounded-lg shadow-lg text-center lg:text-left">
                <h2 class="text-2xl font-bold mb-4">Email Verified 🎉</h2>
                <p class="text-gray-600 mb-6">
                    Your email has been successfully verified.  
                    You can now access your dashboard and enjoy all the features.
                </p>

                <Link :href="route('dashboard')">
                    <PrimaryButton class="w-full lg:w-auto">
                        Go to Dashboard
                    </PrimaryButton>
                </Link>
            </div>

        </div>
    </GuestLayout>
</template>

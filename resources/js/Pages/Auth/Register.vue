<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

import { UserIcon, EnvelopeIcon, LockClosedIcon, UserPlusIcon } from '@heroicons/vue/24/outline';

// Form state
const form = useForm({
    fullname: '',
    username: '',
    email: '',
    password: '',
    password_confirmation: '',
    terms_accepted: false,
});

// Submit handler
const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>

        <Head title="Register" />

        <div class="flex flex-col lg:flex-row items-center lg:items-start lg:gap-8">
            <!-- Illustration -->
            <div class="hidden lg:block w-1/2">
                <img src="/images/signup-img.png" alt="Sign Up Illustration" class="w-full" />
            </div>

            <!-- Form -->
            <div class="w-full lg:w-1/2 bg-white p-8 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold mb-6">Sign Up</h2>

                <form @submit.prevent="submit" class="space-y-4">
                    <!-- Full Name -->
                    <div>
                        <TextInput id="fullname" type="text" :icon="UserIcon" placeholder="Enter First and Last Name"
                            v-model="form.fullname" required autofocus :error="form.errors.fullname" />
                        <InputError class="mt-2" :message="form.errors.fullname" />
                    </div>

                    <!-- Username -->
                    <div>
                        <TextInput id="username" type="text" :icon="UserIcon" placeholder="Enter Username"
                            v-model="form.username" required :error="form.errors.username" />
                        <InputError class="mt-2" :message="form.errors.username" />
                    </div>

                    <!-- Email -->
                    <div>
                        <TextInput id="email" type="email" :icon="EnvelopeIcon" placeholder="Enter Email"
                            v-model="form.email" required :error="form.errors.email" />
                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <!-- Password -->
                    <div>
                        <TextInput id="password" type="password" :icon="LockClosedIcon" placeholder="Enter Password"
                            v-model="form.password" required :error="form.errors.password" />
                        <InputError class="mt-2" :message="form.errors.password" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <TextInput id="password_confirmation" type="password" :icon="LockClosedIcon"
                            placeholder="Confirm Password" v-model="form.password_confirmation" required
                            :error="form.errors.password_confirmation" />
                        <InputError class="mt-2" :message="form.errors.password_confirmation" />
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="flex items-center gap-2">
                        <input id="terms_accepted" type="checkbox" v-model="form.terms_accepted"
                            class="h-4 w-4 text-pink-500 border-gray-300 rounded focus:ring-pink-400" />
                        <label for="terms_accepted" class="text-sm text-gray-700">
                            I agree to all
                            <Link href="/terms" class="text-pink-500 hover:underline">Terms and Conditions</Link>
                        </label>
                    </div>
                    <InputError class="mt-2" :message="form.errors.terms_accepted" />

                    <!-- Register Button -->
                    <PrimaryButton class="w-full" :icon="UserPlusIcon" :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing" bgColor="bg-pink-400" textColor="text-white">
                        Register
                    </PrimaryButton>

                    <!-- Already have an account -->
                    <p class="text-sm text-gray-600 mt-4 text-center">
                        Already have an account?
                        <Link href="/login" class="text-pink-500 hover:underline">Sign In</Link>
                    </p>
                </form>
            </div>
        </div>
    </GuestLayout>
</template>
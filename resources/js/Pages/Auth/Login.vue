<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

import { UserIcon, LockClosedIcon } from '@heroicons/vue/24/outline';

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const form = useForm({
    login: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>

        <Head title="Sign In" />

        <div class="w-full max-w-4xl mx-auto flex flex-col lg:flex-row items-center lg:gap-8">
            <!-- Left: Login form -->

            <div class="w-full lg:w-1/2 bg-white p-8 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold mb-6">Sign In</h2>

                <form @submit.prevent="submit" class="space-y-4">
                    <!-- Username/Email -->
                    <div>
                        <TextInput id="login" type="text" :icon="UserIcon" placeholder="Enter Username or Email"
                            v-model="form.login" required autofocus :error="form.errors.login" />
                        <InputError class="mt-2" :message="form.errors.login" />
                    </div>

                    <!-- Password -->
                    <div>
                        <TextInput id="password" type="password" :icon="LockClosedIcon" placeholder="Enter Password"
                            v-model="form.password" required :error="form.errors.password" />
                        <InputError class="mt-2" :message="form.errors.password" />
                    </div>

                    <div class="flex items-center justify-between">
                        <!-- Remember Me Checkbox -->
                        <label class="flex items-center gap-2">
                            <Checkbox name="remember" v-model:checked="form.remember" />
                            <span class="text-sm text-gray-700">Remember Me</span>
                        </label>
                        <!-- Forgot Password Link -->
                        <Link v-if="canResetPassword" :href="route('password.request')"
                            class="text-sm text-pink-500 hover:underline">
                        Forgot your password?
                        </Link>
                    </div>

                    <!-- Login Button -->
                    <PrimaryButton class="w-full" bgColor="bg-pink-400" textColor="text-white"
                        :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                        Login
                    </PrimaryButton>

                    <!-- Social Login -->
                    <div class="mt-8">
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-300"></div>
                            </div>
                            <div class="relative flex justify-center">
                                <span class="bg-white px-4 text-sm text-gray-500">Or continue with</span>
                            </div>
                        </div>

                        <div class="mt-6 grid grid-cols-3 gap-3">
                            <!-- Facebook -->
                            <button type="button"
                                class="inline-flex w-full justify-center rounded-md bg-white px-4 py-2 text-gray-500 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <span class="sr-only">Sign in with Facebook</span>
                                <svg class="h-5 w-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20"
                                    aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M20 10c0-5.523-4.477-10-10-10S0 4.477 0 10c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V10h2.54V7.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V10h2.773l-.443 2.89h-2.33v6.988C16.343 19.128 20 14.991 20 10z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>

                            <!-- Google -->
                            <button type="button"
                                class="inline-flex w-full justify-center rounded-md bg-white px-4 py-2 text-gray-500 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-500">
                                <span class="sr-only">Sign in with Google</span>
                                <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path
                                        d="M12.48 10.92v3.28h7.84c-.24 1.84-.853 3.187-1.787 4.133-1.147 1.147-2.933 2.4-6.053 2.4-4.827 0-8.6-3.893-8.6-8.72s3.773-8.72 8.6-8.72c2.6 0 4.507 1.027 5.907 2.347l2.307-2.307C18.747 1.44 16.133 0 12.48 0 5.867 0 .307 5.387.307 12s5.56 12 12.173 12c3.573 0 6.267-1.173 8.373-3.36 2.16-2.16 2.84-5.213 2.84-7.667 0-.76-.053-1.467-.173-2.053H12.48z"
                                        fill="#EA4335" />
                                </svg>
                            </button>

                            <!-- Twitter/X -->
                            <button type="button"
                                class="inline-flex w-full justify-center rounded-md bg-white px-4 py-2 text-gray-500 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-black">
                                <span class="sr-only">Sign in with X</span>
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path
                                        d="M13.6823 10.6218L20.2391 3H18.6854L12.9921 9.61788L8.44486 3H3.2002L10.0765 13.0074L3.2002 21H4.75404L10.7663 14.0113L15.5685 21H20.8131L13.6819 10.6218H13.6823ZM11.5541 13.0956L10.8574 12.0991L5.31391 4.16971H7.70053L12.1742 10.5689L12.8709 11.5655L18.6861 19.8835H16.2995L11.5541 13.096V13.0956Z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Create Account Link -->
                    <p class="text-sm text-gray-600 mt-4 text-center">
                        Don’t have an account?
                        <Link href="/register" class="text-pink-500 hover:underline">Create One</Link>
                    </p>
                </form>
            </div>

            <!-- Right: Illustration -->
            <div class="hidden lg:block w-1/2">
                <img src="/images/signin-img.png" alt="Sign In Illustration" class="w-full" />
            </div>
        </div>
    </GuestLayout>
</template>

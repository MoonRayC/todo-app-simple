<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    password: '',
});

const submit = () => {
    form.post(route('password.confirm'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Confirm Password" />

        <div class="flex flex-col lg:flex-row items-center lg:items-start lg:gap-8">

            <!-- Left: Form -->
            <div class="w-full lg:w-1/2 bg-white p-8 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold mb-4">Confirm Password</h2>
                <p class="text-sm text-gray-600 mb-6">
                    This is a secure area of the application. Please confirm your password before continuing.
                </p>

                <form @submit.prevent="submit" class="space-y-4">
                    <!-- Password -->
                    <div>
                        <InputLabel for="password" value="Password" />
                        <TextInput
                            id="password"
                            type="password"
                            class="mt-1 block w-full"
                            v-model="form.password"
                            required
                            autocomplete="current-password"
                        />
                        <InputError class="mt-2" :message="form.errors.password" />
                    </div>

                    <!-- Submit -->
                    <PrimaryButton
                        class="w-full"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                    >
                        Confirm
                    </PrimaryButton>
                </form>
            </div>

            <!-- Right: Illustration (desktop only) -->
            <div class="hidden lg:block w-1/2">
                <img src="/images/resetpassword-img.png" alt="Confirm Password Illustration" class="w-full" />
            </div>
        </div>
    </GuestLayout>
</template>

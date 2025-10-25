<script setup>
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import TextButton from '@/Components/TextButton.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import axios from 'axios';

const form = useForm({
    name: '',
    members: [
        { email: '', role: '' }
    ]
});

// store API validation error messages for members
const memberErrors = ref({});

const addMember = () => {
    form.members.push({ email: '', role: '' });
};

const removeMember = (index) => {
    form.members.splice(index, 1);
    delete memberErrors.value[index]; // clear error if removed
};

/**
 * Check if email exists before saving
 */
const checkEmail = async (index) => {
    const member = form.members[index];
    memberErrors.value[index] = '';

    if (!member.email) {
        memberErrors.value[index] = 'Email is required';
        return false;
    }

    try {
        const response = await axios.post(route('users.checkEmail'), {
            email: member.email.trim()
        });

        if (!response.data.exists) {
            memberErrors.value[index] = 'User with this email does not exist';
            return false;
        }

        // Optionally auto-fill user data if exists
        if (response.data.user) {
            form.members[index].name = response.data.user.name || '';
            // You could also set other fields if needed
        }

        return true;
    } catch (error) {
        memberErrors.value[index] = 'Error verifying email';
        console.error('Email check error:', error);
        return false;
    }
};

const submit = () => {
    form.post(route('teams.store'), {
        onFinish: () => form.reset(),
    });
};
</script>

<template>

    <Head title="Create Team" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl">
                    <div class="p-8 bg-white border-b border-gray-200">
                        <!-- Header -->
                        <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">
                                    <span class="inline-block pb-2 border-b-2 border-pink-600">Create New Team</span>
                                </h2>
                                <p class="mt-1 text-sm text-gray-500">Build your team by adding members and their roles
                                </p>
                            </div>
                            <TextButton :route="route('teams.index')" icon="arrow-left" text="Back to Teams" />
                        </div>

                        <!-- Form -->
                        <form @submit.prevent="submit">
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
                                <!-- Team Name -->
                                <div>
                                    <InputLabel for="name" value="Team Name" />
                                    <div
                                        class="flex rounded-md shadow-sm border border-gray-300 focus-within:ring-2 focus-within:ring-pink-500 focus-within:border-pink-500">
                                        <input id="name" v-model="form.name" type="text"
                                            class="block w-full py-2 px-3 border-0 focus:ring-0 rounded-md"
                                            placeholder="e.g. Design Team, Development Team" required />
                                    </div>
                                    <InputError class="mt-2" :message="form.errors.name" />
                                </div>

                                <!-- Team Members -->
                                <div>
                                    <div class="flex justify-between items-center mb-2">
                                        <InputLabel value="Team Members" />
                                        <TextButton :onClick="addMember" icon="plus" text="Add Member" />
                                    </div>

                                    <div v-for="(member, index) in form.members" :key="index" class="mb-4">
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                            <!-- Email -->
                                            <div class="col-span-2">
                                                <div
                                                    class="flex rounded-md shadow-sm border border-gray-300 focus-within:ring-2 focus-within:ring-pink-500 focus-within:border-pink-500">
                                                    <input v-model="member.email" type="email" @blur="checkEmail(index)"
                                                        class="block w-full py-2 px-3 border-0 focus:ring-0 rounded-md"
                                                        placeholder="member@example.com" required />
                                                </div>
                                                <InputError :message="memberErrors[index]" />
                                            </div>

                                            <!-- Role -->
                                            <div>
                                                <div
                                                    class="flex rounded-md shadow-sm border border-gray-300 focus-within:ring-2 focus-within:ring-pink-500 focus-within:border-pink-500">
                                                    <input v-model="member.role" type="text"
                                                        class="block w-full py-2 px-3 border-0 focus:ring-0 rounded-md"
                                                        placeholder="Role" required />
                                                </div>
                                                <InputError class="mt-2"
                                                    :message="form.errors[`members.${index}.role`]" />
                                            </div>
                                        </div>

                                        <!-- Remove Button -->
                                        <div v-if="form.members.length > 1" class="flex justify-end mt-2">
                                            <button type="button" @click="removeMember(index)"
                                                class="text-xs text-red-500 hover:text-red-700 flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1"
                                                    viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd"
                                                        d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="flex justify-start pt-4">
                                <PrimaryButton type="submit" class="px-6 py-3 text-base"
                                    :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                    <span v-if="!form.processing">Create Team</span>
                                    <span v-else class="flex items-center">
                                        Creating...
                                    </span>
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
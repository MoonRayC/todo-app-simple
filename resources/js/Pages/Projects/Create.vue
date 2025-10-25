<script setup>
import { ref, computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { useForm, usePage } from '@inertiajs/vue3';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

// Define props that come from the controller
const props = defineProps({
    teams: {
        type: Array,
        default: () => []
    },
    tagColors: {
        type: Array,
        default: () => [
            '#808080', '#0000ff', '#008000', '#ffff00', '#ff0000',
            '#ffa500', '#800080', '#ff69b4', '#00ffff', '#008080'
        ]
    },
    defaultColor: {
        type: String,
        default: '#808080'
    },
    team_id: {
        type: String,
        default: null
    },
    selectedTeam: {
        type: Object,
        default: null
    },
    hasPreselectedTeam: {
        type: Boolean,
        default: false
    }
});

// Get page props for flash messages
const page = usePage();

// Reactive state
const showColorPicker = ref(false);

// Form state with proper field names matching controller validation
const form = useForm({
    title: '',
    client: '',
    budget: null,
    budget_currency: 'USD',
    deadline: '',
    team_id: props.team_id || '',
    tag: '',
    tag_color: props.defaultColor,
    description: ''
});

// Computed properties
const hasTeams = computed(() => props.teams && props.teams.length > 0);

const submitButtonText = computed(() => {
    if (form.processing) return 'Creating...';
    return 'Create Project';
});

// Methods
const selectColor = (color) => {
    form.tag_color = color;
    showColorPicker.value = false;
};

const closeColorPicker = () => {
    showColorPicker.value = false;
};

const submit = () => {
    form.post(route('projects.store'), {
        onSuccess: () => {
            // Reset form on success
            form.reset();
            form.tag_color = props.defaultColor;
            form.team_id = props.team_id || '';
        },
        onError: (errors) => {
            // Handle validation errors - they're automatically displayed via InputError components
            console.error('Validation errors:', errors);
        },
        onFinish: () => {
            // This runs regardless of success or error
            console.log('Form submission finished');
        }
    });
};

// Close color picker when clicking outside
const handleClickOutside = (event) => {
    if (showColorPicker.value && !event.target.closest('.color-picker-container')) {
        closeColorPicker();
    }
};

// Add event listener for clicking outside
if (typeof window !== 'undefined') {
    document.addEventListener('click', handleClickOutside);
}
</script>

<template>

    <Head title="Create Project" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <!-- Success Message -->
                <div v-if="$page.props.flash?.success"
                    class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md">
                    {{ $page.props.flash.success }}
                </div>

                <!-- Error Message -->
                <div v-if="$page.props.flash?.error"
                    class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md">
                    {{ $page.props.flash.error }}
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl">
                    <div class="p-8 bg-white border-b border-gray-200">
                        <!-- Header -->
                        <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">
                                    <span class="inline-block pb-2 border-b-2 border-pink-600">Create New Project</span>
                                </h2>
                                <p class="mt-1 text-sm text-gray-500">Fill in the details to start a new project</p>
                            </div>
                            <button type="button" @click="$inertia.visit(route('projects.index'))"
                                class="flex items-center text-pink-600 hover:text-pink-700 font-medium transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                                Back to Projects
                            </button>
                        </div>

                        <!-- Form -->
                        <form @submit.prevent="submit">
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Left Column -->
                                    <div class="space-y-6">
                                        <!-- Project Title -->
                                        <div>
                                            <InputLabel for="title" value="Project Title" class="required" />
                                            <div
                                                class="flex rounded-md shadow-sm border border-gray-300 focus-within:ring-2 focus-within:ring-pink-500 focus-within:border-pink-500">
                                                <input id="title" v-model="form.title" type="text"
                                                    class="block w-full py-2 px-3 border-0 focus:ring-0 rounded-l-md"
                                                    placeholder="e.g. Website Redesign Project"
                                                    :class="{ 'border-red-300': form.errors.title }" required />
                                            </div>
                                            <InputError class="mt-2" :message="form.errors.title" />
                                        </div>

                                        <!-- Client -->
                                        <div>
                                            <InputLabel for="client" value="Client (Optional)" />
                                            <div
                                                class="flex rounded-md shadow-sm border border-gray-300 focus-within:ring-2 focus-within:ring-pink-500 focus-within:border-pink-500">
                                                <input id="client" v-model="form.client" type="text"
                                                    class="block w-full py-2 px-3 border-0 focus:ring-0 rounded-l-md"
                                                    placeholder="Client name or company"
                                                    :class="{ 'border-red-300': form.errors.client }" />
                                            </div>
                                            <InputError class="mt-2" :message="form.errors.client" />
                                        </div>

                                        <!-- Budget -->
                                        <div>
                                            <InputLabel for="budget" value="Budget (Optional)" />
                                            <div class="relative mt-1">
                                                <div
                                                    class="flex rounded-md shadow-sm border border-gray-300 focus-within:ring-2 focus-within:ring-pink-500 focus-within:border-pink-500">
                                                    <input id="budget" v-model="form.budget" type="number" min="0"
                                                        step="0.01"
                                                        class="block w-full py-2 px-3 border-0 focus:ring-0 rounded-l-md"
                                                        placeholder="0.00"
                                                        :class="{ 'border-red-300': form.errors.budget }" />
                                                    <select v-model="form.budget_currency"
                                                        class="h-10 py-0.5 pl-3 pr-7 border-l border-gray-300 bg-gray-50 text-gray-500 sm:text-sm rounded-r-md focus:ring-pink-500 focus:border-pink-500">
                                                        <option value="USD">USD</option>
                                                        <option value="EUR">EUR</option>
                                                        <option value="GBP">GBP</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <InputError class="mt-2" :message="form.errors.budget" />
                                            <InputError class="mt-2" :message="form.errors.budget_currency" />
                                        </div>
                                    </div>

                                    <!-- Right Column -->
                                    <div class="space-y-6">
                                        <!-- Deadline -->
                                        <div>
                                            <InputLabel for="deadline" value="Project Deadline" class="required" />
                                            <div
                                                class="flex rounded-md shadow-sm border border-gray-300 focus-within:ring-2 focus-within:ring-pink-500 focus-within:border-pink-500">
                                                <input id="deadline" v-model="form.deadline" type="date"
                                                    class="block w-full py-2 px-3 border-0 focus:ring-0 rounded-l-md"
                                                    :class="{ 'border-red-300': form.errors.deadline }" required />
                                            </div>
                                            <InputError class="mt-2" :message="form.errors.deadline" />
                                        </div>

                                        <!-- Tag with Color Picker -->
                                        <div class="color-picker-container relative">
                                            <InputLabel for="tag" value="Tag (Optional)" />
                                            <div class="relative mt-1">
                                                <div
                                                    class="flex rounded-md shadow-sm border border-gray-300 focus-within:ring-2 focus-within:ring-pink-500 focus-within:border-pink-500">
                                                    <input id="tag" v-model="form.tag" type="text"
                                                        class="block w-full py-2 px-3 border-0 focus:ring-0 rounded-l-md"
                                                        placeholder="e.g. Planning, In Progress, On Hold"
                                                        :class="{ 'border-red-300': form.errors.tag }" required />
                                                    <div @click="showColorPicker = !showColorPicker"
                                                        class="flex items-center justify-center w-10 h-10 border-l border-gray-300 bg-gray-50 rounded-r-md cursor-pointer hover:bg-gray-100 transition-colors">
                                                        <div class="w-6 h-6 rounded-full border-2 border-gray-200"
                                                            :style="{ backgroundColor: form.tag_color }"
                                                            :title="'Select tag color'"></div>
                                                    </div>
                                                </div>

                                                <!-- Color Picker Dropdown -->
                                                <div v-if="showColorPicker"
                                                    class="absolute z-10 right-0 top-full mt-1 p-3 bg-white rounded-lg shadow-xl border border-gray-200">
                                                    <div class="grid grid-cols-5 gap-2">
                                                        <div v-for="(color, index) in tagColors" :key="index"
                                                            @click="selectColor(color)"
                                                            class="w-8 h-8 rounded-full cursor-pointer border-2 transition-all hover:scale-110"
                                                            :class="[form.tag_color === color ? 'border-gray-800 scale-110' : 'border-transparent']"
                                                            :style="{ backgroundColor: color }"
                                                            :title="'Color ' + (index + 1)"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <InputError class="mt-2" :message="form.errors.status" />
                                            <InputError class="mt-2" :message="form.errors.tag_color" />
                                        </div>

                                        <!-- Team Dropdown -->
                                        <div v-if="hasTeams">
                                            <InputLabel for="team_id" value="Assign Team" />
                                            <select id="team_id" v-model="form.team_id"
                                                class="block w-full py-2 px-3 border border-gray-300 rounded-md focus-within:ring-2 focus-within:ring-pink-500 focus-within:border-pink-500"
                                                :class="{ 'border-red-300': form.errors.team_id }">
                                                <option value="">Select a team (optional)</option>
                                                <option v-for="team in teams" :key="team.id" :value="team.id">
                                                    {{ team.name }}
                                                </option>
                                            </select>
                                            <InputError class="mt-2" :message="form.errors.team_id" />
                                        </div>

                                        <!-- Note when no teams available -->
                                        <div v-else>
                                            <InputLabel value="Team Assignment" />
                                            <p class="text-sm text-gray-500 mt-1 p-3 bg-gray-50 rounded-md">
                                                No teams available. You can assign team members after creating the
                                                project.
                                                <a @click.prevent="$inertia.visit(route('teams.create'))" class="text-pink-600 underline hover:text-pink-700">
                                                    Create Team
                                                </a>
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Description (Full Width) -->
                                <div>
                                    <InputLabel for="description" value="Project Description" />
                                    <textarea id="description" v-model="form.description"
                                        class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus-within:ring-2 focus-within:ring-pink-500 focus-within:border-pink-500"
                                        :class="{ 'border-red-300': form.errors.description }" rows="4"
                                        placeholder="Describe your project goals, requirements, and any important details..."></textarea>
                                    <InputError class="mt-2" :message="form.errors.description" />
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="flex justify-start pt-4">
                                <PrimaryButton type="submit" class="px-6 py-3 text-base"
                                    :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                    <span v-if="!form.processing">Create Project</span>
                                    <span v-else class="flex items-center">
                                        <svg class="w-5 h-5 mr-2 animate-spin" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                            </path>
                                        </svg>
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

<style scoped>
.required::after {
    content: " *";
    color: #ef4444;
}
</style>
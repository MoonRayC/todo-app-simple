<script setup>
import { Head, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { ref, computed, onMounted } from 'vue';

const props = defineProps({
    team: Object,
});

// State management
const team = ref(props.team);
const loading = ref({
    members: false,
    projects: false,
    activities: false,
});

const errors = ref({
    members: null,
    projects: null,
    activities: null,
});

// Computed properties
const isLoading = computed(() => Object.values(loading.value).some(l => l));
const hasMembers = computed(() => team.value?.members?.length > 0);
const hasProjects = computed(() => team.value?.projects?.length > 0);

// Mock recent activities (you can replace this with actual API call)
const activities = ref([]);
const loadActivities = async () => {
    loading.value.activities = true;
    errors.value.activities = null;

    try {
        // Simulate API call
        await new Promise(resolve => setTimeout(resolve, 1000));

        activities.value = [
            { id: 1, person: 'Amelia Harris', action: 'added a new task', date: '1h ago' },
            { id: 2, person: 'Henry White', action: 'assigned you to a project', date: '3h ago' },
            { id: 3, person: 'Charlotte Lee', action: 'updated the roadmap', date: '1d ago' },
        ];
    } catch (error) {
        errors.value.activities = 'Failed to load recent activities';
    } finally {
        loading.value.activities = false;
    }
};

// Project actions
const createProject = async (teamId) => {
    loading.value.projects = true;

    try {
        // optional: delay just for loading state animation
        await new Promise(resolve => setTimeout(resolve, 300));

        router.get(route('projects.create', { team_id: teamId }));
    } catch (error) {
        console.error(error);
    } finally {
        loading.value.projects = false;
    }
};

// Format date
const formatDate = (dateString) => {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString(undefined, options);
};

// Lifecycle
onMounted(() => {
    loadActivities();
});
</script>

<template>

    <Head :title="team?.name || 'Team'" />

    <AuthenticatedLayout>
        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="flex justify-between items-center mb-8 px-4 sm:px-0">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">{{ team?.name || 'Loading...' }}</h1>
                        <p v-if="team?.created_at" class="mt-2 text-gray-600">Team created on {{
                            formatDate(team.created_at) }}</p>
                        <div v-else class="mt-2 h-5 bg-gray-200 rounded animate-pulse w-48"></div>
                    </div>
                    <div class="flex space-x-3">
                        <SecondaryButton :route="route('teams.edit', team?.id)" variant="white" icon="edit"
                            text="Edit Team" :disabled="!team" />
                        <SecondaryButton :route="route('teams.index')" variant="pink" icon="arrow-left"
                            text="Back to Teams" />
                    </div>
                </div>

                <!-- Main Content (2 columns) -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Left Column -->
                    <div>
                        <!-- Stats for Members Column -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                            <!-- Total Team Members -->
                            <div class="bg-white overflow-hidden shadow rounded-lg">
                                <div class="px-5 py-5 sm:p-6">
                                    <div class="flex flex-col">
                                        <dt class="text-sm font-medium text-gray-500 mb-2">Team Members</dt>
                                        <dd class="flex items-center">
                                            <div class="flex-shrink-0 bg-pink-500 rounded-md p-2 mr-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                                </svg>
                                            </div>
                                            <div class="text-2xl font-semibold text-gray-900">
                                                <span v-if="team?.total_members !== undefined">{{ team.total_members
                                                    }}</span>
                                                <div v-else class="h-8 bg-gray-200 rounded animate-pulse w-12"></div>
                                            </div>
                                        </dd>
                                    </div>
                                </div>
                            </div>

                            <!-- Number of Projects -->
                            <div class="bg-white overflow-hidden shadow rounded-lg">
                                <div class="px-5 py-5 sm:p-6">
                                    <div class="flex flex-col">
                                        <dt class="text-sm font-medium text-gray-500 mb-2">Active Projects</dt>
                                        <dd class="flex items-center">
                                            <div class="flex-shrink-0 bg-blue-500 rounded-md p-2 mr-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </div>
                                            <div class="text-2xl font-semibold text-gray-900">
                                                <span v-if="team?.total_projects !== undefined">{{ team.total_projects
                                                    }}</span>
                                                <div v-else class="h-8 bg-gray-200 rounded animate-pulse w-12"></div>
                                            </div>
                                        </dd>
                                    </div>
                                </div>
                            </div>

                            <!-- Completion Rate -->
                            <div class="bg-white overflow-hidden shadow rounded-lg">
                                <div class="px-5 py-5 sm:p-6">
                                    <div class="flex flex-col">
                                        <dt class="text-sm font-medium text-gray-500 mb-2">Completion Rate</dt>
                                        <dd class="flex items-center">
                                            <div class="flex-shrink-0 bg-green-500 rounded-md p-2 mr-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                            <div class="text-2xl font-semibold text-gray-900">
                                                <span v-if="team?.completion_rate !== undefined">{{ team.completion_rate
                                                    }}%</span>
                                                <div v-else class="h-8 bg-gray-200 rounded animate-pulse w-16"></div>
                                            </div>
                                        </dd>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Team Members List -->
                        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                            <div class="px-4 py-5 sm:px-6 border-b border-gray-200 flex justify-between items-center">
                                <div>
                                    <h3 class="text-lg leading-6 font-medium text-gray-900">Team Members</h3>
                                    <p class="mt-1 text-sm text-gray-500">All members of this team</p>
                                </div>
                            </div>

                            <!-- Members Skeleton Loader -->
                            <div v-if="!team?.members" class="divide-y divide-gray-200">
                                <div v-for="n in 3" :key="n" class="p-4">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-10 h-10 bg-gray-200 rounded-full animate-pulse"></div>
                                        <div class="flex-1 min-w-0">
                                            <div class="h-4 bg-gray-200 rounded animate-pulse w-32 mb-2"></div>
                                            <div class="h-3 bg-gray-200 rounded animate-pulse w-20 mb-1"></div>
                                            <div class="h-3 bg-gray-200 rounded animate-pulse w-40"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Members List -->
                            <div v-else-if="hasMembers" class="divide-y divide-gray-200">
                                <div v-for="member in team.members" :key="member.id"
                                    class="p-4 hover:bg-gray-50 transition-colors">
                                    <div class="flex items-center space-x-4">
                                        <img :src="member.avatar || `https://ui-avatars.com/api/?name=${member.name}&background=${member.avatar_bg_color}&color=ef4444&bold=true`"
                                            class="w-10 h-10 rounded-full object-cover" />
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-900 truncate">{{ member.name }}</p>
                                            <p class="text-sm text-gray-500 truncate">{{ member.role }}</p>
                                            <p class="text-xs text-gray-400 truncate">{{ member.email }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Empty Members State -->
                            <div v-else class="p-8 text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No team members yet</h3>
                                <p class="mt-1 text-sm text-gray-500">Invite your first team member to get started.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div>
                        <!-- Recent Activity -->
                        <div class="bg-white overflow-hidden shadow rounded-lg mb-6">
                            <div class="px-4 py-5 sm:p-6">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-lg font-medium text-gray-900">Recent Activity</h3>
                                    <button @click="loadActivities" class="text-sm text-pink-600 hover:text-pink-500"
                                        :disabled="loading.activities">
                                        <svg v-if="loading.activities" class="animate-spin h-4 w-4" fill="none"
                                            viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                            </path>
                                        </svg>
                                        <span v-else>Refresh</span>
                                    </button>
                                </div>

                                <!-- Activities Skeleton Loader -->
                                <div v-if="loading.activities" class="space-y-4">
                                    <div v-for="n in 3" :key="n" class="flex items-start">
                                        <div class="flex-shrink-0 bg-gray-200 rounded-full p-2 w-9 h-9 animate-pulse">
                                        </div>
                                        <div class="ml-3 flex-1">
                                            <div class="h-4 bg-gray-200 rounded animate-pulse w-3/4 mb-2"></div>
                                            <div class="h-3 bg-gray-200 rounded animate-pulse w-16"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Activities Error State -->
                                <div v-else-if="errors.activities" class="text-center py-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto text-red-400 mb-2"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <p class="text-sm text-red-600">{{ errors.activities }}</p>
                                </div>

                                <!-- Activities List -->
                                <div v-else class="space-y-4">
                                    <div v-for="activity in activities" :key="activity.id" class="flex items-start">
                                        <div class="flex-shrink-0 bg-gray-100 rounded-full p-2">
                                            <svg class="h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd"
                                                    d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm text-gray-800">
                                                <span class="font-medium">{{ activity.person }}</span> {{
                                                activity.action }}
                                            </p>
                                            <p class="text-xs text-gray-500 mt-1">{{ activity.date }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Projects List -->
                        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                                <h3 class="text-lg leading-6 font-medium text-gray-900">Team Projects</h3>
                                <p class="mt-1 text-sm text-gray-500">Projects assigned to this team</p>
                            </div>

                            <!-- Projects Skeleton Loader -->
                            <div v-if="!team?.projects" class="divide-y divide-gray-200">
                                <div v-for="n in 2" :key="n" class="p-4">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-4">
                                            <div class="w-9 h-9 bg-gray-200 rounded-md animate-pulse"></div>
                                            <div>
                                                <div class="h-4 bg-gray-200 rounded animate-pulse w-32 mb-2"></div>
                                                <div class="h-6 bg-gray-200 rounded-full animate-pulse w-20"></div>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="h-4 bg-gray-200 rounded animate-pulse w-12 mb-1"></div>
                                            <div class="w-24 h-2 bg-gray-200 rounded-full animate-pulse"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Empty Projects State -->
                            <div v-else-if="!hasProjects" class="p-8 text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No projects yet</h3>
                                <p class="mt-1 text-sm text-gray-500">Get started by creating a new project for this
                                    team.</p>
                                <div class="mt-6 flex justify-center">
                                    <button @click="createProject(team?.id)"
                                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-pink-600 hover:bg-pink-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500"
                                        :disabled="loading.projects">
                                        <svg v-if="loading.projects" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white"
                                            fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                            </path>
                                        </svg>
                                        <svg v-else class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                        {{ loading.projects ? 'Creating...' : 'Create Project' }}
                                    </button>
                                </div>
                            </div>

                            <!-- Projects List -->
                            <div v-else class="divide-y divide-gray-200">
                                <div v-for="project in team.projects" :key="project.id"
                                    class="p-4 hover:bg-gray-50 transition-colors">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-4">
                                            <div class="flex-shrink-0 bg-pink-100 rounded-md p-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-600"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <h4 class="text-sm font-medium text-gray-900">{{ project.title }}</h4>
                                                <div class="flex items-center space-x-2 mt-1">
                                                    <span class="px-2 py-1 text-xs font-medium rounded-full"
                                                        :style="{ backgroundColor: project.status_color + '20', color: project.status_color }">
                                                        {{ project.status }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <span class="text-sm font-medium text-gray-900">{{ project.progress
                                                }}%</span>
                                            <div class="mt-1 w-24 bg-gray-200 rounded-full h-2">
                                                <div class="h-2 rounded-full transition-all duration-300"
                                                    :style="{ width: `${project.progress}%`, backgroundColor: project.status_color }">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
/* Custom animations for loading states */
@keyframes pulse {

    0%,
    100% {
        opacity: 1;
    }

    50% {
        opacity: .5;
    }
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

.animate-pulse {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

.animate-spin {
    animation: spin 1s linear infinite;
}

/* Hover effects */
.hover\:bg-gray-50:hover {
    background-color: #f9fafb;
}

.hover\:bg-pink-700:hover {
    background-color: #be185d;
}

.hover\:text-gray-600:hover {
    color: #4b5563;
}

.hover\:text-pink-500:hover {
    color: #ec4899;
}

/* Focus states */
.focus\:outline-none:focus {
    outline: 2px solid transparent;
    outline-offset: 2px;
}

.focus\:ring-2:focus {
    box-shadow: 0 0 0 2px transparent;
}

.focus\:ring-offset-2:focus {
    box-shadow: 0 0 0 2px #fff, 0 0 0 4px transparent;
}

.focus\:ring-pink-500:focus {
    box-shadow: 0 0 0 2px #fff, 0 0 0 4px #ec4899;
}

/* Disabled states */
.disabled\:opacity-50:disabled {
    opacity: 0.5;
}

.disabled\:cursor-not-allowed:disabled {
    cursor: not-allowed;
}
</style>
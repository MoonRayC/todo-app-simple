<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Head } from '@inertiajs/vue3';
import { computed, ref, onMounted } from 'vue';

// Mock data generation
const generateMockData = () => {
    const statuses = [
        { name: 'All Projects', count: 12 },
        { name: 'Completed', count: 8 },
        { name: 'In Progress', count: 5 },
        { name: 'Deadline', count: 2 }
    ];

    const projects = [
        {
            uuid: '1',
            title: 'Website Redesign',
            description: 'Complete redesign of the company website with modern UI/UX principles and improved performance.',
            status: 'In Progress',
            status_color: '#3B82F6',
            progress: 65,
            deadline: '2023-12-15',
            tasks_completed: 13,
            total_tasks: 20,
            team_name: 'UI/UX Team',
            team: [
                'https://randomuser.me/api/portraits/women/32.jpg',
                'https://randomuser.me/api/portraits/men/44.jpg',
                'https://randomuser.me/api/portraits/women/68.jpg'
            ]
        },
        {
            uuid: '2',
            title: 'Mobile App Development',
            description: 'Development of a cross-platform mobile application for customer engagement and sales.',
            status: 'Planning',
            status_color: '#8B5CF6',
            progress: 20,
            deadline: '2024-02-28',
            tasks_completed: 4,
            total_tasks: 20,
            team_name: 'Mobile Development Team',
            team: [
                'https://randomuser.me/api/portraits/men/22.jpg',
                'https://randomuser.me/api/portraits/women/45.jpg'
            ]
        },
        {
            uuid: '3',
            title: 'Database Migration',
            description: 'Migration of legacy database systems to a modern cloud-based solution with improved scalability.',
            status: 'On Hold',
            status_color: '#F59E0B',
            progress: 30,
            deadline: '2023-11-30',
            tasks_completed: 6,
            total_tasks: 20,
            team_name: 'Database Engineers',
            team: [
                'https://randomuser.me/api/portraits/men/67.jpg',
                'https://randomuser.me/api/portraits/women/23.jpg',
                'https://randomuser.me/api/portraits/men/51.jpg'
            ]
        },
        {
            uuid: '4',
            title: 'Marketing Campaign',
            description: 'Q4 marketing campaign focusing on social media engagement and customer acquisition.',
            status: 'Completed',
            status_color: '#10B981',
            progress: 100,
            deadline: '2023-10-15',
            tasks_completed: 18,
            total_tasks: 18,
            team_name: 'Marketing Team',
            team: [
                'https://randomuser.me/api/portraits/women/65.jpg',
                'https://randomuser.me/api/portraits/men/33.jpg',
                'https://randomuser.me/api/portraits/women/28.jpg',
                'https://randomuser.me/api/portraits/men/56.jpg'
            ]
        },
        {
            uuid: '5',
            title: 'API Integration',
            description: 'Integration of third-party services through RESTful APIs to extend platform functionality.',
            status: 'In Progress',
            status_color: '#3B82F6',
            progress: 80,
            deadline: '2023-11-20',
            tasks_completed: 16,
            total_tasks: 20,
            team_name: 'API Development Team',
            team: [
                'https://randomuser.me/api/portraits/men/29.jpg',
                'https://randomuser.me/api/portraits/women/42.jpg'
            ]
        },
        {
            uuid: '6',
            title: 'Security Audit',
            description: 'Comprehensive security review and vulnerability assessment of all company systems.',
            status: 'Planning',
            status_color: '#8B5CF6',
            progress: 10,
            deadline: '2024-01-15',
            tasks_completed: 2,
            total_tasks: 20,
            team_name: 'Security Team',
            team: [
                'https://randomuser.me/api/portraits/men/61.jpg',
                'https://randomuser.me/api/portraits/women/37.jpg',
                'https://randomuser.me/api/portraits/men/45.jpg'
            ]
        }
    ];

    return { statuses, projects };
};

// Reactive data
const mockData = ref({ statuses: [], projects: [] });
const selectedStatus = ref('All Projects');

// Initialize mock data
onMounted(() => {
    mockData.value = generateMockData();
});

// Filter projects based on selected status
const filteredProjects = computed(() => {
    if (selectedStatus.value === 'All Projects') return mockData.value.projects;
    return mockData.value.projects.filter(p => p.status === selectedStatus.value);
});

function formatDate(dateStr) {
    if (!dateStr) return '';
    return new Date(dateStr).toLocaleDateString(undefined, {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}
</script>

<template>

    <Head title="Projects" />

    <AuthenticatedLayout>
        <!-- Main Content Container -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <!-- Full-width Page Header -->
            <div class="bg-white shadow-sm border-b border-gray-200 mb-8">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="text-2xl font-bold leading-tight text-gray-800">
                                Projects
                            </h2>
                            <p class="text-sm text-gray-600 mt-1">
                                {{ filteredProjects.length }} project{{ filteredProjects.length !== 1 ? 's' : '' }}
                                found
                            </p>
                        </div>
                        <div class="flex space-x-2">
                            <SecondaryButton :route="route('teams.manage')" icon="settings" text="Manage Team"
                                :disabled="isProcessing" />
                            <SecondaryButton :route="route('teams.create')" variant="pink" icon="circle-plus"
                                text="New Team" :disabled="isProcessing" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Left Column - Filters -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- Status Filter -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Status</h3>
                        <ul class="space-y-3">
                            <li v-for="status in mockData.statuses" :key="status.name"
                                @click="selectedStatus = status.name"
                                class="flex items-center justify-between cursor-pointer hover:bg-gray-50 p-2 rounded-lg transition-colors"
                                :class="selectedStatus === status.name ? 'bg-blue-50' : ''">
                                <span class="text-gray-700">{{ status.name }}</span>
                                <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs font-medium">
                                    {{ status.count }}
                                </span>
                            </li>
                        </ul>
                    </div>

                    <!-- Team Members -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Team Members</h3>
                        <div class="space-y-4">
                            <div v-for="i in 5" :key="i"
                                class="flex items-center gap-3 p-2 hover:bg-gray-50 rounded-lg cursor-pointer transition-colors">
                                <img :src="`https://randomuser.me/api/portraits/${i % 2 === 0 ? 'women' : 'men'}/${i + 20}.jpg`"
                                    class="w-10 h-10 rounded-full object-cover" />
                                <div>
                                    <h4 class="font-medium text-gray-800">Team Member {{ i }}</h4>
                                    <p class="text-sm text-gray-500">Role {{ i }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Projects List -->
                <div class="lg:col-span-3 space-y-6">
                    <!-- Search and Filters -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                            <div class="relative flex-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <input v-model="searchQuery" type="text"
                                    class="block w-full pl-10 pr-10 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:ring-pink-500 focus:border-pink-500 transition-colors"
                                    placeholder="Search teams..." :disabled="isProcessing" />
                                <!-- Clear button -->
                                <button v-if="searchQuery" @click="clearSearch"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center hover:text-gray-600 transition-colors"
                                    :disabled="isProcessing">
                                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <!-- Loading indicator -->
                                <div v-if="isProcessing" class="absolute inset-y-0 right-8 pr-3 flex items-center">
                                    <svg class="h-4 w-4 text-gray-400 animate-spin" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                        </path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Projects Grid -->
                    <div v-if="filteredProjects.length" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div v-for="project in filteredProjects" :key="project.uuid"
                            class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-all my-4">
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-4">
                                    <h3 class="text-lg font-bold text-gray-800">{{ project.title }}</h3>
                                    <span class="px-3 py-1 rounded-full text-xs font-medium"
                                        :style="{ backgroundColor: project.status_color + '20', color: project.status_color }">
                                        {{ project.status }}
                                    </span>
                                </div>
                                <div class="mb-6 p-4 rounded-lg bg-gray-50">
                                    <p class="text-gray-600 line-clamp-3 mb-6" style="line-clamp: 3; max-height: 72px;">
                                        {{ project.description?.substring(0, 200) ?? '' }}
                                        {{ project.description && project.description.length > 200 ? '...' : '' }}
                                    </p>

                                    <!-- Progress -->
                                    <div class="mb-6">
                                        <div class="flex justify-between text-sm text-gray-600 mb-2">
                                            <span>Progress</span>
                                            <span>{{ project.progress }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="h-2 rounded-full"
                                                :style="{ width: project.progress + '%', backgroundColor: project.status_color }">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Team + Due Date -->
                                <div class="flex items-center justify-between">
                                    <div class="flex flex-col items-center">
                                        <span class="text-sm font-semibold text-gray-800">{{ project.team_name }}</span>
                                        <div class="flex -space-x-2 mt-1 align-start">
                                            <img v-for="(member, index) in project.team" :key="index" :src="member"
                                                class="w-8 h-8 rounded-full border-2 border-white" />
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm text-gray-500">Due {{ formatDate(project.deadline) }}</p>
                                        <p class="text-xs text-gray-400">{{ project.tasks_completed }}/{{
                                            project.total_tasks }} tasks</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Footer Actions -->
                            <div class="border-t border-gray-100 bg-gray-50 px-6 py-3 flex justify-end gap-4">
                                <button class="text-gray-500 hover:text-gray-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor"
                                        style="filter: grayscale(100%); transition: filter 0.2s;">
                                        <!-- Circle outline -->
                                        <circle cx="12" cy="12" r="10" stroke-width="2" stroke="currentColor"
                                            fill="none" />
                                        <!-- Pause bars -->
                                        <rect x="9" y="8" width="2" height="8" fill="currentColor" />
                                        <rect x="13" y="8" width="2" height="8" fill="currentColor" />
                                    </svg>
                                </button>
                                <button class="text-gray-500 hover:text-gray-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div v-else class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">No projects found</h3>
                        <p class="mt-1 text-sm text-gray-500">Get started by creating a new project.</p>
                        <div class="mt-6">
                            <button type="button" @click="$inertia.visit(route('projects.create'))"
                                class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-md text-white bg-pink-600 hover:bg-pink-700 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                New Project
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
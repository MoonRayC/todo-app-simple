<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

const projects = ref([
    {
        id: 1,
        name: "Website Redesign",
        description: "Complete overhaul of company website with modern design and improved UX",
        progress: 75,
        status: "In Progress",
        statusColor: "blue",
        team: [
            "https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=40&h=40&fit=crop&crop=faces",
            "https://images.unsplash.com/photo-1519244703995-f4e0f30006d5?w=40&h=40&fit=crop&crop=faces",
            "https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=40&h=40&fit=crop&crop=faces"
        ],
        dueDate: "15/07/2023",
        tasksCompleted: 15,
        totalTasks: 20
    },
    {
        id: 2,
        name: "Mobile App Development",
        description: "Build cross-platform mobile application for iOS and Android",
        progress: 30,
        status: "In Development",
        statusColor: "yellow",
        team: [
            "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=40&h=40&fit=crop&crop=faces",
            "https://images.unsplash.com/photo-1531123897727-8f129e1688ce?w=40&h=40&fit=crop&crop=faces"
        ],
        dueDate: "30/08/2023",
        tasksCompleted: 6,
        totalTasks: 20
    },
    {
        id: 3,
        name: "Marketing Campaign",
        description: "Q3 digital marketing campaign for new product launch",
        progress: 10,
        status: "Planning",
        statusColor: "purple",
        team: [
            "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=40&h=40&fit=crop&crop=faces",
            "https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=40&h=40&fit=crop&crop=faces",
            "https://images.unsplash.com/photo-1552058544-f2b08422138a?w=40&h=40&fit=crop&crop=faces"
        ],
        dueDate: "10/09/2023",
        tasksCompleted: 2,
        totalTasks: 20
    },
    {
        id: 4,
        name: "API Integration",
        description: "Integrate third-party payment processing API",
        progress: 100,
        status: "Completed",
        statusColor: "green",
        team: [
            "https://images.unsplash.com/photo-1570295999919-56ceb5ecca61?w=40&h=40&fit=crop&crop=faces",
            "https://images.unsplash.com/photo-1547425260-76bcadfb4f2c?w=40&h=40&fit=crop&crop=faces"
        ],
        dueDate: "05/06/2023",
        tasksCompleted: 18,
        totalTasks: 18
    }
]);

const statuses = [
    { name: 'All Projects', count: 12 },
    { name: 'Active', count: 8 },
    { name: 'Completed', count: 4 }
];
</script>

<template>
    <Head title="Projects" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Projects
                </h2>
                <button class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    New Project
                </button>
            </div>
        </template>

        <div class="px-8 grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Left Column - Filters -->
            <div class="lg:col-span-1">
                <!-- Status Filter -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Status</h3>
                    <ul class="space-y-3">
                        <li v-for="status in statuses" :key="status.name" class="flex items-center justify-between cursor-pointer hover:bg-gray-50 p-2 rounded-lg">
                            <span class="text-gray-700">{{ status.name }}</span>
                            <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs font-medium">
                                {{ status.count }}
                            </span>
                        </li>
                    </ul>
                </div>

                <!-- Team Members -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Team Members</h3>
                    <div class="space-y-4">
                        <div v-for="i in 5" :key="i" class="flex items-center gap-3 p-2 hover:bg-gray-50 rounded-lg cursor-pointer">
                            <img :src="`https://randomuser.me/api/portraits/${i % 2 === 0 ? 'women' : 'men'}/${i+20}.jpg`" 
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
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div class="relative flex-1">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <input type="text" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500" placeholder="Search projects...">
                        </div>
                        <div class="flex items-center gap-3">
                            <button class="flex items-center gap-2 text-gray-600 hover:text-gray-800">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                                </svg>
                                Filters
                            </button>
                            <button class="flex items-center gap-2 text-gray-600 hover:text-gray-800">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                                </svg>
                                Sort
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Projects Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div v-for="project in projects" :key="project.id" class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <h3 class="text-lg font-bold text-gray-800">{{ project.name }}</h3>
                                <span :class="`bg-${project.statusColor}-100 text-${project.statusColor}-600 px-3 py-1 rounded-full text-xs font-medium`">
                                    {{ project.status }}
                                </span>
                            </div>
                            <p class="text-gray-600 mb-6">{{ project.description }}</p>
                            
                            <!-- Progress Bar -->
                            <div class="mb-6">
                                <div class="flex justify-between text-sm text-gray-600 mb-2">
                                    <span>Progress</span>
                                    <span>{{ project.progress }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div :class="`bg-${project.statusColor}-500 h-2 rounded-full`" :style="`width: ${project.progress}%`"></div>
                                </div>
                            </div>
                            
                            <!-- Team and Details -->
                            <div class="flex items-center justify-between">
                                <div class="flex -space-x-2">
                                    <img v-for="(member, index) in project.team" :key="index" :src="member" class="w-8 h-8 rounded-full border-2 border-white" />
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-500">Due {{ project.dueDate }}</p>
                                    <p class="text-xs text-gray-400">{{ project.tasksCompleted }}/{{ project.totalTasks }} tasks</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Footer Actions -->
                        <div class="border-t border-gray-100 bg-gray-50 px-6 py-3 flex justify-end gap-4">
                            <button class="text-gray-500 hover:text-gray-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                            <button class="text-gray-500 hover:text-gray-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Empty State (commented out) -->
                <!-- <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-12 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">No projects found</h3>
                    <p class="mt-1 text-sm text-gray-500">Get started by creating a new project.</p>
                    <div class="mt-6">
                        <button type="button" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            New Project
                        </button>
                    </div>
                </div> -->
            </div>
        </div>
    </AuthenticatedLayout>
</template>
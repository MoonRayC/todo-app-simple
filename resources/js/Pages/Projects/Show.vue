<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import TaskCard from '@/Components/TaskCard.vue';

const project = ref({
    id: 1,
    name: "Website Redesign",
    description: "Complete overhaul of company website with modern design and improved UX. The project includes new homepage layout, product pages redesign, and improved checkout flow.",
    progress: 75,
    status: "In Progress",
    statusColor: "blue",
    dueDate: "15/07/2023",
    startDate: "10/05/2023",
    tasksCompleted: 15,
    totalTasks: 20,
    budget: "$12,500",
    client: "Acme Corp",

    team: [
        {
            id: 1,
            name: "Alex Johnson",
            role: "Project Manager",
            avatar: "https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=80&h=80&fit=crop&crop=faces",
            joined: "10/05/2023",
            tasks: 8
        },
        {
            id: 2,
            name: "Sam Wilson",
            role: "UI Designer",
            avatar: "https://images.unsplash.com/photo-1519244703995-f4e0f30006d5?w=80&h=80&fit=crop&crop=faces",
            joined: "12/05/2023",
            tasks: 5
        },
        {
            id: 3,
            name: "Taylor Smith",
            role: "Frontend Developer",
            avatar: "https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=80&h=80&fit=crop&crop=faces",
            joined: "15/05/2023",
            tasks: 7
        }
    ],

    tasks: [
        {
            title: "Design homepage layout",
            description: "Create wireframes and final design for the new homepage",
            assignedTo: "Sam Wilson",
            avatar: "https://images.unsplash.com/photo-1519244703995-f4e0f30006d5?w=40&h=40&fit=crop&crop=faces",
            date: "20/06/2023",
            status: "In Review",
            statusColor: "purple",
            priority: "High",
            priorityColor: "red"
        },
        {
            title: "Implement product grid",
            description: "Develop responsive product grid component with filters",
            assignedTo: "Taylor Smith",
            avatar: "https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=40&h=40&fit=crop&crop=faces",
            date: "18/06/2023",
            status: "In Progress",
            statusColor: "blue",
            priority: "Medium",
            priorityColor: "yellow"
        },
        {
            title: "Client feedback meeting",
            description: "Present initial designs and gather feedback",
            assignedTo: "Alex Johnson",
            avatar: "https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=40&h=40&fit=crop&crop=faces",
            date: "25/06/2023",
            status: "Upcoming",
            statusColor: "gray",
            priority: "High",
            priorityColor: "red"
        },
        {
            title: "SEO optimization",
            description: "Implement SEO recommendations for all pages",
            assignedTo: "Taylor Smith",
            avatar: "https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=40&h=40&fit=crop&crop=faces",
            date: "28/06/2023",
            status: "Not Started",
            statusColor: "gray",
            priority: "Low",
            priorityColor: "green"
        }
    ],

    files: [
        {
            name: "Design_Specs.pdf",
            type: "pdf",
            size: "2.4 MB",
            uploaded: "2 days ago"
        },
        {
            name: "Wireframes.sketch",
            type: "sketch",
            size: "5.1 MB",
            uploaded: "1 week ago"
        },
        {
            name: "Content_Outline.docx",
            type: "doc",
            size: "1.2 MB",
            uploaded: "3 days ago"
        }
    ]
});

const activeTab = ref('tasks');
const newTaskDialog = ref(false);
const newTask = ref({
    title: '',
    description: '',
    assignee: '',
    dueDate: '',
    priority: 'medium'
});

const handleAttributeClick = (attribute) => {
    console.log('Attribute clicked:', attribute);
};
</script>

<template>

    <Head :title="project.name" />

    <AuthenticatedLayout>
        <div class="px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">
                        {{ project.name }}
                    </h2>
                    <div class="flex items-center gap-2 mt-1">
                        <span
                            :class="`bg-${project.statusColor}-100 text-${project.statusColor}-600 px-3 py-1 rounded-full text-xs font-medium`">
                            {{ project.status }}
                        </span>
                        <span class="text-sm text-gray-500">Due {{ project.dueDate }}</span>
                    </div>
                </div>
                <div class="flex gap-3">
                    <button
                        class="flex items-center gap-2 text-gray-600 hover:text-gray-800 border border-gray-300 px-4 py-2 rounded-lg text-sm font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit
                    </button>
                    <button
                        class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Add Task
                    </button>
                </div>
            </div>
            <!-- Project Overview -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Progress -->
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 mb-2">PROGRESS</h3>
                        <div class="flex items-center gap-4">
                            <div class="relative w-16 h-16">
                                <svg class="w-16 h-16 transform -rotate-90">
                                    <circle cx="32" cy="32" r="28" stroke="#e5e7eb" stroke-width="4"
                                        fill="transparent" />
                                    <circle cx="32" cy="32" r="28" stroke="#3b82f6" stroke-width="4" fill="transparent"
                                        stroke-dasharray="175.93"
                                        :stroke-dashoffset="175.93 * (1 - project.progress / 100)" />
                                </svg>
                                <span
                                    class="absolute inset-0 flex items-center justify-center text-lg font-bold text-gray-800">
                                    {{ project.progress }}%
                                </span>
                            </div>
                            <div>
                                <p class="text-gray-800 font-medium">{{ project.tasksCompleted }} of {{
                                    project.totalTasks }} tasks</p>
                                <p class="text-sm text-gray-500">Due in 12 days</p>
                            </div>
                        </div>
                    </div>

                    <!-- Timeline -->
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 mb-2">TIMELINE</h3>
                        <div class="space-y-3">
                            <div>
                                <p class="text-gray-500 text-sm">Start Date</p>
                                <p class="text-gray-800 font-medium">{{ project.startDate }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm">Due Date</p>
                                <p class="text-gray-800 font-medium">{{ project.dueDate }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Details -->
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 mb-2">DETAILS</h3>
                        <div class="space-y-3">
                            <div>
                                <p class="text-gray-500 text-sm">Client</p>
                                <p class="text-gray-800 font-medium">{{ project.client }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm">Budget</p>
                                <p class="text-gray-800 font-medium">{{ project.budget }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="mt-6 pt-6 border-t border-gray-100">
                    <h3 class="text-sm font-medium text-gray-500 mb-2">DESCRIPTION</h3>
                    <p class="text-gray-700">{{ project.description }}</p>
                </div>
            </div>

            <!-- Tabs -->
            <div class="border-b border-gray-200 mb-6">
                <nav class="-mb-px flex space-x-8">
                    <button @click="activeTab = 'tasks'"
                        :class="[activeTab === 'tasks' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300', 'whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm']">
                        Tasks
                    </button>
                    <button @click="activeTab = 'team'"
                        :class="[activeTab === 'team' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300', 'whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm']">
                        Team
                    </button>
                    <button @click="activeTab = 'files'"
                        :class="[activeTab === 'files' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300', 'whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm']">
                        Files
                    </button>
                    <button @click="activeTab = 'activity'"
                        :class="[activeTab === 'activity' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300', 'whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm']">
                        Activity
                    </button>
                </nav>
            </div>

            <!-- Tab Content -->
            <div>
                <!-- Tasks Tab -->
                <div v-if="activeTab === 'tasks'" class="space-y-6">
                    <!-- Task Filters -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-4">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                            <div class="relative flex-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <input type="text"
                                    class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Search tasks...">
                            </div>
                            <div class="flex items-center gap-3">
                                <select
                                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option>All Status</option>
                                    <option>Not Started</option>
                                    <option>In Progress</option>
                                    <option>In Review</option>
                                    <option>Completed</option>
                                </select>
                                <select
                                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option>All Priority</option>
                                    <option>High</option>
                                    <option>Medium</option>
                                    <option>Low</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Task List -->
                    <div class="space-y-4">
                        <TaskCard v-for="(task, index) in project.tasks" :key="index" :title="task.title"
                            :description="task.description" :date="task.date" :image="task.avatar" :attributes="[
                                {
                                    name: 'Status',
                                    value: task.status,
                                    color: task.statusColor,
                                    textColor: task.statusColor
                                },
                                {
                                    name: 'Priority',
                                    value: task.priority,
                                    color: task.priorityColor,
                                    textColor: task.priorityColor
                                },
                                {
                                    name: 'Assigned',
                                    value: task.assignedTo,
                                    color: 'gray',
                                    textColor: 'gray'
                                }
                            ]" @attribute-click="handleAttributeClick" @view="() => console.log('View', task.title)"
                            @edit="() => console.log('Edit', task.title)"
                            @delete="() => console.log('Delete', task.title)"
                            @toggle-complete="() => task.completed = !task.completed" />
                    </div>
                </div>

                <!-- Team Tab -->
                <div v-if="activeTab === 'team'" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-800">Team Members</h3>
                        <button class="flex items-center gap-2 text-blue-600 hover:text-blue-700 text-sm font-medium">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Add Member
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div v-for="member in project.team" :key="member.id"
                            class="border border-gray-200 rounded-xl p-5 hover:shadow-md transition-shadow">
                            <div class="flex gap-4">
                                <img :src="member.avatar" class="w-12 h-12 rounded-full object-cover" />
                                <div>
                                    <h4 class="font-bold text-gray-800">{{ member.name }}</h4>
                                    <p class="text-sm text-gray-600 mb-1">{{ member.role }}</p>
                                    <p class="text-xs text-gray-500">Joined {{ member.joined }}</p>
                                </div>
                            </div>
                            <div class="mt-4 pt-4 border-t border-gray-100 flex justify-between items-center">
                                <span class="text-sm text-gray-600">{{ member.tasks }} tasks assigned</span>
                                <div class="flex gap-2">
                                    <button class="text-gray-400 hover:text-gray-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                    <button class="text-gray-400 hover:text-gray-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Files Tab -->
                <div v-if="activeTab === 'files'" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-800">Files & Documents</h3>
                        <button class="flex items-center gap-2 text-blue-600 hover:text-blue-700 text-sm font-medium">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Upload File
                        </button>
                    </div>

                    <div class="space-y-4">
                        <div v-for="file in project.files" :key="file.name"
                            class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-gray-100 rounded-lg">
                                    <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800">{{ file.name }}</h4>
                                    <p class="text-sm text-gray-500">{{ file.size }} • {{ file.uploaded }}</p>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <button class="text-gray-400 hover:text-gray-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                                <button class="text-gray-400 hover:text-gray-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Activity Tab -->
                <div v-if="activeTab === 'activity'" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-6">Project Activity</h3>

                    <div class="space-y-6">
                        <div class="flex gap-4">
                            <div class="flex flex-col items-center">
                                <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=40&h=40&fit=crop&crop=faces"
                                    class="w-10 h-10 rounded-full" />
                                <div class="w-0.5 h-full bg-gray-200 mt-2"></div>
                            </div>
                            <div class="flex-1">
                                <div class="bg-gray-50 rounded-xl p-4">
                                    <div class="flex justify-between mb-1">
                                        <span class="font-medium text-gray-800">Alex Johnson</span>
                                        <span class="text-sm text-gray-500">2 hours ago</span>
                                    </div>
                                    <p class="text-gray-700">Created the project and added initial tasks</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="flex flex-col items-center">
                                <img src="https://images.unsplash.com/photo-1519244703995-f4e0f30006d5?w=40&h=40&fit=crop&crop=faces"
                                    class="w-10 h-10 rounded-full" />
                                <div class="w-0.5 h-full bg-gray-200 mt-2"></div>
                            </div>
                            <div class="flex-1">
                                <div class="bg-gray-50 rounded-xl p-4">
                                    <div class="flex justify-between mb-1">
                                        <span class="font-medium text-gray-800">Sam Wilson</span>
                                        <span class="text-sm text-gray-500">1 day ago</span>
                                    </div>
                                    <p class="text-gray-700">Uploaded homepage wireframes</p>
                                    <div class="mt-2 flex gap-2">
                                        <div class="p-2 bg-gray-100 rounded-lg">
                                            <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-800">Homepage_Wireframes.pdf</p>
                                            <p class="text-xs text-gray-500">2.4 MB</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="flex flex-col items-center">
                                <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=40&h=40&fit=crop&crop=faces"
                                    class="w-10 h-10 rounded-full" />
                                <div class="w-0.5 h-full bg-gray-200 mt-2"></div>
                            </div>
                            <div class="flex-1">
                                <div class="bg-gray-50 rounded-xl p-4">
                                    <div class="flex justify-between mb-1">
                                        <span class="font-medium text-gray-800">Taylor Smith</span>
                                        <span class="text-sm text-gray-500">2 days ago</span>
                                    </div>
                                    <p class="text-gray-700">Completed product grid implementation</p>
                                    <div class="mt-2">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Completed
                                        </span>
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
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import TaskCard from '@/Components/TaskCard.vue';
import { ref } from 'vue';

const tasks = ref([
    {
        title: "Attend Nischal's Birthday Party",
        description: "Buy gifts on the way and pick up cake from the bakery. (6 PM | Fresh Elements)",
        image: "https://images.unsplash.com/photo-1464349153735-7db50ed83c84?w=100&h=100&fit=crop&crop=center",
        date: "20/06/2023",
        attributes: [
            {
                name: "Priority",
                value: "High",
                color: "red",
                textColor: "red"
            },
            {
                name: "Stage",
                value: "Planning",
                color: "blue",
                textColor: "blue"
            }
        ]
    },
    {
        title: "Complete project documentation",
        description: "Finish writing API documentation and user guides for the new features",
        date: "15/06/2023",
        attributes: [
            {
                name: "Points",
                value: "3",
                color: "green",
                textColor: "green"
            },
            {
                name: "Status",
                value: "In Progress",
                color: "yellow",
                textColor: "yellow"
            }
        ]
    }
])

const handleAttributeClick = (attribute) => {
    console.log('Attribute clicked:', attribute)
}
</script>

<template>

    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Dashboard
            </h2>
        </template>

        <!-- Content Grid -->
        <div class="px-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column - Task List -->
            <div class="lg:col-span-2 space-y-6">
                <!-- To-Do Section -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-blue-100 rounded-lg">
                                <ClipboardDocumentIcon class="h-5 w-5 text-blue-600" />
                            </div>
                            <h2 class="text-xl font-bold text-gray-800">To-Do</h2>
                        </div>
                        <button class="text-red-500 font-medium hover:text-red-600 flex items-center gap-1">
                            <span class="text-2xl">+</span>
                            Add task
                        </button>
                    </div>

                    <div class="text-sm text-gray-500 mb-4 font-medium">20 June • Today</div>

                    <!-- Task Items -->
                    <div class="space-y-4">
                        <TaskCard v-for="(task, index) in tasks" :key="index" v-bind="task"
                            @attribute-click="handleAttributeClick" @view="() => console.log('View', task.title)"
                            @edit="() => console.log('Edit', task.title)"
                            @delete="() => console.log('Delete', task.title)"
                            @toggle-complete="() => task.completed = !task.completed" />
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
                <!-- Task Status Chart -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="p-2 bg-purple-100 rounded-lg">
                            <svg class="h-5 w-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                </path>
                            </svg>
                        </div>
                        <h2 class="text-lg font-bold text-gray-800">Task Status</h2>
                    </div>

                    <!-- Progress Circles -->
                    <div class="grid grid-cols-3 gap-4 mb-6">
                        <div class="text-center">
                            <div class="relative w-20 h-20 mx-auto mb-2">
                                <svg class="w-20 h-20 transform -rotate-90">
                                    <circle cx="40" cy="40" r="32" stroke="#e5e7eb" stroke-width="6"
                                        fill="transparent" />
                                    <circle cx="40" cy="40" r="32" stroke="#10b981" stroke-width="6" fill="transparent"
                                        stroke-dasharray="201.06" stroke-dashoffset="33.8" stroke-linecap="round" />
                                </svg>
                                <span
                                    class="absolute inset-0 flex items-center justify-center text-lg font-bold text-gray-800">84%</span>
                            </div>
                            <div class="flex items-center justify-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                <span class="text-sm font-medium text-gray-600">Completed</span>
                            </div>
                        </div>

                        <div class="text-center">
                            <div class="relative w-20 h-20 mx-auto mb-2">
                                <svg class="w-20 h-20 transform -rotate-90">
                                    <circle cx="40" cy="40" r="32" stroke="#e5e7eb" stroke-width="6"
                                        fill="transparent" />
                                    <circle cx="40" cy="40" r="32" stroke="#3b82f6" stroke-width="6" fill="transparent"
                                        stroke-dasharray="201.06" stroke-dashoffset="108.6" stroke-linecap="round" />
                                </svg>
                                <span
                                    class="absolute inset-0 flex items-center justify-center text-lg font-bold text-gray-800">46%</span>
                            </div>
                            <div class="flex items-center justify-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                                <span class="text-sm font-medium text-gray-600">In Progress</span>
                            </div>
                        </div>

                        <div class="text-center">
                            <div class="relative w-20 h-20 mx-auto mb-2">
                                <svg class="w-20 h-20 transform -rotate-90">
                                    <circle cx="40" cy="40" r="32" stroke="#e5e7eb" stroke-width="6"
                                        fill="transparent" />
                                    <circle cx="40" cy="40" r="32" stroke="#ef4444" stroke-width="6" fill="transparent"
                                        stroke-dasharray="201.06" stroke-dashoffset="175" stroke-linecap="round" />
                                </svg>
                                <span
                                    class="absolute inset-0 flex items-center justify-center text-lg font-bold text-gray-800">13%</span>
                            </div>
                            <div class="flex items-center justify-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                <span class="text-sm font-medium text-gray-600">Not Started</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Completed Tasks -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="p-2 bg-green-100 rounded-lg">
                            <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <h2 class="text-lg font-bold text-gray-800">Completed Task</h2>
                    </div>

                    <!-- Completed Task Items -->
                    <div class="space-y-4">
                        <div class="flex gap-3 p-3 bg-green-50 rounded-xl border border-green-100">
                            <div class="flex-shrink-0 mt-0.5">
                                <div class="w-5 h-5 rounded-full bg-green-500 flex items-center justify-center">
                                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-semibold text-gray-800 mb-1">Walk the dog</h3>
                                <p class="text-gray-600 text-sm mb-2">Take the dog to the park and bring treats
                                    as well.</p>
                                <div class="flex items-center gap-2 text-xs">
                                    <span class="bg-green-100 text-green-600 px-2 py-1 rounded font-medium">Status:
                                        Completed</span>
                                </div>
                                <p class="text-gray-400 text-xs mt-1">Completed 2 days ago.</p>
                            </div>
                            <img src="https://images.unsplash.com/photo-1601758228041-f3b2795255f1?w=80&h=80&fit=crop&crop=center"
                                class="w-12 h-12 rounded-lg object-cover flex-shrink-0" />
                        </div>

                        <div class="flex gap-3 p-3 bg-green-50 rounded-xl border border-green-100">
                            <div class="flex-shrink-0 mt-0.5">
                                <div class="w-5 h-5 rounded-full bg-green-500 flex items-center justify-center">
                                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-semibold text-gray-800 mb-1">Conduct meeting</h3>
                                <p class="text-gray-600 text-sm mb-2">Meet with the client and finalize
                                    requirements.</p>
                                <div class="flex items-center gap-2 text-xs">
                                    <span class="bg-green-100 text-green-600 px-2 py-1 rounded font-medium">Status:
                                        Completed</span>
                                </div>
                                <p class="text-gray-400 text-xs mt-1">Completed 2 days ago.</p>
                            </div>
                            <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=80&h=80&fit=crop&crop=center"
                                class="w-12 h-12 rounded-lg object-cover flex-shrink-0" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Head, usePage, router, Link } from '@inertiajs/vue3';
import { computed, ref, watch, onMounted, nextTick, reactive } from 'vue';

// Props from Laravel
const props = defineProps({
    projects: Array,
    statuses: Object,
    filters: Object
});

// Page instance for flash messages
const page = usePage();

// Reactive state
const state = reactive({
    selectedStatus: props.filters.status || 'all',
    searchQuery: props.filters.search || '',
    isProcessing: false
});

// Virtual scrolling state
const virtualScrollState = reactive({
    containerHeight: 600,
    itemHeight: 360,
    visibleStartIndex: 0,
    visibleEndIndex: 0,
    scrollTop: 0,
    buffer: 3
});

const virtualContainer = ref(null);
const virtualList = ref(null);

// Computed properties
const filteredProjects = computed(() => {
    let filtered = [...props.projects];

    if (state.selectedStatus !== 'all') {
        filtered = filtered.filter(project => project.tag === state.selectedStatus);
    }

    if (state.searchQuery.trim()) {
        const query = state.searchQuery.toLowerCase();
        filtered = filtered.filter(project =>
            project.title.toLowerCase().includes(query) ||
            project.description?.toLowerCase().includes(query) ||
            project.team_name?.toLowerCase().includes(query) ||
            project.client?.toLowerCase().includes(query)
        );
    }

    return filtered;
});

const totalItems = computed(() => filteredProjects.value.length);
const totalHeight = computed(() => Math.ceil(totalItems.value / 2) * virtualScrollState.itemHeight);

const visibleItems = computed(() => {
    const itemsPerRow = 2;
    const visibleRows = Math.ceil(virtualScrollState.containerHeight / virtualScrollState.itemHeight);
    const startRow = Math.floor(virtualScrollState.scrollTop / virtualScrollState.itemHeight);
    const endRow = startRow + visibleRows;

    const startIndex = Math.max(0, (startRow - virtualScrollState.buffer) * itemsPerRow);
    const endIndex = Math.min(totalItems.value, (endRow + virtualScrollState.buffer) * itemsPerRow);

    return filteredProjects.value.slice(startIndex, endIndex).map((project, index) => ({
        ...project,
        virtualIndex: startIndex + index,
        top: Math.floor((startIndex + index) / itemsPerRow) * virtualScrollState.itemHeight
    }));
});

// Debounce timeout
let searchTimeout = null;

// Virtual scrolling functions
const updateVisibleRange = () => {
    const containerHeight = virtualScrollState.containerHeight;
    const scrollTop = virtualScrollState.scrollTop;
    const itemHeight = virtualScrollState.itemHeight;

    const visibleRows = Math.ceil(containerHeight / itemHeight);
    const startRow = Math.floor(scrollTop / itemHeight);

    virtualScrollState.visibleStartIndex = Math.max(0, startRow * 2);
    virtualScrollState.visibleEndIndex = Math.min(
        totalItems.value - 1,
        (startRow + visibleRows) * 2 - 1
    );
};

const handleScroll = (event) => {
    virtualScrollState.scrollTop = event.target.scrollTop;
    updateVisibleRange();
};

const initVirtualScroll = () => {
    nextTick(() => {
        if (virtualContainer.value) {
            virtualScrollState.containerHeight = virtualContainer.value.clientHeight;
            updateVisibleRange();
        }
    });
};

// Generate avatar
const getMemberAvatar = (member) => {
    if (!member) return '';

    if (member.avatar) {
        return member.avatar;
    }

    const name = member.name || member.email?.split('@')[0] || 'User';
    const bgColor = (member.avatar_bg_color || member.avatar_bg || '#808080').replace('#', '');

    return `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=${bgColor}&color=fff&bold=true`;
};

// Handle search + status filter with Inertia
const applyFilters = () => {
    if (state.isProcessing) return;

    state.isProcessing = true;
    router.get(route('projects.index'), {
        search: state.searchQuery,
        status: state.selectedStatus
    }, {
        preserveState: true,
        replace: true,
        onSuccess: () => {
            initVirtualScroll();
        },
        onError: (errors) => {
            console.error('Filter error:', errors);
        },
        onFinish: () => {
            state.isProcessing = false;
        }
    });
};

// Project action handlers
const toggleProjectHold = (project) => {
    if (state.isProcessing) return;

    state.isProcessing = true;
    const action = project.on_hold ? 'resume' : 'pause';

    router.post(route('projects.toggle-hold', project.id), {}, {
        preserveState: true,
        onError: (errors) => {
            console.error('Toggle hold error:', errors);
        },
        onFinish: () => {
            state.isProcessing = false;
        }
    });
};

const editProject = (project) => {
    router.visit(route('projects.edit', project.id));
};

const applySearch = () => {
    if (state.isProcessing) return;

    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        state.isProcessing = true;

        router.get(route('projects.index'),
            { search: state.searchQuery, status: state.selectedStatus },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onSuccess: () => {
                    initVirtualScroll();
                },
                onError: (errors) => {
                    console.error('Search error:', errors);
                },
                onFinish: () => {
                    state.isProcessing = false;
                }
            }
        );
    }, 2000);
};

const clearSearch = () => {
    state.searchQuery = '';
    applyFilters();
};

// Watchers
watch(() => state.searchQuery, applySearch);

watch(() => props.projects, () => {
    nextTick(() => {
        initVirtualScroll();
    });
}, { deep: true });

// Format date
function formatDate(dateStr) {
    if (!dateStr) return '';
    return new Date(dateStr).toLocaleDateString(undefined, {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

// Lifecycle
onMounted(() => {
    initVirtualScroll();

    // Handle window resize
    const handleResize = () => {
        if (virtualContainer.value) {
            virtualScrollState.containerHeight = virtualContainer.value.clientHeight;
            updateVisibleRange();
        }
    };

    window.addEventListener('resize', handleResize);

    return () => {
        window.removeEventListener('resize', handleResize);
    };
});
</script>

<template>

    <Head title="Projects" />

    <AuthenticatedLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <!-- Header -->
            <div class="bg-white shadow-sm border-b border-gray-200 mb-8">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="text-2xl font-bold leading-tight text-gray-800">Projects</h2>
                            <p class="text-sm text-gray-600 mt-1">
                                {{ filteredProjects.length }} project{{ filteredProjects.length !== 1 ? 's' : '' }}
                                found
                                <span v-if="state.searchQuery || state.selectedStatus !== 'all'">
                                    ({{ props.projects.length }} total)
                                </span>
                            </p>
                        </div>
                        <div class="flex space-x-2">
                            <SecondaryButton :route="route('teams.manage')" icon="settings" text="Manage Projects"
                                :disabled="state.isProcessing" />
                            <SecondaryButton :route="route('projects.create')" variant="pink" icon="circle-plus"
                                text="New Project" :disabled="state.isProcessing" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Left Sidebar -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- Status Filter -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Status</h3>
                        <ul class="space-y-3">
                            <li v-for="(count, key) in props.statuses" :key="key"
                                @click="state.selectedStatus = key; applyFilters()"
                                class="flex items-center justify-between cursor-pointer hover:bg-gray-50 p-2 rounded-lg transition-colors"
                                :class="[
                                    state.selectedStatus === key ? 'bg-blue-50 border-blue-200' : '',
                                    state.isProcessing ? 'opacity-50 cursor-not-allowed' : ''
                                ]">
                                <span class="capitalize text-gray-700">{{ key.replace('_', ' ') }}</span>
                                <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs font-medium">{{
                                    count }}</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Team Members -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Team Members</h3>
                        <div class="space-y-4">
                            <div v-for="i in 5" :key="i"
                                class="flex items-center gap-3 p-2 hover:bg-gray-50 rounded-lg cursor-pointer">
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

                <!-- Projects -->
                <div class="lg:col-span-3 space-y-6">
                    <!-- Search -->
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
                                <input v-model="state.searchQuery" @keyup.enter="applyFilters" type="text"
                                    class="block w-full pl-10 pr-10 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:ring-pink-500 focus:border-pink-500 transition-colors"
                                    placeholder="Search teams..." :disabled="state.isProcessing" />
                                <!-- Clear button -->
                                <button v-if="state.searchQuery" @click="clearSearch"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center hover:text-gray-600 transition-colors"
                                    :disabled="state.isProcessing">
                                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <!-- Loading indicator -->
                                <div v-if="state.isProcessing"
                                    class="absolute inset-y-0 right-8 pr-3 flex items-center">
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

                    <!-- Virtual Scrolling Container -->
                    <div v-if="filteredProjects.length" ref="virtualContainer"
                        class="relative overflow-auto bg-gray-50 rounded-xl" style="height: 600px;"
                        @scroll="handleScroll">

                        <!-- Virtual list with total height -->
                        <div ref="virtualList" class="relative p-4" :style="{ height: totalHeight + 'px' }">
                            <!-- Rendered items in grid -->
                            <div v-for="project in visibleItems" :key="project.id" class="absolute"
                                :class="project.virtualIndex % 2 === 0 ? 'left-4 right-1/2 pr-2' : 'left-1/2 right-4 pl-2'"
                                :style="{ top: Math.floor(project.virtualIndex / 2) * virtualScrollState.itemHeight + 16 + 'px', height: (virtualScrollState.itemHeight - 16) + 'px' }">

                                <div
                                    class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-all h-full flex flex-col">
                                    <Link :href="route('projects.show', project.id)" class="block">
                                    <div class="p-6 flex-1 flex flex-col">
                                        <div class="flex justify-between items-start mb-4">
                                            <h3 class="text-lg font-bold text-gray-800 truncate flex-1 mr-2">{{
                                                project.title }}</h3>
                                            <span class="px-3 py-1 rounded-full text-xs font-bold whitespace-nowrap"
                                                :style="{ backgroundColor: project.tag_color, color: project.tag_color - 100 }">
                                                {{ project.tag }}
                                            </span>
                                        </div>

                                        <p class="text-gray-600 text-sm mb-4 flex-1 overflow-hidden"
                                            style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                                            {{ project.description || 'No description provided.' }}
                                        </p>

                                        <!-- Progress -->
                                        <div class="mb-4">
                                            <div class="flex justify-between text-sm text-gray-600 mb-2">
                                                <span>Progress</span>
                                                <span>{{ project.progress }}%</span>
                                            </div>
                                            <div class="w-full bg-gray-200 rounded-full h-2">
                                                <div class="h-2 rounded-full transition-all duration-300"
                                                    :style="{ width: project.progress + '%', backgroundColor: project.tag_color }">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Team + Due Date -->
                                        <div class="flex items-center justify-between mb-4">
                                            <div class="flex flex-col items-start">
                                                <span class="text-sm font-semibold text-gray-800">{{ project.team_name
                                                    }}</span>
                                                <div class="flex -space-x-2 mt-1">
                                                    <img v-for="member in project.team?.slice(0, 4)" :key="member.id"
                                                        :src="getMemberAvatar(member)"
                                                        class="w-6 h-6 rounded-full border-2 border-white"
                                                        :title="member.name || member.email" />
                                                    <div v-if="project.team?.length > 4"
                                                        class="w-6 h-6 rounded-full border-2 border-white bg-gray-100 flex items-center justify-center text-xs font-medium text-gray-600">
                                                        +{{ project.team.length - 4 }}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-sm text-gray-500">Due {{ formatDate(project.deadline) }}
                                                </p>
                                                <p class="text-xs text-gray-400">{{ project.completed_tasks }}/{{
                                                    project.total_tasks }} tasks</p>
                                            </div>
                                        </div>
                                    </div>
                                    </Link>

                                    <!-- Footer Actions -->
                                    <div class="border-t border-gray-100 bg-gray-50 px-6 py-3 flex justify-end gap-4">
                                        <button class="text-gray-500 hover:text-gray-700 transition-colors"
                                            :title="project.on_hold ? 'Resume Project' : 'Pause Project'"
                                            @click="toggleProjectHold(project)">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor"
                                                :style="project.on_hold ? '' : 'filter: grayscale(100%); transition: filter 0.2s;'">
                                                <!-- Circle outline -->
                                                <circle cx="12" cy="12" r="10" stroke-width="2" stroke="currentColor"
                                                    fill="none" />
                                                <!-- Pause bars -->
                                                <rect x="9" y="8" width="2" height="8" fill="currentColor" />
                                                <rect x="13" y="8" width="2" height="8" fill="currentColor" />
                                            </svg>
                                        </button>
                                        <button class="text-gray-500 hover:text-gray-700 transition-colors"
                                            title="Edit Project" @click="editProject(project)">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div v-else class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">
                            {{ state.searchQuery || state.selectedStatus !== 'all' ? 'No matching projects found' : 'No projects found' }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ state.searchQuery || state.selectedStatus !== 'all' ? 'Try adjusting your search or filters.' : 'Get started by creating a new project.' }}
                        </p>
                        <div class="mt-6 flex justify-center space-x-4">
                            <button v-if="state.searchQuery || state.selectedStatus !== 'all'"
                                @click="state.searchQuery = ''; state.selectedStatus = 'all'; applyFilters()"
                                class="flex items-center px-4 py-2 rounded-md shadow-sm text-sm font-medium bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500 "
                                :disabled="state.isProcessing">
                                Clear filters
                            </button>
                            <SecondaryButton :route="route('projects.create')" variant="pink" icon="plus"
                                text="Create Project" :disabled="state.isProcessing" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
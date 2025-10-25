<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Head, router, Link, usePage } from '@inertiajs/vue3';
import { ref, watch, onMounted, onUnmounted, computed, reactive } from 'vue';

const props = defineProps({
    teams: Array,
    filters: Object,
});

const page = usePage();

const state = reactive({
    searchQuery: props.filters.search || '',
    selectedStatus: props.filters.status || 'all',
    teamsData: props.teams,
    isProcessing: false,
    intervals: []
});

let searchTimeout = null;
const membersPerSlide = 3;

// Team carousel state management
const teamCarouselState = reactive({});

// Initialize carousel state for each team
const initializeCarouselState = (teams) => {
    teams.forEach(team => {
        if (!teamCarouselState[team.id]) {
            teamCarouselState[team.id] = {
                currentSlide: 0,
                intervalId: null,
                isHovered: false
            };
        }
    });
};

// Computed property for teams with proper reactivity
const teams = computed(() => {
    return state.teamsData.map(team => ({
        ...team,
        currentSlide: teamCarouselState[team.id]?.currentSlide || 0
    }));
});

// Debounced search function
const applySearch = () => {
    if (state.isProcessing) return;
    
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        state.isProcessing = true;
        
        router.get(route('teams.index'), 
            { search: state.searchQuery },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onSuccess: (page) => {
                    state.teamsData = [...page.props.teams];
                    initializeCarouselState(page.props.teams);
                    setupAutoRotation();
                },
                onError: (errors) => {
                    console.error('Search failed:', errors);
                },
                onFinish: () => {
                    state.isProcessing = false;
                }
            }
        );
    }, 300);
};

// Watch for changes in searchQuery
watch(() => state.searchQuery, () => {
    applySearch();
});

// Watch for prop changes (in case parent updates teams)
watch(() => props.teams, (newTeams) => {
    if (newTeams && newTeams.length !== state.teamsData.length) {
        state.teamsData = [...newTeams];
        initializeCarouselState(newTeams);
        setupAutoRotation();
    }
}, { deep: true });

// Chunk members into groups of 3
const chunkedMembers = (members) => {
    if (!members || !Array.isArray(members)) return [];
    
    const chunks = [];
    for (let i = 0; i < members.length; i += membersPerSlide) {
        chunks.push(members.slice(i, i + membersPerSlide));
    }
    return chunks;
};

// Go to Edit Page
const goToEdit = (teamId) => {
    if (state.isProcessing) return;
    router.visit(route('teams.edit', teamId));
};

// Toggle visibility of team details with better state management
const toggleVisibility = async (teamId, authId) => {
    if (state.isProcessing) return;
    
    state.isProcessing = true;
    
    try {
        router.patch(
            route('members.toggleVisibility', { team: teamId, user: authId }),
            {},
            {
                preserveScroll: true,
                onSuccess: (page) => {
                    // Update the specific team's visibility in local state
                    const teamIndex = state.teamsData.findIndex(t => t.id === teamId);
                    if (teamIndex !== -1 && page.props.teams) {
                        const updatedTeam = page.props.teams.find(t => t.id === teamId);
                        if (updatedTeam) {
                            state.teamsData[teamIndex] = updatedTeam;
                        }
                    }
                },
                onError: (errors) => {
                    console.error('Failed to toggle visibility:', errors);
                },
                onFinish: () => {
                    state.isProcessing = false;
                }
            }
        );
    } catch (error) {
        console.error('Error toggling visibility:', error);
        state.isProcessing = false;
    }
};

// Clean up all intervals
const cleanupIntervals = () => {
    state.intervals.forEach(intervalId => {
        if (intervalId) {
            clearInterval(intervalId);
        }
    });
    state.intervals = [];
    
    // Clean up carousel intervals
    Object.values(teamCarouselState).forEach(state => {
        if (state.intervalId) {
            clearInterval(state.intervalId);
            state.intervalId = null;
        }
    });
};

// Set up auto-rotation for team carousels
const setupAutoRotation = () => {
    // Clean up existing intervals first
    cleanupIntervals();
    
    state.teamsData.forEach(team => {
        const chunks = chunkedMembers(team.members);
        
        if (chunks.length > 1) {
            const intervalId = setInterval(() => {
                if (!teamCarouselState[team.id]?.isHovered) {
                    const currentState = teamCarouselState[team.id];
                    if (currentState) {
                        currentState.currentSlide = (currentState.currentSlide + 1) % chunks.length;
                    }
                }
            }, 6000);
            
            if (teamCarouselState[team.id]) {
                teamCarouselState[team.id].intervalId = intervalId;
            }
            state.intervals.push(intervalId);
        }
    });
};

// Handle carousel hover events
const handleCarouselMouseEnter = (teamId) => {
    if (teamCarouselState[teamId]) {
        teamCarouselState[teamId].isHovered = true;
    }
};

const handleCarouselMouseLeave = (teamId) => {
    if (teamCarouselState[teamId]) {
        teamCarouselState[teamId].isHovered = false;
    }
};

// Manual slide navigation
const goToSlide = (teamId, slideIndex) => {
    if (teamCarouselState[teamId]) {
        teamCarouselState[teamId].currentSlide = slideIndex;
    }
};

// Get member avatar with proper error handling
const getMemberAvatar = (member) => {
    if (!member) return '';
    
    if (member.avatar) {
        return member.avatar;
    }
    
    const name = member.name || member.email?.split('@')[0] || 'User';
    const bgColor = (member.avatar_bg_color || '#808080').replace('#', '');
    
    return `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=${bgColor}&color=fff&bold=true`;
};

// Format team stats
const formatTeamStats = (team) => {
    return {
        members: team.members?.length || 0,
        projects: team.total_projects || 0,
        createdAgo: team.created_ago || 'Recently'
    };
};

// Clear search
const clearSearch = () => {
    state.searchQuery = '';
};

// Lifecycle hooks
onMounted(() => {
    initializeCarouselState(state.teamsData);
    setupAutoRotation();
});

onUnmounted(() => {
    cleanupIntervals();
    clearTimeout(searchTimeout);
});
</script>

<template>
    <Head title="Teams" />

    <AuthenticatedLayout>
        <!-- Main Content Container -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <!-- Full-width Page Header -->
            <div class="bg-white shadow-sm border-b border-gray-200 mb-8">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="text-2xl font-bold leading-tight text-gray-800">
                                Teams
                            </h2>
                            <p class="text-sm text-gray-600 mt-1">
                                {{ teams.length }} team{{ teams.length !== 1 ? 's' : '' }} found
                            </p>
                        </div>
                        <div class="flex space-x-2">
                            <SecondaryButton 
                                :route="route('teams.manage')" 
                                icon="settings" 
                                text="Manage Team" 
                                :disabled="state.isProcessing"
                            />
                            <SecondaryButton 
                                :route="route('teams.create')" 
                                variant="pink" 
                                icon="circle-plus" 
                                text="New Team" 
                                :disabled="state.isProcessing"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Left Column - Filters -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- Recent Activity -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Activity</h3>
                        <div class="space-y-4">
                            <div v-for="i in 3" :key="i" class="flex items-start gap-3">
                                <img 
                                    :src="`https://randomuser.me/api/portraits/${i % 2 === 0 ? 'women' : 'men'}/${i + 30}.jpg`"
                                    class="w-8 h-8 rounded-full object-cover mt-1" 
                                    :alt="`Team Member ${i}`"
                                />
                                <div>
                                    <p class="text-sm text-gray-800">
                                        <span class="font-medium">Team Member {{ i }}</span> 
                                        {{ ['created a new task', 'completed a project', 'updated the dashboard'][i - 1] }}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">{{ i }} hour{{ i > 1 ? 's' : '' }} ago</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Teams List -->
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
                                <input 
                                    v-model="state.searchQuery" 
                                    type="text"
                                    class="block w-full pl-10 pr-10 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:ring-pink-500 focus:border-pink-500 transition-colors"
                                    placeholder="Search teams..."
                                    :disabled="state.isProcessing"
                                />
                                <!-- Clear button -->
                                <button 
                                    v-if="state.searchQuery" 
                                    @click="clearSearch"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center hover:text-gray-600 transition-colors"
                                    :disabled="state.isProcessing"
                                >
                                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <!-- Loading indicator -->
                                <div v-if="state.isProcessing" class="absolute inset-y-0 right-8 pr-3 flex items-center">
                                    <svg class="h-4 w-4 text-gray-400 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Teams Grid -->
                    <div v-if="teams.length" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div v-for="team in teams" :key="team.id">
                            <div
                                class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-all duration-200"
                                :class="{ 'opacity-75': state.isProcessing }"
                            >
                                <Link :href="route('teams.show', team.id)" class="block">
                                    <div class="p-6">
                                        <div class="flex justify-between items-start mb-4">
                                            <h3 class="text-lg font-bold text-gray-800 truncate pr-2">{{ team.name }}</h3>
                                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 whitespace-nowrap">
                                                {{ formatTeamStats(team).members }} member{{ formatTeamStats(team).members !== 1 ? 's' : '' }}
                                            </span>
                                        </div>

                                        <!-- Team Members Carousel -->
                                        <div 
                                            class="mb-6 relative overflow-hidden rounded-lg bg-gray-50" 
                                            style="height: 222px;"
                                            @mouseenter="handleCarouselMouseEnter(team.id)"
                                            @mouseleave="handleCarouselMouseLeave(team.id)"
                                        >
                                            <div v-if="team.members && team.members.length > 0">
                                                <div 
                                                    class="flex transition-transform duration-500 ease-in-out h-full"
                                                    :style="{ transform: `translateX(-${team.currentSlide * 100}%)` }"
                                                >
                                                    <div 
                                                        v-for="(chunk, index) in chunkedMembers(team.members)" 
                                                        :key="index"
                                                        class="w-full flex-shrink-0 p-4 space-y-4"
                                                    >
                                                        <div 
                                                            v-for="member in chunk" 
                                                            :key="member.id || member.member_id"
                                                            class="flex items-center gap-3 p-2 hover:bg-white rounded-lg transition-colors"
                                                        >
                                                            <img 
                                                                :src="getMemberAvatar(member)"
                                                                :alt="member.name || 'Team member'"
                                                                class="w-10 h-10 rounded-full object-cover" 
                                                                loading="lazy"
                                                            />
                                                            <div class="min-w-0 flex-1">
                                                                <h4 class="font-medium text-gray-800 truncate">
                                                                    {{ member.name || member.email?.split('@')[0] || 'Unknown' }}
                                                                </h4>
                                                                <p class="text-sm text-gray-500 truncate">{{ member.role || 'Member' }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Carousel indicators -->
                                                <div v-if="chunkedMembers(team.members).length > 1" 
                                                     class="absolute bottom-2 left-1/2 transform -translate-x-1/2 flex space-x-2">
                                                    <button
                                                        v-for="(chunk, index) in chunkedMembers(team.members)"
                                                        :key="index"
                                                        @click.prevent="goToSlide(team.id, index)"
                                                        class="w-2 h-2 rounded-full transition-colors duration-200"
                                                        :class="team.currentSlide === index ? 'bg-pink-500' : 'bg-gray-300 hover:bg-gray-400'"
                                                        :aria-label="`Go to slide ${index + 1}`"
                                                    ></button>
                                                </div>
                                            </div>
                                            <div v-else class="flex items-center justify-center h-full text-gray-500">
                                                <div class="text-center">
                                                    <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                                                    </svg>
                                                    <p class="text-sm">No members yet</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Team Stats -->
                                        <div class="flex items-center justify-between text-sm text-gray-600">
                                            <div class="flex items-center gap-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                                </svg>
                                                <span>{{ formatTeamStats(team).projects }} active project{{ formatTeamStats(team).projects !== 1 ? 's' : '' }}</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                <span>{{ formatTeamStats(team).createdAgo }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </Link>

                                <!-- Footer Actions -->
                                <div class="border-t border-gray-100 bg-gray-50 px-6 py-3 flex justify-end gap-4">
                                    <button 
                                        @click="toggleVisibility(team.id, team.auth_id)"
                                        :disabled="state.isProcessing"
                                        class="text-gray-500 hover:text-gray-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                                        :title="team.is_visible ? 'Hide team' : 'Show team'"
                                    >
                                        <svg v-if="team.is_visible" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.956 9.956 0 012.062-3.368m3.05-2.568A9.969 9.969 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.953 9.953 0 01-4.181 5.568M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 3l18 18" />
                                        </svg>
                                    </button>
                                    <button 
                                        @click="goToEdit(team.id)" 
                                        :disabled="state.isProcessing"
                                        class="text-gray-500 hover:text-gray-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                                        title="Edit team"
                                    >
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

                    <!-- Empty State -->
                    <div v-else class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">
                            {{ state.searchQuery ? 'No teams found' : 'No teams yet' }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ state.searchQuery ? `No teams match "${state.searchQuery}". Try a different search term.` : 'Get started by creating a new team.' }}
                        </p>
                        <div class="mt-6 flex justify-center gap-3">
                            <SecondaryButton 
                                v-if="state.searchQuery"
                                @click="clearSearch" 
                                text="Clear Search" 
                                :disabled="state.isProcessing"
                            />
                            <SecondaryButton 
                                :route="route('teams.create')" 
                                variant="pink" 
                                icon="plus" 
                                text="Create Team" 
                                :disabled="state.isProcessing"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
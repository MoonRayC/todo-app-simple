<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, watch, onMounted, onUnmounted, computed } from 'vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import PrimaryModal from '@/Components/PrimaryModal.vue';

// Props from Laravel controller
const props = defineProps({
    teams: Object,
    auth_id: [String, Number],
    filters: Object,
});

// Reactive state for filters
const searchQuery = ref(props.filters.search || '');
const statusFilter = ref(props.filters.status || 'all');
const visibilityFilter = ref(props.filters.visibility || 'all');
const sortDirection = ref(props.filters.direction || 'desc');

// Loading and processing states
const isProcessing = ref(false);
const isDeleting = ref(false);
const processingTeamId = ref(null);

// Modal state
const showDeleteModal = ref(false);
const teamToDelete = ref(null);
const confirmationInput = ref('');

// Debouncing
let filterTimeout = null;
const DEBOUNCE_DELAY = 300;

// Computed properties for better reactivity
const teamsData = computed(() => props.teams?.data || []);
const paginationData = computed(() => ({
    links: props.teams?.links || [],
    from: props.teams?.from || 0,
    to: props.teams?.to || 0,
    total: props.teams?.total || 0
}));

// Check if confirmation input matches team name
const isDeleteConfirmationValid = computed(() => {
    return confirmationInput.value === teamToDelete.value?.name;
});

// Debounced filter application
const applyFilters = () => {
    if (isProcessing.value) return;

    clearTimeout(filterTimeout);
    filterTimeout = setTimeout(() => {
        isProcessing.value = true;

        const filterParams = {
            search: searchQuery.value || null,
            status: statusFilter.value !== 'all' ? (statusFilter.value === 'active' ? 1 : 0) : null,
            visibility: visibilityFilter.value !== 'all' ? (visibilityFilter.value === 'visible' ? 1 : 0) : null,
            direction: sortDirection.value,
        };

        router.get(route('teams.manage'), filterParams, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            onSuccess: () => {
                isProcessing.value = false;
            },
            onError: (errors) => {
                console.error('Filter error:', errors);
                isProcessing.value = false;
            },
            onFinish: () => {
                isProcessing.value = false;
            }
        });
    }, DEBOUNCE_DELAY);
};

// Watch filters with debouncing
watch([searchQuery, statusFilter, visibilityFilter, sortDirection], () => {
    applyFilters();
}, { deep: true });

// Clear search function
const clearSearch = () => {
    searchQuery.value = '';
};

// Reset all filters
const resetFilters = () => {
    searchQuery.value = '';
    statusFilter.value = 'all';
    visibilityFilter.value = 'all';
    sortDirection.value = 'desc';
};

// Toggle visibility with improved state management
const toggleVisibility = async (teamId) => {
    if (isProcessing.value || processingTeamId.value === teamId) return;

    processingTeamId.value = teamId;

    try {
        await new Promise((resolve, reject) => {
            router.patch(route('members.toggleVisibility', {
                team: teamId,
                user: props.auth_id,
            }), {}, {
                preserveScroll: true,
                onSuccess: () => {
                    processingTeamId.value = null;
                    resolve();
                },
                onError: (errors) => {
                    console.error('Toggle visibility error:', errors);
                    processingTeamId.value = null;
                    reject(errors);
                },
                onFinish: () => {
                    processingTeamId.value = null;
                }
            });
        });
    } catch (error) {
        console.error('Error toggling visibility:', error);
    }
};

// Toggle active status with improved state management
const toggleActive = async (teamId) => {
    if (isProcessing.value || processingTeamId.value === teamId) return;

    processingTeamId.value = teamId;

    try {
        await new Promise((resolve, reject) => {
            router.patch(route('teams.toggleActivation', teamId), {}, {
                preserveScroll: true,
                onSuccess: () => {
                    processingTeamId.value = null;
                    resolve();
                },
                onError: (errors) => {
                    console.error('Toggle active error:', errors);
                    processingTeamId.value = null;
                    reject(errors);
                },
                onFinish: () => {
                    processingTeamId.value = null;
                }
            });
        });
    } catch (error) {
        console.error('Error toggling active status:', error);
    }
};

// Sort teams function
const sortTeams = () => {
    if (isProcessing.value) return;

    sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
};

// Delete team functions with improved state management
const confirmDelete = (team) => {
    if (isDeleting.value) return;

    teamToDelete.value = team;
    confirmationInput.value = '';
    showDeleteModal.value = true;
};

const deleteTeam = async () => {
    if (!isDeleteConfirmationValid.value || isDeleting.value) return;

    isDeleting.value = true;

    try {
        await new Promise((resolve, reject) => {
            router.delete(route('teams.destroy', teamToDelete.value.id), {
                onSuccess: () => {
                    closeModal();
                    resolve();
                },
                onError: (errors) => {
                    console.error('Delete team error:', errors);
                    reject(errors);
                },
                onFinish: () => {
                    isDeleting.value = false;
                }
            });
        });
    } catch (error) {
        console.error('Error deleting team:', error);
        isDeleting.value = false;
    }
};

const editTeam = (team) => {
    if (isProcessing.value) return;

    isProcessing.value = true;

    try {
        router.get(route('teams.edit', team.id), {
            onFinish: () => {
                isProcessing.value = false;
            }
        });
    } catch (error) {
        console.error('Error editing team:', error);
        isProcessing.value = false;
    }
};

const closeModal = () => {
    showDeleteModal.value = false;
    teamToDelete.value = null;
    confirmationInput.value = '';
    isDeleting.value = false;
};

// Pagination handler
const handlePagination = (url) => {
    if (!url || isProcessing.value) return;

    isProcessing.value = true;

    router.get(url, {}, {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            isProcessing.value = false;
        },
        onError: (errors) => {
            console.error('Pagination error:', errors);
            isProcessing.value = false;
        },
        onFinish: () => {
            isProcessing.value = false;
        }
    });
};

// Format date helper
const formatDate = (dateString) => {
    try {
        return new Date(dateString).toLocaleDateString();
    } catch (error) {
        return 'Invalid Date';
    }
};

// Get team member count helper
const getTeamMemberCount = (team) => {
    return team.total_members ?? team.members_count ?? 0;
};

// Check if team is being processed
const isTeamProcessing = (teamId) => {
    return processingTeamId.value === teamId;
};

// Lifecycle hooks
onMounted(() => {
    // Any initialization if needed
});

onUnmounted(() => {
    clearTimeout(filterTimeout);
});
</script>

<template>

    <Head title="Manage Teams" />

    <AuthenticatedLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-2xl font-bold leading-tight text-gray-800">
                        <span class="inline-block pb-2 border-b-2 border-pink-600">Manage Teams</span>
                    </h2>
                    <p class="text-sm text-gray-600 mt-1">
                        {{ paginationData.total }} team{{ paginationData.total !== 1 ? 's' : '' }} total
                    </p>
                </div>
                <div class="flex space-x-3">
                    <SecondaryButton :route="route('teams.create')" variant="white" icon="circle-plus" text="New Team"
                        :disabled="isProcessing" />
                    <SecondaryButton :route="route('teams.index')" variant="pink" icon="arrow-left" text="Back to Teams"
                        :disabled="isProcessing" />
                </div>
            </div>

            <!-- Search and Filters -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Search -->
                    <div class="md:col-span-2">
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search Teams</label>
                        <div class="relative">
                            <input id="search" v-model="searchQuery" type="text" placeholder="Search by team name..."
                                class="block w-full pl-3 pr-10 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:ring-pink-500 focus:border-pink-500 transition-colors"
                                :disabled="isProcessing" />
                            <!-- Clear search button -->
                            <button v-if="searchQuery" @click="clearSearch"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center" :disabled="isProcessing">
                                <svg class="h-5 w-5 text-gray-400 hover:text-gray-600"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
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

                    <!-- Status Filter -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select id="status" v-model="statusFilter"
                            class="block w-full pl-3 pr-10 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:ring-pink-500 focus:border-pink-500 transition-colors"
                            :disabled="isProcessing">
                            <option value="all">All Statuses</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    <!-- Visibility Filter -->
                    <div>
                        <label for="visibility" class="block text-sm font-medium text-gray-700 mb-1">Visibility</label>
                        <select id="visibility" v-model="visibilityFilter"
                            class="block w-full pl-3 pr-10 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:ring-pink-500 focus:border-pink-500 transition-colors"
                            :disabled="isProcessing">
                            <option value="all">All Visibility</option>
                            <option value="visible">Visible</option>
                            <option value="hidden">Hidden</option>
                        </select>
                    </div>
                </div>

                <!-- Filter Actions -->
                <div class="flex justify-between items-center mt-4 pt-4 border-t border-gray-200">
                    <div class="text-sm text-gray-600">
                        {{ teamsData.length }} team{{ teamsData.length !== 1 ? 's' : '' }} found
                    </div>
                    <button @click="resetFilters" class="text-sm text-pink-600 hover:text-pink-700 font-medium"
                        :disabled="isProcessing">
                        Reset Filters
                    </button>
                </div>
            </div>

            <!-- Teams Table -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Team Name
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Members
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 transition-colors"
                                    @click="sortTeams" :class="{ 'opacity-50 cursor-not-allowed': isProcessing }">
                                    <div class="flex items-center">
                                        Created At
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="ml-1 h-4 w-4 transition-transform"
                                            :class="{ 'rotate-180': sortDirection === 'desc' }" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                                        </svg>
                                    </div>
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Visibility
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="team in teamsData" :key="team.id" class="hover:bg-gray-50 transition-colors"
                                :class="{ 'opacity-50': isTeamProcessing(team.id) }">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ team.name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                        {{ getTeamMemberCount(team) }} member{{ getTeamMemberCount(team) !== 1 ? 's' :
                                        '' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ formatDate(team.created_at) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <button @click="toggleActive(team.id)"
                                        :disabled="isTeamProcessing(team.id) || isProcessing"
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full transition-colors hover:opacity-80 disabled:cursor-not-allowed disabled:opacity-50"
                                        :class="team.is_active ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-red-100 text-red-800 hover:bg-red-200'">
                                        {{ team.is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <button @click="toggleVisibility(team.id)"
                                        :disabled="isTeamProcessing(team.id) || isProcessing"
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full transition-colors hover:opacity-80 disabled:cursor-not-allowed disabled:opacity-50"
                                        :class="team.is_visible
                                            ? 'bg-purple-100 text-purple-800 hover:bg-purple-200'
                                            : 'bg-yellow-100 text-yellow-800 hover:bg-yellow-200'">
                                        {{ team.is_visible ? 'Visible' : 'Hidden' }}
                                    </button>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-3">
                                        <button @click="editTeam(team)"
                                            class="text-pink-600 hover:text-pink-900 transition-colors"
                                            :class="{ 'pointer-events-none opacity-50': isProcessing }">
                                            Edit
                                        </button>
                                        <button @click="confirmDelete(team)" :disabled="isDeleting || isProcessing"
                                            class="text-red-600 hover:text-red-900 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="teamsData.length === 0">
                                <td colspan="6" class="px-6 py-8 text-center">
                                    <div class="text-gray-500">
                                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        <h3 class="text-lg font-medium text-gray-900 mb-1">No teams found</h3>
                                        <p class="text-sm">
                                            {{ searchQuery ? `No teams match "${searchQuery}". Try adjusting your search
                                            or filters.` : 'No teams match your current filters.' }}
                                        </p>
                                        <div class="mt-4 flex justify-center">
                                            <SecondaryButton @click="resetFilters" text="Clear Filters" variant="white"
                                                :disabled="isProcessing" />
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="paginationData.links.length > 3" class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Showing <span class="font-medium">{{ paginationData.from }}</span> to
                            <span class="font-medium">{{ paginationData.to }}</span> of
                            <span class="font-medium">{{ paginationData.total }}</span> results
                        </div>
                        <div class="flex space-x-1">
                            <template v-for="(link, index) in paginationData.links" :key="index">
                                <button v-if="link.url" @click="handlePagination(link.url)"
                                    :disabled="!link.url || isProcessing"
                                    class="px-3 py-1 rounded-md text-sm font-medium transition-colors" :class="{
                                        'bg-pink-600 text-white': link.active,
                                        'text-gray-700 hover:bg-gray-100 border border-gray-300': !link.active,
                                        'opacity-50 cursor-not-allowed': !link.url || isProcessing
                                    }" v-html="link.label"></button>
                                <span v-else
                                    class="px-3 py-1 rounded-md text-sm font-medium text-gray-400 cursor-not-allowed border border-gray-200"
                                    v-html="link.label"></span>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <PrimaryModal :show="showDeleteModal" @close="closeModal">
            <div class="p-6">
                <div class="flex items-center mb-4">
                    <div
                        class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                        <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        </svg>
                    </div>
                </div>
                <h2 class="text-lg font-medium text-gray-900 mb-4 text-center">
                    Confirm Team Deletion
                </h2>
                <p class="text-sm text-gray-600 mb-4 text-center">
                    Are you sure you want to delete the team "<span class="font-semibold text-gray-900">{{
                        teamToDelete?.name
                        }}</span>"?
                    This action cannot be undone and will remove all team data, including its connected <span
                        class="font-semibold text-gray-900">projects</span>.
                </p>
                <p class="text-sm text-gray-600 mb-4 text-center">
                    Please type <span class="font-mono font-bold bg-gray-100 px-1 rounded">{{ teamToDelete?.name
                        }}</span> to
                    confirm.
                </p>
                <input v-model="confirmationInput" type="text"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-pink-500 focus:ring-pink-500"
                    :placeholder="`Type '${teamToDelete?.name}' to confirm`" :disabled="isDeleting" />
                <div class="mt-6 flex justify-end space-x-3">
                    <button @click="closeModal" :disabled="isDeleting"
                        class="px-4 py-2 bg-white border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                        Cancel
                    </button>
                    <button @click="deleteTeam" :disabled="!isDeleteConfirmationValid || isDeleting"
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                        <span v-if="!isDeleting">Delete Team</span>
                        <span v-else class="flex items-center">
                            <svg class="w-4 h-4 mr-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4">
                                </circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            Deleting...
                        </span>
                    </button>
                </div>
            </div>
        </PrimaryModal>
    </AuthenticatedLayout>
</template>
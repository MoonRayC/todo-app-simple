<script setup>
import { ref, computed } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import TextButton from '@/Components/TextButton.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryModal from '@/Components/SecondaryModal.vue';

const props = defineProps({
    team: Object,
    authUser: Object,
});

const team = ref(props.team);
const memberError = ref('');
const isProcessing = ref(false);
const isRemovingMember = ref(false);

// Modal state
const showModal = ref(false);
const modalTitle = ref('');
const modalMessage = ref('');
const modalAction = ref(null);
const modalActionParams = ref([]);

// Main form for team data
const form = useForm({
    name: team.value.name,
    members: team.value.members ? [...team.value.members] : [],
});

// Add member input
const newMember = ref({
    email: '',
    role: ''
});

// Computed property to get current members with proper structure
const currentMembers = computed(() => {
    return team.value.members || [];
});

const validateEmail = (email) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

// Refresh team data with better error handling
const refreshTeamData = () => {
    router.reload({
        only: ['team'],
        preserveState: true,
        preserveScroll: true,
        onSuccess: (page) => {
            team.value = page.props.team;
            form.members = [...(page.props.team.members || [])];
            memberError.value = '';
        },
        onError: (errors) => {
            console.error('Failed to refresh team data:', errors);
            memberError.value = 'Failed to refresh team data. Please reload the page.';
        }
    });
};

// Update team name
const updateName = () => {
    if (!form.name.trim()) {
        memberError.value = 'Team name is required.';
        return;
    }

    form.put(route('teams.update', team.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            memberError.value = '';
        },
        onError: (errors) => {
            if (errors.team) memberError.value = errors.team;
            if (errors.name) memberError.value = errors.name;
        }
    });
};

// Show confirmation modal
const showConfirmation = (title, message, action, params = []) => {
    modalTitle.value = title;
    modalMessage.value = message;
    modalAction.value = action;
    modalActionParams.value = params;
    showModal.value = true;
};

// Handle modal confirmation
const handleConfirm = () => {
    showModal.value = false;
    if (modalAction.value) {
        modalAction.value(...modalActionParams.value);
    }
};

// Add member with improved state management
const addMember = () => {
    memberError.value = '';

    // Validation
    if (!newMember.value.email.trim()) {
        memberError.value = 'Email is required.';
        return;
    }
    if (!validateEmail(newMember.value.email)) {
        memberError.value = 'Please enter a valid email address.';
        return;
    }
    if (!newMember.value.role.trim()) {
        memberError.value = 'Role is required.';
        return;
    }

    // Check if member already exists in current state
    const existingMember = currentMembers.value.find(
        member => member.email.toLowerCase() === newMember.value.email.toLowerCase()
    );
    
    if (existingMember) {
        memberError.value = 'This user is already a member of the team.';
        return;
    }

    isProcessing.value = true;

    const addMemberForm = useForm({
        email: newMember.value.email.trim(),
        role: newMember.value.role.trim(),
    });

    addMemberForm.post(route('members.add', team.value.id), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            // Clear the form
            newMember.value = { email: '', role: '' };
            memberError.value = '';
            
            // Refresh team data to get updated member list
            setTimeout(() => {
                refreshTeamData();
            }, 100);
        },
        onError: (errors) => {
            if (errors.team) {
                memberError.value = errors.team;
            } else if (errors.email) {
                memberError.value = errors.email;
            } else if (errors.role) {
                memberError.value = errors.role;
            } else {
                memberError.value = 'Failed to add member. Please try again.';
            }
        },
        onFinish: () => {
            isProcessing.value = false;
        }
    });
};

// Remove member (owner only) with better state management
const removeMember = (memberId, index) => {
    if (isRemovingMember.value) return; // Prevent multiple clicks
    
    const member = currentMembers.value.find(m => m.member_id === memberId || m.id === memberId);
    const memberName = member ? (member.name || member.email.split('@')[0]) : 'this member';
    
    showConfirmation(
        'Remove Member',
        `Are you sure you want to remove ${memberName} from the team?`,
        executeRemoveMember,
        [memberId, index]
    );
};

const executeRemoveMember = (memberId, index) => {
    if (isRemovingMember.value) return; // Prevent multiple executions
    
    isRemovingMember.value = true;
    memberError.value = '';

    const removeMemberForm = useForm({});

    removeMemberForm.delete(route('members.remove', {
        team: team.value.id,
        user: memberId
    }), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            memberError.value = '';
            
            // Optimistically update the UI
            const updatedMembers = currentMembers.value.filter(
                member => member.member_id !== memberId && member.id !== memberId
            );
            team.value.members = updatedMembers;
            form.members = [...updatedMembers];
            
            // Refresh to ensure consistency
            setTimeout(() => {
                refreshTeamData();
            }, 100);
        },
        onError: (errors) => {
            if (errors.team) {
                memberError.value = errors.team;
            } else {
                memberError.value = 'Failed to remove member. Please try again.';
            }
            
            // Refresh on error to ensure state consistency
            refreshTeamData();
        },
        onFinish: () => {
            isRemovingMember.value = false;
        }
    });
};

// Leave team (non-owner) with improved error handling
const leaveTeam = () => {
    showConfirmation(
        'Leave Team',
        'Are you sure you want to leave this team? You will lose access to all team resources.',
        executeLeaveTeam
    );
};

const executeLeaveTeam = () => {
    memberError.value = '';

    const leaveTeamForm = useForm({});

    leaveTeamForm.post(route('members.leave', team.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            // Redirect to teams index page
            window.location.href = route('teams.index');
        },
        onError: (errors) => {
            if (errors.team) {
                memberError.value = errors.team;
            } else {
                memberError.value = 'Failed to leave team. Please try again.';
            }
        }
    });
};

// Helper function to get member display name
const getMemberDisplayName = (member) => {
    return member.name || member.email.split('@')[0];
};

// Helper function to get member avatar
const getMemberAvatar = (member) => {
    if (member.avatar) {
        return member.avatar;
    }
    
    const name = getMemberDisplayName(member);
    const bgColor = (member.avatar_bg || member.avatar_bg_color || '#808080').replace('#', '');
    return `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=${bgColor}&color=fff&bold=true`;
};

// Check if current user is team owner
const isTeamOwner = computed(() => {
    return team.value.user_id === props.authUser.id;
});

// Check if current user can perform member actions
const canManageMembers = (member) => {
    return isTeamOwner.value || member.member_id === props.authUser.id || member.id === props.authUser.id;
};
</script>

<template>
    <Head title="Edit Team" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl">
                    <div class="p-8 bg-white border-b border-gray-200">
                        <!-- Header -->
                        <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">
                                    <span class="inline-block pb-2 border-b-2 border-pink-600">Edit Team</span>
                                </h2>
                                <p class="mt-1 text-sm text-gray-500">Update your team details and members</p>
                            </div>
                            <TextButton :route="route('teams.index')" icon="arrow-left" text="Back to Teams" />
                        </div>

                        <!-- Team Name -->
                        <div class="mt-6">
                            <InputLabel for="name" value="Team Name" />
                            <div class="flex rounded-md shadow-sm border border-gray-300 focus-within:ring-2 focus-within:ring-pink-500 focus-within:border-pink-500">
                                <input 
                                    id="name" 
                                    v-model="form.name" 
                                    type="text"
                                    class="block w-full py-2 px-3 border-0 focus:ring-0 rounded-md"
                                    placeholder="Enter team name" 
                                    required 
                                />
                            </div>
                            <InputError class="mt-2" :message="form.errors.name" />
                        </div>

                        <!-- Current Members -->
                        <div class="mt-6">
                            <InputLabel value="Team Members" />
                            <div v-if="currentMembers.length > 0" class="space-y-3 mt-2">
                                <div 
                                    v-for="(member, index) in currentMembers" 
                                    :key="member.id || member.member_id || index"
                                    class="flex items-center justify-between p-3 bg-gray-50 rounded-lg transition-opacity duration-200"
                                    :class="{ 'opacity-50': isRemovingMember }"
                                >
                                    <div class="flex items-center space-x-4">
                                        <img 
                                            :src="getMemberAvatar(member)"
                                            :alt="getMemberDisplayName(member)"
                                            class="w-10 h-10 rounded-full object-cover" 
                                        />
                                        <div>
                                            <h4 class="font-medium text-gray-800">
                                                {{ getMemberDisplayName(member) }}
                                            </h4>
                                            <p class="text-sm text-gray-600">{{ member.email }}</p>
                                        </div>
                                        <span class="px-3 py-1 bg-white rounded-full text-sm font-medium">
                                            {{ member.role }}
                                        </span>
                                        <!-- Owner badge -->
                                        <span v-if="member.member_id === team.user_id || member.id === team.user_id" 
                                              class="px-2 py-1 bg-pink-100 text-pink-800 rounded-full text-xs font-medium">
                                            Owner
                                        </span>
                                    </div>

                                    <div v-if="canManageMembers(member)" class="flex items-center space-x-2">
                                        <!-- Remove button for owner -->
                                        <button 
                                            v-if="isTeamOwner && (member.member_id !== authUser.id && member.id !== authUser.id) && (member.member_id !== team.user_id && member.id !== team.user_id)"
                                            type="button" 
                                            @click="removeMember(member.member_id || member.id, index)"
                                            :disabled="isRemovingMember"
                                            class="text-red-500 hover:text-red-700 p-1 rounded-full hover:bg-red-50 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                            :aria-label="`Remove ${getMemberDisplayName(member)} from team`"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd"
                                                    d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                        <!-- Leave button for member -->
                                        <button 
                                            v-else-if="(member.member_id === authUser.id || member.id === authUser.id) && !isTeamOwner"
                                            type="button"
                                            @click="leaveTeam"
                                            class="text-red-500 hover:text-red-700 px-3 py-1 rounded-full hover:bg-red-50 transition-colors text-sm"
                                            aria-label="Leave team"
                                        >
                                            Leave
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="py-8 text-center text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                                </svg>
                                <p>No members in this team yet</p>
                                <p class="text-sm">Add members below to get started</p>
                            </div>
                        </div>

                        <!-- Add New Member Section (Only for team owner) -->
                        <div v-if="isTeamOwner" class="mt-6 pt-6 border-t border-gray-200">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-medium text-gray-800">Add New Member</h3>
                                <div>
                                    <TextButton 
                                        v-if="!isProcessing"
                                        :onClick="addMember" 
                                        icon="plus" 
                                        text="Add Member" 
                                    />
                                    <TextButton 
                                        v-else
                                        text="Adding..." 
                                        :disabled="true"
                                    />
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <!-- Email -->
                                <div class="col-span-2">
                                    <InputLabel for="new-member-email" value="Email" />
                                    <div class="flex rounded-md shadow-sm border border-gray-300 focus-within:ring-2 focus-within:ring-pink-500 focus-within:border-pink-500">
                                        <input 
                                            id="new-member-email" 
                                            v-model="newMember.email" 
                                            type="email"
                                            class="block w-full py-2 px-3 border-0 focus:ring-0 rounded-md"
                                            placeholder="member@example.com"
                                            :disabled="isProcessing"
                                        />
                                    </div>
                                </div>

                                <!-- Role -->
                                <div>
                                    <InputLabel for="new-member-role" value="Role" />
                                    <input 
                                        id="new-member-role" 
                                        v-model="newMember.role" 
                                        type="text"
                                        class="block w-full py-2 px-3 border border-gray-300 rounded-md focus:ring-pink-500 focus:border-pink-500"
                                        placeholder="e.g. Designer, Developer"
                                        :disabled="isProcessing"
                                    />
                                </div>
                            </div>
                            
                            <!-- Member Error Display -->
                            <InputError v-if="memberError" class="mt-2" :message="memberError" />
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-between items-center pt-6 border-t border-gray-200 mt-6">
                            <PrimaryButton 
                                @click="updateName" 
                                class="px-6 py-3"
                                :class="{ 'opacity-25': form.processing }" 
                                :disabled="form.processing"
                            >
                                <span v-if="!form.processing">Save Changes</span>
                                <span v-else class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Saving...
                                </span>
                            </PrimaryButton>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Confirmation Modal -->
        <SecondaryModal 
            :show="showModal" 
            :title="modalTitle" 
            :message="modalMessage" 
            @confirm="handleConfirm"
            @cancel="showModal = false" 
        />
    </AuthenticatedLayout>
</template>
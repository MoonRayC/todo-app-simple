<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, computed, onMounted } from 'vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import PrimaryModal from '@/Components/PrimaryModal.vue';

// Mock data for attributes
const attributes = ref([
    {
        id: 1,
        name: 'Priority',
        values: [
            { id: 1, name: 'High', color: '#dc3545' },
            { id: 2, name: 'Medium', color: '#ffc107' },
            { id: 3, name: 'Low', color: '#28a745' }
        ],
        created_at: '2023-10-15T08:30:00Z',
        is_active: true
    },
    {
        id: 2,
        name: 'Status',
        values: [
            { id: 1, name: 'To Do', color: '#6c757d' },
            { id: 2, name: 'In Progress', color: '#17a2b8' },
            { id: 3, name: 'Done', color: '#28a745' }
        ],
        created_at: '2023-10-20T10:15:00Z',
        is_active: true
    },
    {
        id: 3,
        name: 'Category',
        values: [
            { id: 1, name: 'Bug', color: '#dc3545' },
            { id: 2, name: 'Feature', color: '#007bff' },
            { id: 3, name: 'Improvement', color: '#6f42c1' }
        ],
        created_at: '2023-10-25T14:45:00Z',
        is_active: true
    }
]);

// State for new attribute creation
const showCreateModal = ref(false);
const newAttribute = ref({
    name: '',
    values: [{ name: '', color: '#808080' }]
});

// State for editing attribute values
const showValuesModal = ref(false);
const currentAttribute = ref(null);
const newValue = ref({ name: '', color: '#808080' });

// State for editing attribute
const showEditModal = ref(false);
const editingAttribute = ref(null);

// State for delete confirmation
const showDeleteModal = ref(false);
const deletingAttribute = ref(null);

// Processing states
const isProcessing = ref(false);

// Computed properties
const attributesData = computed(() => attributes.value);

// Open modal to create new attribute
const openCreateModal = () => {
    newAttribute.value = {
        name: '',
        values: [{ name: '', color: '#808080' }]
    };
    showCreateModal.value = true;
};

// Add a new empty value field
const addValueField = () => {
    newAttribute.value.values.push({ name: '', color: '#808080' });
};

// Remove a value field
const removeValueField = (index) => {
    if (newAttribute.value.values.length > 1) {
        newAttribute.value.values.splice(index, 1);
    }
};

// Create a new attribute
const createAttribute = () => {
    if (!newAttribute.value.name.trim()) return;

    isProcessing.value = true;

    // Simulate API call with timeout
    setTimeout(() => {
        const newAttr = {
            id: Math.max(...attributes.value.map(a => a.id)) + 1,
            name: newAttribute.value.name,
            values: newAttribute.value.values.filter(v => v.name.trim()),
            created_at: new Date().toISOString(),
            is_active: true
        };

        attributes.value.push(newAttr);
        showCreateModal.value = false;
        isProcessing.value = false;
    }, 500);
};

// Open modal to manage attribute values
const openValuesModal = (attribute) => {
    currentAttribute.value = JSON.parse(JSON.stringify(attribute));
    showValuesModal.value = true;
};

// Open modal to edit attribute
const openEditModal = (attribute) => {
    editingAttribute.value = JSON.parse(JSON.stringify(attribute));
    showEditModal.value = true;
};

// Open modal to delete attribute
const openDeleteModal = (attribute) => {
    deletingAttribute.value = attribute;
    showDeleteModal.value = true;
};

// Add a new value to the current attribute
const addNewValue = () => {
    if (!newValue.value.name.trim()) return;

    currentAttribute.value.values.push({
        id: Math.max(...currentAttribute.value.values.map(v => v.id), 0) + 1,
        name: newValue.value.name,
        color: newValue.value.color
    });

    newValue.value = { name: '', color: '#808080' };
};

// Remove a value from the current attribute
const removeValue = (index) => {
    currentAttribute.value.values.splice(index, 1);
};

// Save changes to attribute values
const saveAttributeValues = () => {
    isProcessing.value = true;

    // Simulate API call with timeout
    setTimeout(() => {
        const index = attributes.value.findIndex(a => a.id === currentAttribute.value.id);
        if (index !== -1) {
            attributes.value[index].values = currentAttribute.value.values;
        }

        showValuesModal.value = false;
        isProcessing.value = false;
    }, 500);
};

// Save changes to attribute
const saveAttribute = () => {
    isProcessing.value = true;

    // Simulate API call with timeout
    setTimeout(() => {
        const index = attributes.value.findIndex(a => a.id === editingAttribute.value.id);
        if (index !== -1) {
            attributes.value[index].name = editingAttribute.value.name;
        }

        showEditModal.value = false;
        isProcessing.value = false;
    }, 500);
};

// Delete attribute
const deleteAttribute = () => {
    isProcessing.value = true;

    // Simulate API call with timeout
    setTimeout(() => {
        const index = attributes.value.findIndex(a => a.id === deletingAttribute.value.id);
        if (index !== -1) {
            attributes.value.splice(index, 1);
        }

        showDeleteModal.value = false;
        isProcessing.value = false;
    }, 500);
};

// Toggle attribute active status
const toggleActive = (attribute) => {
    attribute.is_active = !attribute.is_active;
};

// Format date helper
const formatDate = (dateString) => {
    try {
        return new Date(dateString).toLocaleDateString();
    } catch (error) {
        return 'Invalid Date';
    }
};

// Close all modals
const closeModals = () => {
    showCreateModal.value = false;
    showValuesModal.value = false;
    showEditModal.value = false;
    showDeleteModal.value = false;
};
</script>

<template>

    <Head title="Manage Attributes" />

    <AuthenticatedLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-2xl font-bold leading-tight text-gray-800">
                        <span class="inline-block pb-2 border-b-2 border-indigo-600">Manage Attributes</span>
                    </h2>
                    <p class="text-sm text-gray-600 mt-1">
                        {{ attributesData.length }} attribute{{ attributesData.length !== 1 ? 's' : '' }} total
                    </p>
                </div>
                <div class="flex space-x-3">
                    <SecondaryButton @click="openCreateModal" variant="white" icon="circle-plus" text="New Attribute"
                        :disabled="isProcessing" />
                </div>
            </div>

            <!-- Attribute Values Tables -->
            <div v-for="attribute in attributesData" :key="'values-' + attribute.id"
                class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6 transition-all hover:shadow-md">
                <div class="flex justify-between items-center mb-4">
                    <div class="flex items-center space-x-3">
                        <h3 class="text-lg font-medium text-gray-900">{{ attribute.name }} Values</h3>
                        <button @click="toggleActive(attribute)"
                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full transition-colors hover:opacity-80"
                            :class="attribute.is_active ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-red-100 text-red-800 hover:bg-red-200'">
                            {{ attribute.is_active ? 'Active' : 'Inactive' }}
                        </button>
                    </div>
                    <div class="flex items-center space-x-2">
                        <button @click="openEditModal(attribute)" 
                            class="p-1.5 rounded-md text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 transition-colors"
                            :disabled="isProcessing">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                            </svg>
                        </button>
                        <button @click="openDeleteModal(attribute)" 
                            class="p-1.5 rounded-md text-gray-500 hover:text-red-600 hover:bg-red-50 transition-colors"
                            :disabled="isProcessing">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <button @click="openValuesModal(attribute)"
                            class="text-sm text-indigo-600 hover:text-indigo-700 font-medium px-3 py-1.5 rounded-md hover:bg-indigo-50 transition-colors">
                            Manage Values
                        </button>
                    </div>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Name
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Color
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="value in attribute.values" :key="value.id">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ value.name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-6 h-6 rounded mr-2 border border-gray-300" :style="{ backgroundColor: value.color }"></div>
                                    <span class="text-sm text-gray-500">{{ value.color }}</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Create Attribute Modal -->
        <PrimaryModal :show="showCreateModal" @close="closeModals" max-width="lg">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Create New Attribute</h2>

                <div class="mb-4">
                    <label for="attribute-name" class="block text-sm font-medium text-gray-700 mb-1">Attribute
                        Name</label>
                    <input id="attribute-name" v-model="newAttribute.name" type="text"
                        placeholder="e.g., Priority, Status, Category"
                        class="block w-full pl-3 pr-10 py-2.5 text-sm border border-gray-300 rounded-lg bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 transition-colors" />
                </div>

                <div class="mb-4">
                    <div class="flex justify-between items-center mb-2">
                        <label class="block text-sm font-medium text-gray-700">Values</label>
                        <button @click="addValueField" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                            </svg>
                            Add Value
                        </button>
                    </div>

                    <div v-for="(value, index) in newAttribute.values" :key="index"
                        class="flex items-center space-x-2 mb-2">
                        <input v-model="value.name" type="text" placeholder="Value name"
                            class="flex-1 pl-3 pr-10 py-2.5 text-sm border border-gray-300 rounded-lg bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 transition-colors" />
                        <div class="relative">
                            <input v-model="value.color" type="color"
                                class="w-10 h-10 border border-gray-300 rounded-lg bg-gray-50 cursor-pointer opacity-0 absolute inset-0" />
                            <div class="w-10 h-10 rounded border border-gray-300" :style="{ backgroundColor: value.color }"></div>
                        </div>
                        <button @click="removeValueField(index)" class="text-red-500 hover:text-red-700 p-1.5 rounded hover:bg-red-50 transition-colors"
                            v-if="newAttribute.values.length > 1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <button @click="closeModals" :disabled="isProcessing"
                        class="px-4 py-2 bg-white border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                        Cancel
                    </button>
                    <button @click="createAttribute" :disabled="!newAttribute.name.trim() || isProcessing"
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                        <span v-if="!isProcessing">Create Attribute</span>
                        <span v-else class="flex items-center">
                            <svg class="w-4 h-4 mr-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Creating...
                        </span>
                    </button>
                </div>
            </div>
        </PrimaryModal>

        <!-- Manage Values Modal -->
        <PrimaryModal :show="showValuesModal" @close="closeModals" max-width="lg">
            <div class="p-6" v-if="currentAttribute">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Manage Values for {{ currentAttribute.name }}</h2>

                <div class="mb-4">
                    <div class="flex justify-between items-center mb-2">
                        <label class="block text-sm font-medium text-gray-700">Add New Value</label>
                    </div>

                    <div class="flex items-center space-x-2 mb-4">
                        <input v-model="newValue.name" type="text" placeholder="Value name"
                            class="flex-1 pl-3 pr-10 py-2.5 text-sm border border-gray-300 rounded-lg bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 transition-colors" />
                        <div class="relative">
                            <input v-model="newValue.color" type="color"
                                class="w-10 h-10 border border-gray-300 rounded-lg bg-gray-50 cursor-pointer opacity-0 absolute inset-0" />
                            <div class="w-10 h-10 rounded border border-gray-300" :style="{ backgroundColor: newValue.color }"></div>
                        </div>
                        <button @click="addNewValue" :disabled="!newValue.name.trim()"
                            class="px-3 py-2.5 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed text-sm font-medium transition-colors">
                            Add
                        </button>
                    </div>
                </div>

                <div class="mb-4">
                    <h3 class="text-md font-medium text-gray-700 mb-2">Current Values</h3>

                    <div v-if="currentAttribute.values.length === 0" class="text-sm text-gray-500 py-2 text-center">
                        No values added yet.
                    </div>

                    <div v-else class="divide-y divide-gray-200">
                        <div v-for="(value, index) in currentAttribute.values" :key="index"
                            class="py-3 flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="flex items-center">
                                    <div class="w-6 h-6 rounded mr-3 border border-gray-300" :style="{ backgroundColor: value.color }"></div>
                                    <span class="text-sm font-medium text-gray-900">{{ value.name }}</span>
                                </div>
                                <span class="text-sm text-gray-500">{{ value.color }}</span>
                            </div>
                            <button @click="removeValue(index)" class="text-red-500 hover:text-red-700 p-1.5 rounded hover:bg-red-50 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <button @click="closeModals" :disabled="isProcessing"
                        class="px-4 py-2 bg-white border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                        Cancel
                    </button>
                    <button @click="saveAttributeValues" :disabled="isProcessing"
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                        <span v-if="!isProcessing">Save Changes</span>
                        <span v-else class="flex items-center">
                            <svg class="w-4 h-4 mr-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Saving...
                        </span>
                    </button>
                </div>
            </div>
        </PrimaryModal>

        <!-- Edit Attribute Modal -->
        <PrimaryModal :show="showEditModal" @close="closeModals" max-width="md">
            <div class="p-6" v-if="editingAttribute">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Edit Attribute</h2>

                <div class="mb-4">
                    <label for="edit-attribute-name" class="block text-sm font-medium text-gray-700 mb-1">Attribute Name</label>
                    <input id="edit-attribute-name" v-model="editingAttribute.name" type="text"
                        class="block w-full pl-3 pr-10 py-2.5 text-sm border border-gray-300 rounded-lg bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 transition-colors" />
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <button @click="closeModals" :disabled="isProcessing"
                        class="px-4 py-2 bg-white border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                        Cancel
                    </button>
                    <button @click="saveAttribute" :disabled="!editingAttribute.name.trim() || isProcessing"
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                        <span v-if="!isProcessing">Save Changes</span>
                        <span v-else class="flex items-center">
                            <svg class="w-4 h-4 mr-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Saving...
                        </span>
                    </button>
                </div>
            </div>
        </PrimaryModal>

        <!-- Delete Confirmation Modal -->
        <PrimaryModal :show="showDeleteModal" @close="closeModals" max-width="md">
            <div class="p-6" v-if="deletingAttribute">
                <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h2 class="text-lg font-medium text-gray-900 text-center mb-2">Delete Attribute</h2>
                <p class="text-sm text-gray-500 text-center mb-4">
                    Are you sure you want to delete the "{{ deletingAttribute.name }}" attribute? This action cannot be undone.
                </p>

                <div class="mt-6 flex justify-center space-x-3">
                    <button @click="closeModals" :disabled="isProcessing"
                        class="px-4 py-2 bg-white border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                        Cancel
                    </button>
                    <button @click="deleteAttribute" :disabled="isProcessing"
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                        <span v-if="!isProcessing">Delete Attribute</span>
                        <span v-else class="flex items-center">
                            <svg class="w-4 h-4 mr-2 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Deleting...
                        </span>
                    </button>
                </div>
            </div>
        </PrimaryModal>
    </AuthenticatedLayout>
</template>
<script setup>
import { computed, ref } from 'vue';

// =============================================================================
// Components
// =============================================================================
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { router } from '@inertiajs/vue3';

// =============================================================================
// Constants
// =============================================================================
const CONFIG = {
    ROUTES: {
        DESTROY: '/admin/feedback'
    }
};

// =============================================================================
// Props
// =============================================================================
const props = defineProps({
    feedbacks: {
        type: Array,
        default: () => []
    }
});

// =============================================================================
// Reactive State
// =============================================================================
const searchQuery = ref('');
const selectedFeedback = ref(null);
const viewModalOpen = ref(false);
const deleteModalOpen = ref(false);
const feedbackToDelete = ref(null);

// =============================================================================
// Computed Properties
// =============================================================================
const filteredFeedbacks = computed(() => {
    if (!searchQuery.value) return props.feedbacks;
    const query = searchQuery.value.toLowerCase();
    return props.feedbacks.filter(item =>
        item.name.toLowerCase().includes(query) ||
        item.email.toLowerCase().includes(query) ||
        item.message.toLowerCase().includes(query)
    );
});

const hasFeedbacks = computed(() => props.feedbacks?.length > 0);

// =============================================================================
// Methods
// =============================================================================
/**
 * Format date for display
 * @param {string} dateString - ISO date string
 */
const formatDate = (dateString) => {
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    }).format(date);
};

/**
 * View feedback details
 * @param {Object} feedback - Feedback object
 */
const viewFeedback = (feedback) => {
    selectedFeedback.value = feedback;
    viewModalOpen.value = true;
};

/**
 * Close view modal
 */
const closeViewModal = () => {
    viewModalOpen.value = false;
    selectedFeedback.value = null;
};

/**
 * Open delete confirmation modal
 * @param {number} id - Feedback ID
 */
const confirmDelete = (id) => {
    feedbackToDelete.value = id;
    deleteModalOpen.value = true;
};

/**
 * Delete feedback
 */
const deleteFeedback = () => {
    if (feedbackToDelete.value) {
        router.delete(`${CONFIG.ROUTES.DESTROY}/${feedbackToDelete.value}`, {
            onFinish: () => {
                deleteModalOpen.value = false;
                feedbackToDelete.value = null;
            }
        });
    }
};

/**
 * Cancel delete
 */
const cancelDelete = () => {
    deleteModalOpen.value = false;
    feedbackToDelete.value = null;
};

/**
 * Copy email to clipboard
 * @param {string} email - Email address
 */
const copyEmail = (email) => {
    navigator.clipboard.writeText(email);
};
</script>

<template>
    <AuthenticatedLayout>
        <div class="max-w-5xl mx-auto p-6">
            <!-- Page Header -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900">User Feedback Inbox</h2>
                    <p class="text-gray-500 text-sm mt-1">View and manage feedback from your users</p>
                </div>
                <div class="inline-flex items-center px-3 py-1 bg-purple-50 text-purple-700 text-sm font-semibold rounded-lg">
                    {{ feedbacks.length }} Messages
                </div>
            </div>

            <!-- Search -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
                <div class="relative">
                    <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Search by name, email, or message..."
                        class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all outline-none"
                    />
                </div>
            </div>

            <!-- Empty State -->
            <div v-if="!hasFeedbacks" class="bg-white p-10 rounded-xl shadow-sm border border-gray-100 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <p class="text-gray-500 text-lg mb-2">No feedback messages yet.</p>
                <p class="text-gray-400 text-sm">When users submit feedback, it will appear here.</p>
            </div>

            <!-- Feedback List -->
            <div v-else class="space-y-4">
                <div
                    v-for="item in filteredFeedbacks"
                    :key="item.id"
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-200"
                >
                    <div class="flex flex-col md:flex-row justify-between gap-4">
                        <!-- User Info & Message -->
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-bold">
                                    {{ item.name.charAt(0).toUpperCase() }}
                                </div>
                                <div>
                                    <span class="font-bold text-gray-900">{{ item.name }}</span>
                                    <button
                                        @click="copyEmail(item.email)"
                                        class="ml-2 text-sm text-gray-400 hover:text-purple-600 transition-colors"
                                        :title="item.email"
                                    >
                                        ({{ item.email }})
                                    </button>
                                </div>
                                <span class="ml-auto text-xs text-gray-300 hidden md:inline-flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ formatDate(item.created_at) }}
                                </span>
                            </div>

                            <div class="bg-gray-50 p-4 rounded-xl relative">
                                <svg class="w-5 h-5 text-gray-300 absolute top-3 left-3" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                                </svg>
                                <p class="text-gray-700 leading-relaxed pl-6 italic">
                                    {{ item.message }}
                                </p>
                            </div>

                            <span class="md:hidden text-xs text-gray-300 mt-2 inline-flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ formatDate(item.created_at) }}
                            </span>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-start gap-2 md:flex-col md:items-end">
                            <button
                                @click="viewFeedback(item)"
                                class="inline-flex items-center px-3 py-1.5 text-purple-600 hover:text-purple-900 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors duration-150"
                            >
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                View
                            </button>
                            <button
                                @click="confirmDelete(item.id)"
                                class="inline-flex items-center px-3 py-1.5 text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 rounded-lg transition-colors duration-150"
                            >
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- View Modal -->
            <Teleport to="body">
                <Transition
                    enter-active-class="transition ease-out duration-200"
                    enter-from-class="opacity-0"
                    enter-to-class="opacity-100"
                    leave-active-class="transition ease-in duration-150"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div v-if="viewModalOpen" class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
                        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="closeViewModal"></div>
                            <div class="inline-block align-bottom bg-white rounded-2xl px-6 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                                <div class="absolute top-4 right-4">
                                    <button @click="closeViewModal" class="text-gray-400 hover:text-gray-600 transition-colors">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                                <div v-if="selectedFeedback">
                                    <div class="flex items-center mb-4">
                                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-bold text-lg mr-3">
                                            {{ selectedFeedback.name.charAt(0).toUpperCase() }}
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-bold text-gray-900">{{ selectedFeedback.name }}</h3>
                                            <p class="text-sm text-gray-500">{{ selectedFeedback.email }}</p>
                                        </div>
                                    </div>
                                    <div class="bg-gray-50 p-4 rounded-xl mb-4">
                                        <p class="text-gray-700 leading-relaxed whitespace-pre-wrap">{{ selectedFeedback.message }}</p>
                                    </div>
                                    <p class="text-xs text-gray-400">Received on {{ formatDate(selectedFeedback.created_at) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </Transition>
            </Teleport>

            <!-- Delete Confirmation Modal -->
            <Teleport to="body">
                <Transition
                    enter-active-class="transition ease-out duration-200"
                    enter-from-class="opacity-0"
                    enter-to-class="opacity-100"
                    leave-active-class="transition ease-in duration-150"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div v-if="deleteModalOpen" class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
                        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="cancelDelete"></div>
                            <div class="inline-block align-bottom bg-white rounded-2xl px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                                <div class="sm:flex sm:items-start">
                                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                        <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    </div>
                                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                        <h3 class="text-lg leading-6 font-bold text-gray-900">Delete Feedback</h3>
                                        <div class="mt-2">
                                            <p class="text-sm text-gray-500">Are you sure you want to delete this message? This action cannot be undone.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse gap-3">
                                    <button
                                        @click="deleteFeedback"
                                        class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm"
                                    >
                                        Delete
                                    </button>
                                    <button
                                        @click="cancelDelete"
                                        class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:w-auto sm:text-sm"
                                    >
                                        Cancel
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </Transition>
            </Teleport>
        </div>
    </AuthenticatedLayout>
</template>

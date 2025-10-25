<script setup>
import { ref, onUnmounted, watch } from 'vue'
import { Link, usePage, router } from '@inertiajs/vue3'
import {
    BellIcon,
    CalendarIcon,
    HomeIcon,
    ClipboardDocumentIcon,
    RectangleGroupIcon,
    Cog6ToothIcon,
    QuestionMarkCircleIcon,
    ArrowLeftOnRectangleIcon,
    UserCircleIcon,
    CogIcon,
    ExclamationCircleIcon
} from '@heroicons/vue/24/outline'
import NavLink from '@/Components/NavLink.vue'
import SearchInput from '@/Components/SearchInput.vue'
import Toast from '@/Components/Toast.vue'

const { props } = usePage()
const user = props.auth.user

const leftDrawerOpen = ref(true)
const searchQuery = ref('')

// Toast state (queue)
const toasts = ref([])

const addToast = (message, type = 'success') => {
    const id = Date.now() + Math.random()
    toasts.value.push({ id, message, type })

    // Auto remove after 5s
    setTimeout(() => {
        toasts.value = toasts.value.filter(t => t.id !== id)
    }, 5000)
}

// Handle flash messages from backend
const handleFlashMessages = (flash) => {
    if (!flash) return

    if (flash.success) {
        addToast(flash.success, 'success')
    } else if (flash.danger) {
        addToast(flash.danger, 'danger')
    } else if (flash.error) {
        addToast(flash.error, 'danger')
    } else if (flash.warning) {
        addToast(flash.warning, 'warning')
    } else if (flash.info) {
        addToast(flash.info, 'info')
    } else if (flash.message && flash.alertType) {
        const alertTypeMap = {
            success: 'success',
            danger: 'danger',
            error: 'danger',
            warning: 'warning',
            info: 'info'
        }
        const type = alertTypeMap[flash.alertType.toLowerCase()] || 'info'
        addToast(flash.message, type)
    }
}

// Watch for flash messages in props
watch(() => props.flash, (flash) => {
    console.log('Flash data received:', flash)
    handleFlashMessages(flash)
}, {
    immediate: true,
    deep: true
})
// Listen for Inertia navigation events
const unwatch = router.on('success', (event) => {
    const flash = event.detail.page.props.flash
    handleFlashMessages(flash)
})

onUnmounted(() => {
    unwatch()
})
</script>

<template>
    <div class="flex flex-col h-screen bg-gray-50 font-sans">
        <!-- Toast container (multiple) -->
        <div class="fixed top-4 right-4 space-y-3 z-50">
            <Toast v-for="toast in toasts" :key="toast.id" :show="true" :message="toast.message" :type="toast.type"
                @close="toasts = toasts.filter(t => t.id !== toast.id)" />
        </div>

        <!-- Header -->
        <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-10">
            <div class="flex items-center justify-between px-6 py-3">
                <!-- Logo/Brand -->
                <div class="flex items-center gap-4">
                    <button @click="leftDrawerOpen = !leftDrawerOpen" class="p-2 rounded-lg hover:bg-gray-100">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    <div class="font-bold text-2xl text-gray-800 flex items-center">
                        <span class="text-red-500">Task</span>
                        <span class="text-gray-700">Tic</span>
                    </div>
                </div>

                <!-- Search bar -->
                <div class="flex-1 max-w-xl mx-6">
                    <SearchInput v-model="searchQuery" placeholder="Search tasks, projects..." show-search-button
                        @search="performSearch" />
                </div>

                <!-- Right side controls -->
                <div class="flex items-center gap-2">
                    <button
                        class="p-2.5 bg-gray-50 text-gray-600 rounded-lg hover:bg-gray-100 transition-colors relative">
                        <BellIcon class="h-5 w-5" />
                        <span
                            class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white"></span>
                    </button>
                    <button class="p-2.5 bg-gray-50 text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
                        <CalendarIcon class="h-5 w-5" />
                    </button>
                    <div class="flex items-center gap-3 ml-2">
                        <div class="flex flex-col items-end">
                            <div class="text-sm font-medium text-gray-600">{{ new Date().toLocaleDateString('en-US', {
                                weekday: 'long' }) }}</div>
                            <div class="text-xs font-medium text-red-500">{{ new Date().toLocaleDateString() }}</div>
                        </div>
                        <div class="relative">
                            <img :src="`https://ui-avatars.com/api/?name=${user.fullname}&background=ffffff&color=ef4444&bold=true`"
                                class="w-9 h-9 rounded-full ring-2 ring-red-200 cursor-pointer hover:ring-red-300 transition-all" />
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="flex flex-1 overflow-hidden">
            <!-- Left Drawer -->
            <aside v-if="leftDrawerOpen"
                class="w-64 bg-gradient-to-b from-pink-600 to-pink-700 text-white flex flex-col h-full shadow-lg z-10">
                <!-- Profile Section -->
                <div class="p-5 pb-3 border-b border-white/10">
                    <div class="flex items-center gap-4">
                        <div class="relative">
                            <img :src="`https://ui-avatars.com/api/?name=${user.fullname}&background=ffffff&color=ef4444&bold=true`"
                                class="w-12 h-12 rounded-full ring-3 ring-white/20 hover:ring-white/30 transition-all" />
                        </div>
                        <div>
                            <p class="font-bold text-white text-lg truncate max-w-[160px]">{{ user.fullname }}</p>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-1 py-4 overflow-y-auto">
                    <ul class="space-y-2">
                        <NavLink href="/dashboard" :icon="HomeIcon" label="Dashboard"
                            :active="route().current('dashboard')" />
                        <NavLink href="/vitals" :icon="ExclamationCircleIcon" label="Vital Task"
                            :active="route().current('vitals')" />
                        <NavLink href="/tasks" :icon="ClipboardDocumentIcon" label="My Tasks" :badge="12"
                            :active="route().current('tasks')" />
                        <NavLink href="/projects" :icon="RectangleGroupIcon" label="Projects"
                            :active="route().current('projects.index')" />
                        <NavLink href="/attributes" :icon="CogIcon" label="Attributes"
                            :active="route().current('attributes')" />
                        <NavLink href="/teams" :icon="UserCircleIcon" label="Team"
                            :active="route().current('teams.index')" />
                        <NavLink href="/settings" :icon="Cog6ToothIcon" label="Settings"
                            :active="route().current('settings')" />
                        <NavLink href="/help" :icon="QuestionMarkCircleIcon" label="Help Center"
                            :active="route().current('help')" />
                    </ul>
                </nav>

                <!-- Bottom Actions -->
                <div class="p-3 border-t border-white/10">
                    <Link :href="route('logout')" method="post" as="button"
                        class="flex items-center gap-3 p-3 rounded-lg hover:bg-white/10 text-white/90 hover:text-white transition-all w-full">
                    <div class="p-2">
                        <ArrowLeftOnRectangleIcon class="h-5 w-5" />
                    </div>
                    <span class="font-medium">Logout</span>
                    </Link>
                </div>
            </aside>

            <!-- Collapsed Left Drawer -->
            <aside v-else
                class="w-15 bg-gradient-to-b from-pink-600 to-pink-700 text-white flex flex-col h-full shadow-lg z-10">
                <!-- Profile Icon -->
                <div class="p-4 flex justify-center border-b border-white/10">
                    <img :src="`https://ui-avatars.com/api/?name=${user.fullname}&background=ffffff&color=ef4444&bold=true`"
                        class="w-10 h-10 rounded-full ring-2 ring-white/20 hover:ring-white/30 transition-all" />
                </div>

                <!-- Navigation Icons -->
                <nav class="flex-1 p-2 flex flex-col items-center space-y-3 pt-4">
                    <Link href="/dashboard" class="p-3 rounded-lg bg-white/10 text-white">
                    <HomeIcon class="h-5 w-5" />
                    </Link>
                    <Link href="/vitals"
                        class="p-3 rounded-lg hover:bg-white/10 text-white/80 hover:text-white transition-all">
                    <ExclamationCircleIcon class="h-5 w-5" />
                    </Link>
                    <Link href="/tasks"
                        class="p-3 rounded-lg hover:bg-white/10 text-white/80 hover:text-white transition-all">
                    <ClipboardDocumentIcon class="h-5 w-5" />
                    </Link>
                    <Link href="/projects"
                        class="p-3 rounded-lg hover:bg-white/10 text-white/80 hover:text-white transition-all">
                    <RectangleGroupIcon class="h-5 w-5" />
                    </Link>
                    <Link href="/attributes"
                        class="p-3 rounded-lg hover:bg-white/10 text-white/80 hover:text-white transition-all">
                    <CogIcon class="h-5 w-5" />
                    </Link>
                    <Link href="/team"
                        class="p-3 rounded-lg hover:bg-white/10 text-white/80 hover:text-white transition-all">
                    <UserCircleIcon class="h-5 w-5" />
                    </Link>
                </nav>

                <!-- Bottom Icons -->
                <div class="p-2 border-t border-white/10 flex flex-col items-center space-y-3">
                    <Link href="/settings"
                        class="p-3 rounded-lg hover:bg-white/10 text-white/80 hover:text-white transition-all">
                    <Cog6ToothIcon class="h-5 w-5" />
                    </Link>
                    <Link href="/help"
                        class="p-3 rounded-lg hover:bg-white/10 text-white/80 hover:text-white transition-all">
                    <QuestionMarkCircleIcon class="h-5 w-5" />
                    </Link>
                    <Link :href="route('logout')" method="post" as="button"
                        class="p-3 rounded-lg hover:bg-white/10 text-white/80 hover:text-white transition-all">
                    <ArrowLeftOnRectangleIcon class="h-5 w-5" />
                    </Link>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto bg-gray-50 p-6">
                <slot />
            </main>
        </div>
    </div>
</template>

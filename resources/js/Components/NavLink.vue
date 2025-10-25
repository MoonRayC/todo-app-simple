<script setup>
import { Link } from '@inertiajs/vue3'

const props = defineProps({
    href: {
        type: String,
        required: true
    },
    icon: {
        type: Object,
        required: true
    },
    label: {
        type: String,
        required: true
    },
    active: {
        type: Boolean,
        default: false
    },
    badge: {
        type: [String, Number],
        default: null
    },
    collapsed: {
        type: Boolean,
        default: false
    }
})
</script>

<template>
    <li>
        <Link 
            :href="href"
            :class="[ 
                'relative flex items-center gap-2 p-2 rounded-lg transition-all',
                active 
                    ? 'bg-white/10 text-white font-medium'
                    : 'text-white/90 hover:bg-white/10 hover:text-white',
                collapsed ? 'justify-center' : ''
            ]"
        >
            <div 
                :class="[ 
                    'p-1 rounded-lg relative',
                    active ? 'bg-white/10' : 'bg-transparent'
                ]"
            >
                <component :is="icon" class="h-6 w-6" />

                <!-- Badge for collapsed mode -->
                <span 
                    v-if="badge && collapsed"
                    class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] px-1.5 py-0.5 rounded-full"
                >
                    {{ badge }}
                </span>
            </div>
            
            <!-- Label (hidden when collapsed) -->
            <span v-if="!collapsed" class="truncate text-md">{{ label }}</span>
            
            <!-- Badge for expanded mode -->
            <span 
                v-if="badge && !collapsed"
                class="ml-auto bg-white/10 text-xs px-2 py-0.5 rounded-full"
            >
                {{ badge }}
            </span>
        </Link>
    </li>
</template>

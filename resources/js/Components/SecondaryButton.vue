<template>
    <button @click="$inertia.visit(route)" :class="[
        'flex items-center px-4 py-2 rounded-md shadow-sm text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500',
        variant === 'pink'
            ? 'bg-pink-600 border border-transparent text-white hover:bg-pink-700'
            : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50'
    ]">
        <slot name="icon">
            <svg v-if="icon === 'settings'" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2"
                :class="variant === 'pink' ? 'text-white' : 'text-gray-500'" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <svg v-else-if="icon === 'circle-plus'" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2"
                :class="variant === 'pink' ? 'text-white' : 'text-gray-500'" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <svg v-else-if="icon === 'plus'" xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5"
                :class="variant === 'pink' ? 'text-white' : 'text-gray-500'" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            <svg v-else-if="icon === 'edit'" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2"
                :class="variant === 'pink' ? 'text-white' : 'text-gray-500'" viewBox="0 0 20 20" fill="currentColor">
                <path
                    d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
            </svg>
            <svg v-else-if="icon === 'arrow-left'" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2"
                :class="variant === 'pink' ? 'text-white' : 'text-gray-500'" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd"
                    d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z"
                    clip-rule="evenodd" />
            </svg>
        </slot>
        <slot>{{ text }}</slot>
    </button>
</template>

<script>
export default {
    props: {
        route: {
            type: [String, Object],
            required: true
        },
        variant: {
            type: String,
            default: 'white',
            validator: value => ['white', 'pink'].includes(value)
        },
        text: {
            type: String,
            default: ''
        },
        icon: {
            type: String,
            default: '',
            validator: value => ['', 'settings', 'circle-plus', 'plus', 'edit', 'arrow-left'].includes(value)
        }
    }
}
</script>
<template>
    <button 
        type="button" 
        @click="handleClick"
        class="flex items-center text-pink-600 hover:text-pink-700 font-medium transition-colors"
    >
        <!-- Icon -->
        <slot name="icon">
            <svg v-if="icon === 'arrow-left'" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd"
                      d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z"
                      clip-rule="evenodd" />
            </svg>
            <svg v-else-if="icon === 'plus'" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd"
                      d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"
                      clip-rule="evenodd" />
            </svg>
        </slot>

        <!-- Text -->
        <slot>{{ text }}</slot>
    </button>
</template>

<script>
export default {
    props: {
        route: {
            type: [String, Object],
            default: null
        },
        text: {
            type: String,
            default: ''
        },
        icon: {
            type: String,
            default: '',
            validator: (value) => ['', 'arrow-left', 'plus'].includes(value)
        },
        onClick: {
            type: Function,
            default: null
        }
    },
    methods: {
        handleClick() {
            if (this.route) {
                this.$inertia.visit(this.route);
            } else if (this.onClick) {
                this.onClick();
            }
        }
    }
}
</script>

<script setup>
const props = defineProps({
    icon: { type: [Object, Function], default: null },
    bgColor: { type: String, default: 'bg-pink-600' },
    textColor: { type: String, default: 'text-white' },
    disabled: { type: Boolean, default: false }
});

defineEmits(['click']);
</script>

<template>
    <button class="relative flex items-center justify-center px-4 py-2 rounded-lg transition-colors duration-200"
        :class="[bgColor, textColor]" @click="$emit('click')" :disabled="disabled">
        <!-- Icon on the far left -->
        <span class="absolute left-4 flex items-center">
            <component v-if="icon" :is="icon" class="w-5 h-5" />
        </span>

        <!-- Centered label -->
        <span class="text-center w-full">
            <slot />
        </span>
    </button>
</template>

<script setup>
import { ref, defineExpose } from 'vue'

const props = defineProps({
  modelValue: { type: String, default: '' },
  placeholder: { type: String, default: '' },
  icon: { type: [Object, Function], default: null },
  type: { type: String, default: 'text' },
  borderColor: { type: String, default: 'border-pink-600' },
  bgColor: { type: String, default: 'bg-white' },
  focusRingWidth: { type: String, default: 'focus:ring-2' },
  focusRingColor: { type: String, default: 'focus:ring-pink-300' },
  focusBorderColor: { type: String, default: 'focus:border-pink-600' }
})

const input = ref(null)
const emit = defineEmits(['update:modelValue'])

defineExpose({
  focus: () => input.value?.focus(),
})
</script>

<template>
  <div class="relative w-full">
    <!-- Icon inside the input -->
    <span
      v-if="icon"
      class="absolute inset-y-0 left-3 flex items-center text-gray-400 pointer-events-none"
    >
      <component :is="icon" class="w-5 h-5" />
    </span>

    <!-- Input field -->
    <input
      ref="input"
      :type="type"
      :placeholder="placeholder"
      :value="modelValue"
      @input="e => emit('update:modelValue', e.target.value)"
      :class="[
        'w-full rounded-lg pl-10 pr-3 py-2 transition-all duration-200 border',
        borderColor,
        bgColor,
        'hover:shadow-md focus:outline-none focus:ring-offset-1',
        focusRingWidth,
        focusRingColor,
        focusBorderColor
      ]"
    />
  </div>
</template>

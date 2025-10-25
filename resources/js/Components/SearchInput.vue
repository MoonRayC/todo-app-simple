<script setup>
import { MagnifyingGlassIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
  placeholder: {
    type: String,
    default: 'Search...'
  },
  modelValue: {
    type: String,
    default: ''
  },
  size: {
    type: String,
    default: 'md', // sm, md, lg
    validator: (value) => ['sm', 'md', 'lg'].includes(value)
  },
  rounded: {
    type: String,
    default: 'lg', // none, sm, md, lg, full
    validator: (value) => ['none', 'sm', 'md', 'lg', 'full'].includes(value)
  },
  iconPosition: {
    type: String,
    default: 'left', // left, right
    validator: (value) => ['left', 'right'].includes(value)
  },
  showSearchButton: {
    type: Boolean,
    default: false
  },
  disabled: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['update:modelValue', 'search'])

const roundedClasses = {
  none: 'rounded-none',
  sm: 'rounded-sm',
  md: 'rounded-md',
  lg: 'rounded-lg',
  full: 'rounded-full'
}

const sizeClasses = {
  sm: 'py-1.5 px-3 pl-9 text-sm',
  md: 'py-2.5 px-4 pl-11 text-base',
  lg: 'py-3 px-5 pl-12 text-lg'
}

const handleInput = (event) => {
  emit('update:modelValue', event.target.value)
}

const handleSearch = () => {
  emit('search', props.modelValue)
}
</script>

<template>
  <div class="relative w-full">
    <div class="relative flex items-center">
      <!-- Left Icon -->
      <MagnifyingGlassIcon 
        v-if="iconPosition === 'left'"
        :class="[
          'h-5 w-5 absolute text-gray-400',
          size === 'sm' ? 'left-2.5' : 'left-3',
          size === 'lg' ? 'top-3.5' : 'top-3'
        ]" 
      />

      <!-- Input Field -->
      <input
        type="text"
        :value="modelValue"
        @input="handleInput"
        @keyup.enter="handleSearch"
        :placeholder="placeholder"
        :disabled="disabled"
        :class="[
          'w-full bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-red-300 focus:border-transparent transition-all duration-200 text-gray-700 placeholder-gray-400',
          roundedClasses[rounded],
          sizeClasses[size],
          disabled ? 'cursor-not-allowed opacity-70' : '',
          iconPosition === 'right' ? 'pr-11' : 'pl-11',
          showSearchButton ? 'pr-12' : ''
        ]"
      />

      <!-- Right Icon -->
      <MagnifyingGlassIcon 
        v-if="iconPosition === 'right'"
        :class="[
          'h-5 w-5 absolute text-gray-400',
          size === 'sm' ? 'right-2.5' : 'right-3',
          size === 'lg' ? 'top-3.5' : 'top-3'
        ]" 
      />

      <!-- Search Button -->
      <button
        v-if="showSearchButton"
        @click="handleSearch"
        :disabled="disabled"
        :class="[
          'absolute right-2 bg-red-500 text-white hover:bg-red-600 transition-colors',
          size === 'sm' ? 'p-1.5 rounded-md' : 'p-2 rounded-lg',
          size === 'lg' ? 'top-2.5' : 'top-2'
        ]"
      >
        <MagnifyingGlassIcon :class="size === 'sm' ? 'h-3 w-3' : 'h-4 w-4'" />
      </button>
    </div>
  </div>
</template>
<script setup>
import { EllipsisHorizontalIcon } from '@heroicons/vue/24/outline'
import { Menu, MenuButton, MenuItems, MenuItem } from '@headlessui/vue'

const props = defineProps({
  title: {
    type: String,
    required: true
  },
  description: {
    type: String,
    default: ''
  },
  image: {
    type: String,
    default: ''
  },
  completed: {
    type: Boolean,
    default: false
  },
  attributes: {
    type: Array,
    default: () => [],
    validator: (attrs) => attrs.length <= 2 // Max 2 attributes
  },
  date: {
    type: String,
    default: ''
  }
})

const emit = defineEmits(['view', 'edit', 'delete', 'attribute-click'])

// Default attribute structure:
// {
//   name: 'Priority',
//   value: 'High',
//   color: 'red', // Tailwind color class (without bg- prefix)
//   textColor: 'white' // Tailwind text color class (without text- prefix)
// }
</script>

<template>
  <div
    class="bg-gray-50 rounded-xl p-4 border border-gray-100 hover:border-gray-200 transition-colors group relative"
  >
    <!-- Ellipsis Menu - Always visible but subtle -->
    <Menu as="div" class="absolute right-3 top-3 z-10">
      <MenuButton
        class="p-1 rounded-md opacity-70 hover:opacity-100 hover:bg-gray-200 transition-all"
      >
        <EllipsisHorizontalIcon class="h-5 w-5 text-gray-500" />
      </MenuButton>

      <MenuItems
        class="absolute right-0 mt-2 w-40 origin-top-right divide-y divide-gray-100 rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none z-20"
      >
        <div class="px-1 py-1">
          <MenuItem v-slot="{ active }">
            <button
              @click="$emit('view')"
              :class="[
                active ? 'bg-gray-100 text-gray-900' : 'text-gray-700',
                'group flex w-full items-center rounded-md px-2 py-2 text-sm'
              ]"
            >
              View Details
            </button>
          </MenuItem>
          <MenuItem v-slot="{ active }">
            <button
              @click="$emit('edit')"
              :class="[
                active ? 'bg-gray-100 text-gray-900' : 'text-gray-700',
                'group flex w-full items-center rounded-md px-2 py-2 text-sm'
              ]"
            >
              Edit Task
            </button>
          </MenuItem>
        </div>
        <div class="px-1 py-1">
          <MenuItem v-slot="{ active }">
            <button
              @click="$emit('delete')"
              :class="[
                active ? 'bg-red-100 text-red-600' : 'text-red-500',
                'group flex w-full items-center rounded-md px-2 py-2 text-sm'
              ]"
            >
              Delete
            </button>
          </MenuItem>
        </div>
      </MenuItems>
    </Menu>

    <div class="flex gap-4">
      <!-- Checkbox -->
      <div class="flex-shrink-0 mt-1">
        <div
          :class="[
            'w-5 h-5 rounded-full border-2 transition-colors cursor-pointer',
            completed ? 'border-green-500 bg-green-500' : 'border-gray-300 hover:border-gray-400'
          ]"
          @click="$emit('toggle-complete')"
        ></div>
      </div>

      <!-- Content -->
      <div class="flex-1 min-w-0">
        <h3
          :class="[
            'font-semibold mb-2 truncate',
            completed ? 'text-gray-500 line-through' : 'text-gray-800'
          ]"
        >
          {{ title }}
        </h3>
        <p class="text-gray-600 text-sm mb-3 line-clamp-2">
          {{ description }}
        </p>
        <div class="flex flex-wrap items-center gap-2 text-xs">
          <!-- Dynamic Attributes -->
          <button
            v-for="(attr, index) in attributes"
            :key="index"
            @click="$emit('attribute-click', attr)"
            :class="[
              'px-2 py-1 rounded-md font-medium transition-colors hover:brightness-95',
              `bg-${attr.color}-100`,
              `text-${attr.textColor || attr.color}-600`
            ]"
          >
            {{ attr.name }}: {{ attr.value }}
          </button>
          
          <!-- Date -->
          <span v-if="date" class="text-gray-400 whitespace-nowrap">
            {{ date }}
          </span>
        </div>
      </div>

      <!-- Image (if provided) -->
      <img
        v-if="image"
        :src="image"
        class="w-16 h-16 rounded-xl object-cover flex-shrink-0"
      />
    </div>
  </div>
</template>
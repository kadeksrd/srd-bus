<template>
  <div class="inline-flex bg-gray-100 rounded-2xl p-1 gap-1">
    <button
      v-for="floor in floors"
      :key="floor"
      @click="$emit('update:modelValue', floor)"
      class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold
             transition-all duration-200 relative"
      :class="modelValue === floor
        ? 'bg-white text-navy-900 shadow-sm'
        : 'text-gray-500 hover:text-gray-700'"
    >
      <!-- Floor icon -->
      <span class="text-base leading-none">
        {{ floor === 1 ? '🚌' : '🏢' }}
      </span>
      <span>Lantai {{ floor }}</span>

      <!-- Active indicator -->
      <span v-if="modelValue === floor"
        class="absolute -top-0.5 -right-0.5 w-2 h-2 rounded-full bg-primary-500">
      </span>
    </button>
  </div>
</template>

<script setup>
defineProps({
  floors:     { type: Array,  required: true },
  modelValue: { type: Number, required: true },
})
defineEmits(['update:modelValue'])
</script>

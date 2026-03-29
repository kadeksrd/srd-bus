<template>
  <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
    <div v-for="item in legend" :key="item.label" class="flex items-center gap-2">
      <!-- Seat preview -->
      <div class="flex flex-col flex-shrink-0" :style="{ width: '28px', height: '30px' }">
        <div class="h-2 w-full rounded-t border-2 border-b-0" :class="item.backClass"></div>
        <div class="flex-1 w-full border-2 border-t-0 rounded-b flex items-center justify-center"
          :class="item.cushionClass">
          <svg v-if="item.icon" class="w-2.5 h-2.5" :class="item.iconClass"
            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
            <path v-if="item.icon === 'check'" stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            <path v-if="item.icon === 'x'" stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </div>
      </div>
      <span class="text-xs font-medium text-gray-600">{{ item.label }}</span>
    </div>

    <!-- Bed legend -->
    <div v-if="showBeds" v-for="bed in bedLegend" :key="bed.label" class="flex items-center gap-2">
      <div class="w-12 h-6 rounded-lg border-2 flex items-center justify-center flex-shrink-0"
        :class="bed.class">
        <span class="text-2xs font-bold">{{ bed.icon }}</span>
      </div>
      <span class="text-xs font-medium text-gray-600">{{ bed.label }}</span>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  busClass: { type: String, default: 'executive' },
})

const showBeds = computed(() =>
  ['sleeper', 'suite_combi', 'family'].includes(props.busClass) ||
  props.busClass === 'default'
)

const legend = [
  {
    label: 'Tersedia',
    backClass: 'bg-gray-300 border-gray-400',
    cushionClass: 'bg-gray-100 border-gray-300',
    icon: null,
  },
  {
    label: 'Dipilih',
    backClass: 'bg-primary-700 border-primary-800',
    cushionClass: 'bg-primary-500 border-primary-600',
    icon: 'check',
    iconClass: 'text-white',
  },
  {
    label: 'Terisi',
    backClass: 'bg-gray-200 border-gray-300 opacity-50',
    cushionClass: 'bg-gray-100 border-gray-200 opacity-50',
    icon: 'x',
    iconClass: 'text-gray-400',
  },
  {
    label: 'Khusus ♀',
    backClass: 'bg-pink-200 border-pink-300',
    cushionClass: 'bg-pink-50 border-pink-300',
    icon: null,
  },
]

const bedLegend = [
  { label: 'Kasur Atas', class: 'bg-blue-50 border-blue-200 text-blue-700',   icon: '▲' },
  { label: 'Kasur Bawah',class: 'bg-indigo-50 border-indigo-200 text-indigo-700', icon: '▼' },
]
</script>

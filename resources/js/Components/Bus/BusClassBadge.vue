<template>
  <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold"
        :class="colorClass">
    <span class="w-1.5 h-1.5 rounded-full" :class="dotClass"></span>
    {{ label }}
  </span>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  busClass: { type: String, required: true },
})

const classMap = {
  sleeper:     { label: 'Sleeper',     bg: 'bg-purple-100', text: 'text-purple-700', dot: 'bg-purple-500' },
  executive:   { label: 'Executive',   bg: 'bg-blue-100',   text: 'text-blue-700',   dot: 'bg-blue-500'   },
  business:    { label: 'Bisnis',      bg: 'bg-green-100',  text: 'text-green-700',  dot: 'bg-green-500'  },
  economy:     { label: 'Ekonomi',     bg: 'bg-gray-100',   text: 'text-gray-600',   dot: 'bg-gray-400'   },
  suite_combi: { label: 'Suite Combi', bg: 'bg-amber-100',  text: 'text-amber-700',  dot: 'bg-amber-500'  },
  family:      { label: 'Family',      bg: 'bg-pink-100',   text: 'text-pink-700',   dot: 'bg-pink-500'   },
}

const config     = computed(() => classMap[props.busClass] ?? classMap.business)
const label      = computed(() => config.value.label)
const colorClass = computed(() => `${config.value.bg} ${config.value.text}`)
const dotClass   = computed(() => config.value.dot)
</script>

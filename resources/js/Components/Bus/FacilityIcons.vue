<template>
  <div class="flex flex-wrap gap-2">
    <div
      v-for="facility in displayFacilities"
      :key="facility.key"
      class="flex items-center gap-1.5 text-xs text-gray-500 bg-gray-50
             rounded-lg px-2.5 py-1.5 border border-gray-100"
      :title="facility.label"
    >
      <span class="text-sm">{{ facilityEmoji(facility.key) }}</span>
      <span v-if="showLabel" class="font-medium text-gray-600">{{ facility.label }}</span>
    </div>
    <div v-if="hiddenCount > 0"
      class="flex items-center text-xs text-gray-400 bg-gray-50
             rounded-lg px-2.5 py-1.5 border border-gray-100 font-medium">
      +{{ hiddenCount }} lainnya
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  facilities: { type: Array,   default: () => [] },
  max:        { type: Number,  default: 6        },
  showLabel:  { type: Boolean, default: false    },
})

const emojiMap = {
  ac:             '❄️',
  wifi:           '📶',
  toilet:         '🚻',
  usb_charger:    '🔌',
  selimut:        '🛏️',
  bantal:         '🪑',
  makan:          '🍱',
  hiburan:        '📺',
  footrest:       '🦶',
  reclining_seat: '💺',
  bagasi:         '🧳',
}

const facilityEmoji = (key) => emojiMap[key] ?? '✓'

const displayFacilities = computed(() => props.facilities.slice(0, props.max))
const hiddenCount        = computed(() => Math.max(0, props.facilities.length - props.max))
</script>

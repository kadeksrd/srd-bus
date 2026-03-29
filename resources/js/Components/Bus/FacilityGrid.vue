<template>
  <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
    <div
      v-for="facility in facilities"
      :key="facility.key"
      class="flex items-center gap-3 bg-gray-50 rounded-xl px-4 py-3
             border border-gray-100 hover:border-primary-200 transition-colors group"
    >
      <div class="w-9 h-9 rounded-xl flex items-center justify-center text-xl
                  bg-white border border-gray-100 group-hover:border-primary-100
                  flex-shrink-0 shadow-sm transition-colors">
        {{ facilityEmoji(facility.key) }}
      </div>
      <span class="text-sm font-semibold text-gray-700">{{ facility.label }}</span>
    </div>
  </div>
</template>

<script setup>
defineProps({
  facilities: { type: Array, default: () => [] },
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
</script>

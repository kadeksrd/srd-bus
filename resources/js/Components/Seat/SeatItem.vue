<template>
  <div v-if="seat.type === 'empty'"
    class="flex-shrink-0 invisible"
    :style="{ width: '44px', height: '48px' }"
  />

  <!-- ─── BED (Sleeper) ──────────────────────────────────── -->
  <button
    v-else-if="seat.type === 'bed'"
    class="seat-bed relative flex flex-col items-center justify-center
           rounded-xl border-2 transition-all duration-200 flex-shrink-0
           focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-400"
    :class="bedStateClass"
    :style="{ width: '100%', minHeight: seat.position === 'upper' ? '50px' : '56px' }"
    :disabled="!isSelectable"
    @click="handleClick"
    @mouseenter="showTip = true"
    @mouseleave="showTip = false"
  >
    <span class="text-2xs font-bold opacity-60 leading-none uppercase tracking-widest">
      {{ seat.position === 'upper' ? '▲ Atas' : '▼ Bawah' }}
    </span>
    <span class="text-xs font-bold mt-0.5">{{ shortNum }}</span>

    <!-- Check icon when selected -->
    <span v-if="seat.status === 'selected'"
      class="absolute top-1 right-1.5 text-xs">✓</span>

    <!-- Booked slash -->
    <span v-if="seat.status === 'booked'"
      class="absolute inset-0 flex items-center justify-center text-base opacity-30">
      ✕
    </span>

    <!-- Tooltip -->
    <Transition name="tip">
      <div v-if="showTip && isSelectable"
        class="pointer-events-none absolute z-50 -top-14 left-1/2 -translate-x-1/2
               bg-gray-900 text-white rounded-xl px-3 py-2 text-xs whitespace-nowrap shadow-xl">
        <div class="font-bold">{{ seat.seat_number }}</div>
        <div class="text-gray-300">{{ seat.position === 'upper' ? 'Kasur Atas' : 'Kasur Bawah' }}</div>
        <div class="text-yellow-300 font-bold">{{ seat.price_formatted }}</div>
        <div class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-2 h-2 bg-gray-900 rotate-45"></div>
      </div>
    </Transition>
  </button>

  <!-- ─── REGULAR SEAT ───────────────────────────────────── -->
  <button
    v-else
    class="seat-regular relative flex flex-col flex-shrink-0
           rounded-t-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-400
           transition-all duration-150 w-full"
    :class="seatStateClass"
    :style="{ minWidth: '48px', maxWidth: '52px', height: '52px' }"
    :disabled="!isSelectable"
    @click="handleClick"
    @mouseenter="showTip = true"
    @mouseleave="showTip = false"
  >
    <!-- Seat back -->
    <div class="h-3 w-full rounded-t-lg border-2 border-b-0 seat-back" />
    <!-- Seat cushion -->
    <div class="flex-1 w-full border-2 border-t-0 rounded-b-md flex items-center
                justify-center text-xs font-bold seat-cushion">
      {{ shortNum }}
    </div>

    <!-- Selected badge -->
    <div v-if="seat.status === 'selected'"
      class="absolute -top-1.5 -right-1.5 w-4 h-4 rounded-full bg-primary-600
             flex items-center justify-center shadow-sm">
      <svg class="w-2.5 h-2.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4">
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
      </svg>
    </div>

    <!-- Ladies badge -->
    <div v-if="seat.is_ladies && seat.status === 'available'"
      class="absolute -top-1.5 -left-1.5 w-4 h-4 rounded-full bg-pink-500
             flex items-center justify-center text-white shadow-sm"
      style="font-size: 9px">♀</div>

    <!-- Tooltip -->
    <Transition name="tip">
      <div v-if="showTip && isSelectable"
        class="pointer-events-none absolute z-50 -top-16 left-1/2 -translate-x-1/2
               bg-gray-900 text-white rounded-xl px-3 py-2 text-xs whitespace-nowrap shadow-xl">
        <div class="font-bold">Kursi {{ seat.seat_number }}</div>
        <div v-if="seat.is_ladies" class="text-pink-300 text-2xs">Khusus Perempuan</div>
        <div class="text-yellow-300 font-bold">{{ seat.price_formatted }}</div>
        <div class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-2 h-2 bg-gray-900 rotate-45"></div>
      </div>
    </Transition>
  </button>
</template>

<script setup>
import { ref, computed } from 'vue'

const props = defineProps({ seat: { type: Object, required: true } })
const emit  = defineEmits(['toggle'])

const showTip = ref(false)

const isSelectable = computed(() =>
  props.seat.type !== 'empty' &&
  ['available', 'selected'].includes(props.seat.status)
)

const shortNum = computed(() =>
  props.seat.seat_number.replace(/^L\d+-/, '')
)

const bedStateClass = computed(() => ({
  'bg-blue-50 border-blue-200 text-blue-700 hover:bg-blue-100 hover:border-blue-400 cursor-pointer':
    props.seat.status === 'available' && props.seat.position === 'upper',
  'bg-indigo-50 border-indigo-200 text-indigo-700 hover:bg-indigo-100 hover:border-indigo-400 cursor-pointer':
    props.seat.status === 'available' && props.seat.position === 'lower',
  'bg-primary-500 border-primary-600 text-white shadow-md':
    props.seat.status === 'selected',
  'bg-gray-100 border-gray-200 text-gray-300 cursor-not-allowed opacity-60':
    props.seat.status === 'booked',
  'bg-amber-50 border-amber-200 text-amber-500 cursor-not-allowed':
    props.seat.status === 'held',
}))

const seatStateClass = computed(() => ({
  'seat-available': props.seat.status === 'available' && !props.seat.is_ladies,
  'seat-ladies':    props.seat.status === 'available' && props.seat.is_ladies,
  'seat-selected':  props.seat.status === 'selected',
  'seat-booked':    props.seat.status === 'booked',
  'seat-held':      props.seat.status === 'held',
}))

const handleClick = () => {
  if (isSelectable.value) emit('toggle', props.seat)
}
</script>

<style scoped>
/* Available */
.seat-available .seat-back    { @apply bg-gray-300 border-gray-400; }
.seat-available .seat-cushion { @apply bg-gray-100 border-gray-300 text-gray-600; }
.seat-available:hover .seat-back    { @apply bg-primary-300 border-primary-500; }
.seat-available:hover .seat-cushion { @apply bg-primary-100 border-primary-400 text-primary-700; }

/* Ladies */
.seat-ladies .seat-back    { @apply bg-pink-200 border-pink-300; }
.seat-ladies .seat-cushion { @apply bg-pink-50 border-pink-300 text-pink-700; }
.seat-ladies:hover .seat-back    { @apply bg-pink-300 border-pink-500; }
.seat-ladies:hover .seat-cushion { @apply bg-pink-100 border-pink-400; }

/* Selected */
.seat-selected .seat-back    { @apply bg-primary-700 border-primary-800; }
.seat-selected .seat-cushion { @apply bg-primary-600 border-primary-700 text-white; }

/* Booked */
.seat-booked .seat-back    { @apply bg-gray-200 border-gray-300 opacity-50; }
.seat-booked .seat-cushion { @apply bg-gray-100 border-gray-200 text-gray-300 opacity-50; }
.seat-booked { @apply cursor-not-allowed; }

/* Held */
.seat-held .seat-back    { @apply bg-amber-200 border-amber-300; }
.seat-held .seat-cushion { @apply bg-amber-50 border-amber-200 text-amber-500; }
.seat-held { @apply cursor-not-allowed; }

.tip-enter-active, .tip-leave-active { transition: opacity 0.15s, transform 0.15s; }
.tip-enter-from, .tip-leave-to { opacity: 0; transform: translateX(-50%) translateY(4px); }
.tip-enter-to, .tip-leave-from { transform: translateX(-50%) translateY(0); }
</style>

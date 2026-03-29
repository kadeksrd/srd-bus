<template>
  <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-hide">
    <!-- Prev day -->
    <button
      @click="navigate(-1)"
      :disabled="isPastDate(-1)"
      class="flex-shrink-0 w-9 h-9 rounded-xl border-2 border-gray-200
             flex items-center justify-center text-gray-400
             hover:border-primary-400 hover:text-primary-600
             disabled:opacity-30 disabled:cursor-not-allowed transition-all"
    >
      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
      </svg>
    </button>

    <!-- Date pills -->
    <button
      v-for="day in days"
      :key="day.date"
      @click="selectDate(day.date)"
      class="flex-shrink-0 flex flex-col items-center gap-0.5 px-4 py-2
             rounded-xl border-2 transition-all duration-200 min-w-[70px]"
      :class="day.date === modelValue
        ? 'border-primary-500 bg-primary-50 text-primary-700'
        : 'border-gray-200 bg-white text-gray-600 hover:border-primary-300'"
    >
      <span class="text-2xs font-semibold uppercase tracking-wide opacity-70">
        {{ day.dayName }}
      </span>
      <span class="text-base font-display font-bold leading-none">{{ day.day }}</span>
      <span class="text-2xs opacity-60">{{ day.monthShort }}</span>
    </button>

    <!-- Next day -->
    <button
      @click="navigate(1)"
      class="flex-shrink-0 w-9 h-9 rounded-xl border-2 border-gray-200
             flex items-center justify-center text-gray-400
             hover:border-primary-400 hover:text-primary-600 transition-all"
    >
      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
      </svg>
    </button>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
  modelValue: { type: String, required: true }, // YYYY-MM-DD
  origin:     { type: String, required: true },
  destination:{ type: String, required: true },
  passengers: { type: Number, default: 1     },
})

const emit = defineEmits(['update:modelValue'])

const today = new Date()
today.setHours(0, 0, 0, 0)

// Generate 7 days starting from today
const days = computed(() => {
  const result = []
  const dayNames  = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab']
  const monthNames = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des']

  for (let i = 0; i < 7; i++) {
    const d = new Date(today)
    d.setDate(today.getDate() + i)
    const yyyy = d.getFullYear()
    const mm   = String(d.getMonth() + 1).padStart(2, '0')
    const dd   = String(d.getDate()).padStart(2, '0')
    result.push({
      date:       `${yyyy}-${mm}-${dd}`,
      day:        dd,
      dayName:    i === 0 ? 'Hari Ini' : dayNames[d.getDay()],
      monthShort: monthNames[d.getMonth()],
    })
  }
  return result
})

const isPastDate = (offset) => {
  const current = new Date(props.modelValue)
  current.setDate(current.getDate() + offset)
  return current < today
}

const navigate = (offset) => {
  const current = new Date(props.modelValue)
  current.setDate(current.getDate() + offset)
  if (current >= today) {
    selectDate(current.toISOString().split('T')[0])
  }
}

const selectDate = (date) => {
  router.get('/cari', {
    asal:      props.origin,
    tujuan:    props.destination,
    tanggal:   date,
    penumpang: props.passengers,
  }, { preserveScroll: false })
}
</script>

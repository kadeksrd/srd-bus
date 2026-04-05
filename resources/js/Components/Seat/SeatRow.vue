<template>
  <!--
    SeatRow renders one horizontal row of seats.

    Layout logic by bus type:
      executive / business / economy:  [A][B] [AISLE] [C][D]
      sleeper:                          [AL-U][AL-L] [AISLE] [AR-U][AR-L]  (stacked pairs)
      suite_combi:                      bed rows then seat rows (parent decides)
      family:                           [AL-U][AL-L] [AISLE] [C][D]
      double_decker floor1 back:        [A][B] [AISLE] [C][D]
  -->
  <div class="flex items-center gap-0 w-full" :class="rowClass">
    <!-- Row number label -->
    <div class="w-6 flex-shrink-0 text-center text-2xs font-bold text-gray-400 mr-1">
      {{ rowNumber }}
    </div>

    <!-- Left group -->
    <div class="flex gap-1.5 flex-shrink-0" :class="leftGroupClass">
      <div
        v-for="seat in leftSeats"
        :key="seat.seat_number"
        class="flex flex-col gap-0.5"
        :class="seat.type === 'bed' ? 'w-full' : ''"
        :style="seat.type === 'bed' ? { width: bedColumnWidth } : {}"
      >
        <SeatItem :seat="seat" @toggle="$emit('toggle', $event)" />
      </div>
    </div>

    <!-- Aisle -->
    <div
      class="flex-shrink-0 flex items-center justify-center"
      :style="{ width: aisleWidth }"
    >
      <div class="h-px w-full border-t border-dashed border-gray-200"></div>
    </div>

    <!-- Right group -->
    <div class="flex gap-1.5 flex-shrink-0" :class="rightGroupClass">
      <div
        v-for="seat in rightSeats"
        :key="seat.seat_number"
        class="flex flex-col gap-0.5"
        :class="seat.type === 'bed' ? 'w-full' : ''"
        :style="seat.type === 'bed' ? { width: bedColumnWidth } : {}"
      >
        <SeatItem :seat="seat" @toggle="$emit('toggle', $event)" />
      </div>
    </div>

    <!-- Right row label (mirror) -->
    <div class="w-6 flex-shrink-0 text-center text-2xs font-bold text-gray-400 ml-1">
      {{ rowNumber }}
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import SeatItem from './SeatItem.vue'

const props = defineProps({
  seats:     { type: Array,  required: true },  // all seats in this row
  busClass:  { type: String, required: true },
  rowNumber: { type: Number, required: true },
})

defineEmits(['toggle'])

// ─── Split seats into left/right groups based on column ──────

const COLUMN_SIDES = {
  // Regular seats
  'A': 'left',  'B': 'left',
  'C': 'right', 'D': 'right', 'E': 'right',
  // Bed columns
  'AL': 'left', 'BL': 'left',
  'AR': 'right','BR': 'right',
}

const leftSeats  = computed(() =>
  props.seats.filter(s => COLUMN_SIDES[s.column] === 'left')
    .sort((a, b) => a.column.localeCompare(b.column))
)
const rightSeats = computed(() =>
  props.seats.filter(s => COLUMN_SIDES[s.column] === 'right')
    .sort((a, b) => a.column.localeCompare(b.column))
)

const hasBeds = computed(() => props.seats.some(s => s.type === 'bed'))

// Aisle width varies by bus type
const aisleWidth = computed(() => {
  if (hasBeds.value) return '36px'
  return '32px'
})

// Bed columns are wider than seat columns
const bedColumnWidth = computed(() => '80px')

const rowClass      = computed(() => hasBeds.value ? 'py-1.5' : 'py-1')
const leftGroupClass  = computed(() => hasBeds.value ? 'gap-2.5' : 'gap-2')
const rightGroupClass = computed(() => hasBeds.value ? 'gap-2.5' : 'gap-2')
</script>

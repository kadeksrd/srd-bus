<template>
  <div class="seat-layout-container">

    <!-- Bus front indicator -->
    <div class="flex flex-col items-center mb-4">
      <div class="w-28 h-8 bg-gray-700 rounded-t-full flex items-center justify-center">
        <span class="text-white text-xs font-bold tracking-wider">DEPAN BUS</span>
      </div>
      <div class="flex items-center gap-2 mt-1">
        <!-- Driver cabin indicator -->
        <div class="flex items-center gap-1.5 bg-gray-100 rounded-full px-3 py-1">
          <span class="text-sm">🚗</span>
          <span class="text-2xs font-semibold text-gray-500 uppercase tracking-wider">Sopir</span>
        </div>
      </div>
    </div>

    <!-- Bus body wrapper -->
    <div class="bus-body relative bg-white border-2 border-gray-200 rounded-2xl
                overflow-hidden shadow-inner">

      <!-- Window dots decoration (top) -->
      <div class="flex gap-3 px-4 py-2 border-b border-gray-100 justify-center">
        <div v-for="i in windowCount" :key="i"
          class="w-3 h-3 rounded-full border border-gray-200 bg-sky-50"></div>
      </div>

      <!-- Seats area -->
      <div class="p-4 space-y-0">

        <!-- Section label for suite combi / double decker -->
        <div v-if="showFrontLabel"
          class="flex items-center gap-2 mb-3 pb-2 border-b-2 border-dashed border-purple-200">
          <span class="text-xs font-bold text-purple-600 uppercase tracking-wider">
            🛌 Area Sleeper
          </span>
        </div>

        <!-- All rows, grouped; handle suite combi transition -->
        <template v-for="(rowSeats, rowNum) in rowsData" :key="rowNum">
          <!-- Section divider at suite combi transition point -->
          <div v-if="suiteTransitionRow && parseInt(rowNum) === suiteTransitionRow + 1"
            class="flex items-center gap-2 my-3 py-2 border-t-2 border-dashed border-blue-200">
            <span class="text-xs font-bold text-blue-600 uppercase tracking-wider">
              💺 Area Executive
            </span>
          </div>

          <SeatRow
            :seats="rowSeats"
            :bus-class="busClass"
            :row-number="parseInt(rowNum)"
            @toggle="$emit('toggle', $event)"
          />
        </template>
      </div>

      <!-- Window dots decoration (bottom) -->
      <div class="flex gap-3 px-4 py-2 border-t border-gray-100 justify-center">
        <div v-for="i in windowCount" :key="i"
          class="w-3 h-3 rounded-full border border-gray-200 bg-sky-50"></div>
      </div>
    </div>

    <!-- Bus back indicator -->
    <div class="flex justify-center mt-1">
      <div class="w-20 h-6 bg-gray-600 rounded-b-xl flex items-center justify-center">
        <span class="text-white text-2xs font-bold tracking-wider">BELAKANG</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import SeatRow from './SeatRow.vue'

const props = defineProps({
  // seatsOnFloor: { rowNum: [seat, ...] }
  seatsOnFloor: { type: Object, required: true },
  busClass:     { type: String, required: true },
  floor:        { type: Number, default: 1 },
})

defineEmits(['toggle'])

const rowsData = computed(() => props.seatsOnFloor)

const totalRows = computed(() => Object.keys(props.seatsOnFloor).length)

// Approximate number of windows based on rows
const windowCount = computed(() => Math.min(totalRows.value, 10))

// Suite combi: identify where sleeper rows end and seat rows begin
const suiteTransitionRow = computed(() => {
  if (props.busClass !== 'suite_combi') return null
  let lastBedRow = null
  for (const [rowNum, seats] of Object.entries(props.seatsOnFloor)) {
    if (seats.some(s => s.type === 'bed')) {
      lastBedRow = parseInt(rowNum)
    }
  }
  return lastBedRow
})

const showFrontLabel = computed(() =>
  ['suite_combi', 'family'].includes(props.busClass) ||
  (props.busClass === 'default' && props.floor === 1)
)
</script>

<style scoped>
.seat-layout-container { @apply flex flex-col items-center; }
.bus-body { min-width: 280px; max-width: 340px; }
</style>

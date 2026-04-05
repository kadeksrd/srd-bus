<template>
  <div class="seat-layout-container">

    <!-- Bus shell wrapper -->
    <div class="bus-shell bg-white border-2 border-gray-200 rounded-3xl
                overflow-hidden shadow-lg relative"
         style="min-width: 320px; max-width: 440px; width: 100%;">

      <!-- Bus front (windshield) -->
      <div class="bus-front bg-gradient-to-b from-navy-900 to-navy-700 px-6 pt-4 pb-3">
        <div class="flex items-center justify-between">
          <div class="text-white/60 text-2xs font-bold uppercase tracking-widest">SRD Bus</div>
          <!-- Windshield shape -->
          <div class="flex gap-1">
            <div class="w-2 h-2 rounded-full bg-yellow-400 opacity-80" />
            <div class="w-2 h-2 rounded-full bg-red-400 opacity-80" />
          </div>
        </div>
        <!-- Windshield glass panel -->
        <div class="mt-2 h-7 bg-sky-200/20 border border-sky-300/30 rounded-t-xl
                    flex items-center justify-center">
          <div class="w-px h-full bg-sky-400/20" />
        </div>
        <!-- Driver area -->
        <div class="mt-2 mb-1 flex items-center gap-2">
          <div class="w-8 h-8 rounded-full bg-white/10 border border-white/20
                      flex items-center justify-center text-base flex-shrink-0">🧑‍✈️</div>
          <div class="flex-1 h-4 bg-white/5 rounded-full border border-white/10" />
        </div>
        <!-- DEPAN label -->
        <div class="text-center text-2xs font-bold tracking-[0.3em] text-white/40 uppercase pb-1">
          DEPAN
        </div>
      </div>

      <!-- Windows strip -->
      <div class="flex gap-2 px-5 py-2 bg-sky-50 border-y border-sky-100 justify-center">
        <div
          v-for="i in windowCount"
          :key="i"
          class="h-4 rounded-md border border-sky-200 bg-sky-100/60"
          style="width: 28px"
        />
      </div>

      <!-- ── Section header: sleeper / suite combi ─────────── -->
      <div v-if="showFrontLabel" class="px-5 py-2 bg-purple-50 border-b border-purple-100 flex items-center gap-2">
        <div class="w-2 h-2 rounded-full bg-purple-400" />
        <span class="text-2xs font-bold text-purple-700 uppercase tracking-widest">🛌 Area Sleeper</span>
      </div>

      <!-- ── Seats area ─────────────────────────────────────── -->
      <div class="px-4 py-4 space-y-0">
        <template v-for="(rowSeats, rowNum) in rowsData" :key="rowNum">
          <!-- Suite combi divider -->
          <div
            v-if="suiteTransitionRow && parseInt(rowNum) === suiteTransitionRow + 1"
            class="my-3 flex items-center gap-2 border-t-2 border-dashed border-blue-200 pt-3"
          >
            <div class="w-2 h-2 rounded-full bg-blue-400" />
            <span class="text-2xs font-bold text-blue-700 uppercase tracking-widest">💺 Area Executive</span>
          </div>

          <SeatRow
            :seats="rowSeats"
            :bus-class="busClass"
            :row-number="parseInt(rowNum)"
            @toggle="$emit('toggle', $event)"
          />
        </template>
      </div>

      <!-- Windows strip (bottom) -->
      <div class="flex gap-2 px-5 py-2 bg-sky-50 border-t border-sky-100 justify-center">
        <div
          v-for="i in windowCount"
          :key="i"
          class="h-4 rounded-md border border-sky-200 bg-sky-100/60"
          style="width: 28px"
        />
      </div>

      <!-- Bus back -->
      <div class="bg-gradient-to-t from-gray-700 to-gray-600 px-6 py-3 text-center">
        <span class="text-2xs font-bold tracking-[0.3em] text-white/40 uppercase">BELAKANG</span>
        <!-- Bumper lights -->
        <div class="flex justify-between mt-1.5">
          <div class="flex gap-1">
            <div class="w-3 h-2 rounded bg-red-500/70" />
            <div class="w-3 h-2 rounded bg-red-500/70" />
          </div>
          <div class="flex gap-1">
            <div class="w-3 h-2 rounded bg-red-500/70" />
            <div class="w-3 h-2 rounded bg-red-500/70" />
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import SeatRow from './SeatRow.vue'

const props = defineProps({
  seatsOnFloor: { type: Object, required: true },
  busClass:     { type: String, required: true },
  floor:        { type: Number, default: 1 },
})

defineEmits(['toggle'])

const rowsData   = computed(() => props.seatsOnFloor)
const totalRows  = computed(() => Object.keys(props.seatsOnFloor).length)
const windowCount = computed(() => Math.min(Math.max(totalRows.value, 4), 9))

// Suite combi: identify where sleeper rows end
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
.seat-layout-container {
  @apply flex flex-col items-center;
}
.bus-shell {
  box-shadow: 0 0 0 4px #e5e7eb, 0 8px 32px rgba(0,0,0,0.12);
}
</style>

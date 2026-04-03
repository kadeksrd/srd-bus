<template>
  <!-- ─── Booking Steps Bar ─────────────────────────────────── -->
  <div class="bg-white border-b border-gray-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center h-14">
        <template v-for="(step, idx) in steps" :key="step.id">
          <!-- Step item -->
          <div
            class="flex items-center gap-2 flex-shrink-0 transition-all"
            :class="stepItemClass(step)"
          >
            <!-- Circle -->
            <div
              class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 text-xs font-bold transition-all duration-300"
              :class="stepCircleClass(step)"
            >
              <svg v-if="step.done" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
              </svg>
              <span v-else>{{ step.id }}</span>
            </div>

            <!-- Label -->
            <span class="text-xs font-semibold whitespace-nowrap hidden sm:block" :class="stepLabelClass(step)">
              {{ step.label }}
            </span>
          </div>

          <!-- Connector -->
          <div
            v-if="idx < steps.length - 1"
            class="flex-1 h-px mx-2 min-w-[24px] max-w-[60px] transition-all duration-500"
            :class="connectorClass(step)"
          />
        </template>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  current: { type: Number, required: true }, // 1-indexed
})

const steps = [
  { id: 1, label: 'Pilih Jadwal' },
  { id: 2, label: 'Pilih Kursi' },
  { id: 3, label: 'Data Penumpang' },
  { id: 4, label: 'Pembayaran' },
].map(s => ({
  ...s,
  done:   s.id < props.current,
  active: s.id === props.current,
}))

const stepItemClass = (step) => ({
  'opacity-40': !step.done && !step.active,
})

const stepCircleClass = (step) => ({
  'bg-green-500 text-white':           step.done,
  'bg-primary-600 text-white ring-4 ring-primary-100': step.active,
  'bg-gray-200 text-gray-500':         !step.done && !step.active,
})

const stepLabelClass = (step) => ({
  'text-primary-600': step.active,
  'text-green-600':   step.done,
  'text-gray-400':    !step.done && !step.active,
})

const connectorClass = (step) => ({
  'bg-green-400': step.done,
  'bg-gray-200':  !step.done,
})
</script>

<template>
  <div
    class="bg-white rounded-2xl border border-gray-100 shadow-card
           hover:shadow-card-lg hover:border-primary-100
           transition-all duration-200 overflow-hidden group"
    :class="{ 'ring-2 ring-primary-500 border-transparent': selected }"
  >
    <!-- Top bar: bus name + class -->
    <div class="flex items-center justify-between px-5 pt-4 pb-3 border-b border-gray-50">
      <div class="flex items-center gap-2.5">
        <!-- Bus icon -->
        <div class="w-9 h-9 rounded-xl bg-primary-50 flex items-center justify-center flex-shrink-0">
          <svg class="w-5 h-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M8 6v6m8-6v6M3 10h18M5 18h14a2 2 0 002-2V8a4 4 0 00-4-4H7a4 4 0 00-4 4v8a2 2 0 002 2z"/>
          </svg>
        </div>
        <div>
          <div class="font-bold text-sm text-gray-900 leading-tight">
            {{ schedule.bus_name }}
          </div>
          <div class="text-xs text-gray-400">
            {{ schedule.bus_brand }} {{ schedule.bus_model }}
          </div>
        </div>
      </div>
      <BusClassBadge :bus-class="schedule.bus_class" />
    </div>

    <!-- Main: time + route + price -->
    <div class="px-5 py-4">
      <div class="flex items-center gap-4">

        <!-- Departure -->
        <div class="text-center flex-shrink-0">
          <div class="font-display text-2xl font-bold text-gray-900 leading-none">
            {{ schedule.departure_time }}
          </div>
          <div class="text-xs text-gray-400 mt-0.5 font-medium">
            {{ boardingPointShort }}
          </div>
        </div>

        <!-- Route line -->
        <div class="flex-1 flex flex-col items-center gap-1 min-w-0">
          <div class="text-xs font-medium text-gray-400">{{ schedule.duration_label }}</div>
          <div class="w-full flex items-center gap-1">
            <div class="w-2 h-2 rounded-full border-2 border-primary-400 flex-shrink-0"></div>
            <div class="flex-1 h-px border-t-2 border-dashed border-gray-200 relative">
              <div class="absolute inset-0 flex items-center justify-center">
                <svg class="w-3 h-3 text-primary-400" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M8 6v6m8-6v6M3 10h18M5 18h14a2 2 0 002-2V8a4 4 0 00-4-4H7a4 4 0 00-4 4v8a2 2 0 002 2z"/>
                </svg>
              </div>
            </div>
            <div class="w-2 h-2 rounded-full bg-primary-500 flex-shrink-0"></div>
          </div>
          <div class="text-xs text-gray-400">
            {{ schedule.available_seats }} kursi tersisa
          </div>
        </div>

        <!-- Arrival -->
        <div class="text-center flex-shrink-0">
          <div class="font-display text-2xl font-bold text-gray-900 leading-none">
            {{ schedule.arrival_time }}
            <sup v-if="schedule.arrival_day_offset > 0"
              class="text-sm font-semibold text-amber-500 ml-0.5">
              +{{ schedule.arrival_day_offset }}
            </sup>
          </div>
          <div class="text-xs text-gray-400 mt-0.5 font-medium">
            {{ dropPointShort }}
          </div>
        </div>

        <!-- Price block -->
        <div class="text-right flex-shrink-0 pl-4 border-l border-gray-100 ml-2">
          <div v-if="passengers > 1" class="text-xs text-gray-400 mb-0.5">
            {{ schedule.price_formatted }} / kursi
          </div>
          <div class="font-display text-xl font-bold text-primary-600 leading-none">
            {{ passengers > 1 ? schedule.total_price_formatted : schedule.price_formatted }}
          </div>
          <div v-if="passengers > 1" class="text-xs text-gray-400 mt-0.5">
            {{ passengers }} penumpang
          </div>
        </div>
      </div>

      <!-- Facilities row -->
      <div class="mt-3 pt-3 border-t border-gray-50">
        <FacilityIcons :facilities="schedule.facilities" :max="6" />
      </div>
    </div>

    <!-- Bottom: boarding points + action -->
    <div class="px-5 pb-4 flex items-center justify-between gap-4">

      <!-- Boarding points preview -->
      <div class="flex-1 min-w-0">
        <button
          @click="showPoints = !showPoints"
          class="flex items-center gap-1.5 text-xs text-gray-500
                 hover:text-primary-600 transition-colors font-medium"
        >
          <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
          </svg>
          {{ schedule.boarding_points.length }} titik naik
          <svg class="w-3 h-3 transition-transform" :class="showPoints ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
          </svg>
        </button>

        <!-- Boarding points dropdown -->
        <Transition name="expand">
          <div v-if="showPoints" class="mt-2 space-y-1">
            <div v-for="bp in schedule.boarding_points" :key="bp.id"
              class="flex items-center gap-2 text-xs text-gray-500 bg-gray-50
                     rounded-lg px-3 py-1.5">
              <span class="font-bold text-primary-600 w-10 flex-shrink-0">{{ bp.pickup_time }}</span>
              <span class="font-medium text-gray-700">{{ bp.name }}</span>
              <span class="text-gray-400 text-2xs uppercase tracking-wide ml-auto">{{ bp.type }}</span>
            </div>
          </div>
        </Transition>
      </div>

      <!-- Low seat warning -->
      <div v-if="schedule.available_seats <= 5 && schedule.available_seats > 0"
        class="flex items-center gap-1 text-xs font-semibold text-amber-600 bg-amber-50
               rounded-lg px-2.5 py-1.5 flex-shrink-0">
        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
        </svg>
        Sisa {{ schedule.available_seats }}!
      </div>

      <!-- CTA Button -->
      <button
        @click="$emit('select', schedule)"
        class="flex-shrink-0 btn-primary text-sm px-5 py-2.5 rounded-xl
               group-hover:shadow-primary transition-all duration-200"
        :disabled="schedule.available_seats === 0"
      >
        <span v-if="schedule.available_seats > 0">Pilih Kursi →</span>
        <span v-else class="text-white/60">Penuh</span>
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import BusClassBadge from './BusClassBadge.vue'
import FacilityIcons from './FacilityIcons.vue'

const props = defineProps({
  schedule:   { type: Object,  required: true },
  passengers: { type: Number,  default: 1     },
  selected:   { type: Boolean, default: false },
})

defineEmits(['select'])

const showPoints = ref(false)

const boardingPointShort = computed(() =>
  props.schedule.boarding_points[0]?.short_name ?? 'Keberangkatan'
)

const dropPointShort = computed(() =>
  props.schedule.drop_points[0]?.short_name ?? 'Tujuan'
)
</script>

<style scoped>
.expand-enter-active, .expand-leave-active {
  transition: all 0.2s ease;
  overflow: hidden;
}
.expand-enter-from, .expand-leave-to {
  opacity: 0;
  max-height: 0;
}
.expand-enter-to, .expand-leave-from {
  max-height: 200px;
}
</style>

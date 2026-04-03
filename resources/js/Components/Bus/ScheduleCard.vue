<template>
  <div
    class="group bg-white rounded-2xl border border-gray-100 shadow-card
           hover:shadow-card-lg hover:border-primary-200
           transition-all duration-300 overflow-hidden relative"
    :class="{ 'ring-2 ring-primary-500 border-transparent': selected }"
  >
    <!-- ── Top accent bar (colored by class) ─────────────────── -->
    <div class="h-1.5 w-full" :class="accentBarClass" />

    <!-- ── Main card body ──────────────────────────────────────── -->
    <div class="p-5">

      <!-- Row 1: Bus identity + class badge + low-seat alert -->
      <div class="flex items-start justify-between gap-3 mb-4">

        <!-- Bus Name & Operator -->
        <div class="flex items-center gap-3 min-w-0">
          <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
               :class="iconBgClass">
            <svg class="w-5 h-5" :class="iconColorClass" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M8 6v6m8-6v6M3 10h18M5 18h14a2 2 0 002-2V8a4 4 0 00-4-4H7a4 4 0 00-4 4v8a2 2 0 002 2z"/>
            </svg>
          </div>
          <div class="min-w-0">
            <div class="font-bold text-gray-900 text-sm leading-tight truncate">
              {{ schedule.bus_name }}
            </div>
            <div class="text-xs text-gray-400 truncate">
              {{ schedule.bus_brand }} {{ schedule.bus_model }}
            </div>
          </div>
        </div>

        <div class="flex items-center gap-2 flex-shrink-0">
          <!-- Low seat warning badge -->
          <div
            v-if="schedule.available_seats <= 5 && schedule.available_seats > 0"
            class="flex items-center gap-1 text-2xs font-bold text-red-600 bg-red-50
                   border border-red-200 rounded-lg px-2 py-1 animate-pulse-soft"
          >
            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            Sisa {{ schedule.available_seats }}!
          </div>
          <!-- Sold out badge -->
          <div
            v-else-if="schedule.available_seats === 0"
            class="text-2xs font-bold text-gray-500 bg-gray-100 rounded-lg px-2 py-1"
          >
            Penuh
          </div>
          <BusClassBadge :bus-class="schedule.bus_class" />
        </div>
      </div>

      <!-- Row 2: Journey timeline (Departure — Duration — Arrival) -->
      <div class="flex items-center gap-3">

        <!-- Departure -->
        <div class="text-left flex-shrink-0">
          <div class="font-display text-2xl font-black text-gray-900 leading-none tabular-nums">
            {{ schedule.departure_time }}
          </div>
          <div class="text-xs text-gray-400 mt-1 font-medium max-w-[80px] truncate">
            {{ boardingPointShort }}
          </div>
        </div>

        <!-- Route line -->
        <div class="flex-1 flex flex-col items-center gap-1 min-w-0 px-2">
          <div class="text-2xs font-semibold text-gray-400 tracking-wide">
            {{ schedule.duration_label }}
          </div>
          <div class="w-full flex items-center gap-1.5 relative">
            <!-- Left dot -->
            <div class="w-2.5 h-2.5 rounded-full border-2 flex-shrink-0"
                 :class="schedule.available_seats > 0 ? 'border-primary-500 bg-primary-100' : 'border-gray-300 bg-gray-100'" />
            <!-- Dashed line -->
            <div class="flex-1 relative overflow-hidden" style="height: 2px;">
              <div class="absolute inset-0 border-t-2 border-dashed"
                   :class="schedule.available_seats > 0 ? 'border-primary-300' : 'border-gray-200'" />
              <!-- Bus icon on line -->
              <div class="absolute inset-0 flex items-center justify-center">
                <div class="bg-white px-1">
                  <svg class="w-4 h-4" :class="schedule.available_seats > 0 ? 'text-primary-500' : 'text-gray-300'"
                       fill="currentColor" viewBox="0 0 24 24">
                    <path d="M8 6v6m8-6v6M3 10h18M5 18h14a2 2 0 002-2V8a4 4 0 00-4-4H7a4 4 0 00-4 4v8a2 2 0 002 2z"/>
                  </svg>
                </div>
              </div>
            </div>
            <!-- Right dot -->
            <div class="w-2.5 h-2.5 rounded-full flex-shrink-0"
                 :class="schedule.available_seats > 0 ? 'bg-primary-500' : 'bg-gray-300'" />
          </div>
          <!-- Seats remaining -->
          <div class="text-2xs font-semibold"
               :class="schedule.available_seats > 10 ? 'text-green-600' : schedule.available_seats > 0 ? 'text-amber-600' : 'text-gray-400'">
            {{ schedule.available_seats > 0 ? `${schedule.available_seats} kursi tersedia` : 'Habis terjual' }}
          </div>
        </div>

        <!-- Arrival -->
        <div class="text-right flex-shrink-0">
          <div class="font-display text-2xl font-black text-gray-900 leading-none tabular-nums">
            {{ schedule.arrival_time }}
            <sup v-if="schedule.arrival_day_offset > 0"
                 class="text-base font-bold text-amber-500 ml-0.5">
              +{{ schedule.arrival_day_offset }}
            </sup>
          </div>
          <div class="text-xs text-gray-400 mt-1 font-medium max-w-[80px] truncate text-right">
            {{ dropPointShort }}
          </div>
        </div>
      </div>

      <!-- ── Divider ─────────────────────────────────────────── -->
      <div class="my-4 border-t border-dashed border-gray-100" />

      <!-- Row 3: Facilities + Price + CTA -->
      <div class="flex items-end justify-between gap-4">

        <!-- Left: Facilities + boarding points -->
        <div class="flex-1 min-w-0 space-y-2">
          <!-- Facilities -->
          <FacilityIcons :facilities="schedule.facilities" :max="5" />

          <!-- Boarding points toggle -->
          <button
            @click="showPoints = !showPoints"
            class="flex items-center gap-1 text-xs text-gray-400 hover:text-primary-600
                   transition-colors font-medium"
          >
            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            </svg>
            {{ schedule.boarding_points.length }} titik naik
            <svg class="w-3 h-3 transition-transform duration-200"
                 :class="showPoints ? 'rotate-180' : ''"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
          </button>
        </div>

        <!-- Right: Price + CTA -->
        <div class="flex items-end gap-3 flex-shrink-0">
          <!-- Price block -->
          <div class="text-right">
            <div v-if="passengers > 1" class="text-2xs text-gray-400 mb-0.5">
              {{ schedule.price_formatted }}&nbsp;/&nbsp;kursi
            </div>
            <div class="font-display font-black leading-none"
                 :class="schedule.available_seats > 0 ? 'text-primary-600 text-xl' : 'text-gray-400 text-xl'">
              {{ passengers > 1 ? schedule.total_price_formatted : schedule.price_formatted }}
            </div>
            <div v-if="passengers > 1" class="text-2xs text-gray-400 mt-0.5">
              {{ passengers }} penumpang
            </div>
          </div>

          <!-- CTA Button -->
          <button
            @click="$emit('select', schedule)"
            :disabled="schedule.available_seats === 0"
            class="flex-shrink-0 font-bold text-sm px-5 py-3 rounded-xl transition-all duration-200
                   flex items-center gap-1.5"
            :class="schedule.available_seats > 0
              ? 'bg-primary-600 hover:bg-primary-700 text-white shadow-primary hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0'
              : 'bg-gray-100 text-gray-400 cursor-not-allowed'"
          >
            <span v-if="schedule.available_seats > 0">Pilih</span>
            <span v-else>Penuh</span>
            <svg v-if="schedule.available_seats > 0" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
          </button>
        </div>
      </div>

      <!-- Boarding points dropdown -->
      <Transition name="expand">
        <div v-if="showPoints" class="mt-3 pt-3 border-t border-gray-50">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5">
            <div
              v-for="bp in schedule.boarding_points"
              :key="bp.id"
              class="flex items-center gap-2 text-xs text-gray-500 bg-gray-50
                     hover:bg-primary-50 rounded-lg px-3 py-2 transition-colors"
            >
              <span class="w-12 font-bold text-primary-600 flex-shrink-0">{{ bp.pickup_time }}</span>
              <span class="font-medium text-gray-700 truncate">{{ bp.name }}</span>
              <span class="ml-auto text-2xs uppercase tracking-wide text-gray-400 flex-shrink-0">{{ bp.type }}</span>
            </div>
          </div>
        </div>
      </Transition>

    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import BusClassBadge from './BusClassBadge.vue'
import FacilityIcons from './FacilityIcons.vue'

const props = defineProps({
  schedule:   { type: Object,  required: true },
  passengers: { type: Number,  default: 1 },
  selected:   { type: Boolean, default: false },
})

defineEmits(['select'])

const showPoints = ref(false)

// ─── Computed visual config by bus class ─────────────────────

const classConfig = computed(() => {
  const map = {
    sleeper:     { accent: 'from-purple-500 to-purple-700', iconBg: 'bg-purple-50', iconColor: 'text-purple-600' },
    executive:   { accent: 'from-blue-500 to-blue-700',    iconBg: 'bg-blue-50',   iconColor: 'text-blue-600'   },
    business:    { accent: 'from-green-500 to-emerald-600',iconBg: 'bg-green-50',  iconColor: 'text-green-600'  },
    suite_combi: { accent: 'from-amber-500 to-orange-600', iconBg: 'bg-amber-50',  iconColor: 'text-amber-600'  },
    family:      { accent: 'from-pink-500 to-rose-600',    iconBg: 'bg-pink-50',   iconColor: 'text-pink-600'   },
    economy:     { accent: 'from-gray-400 to-gray-500',    iconBg: 'bg-gray-50',   iconColor: 'text-gray-500'   },
  }
  return map[props.schedule.bus_class] ?? map.economy
})

const accentBarClass  = computed(() => `bg-gradient-to-r ${classConfig.value.accent}`)
const iconBgClass     = computed(() => classConfig.value.iconBg)
const iconColorClass  = computed(() => classConfig.value.iconColor)

const boardingPointShort = computed(() =>
  props.schedule.boarding_points[0]?.short_name ?? 'Keberangkatan'
)

const dropPointShort = computed(() =>
  props.schedule.drop_points[0]?.short_name ?? 'Tujuan'
)
</script>

<style scoped>
.expand-enter-active, .expand-leave-active {
  transition: all 0.25s ease;
  overflow: hidden;
}
.expand-enter-from, .expand-leave-to {
  opacity: 0;
  max-height: 0;
}
.expand-enter-to, .expand-leave-from {
  max-height: 400px;
}
</style>

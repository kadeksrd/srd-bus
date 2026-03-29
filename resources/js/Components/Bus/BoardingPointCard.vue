<template>
  <div
    class="rounded-2xl border-2 transition-all duration-200 overflow-hidden"
    :class="selected
      ? 'border-primary-500 bg-primary-50 shadow-primary'
      : 'border-gray-200 bg-white hover:border-primary-300'"
  >
    <!-- Header -->
    <div
      class="flex items-start gap-3 p-4 cursor-pointer"
      @click="$emit('select', point)"
    >
      <!-- Radio -->
      <div v-if="selectable" class="mt-0.5 flex-shrink-0">
        <div
          class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all"
          :class="selected ? 'border-primary-500 bg-primary-500' : 'border-gray-300'"
        >
          <div v-if="selected" class="w-2 h-2 rounded-full bg-white"></div>
        </div>
      </div>

      <!-- Type icon -->
      <div
        class="w-10 h-10 rounded-xl flex items-center justify-center text-xl flex-shrink-0"
        :class="typeColorClass"
      >
        {{ typeEmoji }}
      </div>

      <!-- Info -->
      <div class="flex-1 min-w-0">
        <div class="flex items-start justify-between gap-2">
          <div>
            <h4 class="font-bold text-gray-900 text-sm leading-tight">{{ point.name }}</h4>
            <div class="flex items-center gap-2 mt-1">
              <span class="badge badge-primary text-2xs">{{ point.type_label }}</span>
              <span v-if="point.pickup_time || point.estimated_arrival"
                class="font-display font-bold text-primary-600 text-sm">
                {{ point.pickup_time || point.estimated_arrival }}
                <span v-if="point.arrival_day_offset > 0"
                  class="text-xs font-semibold text-amber-500">
                  +{{ point.arrival_day_offset }}
                </span>
              </span>
            </div>
          </div>
          <!-- Maps link -->
          <a
            v-if="point.google_maps_url"
            :href="point.google_maps_url"
            target="_blank"
            @click.stop
            class="flex-shrink-0 w-8 h-8 rounded-lg bg-blue-50 border border-blue-100
                   flex items-center justify-center text-blue-600 hover:bg-blue-100
                   transition-colors"
            title="Buka di Google Maps"
          >
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
            </svg>
          </a>
        </div>

        <!-- Address -->
        <p class="text-xs text-gray-500 mt-1.5 leading-relaxed line-clamp-2">
          {{ point.address }}
          <span v-if="point.kecamatan">, {{ point.kecamatan }}</span>
        </p>
      </div>
    </div>

    <!-- Expanded details (when selected or always-show) -->
    <Transition name="expand">
      <div v-if="selected || alwaysExpanded"
        class="border-t border-primary-100 px-4 pb-4 pt-3 bg-white/60">

        <!-- Amenities -->
        <div v-if="hasAmenities" class="flex flex-wrap gap-2 mb-3">
          <span v-if="point.has_waiting_room"
            class="flex items-center gap-1 text-xs bg-green-50 text-green-700
                   border border-green-100 rounded-lg px-2.5 py-1 font-medium">
            🪑 Ruang tunggu
          </span>
          <span v-if="point.has_toilet"
            class="flex items-center gap-1 text-xs bg-blue-50 text-blue-700
                   border border-blue-100 rounded-lg px-2.5 py-1 font-medium">
            🚻 Toilet
          </span>
          <span v-if="point.has_parking"
            class="flex items-center gap-1 text-xs bg-gray-50 text-gray-700
                   border border-gray-100 rounded-lg px-2.5 py-1 font-medium">
            🅿️ Parkir
          </span>
          <span v-if="point.has_musholla"
            class="flex items-center gap-1 text-xs bg-amber-50 text-amber-700
                   border border-amber-100 rounded-lg px-2.5 py-1 font-medium">
            🕌 Musholla
          </span>
        </div>

        <!-- Operational hours -->
        <div v-if="point.open_time" class="flex items-center gap-2 text-xs text-gray-500 mb-2">
          <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/>
            <path stroke-linecap="round" d="M12 6v6l4 2"/>
          </svg>
          Buka {{ point.open_time.slice(0,5) }}–{{ point.close_time?.slice(0,5) ?? '...' }}
          <span v-if="point.operational_notes" class="text-gray-400">· {{ point.operational_notes }}</span>
        </div>

        <!-- Contact -->
        <div v-if="point.phone || point.whatsapp" class="flex gap-2 mt-2">
          <a v-if="point.phone" :href="`tel:${point.phone}`"
            class="flex items-center gap-1.5 text-xs bg-gray-100 hover:bg-gray-200
                   text-gray-700 font-medium rounded-lg px-3 py-1.5 transition-colors">
            📞 {{ point.phone }}
          </a>
          <a v-if="point.whatsapp" :href="`https://wa.me/${point.whatsapp}`" target="_blank"
            class="flex items-center gap-1.5 text-xs bg-green-50 hover:bg-green-100
                   text-green-700 font-medium rounded-lg px-3 py-1.5 transition-colors">
            💬 WhatsApp
          </a>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  point:          { type: Object,  required: true },
  selected:       { type: Boolean, default: false },
  selectable:     { type: Boolean, default: true  },
  alwaysExpanded: { type: Boolean, default: false },
})

defineEmits(['select'])

const typeConfig = {
  pool:      { emoji: '🏢', bg: 'bg-primary-50' },
  agen:      { emoji: '🏪', bg: 'bg-blue-50'    },
  terminal:  { emoji: '🚉', bg: 'bg-green-50'   },
  rest_area: { emoji: '⛽', bg: 'bg-amber-50'   },
}

const typeEmoji     = computed(() => typeConfig[props.point.type]?.emoji ?? '📍')
const typeColorClass = computed(() => typeConfig[props.point.type]?.bg    ?? 'bg-gray-50')

const hasAmenities = computed(() =>
  props.point.has_waiting_room ||
  props.point.has_toilet       ||
  props.point.has_parking      ||
  props.point.has_musholla
)
</script>

<style scoped>
.expand-enter-active, .expand-leave-active { transition: all 0.25s ease; overflow: hidden; }
.expand-enter-from, .expand-leave-to { opacity: 0; max-height: 0; }
.expand-enter-to, .expand-leave-from { max-height: 400px; }
</style>

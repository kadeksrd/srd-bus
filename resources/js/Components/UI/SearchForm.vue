<template>
  <div class="bg-white rounded-3xl shadow-card-lg border border-gray-100 p-2">

    <!-- Tab: Sekali Jalan / Pulang Pergi -->
    <div class="flex gap-1 mb-3 p-1 bg-gray-50 rounded-2xl">
      <button
        v-for="tab in tabs"
        :key="tab.value"
        @click="tripType = tab.value"
        class="flex-1 py-2 px-4 text-sm font-semibold rounded-xl transition-all duration-200"
        :class="tripType === tab.value
          ? 'bg-white text-primary-600 shadow-sm'
          : 'text-gray-500 hover:text-gray-700'"
      >
        {{ tab.label }}
      </button>
    </div>

    <!-- Form Fields -->
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_auto_1fr_auto_1fr_auto_auto] gap-2 items-stretch">

      <!-- Kota Asal -->
      <div class="search-field group">
        <CityAutocomplete
          v-model="form.origin"
          :cities="cities"
          label="Dari"
          placeholder="Kota asal"
          :exclude="form.destination"
        >
          <template #icon>
            <div class="w-8 h-8 rounded-lg bg-primary-50 flex items-center justify-center">
              <svg class="w-4 h-4 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <circle cx="12" cy="12" r="3" fill="currentColor"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
              </svg>
            </div>
          </template>
        </CityAutocomplete>
      </div>

      <!-- Swap Button -->
      <div class="flex items-center justify-center lg:px-1">
        <button
          @click="swapCities"
          class="w-9 h-9 rounded-xl border-2 border-gray-200 bg-white
                 flex items-center justify-center text-gray-400
                 hover:border-primary-400 hover:text-primary-600
                 hover:rotate-180 transition-all duration-300
                 active:scale-95"
          title="Tukar kota"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
          </svg>
        </button>
      </div>

      <!-- Kota Tujuan -->
      <div class="search-field group">
        <CityAutocomplete
          v-model="form.destination"
          :cities="cities"
          label="Ke"
          placeholder="Kota tujuan"
          :exclude="form.origin"
        >
          <template #icon>
            <div class="w-8 h-8 rounded-lg bg-navy-50 flex items-center justify-center">
              <svg class="w-4 h-4 text-navy-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
            </div>
          </template>
        </CityAutocomplete>
      </div>

      <!-- Divider -->
      <div class="hidden lg:flex items-center px-1">
        <div class="w-px h-10 bg-gray-200"></div>
      </div>

      <!-- Tanggal -->
      <div class="search-field group">
        <div class="flex items-center gap-3 w-full">
          <div class="w-8 h-8 rounded-lg bg-accent-yellow/20 flex items-center justify-center flex-shrink-0">
            <svg class="w-4 h-4 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
              <line x1="16" y1="2" x2="16" y2="6"/>
              <line x1="8" y1="2" x2="8" y2="6"/>
              <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
          </div>
          <div class="flex-1">
            <label class="input-label block">Tanggal Berangkat</label>
            <input
              v-model="form.date"
              type="date"
              class="w-full bg-transparent text-sm font-semibold text-gray-900 outline-none
                     [color-scheme:light] cursor-pointer"
              :min="today"
            />
          </div>
        </div>
      </div>

      <!-- Divider -->
      <div class="hidden lg:flex items-center px-1">
        <div class="w-px h-10 bg-gray-200"></div>
      </div>

      <!-- Penumpang -->
      <div class="search-field group relative" ref="passengerRef">
        <div class="flex items-center gap-3 w-full cursor-pointer" @click="passengerOpen = !passengerOpen">
          <div class="w-8 h-8 rounded-lg bg-green-50 flex items-center justify-center flex-shrink-0">
            <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
          </div>
          <div class="flex-1">
            <label class="input-label block">Penumpang</label>
            <div class="text-sm font-semibold text-gray-900">
              {{ form.passengers }} Penumpang
            </div>
          </div>
        </div>

        <!-- Passenger picker dropdown -->
        <Transition name="dropdown">
          <div v-if="passengerOpen"
            class="absolute top-full left-0 mt-2 bg-white rounded-2xl shadow-card-lg
                   border border-gray-100 z-50 p-4 w-56"
          >
            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">
              Jumlah Penumpang
            </div>
            <div class="flex items-center justify-between gap-4">
              <button
                @click="adjustPassengers(-1)"
                :disabled="form.passengers <= 1"
                class="w-9 h-9 rounded-xl border-2 border-gray-200 flex items-center justify-center
                       font-bold text-gray-600 hover:border-primary-400 hover:text-primary-600
                       disabled:opacity-40 disabled:cursor-not-allowed transition-all"
              >−</button>
              <span class="text-2xl font-display font-bold text-navy-900 w-8 text-center">
                {{ form.passengers }}
              </span>
              <button
                @click="adjustPassengers(1)"
                :disabled="form.passengers >= maxPassengers"
                class="w-9 h-9 rounded-xl border-2 border-gray-200 flex items-center justify-center
                       font-bold text-gray-600 hover:border-primary-400 hover:text-primary-600
                       disabled:opacity-40 disabled:cursor-not-allowed transition-all"
              >+</button>
            </div>
            <p class="text-xs text-gray-400 text-center mt-2">Maks. {{ maxPassengers }} penumpang</p>
          </div>
        </Transition>
      </div>
    </div>

    <!-- Error messages -->
    <div v-if="hasErrors" class="mt-3 px-2">
      <p v-for="(err, key) in errors" :key="key"
         class="text-xs text-red-500 flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
        </svg>
        {{ err }}
      </p>
    </div>

    <!-- Submit Button -->
    <div class="mt-3 px-1 pb-1">
      <button
        @click="handleSearch"
        :disabled="searching"
        class="w-full btn-primary py-4 text-base rounded-2xl relative overflow-hidden"
      >
        <span v-if="!searching" class="flex items-center justify-center gap-2">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
          Cari Tiket Bus
        </span>
        <span v-else class="flex items-center justify-center gap-2">
          <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
          </svg>
          Mencari...
        </span>
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import { onClickOutside } from '@vueuse/core'
import CityAutocomplete from './CityAutocomplete.vue'

const props = defineProps({
  cities:     { type: Array, default: () => [] },
  initialOrigin: { type: Object, default: null },
  initialDestination: { type: Object, default: null },
  initialDate: { type: String, default: '' },
  initialPassengers: { type: Number, default: 1 },
})

const maxPassengers = 6
const today = new Date().toISOString().split('T')[0]

const tripType     = ref('single')
const searching    = ref(false)
const passengerOpen = ref(false)
const passengerRef = ref(null)
const errors       = ref({})

const tabs = [
  { value: 'single', label: 'Sekali Jalan' },
  { value: 'return', label: 'Pulang Pergi' },
]

const form = ref({
  origin:     props.initialOrigin,
  destination:props.initialDestination,
  date:       props.initialDate || today,
  passengers: props.initialPassengers || 1,
})

onClickOutside(passengerRef, () => { passengerOpen.value = false })

const hasErrors = computed(() => Object.keys(errors.value).length > 0)

const swapCities = () => {
  const tmp = form.value.origin
  form.value.origin = form.value.destination
  form.value.destination = tmp
}

const adjustPassengers = (delta) => {
  const next = form.value.passengers + delta
  if (next >= 1 && next <= maxPassengers) {
    form.value.passengers = next
  }
}

const validate = () => {
  errors.value = {}
  if (!form.value.origin)      errors.value.origin = 'Pilih kota asal.'
  if (!form.value.destination) errors.value.destination = 'Pilih kota tujuan.'
  if (!form.value.date)        errors.value.date = 'Pilih tanggal berangkat.'
  return Object.keys(errors.value).length === 0
}

const handleSearch = () => {
  if (!validate()) return
  searching.value = true
  router.get('/cari', {
    asal:      form.value.origin.slug,
    tujuan:    form.value.destination.slug,
    tanggal:   form.value.date,
    penumpang: form.value.passengers,
  }, {
    onFinish: () => { searching.value = false },
  })
}
</script>

<style scoped>
.search-field {
  @apply bg-gray-50 hover:bg-gray-100 transition-colors
         rounded-2xl px-4 py-3 cursor-pointer;
}

.dropdown-enter-active, .dropdown-leave-active { transition: all 0.2s cubic-bezier(.16,1,.3,1); }
.dropdown-enter-from, .dropdown-leave-to { opacity: 0; transform: translateY(-8px) scale(0.98); }
</style>

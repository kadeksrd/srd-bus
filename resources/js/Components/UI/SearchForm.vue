<template>
  <div class="bg-white rounded-3xl shadow-card-lg border border-gray-100 p-2 max-w-5xl mx-auto">
    <div class="flex w-fit gap-1 mb-3 p-1 bg-gray-50 rounded-2xl">
      <button
        v-for="tab in tabs"
        :key="tab.value"
        @click="tripType = tab.value"
        class="py-2 px-6 text-sm font-semibold rounded-xl transition-all duration-200"
        :class="
          tripType === tab.value
            ? 'bg-white text-red-600 shadow-sm'
            : 'text-gray-500 hover:text-gray-700'
        "
      >
        {{ tab.label }}
      </button>
    </div>

    <div class="flex flex-col lg:flex-row items-stretch gap-2 bg-white">
      
      <div class="flex flex-1 flex-col sm:flex-row items-stretch gap-2">
        <div class="search-field group flex-1 min-w-0">
          <CityAutocomplete
            v-model="form.origin"
            :cities="cities"
            label="DARI"
            placeholder="Kota asal"
            :exclude="form.destination"
          >
            <template #icon>
              <div class="w-8 h-8 rounded-lg bg-red-50 flex items-center justify-center">
                <svg class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                  <circle cx="12" cy="12" r="3" fill="currentColor" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" />
                </svg>
              </div>
            </template>
          </CityAutocomplete>
        </div>

        <div class="flex items-center justify-center py-1 flex-shrink-0">
          <button
            @click="swapCities"
            class="w-10 h-10 rounded-xl border-2 border-gray-100 bg-white flex items-center justify-center text-gray-400 hover:border-red-400 hover:text-red-600 hover:rotate-180 transition-all duration-300 active:scale-95 sm:rotate-0"
            title="Tukar kota"
          >
            <svg class="w-5 h-5 sm:rotate-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
            </svg>
          </button>
        </div>

        <div class="search-field group flex-1 min-w-0">
          <CityAutocomplete
            v-model="form.destination"
            :cities="cities"
            label="KE"
            placeholder="Kota tujuan"
            :exclude="form.origin"
          >
            <template #icon>
              <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center">
                <svg class="w-4 h-4 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
              </div>
            </template>
          </CityAutocomplete>
        </div>
      </div>

      <div class="hidden lg:block w-px h-12 bg-gray-200 self-center mx-1"></div>

      <div class="flex flex-[0.8] flex-col sm:flex-row items-stretch gap-2">
        <div class="search-field group flex-1">
          <div class="flex items-center gap-3 w-full">
            <div class="w-8 h-8 rounded-lg bg-yellow-50 flex items-center justify-center flex-shrink-0">
              <svg class="w-4 h-4 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                <line x1="16" y1="2" x2="16" y2="6" />
                <line x1="8" y1="2" x2="8" y2="6" />
                <line x1="3" y1="10" x2="21" y2="10" />
              </svg>
            </div>
            <div class="flex-1">
              <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Tanggal Berangkat</label>
              <input
                v-model="form.date"
                type="date"
                class="date-input w-full bg-transparent text-sm font-bold text-gray-900 outline-none cursor-pointer"
                :min="today"
              />
            </div>
          </div>
        </div>

        <div class="hidden sm:block w-px h-10 bg-gray-100 self-center"></div>

        <div class="search-field group relative flex-1" ref="passengerRef">
          <div class="flex items-center gap-3 w-full cursor-pointer" @click="passengerOpen = !passengerOpen">
            <div class="w-8 h-8 rounded-lg bg-green-50 flex items-center justify-center flex-shrink-0">
              <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
            </div>
            <div class="flex-1">
              <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Penumpang</label>
              <div class="text-sm font-bold text-gray-900">
                {{ form.passengers }} <span class="font-semibold text-gray-600">Penumpang</span>
              </div>
            </div>
          </div>

          <Transition name="dropdown">
             </Transition>
        </div>
      </div>
    </div>

    <div class="mt-3">
      <button
        @click="handleSearch"
        :disabled="searching"
        class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-red-200 transition-all active:scale-[0.98] disabled:opacity-70"
      >
        <span v-if="!searching" class="flex items-center justify-center gap-2">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
          Cari Tiket Bus
        </span>
        <span v-else>Mencari...</span>
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from "vue";
import { router } from "@inertiajs/vue3";
import { onClickOutside } from "@vueuse/core";
import CityAutocomplete from "./CityAutocomplete.vue";

const props = defineProps({
  cities: { type: Array, default: () => [] },
  initialOrigin: { type: Object, default: null },
  initialDestination: { type: Object, default: null },
  initialDate: { type: String, default: "" },
  initialPassengers: { type: Number, default: 1 },
});

const maxPassengers = 6;
const today = new Date().toISOString().split("T")[0];

const tripType = ref("single");
const searching = ref(false);
const passengerOpen = ref(false);
const passengerRef = ref(null);
const errors = ref({});

const tabs = [
  { value: "single", label: "Sekali Jalan" },
  { value: "return", label: "Pulang Pergi" },
];

const form = ref({
  origin: props.initialOrigin,
  destination: props.initialDestination,
  date: props.initialDate || today,
  passengers: props.initialPassengers || 1,
});

onClickOutside(passengerRef, () => {
  passengerOpen.value = false;
});

const hasErrors = computed(() => Object.keys(errors.value).length > 0);

const swapCities = () => {
  const tmp = form.value.origin;
  form.value.origin = form.value.destination;
  form.value.destination = tmp;
};

const adjustPassengers = (delta) => {
  const next = form.value.passengers + delta;
  if (next >= 1 && next <= maxPassengers) {
    form.value.passengers = next;
  }
};

const validate = () => {
  errors.value = {};
  if (!form.value.origin) errors.value.origin = "Pilih kota asal.";
  if (!form.value.destination) errors.value.destination = "Pilih kota tujuan.";
  if (!form.value.date) errors.value.date = "Pilih tanggal berangkat.";
  return Object.keys(errors.value).length === 0;
};

const handleSearch = () => {
  if (!validate()) return;
  searching.value = true;
  router.get(
    "/cari",
    {
      asal: form.value.origin.slug,
      tujuan: form.value.destination.slug,
      tanggal: form.value.date,
      penumpang: form.value.passengers,
    },
    {
      onFinish: () => {
        searching.value = false;
      },
    },
  );
};
</script>

<style scoped>
.search-field {
  @apply bg-gray-50 hover:bg-gray-100 transition-colors
         rounded-2xl px-4 py-3 cursor-pointer;
}

.date-input {
  position: relative;
  min-height: 20px;
  padding: 0;
  margin: 0;
  border: none;
  line-height: normal;
}

.date-input::-webkit-calendar-picker-indicator {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  width: auto;
  height: auto;
  color: transparent;
  background: transparent;
}

.dropdown-enter-active,
.dropdown-leave-active {
  transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}
.dropdown-enter-from,
.dropdown-leave-to {
  opacity: 0;
  transform: translateY(-8px) scale(0.98);
}
</style>

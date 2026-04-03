<template>
  <div class="bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl border border-white/20 p-6 w-full shadow-[#10347F]/10">
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
      
      <!-- Origin -->
      <div class="space-y-1.5">
        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Keberangkatan</label>
        <div class="relative group">
          <CityAutocomplete
            v-model="form.origin"
            :cities="cities"
            placeholder="Select City"
            :exclude="form.destination"
            class="elite-input"
          />
          <div class="absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none text-[#10347F]/40 group-focus-within:text-[#10347F] transition-colors">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
          </div>
        </div>
      </div>

      <!-- Destination -->
      <div class="space-y-1.5">
        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Tujuan Perjalanan</label>
        <div class="relative group">
          <CityAutocomplete
            v-model="form.destination"
            :cities="cities"
            placeholder="Select City"
            :exclude="form.origin"
            class="elite-input"
          />
          <div class="absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none text-[#10347F]/40 group-focus-within:text-[#10347F] transition-colors">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
          </div>
        </div>
      </div>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
      
      <!-- Date -->
      <div class="space-y-1.5">
        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Tanggal Pergi</label>
        <div class="relative group">
          <input
            v-model="form.date"
            type="date"
            class="elite-input pl-12 pr-4 py-3.5 w-full outline-none transition-all"
            :min="today"
          />
          <div class="absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none text-[#10347F]/40 group-focus-within:text-[#10347F] transition-colors">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
          </div>
        </div>
      </div>

      <!-- Passengers -->
      <div class="space-y-1.5">
        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Jumlah Penumpang</label>
        <div class="relative group">
          <select v-model="form.passengers" class="elite-input pl-12 pr-4 py-3.5 w-full outline-none appearance-none transition-all">
            <option v-for="n in 6" :key="n" :value="n">{{ n }} Penumpang</option>
          </select>
          <div class="absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none text-[#10347F]/40 group-focus-within:text-[#10347F] transition-colors">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
          </div>
          <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
        </div>
      </div>

    </div>

    <!-- CTA -->
    <button
      @click="handleSearch"
      :disabled="searching"
      class="w-full bg-[#F8621B] hover:bg-[#D85215] text-white font-bold text-xs uppercase tracking-[0.2em] py-5 rounded-lg transition-all flex items-center justify-center gap-3 shadow-xl shadow-orange-500/20 active:scale-[0.99] disabled:opacity-50"
    >
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
      </svg>
      {{ searching ? 'Mencari...' : 'Cari Jadwal Perjalanan' }}
    </button>

  </div>
</template>

<script setup>
import { ref } from "vue";
import { router } from "@inertiajs/vue3";
import CityAutocomplete from "./CityAutocomplete.vue";

const props = defineProps({
  cities: { type: Array, default: () => [] },
  initialOrigin: { type: Object, default: null },
  initialDestination: { type: Object, default: null },
  initialDate: { type: String, default: "" },
  initialPassengers: { type: Number, default: 1 },
});

const today = new Date().toISOString().split("T")[0];
const searching = ref(false);

const form = ref({
  origin: props.initialOrigin,
  destination: props.initialDestination,
  date: props.initialDate || today,
  passengers: props.initialPassengers || 1,
});

const validate = () => {
  if (!form.value.origin || !form.value.destination || !form.value.date) return false;
  return true;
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
.elite-input {
  @apply bg-[#F3F4F6] border-none rounded-lg text-xs font-bold text-[#10347F] 
         placeholder:text-gray-400 placeholder:font-medium
         focus:ring-2 focus:ring-[#10347F]/10 transition-all;
}

/* Deep customize CityAutocomplete to use pl-12 */
:deep(.elite-input input) {
  @apply pl-12 pr-4 py-3.5 w-full bg-transparent border-none focus:ring-0 text-xs font-bold text-[#10347F];
}
</style>

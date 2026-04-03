<template>
  <AppLayout>
    <Head>
      <title>{{ meta.title }}</title>
      <meta name="description" :content="meta.description" />
    </Head>

    <!-- ─── Search Header ──────────────────────────────────── -->
    <div class="bg-navy-900 border-b border-white/10">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">

        <!-- Compact summary bar -->
        <div class="flex items-center gap-3 flex-wrap">

          <!-- Route pill -->
          <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm rounded-xl px-4 py-2.5 flex-shrink-0">
            <svg class="w-4 h-4 text-primary-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            </svg>
            <span class="text-white font-semibold text-sm">{{ origin.name }}</span>
            <svg class="w-4 h-4 text-white/30" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-white font-semibold text-sm">{{ destination.name }}</span>
          </div>

          <!-- Date pill -->
          <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm rounded-xl px-4 py-2.5 flex-shrink-0">
            <svg class="w-4 h-4 text-white/50" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <rect x="3" y="4" width="18" height="18" rx="2"/>
              <line x1="16" y1="2" x2="16" y2="6"/>
              <line x1="8" y1="2" x2="8" y2="6"/>
              <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
            <span class="text-white text-sm font-medium">{{ travelDateLabel }}</span>
          </div>

          <!-- Passengers pill -->
          <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm rounded-xl px-4 py-2.5 flex-shrink-0">
            <svg class="w-4 h-4 text-white/50" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span class="text-white text-sm font-medium">{{ passengers }} Penumpang</span>
          </div>

          <!-- Edit button -->
          <button
            @click="showSearchForm = !showSearchForm"
            class="ml-auto flex items-center gap-2 bg-primary-600 hover:bg-primary-700
                   text-white text-sm font-semibold px-4 py-2.5 rounded-xl
                   transition-all duration-200 flex-shrink-0 hover:shadow-primary"
          >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
            </svg>
            Ubah Pencarian
          </button>
        </div>

        <!-- Expandable search form -->
        <Transition name="expand">
          <div v-if="showSearchForm" class="mt-4">
            <SearchForm
              :cities="allCities"
              :initial-origin="origin"
              :initial-destination="destination"
              :initial-date="travelDate"
              :initial-passengers="passengers"
            />
          </div>
        </Transition>
      </div>
    </div>

    <!-- ─── Date Navigation ──────────────────────────────────── -->
    <div class="bg-white border-b border-gray-100 sticky top-16 z-30 shadow-sm">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <DateNav
          :model-value="travelDate"
          :origin="origin.slug"
          :destination="destination.slug"
          :passengers="passengers"
        />
      </div>
    </div>

    <!-- ─── Main Content ─────────────────────────────────────── -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
      <div class="flex gap-6 items-start">

        <!-- ── Sidebar Filters ───────────────────────────────── -->
        <aside class="hidden lg:block w-60 flex-shrink-0 sticky top-36">
          <div class="bg-white rounded-2xl border border-gray-100 shadow-card overflow-hidden">

            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
              <h3 class="font-bold text-gray-900 text-sm flex items-center gap-2">
                <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                </svg>
                Filter
              </h3>
              <button v-if="hasActiveFilter" @click="clearFilters"
                class="text-xs text-primary-600 font-semibold hover:text-primary-700 transition-colors">
                Reset
              </button>
            </div>

            <!-- Filter: Kelas Bus -->
            <div class="px-5 py-4 border-b border-gray-100">
              <h4 class="text-2xs font-bold text-gray-400 uppercase tracking-widest mb-3">
                Kelas Bus
              </h4>
              <div class="space-y-2">
                <label
                  v-for="cls in busClassOptions"
                  :key="cls.value ?? 'all'"
                  class="flex items-center gap-3 cursor-pointer group"
                >
                  <input
                    type="radio"
                    :value="cls.value"
                    v-model="activeFilters.kelas"
                    @change="applyFilters"
                    class="w-4 h-4 text-primary-600 border-gray-300 focus:ring-primary-500"
                  />
                  <span class="text-sm text-gray-700 group-hover:text-gray-900 font-medium flex-1">
                    {{ cls.label }}
                  </span>
                  <span class="text-xs text-gray-400 bg-gray-100 rounded-full px-2 py-0.5">
                    {{ classCount(cls.value) }}
                  </span>
                </label>
              </div>
            </div>

            <!-- Filter: Jam Berangkat -->
            <div class="px-5 py-4">
              <h4 class="text-2xs font-bold text-gray-400 uppercase tracking-widest mb-3">
                Jam Berangkat
              </h4>
              <div class="space-y-2">
                <label
                  v-for="time in timeRangeOptions"
                  :key="time.value ?? 'all'"
                  class="flex items-center gap-3 cursor-pointer group"
                >
                  <input
                    type="radio"
                    :value="time.value"
                    v-model="activeFilters.jam"
                    @change="applyFilters"
                    class="w-4 h-4 text-primary-600 border-gray-300 focus:ring-primary-500"
                  />
                  <div class="flex-1">
                    <div class="text-sm text-gray-700 font-medium group-hover:text-gray-900">
                      {{ time.label }}
                    </div>
                    <div v-if="time.range" class="text-2xs text-gray-400">{{ time.range }}</div>
                  </div>
                </label>
              </div>
            </div>

          </div>
        </aside>

        <!-- ── Results ──────────────────────────────────────── -->
        <div class="flex-1 min-w-0">

          <!-- Result header -->
          <div class="flex items-center justify-between mb-5 gap-4 flex-wrap">
            <div>
              <h1 class="font-display text-xl font-bold text-navy-900">
                {{ origin.name }}
                <span class="text-primary-500 mx-1">→</span>
                {{ destination.name }}
              </h1>
              <p class="text-sm text-gray-500 mt-0.5">
                <span class="font-semibold text-gray-700">{{ filteredSchedules.length }}</span>
                jadwal ditemukan · {{ travelDateLabel }}
              </p>
            </div>

            <!-- Sort buttons -->
            <div class="flex items-center gap-2">
              <span class="text-xs font-semibold text-gray-400 whitespace-nowrap uppercase tracking-wide">Urutkan:</span>
              <div class="flex gap-1 bg-gray-100 rounded-xl p-1">
                <button
                  v-for="opt in sortOptions"
                  :key="opt.value"
                  @click="setSort(opt.value)"
                  class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all duration-150"
                  :class="activeSort === opt.value
                    ? 'bg-white text-primary-600 shadow-sm'
                    : 'text-gray-500 hover:text-gray-700'"
                >
                  {{ opt.label }}
                </button>
              </div>
            </div>
          </div>

          <!-- Mobile filter chips -->
          <div class="lg:hidden flex gap-2 mb-4 overflow-x-auto pb-1">
            <button
              v-for="cls in busClassOptions"
              :key="cls.value ?? 'all'"
              @click="toggleMobileFilter('kelas', cls.value)"
              class="flex-shrink-0 px-3 py-1.5 rounded-full border text-xs font-semibold
                     transition-all whitespace-nowrap"
              :class="activeFilters.kelas === cls.value
                ? 'bg-primary-600 border-primary-600 text-white'
                : 'bg-white border-gray-200 text-gray-600 hover:border-gray-300'"
            >
              {{ cls.label }}
            </button>
          </div>

          <!-- Schedule cards list -->
          <div v-if="filteredSchedules.length" class="space-y-4">
            <ScheduleCard
              v-for="(schedule, idx) in filteredSchedules"
              :key="schedule.id"
              :schedule="schedule"
              :passengers="passengers"
              class="animate-slide-up"
              :style="`animation-delay: ${Math.min(idx * 0.05, 0.3)}s`"
              @select="handleSelect"
            />
          </div>

          <!-- Empty state -->
          <div v-else class="text-center py-20">
            <div class="w-24 h-24 bg-gray-100 rounded-3xl mx-auto mb-5
                        flex items-center justify-center text-5xl">
              🚌
            </div>
            <h3 class="font-display text-xl font-bold text-gray-800 mb-2">
              Jadwal Tidak Ditemukan
            </h3>
            <p class="text-gray-500 text-sm mb-6 max-w-sm mx-auto leading-relaxed">
              Tidak ada jadwal SRD Bus untuk rute ini pada tanggal tersebut.
              Coba cari tanggal lain atau reset filter.
            </p>
            <div class="flex gap-3 justify-center">
              <button @click="clearFilters" v-if="hasActiveFilter" class="btn-outline text-sm">
                Reset Filter
              </button>
              <Link href="/" class="btn-primary text-sm">
                Cari Rute Lain
              </Link>
            </div>
          </div>

        </div>
      </div>
    </div>

  </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import SearchForm from '@/Components/UI/SearchForm.vue'
import DateNav from '@/Components/UI/DateNav.vue'
import ScheduleCard from '@/Components/Bus/ScheduleCard.vue'

const props = defineProps({
  schedules:       { type: Array,  default: () => [] },
  origin:          { type: Object, required: true },
  destination:     { type: Object, required: true },
  travelDate:      { type: String, required: true },
  travelDateLabel: { type: String, required: true },
  passengers:      { type: Number, default: 1 },
  totalFound:      { type: Number, default: 0 },
  sortBy:          { type: String, default: 'departure' },
  filters:         { type: Object, default: () => ({}) },
  allCities:       { type: Array,  default: () => [] },
  meta:            { type: Object, default: () => ({}) },
})

const showSearchForm = ref(false)
const activeSort     = ref(props.sortBy)
const activeFilters  = ref({
  kelas: props.filters.kelas ?? null,
  jam:   props.filters.jam   ?? null,
})

// ─── Options ──────────────────────────────────────────────────

const sortOptions = [
  { value: 'berangkat', label: 'Berangkat' },
  { value: 'termurah',  label: 'Termurah'  },
  { value: 'tercepat',  label: 'Tercepat'  },
  { value: 'tiba',      label: 'Tiba'      },
]

const busClassOptions = [
  { value: null,          label: 'Semua Kelas' },
  { value: 'sleeper',     label: 'Sleeper'     },
  { value: 'executive',   label: 'Executive'   },
  { value: 'business',    label: 'Bisnis'      },
  { value: 'suite_combi', label: 'Suite Combi' },
  { value: 'economy',     label: 'Ekonomi'     },
]

const timeRangeOptions = [
  { value: null,          label: 'Semua Jam',  range: ''            },
  { value: '00:00-05:59', label: 'Dini Hari',  range: '00:00–05:59' },
  { value: '06:00-11:59', label: 'Pagi',       range: '06:00–11:59' },
  { value: '12:00-17:59', label: 'Siang/Sore', range: '12:00–17:59' },
  { value: '18:00-23:59', label: 'Malam',      range: '18:00–23:59' },
]

// ─── Computed ─────────────────────────────────────────────────

const hasActiveFilter = computed(() =>
  activeFilters.value.kelas !== null || activeFilters.value.jam !== null
)

const filteredSchedules = computed(() => {
  let result = [...props.schedules]

  result = sortList(result, activeSort.value)

  if (activeFilters.value.kelas) {
    result = result.filter(s => s.bus_class === activeFilters.value.kelas)
  }

  if (activeFilters.value.jam) {
    const [start, end] = activeFilters.value.jam.split('-')
    result = result.filter(s => s.departure_time >= start && s.departure_time <= end)
  }

  return result
})

const classCount = (cls) => {
  if (!cls) return props.schedules.length
  return props.schedules.filter(s => s.bus_class === cls).length
}

// ─── Actions ──────────────────────────────────────────────────

const sortList = (list, sort) => {
  const sorted = [...list]
  switch (sort) {
    case 'termurah': return sorted.sort((a, b) => a.base_price - b.base_price)
    case 'tercepat': return sorted.sort((a, b) => a.duration_minutes - b.duration_minutes)
    case 'tiba':     return sorted.sort((a, b) => a.arrival_time.localeCompare(b.arrival_time))
    default:         return sorted.sort((a, b) => a.departure_time.localeCompare(b.departure_time))
  }
}

const setSort = (sort) => { activeSort.value = sort }

const applyFilters = () => {} // client-side via computed

const toggleMobileFilter = (type, value) => {
  activeFilters.value[type] = activeFilters.value[type] === value ? null : value
}

const clearFilters = () => {
  activeFilters.value = { kelas: null, jam: null }
  activeSort.value = 'berangkat'
}

const handleSelect = (schedule) => {
  router.get(`/jadwal/${schedule.slug}/kursi`, {
    tanggal:   props.travelDate,
    penumpang: props.passengers,
    boarding:  null,
  })
}
</script>

<style scoped>
.expand-enter-active, .expand-leave-active {
  transition: all 0.25s ease;
  overflow: hidden;
}
.expand-enter-from, .expand-leave-to { opacity: 0; max-height: 0; }
.expand-enter-to, .expand-leave-from { max-height: 600px; }
</style>

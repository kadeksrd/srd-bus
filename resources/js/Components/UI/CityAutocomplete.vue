<template>
  <div class="relative" ref="wrapperRef">
    <!-- Input -->
    <div
      class="flex items-center gap-3 w-full cursor-pointer"
      @click="openDropdown"
    >
      <div class="flex-shrink-0 text-gray-400">
        <slot name="icon">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
        </slot>
      </div>
      <div class="flex-1 min-w-0">
        <label class="input-label block">{{ label }}</label>
        <div v-if="selected" class="text-sm font-semibold text-gray-900 truncate">
          {{ selected.name }}
          <span class="text-xs font-normal text-gray-400 ml-1">{{ selected.province }}</span>
        </div>
        <div v-else class="text-sm text-gray-400">{{ placeholder }}</div>
      </div>
      <svg v-if="selected" @click.stop="clear" class="w-4 h-4 text-gray-400 hover:text-gray-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
      </svg>
    </div>

    <!-- Dropdown -->
    <Transition name="dropdown">
      <div
        v-if="isOpen"
        class="absolute top-full left-0 right-0 mt-2 bg-white rounded-2xl shadow-card-lg
               border border-gray-100 z-[100] overflow-hidden"
        style="min-width: 280px"
      >
        <!-- Search input inside dropdown -->
        <div class="p-3 border-b border-gray-100">
          <div class="flex items-center gap-2 bg-gray-50 rounded-xl px-3 py-2">
            <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input
              ref="searchInput"
              v-model="query"
              type="text"
              class="bg-transparent flex-1 text-sm outline-none placeholder-gray-400"
              :placeholder="`Cari ${label.toLowerCase()}...`"
            />
          </div>
        </div>

        <!-- Results -->
        <div class="max-h-64 overflow-y-auto">
          <!-- Popular cities (when no query) -->
          <template v-if="!query">
            <div class="px-3 pt-2 pb-1">
              <span class="text-2xs font-semibold uppercase tracking-wider text-gray-400">Kota Populer</span>
            </div>
            <button
              v-for="city in popularFiltered"
              :key="city.id"
              @click="selectCity(city)"
              class="city-option w-full"
              :class="{'city-option-selected': selected?.id === city.id}"
            >
              <div class="w-8 h-8 rounded-lg bg-primary-50 flex items-center justify-center flex-shrink-0">
                <span class="text-xs font-bold text-primary-600">{{ city.code }}</span>
              </div>
              <div class="flex-1 min-w-0 text-left">
                <div class="text-sm font-semibold text-gray-900 truncate">{{ city.name }}</div>
                <div class="text-xs text-gray-400 truncate">{{ city.province }}</div>
              </div>
            </button>
          </template>

          <!-- Search results -->
          <template v-else>
            <template v-if="filtered.length">
              <button
                v-for="city in filtered"
                :key="city.id"
                @click="selectCity(city)"
                class="city-option w-full"
                :class="{'city-option-selected': selected?.id === city.id}"
              >
                <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0">
                  <span class="text-xs font-bold text-gray-600">{{ city.code }}</span>
                </div>
                <div class="flex-1 min-w-0 text-left">
                  <div class="text-sm font-semibold text-gray-900" v-html="highlight(city.name)"></div>
                  <div class="text-xs text-gray-400 truncate">{{ city.province }}</div>
                </div>
              </button>
            </template>
            <div v-else class="px-4 py-8 text-center text-sm text-gray-400">
              Kota "{{ query }}" tidak ditemukan
            </div>
          </template>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, computed, watch, nextTick } from 'vue'
import { onClickOutside } from '@vueuse/core'

const props = defineProps({
  modelValue: { type: Object, default: null },
  cities:     { type: Array,  default: () => [] },
  label:      { type: String, default: 'Kota' },
  placeholder:{ type: String, default: 'Pilih kota...' },
  exclude:    { type: [Object, null], default: null },
})

const emit = defineEmits(['update:modelValue'])

const wrapperRef  = ref(null)
const searchInput = ref(null)
const isOpen      = ref(false)
const query       = ref('')
const selected    = computed(() => props.modelValue)

onClickOutside(wrapperRef, () => { isOpen.value = false; query.value = '' })

const availableCities = computed(() =>
  props.exclude
    ? props.cities.filter(c => c.id !== props.exclude.id)
    : props.cities
)

const popularFiltered = computed(() =>
  availableCities.value.slice(0, 8)
)

const filtered = computed(() => {
  if (!query.value) return popularFiltered.value
  const q = query.value.toLowerCase()
  return availableCities.value.filter(c =>
    c.name.toLowerCase().includes(q) ||
    c.province.toLowerCase().includes(q) ||
    c.code.toLowerCase().includes(q)
  ).slice(0, 12)
})

const openDropdown = async () => {
  isOpen.value = true
  query.value = ''
  await nextTick()
  searchInput.value?.focus()
}

const selectCity = (city) => {
  emit('update:modelValue', city)
  isOpen.value = false
  query.value = ''
}

const clear = () => {
  emit('update:modelValue', null)
}

const highlight = (text) => {
  if (!query.value) return text
  const re = new RegExp(`(${query.value})`, 'gi')
  return text.replace(re, '<mark class="bg-primary-100 text-primary-700 rounded px-0.5">$1</mark>')
}
</script>

<style scoped>
.city-option {
  @apply flex items-center gap-3 px-3 py-2.5 hover:bg-gray-50
         transition-colors cursor-pointer;
}
.city-option-selected {
  @apply bg-primary-50;
}
.dropdown-enter-active, .dropdown-leave-active { transition: all 0.2s cubic-bezier(.16,1,.3,1); }
.dropdown-enter-from, .dropdown-leave-to { opacity: 0; transform: translateY(-8px) scale(0.98); }
</style>

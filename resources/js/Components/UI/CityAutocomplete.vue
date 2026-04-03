<template>
  <div class="relative w-full" ref="wrapperRef">
    <!-- Trigger -->
    <div
      class="flex items-center gap-3 w-full cursor-pointer px-12 py-3.5 rounded-lg bg-[#F3F4F6]"
      @click="openDropdown"
    >
      <div class="flex-1 min-w-0">
        <div v-if="selected" class="text-[11px] font-bold text-[#10347F] truncate">
          {{ selected.name }}
          <span class="text-[10px] font-medium text-gray-400 ml-1">{{ selected.province }}</span>
        </div>
        <div v-else class="text-[11px] font-medium text-gray-400">{{ placeholder }}</div>
      </div>
      <button v-if="selected" @click.stop="clear" class="p-1 hover:bg-gray-200 rounded-full transition-colors">
        <svg class="w-3 h-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>

    <!-- Dropdown -->
    <Transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="transform -translate-y-2 opacity-0"
      enter-to-class="transform translate-y-0 opacity-100"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="transform translate-y-0 opacity-100"
      leave-to-class="transform -translate-y-2 opacity-0"
    >
      <div
        v-if="isOpen"
        class="absolute top-full left-0 right-0 mt-2 bg-white rounded-xl shadow-2xl
               border border-gray-100 z-[100] overflow-hidden"
        style="min-width: 300px"
      >
        <!-- Search input inside dropdown -->
        <div class="p-4 border-b border-gray-100">
          <div class="flex items-center gap-3 bg-gray-50 rounded-lg px-4 py-2.5">
            <svg class="w-4 h-4 text-[#10347F]/40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input
              ref="searchInput"
              v-model="query"
              type="text"
              class="bg-transparent flex-1 text-xs font-semibold outline-none placeholder-gray-400 text-navy-900"
              :placeholder="`Search city...`"
            />
          </div>
        </div>

        <!-- Results -->
        <div class="max-h-64 overflow-y-auto elite-scrollbar">
          <template v-if="filtered.length">
            <button
              v-for="city in filtered"
              :key="city.id"
              @click="selectCity(city)"
              class="city-option w-full group"
              :class="{'bg-[#10347F]/5': selected?.id === city.id}"
            >
              <div class="w-8 h-8 rounded bg-gray-100 group-hover:bg-[#10347F] flex items-center justify-center flex-shrink-0 transition-colors">
                <span class="text-[10px] font-bold text-gray-500 group-hover:text-white">{{ city.code }}</span>
              </div>
              <div class="flex-1 min-w-0 text-left">
                <div class="text-[11px] font-bold text-navy-900 group-hover:text-[#10347F]" v-html="highlight(city.name)"></div>
                <div class="text-[10px] text-gray-400 truncate">{{ city.province }}</div>
              </div>
            </button>
          </template>
          <div v-else class="px-6 py-10 text-center">
            <div class="text-xs font-medium text-gray-400">No results found for "{{ query }}"</div>
          </div>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, computed, nextTick } from 'vue'
import { onClickOutside } from '@vueuse/core'

const props = defineProps({
  modelValue: { type: Object, default: null },
  cities:     { type: Array,  default: () => [] },
  placeholder:{ type: String, default: 'Select city...' },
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

const filtered = computed(() => {
  if (!query.value) return availableCities.value.slice(0, 8)
  const q = query.value.toLowerCase()
  return availableCities.value.filter(c =>
    c.name.toLowerCase().includes(q) ||
    c.province.toLowerCase().includes(q) ||
    c.code.toLowerCase().includes(q)
  ).slice(0, 15)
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
  return text.replace(re, '<mark class="bg-[#F8621B]/10 text-[#F8621B] rounded px-0.5">$1</mark>')
}
</script>

<style scoped>
.city-option {
  @apply flex items-center gap-4 px-4 py-3 hover:bg-[#F3F4F6]
         transition-colors cursor-pointer;
}
.elite-scrollbar::-webkit-scrollbar {
  width: 4px;
}
.elite-scrollbar::-webkit-scrollbar-track {
  background: transparent;
}
.elite-scrollbar::-webkit-scrollbar-thumb {
  @apply bg-gray-200 rounded-full;
}
</style>

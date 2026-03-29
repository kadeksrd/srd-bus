<template>
  <div
    class="bg-white rounded-2xl border-2 transition-all duration-200 overflow-hidden"
    :class="isExpanded ? 'border-primary-200 shadow-md' : 'border-gray-100 shadow-card'"
  >
    <!-- Header: collapse/expand -->
    <button
      type="button"
      class="w-full flex items-center justify-between px-5 py-4
             hover:bg-gray-50 transition-colors text-left"
      @click="isExpanded = !isExpanded"
    >
      <div class="flex items-center gap-3">
        <!-- Seat badge -->
        <div
          class="w-10 h-10 rounded-xl flex items-center justify-center
                 font-display font-bold text-sm flex-shrink-0"
          :class="isComplete ? 'bg-green-500 text-white' : 'bg-primary-100 text-primary-700'"
        >
          <svg v-if="isComplete" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
          </svg>
          <span v-else>{{ index + 1 }}</span>
        </div>
        <div>
          <div class="font-bold text-sm text-gray-900">
            {{ modelValue.name || `Penumpang ${index + 1}` }}
          </div>
          <div class="text-xs text-gray-400 flex items-center gap-2 mt-0.5">
            <span class="font-semibold text-primary-600">{{ seat.seat_number }}</span>
            <span class="text-gray-300">·</span>
            <span>{{ seatTypeLabel }}</span>
            <span v-if="seat.floor > 1" class="text-gray-300">·</span>
            <span v-if="seat.floor > 1" class="text-gray-400">Lantai {{ seat.floor }}</span>
          </div>
        </div>
      </div>

      <div class="flex items-center gap-3">
        <span class="font-bold text-sm text-primary-600">{{ seat.price_formatted }}</span>
        <svg
          class="w-4 h-4 text-gray-400 transition-transform duration-200"
          :class="isExpanded ? 'rotate-180' : ''"
          fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
        >
          <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
        </svg>
      </div>
    </button>

    <!-- Form fields (collapsible) -->
    <Transition name="expand">
      <div v-if="isExpanded" class="px-5 pb-5 space-y-4 border-t border-gray-100 pt-4">

        <!-- Row 1: Nama & Jenis Kelamin -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="input-label">Nama Lengkap <span class="text-red-500">*</span></label>
            <input
              :value="modelValue.name"
              @input="update('name', $event.target.value)"
              type="text"
              class="input"
              :class="{ 'border-red-400 focus:border-red-400': errors.name }"
              placeholder="Sesuai KTP / identitas"
              autocomplete="off"
            />
            <p v-if="errors.name" class="mt-1 text-xs text-red-500">{{ errors.name }}</p>
          </div>

          <div>
            <label class="input-label">Jenis Kelamin <span class="text-red-500">*</span></label>
            <div class="flex gap-2">
              <button
                v-for="opt in genderOptions"
                :key="opt.value"
                type="button"
                @click="update('gender', opt.value)"
                class="flex-1 flex items-center justify-center gap-2 py-3 rounded-xl
                       border-2 text-sm font-semibold transition-all duration-150"
                :class="modelValue.gender === opt.value
                  ? 'border-primary-500 bg-primary-50 text-primary-700'
                  : 'border-gray-200 text-gray-500 hover:border-gray-300'"
              >
                <span>{{ opt.icon }}</span>
                {{ opt.label }}
              </button>
            </div>
          </div>
        </div>

        <!-- Row 2: Tipe Penumpang -->
        <div>
          <label class="input-label">Tipe Penumpang</label>
          <div class="flex gap-2">
            <button
              v-for="opt in passengerTypes"
              :key="opt.value"
              type="button"
              @click="update('passenger_type', opt.value)"
              class="flex items-center gap-2 px-4 py-2.5 rounded-xl border-2
                     text-sm font-semibold transition-all duration-150"
              :class="modelValue.passenger_type === opt.value
                ? 'border-primary-500 bg-primary-50 text-primary-700'
                : 'border-gray-200 text-gray-500 hover:border-gray-300'"
            >
              <span>{{ opt.icon }}</span>
              {{ opt.label }}
            </button>
          </div>
        </div>

        <!-- Row 3: Tipe ID & Nomor -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="input-label">Tipe Identitas</label>
            <select
              :value="modelValue.id_type"
              @change="update('id_type', $event.target.value)"
              class="input"
            >
              <option v-for="opt in idTypeOptions" :key="opt.value" :value="opt.value">
                {{ opt.label }}
              </option>
            </select>
          </div>

          <div>
            <label class="input-label">Nomor Identitas</label>
            <input
              :value="modelValue.id_number"
              @input="update('id_number', $event.target.value)"
              type="text"
              class="input"
              placeholder="Opsional"
            />
          </div>
        </div>

        <!-- Row 4: Telepon (opsional) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="input-label">Nomor Telepon <span class="text-gray-400 text-2xs">(opsional)</span></label>
            <input
              :value="modelValue.phone"
              @input="update('phone', $event.target.value)"
              type="tel"
              class="input"
              placeholder="08xxxxxxxxxx"
            />
          </div>
          <div>
            <label class="input-label">Tanggal Lahir <span class="text-gray-400 text-2xs">(opsional)</span></label>
            <input
              :value="modelValue.birth_date"
              @input="update('birth_date', $event.target.value)"
              type="date"
              class="input [color-scheme:light]"
            />
          </div>
        </div>

      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
  modelValue: { type: Object, required: true },
  seat:       { type: Object, required: true },
  index:      { type: Number, required: true },
  errors:     { type: Object, default: () => ({}) },
})

const emit = defineEmits(['update:modelValue'])

const isExpanded = ref(true) // Start expanded

const update = (field, value) => {
  emit('update:modelValue', { ...props.modelValue, [field]: value })
}

const isComplete = computed(() =>
  props.modelValue.name?.trim() &&
  props.modelValue.gender
)

const seatTypeLabel = computed(() => {
  if (props.seat.type === 'bed') {
    return props.seat.position === 'upper' ? 'Kasur Atas' : 'Kasur Bawah'
  }
  return props.seat.is_ladies ? 'Kursi Perempuan' : 'Kursi Reguler'
})

const genderOptions = [
  { value: 'male',   label: 'Laki-laki', icon: '👨' },
  { value: 'female', label: 'Perempuan', icon: '👩' },
]

const passengerTypes = [
  { value: 'adult', label: 'Dewasa',  icon: '🧑' },
  { value: 'child', label: 'Anak',    icon: '🧒' },
]

const idTypeOptions = [
  { value: 'ktp',      label: 'KTP' },
  { value: 'sim',      label: 'SIM' },
  { value: 'passport', label: 'Paspor' },
  { value: 'kk',       label: 'Kartu Keluarga' },
]
</script>

<style scoped>
.expand-enter-active, .expand-leave-active { transition: all 0.25s ease; overflow: hidden; }
.expand-enter-from, .expand-leave-to { opacity: 0; max-height: 0; }
.expand-enter-to, .expand-leave-from { max-height: 600px; }
</style>

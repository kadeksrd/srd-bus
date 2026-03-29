<template>
  <div class="space-y-2">
    <div class="flex gap-2">
      <div class="relative flex-1">
        <input
          v-model="code"
          type="text"
          class="input pr-8 uppercase font-mono tracking-widest"
          :class="{
            'border-green-400 bg-green-50': state === 'valid',
            'border-red-400 bg-red-50':    state === 'invalid',
          }"
          placeholder="Masukkan kode promo"
          :disabled="state === 'valid' || loading"
          @keyup.enter="apply"
        />
        <!-- Clear button -->
        <button
          v-if="code && state !== 'valid'"
          type="button"
          @click="clear"
          class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400
                 hover:text-gray-600 transition-colors"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>
      <button
        type="button"
        @click="state === 'valid' ? remove() : apply()"
        :disabled="loading || !code.trim()"
        class="px-5 py-3 rounded-xl text-sm font-bold transition-all
               disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2"
        :class="state === 'valid'
          ? 'bg-red-50 text-red-600 border-2 border-red-200 hover:bg-red-100'
          : 'bg-navy-900 text-white hover:bg-navy-800'"
      >
        <svg v-if="loading" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
        </svg>
        <span v-if="state === 'valid'">Hapus</span>
        <span v-else>Pakai</span>
      </button>
    </div>

    <!-- Feedback -->
    <Transition name="fade">
      <div v-if="state === 'valid'" class="flex items-center gap-2 text-sm text-green-700
           bg-green-50 border border-green-200 rounded-xl px-4 py-2.5">
        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>
        <span>Promo <strong>{{ appliedCode }}</strong> berhasil digunakan!</span>
        <span class="ml-auto font-bold">-{{ discountFormatted }}</span>
      </div>
      <div v-else-if="state === 'invalid'" class="flex items-center gap-2 text-sm text-red-600
           bg-red-50 border border-red-200 rounded-xl px-4 py-2.5">
        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
        </svg>
        {{ errorMessage }}
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'

const props = defineProps({
  scheduleSlug: { type: String, required: true },
  totalAmount:  { type: Number, required: true },
})

const emit = defineEmits(['apply', 'remove'])

const code             = ref('')
const loading          = ref(false)
const state            = ref('idle')  // idle | valid | invalid
const appliedCode      = ref('')
const discountFormatted = ref('')
const errorMessage     = ref('')

const apply = async () => {
  if (!code.value.trim() || loading.value) return
  loading.value = true
  state.value   = 'idle'

  try {
    const { data } = await axios.post('/api/promo/validate', {
      code:         code.value.toUpperCase(),
      schedule_slug:props.scheduleSlug,
      total:        props.totalAmount,
    })

    if (data.valid) {
      state.value         = 'valid'
      appliedCode.value   = code.value.toUpperCase()
      discountFormatted.value = data.discount_formatted
      emit('apply', {
        code:     code.value.toUpperCase(),
        discount: data.discount,
        discount_formatted: data.discount_formatted,
      })
    } else {
      state.value    = 'invalid'
      errorMessage.value = data.message ?? 'Kode promo tidak valid.'
    }
  } catch {
    state.value    = 'invalid'
    errorMessage.value = 'Gagal memvalidasi promo. Coba lagi.'
  } finally {
    loading.value = false
  }
}

const remove = () => {
  code.value  = ''
  state.value = 'idle'
  appliedCode.value = ''
  emit('remove')
}

const clear = () => {
  code.value  = ''
  state.value = 'idle'
  errorMessage.value = ''
}
</script>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: all 0.2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; transform: translateY(-4px); }
</style>

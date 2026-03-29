<template>
  <div class="bg-white rounded-2xl border border-gray-100 shadow-card overflow-hidden">

    <!-- Header -->
    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
      <h3 class="font-bold text-gray-900 text-sm">Ringkasan Harga</h3>
    </div>

    <div class="px-5 py-4 space-y-3">
      <!-- Per seat -->
      <div class="flex justify-between items-center text-sm">
        <span class="text-gray-600">
          Harga tiket
          <span v-if="passengers > 1" class="text-gray-400">(× {{ passengers }})</span>
        </span>
        <span class="font-semibold text-gray-900">{{ priceInfo.base_formatted }}</span>
      </div>

      <!-- Service fee -->
      <div class="flex justify-between items-center text-sm">
        <div class="flex items-center gap-1.5">
          <span class="text-gray-600">Biaya layanan</span>
          <button @click="showFeeInfo = !showFeeInfo"
            class="w-4 h-4 rounded-full bg-gray-200 text-gray-500 text-2xs
                   flex items-center justify-center hover:bg-gray-300 transition-colors">
            ?
          </button>
        </div>
        <span class="font-semibold text-gray-900">{{ priceInfo.service_fee_formatted }}</span>
      </div>

      <!-- Fee info tooltip -->
      <Transition name="fade">
        <div v-if="showFeeInfo"
          class="bg-blue-50 border border-blue-100 rounded-xl px-3 py-2.5 text-xs text-blue-700">
          Biaya layanan dikenakan untuk membantu kami menyediakan layanan pemesanan yang mudah, cepat, dan aman.
        </div>
      </Transition>

      <!-- Divider -->
      <div class="border-t border-dashed border-gray-200 pt-3">
        <div class="flex justify-between items-center">
          <div>
            <span class="text-sm font-bold text-gray-900">Total</span>
            <span v-if="passengers > 1" class="block text-xs text-gray-400">
              {{ passengers }} penumpang
            </span>
          </div>
          <span class="font-display text-xl font-bold text-primary-600">
            {{ totalFormatted }}
          </span>
        </div>
      </div>
    </div>

    <!-- CTA -->
    <div class="px-5 pb-5">
      <button
        @click="$emit('proceed')"
        :disabled="disabled"
        class="w-full btn-primary py-3.5 rounded-xl text-base
               disabled:opacity-50 disabled:cursor-not-allowed"
      >
        <span class="flex items-center justify-center gap-2">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
          </svg>
          {{ ctaLabel }}
        </span>
      </button>

      <!-- Secure note -->
      <p class="text-center text-xs text-gray-400 mt-3 flex items-center justify-center gap-1.5">
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round"
            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
        </svg>
        Pembayaran aman & terenkripsi
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Rupiah } from '@/utils/rupiah'

const props = defineProps({
  priceInfo:  { type: Object,  required: true },
  passengers: { type: Number,  default: 1 },
  disabled:   { type: Boolean, default: false },
  ctaLabel:   { type: String,  default: 'Pilih Kursi' },
})

defineEmits(['proceed'])

const showFeeInfo = ref(false)

const totalFormatted = computed(() => {
  const total = (props.priceInfo.base_price + props.priceInfo.service_fee) * props.passengers
  return 'Rp ' + total.toLocaleString('id-ID')
})
</script>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: all 0.2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; transform: translateY(-4px); }
</style>

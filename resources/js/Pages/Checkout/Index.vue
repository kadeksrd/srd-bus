<template>
  <AppLayout>
    <Head>
      <title>Checkout — {{ schedule.origin_city }} → {{ schedule.destination_city }} | {{ poName }}</title>
    </Head>

    <!-- ─── Booking Stepper ──────────────────────────────────── -->
    <BookingSteps :current="3" />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <form @submit.prevent="submitCheckout">
        <div class="grid grid-cols-1 lg:grid-cols-[1fr_380px] gap-8 items-start">

          <!-- ══ LEFT: Forms ════════════════════════════════════ -->
          <div class="space-y-6">

            <!-- ── Journey Strip ─────────────────────────────── -->
            <div class="rounded-2xl overflow-hidden shadow-card">
              <div class="bg-gradient-to-r from-navy-900 via-navy-800 to-primary-700 p-5 text-white">
                <div class="flex items-start justify-between gap-4 flex-wrap">
                  <div>
                    <div class="text-2xs font-bold uppercase tracking-widest opacity-60 mb-1">
                      {{ poName }} · {{ schedule.bus_class_label }}
                    </div>
                    <h2 class="font-display text-2xl font-black">
                      {{ schedule.origin_city }}
                      <span class="opacity-50 mx-2">→</span>
                      {{ schedule.destination_city }}
                    </h2>
                    <div class="text-sm opacity-80 mt-1.5 flex items-center gap-3">
                      <span class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <rect x="3" y="4" width="18" height="18" rx="2"/>
                          <line x1="16" y1="2" x2="16" y2="6"/>
                          <line x1="8" y1="2" x2="8" y2="6"/>
                          <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                        {{ travelDateLabel }}
                      </span>
                      <span class="font-black text-white">{{ schedule.departure_time }}</span>
                      <span v-if="schedule.arrival_day_offset > 0" class="text-yellow-300">
                        (+{{ schedule.arrival_day_offset }})
                      </span>
                    </div>
                  </div>

                  <!-- Seat chips -->
                  <div class="flex gap-2 flex-wrap">
                    <div
                      v-for="seat in seatDetails"
                      :key="seat.seat_number"
                      class="bg-white/15 border border-white/20 backdrop-blur-sm rounded-xl
                             px-3 py-2 text-center min-w-[60px]"
                    >
                      <div class="font-display font-black text-lg leading-none">
                        {{ seat.seat_number }}
                      </div>
                      <div class="text-2xs opacity-60 mt-1">
                        {{ seat.type === 'bed'
                          ? (seat.position === 'upper' ? '▲ Atas' : '▼ Bawah')
                          : 'Kursi' }}
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- ── Kontak Pemesan ─────────────────────────────── -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-card overflow-hidden">
              <!-- Section header -->
              <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                <div class="w-8 h-8 bg-primary-50 rounded-xl flex items-center justify-center text-base">👤</div>
                <div>
                  <h3 class="font-bold text-gray-900 text-sm">Data Pemesan</h3>
                  <p class="text-xs text-gray-400">Tiket dikirim ke email & WhatsApp berikut.</p>
                </div>
              </div>

              <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                  <label class="input-label">Nama Lengkap <span class="text-red-500">*</span></label>
                  <input
                    v-model="form.contact.name"
                    type="text"
                    class="input"
                    :class="{ 'border-red-400 ring-2 ring-red-100': formErrors['contact.name'] }"
                    placeholder="Nama lengkap pemesan"
                    autocomplete="name"
                  />
                  <p v-if="formErrors['contact.name']" class="mt-1 text-xs text-red-500">
                    {{ formErrors['contact.name'] }}
                  </p>
                </div>

                <div>
                  <label class="input-label">Nomor Telepon <span class="text-red-500">*</span></label>
                  <input
                    v-model="form.contact.phone"
                    type="tel"
                    class="input"
                    :class="{ 'border-red-400 ring-2 ring-red-100': formErrors['contact.phone'] }"
                    placeholder="08xxxxxxxxxx"
                    autocomplete="tel"
                  />
                  <p v-if="formErrors['contact.phone']" class="mt-1 text-xs text-red-500">
                    {{ formErrors['contact.phone'] }}
                  </p>
                </div>

                <div>
                  <label class="input-label">
                    WhatsApp
                    <span class="text-gray-400 text-2xs font-normal ml-1">(opsional)</span>
                  </label>
                  <input
                    v-model="form.contact.whatsapp"
                    type="tel"
                    class="input"
                    placeholder="628xxxxxxxxxx"
                  />
                </div>

                <div class="sm:col-span-2">
                  <label class="input-label">Alamat Email <span class="text-red-500">*</span></label>
                  <input
                    v-model="form.contact.email"
                    type="email"
                    class="input"
                    :class="{ 'border-red-400 ring-2 ring-red-100': formErrors['contact.email'] }"
                    placeholder="email@contoh.com"
                    autocomplete="email"
                  />
                  <p v-if="formErrors['contact.email']" class="mt-1 text-xs text-red-500">
                    {{ formErrors['contact.email'] }}
                  </p>
                </div>
              </div>
            </div>

            <!-- ── Titik Naik & Turun ─────────────────────────── -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-card overflow-hidden">
              <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                <div class="w-8 h-8 bg-blue-50 rounded-xl flex items-center justify-center text-base">📍</div>
                <div>
                  <h3 class="font-bold text-gray-900 text-sm">Titik Naik & Turun</h3>
                  <p class="text-xs text-gray-400">Pilih lokasi keberangkatan dan tujuan akhir.</p>
                </div>
              </div>

              <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-6">

                <!-- Boarding Point -->
                <div>
                  <label class="input-label">Titik Naik <span class="text-red-500">*</span></label>
                  <div class="space-y-2">
                    <label
                      v-for="bp in boardingPoints"
                      :key="bp.id"
                      class="flex items-start gap-3 p-3 rounded-xl border-2 cursor-pointer
                             transition-all duration-150"
                      :class="form.boarding_point_id === bp.id
                        ? 'border-primary-400 bg-primary-50 shadow-sm'
                        : 'border-gray-200 hover:border-primary-200 hover:bg-gray-50'"
                    >
                      <input
                        type="radio"
                        :value="bp.id"
                        v-model="form.boarding_point_id"
                        class="mt-0.5 w-4 h-4 text-primary-600 border-gray-300 focus:ring-primary-500"
                      />
                      <div class="flex-1 min-w-0">
                        <div class="font-semibold text-sm text-gray-900">{{ bp.name }}</div>
                        <div class="flex items-center gap-2 mt-0.5">
                          <span class="text-xs font-black text-primary-600">{{ bp.pickup_time }}</span>
                          <span class="badge badge-primary text-2xs">{{ bp.type_label }}</span>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5 truncate">{{ bp.address }}</div>
                      </div>
                    </label>
                  </div>
                  <p v-if="formErrors.boarding_point_id" class="mt-1 text-xs text-red-500">
                    {{ formErrors.boarding_point_id }}
                  </p>
                </div>

                <!-- Drop Point -->
                <div>
                  <label class="input-label">Titik Turun <span class="text-red-500">*</span></label>
                  <div class="space-y-2">
                    <label
                      v-for="dp in dropPoints"
                      :key="dp.id"
                      class="flex items-start gap-3 p-3 rounded-xl border-2 cursor-pointer
                             transition-all duration-150"
                      :class="form.drop_point_id === dp.id
                        ? 'border-navy-400 bg-navy-50 shadow-sm'
                        : 'border-gray-200 hover:border-navy-200 hover:bg-gray-50'"
                    >
                      <input
                        type="radio"
                        :value="dp.id"
                        v-model="form.drop_point_id"
                        class="mt-0.5 w-4 h-4 text-navy-600 border-gray-300 focus:ring-navy-500"
                      />
                      <div class="flex-1 min-w-0">
                        <div class="font-semibold text-sm text-gray-900">{{ dp.name }}</div>
                        <div class="flex items-center gap-2 mt-0.5">
                          <span class="text-xs font-black text-navy-700">{{ dp.estimated_arrival }}</span>
                          <span v-if="dp.arrival_day_offset > 0"
                            class="text-2xs text-amber-500 font-bold">
                            +{{ dp.arrival_day_offset }}
                          </span>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5 truncate">{{ dp.address }}</div>
                      </div>
                    </label>
                  </div>
                  <p v-if="formErrors.drop_point_id" class="mt-1 text-xs text-red-500">
                    {{ formErrors.drop_point_id }}
                  </p>
                </div>
              </div>
            </div>

            <!-- ── Data Penumpang ──────────────────────────────── -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-card overflow-hidden">
              <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                  <div class="w-8 h-8 bg-green-50 rounded-xl flex items-center justify-center text-base">🎫</div>
                  <div>
                    <h3 class="font-bold text-gray-900 text-sm">Data Penumpang</h3>
                    <p class="text-xs text-gray-400">{{ passengers }} penumpang</p>
                  </div>
                </div>
              </div>
              <div class="divide-y divide-gray-100">
                <PassengerForm
                  v-for="(passenger, idx) in form.passengers"
                  :key="idx"
                  v-model="form.passengers[idx]"
                  :seat="seatDetails[idx]"
                  :index="idx"
                  :errors="passengerErrors[idx] ?? {}"
                />
              </div>
            </div>

            <!-- Global error -->
            <div v-if="globalError"
              class="bg-red-50 border border-red-200 rounded-2xl p-4 flex gap-3">
              <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
              </svg>
              <p class="text-sm text-red-700">{{ globalError }}</p>
            </div>

          </div>

          <!-- ══ RIGHT: Order Summary ════════════════════════════ -->
          <div class="space-y-4 lg:sticky lg:top-24">

            <!-- Countdown timer -->
            <div v-if="countdown > 0"
              class="rounded-2xl overflow-hidden shadow-card"
              :class="countdown < 120 ? 'border-2 border-red-300' : 'border border-amber-200'"
            >
              <div class="px-4 py-3 flex items-center gap-3"
                   :class="countdown < 120 ? 'bg-red-50' : 'bg-amber-50'">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                     :class="countdown < 120 ? 'bg-red-100' : 'bg-amber-100'">
                  <svg class="w-5 h-5" :class="countdown < 120 ? 'text-red-500' : 'text-amber-500'"
                       fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <path stroke-linecap="round" d="M12 6v6l4 2"/>
                  </svg>
                </div>
                <div class="flex-1">
                  <div class="text-xs font-semibold"
                       :class="countdown < 120 ? 'text-red-600' : 'text-amber-700'">
                    Selesaikan sebelum waktu habis
                  </div>
                  <div class="font-display font-black text-xl leading-tight"
                       :class="countdown < 120 ? 'text-red-700' : 'text-amber-800'">
                    {{ countdownLabel }}
                  </div>
                </div>
                <!-- Ring countdown visual -->
                <svg viewBox="0 0 36 36" class="w-10 h-10 flex-shrink-0">
                  <path d="M18 2.0845a15.9155 15.9155 0 0 1 0 31.831 15.9155 15.9155 0 0 1 0-31.831"
                    fill="none" stroke="#e5e7eb" stroke-width="3" />
                  <path d="M18 2.0845a15.9155 15.9155 0 0 1 0 31.831 15.9155 15.9155 0 0 1 0-31.831"
                    fill="none"
                    :stroke="countdown < 120 ? '#ef4444' : '#f59e0b'"
                    stroke-width="3"
                    stroke-linecap="round"
                    :stroke-dasharray="`${(countdown / 600) * 100}, 100`" />
                </svg>
              </div>
            </div>

            <!-- Price summary card -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-card overflow-hidden">
              <div class="px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-100">
                <h3 class="font-bold text-gray-900 text-sm">Ringkasan Pesanan</h3>
              </div>

              <div class="px-5 py-4 space-y-3">
                <!-- Seat rows -->
                <div
                  v-for="seat in seatDetails"
                  :key="seat.seat_number"
                  class="flex justify-between items-center text-sm"
                >
                  <div class="flex items-center gap-2">
                    <span class="w-7 h-7 bg-primary-100 rounded-lg flex items-center justify-center font-bold text-primary-700 text-xs">
                      {{ seat.type === 'bed' ? '🛌' : '💺' }}
                    </span>
                    <span class="text-gray-600">Kursi {{ seat.seat_number }}</span>
                  </div>
                  <span class="font-semibold text-gray-900">{{ seat.price_formatted }}</span>
                </div>

                <!-- Service fee -->
                <div class="flex justify-between items-center text-sm">
                  <span class="text-gray-600">Biaya layanan</span>
                  <span class="font-semibold text-gray-900">{{ pricing.service_fee_formatted }}</span>
                </div>

                <!-- Promo discount -->
                <div v-if="promoDiscount > 0"
                  class="flex justify-between items-center text-sm text-green-700 bg-green-50 rounded-xl px-3 py-2">
                  <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.256 0 .512.098.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                    </svg>
                    Promo {{ form.promo_code }}
                  </span>
                  <span class="font-bold text-green-700">-{{ promoDiscountFormatted }}</span>
                </div>

                <!-- Total -->
                <div class="pt-3 border-t-2 border-dashed border-gray-200 flex justify-between items-center">
                  <span class="font-bold text-gray-900">Total Pembayaran</span>
                  <span class="font-display text-2xl font-black text-primary-600">
                    {{ grandTotalFormatted }}
                  </span>
                </div>
              </div>

              <!-- Promo input -->
              <div class="px-5 pb-5 border-t border-gray-100 pt-4">
                <div class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-2.5 flex items-center gap-1.5">
                  <span>🎟️</span> Kode Promo
                </div>
                <PromoInput
                  :schedule-slug="schedule.slug"
                  :total-amount="pricing.total"
                  @apply="applyPromo"
                  @remove="removePromo"
                />
              </div>
            </div>

            <!-- Submit button -->
            <button
              type="submit"
              :disabled="isSubmitting"
              class="w-full py-4 rounded-xl text-base font-bold transition-all duration-300
                     disabled:opacity-60 disabled:cursor-not-allowed
                     bg-primary-600 hover:bg-primary-700 text-white shadow-primary
                     hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0
                     focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-400"
            >
              <span v-if="isSubmitting" class="flex items-center justify-center gap-2">
                <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                Memproses...
              </span>
              <span v-else class="flex items-center justify-center gap-2">
                Lanjut ke Pembayaran
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
              </span>
            </button>

            <!-- Trust badges -->
            <div class="bg-gray-50 rounded-2xl p-4 space-y-2.5">
              <div class="flex items-center gap-2.5 text-xs text-gray-500">
                <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                  <svg class="w-3.5 h-3.5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                  </svg>
                </div>
                Pembayaran aman & terenkripsi SSL
              </div>
              <div class="flex items-center gap-2.5 text-xs text-gray-500">
                <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                  <svg class="w-3.5 h-3.5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                  </svg>
                </div>
                E-tiket langsung dikirim ke email
              </div>
              <div class="flex items-center gap-2.5 text-xs text-gray-500">
                <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                  <svg class="w-3.5 h-3.5 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                  </svg>
                </div>
                Konfirmasi WhatsApp otomatis
              </div>
            </div>

          </div>
        </div>
      </form>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import axios from 'axios'
import AppLayout from '@/Layouts/AppLayout.vue'
import BookingSteps from '@/Components/UI/BookingSteps.vue'
import PassengerForm from '@/Components/Checkout/PassengerForm.vue'
import PromoInput from '@/Components/Checkout/PromoInput.vue'

const props = defineProps({
  schedule:        { type: Object, required: true },
  travelDate:      { type: String, required: true },
  travelDateLabel: { type: String, required: true },
  passengers:      { type: Number, default: 1 },
  seatNumbers:     { type: Array,  default: () => [] },
  seatDetails:     { type: Array,  default: () => [] },
  boardingPoints:  { type: Array,  default: () => [] },
  dropPoints:      { type: Array,  default: () => [] },
  pricing:         { type: Object, required: true },
  poName:          { type: String, default: 'SRD Bus' },
  poWhatsapp:      { type: String, default: '' },
})

// ─── Form state ─────────────────────────────────────────────────

const form = ref({
  contact: {
    name:     '',
    phone:    '',
    email:    '',
    whatsapp: '',
  },
  boarding_point_id: props.boardingPoints[0]?.id ?? null,
  drop_point_id:     props.dropPoints[0]?.id     ?? null,
  passengers:        props.seatDetails.map(seat => ({
    name:           '',
    gender:         '',
    id_type:        'ktp',
    id_number:      '',
    seat_number:    seat.seat_number,
    passenger_type: 'adult',
    birth_date:     '',
    phone:          '',
  })),
  promo_code: '',
})

const formErrors      = ref({})
const passengerErrors = ref({})
const globalError     = ref('')
const isSubmitting    = ref(false)

// ─── Promo ──────────────────────────────────────────────────────

const promoDiscount          = ref(0)
const promoDiscountFormatted = ref('')

const applyPromo = ({ code, discount, discount_formatted }) => {
  form.value.promo_code        = code
  promoDiscount.value          = discount
  promoDiscountFormatted.value = discount_formatted
}

const removePromo = () => {
  form.value.promo_code        = ''
  promoDiscount.value          = 0
  promoDiscountFormatted.value = ''
}

// ─── Pricing ────────────────────────────────────────────────────

const grandTotal          = computed(() => props.pricing.total - promoDiscount.value)
const grandTotalFormatted = computed(() => 'Rp ' + grandTotal.value.toLocaleString('id-ID'))

// ─── Countdown (10 min hold) ─────────────────────────────────────

const countdown = ref(10 * 60)
const countdownLabel = computed(() => {
  const m = Math.floor(countdown.value / 60)
  const s = countdown.value % 60
  return `${m}:${String(s).padStart(2, '0')}`
})

let timer = null
onMounted(() => {
  timer = setInterval(() => {
    if (countdown.value > 0) {
      countdown.value--
    } else {
      clearInterval(timer)
      router.get(`/jadwal/${props.schedule.slug}/kursi`, {
        tanggal:   props.travelDate,
        penumpang: props.passengers,
      })
    }
  }, 1000)
})
onUnmounted(() => clearInterval(timer))

// ─── Submit ─────────────────────────────────────────────────────

const submitCheckout = async () => {
  if (isSubmitting.value) return
  isSubmitting.value    = true
  formErrors.value      = {}
  passengerErrors.value = {}
  globalError.value     = ''

  try {
    await axios.post('/checkout/submit', {
      schedule_slug: props.schedule.slug,
      travel_date:   props.travelDate,
      ...form.value,
    })
  } catch (err) {
    isSubmitting.value = false

    if (err.response?.status === 422) {
      const errors = err.response.data.errors ?? {}
      formErrors.value      = {}
      passengerErrors.value = {}

      for (const [key, messages] of Object.entries(errors)) {
        const match = key.match(/^passengers\.(\d+)\.(.+)$/)
        if (match) {
          const idx   = parseInt(match[1])
          const field = match[2]
          if (!passengerErrors.value[idx]) passengerErrors.value[idx] = {}
          passengerErrors.value[idx][field] = messages[0]
        } else {
          formErrors.value[key] = messages[0]
        }
      }
    } else {
      globalError.value = err.response?.data?.message ?? 'Terjadi kesalahan. Silakan coba lagi.'
    }
  }
}
</script>

<template>
  <AppLayout>
    <Head>
      <title>Pembayaran {{ booking.code }} | {{ poName }}</title>
    </Head>

    <!-- Steps -->
    <div class="bg-white border-b border-gray-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <div class="flex items-center gap-2 text-xs overflow-x-auto">
          <span v-for="(step, i) in steps" :key="i" class="flex items-center gap-1.5 whitespace-nowrap">
            <span class="w-5 h-5 rounded-full flex items-center justify-center font-bold text-2xs"
              :class="step.done ? 'bg-green-500 text-white'
                : step.active ? 'bg-primary-600 text-white'
                : 'bg-gray-200 text-gray-500'">
              {{ step.done ? '✓' : step.num }}
            </span>
            <span :class="step.active ? 'font-semibold text-primary-600' : 'text-gray-400'">
              {{ step.label }}
            </span>
            <div v-if="i < steps.length - 1" class="w-6 h-px bg-gray-200 flex-shrink-0 mx-1"></div>
          </span>
        </div>
      </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="grid grid-cols-1 lg:grid-cols-[1fr_340px] gap-8 items-start">

        <!-- ══ LEFT: Payment Widget ═══════════════════════════ -->
        <div class="space-y-5">

          <!-- Booking identity strip -->
          <div class="bg-white rounded-2xl border border-gray-100 shadow-card p-5">
            <div class="flex items-center justify-between flex-wrap gap-3">
              <div>
                <div class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">
                  Kode Booking
                </div>
                <div class="font-display text-2xl font-bold text-navy-900 tracking-wider">
                  {{ booking.code }}
                </div>
              </div>
              <div class="text-right">
                <div class="text-xs text-gray-500 mb-1">Total Pembayaran</div>
                <div class="font-display text-2xl font-bold text-primary-600">
                  {{ booking.total_formatted }}
                </div>
              </div>
            </div>
          </div>

          <!-- Countdown -->
          <div v-if="countdown > 0 && booking.status === 'pending'"
            class="flex items-center gap-4 bg-amber-50 border-2 border-amber-200 rounded-2xl p-4">
            <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center flex-shrink-0">
              <svg class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 6v6l4 2"/>
              </svg>
            </div>
            <div class="flex-1">
              <div class="text-xs font-semibold text-amber-700 uppercase tracking-wide">
                Selesaikan pembayaran sebelum
              </div>
              <div class="font-display text-2xl font-bold text-amber-800">
                {{ countdownLabel }}
              </div>
            </div>
            <div class="text-right">
              <div class="text-xs text-amber-600">Kadaluarsa pukul</div>
              <div class="font-bold text-amber-800 text-sm">{{ expiryTimeLabel }}</div>
            </div>
          </div>

          <!-- ── MIDTRANS SNAP ──────────────────────────────── -->
          <div v-if="activeGateway === 'midtrans'" class="space-y-4">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-card p-6">
              <h3 class="font-display font-bold text-lg text-navy-900 mb-2 flex items-center gap-2">
                <img src="/images/midtrans-logo.png" class="h-6" alt="Midtrans"
                  onerror="this.style.display='none'" />
                <span v-if="!snapReady">Pilih Metode Pembayaran</span>
                <span v-else>Pembayaran via Midtrans</span>
              </h3>
              <p class="text-sm text-gray-500 mb-5">
                Transfer bank, e-wallet (GoPay, ShopeePay, OVO), QRIS, atau minimarket.
              </p>

              <!-- Method selector cards -->
              <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-5">
                <div v-for="method in paymentMethods" :key="method.id"
                  class="flex flex-col items-center gap-2 p-4 rounded-xl border-2
                         cursor-pointer transition-all duration-150"
                  :class="selectedMethod === method.id
                    ? 'border-primary-500 bg-primary-50'
                    : 'border-gray-200 hover:border-gray-300'"
                  @click="selectedMethod = method.id"
                >
                  <span class="text-2xl">{{ method.icon }}</span>
                  <span class="text-xs font-semibold text-center text-gray-700">{{ method.label }}</span>
                </div>
              </div>

              <button
                @click="initMidtransPayment"
                :disabled="isProcessing || !selectedMethod"
                class="w-full btn-primary py-4 rounded-xl text-base font-bold
                       disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <span v-if="isProcessing" class="flex items-center justify-center gap-2">
                  <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                  </svg>
                  Memuat pembayaran...
                </span>
                <span v-else class="flex items-center justify-center gap-2">
                  Bayar Sekarang
                  <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                  </svg>
                </span>
              </button>
            </div>
          </div>

          <!-- ── XENDIT / DOKU: Redirect ────────────────────── -->
          <div v-else class="bg-white rounded-2xl border border-gray-100 shadow-card p-6">
            <h3 class="font-display font-bold text-lg text-navy-900 mb-2">
              Pilih Metode Pembayaran
            </h3>
            <p class="text-sm text-gray-500 mb-5">
              Kamu akan diarahkan ke halaman pembayaran yang aman.
            </p>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-5">
              <div v-for="method in paymentMethods" :key="method.id"
                class="flex flex-col items-center gap-2 p-4 rounded-xl border-2
                       cursor-pointer transition-all"
                :class="selectedMethod === method.id
                  ? 'border-primary-500 bg-primary-50'
                  : 'border-gray-200 hover:border-gray-300'"
                @click="selectedMethod = method.id"
              >
                <span class="text-2xl">{{ method.icon }}</span>
                <span class="text-xs font-semibold text-center text-gray-700">{{ method.label }}</span>
              </div>
            </div>

            <button
              @click="initiateRedirectPayment"
              :disabled="isProcessing || !selectedMethod"
              class="w-full btn-primary py-4 rounded-xl text-base font-bold
                     disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <span v-if="isProcessing" class="flex items-center justify-center gap-2">
                <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                Menghubungi gateway...
              </span>
              <span v-else class="flex items-center justify-center gap-2">
                Lanjut ke Pembayaran
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
              </span>
            </button>
          </div>

          <!-- Error message -->
          <div v-if="errorMessage"
            class="bg-red-50 border border-red-200 rounded-2xl p-4 flex gap-3">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <div>
              <p class="text-sm font-semibold text-red-700">Gagal memproses pembayaran</p>
              <p class="text-sm text-red-600 mt-0.5">{{ errorMessage }}</p>
              <button @click="errorMessage = ''" class="text-xs text-red-500 underline mt-1">
                Coba lagi
              </button>
            </div>
          </div>

          <!-- CS Assistance -->
          <div class="flex items-center justify-between bg-navy-900 rounded-2xl p-5 gap-4">
            <div class="text-white">
              <div class="font-bold text-sm">Butuh bantuan pembayaran?</div>
              <div class="text-white/60 text-xs mt-0.5">CS kami siap 07:00 – 22:00 WIB</div>
            </div>
            <a :href="`https://wa.me/${poWhatsapp}?text=Halo, saya butuh bantuan untuk booking ${booking.code}`"
              target="_blank"
              class="flex items-center gap-2 bg-green-500 hover:bg-green-600
                     text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-colors flex-shrink-0">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
              </svg>
              WhatsApp CS
            </a>
          </div>
        </div>

        <!-- ══ RIGHT: Order Summary ═══════════════════════════ -->
        <div class="space-y-4 lg:sticky lg:top-6">

          <!-- Journey card -->
          <div class="bg-white rounded-2xl border border-gray-100 shadow-card p-5">
            <div class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4">
              Detail Perjalanan
            </div>
            <div class="space-y-3 text-sm">
              <div class="flex justify-between">
                <span class="text-gray-500">Rute</span>
                <span class="font-semibold text-right">
                  {{ schedule.origin_city }} → {{ schedule.destination_city }}
                </span>
              </div>
              <div class="flex justify-between">
                <span class="text-gray-500">Tanggal</span>
                <span class="font-semibold">{{ booking.travel_date_label }}</span>
              </div>
              <div class="flex justify-between">
                <span class="text-gray-500">Berangkat</span>
                <span class="font-display font-bold text-navy-900">{{ booking.departure_time }}</span>
              </div>
              <div class="flex justify-between">
                <span class="text-gray-500">Armada</span>
                <span class="font-semibold">{{ schedule.bus_name }}</span>
              </div>
              <div class="flex justify-between">
                <span class="text-gray-500">Kelas</span>
                <span class="font-semibold">{{ schedule.bus_class_label }}</span>
              </div>
              <div class="flex justify-between">
                <span class="text-gray-500">Titik Naik</span>
                <span class="font-semibold text-right max-w-[160px]">{{ boardingPoint.name }}</span>
              </div>
            </div>
          </div>

          <!-- Passengers -->
          <div class="bg-white rounded-2xl border border-gray-100 shadow-card p-5">
            <div class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">
              Penumpang ({{ booking.passenger_count }})
            </div>
            <div class="space-y-2">
              <div v-for="(p, i) in passengers" :key="i"
                class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-gray-100 flex items-center justify-center text-xs font-bold text-gray-600 flex-shrink-0">
                  {{ i + 1 }}
                </div>
                <div class="flex-1 min-w-0">
                  <div class="text-sm font-semibold text-gray-900 truncate">{{ p.name }}</div>
                  <div class="text-xs text-primary-600 font-bold">Kursi {{ p.seat_number }}</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Price breakdown -->
          <div class="bg-white rounded-2xl border border-gray-100 shadow-card p-5">
            <div class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">
              Rincian Harga
            </div>
            <div class="space-y-2 text-sm">
              <div class="flex justify-between text-gray-600">
                <span>Subtotal ({{ booking.passenger_count }} kursi)</span>
                <span class="font-semibold text-gray-900">
                  {{ formatRupiah(booking.subtotal) }}
                </span>
              </div>
              <div class="flex justify-between text-gray-600">
                <span>Biaya layanan</span>
                <span class="font-semibold text-gray-900">
                  {{ booking.service_fee_formatted }}
                </span>
              </div>
              <div v-if="booking.discount > 0"
                class="flex justify-between text-green-700">
                <span>Diskon Promo</span>
                <span class="font-semibold">-{{ formatRupiah(booking.discount) }}</span>
              </div>
              <div class="pt-2 border-t border-dashed border-gray-200 flex justify-between">
                <span class="font-bold text-gray-900">Total</span>
                <span class="font-display text-xl font-bold text-primary-600">
                  {{ booking.total_formatted }}
                </span>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

  </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import axios from 'axios'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
  booking:          { type: Object, required: true },
  schedule:         { type: Object, required: true },
  boardingPoint:    { type: Object, required: true },
  dropPoint:        { type: Object, required: true },
  passengers:       { type: Array,  default: () => [] },
  latestPayment:    { type: Object, default: null },
  activeGateway:    { type: String, default: 'midtrans' },
  midtransClientKey:{ type: String, default: '' },
  poName:           { type: String, default: 'SRD Bus' },
  poWhatsapp:       { type: String, default: '' },
})

// ─── State ────────────────────────────────────────────────

const isProcessing  = ref(false)
const snapReady     = ref(false)
const selectedMethod = ref(null)
const errorMessage  = ref('')

// ─── Countdown ────────────────────────────────────────────

const expiresAt = new Date(props.booking.expires_at)
const countdown = ref(Math.max(0, Math.floor((expiresAt - Date.now()) / 1000)))

const countdownLabel = computed(() => {
  const m = Math.floor(countdown.value / 60)
  const s = countdown.value % 60
  return `${m}:${String(s).padStart(2, '0')}`
})

const expiryTimeLabel = computed(() => {
  return expiresAt.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB'
})

let timer = null
onMounted(() => {
  timer = setInterval(() => {
    if (countdown.value > 0) {
      countdown.value--
    } else {
      clearInterval(timer)
      router.reload()
    }
  }, 1000)

  // Load Midtrans Snap.js if needed
  if (props.activeGateway === 'midtrans') {
    loadMidtransSnap()
  }
})
onUnmounted(() => clearInterval(timer))

// ─── Payment methods ──────────────────────────────────────

const paymentMethods = [
  { id: 'bank_transfer', label: 'Transfer Bank',  icon: '🏦' },
  { id: 'gopay',         label: 'GoPay',          icon: '💚' },
  { id: 'shopeepay',     label: 'ShopeePay',      icon: '🧡' },
  { id: 'qris',          label: 'QRIS',           icon: '📱' },
  { id: 'ovo',           label: 'OVO',            icon: '💜' },
  { id: 'indomaret',     label: 'Indomaret',      icon: '🏪' },
]

// ─── Steps ────────────────────────────────────────────────

const steps = [
  { num: '1', label: 'Pilih Jadwal',      done: true,  active: false },
  { num: '2', label: 'Pilih Kursi',       done: true,  active: false },
  { num: '3', label: 'Data Penumpang',    done: true,  active: false },
  { num: '4', label: 'Pembayaran',        done: false, active: true  },
]

// ─── Midtrans Snap ────────────────────────────────────────

const loadMidtransSnap = () => {
  if (window.snap) { snapReady.value = true; return }

  const script   = document.createElement('script')
  const isProd   = props.midtransClientKey?.startsWith('Mid-client-')
  script.src     = isProd
    ? 'https://app.midtrans.com/snap/snap.js'
    : 'https://app.sandbox.midtrans.com/snap/snap.js'
  script.setAttribute('data-client-key', props.midtransClientKey)
  script.onload  = () => { snapReady.value = true }
  document.head.appendChild(script)
}

const initMidtransPayment = async () => {
  if (isProcessing.value) return
  isProcessing.value = true
  errorMessage.value = ''

  try {
    const { data } = await axios.post(`/pembayaran/${props.booking.code}/proses`)

    if (!data.success) {
      errorMessage.value = data.message
      return
    }

    if (data.snap_token) {
      window.snap.pay(data.snap_token, {
        onSuccess: () => router.visit(`/pembayaran/sukses/${props.booking.code}`),
        onPending: () => router.reload(),
        onError:   (result) => { errorMessage.value = 'Pembayaran gagal: ' + (result?.status_message ?? 'Coba lagi') },
        onClose:   () => { isProcessing.value = false },
      })
    }
  } catch (err) {
    errorMessage.value = err.response?.data?.message ?? 'Terjadi kesalahan. Coba lagi.'
  } finally {
    isProcessing.value = false
  }
}

// ─── Xendit / DOKU: redirect ──────────────────────────────

const initiateRedirectPayment = async () => {
  if (isProcessing.value) return
  isProcessing.value = true
  errorMessage.value = ''

  try {
    const { data } = await axios.post(`/pembayaran/${props.booking.code}/proses`)

    if (!data.success) {
      errorMessage.value = data.message
      return
    }

    if (data.redirect_url) {
      window.location.href = data.redirect_url
    }
  } catch (err) {
    errorMessage.value = err.response?.data?.message ?? 'Gagal menghubungi gateway pembayaran.'
    isProcessing.value = false
  }
}

const formatRupiah = (n) => 'Rp ' + Number(n).toLocaleString('id-ID')
</script>

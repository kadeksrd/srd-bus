<template>
  <AppLayout>
    <Head>
      <title>Pilih Kursi — {{ schedule.origin_city }} → {{ schedule.destination_city }} | SRD Bus</title>
    </Head>

    <!-- ─── Step indicator ─────────────────────────────────── -->
    <div class="bg-white border-b border-gray-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <div class="flex items-center gap-2 text-xs">
          <span class="flex items-center gap-1.5 text-gray-400">
            <span class="w-5 h-5 rounded-full bg-green-500 text-white flex items-center justify-center font-bold text-2xs">✓</span>
            Pilih Jadwal
          </span>
          <div class="flex-1 h-px bg-gray-200 max-w-[40px]"></div>
          <span class="flex items-center gap-1.5 text-primary-600 font-semibold">
            <span class="w-5 h-5 rounded-full bg-primary-600 text-white flex items-center justify-center font-bold text-2xs">2</span>
            Pilih Kursi
          </span>
          <div class="flex-1 h-px bg-gray-200 max-w-[40px]"></div>
          <span class="flex items-center gap-1.5 text-gray-400">
            <span class="w-5 h-5 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center font-bold text-2xs">3</span>
            Data Penumpang
          </span>
          <div class="flex-1 h-px bg-gray-200 max-w-[40px]"></div>
          <span class="flex items-center gap-1.5 text-gray-400">
            <span class="w-5 h-5 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center font-bold text-2xs">4</span>
            Pembayaran
          </span>
        </div>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
      <div class="grid grid-cols-1 lg:grid-cols-[1fr_360px] gap-8 items-start">

        <!-- ══ LEFT: Seat Map ═════════════════════════════════ -->
        <div>

          <!-- Header -->
          <div class="mb-5">
            <h1 class="font-display text-2xl font-bold text-navy-900">
              Pilih Kursi
            </h1>
            <p class="text-gray-500 text-sm mt-1">
              {{ schedule.origin_city }} → {{ schedule.destination_city }} ·
              {{ travelDateLabel }} ·
              <span class="font-semibold">{{ schedule.departure_time }}</span>
              <span v-if="schedule.arrival_day_offset > 0" class="text-amber-500"> (+{{ schedule.arrival_day_offset }})</span>
            </p>
          </div>

          <!-- Legend -->
          <div class="bg-white rounded-2xl border border-gray-100 shadow-card p-4 mb-4">
            <div class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">
              Keterangan
            </div>
            <SeatLegend :bus-class="schedule.bus_class" />
          </div>

          <!-- Floor switcher (double decker only) -->
          <div v-if="isDoubleDeck" class="flex items-center justify-between mb-4">
            <div>
              <div class="text-sm font-bold text-gray-700 mb-1">Pilih Lantai</div>
              <div class="text-xs text-gray-400">
                Lantai 1: {{ floor1Label }} · Lantai 2: Kursi Executive
              </div>
            </div>
            <FloorSwitcher
              v-model="activeFloor"
              :floors="floors.map(Number)"
            />
          </div>

          <!-- Floor label (non-double-decker) -->
          <div v-else class="flex items-center gap-2 mb-4">
            <div class="px-3 py-1.5 bg-navy-50 rounded-xl">
              <span class="text-xs font-bold text-navy-700">
                {{ busClassLabel }} · {{ availableCount }} kursi tersedia
              </span>
            </div>
            <div v-if="schedule.is_double_deck === false && busClassNote"
              class="text-xs text-gray-400">
              {{ busClassNote }}
            </div>
          </div>

          <!-- Seat Layout -->
          <div class="flex justify-center">
            <Transition name="floor-switch" mode="out-in">
              <SeatLayout
                :key="activeFloor"
                :seats-on-floor="seatsOnActiveFloor"
                :bus-class="schedule.bus_class"
                :floor="activeFloor"
                @toggle="toggleSeat"
              />
            </Transition>
          </div>

        </div>

        <!-- ══ RIGHT: Selection Summary ══════════════════════ -->
        <div class="space-y-4 lg:sticky lg:top-6">

          <!-- Journey summary -->
          <div class="bg-white rounded-2xl border border-gray-100 shadow-card p-5">
            <div class="flex items-center gap-3 mb-4 pb-3 border-b border-gray-100">
              <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M8 6v6m8-6v6M3 10h18M5 18h14a2 2 0 002-2V8a4 4 0 00-4-4H7a4 4 0 00-4 4v8a2 2 0 002 2z"/>
                </svg>
              </div>
              <div>
                <div class="font-bold text-sm text-gray-900">{{ schedule.bus_name }}</div>
                <div class="text-xs text-gray-400">{{ schedule.bus_class_label }}</div>
              </div>
            </div>
            <div class="space-y-2 text-sm">
              <div class="flex justify-between">
                <span class="text-gray-500">Rute</span>
                <span class="font-semibold">{{ schedule.origin_city }} → {{ schedule.destination_city }}</span>
              </div>
              <div class="flex justify-between">
                <span class="text-gray-500">Tanggal</span>
                <span class="font-semibold">{{ travelDateLabel }}</span>
              </div>
              <div class="flex justify-between">
                <span class="text-gray-500">Berangkat</span>
                <span class="font-display font-bold text-navy-900">{{ schedule.departure_time }}</span>
              </div>
            </div>
          </div>

          <!-- Selected seats -->
          <div class="bg-white rounded-2xl border border-gray-100 shadow-card p-5">
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-bold text-gray-900 text-sm">
                Kursi Dipilih
              </h3>
              <span class="text-xs font-semibold"
                :class="selectedCount < passengers ? 'text-amber-500' : 'text-green-600'">
                {{ selectedCount }} / {{ passengers }} kursi
              </span>
            </div>

            <!-- Progress bar -->
            <div class="h-1.5 bg-gray-100 rounded-full mb-4 overflow-hidden">
              <div
                class="h-full rounded-full transition-all duration-300"
                :class="selectedCount === passengers ? 'bg-green-500' : 'bg-primary-500'"
                :style="{ width: `${(selectedCount / passengers) * 100}%` }"
              ></div>
            </div>

            <!-- Empty state -->
            <div v-if="selectedSeats.length === 0"
              class="text-center py-6 text-gray-400">
              <div class="text-3xl mb-2">💺</div>
              <p class="text-sm">Belum ada kursi dipilih</p>
              <p class="text-xs mt-1">Pilih {{ passengers }} kursi dari denah</p>
            </div>

            <!-- Selected seat list -->
            <div v-else class="space-y-2">
              <div
                v-for="(seat, idx) in selectedSeats"
                :key="seat.seat_number"
                class="flex items-center justify-between bg-primary-50
                       border border-primary-100 rounded-xl px-3 py-2.5
                       animate-fade-in"
              >
                <div class="flex items-center gap-2.5">
                  <div class="w-7 h-7 rounded-lg bg-primary-600 flex items-center
                              justify-center text-white text-xs font-bold">
                    {{ idx + 1 }}
                  </div>
                  <div>
                    <div class="text-sm font-bold text-gray-900">
                      Kursi {{ seat.seat_number }}
                    </div>
                    <div class="text-xs text-gray-500">
                      {{ seat.type === 'bed'
                        ? (seat.position === 'upper' ? 'Kasur Atas' : 'Kasur Bawah')
                        : (seat.is_ladies ? 'Khusus Perempuan' : 'Kursi Reguler')
                      }}
                    </div>
                  </div>
                </div>
                <div class="flex items-center gap-2">
                  <span class="text-sm font-bold text-primary-600">{{ seat.price_formatted }}</span>
                  <button
                    @click="toggleSeat(seat)"
                    class="w-6 h-6 rounded-full bg-gray-200 hover:bg-red-100
                           flex items-center justify-center text-gray-400
                           hover:text-red-500 transition-colors"
                  >
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                  </button>
                </div>
              </div>
            </div>

            <!-- Validation message -->
            <div v-if="selectedCount > 0 && selectedCount < passengers"
              class="mt-3 flex items-center gap-2 text-xs text-amber-600
                     bg-amber-50 border border-amber-200 rounded-xl px-3 py-2">
              <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
              </svg>
              Pilih {{ passengers - selectedCount }} kursi lagi
            </div>
          </div>

          <!-- Price breakdown -->
          <div v-if="selectedSeats.length" class="bg-white rounded-2xl border border-gray-100 shadow-card p-5">
            <h3 class="font-bold text-gray-900 text-sm mb-3">Ringkasan Harga</h3>
            <div class="space-y-2 text-sm">
              <div
                v-for="seat in selectedSeats"
                :key="seat.seat_number"
                class="flex justify-between text-gray-600"
              >
                <span>Kursi {{ seat.seat_number }}</span>
                <span class="font-medium">{{ seat.price_formatted }}</span>
              </div>
              <div class="flex justify-between text-gray-600 pt-1">
                <span>Biaya layanan</span>
                <span class="font-medium">{{ serviceFeeFormatted }}</span>
              </div>
              <div class="pt-2 border-t border-dashed border-gray-200 flex justify-between">
                <span class="font-bold text-gray-900">Total</span>
                <span class="font-display font-bold text-xl text-primary-600">
                  {{ totalPriceFormatted }}
                </span>
              </div>
            </div>
          </div>

          <!-- CTA -->
          <button
            @click="proceedToCheckout"
            :disabled="!canProceed || isHolding"
            class="w-full btn-primary py-4 rounded-xl text-base font-bold
                   disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <span v-if="isHolding" class="flex items-center justify-center gap-2">
              <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
              </svg>
              Menyimpan kursi...
            </span>
            <span v-else-if="!canProceed">
              Pilih {{ passengers }} kursi terlebih dahulu
            </span>
            <span v-else class="flex items-center justify-center gap-2">
              Lanjut ke Data Penumpang
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
              </svg>
            </span>
          </button>

          <!-- Hold note -->
          <p class="text-center text-xs text-gray-400 flex items-center justify-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 6v6l4 2"/>
            </svg>
            Kursi akan di-hold selama 10 menit setelah dilanjutkan
          </p>

        </div>
      </div>
    </div>

  </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import axios from 'axios'
import AppLayout from '@/Layouts/AppLayout.vue'
import SeatLayout from '@/Components/Seat/SeatLayout.vue'
import SeatLegend from '@/Components/Seat/SeatLegend.vue'
import FloorSwitcher from '@/Components/Seat/FloorSwitcher.vue'

const props = defineProps({
  schedule:             { type: Object, required: true },
  seats:                { type: Object, required: true }, // { floor: { row: [seat...] } }
  floors:               { type: Array,  default: () => [1] },
  travelDate:           { type: String, required: true },
  travelDateLabel:      { type: String, required: true },
  passengers:           { type: Number, default: 1 },
  serviceFee:           { type: Number, default: 5000 },
  serviceFeeFormatted:  { type: String, default: 'Rp 5.000' },
})

// ─── State ────────────────────────────────────────────────

// Local reactive seats (merged with backend data)
const localSeats = ref(JSON.parse(JSON.stringify(props.seats))) // deep clone
const activeFloor = ref(props.floors[0] ? Number(props.floors[0]) : 1)
const isHolding   = ref(false)

// ─── Computed ─────────────────────────────────────────────

const isDoubleDeck = computed(() => props.schedule.is_double_deck || props.floors.length > 1)

const seatsOnActiveFloor = computed(() => localSeats.value[activeFloor.value] ?? {})

const allSeats = computed(() => {
  const result = []
  for (const floor of Object.values(localSeats.value)) {
    for (const row of Object.values(floor)) {
      result.push(...row)
    }
  }
  return result
})

const selectedSeats = computed(() =>
  allSeats.value.filter(s => s.status === 'selected')
)

const selectedCount = computed(() => selectedSeats.value.length)

const canProceed = computed(() => selectedCount.value === props.passengers)

const availableCount = computed(() =>
  (localSeats.value[activeFloor.value] ? Object.values(localSeats.value[activeFloor.value]).flat() : [])
    .filter(s => s.status === 'available').length
)

const totalSeatPrice = computed(() =>
  selectedSeats.value.reduce((sum, s) => sum + s.price, 0)
)

const totalPriceFormatted = computed(() => {
  const total = totalSeatPrice.value + props.serviceFee
  return 'Rp ' + total.toLocaleString('id-ID')
})

const busClassLabel = computed(() => props.schedule.bus_class_label)

const busClassNote = computed(() => {
  const notes = {
    sleeper:     '1-1 layout · Kasur atas & bawah',
    executive:   '2-2 layout · Reclining seat',
    suite_combi: 'Depan sleeper · Belakang executive',
    family:      'Kiri sleeper · Kanan 2 kursi',
    business:    '2-2 layout · AC',
    economy:     '2-3 layout · Non-AC',
  }
  return notes[props.schedule.bus_class] ?? ''
})

const floor1Label = computed(() => {
  if (!isDoubleDeck.value) return ''
  const f1 = localSeats.value[1]
  if (!f1) return ''
  const hasBeds = Object.values(f1).flat().some(s => s.type === 'bed')
  return hasBeds ? 'Sleeper + Executive' : 'Executive'
})

// ─── Actions ──────────────────────────────────────────────

const toggleSeat = (seat) => {
  // Find and mutate in localSeats
  const floor = seat.floor
  const row   = seat.row

  if (!localSeats.value[floor]?.[row]) return

  const idx = localSeats.value[floor][row].findIndex(
    s => s.seat_number === seat.seat_number
  )
  if (idx === -1) return

  const current = localSeats.value[floor][row][idx]

  if (current.status === 'selected') {
    // Deselect
    localSeats.value[floor][row][idx] = { ...current, status: 'available' }
    return
  }

  if (current.status !== 'available') return

  // Check limit
  if (selectedCount.value >= props.passengers) {
    // Shake the counter — visual feedback only
    return
  }

  localSeats.value[floor][row][idx] = { ...current, status: 'selected' }
}

const proceedToCheckout = async () => {
  if (!canProceed.value || isHolding.value) return

  isHolding.value = true

  try {
    const seatNumbers = selectedSeats.value.map(s => s.seat_number)

    await axios.post(`/jadwal/${props.schedule.slug}/kursi`, {
      seat_numbers: seatNumbers,
      travel_date:  props.travelDate,
      passengers:   props.passengers,
    })

    router.get(`/checkout/baru`, {
      schedule:    props.schedule.slug,
      tanggal:     props.travelDate,
      penumpang:   props.passengers,
      kursi:       seatNumbers.join(','),
    })
  } catch (err) {
    isHolding.value = false
    const msg = err.response?.data?.message ?? 'Kursi sudah tidak tersedia, silakan pilih ulang.'
    alert(msg)
    // Refresh seat status
    router.reload({ only: ['seats'] })
  }
}
</script>

<style scoped>
.floor-switch-enter-active, .floor-switch-leave-active { transition: all 0.25s ease; }
.floor-switch-enter-from { opacity: 0; transform: translateX(20px); }
.floor-switch-leave-to   { opacity: 0; transform: translateX(-20px); }
</style>

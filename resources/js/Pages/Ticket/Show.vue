<template>
  <AppLayout>
    <Head>
      <title>{{ meta.title }}</title>
      <meta name="description" :content="meta.description" />
    </Head>

    <!-- ─── Breadcrumb ─────────────────────────────────────── -->
    <div class="bg-white border-b border-gray-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <nav class="flex items-center gap-2 text-xs text-gray-500">
          <Link href="/" class="hover:text-gray-700">Beranda</Link>
          <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
          <Link
            :href="`/cari?asal=${originSlug}&tujuan=${destinationSlug}&tanggal=${travelDate}&penumpang=${passengers}`"
            class="hover:text-gray-700"
          >
            {{ schedule.origin_city }} → {{ schedule.destination_city }}
          </Link>
          <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
          <span class="text-gray-900 font-medium">Detail Tiket</span>
        </nav>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="grid grid-cols-1 lg:grid-cols-[1fr_340px] gap-8 items-start">

        <!-- ══ LEFT: Main Detail ══════════════════════════════ -->
        <div class="space-y-6">

          <!-- ── Hero Card: Bus + Time ───────────────────────── -->
          <div class="bg-white rounded-3xl border border-gray-100 shadow-card overflow-hidden">

            <!-- Top gradient strip -->
            <div class="h-2 bg-hero-gradient"></div>

            <div class="p-6">
              <!-- PO + Bus name + Class -->
              <div class="flex items-start justify-between gap-4 mb-6">
                <div class="flex items-center gap-4">
                  <div class="w-14 h-14 rounded-2xl bg-primary-50 border border-primary-100
                              flex items-center justify-center flex-shrink-0">
                    <svg class="w-8 h-8 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                      <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8 6v6m8-6v6M3 10h18M5 18h14a2 2 0 002-2V8a4 4 0 00-4-4H7a4 4 0 00-4 4v8a2 2 0 002 2z"/>
                    </svg>
                  </div>
                  <div>
                    <div class="font-display font-bold text-xl text-navy-900">
                      {{ poName }}
                    </div>
                    <div class="text-sm text-gray-500 mt-0.5">
                      {{ schedule.bus_name }}
                      <span v-if="schedule.bus_brand" class="text-gray-300 mx-1">·</span>
                      <span v-if="schedule.bus_brand" class="text-gray-400">
                        {{ schedule.bus_brand }} {{ schedule.bus_model }}
                      </span>
                    </div>
                  </div>
                </div>
                <BusClassBadge :bus-class="schedule.bus_class" />
              </div>

              <!-- Time display -->
              <div class="flex items-center gap-4 py-5 px-4 bg-gray-50 rounded-2xl">

                <!-- Departure -->
                <div class="text-center flex-shrink-0 min-w-[80px]">
                  <div class="font-display text-4xl font-bold text-gray-900 leading-none">
                    {{ schedule.departure_time }}
                  </div>
                  <div class="text-sm font-semibold text-primary-600 mt-2">
                    {{ schedule.origin_city }}
                  </div>
                  <div class="text-xs text-gray-400 mt-0.5">
                    {{ firstBoardingShort }}
                  </div>
                </div>

                <!-- Route line -->
                <div class="flex-1 flex flex-col items-center gap-2">
                  <div class="text-xs font-semibold text-gray-500 bg-white
                              border border-gray-200 rounded-full px-3 py-1">
                    {{ schedule.duration_label }}
                  </div>
                  <div class="w-full flex items-center">
                    <div class="w-3 h-3 rounded-full border-2 border-primary-400 bg-white flex-shrink-0"></div>
                    <div class="flex-1 h-0.5 bg-gradient-to-r from-primary-300 to-primary-600
                                relative overflow-visible">
                      <div class="absolute inset-0 flex items-center justify-center">
                        <svg class="w-7 h-7 text-primary-500 -mt-3" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M20 8h-3V4H3c-1.1 0-2 .9-2 2v11h2c0 1.66 1.34 3 3 3s3-1.34 3-3h6c0 1.66 1.34 3 3 3s3-1.34 3-3h2v-5l-3-4zm-.5 1.5l1.96 2.5H17V9.5h2.5zM6 18c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm2.22-3c-.55-.61-1.33-1-2.22-1s-1.67.39-2.22 1H3V6h12v9H8.22zm9.78 3c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1z"/>
                        </svg>
                      </div>
                    </div>
                    <div class="w-3 h-3 rounded-full bg-primary-600 flex-shrink-0"></div>
                  </div>
                  <div class="text-xs text-gray-400">{{ travelDateLabel }}</div>
                </div>

                <!-- Arrival -->
                <div class="text-center flex-shrink-0 min-w-[80px]">
                  <div class="font-display text-4xl font-bold text-gray-900 leading-none">
                    {{ schedule.arrival_time }}
                    <sup v-if="schedule.arrival_day_offset > 0"
                      class="text-base font-bold text-amber-500 ml-0.5">
                      +{{ schedule.arrival_day_offset }}
                    </sup>
                  </div>
                  <div class="text-sm font-semibold text-navy-700 mt-2">
                    {{ schedule.destination_city }}
                  </div>
                  <div class="text-xs text-gray-400 mt-0.5">
                    {{ firstDropShort }}
                  </div>
                </div>
              </div>

              <!-- Travel date + plate + availability -->
              <div class="flex flex-wrap gap-3 mt-4">
                <div class="flex items-center gap-2 bg-gray-50 rounded-xl px-3 py-2 text-xs">
                  <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                  </svg>
                  <span class="font-semibold text-gray-700">{{ travelDateLabel }}</span>
                </div>
                <div class="flex items-center gap-2 bg-gray-50 rounded-xl px-3 py-2 text-xs">
                  <span class="text-gray-400">Nomor Polisi:</span>
                  <span class="font-bold text-gray-900 tracking-wider">{{ schedule.bus_number_plate }}</span>
                </div>
                <div
                  class="flex items-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold"
                  :class="availableSeats <= 5
                    ? 'bg-amber-50 text-amber-700'
                    : 'bg-green-50 text-green-700'"
                >
                  <span class="w-2 h-2 rounded-full"
                    :class="availableSeats <= 5 ? 'bg-amber-400' : 'bg-green-400'">
                  </span>
                  {{ availableSeats }} kursi tersedia
                </div>
              </div>
            </div>
          </div>

          <!-- ── Fasilitas ────────────────────────────────────── -->
          <div class="bg-white rounded-3xl border border-gray-100 shadow-card p-6">
            <h2 class="font-display font-bold text-lg text-navy-900 mb-4 flex items-center gap-2">
              <span class="w-7 h-7 bg-primary-50 rounded-lg flex items-center justify-center text-sm">✨</span>
              Fasilitas Armada
            </h2>
            <FacilityGrid :facilities="facilities" />
          </div>

          <!-- ── Tabs: Boarding / Drop Points ───────────────── -->
          <div class="bg-white rounded-3xl border border-gray-100 shadow-card overflow-hidden">

            <!-- Tab header -->
            <div class="flex border-b border-gray-100">
              <button
                v-for="tab in pointTabs"
                :key="tab.value"
                @click="activePointTab = tab.value"
                class="flex-1 flex items-center justify-center gap-2 py-4 text-sm font-semibold
                       border-b-2 transition-all duration-200"
                :class="activePointTab === tab.value
                  ? 'border-primary-500 text-primary-600 bg-primary-50/50'
                  : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50'"
              >
                <span>{{ tab.icon }}</span>
                {{ tab.label }}
                <span class="text-xs font-bold px-2 py-0.5 rounded-full"
                  :class="activePointTab === tab.value
                    ? 'bg-primary-100 text-primary-700'
                    : 'bg-gray-100 text-gray-500'">
                  {{ tab.value === 'boarding' ? boardingPoints.length : dropPoints.length }}
                </span>
              </button>
            </div>

            <!-- Tab content -->
            <div class="p-6">
              <Transition name="tab-fade" mode="out-in">

                <!-- Boarding Points -->
                <div v-if="activePointTab === 'boarding'" key="boarding">
                  <p class="text-xs text-gray-500 mb-4 flex items-start gap-2">
                    <svg class="w-4 h-4 text-primary-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Pilih titik naik yang paling dekat atau mudah dijangkau dari lokasi Anda.
                    Jam jemput adalah estimasi — harap tiba 15 menit lebih awal.
                  </p>
                  <div class="space-y-3">
                    <BoardingPointCard
                      v-for="point in boardingPoints"
                      :key="point.id"
                      :point="point"
                      :selected="selectedBoardingId === point.id"
                      @select="selectedBoardingId = point.id"
                    />
                  </div>
                </div>

                <!-- Drop Points -->
                <div v-else key="drop">
                  <p class="text-xs text-gray-500 mb-4 flex items-start gap-2">
                    <svg class="w-4 h-4 text-navy-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Jam tiba adalah estimasi dan dapat berubah tergantung kondisi jalan.
                  </p>
                  <div class="space-y-3">
                    <BoardingPointCard
                      v-for="point in dropPoints"
                      :key="point.id"
                      :point="{ ...point, type_label: 'Titik Turun', pickup_time: null }"
                      :selected="selectedDropId === point.id"
                      :selectable="false"
                      :always-expanded="false"
                      @select="() => {}"
                    />
                  </div>
                </div>

              </Transition>
            </div>
          </div>

          <!-- ── Catatan Jadwal ──────────────────────────────── -->
          <div v-if="schedule.notes"
            class="bg-amber-50 border border-amber-200 rounded-2xl p-5 flex gap-3">
            <span class="text-xl flex-shrink-0">📢</span>
            <div>
              <h4 class="font-semibold text-amber-800 text-sm mb-1">Catatan Jadwal</h4>
              <p class="text-sm text-amber-700 leading-relaxed">{{ schedule.notes }}</p>
            </div>
          </div>

          <!-- ── CS Assistance ───────────────────────────────── -->
          <div class="bg-navy-900 rounded-3xl p-6 flex items-center justify-between gap-4">
            <div class="text-white">
              <h4 class="font-bold text-sm mb-1">Ada pertanyaan?</h4>
              <p class="text-white/60 text-xs">CS kami siap membantu 07:00 – 22:00 WIB</p>
            </div>
            <a
              :href="`https://wa.me/${poWhatsapp}?text=Halo, saya ingin bertanya tentang jadwal ${schedule.origin_city} - ${schedule.destination_city} tanggal ${travelDateLabel}`"
              target="_blank"
              class="flex-shrink-0 flex items-center gap-2 bg-green-500 hover:bg-green-600
                     text-white text-sm font-bold px-5 py-3 rounded-xl transition-colors"
            >
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
              </svg>
              WhatsApp CS
            </a>
          </div>

        </div>

        <!-- ══ RIGHT: Sticky Summary ══════════════════════════ -->
        <div class="space-y-4 lg:sticky lg:top-24">

          <!-- Travel summary -->
          <div class="bg-white rounded-2xl border border-gray-100 shadow-card p-5">
            <div class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4">
              Ringkasan Perjalanan
            </div>
            <div class="space-y-3 text-sm">
              <div class="flex items-center justify-between">
                <span class="text-gray-500">Rute</span>
                <span class="font-semibold text-right">
                  {{ schedule.origin_city }} → {{ schedule.destination_city }}
                </span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-gray-500">Tanggal</span>
                <span class="font-semibold">{{ travelDateLabel }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-gray-500">Berangkat</span>
                <span class="font-display font-bold text-gray-900">{{ schedule.departure_time }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-gray-500">Tiba (est.)</span>
                <span class="font-display font-bold text-gray-900">
                  {{ schedule.arrival_time }}
                  <span v-if="schedule.arrival_day_offset > 0" class="text-xs text-amber-500">
                    +{{ schedule.arrival_day_offset }}
                  </span>
                </span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-gray-500">Penumpang</span>
                <span class="font-semibold">{{ passengers }} orang</span>
              </div>
            </div>
          </div>

          <!-- Price summary + CTA -->
          <div class="bg-white rounded-2xl border border-gray-100 shadow-card overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
              <h3 class="font-bold text-gray-900 text-sm">Ringkasan Harga</h3>
            </div>
            <div class="px-5 py-4 space-y-3">
              <div class="flex justify-between items-center text-sm">
                <span class="text-gray-600">Harga tiket × {{ passengers }}</span>
                <span class="font-semibold">
                  {{ formatRupiah(priceInfo.base_price * passengers) }}
                </span>
              </div>
              <div class="flex justify-between items-center text-sm">
                <span class="text-gray-600">Biaya layanan</span>
                <span class="font-semibold">{{ priceInfo.service_fee_formatted }}</span>
              </div>
              <div class="border-t border-dashed border-gray-200 pt-3 flex justify-between items-center">
                <span class="font-bold text-gray-900">Total</span>
                <span class="font-display text-xl font-bold text-primary-600">
                  {{ formatRupiah(priceInfo.total + priceInfo.service_fee) }}
                </span>
              </div>
            </div>
            <div class="px-5 pb-5">
              <button
                @click="proceedToSeat"
                :disabled="availableSeats === 0"
                class="w-full btn-primary py-4 rounded-xl text-base
                       disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <span v-if="availableSeats > 0" class="flex items-center justify-center gap-2">
                  <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                  </svg>
                  Pilih Kursi
                </span>
                <span v-else>Kursi Penuh</span>
              </button>
              <p class="text-center text-xs text-gray-400 mt-3 flex items-center justify-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                Pembayaran 100% aman & terenkripsi
              </p>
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
import BusClassBadge from '@/Components/Bus/BusClassBadge.vue'
import FacilityGrid from '@/Components/Bus/FacilityGrid.vue'
import BoardingPointCard from '@/Components/Bus/BoardingPointCard.vue'

const props = defineProps({
  schedule:        { type: Object, required: true },
  travelDate:      { type: String, required: true },
  travelDateLabel: { type: String, required: true },
  passengers:      { type: Number, default: 1     },
  availableSeats:  { type: Number, default: 0     },
  facilities:      { type: Array,  default: () => [] },
  boardingPoints:  { type: Array,  default: () => [] },
  dropPoints:      { type: Array,  default: () => [] },
  priceInfo:       { type: Object, required: true },
  poName:          { type: String, default: 'SRD Bus' },
  poWhatsapp:      { type: String, default: '' },
  meta:            { type: Object, default: () => ({}) },
})

const activePointTab    = ref('boarding')
const selectedBoardingId = ref(props.boardingPoints[0]?.id ?? null)
const selectedDropId    = ref(props.dropPoints[0]?.id ?? null)

const pointTabs = [
  { value: 'boarding', label: 'Titik Naik',  icon: '📍' },
  { value: 'drop',     label: 'Titik Turun', icon: '🏁' },
]

const firstBoardingShort = computed(() =>
  props.boardingPoints[0]?.short_name ?? 'Keberangkatan'
)
const firstDropShort = computed(() =>
  props.dropPoints[0]?.short_name ?? 'Tujuan'
)

const originSlug = computed(() =>
  props.schedule.origin_city?.toLowerCase().replace(/\s+/g, '-') ?? ''
)
const destinationSlug = computed(() =>
  props.schedule.destination_city?.toLowerCase().replace(/\s+/g, '-') ?? ''
)

const formatRupiah = (amount) =>
  'Rp ' + Number(amount).toLocaleString('id-ID')

const proceedToSeat = () => {
  router.get(`/jadwal/${props.schedule.slug}/kursi`, {
    tanggal:   props.travelDate,
    penumpang: props.passengers,
  })
}
</script>

<style scoped>
.tab-fade-enter-active, .tab-fade-leave-active { transition: all 0.2s ease; }
.tab-fade-enter-from, .tab-fade-leave-to { opacity: 0; transform: translateX(8px); }
</style>

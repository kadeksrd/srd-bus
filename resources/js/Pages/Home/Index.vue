<template>
  <AppLayout>
    <Head>
      <title>{{ meta.title }}</title>
      <meta name="description" :content="meta.description" />
      <meta property="og:title" :content="meta.title" />
      <meta property="og:description" :content="meta.description" />
      <meta property="og:image" :content="meta.og_image" />
    </Head>

    <!-- ═══════════════════════════════════════════════
         HERO SECTION
    ══════════════════════════════════════════════════ -->
    <section class="relative min-h-[88vh] flex items-center overflow-hidden">

      <!-- Background: deep diagonal gradient + pattern -->
      <div class="absolute inset-0 bg-hero-gradient"></div>

      <!-- Decorative circles -->
      <div class="absolute top-0 right-0 w-[600px] h-[600px] rounded-full
                  bg-white/5 -translate-y-1/4 translate-x-1/4 blur-3xl"></div>
      <div class="absolute bottom-0 left-0 w-[400px] h-[400px] rounded-full
                  bg-primary-900/30 translate-y-1/3 -translate-x-1/4 blur-3xl"></div>

      <!-- Animated bus route lines (decorative) -->
      <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <svg class="absolute w-full h-full opacity-5" viewBox="0 0 1440 800" preserveAspectRatio="none">
          <path d="M0,400 Q360,200 720,400 T1440,400" stroke="white" stroke-width="2" fill="none" stroke-dasharray="8,12"/>
          <path d="M0,500 Q360,300 720,500 T1440,500" stroke="white" stroke-width="1.5" fill="none" stroke-dasharray="6,10"/>
          <path d="M0,300 Q360,100 720,300 T1440,300" stroke="white" stroke-width="1" fill="none" stroke-dasharray="4,8"/>
        </svg>
      </div>

      <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid lg:grid-cols-[1fr_520px] gap-10 items-center">

          <!-- Left: Copy -->
          <div class="text-white animate-slide-up">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-sm
                        rounded-full px-4 py-1.5 text-sm font-medium mb-6 border border-white/20">
              <span class="w-2 h-2 rounded-full bg-accent-green animate-pulse-soft"></span>
              {{ totalSchedules }}+ jadwal SRD Bus tersedia hari ini
            </div>

            <h1 class="font-display text-5xl sm:text-6xl lg:text-7xl font-bold leading-[1.05] mb-6">
              Perjalanan<br>
              <span class="text-accent-yellow">Lebih Mudah</span><br>
              <span class="text-white/90 text-4xl sm:text-5xl lg:text-6xl">bersama SRD Bus</span>
            </h1>

            <p class="text-white/75 text-lg leading-relaxed max-w-md mb-8">
              Pesan tiket bus antar kota di Indonesia dengan mudah.
              Ratusan rute PO Bus terpercaya, harga terjangkau,
              konfirmasi instan.
            </p>

            <!-- Trust badges -->
            <div class="flex flex-wrap gap-4">
              <div v-for="badge in trustBadges" :key="badge.label"
                class="flex items-center gap-2 text-white/80 text-sm">
                <div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center text-base">✓</div>
                {{ badge.label }}
              </div>
            </div>
          </div>

          <!-- Right: Search Form -->
          <div class="animate-slide-up" style="animation-delay: 0.1s">
            <div class="mb-3 text-white/90 font-semibold text-sm uppercase tracking-wider">
              🔍 Cari Jadwal Bus
            </div>
            <SearchForm
              :cities="allCities"
              :initial-origin="initialSearch?.origin"
              :initial-destination="initialSearch?.destination"
              :initial-date="initialSearch?.date"
              :initial-passengers="initialSearch?.passengers"
            />
          </div>
        </div>
      </div>

      <!-- Wave divider -->
      <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 80" fill="none" class="w-full text-surface-light" preserveAspectRatio="none">
          <path d="M0,80 C360,0 1080,0 1440,80 L1440,80 L0,80 Z" fill="currentColor"/>
        </svg>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         RUTE POPULER
    ══════════════════════════════════════════════════ -->
    <section id="rute-populer" class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-end justify-between mb-8">
        <div>
          <h2 class="section-title">Rute Populer</h2>
          <p class="section-subtitle">Rute bus yang paling banyak dipesan penumpang</p>
        </div>
        <Link href="/cari" class="text-sm font-semibold text-primary-600 hover:text-primary-700
                                  flex items-center gap-1 transition-colors">
          Lihat Semua
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
          </svg>
        </Link>
      </div>

      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
        <Link
          v-for="(route, idx) in popularRoutes"
          :key="route.id"
          :href="`/bus/${route.origin_slug}-ke-${route.dest_slug}`"
          class="group card-hover p-4 flex items-center gap-3 animate-fade-in"
          :style="`animation-delay: ${idx * 0.04}s`"
        >
          <div class="w-9 h-9 rounded-xl bg-primary-50 flex items-center justify-center
                      flex-shrink-0 group-hover:bg-primary-100 transition-colors">
            <svg class="w-4 h-4 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 6v6m8-6v6M3 10h18M5 18h14a2 2 0 002-2V8a4 4 0 00-4-4H7a4 4 0 00-4 4v8a2 2 0 002 2z"/>
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <div class="text-xs font-bold text-gray-900 truncate">{{ route.origin }}</div>
            <div class="flex items-center gap-1 my-0.5">
              <div class="flex-1 h-px bg-gray-200"></div>
              <svg class="w-3 h-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
              </svg>
              <div class="flex-1 h-px bg-gray-200"></div>
            </div>
            <div class="text-xs font-bold text-primary-600 truncate">{{ route.destination }}</div>
          </div>
        </Link>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         SRD BUS — BRAND & STATS STRIP
    ══════════════════════════════════════════════════ -->
    <section class="py-16 bg-navy-950">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-10">

          <!-- Left: Brand copy -->
          <div class="text-center lg:text-left max-w-lg">
            <div class="inline-flex items-center gap-2 bg-white/10 rounded-full px-4 py-1.5
                        text-xs font-semibold text-white/80 uppercase tracking-wider mb-4">
              🚌 Tentang Kami
            </div>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-white mb-3">
              {{ poInfo.name }}
            </h2>
            <p class="text-white/60 text-sm leading-relaxed mb-6">
              {{ poInfo.tagline }} — Kami melayani perjalanan antar kota dengan armada modern,
              pengemudi berpengalaman, dan pelayanan yang mengutamakan kenyamanan Anda.
            </p>
            <a
              :href="`https://wa.me/${poInfo.whatsapp}`"
              target="_blank"
              class="inline-flex items-center gap-2 bg-green-500 hover:bg-green-600
                     text-white font-semibold px-6 py-3 rounded-xl transition-colors text-sm"
            >
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
              </svg>
              Hubungi CS Kami
            </a>
          </div>

          <!-- Right: Stats grid -->
          <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-2 xl:grid-cols-4 gap-4 w-full lg:w-auto">
            <div v-for="stat in brandStats" :key="stat.label"
              class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center">
              <div class="text-3xl font-display font-bold text-white mb-1">{{ stat.value }}</div>
              <div class="text-xs text-white/50 font-medium">{{ stat.label }}</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         HOW IT WORKS
    ══════════════════════════════════════════════════ -->
    <section class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-12">
        <h2 class="section-title">Cara Pesan Tiket Bus</h2>
        <p class="section-subtitle">Cukup 4 langkah mudah, tiket langsung di tangan</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div v-for="(step, idx) in howItWorks" :key="step.title"
          class="relative text-center animate-fade-in"
          :style="`animation-delay: ${idx * 0.1}s`"
        >
          <!-- Connector line -->
          <div v-if="idx < howItWorks.length - 1"
            class="hidden lg:block absolute top-8 left-[60%] right-[-40%] h-px border-t-2 border-dashed border-gray-200 z-0">
          </div>

          <div class="relative z-10">
            <div class="w-16 h-16 rounded-2xl mx-auto mb-4 flex items-center justify-center
                        font-display font-bold text-2xl shadow-card"
                :class="step.bgClass">
              {{ step.icon }}
            </div>
            <div class="inline-flex items-center justify-center w-5 h-5 rounded-full
                        bg-gray-200 text-gray-600 text-xs font-bold mb-2">
              {{ idx + 1 }}
            </div>
            <h3 class="font-semibold text-gray-900 mb-1">{{ step.title }}</h3>
            <p class="text-sm text-gray-500 leading-relaxed">{{ step.desc }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         CTA BANNER
    ══════════════════════════════════════════════════ -->
    <section class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
      <div class="rounded-3xl bg-hero-gradient p-8 sm:p-12 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
          <div class="absolute top-0 right-0 w-64 h-64 rounded-full bg-white blur-3xl"></div>
        </div>
        <div class="relative z-10 flex flex-col sm:flex-row items-center justify-between gap-6">
          <div class="text-white text-center sm:text-left">
            <h3 class="font-display text-2xl sm:text-3xl font-bold mb-2">
              Siap Berangkat? 🚌
            </h3>
            <p class="text-white/75">
              Pesan sekarang dan dapatkan kursi terbaik sebelum kehabisan.
            </p>
          </div>
          <a href="#" @click.prevent="scrollToSearch"
            class="flex-shrink-0 bg-white text-primary-600 font-bold
                   px-8 py-4 rounded-2xl hover:bg-gray-50 transition-colors
                   shadow-lg text-sm">
            Cari Tiket Sekarang →
          </a>
        </div>
      </div>
    </section>

  </AppLayout>
</template>

<script setup>
import { computed } from 'vue'
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import SearchForm from '@/Components/UI/SearchForm.vue'

const props = defineProps({
  popularCities:  { type: Array,  default: () => [] },
  popularRoutes:  { type: Array,  default: () => [] },
  allCities:      { type: Array,  default: () => [] },
  poInfo:         { type: Object, default: () => ({}) },
  stats:          { type: Object, default: () => ({}) },
  initialSearch:  { type: Object, default: null },
  meta:           { type: Object, default: () => ({}) },
})

const totalSchedules = computed(() => props.stats.total_schedules ?? 0)
const totalRoutes     = computed(() => props.stats.total_routes ?? 0)

const trustBadges = [
  { label: 'Pembayaran Aman'   },
  { label: 'Konfirmasi Instan' },
  { label: 'CS 07–22 WIB'     },
  { label: 'Kursi Terjamin'   },
]

const brandStats = computed(() => [
  { value: totalRoutes.value + '+',     label: 'Rute Tersedia'  },
  { value: totalSchedules.value + '+',  label: 'Jadwal Aktif'   },
  { value: '4.8★',                      label: 'Rating Penumpang'},
  { value: '10rb+',                     label: 'Tiket Terjual'  },
])

const howItWorks = [
  {
    icon: '🔍',
    bgClass: 'bg-primary-50',
    title: 'Cari Jadwal',
    desc: 'Masukkan kota asal, tujuan, tanggal, dan jumlah penumpang.',
  },
  {
    icon: '💺',
    bgClass: 'bg-blue-50',
    title: 'Pilih Kursi',
    desc: 'Lihat denah kursi dan pilih posisi yang kamu inginkan.',
  },
  {
    icon: '📝',
    bgClass: 'bg-yellow-50',
    title: 'Isi Data',
    desc: 'Lengkapi data penumpang dan titik naik yang diinginkan.',
  },
  {
    icon: '💳',
    bgClass: 'bg-green-50',
    title: 'Bayar & Berangkat',
    desc: 'Bayar via transfer, e-wallet, atau QRIS. Tiket langsung terkirim!',
  },
]

const scrollToSearch = () => {
  window.scrollTo({ top: 0, behavior: 'smooth' })
}
</script>

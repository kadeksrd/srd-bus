<template>
  <AppLayout>
    <Head><title>Pembayaran Berhasil — {{ booking.code }} | {{ poName }}</title></Head>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 py-12">

      <!-- Success animation -->
      <div class="text-center mb-8">
        <div class="w-24 h-24 bg-green-100 rounded-full mx-auto mb-5
                    flex items-center justify-center shadow-lg animate-scale-in">
          <svg class="w-12 h-12 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
          </svg>
        </div>
        <h1 class="font-display text-3xl font-bold text-navy-900 mb-2">
          Pembayaran Berhasil! 🎉
        </h1>
        <p class="text-gray-500 text-sm">
          Tiket kamu sudah terkonfirmasi. E-tiket dikirim ke
          <strong class="text-gray-700">{{ booking.contact_email }}</strong>
        </p>
      </div>

      <!-- Ticket card -->
      <div class="bg-white rounded-3xl border border-gray-100 shadow-card-lg overflow-hidden mb-6">

        <!-- Header gradient -->
        <div class="bg-hero-gradient px-6 py-5 text-white">
          <div class="flex items-center justify-between">
            <div>
              <div class="text-xs font-bold uppercase tracking-wider opacity-70 mb-1">
                {{ poName }} · E-Tiket
              </div>
              <div class="font-display text-2xl font-bold tracking-wider">
                {{ booking.code }}
              </div>
            </div>
            <div class="w-12 h-12 bg-white/15 rounded-2xl flex items-center justify-center">
              <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
              </svg>
            </div>
          </div>
        </div>

        <!-- Ticket tear line -->
        <div class="relative flex items-center">
          <div class="absolute -left-3 w-6 h-6 bg-gray-50 rounded-full border border-gray-100"></div>
          <div class="flex-1 border-t-2 border-dashed border-gray-200 mx-6"></div>
          <div class="absolute -right-3 w-6 h-6 bg-gray-50 rounded-full border border-gray-100"></div>
        </div>

        <!-- Route time display -->
        <div class="px-6 py-5">
          <div class="flex items-center justify-between gap-4 mb-5">
            <div class="text-center">
              <div class="font-display text-3xl font-bold text-gray-900">{{ booking.departure_time }}</div>
              <div class="text-sm font-semibold text-primary-600 mt-1">{{ booking.origin_city }}</div>
            </div>
            <div class="flex-1 flex items-center">
              <div class="flex-1 h-px border-t-2 border-dashed border-gray-300"></div>
              <div class="mx-3 text-2xl">🚌</div>
              <div class="flex-1 h-px border-t-2 border-dashed border-gray-300"></div>
            </div>
            <div class="text-center">
              <div class="font-display text-3xl font-bold text-gray-900">
                {{ booking.departure_time }}
                <!-- arrival time would come from schedule but showing departure for simplicity -->
              </div>
              <div class="text-sm font-semibold text-navy-700 mt-1">{{ booking.destination_city }}</div>
            </div>
          </div>

          <!-- Details grid -->
          <div class="grid grid-cols-2 gap-4 pt-4 border-t border-gray-100">
            <div>
              <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Tanggal</div>
              <div class="font-semibold text-gray-900 text-sm">{{ booking.travel_date_label }}</div>
            </div>
            <div>
              <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Penumpang</div>
              <div class="font-semibold text-gray-900 text-sm">{{ booking.passenger_count }} orang</div>
            </div>
            <div>
              <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Titik Naik</div>
              <div class="font-semibold text-gray-900 text-sm">{{ booking.boarding_point }}</div>
            </div>
            <div>
              <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Nomor Kursi</div>
              <div class="font-bold text-primary-600 text-sm tracking-wider">
                {{ booking.seat_numbers?.join(', ') }}
              </div>
            </div>
          </div>

          <!-- Passenger list -->
          <div class="mt-4 pt-4 border-t border-gray-100">
            <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Daftar Penumpang</div>
            <div class="space-y-2">
              <div v-for="(p, i) in booking.passengers" :key="i"
                class="flex items-center gap-3 bg-gray-50 rounded-xl px-3 py-2">
                <span class="w-6 h-6 bg-primary-600 rounded-lg text-white text-2xs font-bold
                             flex items-center justify-center flex-shrink-0">{{ i+1 }}</span>
                <span class="text-sm font-semibold text-gray-900 flex-1">{{ p.name }}</span>
                <span class="text-sm font-bold text-primary-600">{{ p.seat_number }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Total -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
          <span class="text-sm font-bold text-gray-700">Total Pembayaran</span>
          <span class="font-display text-xl font-bold text-primary-600">{{ booking.total_formatted }}</span>
        </div>
      </div>

      <!-- Actions -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
        <Link href="/pemesanan" class="btn-outline text-center py-3 text-sm">
          Lihat Semua Pemesanan
        </Link>
        <a
          :href="`https://wa.me/${poWhatsapp}?text=Halo, saya ingin konfirmasi booking ${booking.code}`"
          target="_blank"
          class="flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600
                 text-white font-semibold px-5 py-3 rounded-xl text-sm transition-colors"
        >
          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
          </svg>
          Konfirmasi via WhatsApp
        </a>
      </div>

      <!-- Note -->
      <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 text-center">
        <p class="text-sm text-blue-700">
          📧 E-tiket sudah dikirim ke <strong>{{ booking.contact_email }}</strong>.
          Tunjukkan kode booking <strong>{{ booking.code }}</strong> kepada petugas bus.
        </p>
      </div>

    </div>
  </AppLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps({
  booking:    { type: Object, required: true },
  poName:     { type: String, default: 'SRD Bus' },
  poWhatsapp: { type: String, default: '' },
})
</script>

<style scoped>
@keyframes scale-in {
  from { transform: scale(0.5); opacity: 0; }
  to   { transform: scale(1);   opacity: 1; }
}
.animate-scale-in { animation: scale-in 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
</style>

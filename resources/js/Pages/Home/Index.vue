<template>
  <AppLayout>
    <Head>
      <title>{{ meta.title }} | Pengalaman Perjalanan Mewah</title>
      <meta name="description" :content="meta.description" />
    </Head>

    <!-- ═══════════════════════════════════════════════
         HERO SECTION
    ══════════════════════════════════════════════════ -->
    <section class="relative min-h-[95vh] flex items-center pt-20 overflow-hidden">
      
      <!-- Background Image with Overlay -->
      <div class="absolute inset-0 z-0">
        <img 
          src="/images/hero/luxury_bus_interior.png" 
          alt="Elite Bus Interior" 
          class="w-full h-full object-cover"
        />
        <div class="absolute inset-0 bg-gradient-to-r from-[#10347F]/80 via-[#10347F]/40 to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#F9FAFB] via-transparent to-black/20"></div>
      </div>

      <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid lg:grid-cols-[1.2fr_1fr] gap-12 lg:gap-20 items-center">
          
          <!-- Left: Hero Text -->
          <div class="text-white max-w-2xl animate-slide-up">
            <h1 class="font-display text-6xl sm:text-7xl lg:text-8xl font-extrabold leading-[0.9] tracking-tighter mb-8">
               Perjalanan <span class="text-[#F8621B]">Elite</span> Anda.
            </h1>
            <p class="text-white/80 text-base sm:text-lg font-medium leading-relaxed max-w-lg mb-10">
               Jelajahi keindahan nusantara dengan kenyamanan kelas atas, keamanan terjamin, dan layanan legendaris. Ruang tunggu mewah di atas roda menunggu Anda.
            </p>
            
            <div class="flex flex-wrap gap-8">
               <div v-for="info in heroQuickLinkIndo" :key="info.label" class="border-l-2 border-[#F8621B] pl-4">
                  <div class="text-[10px] uppercase tracking-widest text-white/50 mb-1">{{ info.label }}</div>
                  <div class="text-sm font-bold">{{ info.value }}</div>
               </div>
            </div>
          </div>

          <!-- Right: Search Form -->
          <div class="animate-slide-up" style="animation-delay: 0.15s">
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
    </section>

    <!-- ═══════════════════════════════════════════════
         PROMO CARDS
    ══════════════════════════════════════════════════ -->
    <section class="relative z-20 -mt-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-24">
      <div class="grid md:grid-cols-2 gap-6">
        
        <!-- Card 1: Rewards -->
        <div class="group relative bg-[#10347F] rounded-2xl overflow-hidden p-8 sm:p-10 shadow-2xl transition-all hover:-translate-y-1">
          <div class="absolute top-1/2 right-0 -translate-y-1/2 translate-x-1/4 opacity-10 pointer-events-none group-hover:scale-110 transition-transform duration-700">
             <svg class="w-64 h-64 text-white" fill="currentColor" viewBox="0 0 24 24">
               <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
             </svg>
          </div>
          <div class="relative z-10 space-y-6">
            <div class="bg-[#F8621B] text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded inline-block text-white">Program Loyalitas</div>
            <h3 class="text-3xl font-display font-extrabold text-white leading-tight">Elite Rewards Club</h3>
            <p class="text-white/60 text-sm max-w-xs leading-relaxed">Kumpulkan poin setiap kilometer perjalanan dan tukarkan dengan upgrade kelas atau diskon tiket.</p>
            <a href="#" class="inline-block text-xs font-bold uppercase tracking-widest text-[#F8621B] hover:text-white transition-colors">Daftar Sekarang →</a>
          </div>
        </div>

        <!-- Card 2: Destinations -->
        <div class="group relative bg-white rounded-2xl overflow-hidden p-8 sm:p-10 shadow-xl border border-gray-100 transition-all hover:-translate-y-1">
           <div class="absolute top-1/2 right-12 -translate-y-1/2 opacity-5 pointer-events-none group-hover:scale-105 transition-transform duration-700">
             <svg class="w-48 h-48 text-[#10347F]" fill="currentColor" viewBox="0 0 24 24">
               <path d="M11 20l-1.41-1.41L15.17 13H4v-2h11.17l-5.58-5.59L11 4l8 8-8 8z" />
             </svg>
          </div>
          <div class="relative z-10 space-y-6">
            <div class="bg-[#10347F] text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded inline-block text-white">Promo Rute Baru</div>
            <h3 class="text-3xl font-display font-extrabold text-[#10347F] leading-tight">Jelajahi Jawa & Bali</h3>
            <p class="text-gray-500 text-sm max-w-xs leading-relaxed">Hemat hingga 30% untuk rute langsung yang baru dibuka antara kota-kota pesisir utama.</p>
            <a href="#" class="inline-block text-xs font-bold uppercase tracking-widest text-[#10347F] hover:text-[#F8621B] transition-colors">Lihat Rute →</a>
          </div>
        </div>

      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         POPULAR ROUTES
    ══════════════════════════════════════════════════ -->
    <section class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-16">
          <div class="space-y-4">
             <div class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#F8621B]">Destinasi Pilihan</div>
             <h2 class="text-4xl sm:text-5xl font-display font-extrabold text-[#10347F] tracking-tighter">Rute Populer Elite</h2>
          </div>
          <p class="text-gray-400 text-xs font-medium uppercase tracking-[0.1em] max-w-xs leading-relaxed">
            Perjalanan paling diminati, menghadirkan armada Double Decker dan kelas Super Top andalan kami.
          </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
          <Link
            v-for="(route, idx) in eliteDestinations"
            :key="idx"
            :href="`/bus/${route.slug}`"
            class="group relative h-[450px] rounded-2xl overflow-hidden shadow-2xl transition-transform hover:-translate-y-2"
          >
            <img :src="route.image" class="absolute inset-0 w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>
            
            <div class="absolute bottom-0 left-0 right-0 p-8 space-y-4">
               <div class="flex items-center gap-2 text-white/60 text-[10px] font-bold uppercase tracking-widest">
                 <span>{{ route.origin }}</span>
                 <svg class="w-3 h-3 text-[#F8621B]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                   <path d="M13 7l5 5-5 5M6 7l5 5-5 5" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                 </svg>
                 <span>{{ route.destination }}</span>
               </div>
               <h4 class="text-2xl font-display font-bold text-white tracking-tight">{{ route.destination }} City</h4>
               <div class="flex items-center justify-between pt-4 border-t border-white/10">
                 <div class="text-sm font-semibold text-white">IDR {{ route.price }} <span class="text-[10px] font-normal text-white/50 block">Super Top Class</span></div>
                 <div class="w-10 h-10 rounded-full bg-white/10 border border-white/20 flex items-center justify-center text-white group-hover:bg-[#F8621B] group-hover:border-transparent transition-all">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" />
                    </svg>
                 </div>
               </div>
            </div>
          </Link>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         TESTIMONIALS
    ══════════════════════════════════════════════════ -->
    <section class="py-32 bg-[#F9FAFB] relative overflow-hidden">
      <div class="absolute top-0 right-0 opacity-[0.03] pointer-events-none translate-x-1/4 -translate-y-1/4">
        <svg class="w-[800px] h-[800px] text-[#10347F]" fill="currentColor" viewBox="0 0 24 24">
           <path d="M14.017 21L14.017 18C14.017 16.8954 13.1216 16 12.017 16H10.017C8.91244 16 8.01701 16.8954 8.01701 18L8.01701 21H14.017ZM14.017 21H20.017V18C20.017 13.5817 16.4353 10 12.017 10C7.59873 10 4.01701 13.5817 4.01701 18V21H10.017M12.017 10C14.2261 10 16.017 8.20914 16.017 6C16.017 3.79086 14.2261 2 12.017 2C9.80787 2 8.01701 3.79086 8.01701 6C8.01701 8.20914 9.80787 10 12.017 10Z" />
        </svg>
      </div>

      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-white shadow-xl mb-8 text-[#F8621B]">
           <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
             <path d="M14.017 21L14.017 18C14.017 16.8954 13.1216 16 12.017 16H10.017C8.91244 16 8.01701 16.8954 8.01701 18L8.01701 21H14.017ZM14.017 21H20.017V18C20.017 13.5817 16.4353 10 12.017 10C7.59873 10 4.01701 13.5817 4.01701 18V21H10.017M12.017 10C14.2261 10 16.017 8.20914 16.017 6C16.017 3.79086 14.2261 2 12.017 2C9.80787 2 8.01701 3.79086 8.01701 6C8.01701 8.20914 9.80787 10 12.017 10Z" />
           </svg>
        </div>
        <h2 class="text-4xl font-display font-extrabold text-[#10347F] mb-20 tracking-tighter">Cerita Penumpang</h2>

        <div class="grid md:grid-cols-3 gap-12 text-left">
          <div v-for="(story, idx) in stories" :key="idx" class="space-y-6">
            <div class="flex gap-1 text-[#F8621B]">
              <svg v-for="s in 5" :key="s" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
            </div>
            <p class="text-gray-600 text-sm italic font-medium leading-relaxed">"{{ story.content }}"</p>
            <div class="flex items-center gap-4 pt-4 border-t border-gray-100">
               <div class="w-10 h-10 rounded-full bg-gray-200 overflow-hidden">
                  <img :src="`https://ui-avatars.com/api/?name=${story.author}&background=10347F&color=fff`" />
               </div>
               <div>
                 <div class="text-xs font-bold text-[#10347F] uppercase tracking-widest">{{ story.author }}</div>
                 <div class="text-[10px] text-gray-400 font-medium tracking-wider">{{ story.role }}</div>
               </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         APP BANNER
    ══════════════════════════════════════════════════ -->
    <section class="py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
       <div class="bg-[#10347F] rounded-[2.5rem] overflow-hidden relative min-h-[500px] flex items-center shadow-3xl">
          <!-- Background Pattern -->
          <div class="absolute inset-0 opacity-10 pointer-events-none mix-blend-overlay">
             <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="white" stroke-width="0.5"/></pattern></defs>
                <rect width="100" height="100" fill="url(#grid)" />
             </svg>
          </div>

          <div class="w-full px-12 md:px-20 grid lg:grid-cols-2 gap-12 items-center">
             <div class="space-y-8 animate-slide-up">
                <h3 class="text-4xl sm:text-5xl font-display font-extrabold text-white tracking-tighter leading-none">
                  Pesan Tiket Lebih <br> Mudah Lewat Aplikasi.
                </h3>
                <p class="text-white/60 text-lg max-w-sm">Dapatkan diskon khusus aplikasi, pelacakan bus real-time, dan tiket digital dalam satu genggaman.</p>
                
                <div class="flex flex-wrap gap-4 pt-4">
                   <a href="#" class="bg-white px-6 py-3 rounded-lg flex items-center gap-3 hover:bg-white/90 transition-all group">
                      <div class="bg-[#10347F] p-1 rounded transition-transform group-hover:scale-110">
                         <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M17.523 15.341c-.551 0-1.002.451-1.002 1.002v3.003c0 .551.451 1.002 1.002 1.002h3.003c.551 0 1.002-.451 1.002-1.002v-3.003c0-.551-.451-1.002-1.002-1.002h-3.003zm-14.02 0c-.551 0-1.002.451-1.002 1.002v3.003c0 .551.451 1.002 1.002 1.002h3.003c.551 0 1.002-.451 1.002-1.002v-3.003c0-.551-.451-1.002-1.002-1.002H3.503zm14.02-12.017c-.551 0-1.002.451-1.002 1.002v3.003c0 .551.451 1.002 1.002 1.002h3.003c.551 0 1.002-.451 1.002-1.002V4.326c0-.551-.451-1.002-1.002-1.002h-3.003zM3.503 3.309c-.551 0-1.002.451-1.002 1.002v3.003c0 .551.451 1.002 1.002 1.002h3.003c.551 0 1.002-.451 1.002-1.002V4.311c0-.551-.451-1.002-1.002-1.002H3.503z" /></svg>
                      </div>
                      <div class="leading-none">
                         <div class="text-[8px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Dapatkan di</div>
                         <div class="text-xs font-extrabold text-[#10347F] uppercase tracking-tighter">Google Play</div>
                      </div>
                   </a>
                   <a href="#" class="border border-white/20 px-6 py-3 rounded-lg flex items-center gap-3 hover:bg-white/5 transition-all text-white group">
                      <div class="transition-transform group-hover:scale-110">
                         <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.1 2.48-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .76-3.27.82-1.31.05-2.31-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91 1.65.05 2.54.67 3.1 1.45-1.42.86-2.48 2.37-2.48 4.29 0 2.02 1.09 3.51 2.67 4.39-.14.41-.37.84-.7 1.34M13 3.5c.73-.83 1.22-1.99 1.1-3.15-1.02.04-2.25.68-2.98 1.54-.66.76-1.24 1.93-1.12 3.05 1.14.09 2.27-.61 3-1.44" /></svg>
                      </div>
                      <div class="leading-none">
                         <div class="text-[8px] font-bold text-white/50 uppercase tracking-widest mb-0.5">Unduh di</div>
                         <div class="text-xs font-extrabold uppercase tracking-tighter">App Store</div>
                      </div>
                   </a>
                </div>
             </div>

             <!-- Phone Mockup -->
             <div class="relative flex justify-center lg:justify-end animate-slide-up" style="animation-delay: 0.3s">
                <div class="relative w-72 h-[580px] bg-[#0A2660] rounded-[3rem] border-[8px] border-white/5 shadow-3xl overflow-hidden group">
                   <img src="/images/app/mockup.png" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" />
                </div>
             </div>
          </div>
       </div>
    </section>

  </AppLayout>
</template>

<script setup>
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

const heroQuickLinkIndo = [
  { label: 'Asal', value: 'Pilih Kota' },
  { label: 'Tujuan', value: 'Pilih Kota' },
  { label: 'Tanggal Pergi', value: 'HH / BB / TTTT' },
  { label: 'Penumpang', value: '1 Dewasa' },
]

const eliteDestinations = [
  { origin: 'Jakarta', destination: 'Solo', slug: 'jakarta-ke-solo', image: 'https://images.unsplash.com/photo-1596701062351-8c2c14d1fdd0?auto=format&fit=crop&q=80&w=800', price: '285.000' },
  { origin: 'Sby', destination: 'Jkt', slug: 'surabaya-ke-jakarta', image: 'https://images.unsplash.com/photo-1587573088668-cb48a0509191?auto=format&fit=crop&q=80&w=800', price: '315.000' },
  { origin: 'Malang', destination: 'Jkt', slug: 'malang-ke-jakarta', image: 'https://images.unsplash.com/photo-1570161474130-109ef32a0c64?auto=format&fit=crop&q=80&w=800', price: '335.000' },
]

const stories = [
  { author: 'Aditya Rahman', role: 'Business Traveler', content: 'The Super Top class felt like a private hotel room. I arrived in Jakarta refreshed and ready for my meeting. Best bus experience in Indonesia.' },
  { author: 'Siti Aminah', role: 'Regular Passenger', content: 'Their timing is impeccable. As someone who values punctuality, Rosalia Elite is my only choice for long-distance travel.' },
  { author: 'Budi Santoso', role: 'Frequent Traveler', content: 'The food service was surprisingly good for a bus journey. Clean cabin, professional steward, and very smooth ride.' },
]
</script>

<style scoped>
.animate-slide-up {
  animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) both;
}

@keyframes slideUp {
  0% { opacity: 0; transform: translateY(30px); }
  100% { opacity: 1; transform: translateY(0); }
}
</style>

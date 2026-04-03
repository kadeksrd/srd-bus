<template>
  <div class="min-h-screen flex flex-col bg-[#F9FAFB]">

    <!-- ─── Navbar ──────────────────────────────────────────── -->
    <header
      class="sticky top-0 z-50 transition-all duration-500"
      :class="scrolled
        ? 'bg-white/95 backdrop-blur-md shadow-sm border-b border-gray-100 py-2'
        : 'bg-white/40 backdrop-blur-[2px] py-4'"
    >
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-12">

          <!-- Logo -->
          <Link href="/" class="flex items-center gap-2 group">
            <span class="font-display font-extrabold text-2xl tracking-tighter text-[#10347F] group-hover:text-primary-600 transition-colors">
              SRD<span class="font-light text-[#10347F]/80 ml-1">Elite</span>
            </span>
          </Link>

          <!-- Desktop Nav -->
          <nav class="hidden lg:flex items-center gap-8">
            <Link v-for="item in navItems" :key="item.label"
              :href="item.href"
              class="text-xs font-semibold uppercase tracking-widest text-gray-700 hover:text-[#10347F] transition-colors"
            >
              {{ item.label }}
            </Link>
          </nav>

          <!-- Right: Auth / Action -->
          <div class="flex items-center gap-6">
            <div class="hidden md:flex items-center gap-4 text-gray-600">
              <button class="hover:text-[#10347F] transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
              </button>
              <button class="hover:text-[#10347F] transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
              </button>
            </div>

            <template v-if="$page.props.auth.user">
               <Link href="/pemesanan" class="bg-[#10347F] text-white text-xs font-bold uppercase tracking-widest px-6 py-2.5 rounded hover:bg-[#0A2660] transition-all">
                Dashboard
              </Link>
            </template>
            <template v-else>
              <Link href="/login" class="bg-[#10347F] text-white text-xs font-bold uppercase tracking-widest px-6 py-2.5 rounded hover:bg-[#0A2660] transition-all">
                Masuk / Daftar
              </Link>
            </template>

            <!-- Mobile Hamburger -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden p-2 text-gray-600">
               <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path v-if="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>
        </div>
      </div>

       <!-- Mobile Menu -->
       <Transition
          enter-active-class="transition duration-200 ease-out"
          enter-from-class="transform -translate-y-4 opacity-0"
          enter-to-class="transform translate-y-0 opacity-100"
          leave-active-class="transition duration-150 ease-in"
          leave-from-class="transform translate-y-0 opacity-100"
          leave-to-class="transform -translate-y-4 opacity-0"
       >
        <div v-if="mobileMenuOpen" class="lg:hidden bg-white border-b border-gray-100 shadow-xl py-4 space-y-1">
          <Link v-for="item in navItems" :key="item.label" :href="item.href" class="block px-6 py-3 text-xs font-bold uppercase tracking-widest text-gray-700 hover:bg-gray-50 border-l-4 border-transparent hover:border-[#10347F]">
            {{ item.label }}
          </Link>
        </div>
      </Transition>
    </header>

    <!-- ─── Main Content ──────────────────────────────────── -->
    <main class="flex-1">
      <slot />
    </main>

    <!-- ─── Footer ───────────────────────────────────────── -->
    <footer class="bg-[#10347F] text-white overflow-hidden py-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">

          <!-- Brand Column -->
          <div class="space-y-6">
            <h4 class="font-display font-extrabold text-2xl tracking-tighter">
              SRD<span class="font-light text-white/70 ml-1">Elite</span>
            </h4>
            <p class="text-white/60 text-xs leading-relaxed max-w-xs">
              Leading the way in luxury ground transportation across Indonesia with a commitment to safety and excellence.
            </p>
            <div class="flex gap-4">
              <a v-for="i in 3" :key="i" href="#" class="w-8 h-8 rounded-full border border-white/20 flex items-center justify-center hover:bg-white/10 transition-colors">
                <div class="w-4 h-4 bg-white/40 rounded-sm"></div>
              </a>
            </div>
          </div>

          <!-- Quick Links -->
          <div class="space-y-6">
            <h5 class="text-xs font-bold uppercase tracking-widest text-white/50">Tautan Cepat</h5>
            <div class="grid grid-cols-1 gap-3">
              <a href="#" class="text-xs text-white/80 hover:text-white transition-colors">Jadwal Bus</a>
              <a href="#" class="text-xs text-white/80 hover:text-white transition-colors">Rute & Harga</a>
              <a href="#" class="text-xs text-white/80 hover:text-white transition-colors">Denah Kursi</a>
              <a href="#" class="text-xs text-white/80 hover:text-white transition-colors">Info Perjalanan</a>
            </div>
          </div>

          <!-- Support -->
          <div class="space-y-6">
            <h5 class="text-xs font-bold uppercase tracking-widest text-white/50">Bantuan</h5>
            <div class="grid grid-cols-1 gap-3">
              <a href="#" class="text-xs text-white/80 hover:text-white transition-colors">Pusat Bantuan</a>
              <a href="#" class="text-xs text-white/80 hover:text-white transition-colors">Kebijakan Privasi</a>
              <a href="#" class="text-xs text-white/80 hover:text-white transition-colors">Syarat & Ketentuan</a>
              <a href="#" class="text-xs text-white/80 hover:text-white transition-colors">Hubungi Kami</a>
            </div>
          </div>

          <!-- Newsletter -->
          <div class="space-y-6">
            <h5 class="text-xs font-bold uppercase tracking-widest text-white/50">Buletin</h5>
            <p class="text-xs text-white/60">Daftar untuk info promo eksklusif.</p>
            <div class="flex">
              <input type="email" placeholder="Email Address" class="bg-white/10 border-white/20 text-white text-xs px-4 py-3 rounded-l focus:ring-0 w-full placeholder:text-white/40">
              <button class="bg-[#F8621B] px-4 py-3 rounded-r text-white hover:bg-[#D85215] transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </button>
            </div>
          </div>
        </div>

        <div class="pt-8 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4">
          <p class="text-[10px] text-white/40 font-medium tracking-widest uppercase">
            © {{ new Date().getFullYear() }} Rosalia Elite Transcor. All Rights Reserved.
          </p>
          <div class="flex gap-6 uppercase tracking-widest text-[10px] font-medium text-white/40">
            <a href="#" class="hover:text-white">Privacy Policy</a>
            <a href="#" class="hover:text-white">Terms of Service</a>
            <a href="#" class="hover:text-white">Agent Login</a>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { Link } from '@inertiajs/vue3'

const scrolled = ref(false)
const mobileMenuOpen = ref(false)

const navItems = [
  { label: 'Jadwal', href: '/' },
  { label: 'Promo', href: '#' },
  { label: 'Cek Tiket', href: '/pemesanan' },
  { label: 'Loyalty', href: '#' },
  { label: 'Tentang Kami', href: '#' },
]

const handleScroll = () => {
  scrolled.value = window.scrollY > 20
}

onMounted(() => {
  window.addEventListener('scroll', handleScroll)
})

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll)
})
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@100..800&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap');

body {
  font-family: 'Plus Jakarta Sans', sans-serif;
}
.font-display {
  font-family: 'Sora', sans-serif;
}
</style>

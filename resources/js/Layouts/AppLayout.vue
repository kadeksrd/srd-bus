<template>
  <div class="min-h-screen flex flex-col bg-surface-light">

    <!-- ─── Navbar ──────────────────────────────────────────── -->
    <header
      class="sticky top-0 z-50 transition-all duration-300"
      :class="scrolled
        ? 'bg-white/95 backdrop-blur-md shadow-sm border-b border-gray-100'
        : 'bg-transparent'"
    >
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

          <!-- Logo -->
          <Link href="/" class="flex items-center gap-2.5 group">
            <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center
                        group-hover:bg-primary-700 transition-colors shadow-primary">
              <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M8 6v6m8-6v6M3 10h18M5 18h14a2 2 0 002-2V8a4 4 0 00-4-4H7a4 4 0 00-4 4v8a2 2 0 002 2z"/>
              </svg>
            </div>
            <div class="leading-none">
              <span class="font-display font-bold text-lg text-navy-900 group-hover:text-primary-600 transition-colors">
                SRD Bus
              </span>
              <span class="block text-2xs text-gray-400 font-medium tracking-wider uppercase">
                Pesan Tiket Online
              </span>
            </div>
          </Link>

          <!-- Desktop Nav -->
          <nav class="hidden md:flex items-center gap-1">
            <Link href="/" class="nav-link" :class="$page.url === '/' ? 'nav-link-active' : ''">
              Beranda
            </Link>
            <Link href="/cari" class="nav-link">
              Cari Tiket
            </Link>
            <a href="#rute-populer" class="nav-link">Rute Populer</a>
          </nav>

          <!-- Auth / User -->
          <div class="flex items-center gap-3">
            <template v-if="$page.props.auth.user">
              <!-- Logged in -->
              <Link href="/pemesanan" class="nav-link hidden md:block">
                <span class="flex items-center gap-1.5">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                  </svg>
                  Pemesanan Saya
                </span>
              </Link>
              <div class="relative" ref="userMenuRef">
                <button
                  @click="userMenuOpen = !userMenuOpen"
                  class="flex items-center gap-2 px-3 py-1.5 rounded-xl
                         bg-gray-100 hover:bg-gray-200 transition-colors text-sm font-semibold"
                >
                  <div class="w-6 h-6 rounded-full bg-primary-600 flex items-center justify-center text-white text-xs font-bold">
                    {{ $page.props.auth.user.name.charAt(0).toUpperCase() }}
                  </div>
                  <span class="hidden sm:block max-w-[100px] truncate">{{ $page.props.auth.user.name }}</span>
                  <svg class="w-4 h-4 text-gray-500 transition-transform" :class="userMenuOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                  </svg>
                </button>
                <Transition name="dropdown">
                  <div v-if="userMenuOpen"
                    class="absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-card-lg border border-gray-100 overflow-hidden py-1">
                    <Link href="/profil" class="dropdown-item">
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                      Profil Saya
                    </Link>
                    <Link href="/pemesanan" class="dropdown-item">
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/></svg>
                      Pemesanan Saya
                    </Link>
                    <hr class="my-1 border-gray-100">
                    <Link href="/logout" method="post" as="button" class="dropdown-item text-red-600 w-full">
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                      Keluar
                    </Link>
                  </div>
                </Transition>
              </div>
            </template>
            <template v-else>
              <Link href="/login" class="nav-link hidden sm:block">Masuk</Link>
              <Link href="/register" class="btn-primary text-xs px-4 py-2">Daftar</Link>
            </template>

            <!-- Mobile hamburger -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 rounded-lg hover:bg-gray-100">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path v-if="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Mobile Menu -->
      <Transition name="mobile-menu">
        <div v-if="mobileMenuOpen" class="md:hidden bg-white border-t border-gray-100 px-4 py-3 space-y-1">
          <Link href="/" class="mobile-nav-link">Beranda</Link>
          <Link href="/cari" class="mobile-nav-link">Cari Tiket</Link>
          <template v-if="$page.props.auth.user">
            <Link href="/pemesanan" class="mobile-nav-link">Pemesanan Saya</Link>
            <Link href="/profil" class="mobile-nav-link">Profil</Link>
            <Link href="/logout" method="post" as="button" class="mobile-nav-link text-red-600 w-full text-left">Keluar</Link>
          </template>
          <template v-else>
            <Link href="/login" class="mobile-nav-link">Masuk</Link>
            <Link href="/register" class="mobile-nav-link font-semibold text-primary-600">Daftar Gratis</Link>
          </template>
        </div>
      </Transition>
    </header>

    <!-- ─── Main Content ──────────────────────────────────── -->
    <main class="flex-1">
      <slot />
    </main>

    <!-- ─── Footer ───────────────────────────────────────── -->
    <footer class="bg-navy-950 text-white mt-16">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

          <!-- Brand -->
          <div class="md:col-span-1">
            <div class="flex items-center gap-2.5 mb-4">
              <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <path d="M8 6v6m8-6v6M3 10h18M5 18h14a2 2 0 002-2V8a4 4 0 00-4-4H7a4 4 0 00-4 4v8a2 2 0 002 2z"/>
                </svg>
              </div>
            <span class="font-display font-bold text-lg">SRD Bus</span>
            </div>
            <p class="text-gray-400 text-sm leading-relaxed">
              SRD Bus — Perusahaan otobus terpercaya melayani perjalanan antar kota dengan armada modern dan nyaman.
            </p>
            <div class="flex gap-3 mt-4">
              <a href="#" class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center hover:bg-white/20 transition-colors">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
              </a>
              <a href="#" class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center hover:bg-white/20 transition-colors">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"/></svg>
              </a>
            </div>
          </div>

          <!-- Links -->
          <div>
            <h4 class="font-semibold text-sm uppercase tracking-wider text-gray-400 mb-4">Layanan</h4>
            <ul class="space-y-2 text-sm text-gray-300">
              <li><Link href="/cari" class="hover:text-white transition-colors">Cari Tiket Bus</Link></li>
              <li><a href="#rute-populer" class="hover:text-white transition-colors">Rute Populer</a></li>
              <li><Link href="/pemesanan" class="hover:text-white transition-colors">Cek Pemesanan</Link></li>
            </ul>
          </div>

          <div>
            <h4 class="font-semibold text-sm uppercase tracking-wider text-gray-400 mb-4">Bantuan</h4>
            <ul class="space-y-2 text-sm text-gray-300">
              <li><a href="#" class="hover:text-white transition-colors">Cara Pesan Tiket</a></li>
              <li><a href="#" class="hover:text-white transition-colors">Kebijakan Pembatalan</a></li>
              <li><a href="#" class="hover:text-white transition-colors">Hubungi Kami</a></li>
            </ul>
          </div>

          <div>
            <h4 class="font-semibold text-sm uppercase tracking-wider text-gray-400 mb-4">Kontak</h4>
            <ul class="space-y-2 text-sm text-gray-300">
              <li class="flex items-center gap-2">
                <svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.124.554 4.118 1.528 5.845L.073 23.927l6.244-1.637A11.945 11.945 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.795 9.795 0 01-5.003-1.37l-.36-.214-3.707.972.988-3.614-.235-.372A9.79 9.79 0 012.182 12C2.182 6.573 6.573 2.182 12 2.182S21.818 6.573 21.818 12 17.427 21.818 12 21.818z"/></svg>
                <a :href="`https://wa.me/${whatsapp}`" target="_blank" class="hover:text-white transition-colors">
                  {{ whatsappFormatted }}
                </a>
              </li>
              <li class="flex items-center gap-2">
                <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <a href="mailto:cs@sipetik.id" class="hover:text-white transition-colors">cs@sipetik.id</a>
              </li>
              <li class="text-xs text-gray-500 mt-2">CS tersedia: 07:00 – 22:00 WIB</li>
            </ul>
          </div>
        </div>

        <div class="border-t border-white/10 mt-10 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3">
          <p class="text-xs text-gray-500">© {{ new Date().getFullYear() }} SRD Bus. Hak cipta dilindungi.</p>
          <div class="flex gap-4 text-xs text-gray-500">
            <a href="#" class="hover:text-gray-300">Syarat & Ketentuan</a>
            <a href="#" class="hover:text-gray-300">Kebijakan Privasi</a>
          </div>
        </div>
      </div>
    </footer>

  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { Link } from '@inertiajs/vue3'
import { onClickOutside } from '@vueuse/core'

const scrolled = ref(false)
const mobileMenuOpen = ref(false)
const userMenuOpen = ref(false)
const userMenuRef = ref(null)

onClickOutside(userMenuRef, () => { userMenuOpen.value = false })

const whatsapp = '6281234567890'
const whatsappFormatted = '+62 812-3456-7890'

const handleScroll = () => {
  scrolled.value = window.scrollY > 20
}

onMounted(() => window.addEventListener('scroll', handleScroll))
onUnmounted(() => window.removeEventListener('scroll', handleScroll))
</script>

<style scoped>
.nav-link {
  @apply px-3 py-2 rounded-lg text-sm font-medium text-gray-600
         hover:text-gray-900 hover:bg-gray-100 transition-all duration-150;
}
.nav-link-active {
  @apply text-primary-600 bg-primary-50 hover:bg-primary-50;
}
.mobile-nav-link {
  @apply block px-3 py-2.5 rounded-lg text-sm font-medium text-gray-700
         hover:bg-gray-100 transition-colors;
}
.dropdown-item {
  @apply flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700
         hover:bg-gray-50 transition-colors;
}

/* Transitions */
.dropdown-enter-active, .dropdown-leave-active { transition: all 0.15s ease; }
.dropdown-enter-from, .dropdown-leave-to { opacity: 0; transform: translateY(-4px); }

.mobile-menu-enter-active, .mobile-menu-leave-active { transition: all 0.2s ease; }
.mobile-menu-enter-from, .mobile-menu-leave-to { opacity: 0; transform: translateY(-8px); }
</style>

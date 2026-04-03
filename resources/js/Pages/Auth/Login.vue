<template>
  <AppLayout>
    <Head>
      <title>Masuk Akun | SRD Elite</title>
      <meta name="description" content="Masuk ke akun SRD Elite Anda untuk mengelola pemesanan tiket bus premium." />
    </Head>

    <div class="relative min-h-[90vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 overflow-hidden bg-[#F9FAFB]">
      
      <!-- Decorative Elements -->
      <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-[#10347F]/5 rounded-full blur-3xl -translate-y-1/2 -translate-x-1/4 pointer-events-none"></div>
      <div class="absolute bottom-0 right-0 w-[400px] h-[400px] bg-[#F8621B]/5 rounded-full blur-3xl translate-y-1/2 translate-x-1/4 pointer-events-none"></div>

      <div class="relative z-10 w-full max-w-4xl flex flex-col lg:flex-row bg-white rounded-[2rem] shadow-2xl overflow-hidden animate-fade-in border border-gray-100">
        
        <!-- Left: Marketing Content -->
        <div class="lg:w-5/12 bg-[#10347F] p-10 sm:p-14 text-white relative">
           <div class="absolute inset-0 opacity-10 pointer-events-none overflow-hidden">
             <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
               <pattern id="grid-login" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="white" stroke-width="0.5"/></pattern>
               <rect width="100" height="100" fill="url(#grid-login)" />
             </svg>
           </div>
           
           <div class="relative z-20 space-y-8">
             <Link href="/" class="inline-block text-2xl font-display font-extrabold tracking-tighter">
                SRD<span class="font-light text-white/70 ml-1">Elite</span>
             </Link>
             
             <div class="space-y-6 pt-10">
               <h2 class="text-4xl font-display font-bold leading-tight tracking-tight">Selamat Datang <br> Kembali.</h2>
               <p class="text-white/60 text-sm leading-relaxed max-w-xs">
                 Lanjutkan perjalanan Anda bersama kami. Masuk untuk mengakses dashboard perjalanan pribadi Anda.
               </p>
             </div>

             <div class="pt-12">
               <div class="p-6 bg-white/5 rounded-2xl border border-white/10 backdrop-blur-sm">
                  <div class="text-[10px] font-bold uppercase tracking-widest text-white/40 mb-4">Upcoming Trips</div>
                  <div class="space-y-4">
                     <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-[#F8621B] flex items-center justify-center text-xs font-bold">1</div>
                        <div>
                           <div class="text-[10px] font-bold uppercase tracking-widest">Jakarta → Solo</div>
                           <div class="text-[8px] text-white/40">Super Top Class • Apr 12</div>
                        </div>
                     </div>
                  </div>
               </div>
             </div>
           </div>
        </div>

        <!-- Right: Login Form -->
        <div class="lg:w-7/12 p-10 sm:p-14">
           <div class="mb-10">
             <h3 class="text-2xl font-display font-extrabold text-[#10347F] tracking-tight">Masuk ke Akun</h3>
             <p class="text-gray-400 text-xs font-medium uppercase tracking-widest mt-2">Autentikasi penumpang elite</p>
           </div>

           <form @submit.prevent="submit" class="space-y-6">
             <!-- Email Address -->
             <div class="space-y-1.5">
               <label class="text-[10px] font-bold uppercase tracking-widest text-gray-400 ml-1">Alamat Email</label>
               <div class="relative">
                 <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                   <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                     <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                   </svg>
                 </div>
                 <input 
                   v-model="form.email"
                   type="email" 
                   required
                   autocomplete="username"
                   placeholder="email@contoh.com"
                   class="w-full bg-[#F9FAFB] border-0 rounded-xl py-3.5 pl-11 pr-4 text-sm font-medium focus:ring-2 focus:ring-[#10347F]/10 transition-all placeholder:text-gray-300"
                 />
               </div>
               <div v-if="form.errors.email" class="text-[10px] font-bold text-red-500 ml-1">{{ form.errors.email }}</div>
             </div>

             <!-- Password -->
             <div class="space-y-1.5">
                <div class="flex items-center justify-between px-1">
                  <label class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Password</label>
                  <Link href="/forgot-password" class="text-[8px] font-bold uppercase tracking-widest text-gray-300 hover:text-[#10347F] transition-colors">Forgot?</Link>
                </div>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                    </svg>
                  </div>
                  <input 
                    v-model="form.password"
                    type="password" 
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                    class="w-full bg-[#F9FAFB] border-0 rounded-xl py-3.5 pl-11 pr-4 text-sm font-medium focus:ring-2 focus:ring-[#10347F]/10 transition-all placeholder:text-gray-300"
                  />
                </div>
                <div v-if="form.errors.password" class="text-[10px] font-bold text-red-500 ml-1">{{ form.errors.password }}</div>
             </div>

             <!-- Remember Me -->
             <div class="flex items-center gap-2 px-1">
               <input v-model="form.remember" type="checkbox" id="remember" class="rounded border-gray-200 text-[#10347F] focus:ring-[#10347F]/10" />
               <label for="remember" class="text-[10px] font-bold uppercase tracking-widest text-gray-400 cursor-pointer">Ingat saya untuk perjalanan berikutnya</label>
             </div>

             <div class="pt-4">
               <button 
                type="submit" 
                class="w-full bg-[#10347F] text-white font-display font-bold uppercase tracking-[0.2em] text-xs py-4 rounded-xl hover:bg-[#0A2660] transition-all shadow-xl shadow-[#10347F]/10 hover:shadow-[#10347F]/20 disabled:opacity-50"
                :disabled="form.processing"
               >
                 Masuk Sekarang
               </button>
             </div>

             <div class="flex items-center justify-center gap-2 pt-6">
               <span class="text-xs text-gray-400 font-semibold">Baru di Elite?</span>
               <Link href="/register" class="text-xs font-bold text-[#10347F] hover:text-[#F8621B] transition-colors">Daftar Sekarang →</Link>
             </div>
           </form>
        </div>

      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const form = useForm({
  email: '',
  password: '',
  remember: false,
})

const submit = () => {
  form.post(route('login'), {
    onFinish: () => form.reset('password'),
  })
}
</script>

<style scoped>
.animate-fade-in {
  animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) both;
}

@keyframes fadeIn {
  0% { opacity: 0; transform: translateY(20px); }
  100% { opacity: 1; transform: translateY(0); }
}
</style>

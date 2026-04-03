<template>
  <AppLayout>
    <Head>
      <title>Daftar Penumpang Baru | SRD Elite</title>
      <meta name="description" content="Daftar akun SRD Elite untuk menikmati perjalanan bus premium di seluruh Indonesia." />
    </Head>

    <div class="relative min-h-[90vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 overflow-hidden bg-[#F9FAFB]">
      
      <!-- Decorative Elements -->
      <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[#10347F]/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/4 pointer-events-none"></div>
      <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-[#F8621B]/5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/4 pointer-events-none"></div>

      <div class="relative z-10 w-full max-w-4xl flex flex-col lg:flex-row bg-white rounded-[2rem] shadow-2xl overflow-hidden animate-fade-in border border-gray-100">
        
        <!-- Left: Marketing Content -->
        <div class="lg:w-5/12 bg-[#10347F] p-10 sm:p-14 text-white relative">
           <div class="absolute inset-0 opacity-10 pointer-events-none overflow-hidden">
             <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
               <pattern id="grid-reg" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="white" stroke-width="0.5"/></pattern>
               <rect width="100" height="100" fill="url(#grid-reg)" />
             </svg>
           </div>
           
           <div class="relative z-20 space-y-8">
             <Link href="/" class="inline-block text-2xl font-display font-extrabold tracking-tighter">
                SRD<span class="font-light text-white/70 ml-1">Elite</span>
             </Link>
             
             <div class="space-y-6 pt-10">
               <h2 class="text-4xl font-display font-bold leading-tight tracking-tight">Nikmati <br> Perjalanan Mewah.</h2>
               <p class="text-white/60 text-sm leading-relaxed max-w-xs">
                 Bergabunglah dengan komunitas perjalanan eksklusif kami dan nikmati reward khusus serta kemudahan pemesanan tiket.
               </p>
             </div>

             <div class="space-y-6 pt-10">
               <div v-for="benefit in benefits" :key="benefit.title" class="flex items-start gap-4">
                 <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center flex-shrink-0 text-[#F8621B]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" />
                    </svg>
                 </div>
                 <div>
                   <div class="text-xs font-bold uppercase tracking-widest">{{ benefit.title }}</div>
                   <div class="text-[10px] text-white/40 mt-0.5 leading-relaxed">{{ benefit.desc }}</div>
                 </div>
               </div>
             </div>
           </div>

           <!-- Bus Silhouette SVG -->
           <div class="absolute bottom-[-20%] right-[-10%] opacity-[0.03] scale-150 rotate-[-15deg] pointer-events-none">
             <svg class="w-[400px] h-[200px]" fill="currentColor" viewBox="0 0 24 24">
               <path d="M18 10h-2V6h-2v4h-2V6h-2v4H8V6H6v4H4c-1.1 0-2 .9-2 2v7h2v3h3v-3h10v3h3v-3h2v-7c0-1.1-.9-2-2-2zM4 12h16v4H4v-4z" />
             </svg>
           </div>
        </div>

        <!-- Right: Registration Form -->
        <div class="lg:w-7/12 p-10 sm:p-14">
           <div class="mb-10">
             <h3 class="text-2xl font-display font-extrabold text-[#10347F] tracking-tight">Daftar Akun Baru</h3>
             <p class="text-gray-400 text-xs font-medium uppercase tracking-widest mt-2">Registrasi penumpang SRD Elite</p>
           </div>

           <form @submit.prevent="submit" class="space-y-6">
             <!-- Full Name -->
             <div class="space-y-1.5">
               <label class="text-[10px] font-bold uppercase tracking-widest text-gray-400 ml-1">Nama Lengkap</label>
               <div class="relative">
                 <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                   <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                     <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                   </svg>
                 </div>
                 <input 
                   v-model="form.name"
                   type="text" 
                   required
                   placeholder="Masukkan nama lengkap Anda"
                   class="w-full bg-[#F9FAFB] border-0 rounded-xl py-3.5 pl-11 pr-4 text-sm font-medium focus:ring-2 focus:ring-[#10347F]/10 transition-all placeholder:text-gray-300"
                 />
               </div>
               <div v-if="form.errors.name" class="text-[10px] font-bold text-red-500 ml-1">{{ form.errors.name }}</div>
             </div>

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
                   placeholder="email@contoh.com"
                   class="w-full bg-[#F9FAFB] border-0 rounded-xl py-3.5 pl-11 pr-4 text-sm font-medium focus:ring-2 focus:ring-[#10347F]/10 transition-all placeholder:text-gray-300"
                 />
               </div>
               <div v-if="form.errors.email" class="text-[10px] font-bold text-red-500 ml-1">{{ form.errors.email }}</div>
             </div>

             <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Password -->
                <div class="space-y-1.5">
                  <label class="text-[10px] font-bold uppercase tracking-widest text-gray-400 ml-1">Password</label>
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
                      placeholder="••••••••"
                      class="w-full bg-[#F9FAFB] border-0 rounded-xl py-3.5 pl-11 pr-4 text-sm font-medium focus:ring-2 focus:ring-[#10347F]/10 transition-all placeholder:text-gray-300"
                    />
                  </div>
                  <div v-if="form.errors.password" class="text-[10px] font-bold text-red-500 ml-1">{{ form.errors.password }}</div>
                </div>

                <!-- Confirm Password -->
                <div class="space-y-1.5">
                  <label class="text-[10px] font-bold uppercase tracking-widest text-gray-400 ml-1">Konfirmasi Password</label>
                  <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                      </svg>
                    </div>
                    <input 
                      v-model="form.password_confirmation"
                      type="password" 
                      required
                      placeholder="••••••••"
                      class="w-full bg-[#F9FAFB] border-0 rounded-xl py-3.5 pl-11 pr-4 text-sm font-medium focus:ring-2 focus:ring-[#10347F]/10 transition-all placeholder:text-gray-300"
                    />
                  </div>
                </div>
             </div>

             <div class="pt-4">
               <button 
                type="submit" 
                class="w-full bg-[#10347F] text-white font-display font-bold uppercase tracking-[0.2em] text-xs py-4 rounded-xl hover:bg-[#0A2660] transition-all shadow-xl shadow-[#10347F]/10 hover:shadow-[#10347F]/20 disabled:opacity-50"
                :disabled="form.processing"
               >
                 Daftar Sekarang
               </button>
             </div>

             <div class="flex items-center justify-center gap-2 pt-6">
               <span class="text-xs text-gray-400 font-semibold">Sudah punya akun?</span>
               <Link href="/login" class="text-xs font-bold text-[#10347F] hover:text-[#F8621B] transition-colors">Masuk di Sini →</Link>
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
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
})

const benefits = [
  { title: 'Elite Rewards', desc: 'Dapatkan poin setiap kali Anda melakukan perjalanan bersama kami.' },
  { title: 'Prioritas Ticket', desc: 'Akses rute baru dan jadwal hari raya lebih awal dari yang lain.' },
  { title: 'Refund Mudah', desc: 'Proses pembatalan dan refund lebih praktis melalui dompet Elite.' }
]

const submit = () => {
  form.post(route('register'), {
    onFinish: () => form.reset('password', 'password_confirmation'),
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

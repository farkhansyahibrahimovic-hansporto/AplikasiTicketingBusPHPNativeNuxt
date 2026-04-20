<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-red-50 via-white to-red-100 px-4 py-8 relative overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0 opacity-20">
      <div class="absolute top-20 left-20 w-72 h-72 bg-red-500 rounded-full mix-blend-multiply filter blur-xl animate-pulse"></div>
      <div class="absolute top-40 right-20 w-72 h-72 bg-red-600 rounded-full mix-blend-multiply filter blur-xl animate-pulse" style="animation-delay: 2s"></div>
      <div class="absolute bottom-20 left-40 w-72 h-72 bg-red-700 rounded-full mix-blend-multiply filter blur-xl animate-pulse" style="animation-delay: 4s"></div>
    </div>

    <div class="w-full max-w-4xl relative z-10">
      <!-- Card -->
      <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
        <div class="grid md:grid-cols-2">
          
          <!-- Left Side - Logo & Branding -->
          <div class="bg-gradient-to-br from-red-600 to-red-800 p-12 flex flex-col items-center justify-center text-white">
            <div class="mb-8">
              <img 
                :src="logoImage" 
                alt="Logo PT Angkutan ABC" 
                class="w-64 h-64 object-contain drop-shadow-2xl"
                @error="handleImageError"
              >
            </div>
            <h2 class="text-3xl font-bold text-center mb-3">PT Angkutan ABC</h2>
            <p class="text-red-100 text-center text-sm">Sistem Pemesanan Tiket Bus Online</p>
            <div class="mt-8 flex items-center gap-2 text-red-100 text-xs">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
              </svg>
              <span>Data Anda Aman & Terenkripsi</span>
            </div>
          </div>

          <!-- Right Side - Register Form -->
          <div class="p-12">
            <div class="mb-8">
              <h1 class="text-3xl font-bold text-gray-800 mb-2">
                Daftar Akun Baru
              </h1>
              <p class="text-gray-500 text-sm">Buat akun untuk mulai memesan tiket</p>
            </div>

            <!-- Alert Error -->
            <div 
              v-if="errorMessage" 
              class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6 animate-shake"
            >
              <div class="flex items-start gap-3 mb-2">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                <div class="flex-1">
                  <p class="text-sm font-medium">{{ errorMessage }}</p>
                  <ul v-if="errors.length > 0" class="mt-2 space-y-1 text-xs">
                    <li v-for="(error, index) in errors" :key="index" class="flex items-start gap-2">
                      <span>•</span>
                      <span>{{ error }}</span>
                    </li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- Alert Success -->
            <div 
              v-if="successMessage" 
              class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6"
            >
              <div class="flex items-start gap-3">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-sm font-medium">{{ successMessage }}</span>
              </div>
            </div>

            <!-- Form -->
            <form @submit.prevent="handleRegister" class="space-y-5">
              <!-- Nama Field -->
              <div>
                <label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">
                  Nama Lengkap
                </label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                  </div>
                  <input
                    type="text"
                    id="nama"
                    v-model="form.nama"
                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition"
                    placeholder="John Doe"
                    required
                  />
                </div>
              </div>

              <!-- Email Field -->
              <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                  Email
                </label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                    </svg>
                  </div>
                  <input
                    type="email"
                    id="email"
                    v-model="form.email"
                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition"
                    placeholder="nama@email.com"
                    required
                  />
                </div>
              </div>

              <!-- Password Field -->
              <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                  Password
                </label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                  </div>
                  <input
                    type="password"
                    id="password"
                    v-model="form.password"
                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition"
                    placeholder="Minimal 6 karakter"
                    required
                  />
                </div>
                <p class="mt-2 text-xs text-gray-500">Password harus minimal 6 karakter</p>
              </div>

              <!-- Submit Button -->
              <button 
                type="submit" 
                class="w-full bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                :disabled="loading"
              >
                <span v-if="loading" class="flex items-center justify-center gap-2">
                  <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  <span>Memproses...</span>
                </span>
                <span v-else>Daftar Sekarang</span>
              </button>
            </form>

            <!-- Footer -->
            <div class="mt-8 text-center">
              <p class="text-gray-600 text-sm">
                Sudah punya akun? 
                <NuxtLink 
                  to="/login" 
                  class="font-semibold text-red-600 hover:text-red-700 transition-colors"
                >
                  Login di sini
                </NuxtLink>
              </p>
            </div>

            <div class="mt-6 pt-6 border-t border-gray-200">
              <p class="text-xs text-center text-gray-500">
                © PT Angkutan ABC. Hak Cipta Dilindungi.
              </p>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
definePageMeta({
  layout: 'auth',
  middleware: 'guest'
})

// Import gambar
import logoImage from '~/assets/pelanggan/Register-Assets.png'

const { register, loading } = useAuth()
const router = useRouter()

const form = ref({
  nama: '',
  email: '',
  password: ''
})

const errorMessage = ref('')
const successMessage = ref('')
const errors = ref([])

const handleImageError = (e) => {
  console.error('❌ Image failed to load:', e.target.src)
  // Fallback: tampilkan emoji jika gambar gagal
  e.target.style.display = 'none'
  e.target.parentElement.innerHTML = '<div class="text-9xl">🚌</div>'
}

const handleRegister = async () => {
  errorMessage.value = ''
  successMessage.value = ''
  errors.value = []

  const result = await register(form.value)

  if (result.success) {
    successMessage.value = 'Registrasi berhasil! Mengalihkan ke halaman login...'
    form.value = { nama: '', email: '', password: '' }
    
    setTimeout(() => {
      router.push('/login')
    }, 2000)
  } else {
    errorMessage.value = result.error.message
    errors.value = result.error.errors || []
  }
}
</script>

<style scoped>
@keyframes shake {
  0%, 100% { transform: translateX(0); }
  10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
  20%, 40%, 60%, 80% { transform: translateX(5px); }
}

.animate-shake {
  animation: shake 0.5s ease-in-out;
}
</style>
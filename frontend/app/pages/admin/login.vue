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
                class="w-72 h-72 object-contain drop-shadow-2xl"
                @error="handleImageError"
              >
            </div>
            <h2 class="text-3xl font-bold text-center mb-3">PT Angkutan ABC</h2>
            <p class="text-red-100 text-center text-sm">Sistem Manajemen Admin Panel</p>
            <div class="mt-8 flex items-center gap-2 text-red-100 text-xs">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
              </svg>
              <span>Secure Admin Access</span>
            </div>
          </div>

          <!-- Right Side - Login Form -->
          <div class="p-12">
            <div class="mb-8">
              <h1 class="text-3xl font-bold text-gray-800 mb-2">
                Selamat Datang
              </h1>
              <p class="text-gray-500 text-sm">Silakan login untuk mengakses dashboard admin</p>
            </div>

            <!-- Alert Error -->
            <div 
              v-if="errorMessage" 
              class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6 animate-shake"
            >
              <div class="flex items-start gap-3">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                <div class="flex-1">
                  <p class="text-sm font-medium">{{ errorMessage }}</p>
                  <p v-if="errorDetails" class="text-xs mt-1 text-red-600">{{ errorDetails }}</p>
                </div>
              </div>
            </div>

            <!-- Alert Success -->
            <div 
              v-if="successMessage" 
              class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6 flex items-start gap-3"
            >
              <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
              </svg>
              <span class="text-sm">{{ successMessage }}</span>
            </div>

            <!-- Form -->
            <form @submit.prevent="handleLogin" class="space-y-5">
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
                    placeholder="admin@angkutanabc.com"
                    required
                    :disabled="loading"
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
                    placeholder="Masukkan password"
                    required
                    :disabled="loading"
                  />
                </div>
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
                <span v-else>Login ke Dashboard</span>
              </button>
            </form>

            <!-- Footer -->
            <div class="mt-8 pt-6 border-t border-gray-200">
              <p class="text-xs text-center text-gray-500">
                © PT Angkutan ABC. All rights reserved.
              </p>
            </div>
          </div>

        </div>
      </div>

      <!-- Debug Info -->
      <div v-if="showDebug" class="mt-4 p-4 bg-black bg-opacity-75 text-white text-xs rounded-lg backdrop-blur-sm">
        <div class="font-bold mb-2">🐛 Debug Info:</div>
        <div class="space-y-1 font-mono">
          <div>API Base: {{ apiBase }}</div>
          <div>Loading: {{ loading }}</div>
          <div>Form Email: {{ form.email }}</div>
          <div>Has Password: {{ form.password ? '✓' : '✗' }}</div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
definePageMeta({
  layout: 'auth'
})

const { adminLogin, loading } = useAuth()
const router = useRouter()
const config = useRuntimeConfig()

// Import gambar
import logoImage from '~/assets/admin/Login-admin-assets.png'

const form = ref({
  email: '',
  password: ''
})

const errorMessage = ref('')
const errorDetails = ref('')
const successMessage = ref('')
const showDebug = ref(false)
const apiBase = config.public.apiBase

const handleImageError = (e) => {
  console.error('❌ Image failed to load:', e.target.src)
  // Fallback: tampilkan emoji jika gambar gagal
  e.target.style.display = 'none'
  e.target.parentElement.innerHTML = '<div class="text-9xl">🚌</div>'
}

const handleLogin = async () => {
  // Reset messages
  errorMessage.value = ''
  errorDetails.value = ''
  successMessage.value = ''

  // Validasi client-side
  if (!form.value.email || !form.value.password) {
    errorMessage.value = 'Email dan password harus diisi'
    return
  }

  console.log('🔑 Attempting admin login with:', {
    email: form.value.email,
    hasPassword: !!form.value.password
  })

  const result = await adminLogin(form.value)

  console.log('🔍 Login result:', result)

  if (result.success) {
    successMessage.value = 'Login berhasil! Mengalihkan...'
    
    console.log('✅ Login successful, user data:', result.data)
    
    // PENTING: Tunggu sebentar untuk memastikan session tersimpan
    await new Promise(resolve => setTimeout(resolve, 500))
    
    // Verifikasi auth sekali lagi sebelum redirect
    const { checkAuth, isLoggedIn, isAdmin } = useAuth()
    await checkAuth()
    
    console.log('🔍 After checkAuth - isLoggedIn:', isLoggedIn.value, 'isAdmin:', isAdmin.value)
    
    if (isLoggedIn.value && isAdmin.value) {
      console.log('✅ Auth verified, redirecting to /admin')
      
      // Redirect ke admin
      await navigateTo('/admin', { replace: true })
    } else {
      console.error('❌ Auth verification failed after login')
      errorMessage.value = 'Login berhasil tetapi verifikasi gagal. Coba refresh halaman.'
    }
  } else {
    // Handle error
    console.error('❌ Login failed:', result.error)
    
    errorMessage.value = result.error?.message || 'Login gagal'
    
    // Additional error details
    if (result.error?.status === 0) {
      errorDetails.value = 'Tidak dapat terhubung ke server. Pastikan backend berjalan di ' + apiBase
    } else if (result.error?.status === 401) {
      errorDetails.value = 'Email atau password salah, atau Anda bukan admin'
    } else if (result.error?.status === 403) {
      errorDetails.value = 'Akses ditolak. Hanya admin yang diizinkan'
    }
  }
}

// Keyboard shortcut untuk debug (Ctrl+D)
onMounted(async () => {
  // Check jika sudah login, langsung redirect
  const { checkAuth, isLoggedIn, isAdmin } = useAuth()
  
  console.log('🔍 Checking auth on mount...')
  await checkAuth()
  
  console.log('🔍 Mount check - isLoggedIn:', isLoggedIn.value, 'isAdmin:', isAdmin.value)
  
  if (isLoggedIn.value && isAdmin.value) {
    console.log('✅ Already logged in as admin, redirecting...')
    await navigateTo('/admin', { replace: true })
    return
  }
  
  const handleKeydown = (e) => {
    if (e.ctrlKey && e.key === 'd') {
      e.preventDefault()
      showDebug.value = !showDebug.value
    }
  }
  window.addEventListener('keydown', handleKeydown)
  
  onUnmounted(() => {
    window.removeEventListener('keydown', handleKeydown)
  })
})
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
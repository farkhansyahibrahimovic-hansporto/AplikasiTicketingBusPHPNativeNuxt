<template>
  <div class="min-h-screen relative bg-red-50 p-4 md:p-6 overflow-hidden">
    <!-- Abstract Background Elements -->
    <div class="absolute inset-0">
      <div class="w-full h-full bg-gradient-to-tr from-red-100 via-red-200 to-red-300 opacity-50"></div>
      <div class="absolute -top-20 -left-20 w-96 h-96 bg-red-400 rounded-full opacity-30 mix-blend-multiply"></div>
      <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-red-500 rounded-full opacity-30 mix-blend-multiply"></div>
      <div class="absolute top-1/3 right-1/4 w-80 h-80 bg-red-300 rounded-full opacity-20 mix-blend-multiply"></div>
    </div>

    <div class="max-w-4xl mx-auto space-y-6 relative z-10">
      <!-- Header -->
      <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div>
          <h1 class="text-3xl font-bold text-gray-800">Edit Pelanggan</h1>
          <p class="text-gray-500 mt-1">Perbarui informasi pelanggan</p>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-red-600"></div>
        <p class="text-gray-600 mt-4">Memuat data pelanggan...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="loadError" class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <svg class="w-16 h-16 text-red-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <p class="text-red-600 mb-4">{{ loadError }}</p>
        <button 
          @click="loadUser" 
          class="px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md inline-flex items-center gap-2"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
          </svg>
          Coba Lagi
        </button>
      </div>

      <!-- Form Card -->
      <div v-else class="bg-white rounded-xl shadow-sm p-8 border border-gray-100">
        <form @submit.prevent="handleSubmit" class="space-y-6">
          <!-- Nama -->
          <div class="form-group">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Nama Lengkap <span class="text-red-600">*</span>
            </label>
            <input 
              v-model="form.nama" 
              type="text" 
              class="w-full px-4 py-3 border-2 rounded-lg transition-colors focus:outline-none"
              :class="errors.nama ? 'border-red-500 focus:border-red-600' : 'border-gray-300 focus:border-red-500'"
              placeholder="Masukkan nama lengkap"
              required
            >
            <p v-if="errors.nama" class="mt-2 text-sm text-red-600">{{ errors.nama }}</p>
            <p class="mt-2 text-sm text-gray-500">Minimal 3 karakter, maksimal 100 karakter</p>
          </div>
          
          <!-- Email -->
          <div class="form-group">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Email <span class="text-red-600">*</span>
            </label>
            <input 
              v-model="form.email" 
              type="email" 
              class="w-full px-4 py-3 border-2 rounded-lg transition-colors focus:outline-none"
              :class="errors.email ? 'border-red-500 focus:border-red-600' : 'border-gray-300 focus:border-red-500'"
              placeholder="contoh@email.com"
              required
            >
            <p v-if="errors.email" class="mt-2 text-sm text-red-600">{{ errors.email }}</p>
            <p class="mt-2 text-sm text-gray-500">Email harus unik dan belum digunakan user lain</p>
          </div>

          <!-- Info Alert -->
          <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
            <div class="flex items-start">
              <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
              </svg>
              <div>
                <p class="font-semibold text-blue-800">Info</p>
                <p class="text-blue-700">Kosongkan password jika tidak ingin mengubahnya</p>
              </div>
            </div>
          </div>
          
          <!-- Password Row -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Password -->
            <div class="form-group">
              <label class="block text-sm font-semibold text-gray-700 mb-2">
                Password Baru (Opsional)
              </label>
              <div class="relative">
                <input 
                  v-model="form.password" 
                  :type="showPassword ? 'text' : 'password'" 
                  class="w-full px-4 py-3 pr-12 border-2 rounded-lg transition-colors focus:outline-none"
                  :class="errors.password ? 'border-red-500 focus:border-red-600' : 'border-gray-300 focus:border-red-500'"
                  placeholder="Masukkan password baru"
                >
                <button 
                  type="button" 
                  @click="showPassword = !showPassword"
                  class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700"
                >
                  <svg v-if="showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                  </svg>
                  <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                  </svg>
                </button>
              </div>
              <p v-if="errors.password" class="mt-2 text-sm text-red-600">{{ errors.password }}</p>
              <p class="mt-2 text-sm text-gray-500">Minimal 8 karakter, harus mengandung huruf dan angka</p>
              
              <!-- Password Strength Indicator -->
              <div v-if="form.password" class="mt-3">
                <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                  <div 
                    class="h-full transition-all duration-300"
                    :class="{
                      'bg-red-500': passwordStrength.class === 'weak',
                      'bg-yellow-500': passwordStrength.class === 'medium',
                      'bg-blue-500': passwordStrength.class === 'strong',
                      'bg-green-500': passwordStrength.class === 'very-strong'
                    }"
                    :style="{ width: passwordStrength.width }"
                  ></div>
                </div>
                <p 
                  class="mt-1 text-xs font-semibold"
                  :class="{
                    'text-red-600': passwordStrength.class === 'weak',
                    'text-yellow-600': passwordStrength.class === 'medium',
                    'text-blue-600': passwordStrength.class === 'strong',
                    'text-green-600': passwordStrength.class === 'very-strong'
                  }"
                >
                  {{ passwordStrength.text }}
                </p>
              </div>
            </div>
            
            <!-- Konfirmasi Password -->
            <div class="form-group">
              <label class="block text-sm font-semibold text-gray-700 mb-2">
                Konfirmasi Password Baru
              </label>
              <div class="relative">
                <input 
                  v-model="form.password_confirmation" 
                  :type="showPasswordConfirm ? 'text' : 'password'" 
                  class="w-full px-4 py-3 pr-12 border-2 rounded-lg transition-colors focus:outline-none"
                  :class="errors.password_confirmation ? 'border-red-500 focus:border-red-600' : 'border-gray-300 focus:border-red-500'"
                  placeholder="Ulangi password baru"
                >
                <button 
                  type="button" 
                  @click="showPasswordConfirm = !showPasswordConfirm"
                  class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700"
                >
                  <svg v-if="showPasswordConfirm" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                  </svg>
                  <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                  </svg>
                </button>
              </div>
              <p v-if="errors.password_confirmation" class="mt-2 text-sm text-red-600">{{ errors.password_confirmation }}</p>
              <div v-if="form.password && form.password_confirmation" class="mt-2 text-sm">
                <span v-if="form.password === form.password_confirmation" class="text-green-600 font-semibold flex items-center gap-1">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                  </svg>
                  Password cocok
                </span>
                <span v-else class="text-red-600 font-semibold flex items-center gap-1">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                  </svg>
                  Password tidak cocok
                </span>
              </div>
            </div>
          </div>
          
          <!-- Error Alert -->
          <div v-if="submitError" class="bg-red-50 border-l-4 border-red-500 p-4 rounded">
            <div class="flex items-start">
              <svg class="w-5 h-5 text-red-500 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
              </svg>
              <div>
                <p class="font-semibold text-red-800">Error</p>
                <p class="text-red-700">{{ submitError }}</p>
              </div>
            </div>
          </div>
          
          <!-- Action Buttons -->
          <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t-2 border-gray-200">
            <NuxtLink 
              to="/admin/users" 
              class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-medium text-center inline-flex items-center justify-center gap-2"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
              </svg>
              Kembali
            </NuxtLink>
            <button 
              type="submit" 
              class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md disabled:opacity-50 disabled:cursor-not-allowed inline-flex items-center justify-center gap-2 sm:ml-auto"
              :disabled="submitting || !isFormValid"
            >
              <svg v-if="!submitting" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
              </svg>
              <svg v-else class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              {{ submitting ? 'Menyimpan...' : 'Update Pelanggan' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Toast Notification Container -->
    <Teleport to="body">
      <div class="fixed top-4 right-4 z-[9999] space-y-3 max-w-md">
        <TransitionGroup name="toast">
          <div
            v-for="toast in toasts"
            :key="toast.id"
            class="toast-item rounded-xl shadow-2xl overflow-hidden backdrop-blur-sm border-2"
            :class="getToastClass(toast.type)"
          >
            <div class="relative p-4 pr-12">
              <div class="absolute inset-0 opacity-5">
                <div class="absolute inset-0" :class="getPatternClass(toast.type)"></div>
              </div>

              <div class="relative flex items-start gap-3">
                <div 
                  class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center animate-bounce-in"
                  :class="getIconBgClass(toast.type)"
                >
                  <svg 
                    v-if="toast.type === 'success'" 
                    class="w-6 h-6 text-white" 
                    fill="none" 
                    stroke="currentColor" 
                    viewBox="0 0 24 24"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                  </svg>
                  
                  <svg 
                    v-else-if="toast.type === 'error'" 
                    class="w-6 h-6 text-white" 
                    fill="none" 
                    stroke="currentColor" 
                    viewBox="0 0 24 24"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                  
                  <svg 
                    v-else 
                    class="w-6 h-6 text-white" 
                    fill="none" 
                    stroke="currentColor" 
                    viewBox="0 0 24 24"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>

                <div class="flex-1 pt-1">
                  <p class="font-bold text-gray-900 mb-0.5" :class="getTitleClass(toast.type)">
                    {{ toast.title }}
                  </p>
                  <p class="text-sm text-gray-700 leading-relaxed">
                    {{ toast.message }}
                  </p>
                </div>
              </div>

              <button
                @click="removeToast(toast.id)"
                class="absolute top-3 right-3 text-gray-400 hover:text-gray-700 transition-colors"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>

              <div class="absolute bottom-0 left-0 right-0 h-1 bg-black bg-opacity-10">
                <div 
                  class="h-full transition-all duration-100 ease-linear"
                  :class="getProgressClass(toast.type)"
                  :style="{ width: `${toast.progress}%` }"
                ></div>
              </div>
            </div>
          </div>
        </TransitionGroup>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'

definePageMeta({
  layout: 'admin',
  middleware: 'admin'
})

const api = useApi()
const router = useRouter()
const route = useRoute()

const userId = computed(() => route.params.id)

// State
const loading = ref(false)
const loadError = ref('')
const form = ref({
  nama: '',
  email: '',
  password: '',
  password_confirmation: ''
})
const errors = ref({})
const submitError = ref('')
const submitting = ref(false)
const showPassword = ref(false)
const showPasswordConfirm = ref(false)

// Toast notifications
const toasts = ref([])
let toastIdCounter = 0

// Computed
const isFormValid = computed(() => {
  const basicValid = form.value.nama && form.value.email
  
  if (form.value.password || form.value.password_confirmation) {
    return basicValid && form.value.password === form.value.password_confirmation
  }
  
  return basicValid
})

const passwordStrength = computed(() => {
  const password = form.value.password
  if (!password) return { width: '0%', class: '', text: '' }
  
  let strength = 0
  let text = 'Sangat Lemah'
  let className = 'weak'
  
  if (password.length >= 8) strength += 25
  if (password.length >= 12) strength += 15
  if (/[a-z]/.test(password)) strength += 15
  if (/[A-Z]/.test(password)) strength += 15
  if (/[0-9]/.test(password)) strength += 15
  if (/[^a-zA-Z0-9]/.test(password)) strength += 15
  
  if (strength >= 80) {
    text = 'Sangat Kuat'
    className = 'very-strong'
  } else if (strength >= 60) {
    text = 'Kuat'
    className = 'strong'
  } else if (strength >= 40) {
    text = 'Sedang'
    className = 'medium'
  } else if (strength >= 20) {
    text = 'Lemah'
    className = 'weak'
  }
  
  return { width: strength + '%', class: className, text: text }
})

// Toast Methods
const showToast = (type, title, message, duration = 4000) => {
  const id = ++toastIdCounter
  const toast = {
    id,
    type,
    title,
    message,
    progress: 100,
    intervalId: null
  }

  toasts.value.push(toast)

  const step = 100 / (duration / 100)
  toast.intervalId = setInterval(() => {
    toast.progress -= step
    if (toast.progress <= 0) {
      removeToast(id)
    }
  }, 100)

  setTimeout(() => {
    removeToast(id)
  }, duration)
}

const removeToast = (id) => {
  const index = toasts.value.findIndex(t => t.id === id)
  if (index !== -1) {
    const toast = toasts.value[index]
    if (toast.intervalId) {
      clearInterval(toast.intervalId)
    }
    toasts.value.splice(index, 1)
  }
}

const getToastClass = (type) => {
  switch (type) {
    case 'success':
      return 'bg-gradient-to-br from-emerald-50 to-green-100 border-emerald-300'
    case 'error':
      return 'bg-gradient-to-br from-red-50 to-rose-100 border-red-300'
    default:
      return 'bg-gradient-to-br from-blue-50 to-cyan-100 border-blue-300'
  }
}

const getIconBgClass = (type) => {
  switch (type) {
    case 'success':
      return 'bg-gradient-to-br from-emerald-500 to-green-600'
    case 'error':
      return 'bg-gradient-to-br from-red-500 to-rose-600'
    default:
      return 'bg-gradient-to-br from-blue-500 to-cyan-600'
  }
}

const getProgressClass = (type) => {
  switch (type) {
    case 'success':
      return 'bg-gradient-to-r from-emerald-500 to-green-600'
    case 'error':
      return 'bg-gradient-to-r from-red-500 to-rose-600'
    default:
      return 'bg-gradient-to-r from-blue-500 to-cyan-600'
  }
}

const getPatternClass = (type) => {
  switch (type) {
    case 'success':
      return 'bg-[radial-gradient(circle_at_50%_50%,_rgba(16,185,129,0.3)_0%,_transparent_50%)]'
    case 'error':
      return 'bg-[radial-gradient(circle_at_50%_50%,_rgba(239,68,68,0.3)_0%,_transparent_50%)]'
    default:
      return 'bg-[radial-gradient(circle_at_50%_50%,_rgba(59,130,246,0.3)_0%,_transparent_50%)]'
  }
}

const getTitleClass = (type) => {
  switch (type) {
    case 'success':
      return 'text-emerald-900'
    case 'error':
      return 'text-red-900'
    default:
      return 'text-blue-900'
  }
}

// Methods
const loadUser = async () => {
  loading.value = true
  loadError.value = ''
  
  try {
    const response = await api.get(`/users/get.php?id=${userId.value}`)
    
    if (response.success && response.data) {
      const data = response.data
      
      form.value = {
        nama: data.nama,
        email: data.email,
        password: '',
        password_confirmation: ''
      }
    } else {
      loadError.value = response.message || 'User tidak ditemukan'
    }
  } catch (err) {
    console.error('Error loading user:', err)
    loadError.value = err.message || 'Gagal memuat data user'
  } finally {
    loading.value = false
  }
}

const handleSubmit = async () => {
  errors.value = {}
  submitError.value = ''
  
  if (!form.value.nama || form.value.nama.length < 3) {
    errors.value.nama = 'Nama minimal 3 karakter'
  }
  
  if (!form.value.email) {
    errors.value.email = 'Email harus diisi'
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.value.email)) {
    errors.value.email = 'Format email tidak valid'
  }
  
  if (form.value.password) {
    if (form.value.password.length < 8) {
      errors.value.password = 'Password minimal 8 karakter'
    } else if (!/[A-Za-z]/.test(form.value.password) || !/[0-9]/.test(form.value.password)) {
      errors.value.password = 'Password harus mengandung huruf dan angka'
    }
    
    if (!form.value.password_confirmation) {
      errors.value.password_confirmation = 'Konfirmasi password harus diisi'
    } else if (form.value.password !== form.value.password_confirmation) {
      errors.value.password_confirmation = 'Password tidak cocok'
    }
  }
  
  if (Object.keys(errors.value).length > 0) {
    return
  }
  
  submitting.value = true
  
  try {
    const response = await api.put(`/users/update.php?id=${userId.value}`, form.value)
    
    if (response.success) {
      showToast('success', 'Berhasil', 'Data pelanggan berhasil diperbarui')
      setTimeout(() => {
        router.push('/admin/users')
      }, 1500)
    } else {
      if (response.errors && Array.isArray(response.errors)) {
        submitError.value = response.errors.join(', ')
      } else {
        submitError.value = response.message || 'Gagal memperbarui pelanggan'
      }
      showToast('error', 'Gagal', submitError.value)
    }
  } catch (err) {
    console.error('Error updating user:', err)
    
    if (err.errors && Array.isArray(err.errors)) {
      submitError.value = err.errors.join(', ')
    } else {
      submitError.value = err.message || 'Terjadi kesalahan saat memperbarui pelanggan'
    }
    showToast('error', 'Error', submitError.value)
  } finally {
    submitting.value = false
  }
}

// Lifecycle
onMounted(() => {
  loadUser()
})
</script>

<style scoped>
.toast-enter-active {
  animation: slideInRight 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.toast-leave-active {
  animation: slideOutRight 0.3s ease-in;
}

@keyframes slideInRight {
  from {
    transform: translateX(400px);
    opacity: 0;
  }
  to {
    transform: translateX(0);
    opacity: 1;
  }
}

@keyframes slideOutRight {
  from {
    transform: translateX(0);
    opacity: 1;
  }
  to {
    transform: translateX(400px);
    opacity: 0;
  }
}

@keyframes bounce-in {
  0% {
    transform: scale(0);
    opacity: 0;
  }
  50% {
    transform: scale(1.2);
  }
  100% {
    transform: scale(1);
    opacity: 1;
  }
}

.animate-bounce-in {
  animation: bounce-in 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.toast-item {
  min-width: 320px;
  max-width: 450px;
}
</style>
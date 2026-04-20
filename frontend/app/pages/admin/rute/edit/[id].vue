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
          <h1 class="text-3xl font-bold text-gray-800">Edit Rute</h1>
          <p class="text-gray-500 mt-1">Perbarui informasi rute</p>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-red-600"></div>
        <p class="text-gray-600 mt-4">Memuat data rute...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="loadError" class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <svg class="w-16 h-16 text-red-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <p class="text-red-600 mb-4">{{ loadError }}</p>
        <button 
          @click="loadRute" 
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
        <form @submit.prevent="submitForm" class="space-y-6">
          <!-- Usage Warning -->
          <div v-if="usageCount > 0" class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded">
            <div class="flex items-start">
              <svg class="w-5 h-5 text-yellow-500 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
              </svg>
              <div>
                <p class="font-semibold text-yellow-800">Perhatian!</p>
                <p class="text-yellow-700 text-sm mt-1">Rute ini digunakan dalam <strong>{{ usageCount }} jadwal</strong>. Perubahan akan mempengaruhi semua jadwal yang menggunakan rute ini.</p>
              </div>
            </div>
          </div>

          <!-- Info Alert -->
          <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
            <div class="flex items-start">
              <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
              </svg>
              <div>
                <p class="font-semibold text-blue-800">Info</p>
                <p class="text-blue-700 text-sm mt-1">ID Rute: #{{ route.params.id }}</p>
              </div>
            </div>
          </div>

          <!-- Form Grid -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Kota Asal -->
            <div class="form-group">
              <label for="kota_asal" class="block text-sm font-semibold text-gray-700 mb-2">
                Kota Asal <span class="text-red-600">*</span>
              </label>
              <input
                id="kota_asal"
                v-model="form.kota_asal"
                type="text"
                class="w-full px-4 py-3 border-2 rounded-lg transition-colors focus:outline-none"
                :class="errors.kota_asal ? 'border-red-500 focus:border-red-600' : 'border-gray-300 focus:border-red-500'"
                placeholder="Contoh: Jakarta"
                required
              >
              <div v-if="errors.kota_asal" class="mt-2 text-sm text-red-600 font-medium">
                {{ errors.kota_asal }}
              </div>
            </div>

            <!-- Kota Tujuan -->
            <div class="form-group">
              <label for="kota_tujuan" class="block text-sm font-semibold text-gray-700 mb-2">
                Kota Tujuan <span class="text-red-600">*</span>
              </label>
              <input
                id="kota_tujuan"
                v-model="form.kota_tujuan"
                type="text"
                class="w-full px-4 py-3 border-2 rounded-lg transition-colors focus:outline-none"
                :class="errors.kota_tujuan ? 'border-red-500 focus:border-red-600' : 'border-gray-300 focus:border-red-500'"
                placeholder="Contoh: Bandung"
                required
              >
              <div v-if="errors.kota_tujuan" class="mt-2 text-sm text-red-600 font-medium">
                {{ errors.kota_tujuan }}
              </div>
            </div>

            <!-- Jarak -->
            <div class="form-group">
              <label for="jarak_km" class="block text-sm font-semibold text-gray-700 mb-2">
                Jarak (km) <span class="text-red-600">*</span>
              </label>
              <input
                id="jarak_km"
                v-model.number="form.jarak_km"
                type="number"
                class="w-full px-4 py-3 border-2 rounded-lg transition-colors focus:outline-none"
                :class="errors.jarak_km ? 'border-red-500 focus:border-red-600' : 'border-gray-300 focus:border-red-500'"
                placeholder="Contoh: 150"
                min="1"
                required
              >
              <div v-if="errors.jarak_km" class="mt-2 text-sm text-red-600 font-medium">
                {{ errors.jarak_km }}
              </div>
              <p class="mt-2 text-sm text-gray-500 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Estimasi waktu: <strong class="text-gray-700">{{ estimatedTime }}</strong>
              </p>
            </div>

            <!-- Harga Dasar -->
            <div class="form-group">
              <label for="harga_dasar" class="block text-sm font-semibold text-gray-700 mb-2">
                Harga Dasar (Rp) <span class="text-red-600">*</span>
              </label>
              <input
                id="harga_dasar"
                v-model.number="form.harga_dasar"
                type="number"
                class="w-full px-4 py-3 border-2 rounded-lg transition-colors focus:outline-none"
                :class="errors.harga_dasar ? 'border-red-500 focus:border-red-600' : 'border-gray-300 focus:border-red-500'"
                placeholder="Contoh: 75000"
                min="1000"
                step="1000"
                required
              >
              <div v-if="errors.harga_dasar" class="mt-2 text-sm text-red-600 font-medium">
                {{ errors.harga_dasar }}
              </div>
              <p class="mt-2 text-sm text-gray-500 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Format: <strong class="text-gray-700">{{ formatRupiah(form.harga_dasar || 0) }}</strong>
              </p>
            </div>
          </div>

          <!-- Tips Box -->
          <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
            <div class="flex items-start">
              <svg class="w-5 h-5 text-green-500 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
              </svg>
              <div>
                <p class="font-semibold text-green-800">💡 Tips</p>
                <p class="text-green-700 text-sm mt-1">Pastikan untuk memeriksa kembali semua perubahan sebelum menyimpan, terutama jika rute ini sedang digunakan dalam jadwal aktif.</p>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t-2 border-gray-200">
            <NuxtLink 
              to="/admin/rute" 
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
              :disabled="submitting"
            >
              <svg v-if="!submitting" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
              </svg>
              <svg v-else class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              {{ submitting ? 'Menyimpan...' : 'Simpan Perubahan' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'

definePageMeta({
  layout: 'admin',
  middleware: 'admin'
})

const route = useRoute()
const router = useRouter()
const api = useApi()

// State
const form = ref({
  kota_asal: '',
  kota_tujuan: '',
  jarak_km: null,
  harga_dasar: null
})

const errors = ref({})
const loading = ref(false)
const loadError = ref(null)
const submitting = ref(false)
const usageCount = ref(0)

// Computed
const estimatedTime = computed(() => {
  if (!form.value.jarak_km || form.value.jarak_km <= 0) {
    return '-'
  }
  
  const avgSpeed = 60 // km/h
  const hours = form.value.jarak_km / avgSpeed
  const h = Math.floor(hours)
  const m = Math.round((hours - h) * 60)
  
  if (h > 0 && m > 0) {
    return `${h} jam ${m} menit`
  } else if (h > 0) {
    return `${h} jam`
  } else {
    return `${m} menit`
  }
})

// Methods
const formatRupiah = (amount) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount)
}

const loadRute = async () => {
  loading.value = true
  loadError.value = null
  
  try {
    const id = route.params.id
    const response = await api.get(`/rute/detail.php?id=${id}`)
    
    if (response.success) {
      form.value = {
        kota_asal: response.data.kota_asal,
        kota_tujuan: response.data.kota_tujuan,
        jarak_km: response.data.jarak_km,
        harga_dasar: response.data.harga_dasar
      }
      usageCount.value = response.data.usage_count || 0
    } else {
      loadError.value = response.message || 'Gagal memuat data'
    }
  } catch (err) {
    console.error('Error loading rute:', err)
    loadError.value = err.message || 'Terjadi kesalahan saat memuat data'
  } finally {
    loading.value = false
  }
}

const validateForm = () => {
  errors.value = {}
  
  if (!form.value.kota_asal.trim()) {
    errors.value.kota_asal = 'Kota asal harus diisi'
  }
  
  if (!form.value.kota_tujuan.trim()) {
    errors.value.kota_tujuan = 'Kota tujuan harus diisi'
  }
  
  if (!form.value.jarak_km || form.value.jarak_km <= 0) {
    errors.value.jarak_km = 'Jarak harus lebih dari 0'
  }
  
  if (!form.value.harga_dasar || form.value.harga_dasar <= 0) {
    errors.value.harga_dasar = 'Harga dasar harus lebih dari 0'
  }
  
  return Object.keys(errors.value).length === 0
}

const submitForm = async () => {
  if (!validateForm()) {
    return
  }
  
  // Confirmation if used in schedules
  if (usageCount.value > 0) {
    const confirmed = confirm(
      `Rute ini digunakan dalam ${usageCount.value} jadwal. Apakah Anda yakin ingin melanjutkan?`
    )
    if (!confirmed) return
  }
  
  submitting.value = true
  
  try {
    const id = route.params.id
    const payload = {
      id: parseInt(id),
      ...form.value
    }
    
    const response = await api.put('/rute/update.php', payload)
    
    if (response.success) {
      alert('✅ Rute berhasil diupdate!')
      router.push('/admin/rute')
    } else {
      if (response.errors && response.errors.length > 0) {
        alert('❌ ' + response.errors.join('\n'))
      } else {
        alert('❌ ' + (response.message || 'Gagal mengupdate rute'))
      }
    }
  } catch (error) {
    console.error('Error:', error)
    if (error.errors && error.errors.length > 0) {
      alert('❌ ' + error.errors.join('\n'))
    } else {
      alert('❌ ' + (error.message || 'Terjadi kesalahan saat menyimpan data'))
    }
  } finally {
    submitting.value = false
  }
}

// Lifecycle
onMounted(() => {
  loadRute()
})
</script>
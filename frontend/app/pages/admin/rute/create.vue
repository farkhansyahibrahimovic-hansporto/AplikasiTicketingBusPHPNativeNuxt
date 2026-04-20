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
          <h1 class="text-3xl font-bold text-gray-800">Tambah Rute Baru</h1>
          <p class="text-gray-500 mt-1">Tambahkan rute baru ke sistem</p>
        </div>
      </div>

      <!-- Form Card -->
      <div class="bg-white rounded-xl shadow-sm p-8 border border-gray-100">
        <form @submit.prevent="submitForm" class="space-y-6">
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

          <!-- Info Box -->
          <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
            <div class="flex items-start">
              <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
              </svg>
              <div>
                <p class="font-semibold text-blue-800 mb-2">📝 Catatan Penting</p>
                <ul class="space-y-1 text-sm text-blue-700">
                  <li class="flex items-start gap-2">
                    <span class="mt-0.5">•</span>
                    <span>Semua field bertanda <span class="text-red-600 font-semibold">*</span> wajib diisi</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <span class="mt-0.5">•</span>
                    <span>Harga dasar akan ditambah dengan harga kelas bus saat pemesanan</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <span class="mt-0.5">•</span>
                    <span>Estimasi waktu dihitung berdasarkan kecepatan rata-rata 60 km/jam</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <span class="mt-0.5">•</span>
                    <span>Pastikan data yang diinput sudah benar sebelum menyimpan</span>
                  </li>
                </ul>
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
              type="button" 
              @click="resetForm"
              class="px-6 py-3 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors font-medium shadow-md disabled:opacity-50 disabled:cursor-not-allowed inline-flex items-center justify-center gap-2"
              :disabled="submitting"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
              </svg>
              Reset Form
            </button>
            <button 
              type="submit" 
              class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md disabled:opacity-50 disabled:cursor-not-allowed inline-flex items-center justify-center gap-2 sm:ml-auto"
              :disabled="submitting"
            >
              <svg v-if="!submitting" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
              </svg>
              <svg v-else class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              {{ submitting ? 'Menyimpan...' : 'Simpan Data' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'

definePageMeta({
  layout: 'admin',
  middleware: 'admin'
})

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
const submitting = ref(false)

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
  
  submitting.value = true
  
  try {
    const response = await api.post('/rute/create.php', form.value)
    
    if (response.success) {
      alert('✅ Rute berhasil ditambahkan!')
      router.push('/admin/rute')
    } else {
      if (response.errors && response.errors.length > 0) {
        alert('❌ ' + response.errors.join('\n'))
      } else {
        alert('❌ ' + (response.message || 'Gagal menambahkan rute'))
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

const resetForm = () => {
  if (confirm('Apakah Anda yakin ingin mereset form? Semua data akan hilang.')) {
    form.value = {
      kota_asal: '',
      kota_tujuan: '',
      jarak_km: null,
      harga_dasar: null
    }
    errors.value = {}
  }
}
</script>
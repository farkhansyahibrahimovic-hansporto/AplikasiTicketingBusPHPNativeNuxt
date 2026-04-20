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
          <h1 class="text-3xl font-bold text-gray-800">Edit Jadwal</h1>
          <p class="text-gray-500 mt-1">Perbarui informasi jadwal keberangkatan</p>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-red-600"></div>
        <p class="text-gray-600 mt-4">Memuat data jadwal...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="loadError" class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <svg class="w-16 h-16 text-red-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <p class="text-red-600 mb-4">{{ loadError }}</p>
        <button 
          @click="loadJadwal" 
          class="px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md inline-flex items-center gap-2"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
          </svg>
          Coba Lagi
        </button>
      </div>

      <!-- Error Alert -->
      <div v-else-if="submitError" class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
        <div class="bg-red-600 p-4">
          <div class="flex items-start gap-3 text-white">
            <svg class="w-6 h-6 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
            </svg>
            <div class="flex-1">
              <p class="font-semibold">Error!</p>
              <p class="text-sm opacity-90 mt-1">{{ submitError }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Form Card -->
      <div v-else class="bg-white rounded-xl shadow-sm p-8 border border-gray-100">
        <form @submit.prevent="handleSubmit" class="space-y-6">
          <!-- Info Alert -->
          <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
            <div class="flex items-start">
              <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
              </svg>
              <div>
                <p class="font-semibold text-blue-800">Info</p>
                <p class="text-blue-700 text-sm mt-1">ID Jadwal: #{{ jadwalId }}</p>
              </div>
            </div>
          </div>

          <!-- Bus Selection -->
          <div class="form-group">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Bus <span class="text-red-600">*</span>
            </label>
            <select 
              v-model="form.bus_id" 
              class="w-full px-4 py-3 border-2 rounded-lg transition-colors focus:outline-none"
              :class="errors.bus_id ? 'border-red-500 focus:border-red-600' : 'border-gray-300 focus:border-red-500'"
              required
            >
              <option value="">-- Pilih Bus --</option>
              <option v-for="bus in buses" :key="bus.id" :value="bus.id">
                {{ bus.label }}
              </option>
            </select>
            <div v-if="errors.bus_id" class="mt-2 text-sm text-red-600 font-medium">
              {{ errors.bus_id }}
            </div>
            <div v-if="selectedBus" class="mt-2 text-sm text-gray-500 flex items-center gap-2">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
              Kapasitas: <strong class="text-gray-700">{{ selectedBus.kapasitas }} penumpang</strong>
            </div>
          </div>

          <!-- Route Selection -->
          <div class="form-group">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Rute <span class="text-red-600">*</span>
            </label>
            <select 
              v-model="form.rute_id" 
              class="w-full px-4 py-3 border-2 rounded-lg transition-colors focus:outline-none"
              :class="errors.rute_id ? 'border-red-500 focus:border-red-600' : 'border-gray-300 focus:border-red-500'"
              required
            >
              <option value="">-- Pilih Rute --</option>
              <option v-for="rute in rutes" :key="rute.id" :value="rute.id">
                {{ rute.label }}
              </option>
            </select>
            <div v-if="errors.rute_id" class="mt-2 text-sm text-red-600 font-medium">
              {{ errors.rute_id }}
            </div>
            <div v-if="selectedRute" class="mt-2 text-sm text-gray-500 flex items-center gap-2">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              Harga Dasar: <strong class="text-gray-700">{{ formatRupiah(selectedRute.harga_dasar) }}</strong>
            </div>
          </div>

          <!-- Date and Time -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="form-group">
              <label class="block text-sm font-semibold text-gray-700 mb-2">
                Tanggal Berangkat <span class="text-red-600">*</span>
              </label>
              <input 
                v-model="form.tanggal_berangkat" 
                type="date" 
                class="w-full px-4 py-3 border-2 rounded-lg transition-colors focus:outline-none"
                :class="errors.tanggal_berangkat ? 'border-red-500 focus:border-red-600' : 'border-gray-300 focus:border-red-500'"
                :min="minDate"
                required
              >
              <div v-if="errors.tanggal_berangkat" class="mt-2 text-sm text-red-600 font-medium">
                {{ errors.tanggal_berangkat }}
              </div>
            </div>

            <div class="form-group">
              <label class="block text-sm font-semibold text-gray-700 mb-2">
                Jam Berangkat <span class="text-red-600">*</span>
              </label>
              <input 
                v-model="form.jam_berangkat" 
                type="time" 
                class="w-full px-4 py-3 border-2 rounded-lg transition-colors focus:outline-none"
                :class="errors.jam_berangkat ? 'border-red-500 focus:border-red-600' : 'border-gray-300 focus:border-red-500'"
                required
              >
              <div v-if="errors.jam_berangkat" class="mt-2 text-sm text-red-600 font-medium">
                {{ errors.jam_berangkat }}
              </div>
            </div>
          </div>

          <!-- Ticket Price -->
          <div class="form-group">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Harga Tiket <span class="text-red-600">*</span>
            </label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <span class="text-gray-500 font-medium">Rp</span>
              </div>
              <input 
                v-model.number="form.harga_tiket" 
                type="number" 
                class="w-full pl-12 pr-4 py-3 border-2 rounded-lg transition-colors focus:outline-none"
                :class="errors.harga_tiket ? 'border-red-500 focus:border-red-600' : 'border-gray-300 focus:border-red-500'"
                placeholder="Masukkan harga tiket"
                min="0"
                step="1000"
                required
              >
            </div>
            <div v-if="errors.harga_tiket" class="mt-2 text-sm text-red-600 font-medium">
              {{ errors.harga_tiket }}
            </div>
            <div v-if="form.harga_tiket" class="mt-2 text-sm text-gray-500 flex items-center gap-2">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 8h6m-5 0a3 3 0 110 6H9l3 3m-3-6h6m6 1a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              Format: <strong class="text-gray-700">{{ formatRupiah(form.harga_tiket) }}</strong>
            </div>
          </div>

          <!-- Preview Card -->
          <div v-if="isFormValid" class="bg-gradient-to-r from-purple-500 to-purple-700 text-white p-6 rounded-xl shadow-lg">
            <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              Preview Jadwal
            </h3>
            <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-lg p-4 space-y-3">
              <div class="flex justify-between items-center">
                <span class="opacity-90">Bus:</span>
                <span class="font-semibold">{{ selectedBus?.nama_bus }} ({{ selectedBus?.nama_kelas }})</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="opacity-90">Rute:</span>
                <span class="font-semibold">{{ selectedRute?.kota_asal }} → {{ selectedRute?.kota_tujuan }}</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="opacity-90">Jarak:</span>
                <span class="font-semibold">{{ selectedRute?.jarak_km }} km</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="opacity-90">Keberangkatan:</span>
                <span class="font-semibold">{{ formatDate(form.tanggal_berangkat) }} pukul {{ form.jam_berangkat }}</span>
              </div>
              <div class="flex justify-between items-center pt-3 border-t border-white border-opacity-20">
                <span class="opacity-90">Harga Tiket:</span>
                <span class="font-bold text-xl text-yellow-300">{{ formatRupiah(form.harga_tiket) }}</span>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t-2 border-gray-200">
            <NuxtLink 
              to="/admin/jadwal" 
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
              {{ submitting ? 'Menyimpan...' : 'Update Jadwal' }}
            </button>
          </div>
        </form>
      </div>
    </div>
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

// Get ID from route params
const jadwalId = computed(() => route.params.id)

// State
const loading = ref(false)
const loadError = ref('')
const buses = ref([])
const rutes = ref([])
const form = ref({
  bus_id: '',
  rute_id: '',
  tanggal_berangkat: '',
  jam_berangkat: '',
  harga_tiket: ''
})
const errors = ref({})
const submitError = ref('')
const submitting = ref(false)

// Computed
const minDate = computed(() => {
  const today = new Date()
  return today.toISOString().split('T')[0]
})

const selectedBus = computed(() => {
  return buses.value.find(b => b.id === parseInt(form.value.bus_id))
})

const selectedRute = computed(() => {
  return rutes.value.find(r => r.id === parseInt(form.value.rute_id))
})

const isFormValid = computed(() => {
  return form.value.bus_id && 
         form.value.rute_id && 
         form.value.tanggal_berangkat && 
         form.value.jam_berangkat && 
         form.value.harga_tiket
})

// Methods
const loadOptions = async () => {
  try {
    const response = await api.get('/jadwal/options.php')
    
    if (response.success) {
      buses.value = response.data.buses || []
      rutes.value = response.data.rutes || []
    }
  } catch (err) {
    console.error('Error loading options:', err)
  }
}

const loadJadwal = async () => {
  loading.value = true
  loadError.value = ''
  
  try {
    // Load options first
    await loadOptions()
    
    // Load jadwal data
    const response = await api.get(`/jadwal/get.php?id=${jadwalId.value}`)
    
    if (response.success && response.data) {
      const data = response.data
      
      form.value = {
        bus_id: data.bus_id,
        rute_id: data.rute_id,
        tanggal_berangkat: data.tanggal_berangkat,
        jam_berangkat: data.jam_berangkat,
        harga_tiket: data.harga_tiket
      }
    } else {
      loadError.value = response.message || 'Jadwal tidak ditemukan'
    }
  } catch (err) {
    console.error('Error loading jadwal:', err)
    loadError.value = err.message || 'Gagal memuat data jadwal'
  } finally {
    loading.value = false
  }
}

const handleSubmit = async () => {
  // Reset errors
  errors.value = {}
  submitError.value = ''
  
  // Client-side validation
  if (!form.value.bus_id) {
    errors.value.bus_id = 'Bus harus dipilih'
  }
  
  if (!form.value.rute_id) {
    errors.value.rute_id = 'Rute harus dipilih'
  }
  
  if (!form.value.tanggal_berangkat) {
    errors.value.tanggal_berangkat = 'Tanggal berangkat harus diisi'
  }
  
  if (!form.value.jam_berangkat) {
    errors.value.jam_berangkat = 'Jam berangkat harus diisi'
  }
  
  if (!form.value.harga_tiket || form.value.harga_tiket <= 0) {
    errors.value.harga_tiket = 'Harga tiket harus diisi dengan nilai positif'
  }
  
  if (Object.keys(errors.value).length > 0) {
    return
  }
  
  submitting.value = true
  
  try {
    const response = await api.put(`/jadwal/update.php?id=${jadwalId.value}`, form.value)
    
    if (response.success) {
      alert('✅ Jadwal berhasil diperbarui!')
      router.push('/admin/jadwal')
    } else {
      if (response.errors && Array.isArray(response.errors)) {
        submitError.value = response.errors.join(', ')
      } else {
        submitError.value = response.message || 'Gagal memperbarui jadwal'
      }
    }
  } catch (err) {
    console.error('Error updating jadwal:', err)
    
    if (err.errors && Array.isArray(err.errors)) {
      submitError.value = err.errors.join(', ')
    } else {
      submitError.value = err.message || 'Terjadi kesalahan saat memperbarui jadwal'
    }
  } finally {
    submitting.value = false
  }
}

const formatRupiah = (amount) => {
  if (!amount) return 'Rp 0'
  return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')
}

const formatDate = (dateStr) => {
  if (!dateStr) return ''
  const date = new Date(dateStr)
  const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }
  return date.toLocaleDateString('id-ID', options)
}

// Lifecycle
onMounted(() => {
  loadJadwal()
})
</script>
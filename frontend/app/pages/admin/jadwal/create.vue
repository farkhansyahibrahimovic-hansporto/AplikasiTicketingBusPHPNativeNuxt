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
          <h1 class="text-3xl font-bold text-gray-800">Tambah Jadwal Baru</h1>
          <p class="text-gray-500 mt-1">Tambahkan jadwal keberangkatan baru</p>
        </div>
      </div>

      <!-- Error Alert -->
      <div v-if="submitError" class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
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

      <!-- Bus Conflict Warning -->
      <div v-if="busConflict" class="bg-white rounded-xl shadow-sm overflow-hidden border border-orange-300">
        <div class="bg-orange-500 p-4">
          <div class="flex items-start gap-3 text-white">
            <svg class="w-6 h-6 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
            </svg>
            <div class="flex-1">
              <p class="font-semibold">⚠️ Konflik Jadwal Bus!</p>
              <p class="text-sm opacity-90 mt-1">{{ busConflict.message }}</p>
              <div class="mt-3 p-3 bg-white bg-opacity-20 rounded-lg text-black">
  <p class="text-sm">
    <strong>Bus:</strong>
    {{ busConflict.conflict.nama_bus }} ({{ busConflict.conflict.nomor_polisi }})
  </p>
  <p class="text-sm">
    <strong>Jadwal Bentrok:</strong>
    {{ busConflict.conflict.rute }}
  </p>
  <p class="text-sm">
    <strong>Waktu:</strong>
    {{ busConflict.conflict.tanggal_berangkat }}
    {{ busConflict.conflict.jam_berangkat }}
  </p>
</div>

            </div>
          </div>
        </div>
      </div>

      <!-- Form Card -->
      <div class="bg-white rounded-xl shadow-sm p-8 border border-gray-100">
        <form @submit.prevent="handleSubmit" class="space-y-6">
          <!-- Bus Selection -->
          <div class="form-group">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Bus <span class="text-red-600">*</span>
            </label>
            <select 
              v-model="form.bus_id" 
              @change="checkBusAvailability"
              class="w-full px-4 py-3 border-2 rounded-lg transition-colors focus:outline-none"
              :class="errors.bus_id ? 'border-red-500 focus:border-red-600' : 'border-gray-300 focus:border-red-500'"
              :disabled="checkingAvailability"
              required
            >
              <option value="">-- Pilih Bus --</option>
              <option v-for="bus in buses" :key="bus.id" :value="bus.id">
                {{ bus.label }}
              </option>
            </select>
            <div v-if="checkingAvailability" class="mt-2 text-sm text-blue-600 flex items-center gap-2">
              <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              Mengecek ketersediaan bus...
            </div>
            <div v-if="errors.bus_id" class="mt-2 text-sm text-red-600 font-medium">
              {{ errors.bus_id }}
            </div>
            <div v-if="selectedBus" class="mt-3 p-3 bg-blue-50 border border-blue-200 rounded-lg">
              <div class="flex items-center gap-2 text-sm text-blue-800 mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <strong>Informasi Bus</strong>
              </div>
              <div class="space-y-1 text-sm text-gray-700">
                <div class="flex justify-between">
                  <span>Kapasitas:</span>
                  <strong>{{ selectedBus.kapasitas }} penumpang</strong>
                </div>
                <div class="flex justify-between">
                  <span>Kelas:</span>
                  <strong>{{ selectedBus.nama_kelas }}</strong>
                </div>
                <div class="flex justify-between border-t border-blue-200 pt-2 mt-2">
                  <span>Harga Tambahan Kelas:</span>
                  <strong class="text-blue-700">{{ formatRupiah(selectedBus.harga_tambahan) }}</strong>
                </div>
              </div>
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
            <div v-if="selectedRute" class="mt-3 p-3 bg-green-50 border border-green-200 rounded-lg">
              <div class="flex items-center gap-2 text-sm text-green-800 mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <strong>Informasi Rute</strong>
              </div>
              <div class="space-y-1 text-sm text-gray-700">
                <div class="flex justify-between">
                  <span>Jarak:</span>
                  <strong>{{ selectedRute.jarak_km }} km</strong>
                </div>
                <div class="flex justify-between border-t border-green-200 pt-2 mt-2">
                  <span>Harga Dasar Rute:</span>
                  <strong class="text-green-700">{{ formatRupiah(selectedRute.harga_dasar) }}</strong>
                </div>
              </div>
            </div>
          </div>

          <!-- Price Calculation Info -->
          <div v-if="selectedBus && selectedRute" class="bg-gradient-to-r from-amber-50 to-yellow-50 border-2 border-amber-300 rounded-xl p-5 shadow-sm">
            <div class="flex items-start gap-3">
              <svg class="w-6 h-6 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
              </svg>
              <div class="flex-1">
                <h3 class="font-bold text-amber-900 mb-3">💰 Perhitungan Harga Tiket</h3>
                <div class="space-y-2 text-sm">
                  <div class="flex justify-between items-center">
                    <span class="text-amber-800">Harga Dasar Rute:</span>
                    <span class="font-semibold text-amber-900">{{ formatRupiah(selectedRute.harga_dasar) }}</span>
                  </div>
                  <div class="flex justify-between items-center">
                    <span class="text-amber-800">Harga Tambahan Kelas:</span>
                    <span class="font-semibold text-amber-900">{{ formatRupiah(selectedBus.harga_tambahan) }}</span>
                  </div>
                  <div class="border-t-2 border-amber-300 pt-2 mt-2"></div>
                  <div class="flex justify-between items-center">
                    <span class="font-bold text-amber-900">Harga Minimum:</span>
                    <span class="font-bold text-lg text-amber-600">{{ formatRupiah(minimumPrice) }}</span>
                  </div>
                </div>
                <div class="mt-3 p-2 bg-amber-100 rounded-lg">
                  <p class="text-xs text-amber-800">
                    ℹ️ <strong>Catatan:</strong> Harga tiket yang Anda masukkan harus minimal sebesar harga minimum di atas.
                  </p>
                </div>
              </div>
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
                @change="checkBusAvailability"
                type="date" 
                class="w-full px-4 py-3 border-2 rounded-lg transition-colors focus:outline-none"
                :class="errors.tanggal_berangkat ? 'border-red-500 focus:border-red-600' : 'border-gray-300 focus:border-red-500'"
                :min="minDate"
                :disabled="checkingAvailability"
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
                @change="checkBusAvailability"
                type="time" 
                class="w-full px-4 py-3 border-2 rounded-lg transition-colors focus:outline-none"
                :class="errors.jam_berangkat ? 'border-red-500 focus:border-red-600' : 'border-gray-300 focus:border-red-500'"
                :disabled="checkingAvailability"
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
                :min="minimumPrice"
                step="1000"
                required
              >
            </div>
            <div v-if="errors.harga_tiket" class="mt-2 text-sm text-red-600 font-medium">
              {{ errors.harga_tiket }}
            </div>
            <div v-if="minimumPrice > 0" class="mt-2 text-sm text-gray-600 flex items-center gap-2">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              Harga minimum: <strong class="text-amber-600">{{ formatRupiah(minimumPrice) }}</strong>
            </div>
            <div v-if="form.harga_tiket" class="mt-2 text-sm text-gray-500 flex items-center gap-2">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 8h6m-5 0a3 3 0 110 6H9l3 3m-3-6h6m6 1a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              Format: <strong class="text-gray-700">{{ formatRupiah(form.harga_tiket) }}</strong>
            </div>
          </div>

          <!-- Preview Card -->
          <div v-if="isFormValid && !busConflict" class="bg-gradient-to-r from-purple-500 to-purple-700 text-white p-6 rounded-xl shadow-lg">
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
              :disabled="submitting || !isFormValid || busConflict !== null || checkingAvailability"
            >
              <svg v-if="!submitting" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
              </svg>
              <svg v-else class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              {{ submitting ? 'Menyimpan...' : 'Simpan Jadwal' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { useRouter } from 'vue-router'

definePageMeta({
  layout: 'admin',
  middleware: 'admin'
})

const api = useApi()
const router = useRouter()

// State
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
const checkingAvailability = ref(false)
const busConflict = ref(null)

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

const minimumPrice = computed(() => {
  if (!selectedBus.value || !selectedRute.value) return 0
  return selectedRute.value.harga_dasar + selectedBus.value.harga_tambahan
})

const isFormValid = computed(() => {
  return form.value.bus_id && 
         form.value.rute_id && 
         form.value.tanggal_berangkat && 
         form.value.jam_berangkat && 
         form.value.harga_tiket
})

// Watch untuk auto-set harga minimum
watch([() => form.value.bus_id, () => form.value.rute_id], () => {
  if (minimumPrice.value > 0 && (!form.value.harga_tiket || form.value.harga_tiket < minimumPrice.value)) {
    form.value.harga_tiket = minimumPrice.value
  }
})

// Methods
const loadOptions = async () => {
  try {
    const response = await api.get('/jadwal/options.php')
    
    if (response.success) {
      buses.value = response.data.buses || []
      rutes.value = response.data.rutes || []
    } else {
      alert('❌ Gagal memuat data dropdown')
    }
  } catch (err) {
    console.error('Error loading options:', err)
    alert('❌ ' + (err.message || 'Gagal memuat data dropdown'))
  }
}

const checkBusAvailability = async () => {
  // Reset conflict
  busConflict.value = null
  
  // Check if all required fields are filled
  if (!form.value.bus_id || !form.value.tanggal_berangkat || !form.value.jam_berangkat) {
    return
  }
  
  checkingAvailability.value = true
  
  try {
    const params = new URLSearchParams({
      bus_id: form.value.bus_id,
      tanggal: form.value.tanggal_berangkat,
      jam: form.value.jam_berangkat
    })
    
    const response = await api.get(`/jadwal/check-bus-availability.php?${params}`)
    
    if (response.success && !response.available) {
      busConflict.value = response
    }
  } catch (err) {
    console.error('Error checking bus availability:', err)
  } finally {
    checkingAvailability.value = false
  }
}

const handleSubmit = async () => {
  // Reset errors
  errors.value = {}
  submitError.value = ''
  
  // Check if there's bus conflict
  if (busConflict.value) {
    submitError.value = 'Bus sudah terjadwal pada tanggal dan jam yang sama. Silakan pilih bus lain atau ubah waktu keberangkatan.'
    return
  }
  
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
  } else if (form.value.harga_tiket < minimumPrice.value) {
    errors.value.harga_tiket = `Harga tiket minimal ${formatRupiah(minimumPrice.value)}`
  }
  
  if (Object.keys(errors.value).length > 0) {
    return
  }
  
  submitting.value = true
  
  try {
    const response = await api.post('/jadwal/create.php', form.value)
    
    if (response.success) {
      alert('✅ Jadwal berhasil ditambahkan!')
      router.push('/admin/jadwal')
    } else {
      if (response.errors && Array.isArray(response.errors)) {
        submitError.value = response.errors.join(', ')
      } else {
        submitError.value = response.message || 'Gagal menambahkan jadwal'
      }
    }
  } catch (err) {
    console.error('Error creating jadwal:', err)
    
    if (err.errors && Array.isArray(err.errors)) {
      submitError.value = err.errors.join(', ')
    } else {
      submitError.value = err.message || 'Terjadi kesalahan saat menambahkan jadwal'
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
  loadOptions()
})
</script>
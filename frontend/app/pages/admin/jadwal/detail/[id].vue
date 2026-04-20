<template>
  <div class="min-h-screen relative bg-red-50 p-4 md:p-6 overflow-hidden">
    <!-- Abstract Background Elements -->
    <div class="absolute inset-0">
      <div class="w-full h-full bg-gradient-to-tr from-red-100 via-red-200 to-red-300 opacity-50"></div>
      <div class="absolute -top-20 -left-20 w-96 h-96 bg-red-400 rounded-full opacity-30 mix-blend-multiply"></div>
      <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-red-500 rounded-full opacity-30 mix-blend-multiply"></div>
    </div>

    <div class="max-w-5xl mx-auto space-y-6 relative z-10">
      <!-- Header -->
      <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center gap-4">
          <NuxtLink 
            to="/admin/jadwal" 
            class="p-2 hover:bg-gray-100 rounded-lg transition-colors"
          >
            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
          </NuxtLink>
          <div>
            <h1 class="text-3xl font-bold text-gray-800">Detail Jadwal</h1>
            <p class="text-gray-500 mt-1">Informasi lengkap jadwal keberangkatan</p>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-red-600"></div>
        <p class="text-gray-600 mt-4">Memuat data...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <svg class="w-16 h-16 text-red-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <p class="text-red-600 mb-4">{{ error }}</p>
        <NuxtLink 
          to="/admin/jadwal" 
          class="px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md inline-block"
        >
          Kembali
        </NuxtLink>
      </div>

      <!-- Detail Content -->
      <div v-else-if="jadwal" class="space-y-6">
        <!-- Main Info Card -->
        <div class="bg-gradient-to-r from-red-600 to-red-700 text-white rounded-xl shadow-lg p-8">
          <div class="flex items-center justify-between mb-6">
            <div>
              <p class="text-red-100 text-sm mb-1">ID Jadwal</p>
              <p class="text-3xl font-bold">#{{ jadwal.id }}</p>
            </div>
            <div class="text-right">
              <p class="text-red-100 text-sm mb-1">Harga Tiket</p>
              <p class="text-3xl font-bold">{{ jadwal.harga_tiket_formatted }}</p>
            </div>
          </div>
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <p class="text-red-100 text-sm mb-2">🚌 Informasi Bus</p>
              <p class="text-xl font-bold mb-1">{{ jadwal.bus.nama }}</p>
              <div class="flex gap-2 items-center">
                <span class="px-3 py-1 bg-white bg-opacity-20 rounded-full text-sm">{{ jadwal.bus.kelas }}</span>
                <span class="text-red-100">{{ jadwal.bus.nomor_polisi }}</span>
              </div>
            </div>
            
            <div>
              <p class="text-red-100 text-sm mb-2">🚏 Rute Perjalanan</p>
              <p class="text-xl font-bold mb-1">{{ jadwal.rute.kota_asal }} → {{ jadwal.rute.kota_tujuan }}</p>
              <p class="text-red-100">{{ jadwal.rute.jarak_km }} km • {{ jadwal.rute.estimasi_waktu }}</p>
            </div>
          </div>

          <div class="mt-6 pt-6 border-t border-white border-opacity-20">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                  📅
                </div>
                <div>
                  <p class="text-red-100 text-sm">Tanggal Berangkat</p>
                  <p class="font-bold text-lg">{{ jadwal.tanggal_berangkat_formatted }}</p>
                </div>
              </div>
              
              <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                  🕐
                </div>
                <div>
                  <p class="text-red-100 text-sm">Jam Keberangkatan</p>
                  <p class="font-bold text-lg">{{ jadwal.jam_berangkat_formatted }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Ketersediaan Kursi -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
          <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            Ketersediaan Kursi
          </h2>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-blue-50 rounded-lg p-4 border-2 border-blue-200">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm text-blue-600 font-medium mb-1">Kapasitas Total</p>
                  <p class="text-3xl font-bold text-blue-700">{{ jadwal.ketersediaan.kapasitas }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-200 rounded-full flex items-center justify-center text-2xl">
                  🚌
                </div>
              </div>
            </div>

            <div class="bg-green-50 rounded-lg p-4 border-2 border-green-200">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm text-green-600 font-medium mb-1">Kursi Tersedia</p>
                  <p class="text-3xl font-bold text-green-700">{{ jadwal.ketersediaan.kursi_tersisa }}</p>
                </div>
                <div class="w-12 h-12 bg-green-200 rounded-full flex items-center justify-center text-2xl">
                  ✅
                </div>
              </div>
            </div>

            <div class="bg-red-50 rounded-lg p-4 border-2 border-red-200">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm text-red-600 font-medium mb-1">Kursi Terpesan</p>
                  <p class="text-3xl font-bold text-red-700">{{ jadwal.ketersediaan.terpesan }}</p>
                </div>
                <div class="w-12 h-12 bg-red-200 rounded-full flex items-center justify-center text-2xl">
                  🔒
                </div>
              </div>
            </div>
          </div>

          <!-- Progress Bar -->
          <div class="mb-4">
            <div class="flex justify-between text-sm text-gray-600 mb-2">
              <span>Tingkat Hunian</span>
              <span class="font-bold">{{ occupancyPercentage }}%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
              <div 
                class="h-full rounded-full transition-all duration-300"
                :class="occupancyColor"
                :style="{ width: occupancyPercentage + '%' }"
              ></div>
            </div>
          </div>

          <!-- Status Badge -->
          <div class="flex items-center gap-2">
            <span 
              class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold"
              :class="statusClass"
            >
              {{ statusText }}
            </span>
            <span v-if="!jadwal.ketersediaan.tersedia" class="text-sm text-red-600 font-medium">
              ⚠️ Jadwal ini sudah penuh
            </span>
          </div>

          <!-- Kursi Terpesan -->
          <div v-if="jadwal.ketersediaan.kursi_terpesan && jadwal.ketersediaan.kursi_terpesan.length > 0" class="mt-6 pt-6 border-t border-gray-200">
            <h3 class="text-lg font-bold text-gray-800 mb-3">Nomor Kursi Terpesan:</h3>
            <div class="flex flex-wrap gap-2">
              <span 
                v-for="seat in jadwal.ketersediaan.kursi_terpesan" 
                :key="seat"
                class="px-3 py-1 bg-red-100 text-red-700 rounded-md font-semibold text-sm"
              >
                {{ seat }}
              </span>
            </div>
          </div>

          <div v-else class="mt-6 pt-6 border-t border-gray-200">
            <p class="text-center text-gray-500 italic">
              💺 Belum ada kursi yang terpesan
            </p>
          </div>
        </div>

        <!-- Additional Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Bus Details -->
          <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
              <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
              </svg>
              Detail Bus
            </h3>
            <div class="space-y-3">
              <div class="flex justify-between items-center py-2 border-b border-gray-100">
                <span class="text-gray-600">Nama Bus:</span>
                <span class="font-semibold text-gray-900">{{ jadwal.bus.nama }}</span>
              </div>
              <div class="flex justify-between items-center py-2 border-b border-gray-100">
                <span class="text-gray-600">Nomor Polisi:</span>
                <span class="font-semibold text-gray-900">{{ jadwal.bus.nomor_polisi }}</span>
              </div>
              <div class="flex justify-between items-center py-2 border-b border-gray-100">
                <span class="text-gray-600">Kelas:</span>
                <span class="font-semibold text-gray-900">{{ jadwal.bus.kelas }}</span>
              </div>
              <div class="flex justify-between items-center py-2">
                <span class="text-gray-600">Kapasitas:</span>
                <span class="font-semibold text-gray-900">{{ jadwal.bus.kapasitas }} Penumpang</span>
              </div>
            </div>
          </div>

          <!-- Route Details -->
          <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
              <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              Detail Rute
            </h3>
            <div class="space-y-3">
              <div class="flex justify-between items-center py-2 border-b border-gray-100">
                <span class="text-gray-600">Kota Asal:</span>
                <span class="font-semibold text-gray-900">{{ jadwal.rute.kota_asal }}</span>
              </div>
              <div class="flex justify-between items-center py-2 border-b border-gray-100">
                <span class="text-gray-600">Kota Tujuan:</span>
                <span class="font-semibold text-gray-900">{{ jadwal.rute.kota_tujuan }}</span>
              </div>
              <div class="flex justify-between items-center py-2 border-b border-gray-100">
                <span class="text-gray-600">Jarak:</span>
                <span class="font-semibold text-gray-900">{{ jadwal.rute.jarak_km }} km</span>
              </div>
              <div class="flex justify-between items-center py-2">
                <span class="text-gray-600">Estimasi Waktu:</span>
                <span class="font-semibold text-gray-900">{{ jadwal.rute.estimasi_waktu }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
          <div class="flex flex-wrap gap-3 justify-center">
            <NuxtLink 
              to="/admin/jadwal" 
              class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-medium inline-flex items-center gap-2"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
              </svg>
              Kembali
            </NuxtLink>
            
            <NuxtLink 
              :to="`/admin/jadwal/edit/${jadwal.id}`" 
              class="px-6 py-3 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors font-medium inline-flex items-center gap-2 shadow-md"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
              </svg>
              Edit Jadwal
            </NuxtLink>
            
            <button 
              @click="confirmDelete" 
              class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium inline-flex items-center gap-2 shadow-md"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
              Hapus Jadwal
            </button>
          </div>
        </div>

        <!-- Metadata -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
          <p class="text-sm text-gray-500 text-center">
            Dibuat pada: <span class="font-semibold text-gray-700">{{ formatDateTime(jadwal.created_at) }}</span>
          </p>
        </div>
      </div>

      <!-- Delete Confirmation Modal -->
      <Teleport to="body">
        <div v-if="showDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4" @click="closeDeleteModal">
          <div class="bg-white rounded-xl p-6 max-w-md w-full shadow-2xl" @click.stop>
            <div class="text-center">
              <div class="w-12 h-12 rounded-full bg-red-100 mx-auto mb-4 flex items-center justify-center">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
              </div>
              <h3 class="text-xl font-bold text-gray-900 mb-2">Konfirmasi Hapus</h3>
              <p class="text-gray-600 mb-4">Apakah Anda yakin ingin menghapus jadwal ini?</p>
              <p class="text-sm text-red-600 font-medium mb-6">Tindakan ini tidak dapat dibatalkan!</p>
              
              <div class="flex gap-3 justify-center">
                <button 
                  @click="closeDeleteModal" 
                  class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium"
                >
                  Batal
                </button>
                <button 
                  @click="deleteJadwal" 
                  :disabled="deleting"
                  class="px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md disabled:opacity-50"
                >
                  {{ deleting ? 'Menghapus...' : 'Hapus' }}
                </button>
              </div>
            </div>
          </div>
        </div>
      </Teleport>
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
const jadwal = ref(null)
const loading = ref(false)
const error = ref(null)
const showDeleteModal = ref(false)
const deleting = ref(false)

// Computed
const occupancyPercentage = computed(() => {
  if (!jadwal.value) return 0
  const { terpesan, kapasitas } = jadwal.value.ketersediaan
  return Math.round((terpesan / kapasitas) * 100)
})

const occupancyColor = computed(() => {
  const percentage = occupancyPercentage.value
  if (percentage < 50) return 'bg-green-500'
  if (percentage < 80) return 'bg-yellow-500'
  return 'bg-red-500'
})

const statusClass = computed(() => {
  if (!jadwal.value) return ''
  const { tersedia } = jadwal.value.ketersediaan
  return tersedia 
    ? 'bg-green-100 text-green-700' 
    : 'bg-red-100 text-red-700'
})

const statusText = computed(() => {
  if (!jadwal.value) return ''
  return jadwal.value.ketersediaan.tersedia ? 'Tersedia' : 'Penuh'
})

// Methods
const loadJadwal = async () => {
  loading.value = true
  error.value = null
  
  try {
    const id = route.params.id
    const response = await api.get(`/jadwal/detail.php?id=${id}`)
    
    if (response.success) {
      jadwal.value = response.data
    } else {
      error.value = response.message || 'Jadwal tidak ditemukan'
    }
  } catch (err) {
    console.error('Error loading jadwal:', err)
    error.value = err.message || 'Terjadi kesalahan saat memuat data'
  } finally {
    loading.value = false
  }
}

const formatDateTime = (dateStr) => {
  if (!dateStr) return '-'
  const date = new Date(dateStr)
  return date.toLocaleString('id-ID', {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const confirmDelete = () => {
  showDeleteModal.value = true
}

const closeDeleteModal = () => {
  showDeleteModal.value = false
}

const deleteJadwal = async () => {
  if (!jadwal.value) return
  
  deleting.value = true
  
  try {
    const response = await api.delete(`/jadwal/delete.php?id=${jadwal.value.id}`)
    
    if (response.success) {
      alert('✅ Jadwal berhasil dihapus!')
      router.push('/admin/jadwal')
    } else {
      alert('❌ ' + (response.message || 'Gagal menghapus jadwal'))
    }
  } catch (err) {
    console.error('Error deleting jadwal:', err)
    alert('❌ ' + (err.message || 'Terjadi kesalahan saat menghapus jadwal'))
  } finally {
    deleting.value = false
  }
}

onMounted(() => {
  loadJadwal()
})
</script>
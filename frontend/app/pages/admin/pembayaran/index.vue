<template>
  <div class="min-h-screen relative bg-red-50 p-4 md:p-6 overflow-hidden">
    <!-- Abstract Background Elements -->
    <div class="absolute inset-0">
      <div class="w-full h-full bg-gradient-to-tr from-red-100 via-red-200 to-red-300 opacity-50"></div>
      <div class="absolute -top-20 -left-20 w-96 h-96 bg-red-400 rounded-full opacity-30 mix-blend-multiply"></div>
      <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-red-500 rounded-full opacity-30 mix-blend-multiply"></div>
      <div class="absolute top-1/3 right-1/4 w-80 h-80 bg-red-300 rounded-full opacity-20 mix-blend-multiply"></div>
    </div>

    <div class="container mx-auto relative z-10">
      <!-- Header -->
      <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 mb-6">
        <h1 class="text-3xl font-bold text-gray-800">💳 Verifikasi Pembayaran</h1>
        <p class="text-gray-500 mt-1">Dashboard Admin - Verifikasi bukti transfer pembayaran</p>
      </div>

      <!-- Statistics Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-600 text-sm mb-1">Total Pembayaran</p>
              <p class="text-3xl font-bold text-gray-800">{{ stats.total_pembayaran || 0 }}</p>
            </div>
            <div class="text-4xl">💰</div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-600 text-sm mb-1">Menunggu</p>
              <p class="text-3xl font-bold text-yellow-600">{{ stats.menunggu || 0 }}</p>
            </div>
            <div class="text-4xl">⏳</div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-600 text-sm mb-1">Valid</p>
              <p class="text-3xl font-bold text-green-600">{{ stats.valid || 0 }}</p>
            </div>
            <div class="text-4xl">✅</div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-600 text-sm mb-1">Ditolak</p>
              <p class="text-3xl font-bold text-red-600">{{ stats.tidak_valid || 0 }}</p>
            </div>
            <div class="text-4xl">❌</div>
          </div>
        </div>
      </div>

      <!-- Filters -->
      <div class="bg-white rounded-xl shadow-sm p-6 mb-6 border border-gray-100">
        <div class="grid md:grid-cols-3 gap-4">
          <!-- Search -->
          <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              🔍 Cari Pembayaran
            </label>
            <div class="relative">
              <input
                v-model="search"
                @input="handleSearchChange"
                type="text"
                placeholder="Cari nama pemesan, email..."
                class="w-full px-4 py-3 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
              />
              <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </div>
          </div>

          <!-- Status Filter -->
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              📊 Filter Status
            </label>
            <select
              v-model="filterStatus"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
            >
              <option value="">Semua Status</option>
              <option value="menunggu">⏳ Menunggu</option>
              <option value="valid">✅ Valid</option>
              <option value="tidak_valid">❌ Ditolak</option>
            </select>
          </div>
        </div>

        <!-- Quick Stats -->
        <div class="mt-4 flex items-center justify-between text-sm text-gray-600">
          <span>Menampilkan {{ pembayaranList.length }} dari {{ totalItems }} pembayaran</span>
          <button
            @click="resetFilters"
            class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors"
          >
            🔄 Reset Filter
          </button>
        </div>
      </div>

      <!-- Loading -->
      <div v-if="loading" class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-red-600"></div>
        <p class="text-gray-600 mt-4">Memuat data...</p>
      </div>

      <!-- Empty State -->
      <div v-else-if="pembayaranList.length === 0" class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
        </svg>
        <h3 class="text-2xl font-bold text-gray-800 mb-2">Tidak Ada Data</h3>
        <p class="text-gray-600">Belum ada pembayaran yang sesuai dengan filter Anda.</p>
      </div>

      <!-- Pembayaran Grid -->
      <div v-else class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        <div
          v-for="pembayaran in pembayaranList"
          :key="pembayaran.id"
          class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition-all border border-gray-100"
        >
          <!-- Header -->
          <div class="bg-gradient-to-r from-red-500 to-red-600 p-4 text-white">
            <div class="flex justify-between items-start mb-2">
              <div>
                <p class="text-sm opacity-90">Pembayaran #{{ pembayaran.id }}</p>
                <p class="text-lg font-bold">{{ pembayaran.pemesan.nama }}</p>
              </div>
              <span
                :class="[
                  'px-3 py-1 rounded-full text-xs font-bold',
                  pembayaran.status === 'menunggu' ? 'bg-yellow-100 text-yellow-800' :
                  pembayaran.status === 'valid' ? 'bg-green-100 text-green-800' :
                  'bg-red-100 text-red-800'
                ]"
              >
                {{ 
                  pembayaran.status === 'menunggu' ? '⏳ Menunggu' :
                  pembayaran.status === 'valid' ? '✅ Valid' :
                  '❌ Ditolak'
                }}
              </span>
            </div>
            <p class="text-sm opacity-75">{{ pembayaran.pemesan.email }}</p>
          </div>

          <!-- Bukti Pembayaran Image -->
          <div class="relative group cursor-pointer" @click="openImageModal(pembayaran)">
            <img
              v-if="pembayaran.bukti_pembayaran"
              :src="getImageUrl(pembayaran.bukti_pembayaran)"
              :alt="`Bukti Pembayaran #${pembayaran.id}`"
              class="w-full h-64 object-cover"
            />
            <div v-else class="w-full h-64 bg-gray-200 flex items-center justify-center">
              <div class="text-center text-gray-500">
                <div class="text-4xl mb-2">📭</div>
                <p>No Image</p>
              </div>
            </div>
            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all flex items-center justify-center">
              <span class="text-white opacity-0 group-hover:opacity-100 text-sm font-semibold bg-black bg-opacity-50 px-4 py-2 rounded-lg">
                🔍 Klik untuk perbesar
              </span>
            </div>
          </div>

          <!-- Details -->
          <div class="p-4 space-y-3">
            <!-- Pesanan Info -->
            <div class="bg-blue-50 rounded-lg p-3">
              <p class="text-xs text-gray-600 mb-1">Pesanan #{{ pembayaran.pesanan.id }}</p>
              <div class="flex justify-between items-center flex-wrap gap-2">
                <span class="text-sm font-semibold text-gray-700">{{ pembayaran.rute.kota_asal }} → {{ pembayaran.rute.kota_tujuan }}</span>
                <span class="text-xs bg-blue-200 text-blue-800 px-2 py-1 rounded-full font-bold">
                  {{ pembayaran.pesanan.jumlah_tiket }} tiket
                </span>
              </div>
            </div>

            <!-- Jadwal -->
            <div class="flex items-center gap-2 text-sm text-gray-600 flex-wrap">
              <span>📅</span>
              <span>{{ pembayaran.jadwal.tanggal_formatted }}</span>
              <span>•</span>
              <span>🕐</span>
              <span>{{ pembayaran.jadwal.jam_formatted }}</span>
            </div>

            <!-- Bus -->
            <div class="flex items-center gap-2 text-sm text-gray-600">
              <span>🚌</span>
              <span class="font-medium">{{ pembayaran.bus.nama }}</span>
            </div>

            <!-- Total -->
            <div class="bg-blue-50 rounded-lg p-3 border border-blue-200">
              <p class="text-xs text-gray-600 mb-1">Total Pembayaran</p>
              <p class="text-xl font-bold text-blue-600">{{ pembayaran.pesanan.total_harga_formatted }}</p>
            </div>

            <!-- Upload Time -->
            <div class="text-xs text-gray-500 text-center">
              Diupload {{ pembayaran.created_at_formatted }}
            </div>
          </div>

          <!-- Actions -->
          <div v-if="pembayaran.status === 'menunggu'" class="p-4 bg-gray-50 border-t flex gap-2">
            <button
              @click="verifyPayment(pembayaran.id, 'valid')"
              :disabled="actionLoading === pembayaran.id"
              class="flex-1 px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg transition-colors disabled:opacity-50 flex items-center justify-center gap-2"
            >
              <span v-if="actionLoading === pembayaran.id">⏳</span>
              <span v-else>✅</span>
              <span>{{ actionLoading === pembayaran.id ? 'Proses...' : 'Setujui' }}</span>
            </button>
            <button
              @click="verifyPayment(pembayaran.id, 'tidak_valid')"
              :disabled="actionLoading === pembayaran.id"
              class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg transition-colors disabled:opacity-50 flex items-center justify-center gap-2"
            >
              <span v-if="actionLoading === pembayaran.id">⏳</span>
              <span v-else>❌</span>
              <span>{{ actionLoading === pembayaran.id ? 'Proses...' : 'Tolak' }}</span>
            </button>
          </div>
          <div v-else class="p-4 bg-gray-50 border-t text-center">
            <p class="text-sm text-gray-600">
              Status: 
              <span :class="pembayaran.status === 'valid' ? 'text-green-600' : 'text-red-600'" class="font-bold">
                {{ pembayaran.status === 'valid' ? 'Sudah Disetujui' : 'Sudah Ditolak' }}
              </span>
            </p>
          </div>
        </div>
      </div>

      <!-- Pagination -->
      <div v-if="totalPages > 1" class="flex justify-center items-center gap-2">
        <button
          @click="changePage(currentPage - 1)"
          :disabled="currentPage === 1"
          class="px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50 transition-colors shadow-sm"
        >
          ← Prev
        </button>
        
        <template v-for="page in displayPages" :key="page">
          <span v-if="page === '...'" class="px-2 text-gray-500">...</span>
          <button
            v-else
            @click="changePage(page)"
            :class="[
              'px-4 py-2 rounded-lg font-semibold transition-colors shadow-sm',
              currentPage === page
                ? 'bg-red-600 text-white'
                : 'bg-white border border-gray-300 hover:bg-gray-50'
            ]"
          >
            {{ page }}
          </button>
        </template>
        
        <button
          @click="changePage(currentPage + 1)"
          :disabled="currentPage === totalPages"
          class="px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50 transition-colors shadow-sm"
        >
          Next →
        </button>
      </div>
    </div>

    <!-- Image Modal (Full Screen) -->
    <div
      v-if="showImageModal && selectedPembayaran"
      class="fixed inset-0 bg-black bg-opacity-95 z-50 flex items-center justify-center p-4"
      @click="closeImageModal"
    >
      <div class="relative max-w-6xl max-h-full w-full">
        <!-- Close Button -->
        <button
          @click="closeImageModal"
          class="absolute -top-12 right-0 text-white text-4xl hover:text-gray-300 transition-colors z-10"
        >
          ✕
        </button>

        <!-- Image and Info Grid -->
        <div class="grid lg:grid-cols-3 gap-6 bg-white rounded-2xl overflow-hidden shadow-2xl">
          <!-- Image (2 columns) -->
          <div class="lg:col-span-2 bg-gray-900 flex items-center justify-center p-4">
            <img
              :src="getImageUrl(selectedPembayaran.bukti_pembayaran)"
              alt="Bukti Pembayaran"
              class="max-w-full max-h-[80vh] rounded-lg"
              @click.stop
            />
          </div>

          <!-- Info Sidebar (1 column) -->
          <div class="p-6 bg-white overflow-y-auto max-h-[80vh]" @click.stop>
            <h3 class="text-2xl font-bold mb-4 text-gray-800">Detail Pembayaran</h3>
            
            <!-- Status Badge -->
            <div class="mb-6">
              <span
                :class="[
                  'inline-block px-4 py-2 rounded-full text-sm font-bold',
                  selectedPembayaran.status === 'menunggu' ? 'bg-yellow-100 text-yellow-800' :
                  selectedPembayaran.status === 'valid' ? 'bg-green-100 text-green-800' :
                  'bg-red-100 text-red-800'
                ]"
              >
                {{ 
                  selectedPembayaran.status === 'menunggu' ? '⏳ Menunggu Verifikasi' :
                  selectedPembayaran.status === 'valid' ? '✅ Valid' :
                  '❌ Ditolak'
                }}
              </span>
            </div>

            <!-- Pemesan -->
            <div class="mb-4">
              <p class="text-sm text-gray-600 mb-1">Pemesan</p>
              <p class="text-lg font-bold text-gray-800">{{ selectedPembayaran.pemesan.nama }}</p>
              <p class="text-sm text-gray-500">{{ selectedPembayaran.pemesan.email }}</p>
            </div>

            <!-- Rute -->
            <div class="mb-4 bg-blue-50 rounded-lg p-3">
              <p class="text-sm text-gray-600 mb-2">Rute Perjalanan</p>
              <div class="flex items-center gap-2 text-lg font-bold">
                <span>{{ selectedPembayaran.rute.kota_asal }}</span>
                <span class="text-blue-600">→</span>
                <span>{{ selectedPembayaran.rute.kota_tujuan }}</span>
              </div>
            </div>

            <!-- Jadwal -->
            <div class="mb-4">
              <p class="text-sm text-gray-600 mb-1">Jadwal</p>
              <p class="text-base">📅 {{ selectedPembayaran.jadwal.tanggal_formatted }}</p>
              <p class="text-base">🕐 {{ selectedPembayaran.jadwal.jam_formatted }} WIB</p>
            </div>

            <!-- Bus -->
            <div class="mb-4">
              <p class="text-sm text-gray-600 mb-1">Bus</p>
              <p class="text-base font-medium">🚌 {{ selectedPembayaran.bus.nama }}</p>
            </div>

            <!-- Total -->
            <div class="mb-6 bg-blue-50 rounded-lg p-4 border border-blue-200">
              <p class="text-sm text-gray-600 mb-1">Total Pembayaran</p>
              <p class="text-3xl font-bold text-blue-600">{{ selectedPembayaran.pesanan.total_harga_formatted }}</p>
              <p class="text-sm text-gray-600 mt-1">{{ selectedPembayaran.pesanan.jumlah_tiket }} tiket</p>
            </div>

            <!-- Upload Info -->
            <div class="mb-6 text-sm text-gray-500">
              Diupload pada {{ selectedPembayaran.created_at_formatted }}
            </div>

            <!-- Actions -->
            <div v-if="selectedPembayaran.status === 'menunggu'" class="space-y-3">
              <button
                @click="verifyPaymentFromModal(selectedPembayaran.id, 'valid')"
                :disabled="actionLoading === selectedPembayaran.id"
                class="w-full px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg transition-colors disabled:opacity-50 flex items-center justify-center gap-2 shadow-sm"
              >
                <span v-if="actionLoading === selectedPembayaran.id">⏳</span>
                <span v-else>✅</span>
                <span>{{ actionLoading === selectedPembayaran.id ? 'Memproses...' : 'Setujui Pembayaran' }}</span>
              </button>
              <button
                @click="verifyPaymentFromModal(selectedPembayaran.id, 'tidak_valid')"
                :disabled="actionLoading === selectedPembayaran.id"
                class="w-full px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg transition-colors disabled:opacity-50 flex items-center justify-center gap-2 shadow-sm"
              >
                <span v-if="actionLoading === selectedPembayaran.id">⏳</span>
                <span v-else>❌</span>
                <span>{{ actionLoading === selectedPembayaran.id ? 'Memproses...' : 'Tolak Pembayaran' }}</span>
              </button>
            </div>
          </div>
        </div>

        <p class="text-white text-center mt-4 text-sm">Klik di luar gambar untuk menutup</p>
      </div>
    </div>

    <!-- Success/Error Toast -->
    <div
      v-if="showToast"
      :class="[
        'fixed bottom-8 right-8 px-6 py-4 rounded-lg shadow-2xl text-white font-semibold z-50 transform transition-all duration-300',
        toastType === 'success' ? 'bg-green-600' : 'bg-red-600'
      ]"
    >
      {{ toastMessage }}
    </div>
  </div>
</template>

<script setup>
definePageMeta({
  layout: 'admin',
  middleware: ['auth', 'admin']
})

const config = useRuntimeConfig()
const API_URL = config.public.apiBase

const pembayaranList = ref([])
const loading = ref(false)
const actionLoading = ref(null)
const filterStatus = ref('')
const search = ref('')
const stats = ref({})
const currentPage = ref(1)
const totalPages = ref(1)
const totalItems = ref(0)
const itemsPerPage = 20

// Image modal
const showImageModal = ref(false)
const selectedPembayaran = ref(null)

// Toast notification
const showToast = ref(false)
const toastMessage = ref('')
const toastType = ref('success')

// Get image URL
const getImageUrl = (imagePath) => {
  if (!imagePath) return ''
  
  // Jika sudah full URL, return langsung
  if (imagePath.startsWith('http')) return imagePath
  
  // Jika path relatif, gabungkan dengan base URL
  const baseUrl = API_URL.replace('/api', '')
  return `${baseUrl}/${imagePath}`
}

// Show toast helper
const displayToast = (message, type = 'success') => {
  toastMessage.value = message
  toastType.value = type
  showToast.value = true
  setTimeout(() => {
    showToast.value = false
  }, 3000)
}

// Open image modal
const openImageModal = (pembayaran) => {
  selectedPembayaran.value = pembayaran
  showImageModal.value = true
}

// Close image modal
const closeImageModal = () => {
  showImageModal.value = false
  selectedPembayaran.value = null
}

// Debounce search
let searchTimeout = null
const handleSearchChange = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    currentPage.value = 1
    fetchPembayaran()
  }, 500)
}

// Fetch pembayaran list
const fetchPembayaran = async () => {
  loading.value = true

  try {
    const params = new URLSearchParams({
      limit: itemsPerPage.toString(),
      offset: ((currentPage.value - 1) * itemsPerPage).toString()
    })

    if (filterStatus.value) params.append('status', filterStatus.value)
    if (search.value) params.append('search', search.value)

    const response = await fetch(`${API_URL}/pembayaran/list.php?${params}`, {
      credentials: 'include'
    })

    const result = await response.json()

    if (result.success) {
      pembayaranList.value = result.data
      
      if (result.statistics) {
        stats.value = result.statistics
      }
      
      if (result.meta) {
        totalItems.value = result.meta.total
        totalPages.value = Math.ceil(result.meta.total / itemsPerPage)
      }
      
      console.log('✅ Pembayaran loaded:', result.data.length, 'items')
    } else {
      console.error('❌ Error:', result.message)
      displayToast('Error: ' + result.message, 'error')
    }
  } catch (error) {
    console.error('❌ Error fetching pembayaran:', error)
    displayToast('Terjadi kesalahan saat memuat data', 'error')
  } finally {
    loading.value = false
  }
}

// Watch filter changes
watch(filterStatus, () => {
  currentPage.value = 1
  fetchPembayaran()
})

// Pagination
const changePage = (page) => {
  if (page < 1 || page > totalPages.value) return
  currentPage.value = page
  fetchPembayaran()
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

// Display pages for pagination
const displayPages = computed(() => {
  const pages = []
  const total = totalPages.value
  const current = currentPage.value

  if (total <= 7) {
    for (let i = 1; i <= total; i++) pages.push(i)
  } else {
    pages.push(1)
    
    if (current > 3) pages.push('...')
    
    for (let i = Math.max(2, current - 1); i <= Math.min(total - 1, current + 1); i++) {
      pages.push(i)
    }
    
    if (current < total - 2) pages.push('...')
    
    pages.push(total)
  }
  
  return pages
})

// Reset filters
const resetFilters = () => {
  filterStatus.value = ''
  search.value = ''
  currentPage.value = 1
  fetchPembayaran()
}

// Verify payment
const verifyPayment = async (pembayaranId, status) => {
  const confirmMessage = status === 'valid' 
    ? 'Apakah Anda yakin ingin menyetujui pembayaran ini?'
    : 'Apakah Anda yakin ingin menolak pembayaran ini?'

  if (!confirm(confirmMessage)) return

  actionLoading.value = pembayaranId

  try {
    const response = await fetch(`${API_URL}/pembayaran/verify.php`, {
      method: 'POST',
      credentials: 'include',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        pembayaran_id: pembayaranId,
        status: status
      })
    })

    const result = await response.json()

    if (result.success) {
      displayToast(
        `✅ Pembayaran berhasil ${status === 'valid' ? 'disetujui' : 'ditolak'}`,
        'success'
      )
      fetchPembayaran() // Refresh data
    } else {
      displayToast('❌ Error: ' + result.message, 'error')
    }
  } catch (error) {
    console.error('Error verifying payment:', error)
    displayToast('❌ Terjadi kesalahan saat verifikasi', 'error')
  } finally {
    actionLoading.value = null
  }
}

// Verify payment from modal
const verifyPaymentFromModal = async (pembayaranId, status) => {
  await verifyPayment(pembayaranId, status)
  closeImageModal()
}

// Initial load
onMounted(() => {
  fetchPembayaran()
})
</script>
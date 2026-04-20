<template>
  <div class="min-h-screen bg-gray-50 py-8">
    <div class="container mx-auto px-4 max-w-6xl">
      <!-- Header -->
      <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-xl shadow-xl p-8 text-white mb-8">
        <h1 class="text-3xl font-bold mb-2">Pesanan Saya</h1>
        <p class="text-red-100">
          Kelola dan pantau status pesanan tiket bus Anda
        </p>
      </div>

      <!-- Filter Tabs -->
      <div class="bg-white rounded-xl shadow-lg p-4 mb-8 border border-gray-100">
        <div class="flex gap-2 overflow-x-auto">
          <button
            @click="filterStatus = ''"
            :class="[
              'px-6 py-3 rounded-lg font-semibold transition-all whitespace-nowrap',
              filterStatus === ''
                ? 'bg-red-600 text-white'
                : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
            ]"
          >
            Semua ({{ stats.total_pesanan || 0 }})
          </button>
          <button
            @click="filterStatus = 'pending'"
            :class="[
              'px-6 py-3 rounded-lg font-semibold transition-all whitespace-nowrap',
              filterStatus === 'pending'
                ? 'bg-yellow-500 text-white'
                : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
            ]"
          >
            Pending ({{ stats.pending || 0 }})
          </button>
          <button
            @click="filterStatus = 'approved'"
            :class="[
              'px-6 py-3 rounded-lg font-semibold transition-all whitespace-nowrap',
              filterStatus === 'approved'
                ? 'bg-green-500 text-white'
                : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
            ]"
          >
            Disetujui ({{ stats.approved || 0 }})
          </button>
          <button
            @click="filterStatus = 'rejected'"
            :class="[
              'px-6 py-3 rounded-lg font-semibold transition-all whitespace-nowrap',
              filterStatus === 'rejected'
                ? 'bg-red-500 text-white'
                : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
            ]"
          >
            Ditolak ({{ stats.rejected || 0 }})
          </button>
        </div>
      </div>

      <!-- Loading -->
      <div v-if="loading" class="text-center py-12">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-red-600"></div>
        <p class="mt-4 text-gray-600">Memuat pesanan...</p>
      </div>

      <!-- Empty State -->
      <div v-else-if="pesananList.length === 0" class="text-center py-12">
        <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
        </svg>
        <h3 class="text-2xl font-bold text-gray-800 mb-2">Belum Ada Pesanan</h3>
        <p class="text-gray-600 mb-6">Anda belum memiliki pesanan tiket bus.</p>
        <NuxtLink
          to="/jadwal"
          class="inline-block px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition-all shadow-lg"
        >
          Cari Jadwal Bus
        </NuxtLink>
      </div>

      <!-- Pesanan List -->
      <div v-else class="space-y-4">
        <div
          v-for="pesanan in pesananList"
          :key="pesanan.id"
          class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100"
        >
          <div class="p-6">
            <!-- Status Badge -->
            <div class="flex justify-between items-start mb-4">
              <div class="flex flex-col gap-2">
                <div class="flex items-center gap-2">
                  <span
                    :class="[
                      'inline-block px-4 py-2 rounded-lg text-sm font-bold',
                      pesanan.status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                      pesanan.status === 'approved' ? 'bg-green-100 text-green-800' :
                      'bg-red-100 text-red-800'
                    ]"
                  >
                    {{ 
                      pesanan.status === 'pending' ? 'Menunggu Klarifikasi' :
                      pesanan.status === 'approved' ? 'Disetujui' :
                      'Ditolak'
                    }}
                  </span>
                  
                  <!-- Status Pembayaran - hanya tampil jika pesanan pending -->
                  <span v-if="pesanan.status === 'pending' && getPembayaranStatus(pesanan)" 
                        :class="[
                          'inline-block px-3 py-1 rounded-lg text-xs font-bold',
                          getPembayaranStatus(pesanan) === 'menunggu' ? 'bg-blue-100 text-blue-800' :
                          getPembayaranStatus(pesanan) === 'valid' ? 'bg-green-100 text-green-800' :
                          getPembayaranStatus(pesanan) === 'tidak_valid' ? 'bg-orange-100 text-orange-800' :
                          'bg-gray-100 text-gray-800'
                        ]">
                    {{ 
                      getPembayaranStatus(pesanan) === 'menunggu' ? '🕒 Menunggu Verifikasi' :
                      getPembayaranStatus(pesanan) === 'valid' ? '✓ Pembayaran Valid' :
                      getPembayaranStatus(pesanan) === 'tidak_valid' ? '✗ Pembayaran Ditolak - Upload Ulang' :
                      'Belum Upload'
                    }}
                  </span>
                </div>
              </div>
              <span class="text-sm text-gray-500">{{ pesanan.created_at_formatted }}</span>
            </div>

            <!-- Route Info -->
            <div class="mb-4">
              <div class="flex items-center gap-3 mb-2">
                <div class="text-xl font-bold text-gray-800">
                  {{ pesanan.rute.kota_asal }}
                </div>
                <div class="text-xl text-red-600">→</div>
                <div class="text-xl font-bold text-gray-800">
                  {{ pesanan.rute.kota_tujuan }}
                </div>
              </div>
              <div class="text-sm text-gray-600">
                {{ pesanan.jadwal.tanggal_formatted }}, {{ pesanan.jadwal.jam_formatted }} •
                {{ pesanan.bus.nama }} ({{ pesanan.bus.kelas }})
              </div>
            </div>

            <!-- Details Grid -->
            <div class="grid md:grid-cols-3 gap-4 mb-4 p-4 bg-gray-50 rounded-lg">
              <div>
                <span class="text-sm text-gray-500">Jumlah Tiket</span>
                <p class="font-bold text-lg">{{ pesanan.jumlah_tiket }} tiket</p>
              </div>
              <div>
                <span class="text-sm text-gray-500">Total Harga</span>
                <p class="font-bold text-lg text-red-600">{{ pesanan.total_harga_formatted }}</p>
              </div>
              <div>
                <span class="text-sm text-gray-500">Status</span>
                <p class="font-bold text-lg">
                  {{ pesanan.status === 'approved' ? 'Siap Digunakan' : 'Menunggu | Ditolak' }}
                </p>
              </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-2">
              <NuxtLink
                :to="`/pesanan/${pesanan.id}`"
                class="flex-1 px-4 py-3 bg-red-600 hover:bg-red-700 text-white text-center font-semibold rounded-lg transition-all shadow-md"
              >
                Lihat Detail
              </NuxtLink>
              
              <!-- Tombol Cetak Tiket - hanya untuk pesanan yang disetujui -->
              <NuxtLink
                v-if="pesanan.status === 'approved'"
                :to="`/tiket/print?pesanan_id=${pesanan.id}`"
                class="px-4 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition-all text-center shadow-md"
              >
                Cetak Tiket
              </NuxtLink>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
definePageMeta({
  layout: 'default',
  middleware: 'auth'
})

const { user } = useAuth()
const config = useRuntimeConfig()
const API_URL = config.public.apiBase

const pesananList = ref([])
const loading = ref(false)
const filterStatus = ref('')
const stats = ref({})

// Helper function untuk mendapatkan status pembayaran
const getPembayaranStatus = (pesanan) => {
  if (!pesanan.pembayaran) return null
  
  // Jika pembayaran adalah array
  if (Array.isArray(pesanan.pembayaran) && pesanan.pembayaran.length > 0) {
    return pesanan.pembayaran[0].status
  }
  
  // Jika pembayaran adalah object
  if (pesanan.pembayaran && pesanan.pembayaran.status) {
    return pesanan.pembayaran.status
  }
  
  return null
}

// Fetch pesanan list dengan force refresh
const fetchPesanan = async () => {
  loading.value = true

  try {
    const params = new URLSearchParams({
      user_id: user.value.id.toString(),
      limit: '50',
      _t: new Date().getTime().toString() // Tambahkan timestamp untuk force refresh
    })

    if (filterStatus.value) {
      params.append('status', filterStatus.value)
    }

    const response = await fetch(`${API_URL}/pesanan/list.php?${params}`, {
      credentials: 'include',
      cache: 'no-cache' // Disable caching
    })

    const result = await response.json()

    if (result.success) {
      pesananList.value = result.data
      console.log('Pesanan List loaded:', result.data) // Debug
    } else {
      console.error('Error:', result.message)
    }
  } catch (error) {
    console.error('Error fetching pesanan:', error)
  } finally {
    loading.value = false
  }
}

// Fetch statistics
const fetchStats = async () => {
  try {
    const timestamp = new Date().getTime()
    const response = await fetch(`${API_URL}/pesanan/list.php?user_id=${user.value.id}&limit=1&_t=${timestamp}`, {
      credentials: 'include',
      cache: 'no-cache'
    })
    const result = await response.json()
    if (result.success && result.statistics) {
      stats.value = result.statistics
    }
  } catch (error) {
    console.error('Error fetching stats:', error)
  }
}

// Watch filter changes
watch(filterStatus, () => {
  fetchPesanan()
})

onMounted(() => {
  fetchPesanan()
  fetchStats()
})

// Refresh saat halaman menjadi visible kembali
onActivated(() => {
  fetchPesanan()
  fetchStats()
})
</script>
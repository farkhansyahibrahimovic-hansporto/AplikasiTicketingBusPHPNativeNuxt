<template>
  <div class="min-h-screen relative bg-red-50 p-4 md:p-6 overflow-hidden">
    <!-- Abstract Background Elements -->
    <div class="absolute inset-0">
      <div class="w-full h-full bg-gradient-to-tr from-red-100 via-red-200 to-red-300 opacity-50"></div>
      <div class="absolute -top-20 -left-20 w-96 h-96 bg-red-400 rounded-full opacity-30 mix-blend-multiply"></div>
      <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-red-500 rounded-full opacity-30 mix-blend-multiply"></div>
      <div class="absolute top-1/3 right-1/4 w-80 h-80 bg-red-300 rounded-full opacity-20 mix-blend-multiply"></div>
    </div>

    <div class="container mx-auto max-w-6xl relative z-10">
      <!-- Back Button -->
      <NuxtLink
        to="/admin/pesanan"
        class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-lg shadow-sm hover:shadow-md transition-all mb-6 font-semibold text-gray-700 border border-gray-100"
      >
        ← Kembali ke List Pesanan
      </NuxtLink>

      <!-- Loading -->
      <div v-if="loading" class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-red-600"></div>
        <p class="text-gray-600 mt-4">Memuat detail pesanan...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="bg-white rounded-xl shadow-sm p-8 text-center border border-gray-100">
        <div class="text-6xl mb-4">❌</div>
        <h2 class="text-2xl font-bold text-red-600 mb-2">Error</h2>
        <p class="text-gray-600">{{ error }}</p>
      </div>

      <!-- Detail Content -->
      <div v-else-if="pesanan" class="space-y-6">
        <!-- Header Card -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
          <div class="flex items-start justify-between flex-wrap gap-4">
            <div>
              <h1 class="text-3xl font-bold text-gray-800 mb-1">Detail Pesanan #{{ pesanan.id }}</h1>
              <p class="text-gray-500">{{ pesanan.created_at_formatted }}</p>
            </div>
            <div 
              :class="[
                'px-4 py-2 rounded-full text-sm font-bold',
                pesanan.status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                pesanan.status === 'approved' ? 'bg-green-100 text-green-800' :
                'bg-red-100 text-red-800'
              ]"
            >
              {{ 
                pesanan.status === 'pending' ? '⏳ Pending' :
                pesanan.status === 'approved' ? '✅ Approved' :
                '❌ Rejected'
              }}
            </div>
          </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid lg:grid-cols-3 gap-6">
          <!-- Left Column (2 columns) -->
          <div class="lg:col-span-2 space-y-6">
            <!-- Informasi Pemesan -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
              <h2 class="text-xl font-bold mb-4 flex items-center gap-2 text-gray-800">
                👤 Informasi Pemesan
              </h2>
              <div class="space-y-3">
                <div class="flex justify-between items-start py-3 border-b">
                  <span class="text-gray-600 font-semibold">Nama Lengkap</span>
                  <span class="text-gray-900 font-bold text-right">{{ pesanan.pemesan.nama }}</span>
                </div>
                <div class="flex justify-between items-start py-3 border-b">
                  <span class="text-gray-600 font-semibold">Email</span>
                  <span class="text-gray-900 font-medium text-right">{{ pesanan.pemesan.email }}</span>
                </div>
                <div class="flex justify-between items-start py-3">
                  <span class="text-gray-600 font-semibold">User ID</span>
                  <span class="text-blue-600 font-bold">{{ pesanan.user_id }}</span>
                </div>
              </div>
            </div>

            <!-- Detail Rute & Jadwal -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
              <h2 class="text-xl font-bold mb-4 flex items-center gap-2 text-gray-800">
                🗺️ Rute & Jadwal
              </h2>
              <div class="space-y-3">
                <div class="bg-blue-50 rounded-lg p-4 mb-4">
                  <div class="flex items-center justify-between text-xl font-bold">
                    <span class="text-blue-800">{{ pesanan.rute.kota_asal }}</span>
                    <span class="text-blue-600">→</span>
                    <span class="text-blue-800">{{ pesanan.rute.kota_tujuan }}</span>
                  </div>
                </div>

                <div class="flex justify-between items-start py-3 border-b">
                  <span class="text-gray-600 font-semibold">Tanggal Keberangkatan</span>
                  <span class="text-gray-900 font-bold">{{ pesanan.jadwal.tanggal_formatted }}</span>
                </div>
                <div class="flex justify-between items-start py-3 border-b">
                  <span class="text-gray-600 font-semibold">Jam Keberangkatan</span>
                  <span class="text-gray-900 font-bold">{{ pesanan.jadwal.jam_formatted }} WIB</span>
                </div>
                <div class="flex justify-between items-start py-3 border-b">
                  <span class="text-gray-600 font-semibold">Jarak</span>
                  <span class="text-gray-900 font-medium">{{ pesanan.rute.jarak_km }} km</span>
                </div>
                <div class="flex justify-between items-start py-3">
                  <span class="text-gray-600 font-semibold">Estimasi Waktu</span>
                  <span class="text-gray-900 font-medium">{{ pesanan.rute.estimasi_waktu }}</span>
                </div>
              </div>
            </div>

            <!-- Detail Bus -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
              <h2 class="text-xl font-bold mb-4 flex items-center gap-2 text-gray-800">
                🚌 Detail Bus
              </h2>
              <div class="space-y-3">
                <div class="flex justify-between items-start py-3 border-b">
                  <span class="text-gray-600 font-semibold">Nama Bus</span>
                  <span class="text-gray-900 font-bold text-right">{{ pesanan.bus.nama }}</span>
                </div>
                <div class="flex justify-between items-start py-3 border-b">
                  <span class="text-gray-600 font-semibold">Nomor Polisi</span>
                  <span class="text-gray-900 font-medium">{{ pesanan.bus.nomor_polisi }}</span>
                </div>
                <div class="flex justify-between items-start py-3 border-b">
                  <span class="text-gray-600 font-semibold">Kelas</span>
                  <span class="text-purple-600 font-bold">{{ pesanan.bus.kelas }}</span>
                </div>
                <div class="flex justify-between items-start py-3">
                  <span class="text-gray-600 font-semibold">Kapasitas</span>
                  <span class="text-gray-900 font-bold">{{ pesanan.bus.kapasitas }} kursi</span>
                </div>
              </div>
            </div>

            <!-- Tiket List -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
              <h2 class="text-xl font-bold mb-4 flex items-center gap-2 text-gray-800">
                🎫 Daftar Tiket
                <span class="ml-2 px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm">
                  {{ pesanan.tiket?.length || 0 }} Tiket
                </span>
              </h2>
              
              <div v-if="pesanan.tiket && pesanan.tiket.length > 0" class="space-y-3">
                <div
                  v-for="(tiket, index) in pesanan.tiket"
                  :key="tiket.id"
                  class="bg-gradient-to-r from-blue-50 to-purple-50 border border-gray-200 rounded-lg p-4 hover:shadow-md transition-all"
                >
                  <div class="flex justify-between items-center flex-wrap gap-3">
                    <div class="flex items-center gap-3">
                      <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-bold">
                        {{ index + 1 }}
                      </div>
                      <div>
                        <p class="font-bold text-gray-800">{{ tiket.nama_penumpang }}</p>
                        <p class="text-sm text-gray-500 font-mono">{{ tiket.kode_tiket }}</p>
                      </div>
                    </div>
                    <div class="flex items-center gap-2">
                      <span v-if="tiket.nomor_kursi" class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-bold">
                        💺 Kursi {{ tiket.nomor_kursi }}
                      </span>
                      <span
                        :class="[
                          'px-3 py-1 rounded-full text-sm font-bold',
                          tiket.status === 'aktif' ? 'bg-green-100 text-green-700' :
                          tiket.status === 'digunakan' ? 'bg-gray-100 text-gray-700' :
                          'bg-red-100 text-red-700'
                        ]"
                      >
                        {{ tiket.status }}
                      </span>
                    </div>
                  </div>
                </div>
              </div>
              <div v-else class="text-center py-6 text-gray-500">
                Belum ada tiket yang dibuat
              </div>
            </div>
          </div>

          <!-- Right Column (1 column) -->
          <div class="space-y-6">
            <!-- Detail Pembayaran -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
              <h2 class="text-xl font-bold mb-4 flex items-center gap-2 text-gray-800">
                💰 Detail Pembayaran
              </h2>
              <div class="space-y-3">
                <div class="flex justify-between items-start py-3 border-b">
                  <span class="text-gray-600 font-semibold">Harga per Tiket</span>
                  <span class="text-gray-900 font-medium">{{ pesanan.jadwal.harga_tiket_formatted }}</span>
                </div>
                <div class="flex justify-between items-start py-3 border-b">
                  <span class="text-gray-600 font-semibold">Jumlah Tiket</span>
                  <span class="text-blue-600 font-bold text-xl">{{ pesanan.jumlah_tiket }}</span>
                </div>
                <div class="flex justify-between items-start py-4 bg-blue-50 rounded-lg px-4">
                  <span class="text-gray-800 font-bold text-lg">Total Pembayaran</span>
                  <span class="text-blue-600 font-bold text-2xl">{{ pesanan.total_harga_formatted }}</span>
                </div>
                <div v-if="pesanan.status_pembayaran" class="flex justify-between items-start py-3">
                  <span class="text-gray-600 font-semibold">Status Pembayaran</span>
                  <span class="text-green-600 font-bold">{{ pesanan.status_pembayaran }}</span>
                </div>
              </div>
            </div>

            <!-- Bukti Pembayaran -->
            <div v-if="latestPembayaran" class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
              <h2 class="text-xl font-bold mb-4 flex items-center gap-2 text-gray-800">
                📤 Bukti Pembayaran
              </h2>
              
              <!-- Status Pembayaran Badge -->
              <div class="mb-4">
                <span
                  :class="[
                    'inline-block px-4 py-2 rounded-full text-sm font-bold',
                    latestPembayaran.status === 'menunggu' ? 'bg-yellow-100 text-yellow-800' :
                    latestPembayaran.status === 'valid' ? 'bg-green-100 text-green-800' :
                    'bg-red-100 text-red-800'
                  ]"
                >
                  {{ 
                    latestPembayaran.status === 'menunggu' ? '⏳ Menunggu Verifikasi' :
                    latestPembayaran.status === 'valid' ? '✅ Valid' :
                    '❌ Ditolak'
                  }}
                </span>
              </div>

              <!-- Gambar Bukti Pembayaran -->
              <div v-if="latestPembayaran.bukti_transfer" class="mb-4">
                <div class="relative group">
                  <img
                    :src="getImageUrl(latestPembayaran.bukti_transfer)"
                    alt="Bukti Transfer"
                    class="w-full h-auto rounded-lg border-2 border-gray-200 cursor-pointer hover:border-blue-500 transition-all"
                    @click="showImageModal = true"
                  />
                  <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 rounded-lg transition-all flex items-center justify-center">
                    <span class="text-white opacity-0 group-hover:opacity-100 text-sm font-semibold bg-black bg-opacity-50 px-4 py-2 rounded-lg">
                      🔍 Klik untuk perbesar
                    </span>
                  </div>
                </div>
              </div>

              <!-- Info Upload -->
              <div class="space-y-2 text-sm">
                <div class="flex justify-between py-2 border-b">
                  <span class="text-gray-600">Diunggah</span>
                  <span class="text-gray-900 font-medium">{{ formatDate(latestPembayaran.created_at) }}</span>
                </div>
                <div class="flex justify-between py-2 border-b">
                  <span class="text-gray-600">Metode</span>
                  <span class="text-gray-900 font-medium">{{ latestPembayaran.metode_pembayaran || 'Transfer Bank' }}</span>
                </div>
                <div v-if="latestPembayaran.catatan" class="py-2">
                  <p class="text-gray-600 mb-1">Catatan:</p>
                  <p class="text-gray-900 bg-gray-50 rounded p-2">{{ latestPembayaran.catatan }}</p>
                </div>
              </div>
            </div>

            <div v-else class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 text-center">
              <div class="text-4xl mb-2">📭</div>
              <p class="text-gray-600 font-medium">Belum ada bukti pembayaran</p>
            </div>

            <!-- Action Buttons -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
              <h2 class="text-xl font-bold mb-4 text-gray-800">Aksi</h2>
              
              <div v-if="pesanan.status === 'pending'" class="space-y-3">
                <button
                  @click="updateStatus('approved')"
                  :disabled="actionLoading"
                  class="w-full px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg transition-colors disabled:opacity-50 flex items-center justify-center gap-2 shadow-sm"
                >
                  <span v-if="actionLoading">⏳</span>
                  <span v-else>✅</span>
                  <span>{{ actionLoading ? 'Memproses...' : 'Setujui Pesanan' }}</span>
                </button>
                <button
                  @click="updateStatus('rejected')"
                  :disabled="actionLoading"
                  class="w-full px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg transition-colors disabled:opacity-50 flex items-center justify-center gap-2 shadow-sm"
                >
                  <span v-if="actionLoading">⏳</span>
                  <span v-else>❌</span>
                  <span>{{ actionLoading ? 'Memproses...' : 'Tolak Pesanan' }}</span>
                </button>
              </div>

              <div v-else class="text-center py-4">
                <p class="text-gray-600 font-medium">
                  Pesanan ini sudah 
                  <span :class="pesanan.status === 'approved' ? 'text-green-600' : 'text-red-600'" class="font-bold">
                    {{ pesanan.status === 'approved' ? 'disetujui' : 'ditolak' }}
                  </span>
                </p>
              </div>
            </div>

            <!-- Timeline / History -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
              <h2 class="text-xl font-bold mb-4 flex items-center gap-2 text-gray-800">
                📅 Riwayat
              </h2>
              <div class="space-y-4">
                <div class="flex gap-4 items-start">
                  <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                    📝
                  </div>
                  <div>
                    <p class="font-bold text-gray-800">Pesanan Dibuat</p>
                    <p class="text-sm text-gray-500">{{ pesanan.created_at_formatted }}</p>
                  </div>
                </div>
                
                <div v-if="latestPembayaran" class="flex gap-4 items-start">
                  <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0">
                    📤
                  </div>
                  <div>
                    <p class="font-bold text-gray-800">Bukti Transfer Diunggah</p>
                    <p class="text-sm text-gray-500">{{ formatDate(latestPembayaran.created_at) }}</p>
                  </div>
                </div>
                
                <div v-if="pesanan.updated_at" class="flex gap-4 items-start">
                  <div :class="[
                    'w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0',
                    pesanan.status === 'approved' ? 'bg-green-100' : 'bg-red-100'
                  ]">
                    {{ pesanan.status === 'approved' ? '✅' : '❌' }}
                  </div>
                  <div>
                    <p class="font-bold text-gray-800">
                      Status: {{ pesanan.status === 'approved' ? 'Disetujui' : 'Ditolak' }}
                    </p>
                    <p class="text-sm text-gray-500">{{ pesanan.updated_at }}</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Image Modal (Full Screen) -->
    <div
      v-if="showImageModal && latestPembayaran?.bukti_transfer"
      class="fixed inset-0 bg-black bg-opacity-90 z-50 flex items-center justify-center p-4"
      @click="showImageModal = false"
    >
      <div class="relative max-w-5xl max-h-full">
        <button
          @click="showImageModal = false"
          class="absolute -top-12 right-0 text-white text-4xl hover:text-gray-300 transition-colors"
        >
          ✕
        </button>
        <img
          :src="getImageUrl(latestPembayaran.bukti_transfer)"
          alt="Bukti Transfer"
          class="max-w-full max-h-[90vh] rounded-lg shadow-2xl"
          @click.stop
        />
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
const route = useRoute()
const router = useRouter()

const pesanan = ref(null)
const loading = ref(true)
const actionLoading = ref(false)
const error = ref(null)
const showImageModal = ref(false)

// Toast notification
const showToast = ref(false)
const toastMessage = ref('')
const toastType = ref('success')

// Computed property untuk mendapatkan pembayaran terbaru
const latestPembayaran = computed(() => {
  if (!pesanan.value?.pembayaran) return null
  
  // Jika pembayaran adalah array, ambil yang pertama (terbaru)
  if (Array.isArray(pesanan.value.pembayaran)) {
    return pesanan.value.pembayaran.length > 0 ? pesanan.value.pembayaran[0] : null
  }
  
  // Jika pembayaran adalah object, return langsung
  return pesanan.value.pembayaran
})

// Get image URL
const getImageUrl = (imagePath) => {
  if (!imagePath) return ''
  
  // Jika sudah full URL, return langsung
  if (imagePath.startsWith('http')) return imagePath
  
  // Jika path relatif, gabungkan dengan base URL
  const baseUrl = API_URL.replace('/api', '')
  return `${baseUrl}/${imagePath}`
}

// Format date
const formatDate = (dateString) => {
  if (!dateString) return '-'
  const date = new Date(dateString)
  return date.toLocaleDateString('id-ID', {
    day: '2-digit',
    month: 'long',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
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

// Fetch pesanan detail
const fetchPesananDetail = async () => {
  loading.value = true
  error.value = null

  try {
    const pesananId = route.params.id

    const response = await fetch(`${API_URL}/pesanan/detail.php?id=${pesananId}`, {
      credentials: 'include'
    })

    // Check if response is ok
    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`)
    }

    // Get response text first to check if it's valid JSON
    const responseText = await response.text()
    
    // Log raw response for debugging
    console.log('Raw API Response:', responseText.substring(0, 200))

    // Try to parse JSON
    let result
    try {
      result = JSON.parse(responseText)
    } catch (parseError) {
      console.error('❌ JSON Parse Error:', parseError)
      console.error('Response text:', responseText)
      throw new Error('Response is not valid JSON. Server might be returning an error page.')
    }

    if (result.success) {
      pesanan.value = result.data
      console.log('✅ Detail pesanan loaded:', result.data)
      console.log('📦 Pembayaran data:', result.data.pembayaran)
    } else {
      error.value = result.message || 'Gagal memuat data pesanan'
      if (result.error) {
        console.error('❌ API Error:', result.error)
        console.error('File:', result.file)
        console.error('Line:', result.line)
      }
    }
  } catch (err) {
    error.value = err.message || 'Terjadi kesalahan saat memuat data'
    console.error('❌ Error fetching detail:', err)
  } finally {
    loading.value = false
  }
}

// Update status
const updateStatus = async (newStatus) => {
  const confirmMessage = newStatus === 'approved' 
    ? 'Apakah Anda yakin ingin menyetujui pesanan ini?'
    : 'Apakah Anda yakin ingin menolak pesanan ini?'

  if (!confirm(confirmMessage)) return

  actionLoading.value = true

  try {
    const response = await fetch(`${API_URL}/pesanan/update-status.php`, {
      method: 'POST',
      credentials: 'include',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        pesanan_id: pesanan.value.id,
        status: newStatus
      })
    })

    const result = await response.json()

    if (result.success) {
      displayToast(
        `✅ Pesanan berhasil ${newStatus === 'approved' ? 'disetujui' : 'ditolak'}`,
        'success'
      )
      
      // Refresh data
      await fetchPesananDetail()
    } else {
      displayToast('❌ Error: ' + result.message, 'error')
    }
  } catch (err) {
    console.error('Error updating status:', err)
    displayToast('❌ Terjadi kesalahan saat update status', 'error')
  } finally {
    actionLoading.value = false
  }
}

// Initial load
onMounted(() => {
  fetchPesananDetail()
})
</script>
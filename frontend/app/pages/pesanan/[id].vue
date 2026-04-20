<template>
  <div class="min-h-screen bg-gray-50 py-8">
    <div class="container mx-auto px-4 max-w-5xl">
      <!-- Loading -->
      <div v-if="loading" class="text-center py-12">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-red-600"></div>
        <p class="mt-4 text-gray-600">Memuat detail pesanan...</p>
      </div>

      <!-- Main Content -->
      <template v-else-if="pesanan">
        <!-- Header with Status -->
        <div class="bg-white rounded-xl shadow-xl overflow-hidden mb-8 border border-gray-100">
          <div class="bg-gradient-to-r from-red-600 to-red-700 p-8 text-white">
            <div class="flex justify-between items-start mb-6">
              <div>
                <h1 class="text-3xl font-bold mb-2">Detail Pesanan</h1>
                <p class="text-red-100">ID Pesanan: #{{ pesanan.id }}</p>
              </div>
              <div class="text-right">
                <span
                  :class="[
                    'inline-block px-6 py-3 rounded-lg text-sm font-bold shadow-lg',
                    pesanan.status === 'pending' ? 'bg-yellow-400 text-yellow-900' :
                    pesanan.status === 'approved' ? 'bg-green-400 text-green-900' :
                    'bg-red-400 text-red-900'
                  ]"
                >
                  {{ 
                    pesanan.status === 'pending' ? 'Menunggu Klarifikasi' :
                    pesanan.status === 'approved' ? 'Pembayaran Disetujui' :
                    'Pembayaran Ditolak'
                  }}
                </span>
                <p class="text-red-100 text-sm mt-2">{{ pesanan.created_at_formatted }}</p>
              </div>
            </div>

            <!-- Quick Payment Action -->
            <div v-if="pesanan.status === 'pending' && !latestPembayaran" 
                 class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-white font-bold text-lg mb-1">Upload Bukti Transfer</p>
                  <p class="text-red-100 text-sm">Segera upload bukti transfer untuk mengaktifkan tiket Anda</p>
                </div>
                <NuxtLink
                  :to="`/pembayaran/${pesanan.id}`"
                  class="px-8 py-4 bg-white text-red-600 font-bold rounded-lg hover:bg-red-50 transition-all shadow-lg hover:shadow-xl"
                >
                  Upload Sekarang →
                </NuxtLink>
              </div>
            </div>

            <!-- Payment Status Info -->
            <div v-else-if="latestPembayaran" 
                 class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
              <div class="flex items-center justify-between">
                <div class="flex-1">
                  <p class="text-white font-bold text-lg mb-1">
                    {{ 
                      latestPembayaran.status === 'menunggu' ? 'Menunggu Verifikasi' :
                      latestPembayaran.status === 'valid' ? 'Pembayaran Valid' :
                      'Pembayaran Ditolak'
                    }}
                  </p>
                  <p class="text-red-100 text-sm mb-2">
                    {{ 
                      latestPembayaran.status === 'menunggu' ? 'Bukti pembayaran sedang diverifikasi admin (1-24 jam)' :
                      latestPembayaran.status === 'valid' ? 'Tiket Anda sudah aktif dan siap digunakan' :
                      'Silakan upload ulang bukti pembayaran yang benar'
                    }}
                  </p>
                  <p v-if="latestPembayaran.status === 'menunggu'" class="text-red-100 text-xs">
                    💡 Butuh bantuan? Hubungi CS: <strong>0812-3456-7890 (WhatsApp)</strong>
                  </p>
                </div>
                <NuxtLink
                  v-if="latestPembayaran.status !== 'valid'"
                  :to="`/pembayaran/${pesanan.id}`"
                  class="px-6 py-3 bg-white/20 hover:bg-white/30 text-white font-bold rounded-lg transition-all border border-white/30"
                >
                  Lihat Detail →
                </NuxtLink>
              </div>
            </div>
          </div>

          <!-- Total Pembayaran -->
          <div class="bg-red-50 p-8 border-b border-gray-200">
            <div class="text-center">
              <p class="text-gray-600 text-sm font-medium mb-2">Total Pembayaran</p>
              <p class="text-5xl font-bold text-red-600 mb-3">{{ pesanan.total_harga_formatted }}</p>
              <p class="text-gray-600 text-base">
                {{ pesanan.jumlah_tiket }} tiket × {{ formatRupiah(pesanan.jadwal.harga_tiket) }}
              </p>
            </div>
          </div>
        </div>

        <!-- Route & Schedule Info -->
        <div class="grid md:grid-cols-2 gap-6 mb-8">
          <!-- Informasi Perjalanan -->
          <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Informasi Perjalanan</h2>
            
            <div class="space-y-6">
              <!-- Route -->
              <div>
                <div class="flex items-center justify-between mb-4">
                  <div class="flex-1">
                    <p class="text-sm text-gray-500 mb-1">Dari</p>
                    <p class="text-2xl font-bold text-gray-800">{{ pesanan.rute.kota_asal }}</p>
                  </div>
                  <div class="px-4">
                    <div class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center">
                      <span class="text-white text-xl">→</span>
                    </div>
                  </div>
                  <div class="flex-1 text-right">
                    <p class="text-sm text-gray-500 mb-1">Ke</p>
                    <p class="text-2xl font-bold text-gray-800">{{ pesanan.rute.kota_tujuan }}</p>
                  </div>
                </div>
                <div class="text-center">
                  <span class="inline-block px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-semibold">
                    {{ pesanan.rute.jarak_km }} km
                  </span>
                </div>
              </div>

              <!-- Date & Time -->
              <div class="bg-gray-50 rounded-lg p-4">
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <p class="text-xs text-gray-600 mb-1">Tanggal</p>
                    <p class="text-lg font-bold text-gray-800">{{ pesanan.jadwal.tanggal_formatted }}</p>
                  </div>
                  <div>
                    <p class="text-xs text-gray-600 mb-1">Waktu</p>
                    <p class="text-lg font-bold text-gray-800">{{ pesanan.jadwal.jam_formatted }} WIB</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Informasi Bus -->
          <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Informasi Bus</h2>
            
            <div class="space-y-4">
              <div class="bg-gray-50 rounded-lg p-5">
                <p class="text-sm text-gray-600 mb-2">Nama Bus</p>
                <p class="text-2xl font-bold text-gray-800">{{ pesanan.bus.nama }}</p>
              </div>

              <div class="grid grid-cols-2 gap-4">
                <div class="bg-gray-50 rounded-lg p-4">
                  <p class="text-xs text-gray-600 mb-1">Nomor Polisi</p>
                  <p class="text-lg font-bold text-gray-800">{{ pesanan.bus.nomor_polisi }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                  <p class="text-xs text-gray-600 mb-1">Kelas</p>
                  <p class="text-lg font-bold text-gray-800">{{ pesanan.bus.kelas }}</p>
                </div>
              </div>

              <div class="bg-red-50 rounded-lg p-4 border border-red-200">
                <div class="flex items-center justify-between">
                  <span class="text-gray-700 font-medium">Kapasitas Bus</span>
                  <span class="text-2xl font-bold text-red-600">{{ pesanan.bus.kapasitas }} kursi</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Tiket List -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8 border border-gray-100">
          <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-800">Daftar Tiket</h2>
            <span class="px-4 py-2 bg-red-100 text-red-700 rounded-lg text-sm font-bold">
              {{ pesanan.tiket.length }} Tiket
            </span>
          </div>

          <div class="space-y-4">
            <div
              v-for="(tiket, index) in pesanan.tiket"
              :key="tiket.id"
              class="bg-gray-50 border border-gray-200 rounded-lg p-6 hover:shadow-md transition-all"
            >
              <div class="flex justify-between items-center">
                <div class="flex-1">
                  <p class="font-bold text-xl text-gray-800 mb-2">{{ tiket.nama_penumpang }}</p>
                  <div class="flex flex-wrap gap-3 text-sm">
                    <div class="flex items-center gap-2 bg-white px-3 py-1 rounded border border-gray-300">
                      <span class="text-gray-500">Kode:</span>
                      <span class="font-mono font-bold text-gray-700">{{ tiket.kode_tiket }}</span>
                    </div>
                    <div v-if="tiket.nomor_kursi" class="flex items-center gap-2 bg-white px-3 py-1 rounded border border-gray-300">
                      <span class="text-gray-500">Kursi:</span>
                      <span class="font-bold text-gray-700">{{ tiket.nomor_kursi }}</span>
                    </div>
                  </div>
                </div>
                <span
                  :class="[
                    'px-5 py-2 rounded-lg text-sm font-bold',
                    tiket.status === 'aktif' ? 'bg-green-100 text-green-800' :
                    tiket.status === 'digunakan' ? 'bg-blue-100 text-blue-800' :
                    'bg-red-100 text-red-800'
                  ]"
                >
                  {{ tiket.status.toUpperCase() }}
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- Pemesan Info -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8 border border-gray-100">
          <h2 class="text-xl font-bold text-gray-800 mb-6">Informasi Pemesan</h2>
          
          <div class="grid md:grid-cols-2 gap-4">
            <div class="bg-gray-50 rounded-lg p-5">
              <p class="text-sm text-gray-600 mb-1">Nama</p>
              <p class="text-xl font-bold text-gray-800">{{ pesanan.pemesan.nama }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-5">
              <p class="text-sm text-gray-600 mb-1">Email</p>
              <p class="text-xl font-bold text-gray-800">{{ pesanan.pemesan.email }}</p>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-4">
          <NuxtLink
            to="/pesanan"
            class="flex-1 px-6 py-4 bg-gray-200 hover:bg-gray-300 text-gray-800 text-center font-semibold rounded-xl transition-all"
          >
            ← Kembali ke Daftar Pesanan
          </NuxtLink>
          
          <NuxtLink
            v-if="pesanan.status === 'pending'"
            :to="`/pembayaran/${pesanan.id}`"
            class="flex-1 px-6 py-4 bg-red-600 hover:bg-red-700 text-white text-center font-semibold rounded-xl transition-all shadow-lg hover:shadow-xl"
          >
            Upload Bukti Transfer →
          </NuxtLink>
        </div>
      </template>

      <!-- Error State -->
      <div v-else class="text-center py-12">
        <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <h3 class="text-2xl font-bold text-gray-800 mb-2">Pesanan Tidak Ditemukan</h3>
        <p class="text-gray-600 mb-6">Pesanan yang Anda cari tidak tersedia dalam sistem.</p>
        <NuxtLink
          to="/pesanan"
          class="inline-block px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg shadow-lg transition-all"
        >
          ← Kembali ke Daftar Pesanan
        </NuxtLink>
      </div>
    </div>
  </div>
</template>

<script setup>
definePageMeta({
  layout: 'default',
  middleware: 'auth'
})

const route = useRoute()
const config = useRuntimeConfig()
const API_URL = config.public.apiBase

const pesananId = route.params.id
const pesanan = ref(null)
const loading = ref(true)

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

// Fetch pesanan detail
const fetchPesananDetail = async () => {
  try {
    const response = await fetch(`${API_URL}/pesanan/detail.php?id=${pesananId}`, {
      credentials: 'include'
    })
    const result = await response.json()

    if (result.success) {
      pesanan.value = result.data
    } else {
      console.error('Error:', result.message)
    }
  } catch (error) {
    console.error('Error fetching pesanan:', error)
  } finally {
    loading.value = false
  }
}

// Format currency
const formatRupiah = (amount) => {
  return 'Rp ' + parseFloat(amount).toLocaleString('id-ID')
}

onMounted(() => {
  fetchPesananDetail()
})
</script>
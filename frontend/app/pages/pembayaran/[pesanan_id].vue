<template>
  <div class="min-h-screen bg-gray-50 py-8">
    <div class="container mx-auto px-4 max-w-4xl">
      <!-- Loading -->
      <div v-if="loading" class="text-center py-12">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-red-600"></div>
        <p class="mt-4 text-gray-600">Memuat informasi pembayaran...</p>
      </div>

      <!-- Main Content -->
      <template v-else-if="pesanan">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-xl overflow-hidden mb-8 border border-gray-100">
          <div class="bg-gradient-to-r from-red-600 to-red-700 p-8 text-white">
            <NuxtLink
              :to="`/pesanan/${pesananId}`"
              class="inline-flex items-center gap-2 text-white/80 hover:text-white mb-4 font-medium transition-colors"
            >
              ← Kembali ke Detail Pesanan
            </NuxtLink>
            
            <h1 class="text-3xl font-bold mb-2">
              {{ latestPembayaran ? 'Bukti Pembayaran' : 'Upload Bukti Transfer' }}
            </h1>
            <p class="text-red-100">ID Pesanan: #{{ pesananId }}</p>
          </div>

          <!-- Total Amount -->
          <div class="bg-red-50 p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-gray-600 text-sm mb-1">Total Pembayaran</p>
                <p class="text-3xl font-bold text-red-600">{{ pesanan.total_harga_formatted }}</p>
                <p class="text-gray-600 text-sm mt-1">
                  {{ pesanan.jumlah_tiket }} tiket × {{ formatRupiah(pesanan.jadwal.harga_tiket) }}
                </p>
              </div>
              <div class="text-right">
                <p class="text-xs text-gray-600 mb-1">Perjalanan</p>
                <p class="text-lg font-bold text-gray-800">{{ pesanan.rute.kota_asal }} → {{ pesanan.rute.kota_tujuan }}</p>
                <p class="text-sm text-gray-600">{{ pesanan.jadwal.tanggal_formatted }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Payment Status Display -->
        <div v-if="latestPembayaran" class="mb-8">
          <!-- Menunggu Verifikasi -->
          <div v-if="latestPembayaran.status === 'menunggu'" 
               class="bg-white rounded-xl shadow-lg p-6 border border-yellow-300">
            <div class="text-center mb-6">
              <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
              <h2 class="text-2xl font-bold text-gray-800 mb-2">Menunggu Verifikasi</h2>
              <p class="text-gray-600">Bukti pembayaran Anda sedang diverifikasi oleh admin</p>
            </div>

            <!-- Uploaded Payment Proof -->
            <div class="bg-yellow-50 rounded-lg p-6 mb-6 border border-yellow-200">
              <p class="font-bold text-gray-800 mb-4">Bukti Transfer yang Diupload</p>
              <div class="bg-white rounded-lg p-4 border border-gray-200">
                <img
                  :src="`${API_BASE}/${latestPembayaran.bukti_pembayaran}`"
                  alt="Bukti Transfer"
                  class="w-full max-w-md mx-auto rounded-lg shadow-md cursor-pointer hover:scale-105 transition-transform"
                  @click="openImageModal(`${API_BASE}/${latestPembayaran.bukti_pembayaran}`)"
                />
              </div>
              <div class="mt-4 text-sm text-gray-600">
                Diupload pada: {{ latestPembayaran.created_at_formatted }}
              </div>
            </div>

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
              <p class="text-gray-700 mb-2">
                Proses verifikasi biasanya memakan waktu <strong>1-24 jam</strong>. 
                Kami akan segera memproses pembayaran Anda.
              </p>
              <p class="text-gray-600 text-sm mb-3">
                Anda akan menerima notifikasi via email setelah pembayaran diverifikasi.
              </p>
              <div class="bg-white rounded-lg p-4 mt-3 border border-blue-300">
                <p class="text-gray-800 font-semibold mb-2">💡 Sudah Upload Bukti Pembayaran?</p>
                <p class="text-gray-700 text-sm mb-2">
                  Anda bisa menunggu proses verifikasi admin atau hubungi customer service kami jika membutuhkan bantuan lebih lanjut.
                </p>
                <div class="flex items-center gap-2 text-sm text-gray-700">
                  <span class="font-semibold">📞 CS:</span>
                  <span>0812-3456-7890 (WhatsApp)</span>
                </div>
              </div>
            </div>

            <!-- Upload Ulang Option -->
            <div class="flex gap-3">
              <button
                @click="showUploadForm = true"
                class="flex-1 px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition-all"
              >
                Upload Bukti Baru
              </button>
              <NuxtLink
                :to="`/pesanan/${pesananId}`"
                class="flex-1 px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-800 text-center font-semibold rounded-lg transition-all"
              >
                Kembali
              </NuxtLink>
            </div>
          </div>

          <!-- Payment Valid -->
          <div v-else-if="latestPembayaran.status === 'valid'" 
               class="bg-white rounded-xl shadow-lg p-6 border border-green-300">
            <div class="text-center mb-6">
              <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
              </div>
              <h2 class="text-2xl font-bold text-green-600 mb-2">Pembayaran Valid</h2>
              <p class="text-gray-600">Tiket Anda sudah aktif dan siap digunakan</p>
            </div>

            <!-- Success Info -->
            <div class="bg-green-50 rounded-lg p-6 mb-6 border border-green-200">
              <p class="font-bold text-gray-800 mb-2">Pembayaran Disetujui</p>
              <p class="text-gray-600 text-sm mb-4">
                Terima kasih! Pembayaran Anda telah diverifikasi dan {{ pesanan.jumlah_tiket }} tiket Anda sudah aktif.
              </p>
              
              <!-- Status Information -->
              <div class="bg-white rounded-lg p-4 space-y-2 text-sm">
                <div class="flex items-start gap-2">
                  <svg class="w-5 h-5 text-green-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <p class="text-gray-700"><strong>Status Aktif:</strong> Tiket dapat didownload dan digunakan untuk perjalanan</p>
                </div>
                <div class="flex items-start gap-2">
                  <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                  <p class="text-gray-700"><strong>Status Selesai:</strong> Otomatis berubah setelah perjalanan sampai tujuan</p>
                </div>
              </div>
            </div>

            <!-- Uploaded Payment Proof -->
            <div class="bg-gray-50 rounded-lg p-6 mb-6">
              <p class="font-bold text-gray-800 mb-4">Bukti Transfer</p>
              <img
                :src="`${API_BASE}/${latestPembayaran.bukti_pembayaran}`"
                alt="Bukti Transfer"
                class="w-full max-w-md mx-auto rounded-lg shadow-md border border-gray-200 cursor-pointer hover:scale-105 transition-transform"
                @click="openImageModal(`${API_BASE}/${latestPembayaran.bukti_pembayaran}`)"
              />
            </div>

            <NuxtLink
              :to="`/pesanan/${pesananId}`"
              class="block w-full px-6 py-4 bg-green-600 hover:bg-green-700 text-white text-center font-semibold rounded-lg shadow-lg transition-all"
            >
              Lihat Detail Tiket →
            </NuxtLink>
          </div>

          <!-- Payment Rejected -->
          <div v-else-if="latestPembayaran.status === 'tidak_valid'" 
               class="bg-white rounded-xl shadow-lg p-6 border border-red-300 mb-8">
            <div class="text-center mb-6">
              <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </div>
              <h2 class="text-2xl font-bold text-red-600 mb-2">Pembayaran Ditolak</h2>
              <p class="text-gray-600">Bukti transfer yang Anda upload tidak valid</p>
            </div>

            <!-- Rejected Payment Proof -->
            <div class="bg-red-50 border border-red-200 rounded-lg p-6 mb-6">
              <p class="font-bold text-gray-800 mb-4">Bukti Transfer yang Ditolak</p>
              <img
                :src="`${API_BASE}/${latestPembayaran.bukti_pembayaran}`"
                alt="Bukti Transfer Ditolak"
                class="w-full max-w-md mx-auto rounded-lg shadow-md opacity-50 cursor-pointer"
                @click="openImageModal(`${API_BASE}/${latestPembayaran.bukti_pembayaran}`)"
              />
            </div>

            <div class="bg-yellow-50 border border-yellow-300 rounded-lg p-6 mb-4">
              <p class="font-bold text-gray-800 mb-2">Silakan Upload Ulang</p>
              <p class="text-gray-700 text-sm mb-3">
                Kemungkinan penyebab penolakan:
              </p>
              <ul class="text-gray-600 text-sm space-y-1 list-disc list-inside mb-4">
                <li>Bukti transfer tidak jelas atau blur</li>
                <li>Jumlah transfer tidak sesuai</li>
                <li>Bukti transfer palsu atau sudah pernah digunakan</li>
                <li>Format file tidak didukung</li>
              </ul>
              <p class="text-gray-700 font-medium mb-3">
                Pastikan bukti transfer yang Anda upload jelas dan sesuai dengan total pembayaran.
              </p>
              <div class="bg-white rounded-lg p-3 border border-yellow-400">
                <p class="text-gray-700 text-sm">
                  💡 <strong>Butuh bantuan?</strong> Hubungi customer service kami di <strong>0812-3456-7890 (WhatsApp)</strong>
                </p>
              </div>
            </div>

            <button
              @click="showUploadForm = true"
              class="w-full px-6 py-4 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg transition-all"
            >
              Upload Bukti Transfer Baru
            </button>
          </div>
        </div>

        <!-- Upload Form - Show when no payment OR rejected OR button clicked -->
        <div v-if="!latestPembayaran || latestPembayaran.status === 'tidak_valid' || showUploadForm" 
             class="space-y-6">
          
          <!-- Important Warning (only show if no payment yet) -->
          <div v-if="!latestPembayaran" class="bg-red-50 border-l-4 border-red-600 p-6 rounded-lg">
            <h3 class="font-bold text-red-800 mb-3">Peringatan Penting</h3>
            <div class="space-y-2 text-sm text-red-700">
              <p><strong>Status Tiket:</strong></p>
              <ul class="list-disc list-inside space-y-1 ml-4">
                <li><strong>Aktif:</strong> Tiket dapat didownload dan digunakan setelah pembayaran disetujui</li>
                <li><strong>Selesai:</strong> Status otomatis berubah setelah perjalanan sampai tujuan</li>
                <li><strong>Batal:</strong> Pesanan akan dibatalkan jika tidak upload bukti atau mencoba menipu dengan bukti tidak valid</li>
              </ul>
              <p class="mt-3 font-semibold">Harap upload bukti pembayaran yang valid untuk menghindari pembatalan pesanan.</p>
              <div class="bg-white rounded-lg p-3 mt-3 border border-red-300">
                <p class="text-gray-800">
                  💡 <strong>Butuh bantuan?</strong> Hubungi CS: <strong>0812-3456-7890 (WhatsApp)</strong>
                </p>
              </div>
            </div>
          </div>

          <!-- Upload Instructions -->
          <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <h2 class="text-xl font-bold text-gray-800 mb-6">
              {{ showUploadForm && latestPembayaran ? 'Upload Bukti Transfer Baru' : 'Cara Upload Bukti Transfer' }}
            </h2>

            <div class="space-y-4">
              <!-- Step 1 -->
              <div class="flex gap-4">
                <div class="w-8 h-8 bg-red-600 text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">
                  1
                </div>
                <div class="flex-1">
                  <p class="font-bold text-gray-800 mb-2">Lakukan Transfer</p>
                  <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <p class="text-gray-700 mb-2">
                      Transfer sejumlah <span class="font-bold text-red-600 text-xl">{{ pesanan.total_harga_formatted }}</span> ke rekening yang telah ditentukan
                    </p>
                    <p class="text-sm text-gray-600">
                      Pastikan nominal transfer sesuai dengan total pembayaran dan gunakan metode transfer bank yang valid
                    </p>
                  </div>
                </div>
              </div>

              <!-- Step 2 -->
              <div class="flex gap-4">
                <div class="w-8 h-8 bg-red-600 text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">
                  2
                </div>
                <div class="flex-1">
                  <p class="font-bold text-gray-800 mb-2">Ambil Screenshot atau Foto</p>
                  <p class="text-gray-600 text-sm">
                    Ambil screenshot atau foto bukti transfer dari mobile banking, m-banking, atau struk ATM Anda
                  </p>
                </div>
              </div>

              <!-- Step 3 -->
              <div class="flex gap-4">
                <div class="w-8 h-8 bg-red-600 text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">
                  3
                </div>
                <div class="flex-1">
                  <p class="font-bold text-gray-800 mb-2">Upload Bukti Transfer</p>
                  <p class="text-gray-600 text-sm">
                    Upload bukti transfer pada form di bawah ini dan tunggu verifikasi dari admin
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- UPLOAD FORM -->
          <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Upload Bukti Transfer</h2>

            <form @submit.prevent="uploadBukti" class="space-y-6">
              
              <!-- FILE PREVIEW -->
              <div v-if="selectedFile && previewUrl" 
                   class="bg-green-50 rounded-lg p-6 border border-green-300">
                <div class="text-center mb-4">
                  <p class="font-bold text-gray-800 text-lg mb-2">File Terpilih</p>
                  <p class="text-gray-600 text-sm">Preview gambar bukti transfer Anda</p>
                </div>
                
                <div class="bg-white rounded-lg p-4 shadow-md">
                  <img :src="previewUrl" alt="Preview" class="w-full max-w-lg mx-auto rounded-lg border border-gray-200" />
                </div>
                
                <div class="mt-4 text-center space-y-2">
                  <p class="text-sm text-gray-700 font-bold">{{ selectedFile.name }}</p>
                  <p class="text-sm text-gray-500">Ukuran: {{ formatFileSize(selectedFile.size) }}</p>
                  <button
                    type="button"
                    @click="clearFile"
                    class="px-6 py-2 bg-red-500 hover:bg-red-600 text-white font-semibold rounded-lg transition-all"
                  >
                    Hapus & Pilih Ulang
                  </button>
                </div>
              </div>

              <!-- FILE INPUT AREA -->
              <div v-else>
                <div 
                  class="border-2 border-dashed rounded-lg p-12 text-center transition-all cursor-pointer"
                  :class="dragOver ? 'border-red-500 bg-red-50' : 'border-gray-300 hover:border-red-500 hover:bg-gray-50'"
                  @click="$refs.fileInput.click()"
                  @dragover.prevent="dragOver = true"
                  @dragleave.prevent="dragOver = false"
                  @drop.prevent="handleDrop">
                  
                  <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                  </svg>
                  
                  <p class="text-xl font-bold text-gray-800 mb-2">
                    Klik atau Drop File Disini
                  </p>
                  
                  <p class="text-gray-600 mb-4">
                    Upload foto/screenshot bukti transfer Anda
                  </p>
                  
                  <input
                    type="file"
                    ref="fileInput"
                    @change="handleFileChange"
                    accept="image/jpeg,image/jpg,image/png,application/pdf"
                    class="hidden"
                  />
                  
                  <div class="inline-block px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition-all">
                    Pilih File dari Perangkat
                  </div>
                  
                  <div class="mt-4 flex items-center justify-center gap-4 text-sm text-gray-500">
                    <span>Format: JPG, PNG, PDF</span>
                    <span>•</span>
                    <span>Maks. 5MB</span>
                  </div>
                </div>
              </div>

              <!-- Upload Notes -->
              <div class="bg-yellow-50 border border-yellow-300 rounded-lg p-4">
                <p class="font-bold text-gray-800 mb-3">Tips Penting Sebelum Upload:</p>
                <ul class="text-sm text-gray-700 space-y-2">
                  <li class="flex items-start gap-2">
                    <span class="text-green-600 font-bold">✓</span>
                    <span>Foto harus jelas dan tidak blur</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <span class="text-green-600 font-bold">✓</span>
                    <span>Nominal transfer harus terlihat jelas</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <span class="text-green-600 font-bold">✓</span>
                    <span>Tanggal & waktu transfer harus terlihat</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <span class="text-green-600 font-bold">✓</span>
                    <span>Format: JPG, PNG, atau PDF (maks. 5MB)</span>
                  </li>
                </ul>
              </div>

              <!-- SUBMIT BUTTON -->
              <div class="flex gap-3">
                <button
                  v-if="showUploadForm && latestPembayaran"
                  type="button"
                  @click="showUploadForm = false; clearFile()"
                  class="flex-1 px-6 py-4 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-lg transition-all"
                >
                  Batal
                </button>
                <button
                  type="submit"
                  :disabled="!selectedFile || uploading"
                  class="flex-1 px-6 py-4 bg-red-600 hover:bg-red-700 text-white font-bold text-lg rounded-lg shadow-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  {{ uploading ? 'Sedang Mengupload...' : 'Upload Bukti Transfer' }}
                </button>
              </div>
              
              <p v-if="!selectedFile" class="text-center text-gray-500 text-sm">
                Silakan pilih file terlebih dahulu sebelum upload
              </p>
            </form>
          </div>
        </div>

        <!-- Back to Order Detail -->
        <div v-if="!showUploadForm" class="mt-6">
          <NuxtLink
            :to="`/pesanan/${pesananId}`"
            class="block w-full px-6 py-4 bg-gray-200 hover:bg-gray-300 text-gray-800 text-center font-semibold rounded-xl transition-all"
          >
            ← Kembali ke Detail Pesanan
          </NuxtLink>
        </div>
      </template>

      <!-- Error State -->
      <div v-else class="text-center py-12">
        <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <h3 class="text-2xl font-bold text-gray-800 mb-2">Pesanan Tidak Ditemukan</h3>
        <p class="text-gray-600 mb-6">Pesanan yang Anda cari tidak tersedia.</p>
        <NuxtLink
          to="/pesanan"
          class="inline-block px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg shadow-lg transition-all"
        >
          ← Kembali ke Daftar Pesanan
        </NuxtLink>
      </div>
    </div>

    <!-- Image Modal -->
    <div v-if="showImageModal" 
         class="fixed inset-0 bg-black bg-opacity-75 z-50 flex items-center justify-center p-4"
         @click="closeImageModal">
      <div class="relative max-w-4xl w-full">
        <button
          @click="closeImageModal"
          class="absolute -top-10 right-0 text-white hover:text-gray-300 text-xl font-bold"
        >
          ✕ Tutup
        </button>
        <img :src="modalImageUrl" alt="Bukti Transfer" class="w-full rounded-lg shadow-2xl" />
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
const API_BASE = config.public.apiBase.replace('/api', '')

const pesananId = route.params.pesanan_id
const pesanan = ref(null)
const loading = ref(true)
const uploading = ref(false)
const selectedFile = ref(null)
const previewUrl = ref(null)
const fileInput = ref(null)
const dragOver = ref(false)
const showUploadForm = ref(false)
const showImageModal = ref(false)
const modalImageUrl = ref('')

// Computed property untuk mendapatkan pembayaran terbaru
const latestPembayaran = computed(() => {
  if (!pesanan.value?.pembayaran) return null
  
  if (Array.isArray(pesanan.value.pembayaran)) {
    return pesanan.value.pembayaran.length > 0 ? pesanan.value.pembayaran[0] : null
  }
  
  return pesanan.value.pembayaran
})

// Open image modal
const openImageModal = (imageUrl) => {
  modalImageUrl.value = imageUrl
  showImageModal.value = true
}

// Close image modal
const closeImageModal = () => {
  showImageModal.value = false
  modalImageUrl.value = ''
}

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

// Handle file change
const handleFileChange = (event) => {
  const file = event.target.files[0]
  if (file) {
    processFile(file)
  }
}

// Handle drag and drop
const handleDrop = (event) => {
  dragOver.value = false
  const file = event.dataTransfer.files[0]
  if (file) {
    processFile(file)
  }
}

// Process selected file
const processFile = (file) => {
  const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf']
  if (!allowedTypes.includes(file.type)) {
    alert('Tipe file tidak diizinkan! Hanya JPG, PNG, atau PDF yang diperbolehkan.')
    return
  }

  if (file.size > 5 * 1024 * 1024) {
    alert('Ukuran file terlalu besar! Maksimal ukuran file adalah 5MB.')
    return
  }

  selectedFile.value = file

  if (file.type.startsWith('image/')) {
    const reader = new FileReader()
    reader.onload = (e) => {
      previewUrl.value = e.target.result
    }
    reader.readAsDataURL(file)
  } else {
    previewUrl.value = null
  }
}

// Clear selected file
const clearFile = () => {
  selectedFile.value = null
  previewUrl.value = null
  if (fileInput.value) {
    fileInput.value.value = ''
  }
}

// Upload bukti pembayaran
const uploadBukti = async () => {
  if (!selectedFile.value) {
    alert('Silakan pilih file terlebih dahulu!')
    return
  }

  uploading.value = true

  try {
    const formData = new FormData()
    formData.append('pesanan_id', pesananId)
    formData.append('bukti_pembayaran', selectedFile.value)

    const response = await fetch(`${API_URL}/pembayaran/upload.php`, {
      method: 'POST',
      credentials: 'include',
      body: formData
    })
    
    const responseText = await response.text()
    
    if (!responseText || responseText.trim() === '') {
      throw new Error('Server mengembalikan response kosong.')
    }
    
    let result
    try {
      result = JSON.parse(responseText)
    } catch (parseError) {
      console.error('JSON Parse Error:', parseError)
      console.error('Response:', responseText.substring(0, 500))
      throw new Error('Server mengembalikan response yang tidak valid.')
    }

    if (result.success) {
      alert('Bukti transfer berhasil diupload! Mohon tunggu verifikasi dari admin (1-24 jam).')
      await fetchPesananDetail()
      clearFile()
      showUploadForm.value = false
    } else {
      alert('Gagal upload: ' + result.message)
    }
  } catch (error) {
    console.error('Error uploading:', error)
    alert('Terjadi kesalahan saat upload: ' + error.message)
  } finally {
    uploading.value = false
  }
}

// Format currency
const formatRupiah = (amount) => {
  return 'Rp ' + parseFloat(amount).toLocaleString('id-ID')
}

// Format file size
const formatFileSize = (bytes) => {
  if (bytes < 1024) return bytes + ' B'
  if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(2) + ' KB'
  return (bytes / (1024 * 1024)).toFixed(2) + ' MB'
}

onMounted(() => {
  fetchPesananDetail()
})
</script>
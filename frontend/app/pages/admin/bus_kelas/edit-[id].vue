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
          <h1 class="text-3xl font-bold text-gray-800">Edit Kelas Bus</h1>
          <p class="text-gray-500 mt-1">Perbarui informasi kelas bus</p>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loadingData" class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-red-600"></div>
        <p class="text-gray-600 mt-4">Memuat data kelas bus...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <svg class="w-16 h-16 text-red-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <p class="text-red-600 mb-4">{{ error }}</p>
        <button 
          @click="fetchBusKelas" 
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
        <form @submit.prevent="handleSubmit" class="space-y-6">
          <!-- Info Alert -->
          <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
            <div class="flex items-start">
              <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
              </svg>
              <div>
                <p class="font-semibold text-blue-800">Info</p>
                <p class="text-blue-700">ID Kelas: #{{ formData.id }}</p>
              </div>
            </div>
          </div>

          <!-- Nama Kelas -->
          <div class="form-group">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Nama Kelas <span class="text-red-600">*</span>
            </label>
            <input 
              v-model="formData.nama_kelas" 
              type="text" 
              class="w-full px-4 py-3 border-2 rounded-lg transition-colors focus:outline-none"
              :class="errors.includes('Nama kelas tidak boleh kosong') ? 'border-red-500 focus:border-red-600' : 'border-gray-300 focus:border-red-500'"
              placeholder="Contoh: Ekonomi, Bisnis, Eksekutif"
              required
            >
            <p class="mt-2 text-sm text-gray-500">Maksimal 50 karakter</p>
          </div>

          <!-- Harga Tambahan -->
          <div class="form-group">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Harga Tambahan <span class="text-red-600">*</span>
            </label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <span class="text-gray-500 font-medium">Rp</span>
              </div>
              <input 
                v-model="formData.harga_tambahan" 
                type="number" 
                step="0.01"
                min="0"
                class="w-full pl-12 pr-4 py-3 border-2 rounded-lg transition-colors focus:outline-none"
                :class="errors.includes('Harga tambahan harus berupa angka') ? 'border-red-500 focus:border-red-600' : 'border-gray-300 focus:border-red-500'"
                placeholder="0"
                required
              >
            </div>
            <p class="mt-2 text-sm text-gray-500">Harga tambahan untuk kelas ini (gunakan 0 jika tidak ada)</p>

            <!-- Preview Harga -->
            <div v-if="formData.harga_tambahan > 0" class="mt-3 p-4 bg-gradient-to-r from-green-50 to-green-100 border border-green-200 rounded-lg">
              <p class="text-sm text-green-800 font-medium flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Preview: <span class="font-bold">{{ formatRupiah(formData.harga_tambahan) }}</span>
              </p>
            </div>
          </div>

          <!-- Error Alert -->
          <div v-if="error && !loadingData" class="bg-red-50 border-l-4 border-red-500 p-4 rounded">
            <div class="flex items-start">
              <svg class="w-5 h-5 text-red-500 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
              </svg>
              <div>
                <p class="font-semibold text-red-800">Error!</p>
                <p class="text-red-700">{{ error }}</p>
                <ul v-if="errors.length > 0" class="mt-2 space-y-1">
                  <li v-for="(err, index) in errors" :key="index" class="text-sm text-red-600 flex items-start gap-2">
                    <span class="mt-0.5">•</span>
                    <span>{{ err }}</span>
                  </li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t-2 border-gray-200">
            <NuxtLink 
              to="/admin/bus_kelas" 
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
              :disabled="loading"
            >
              <svg v-if="!loading" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
              </svg>
              <svg v-else class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              {{ loading ? 'Menyimpan...' : 'Simpan Perubahan' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
definePageMeta({
  layout: 'admin',
  middleware: 'admin'
})

const api = useApi()
const router = useRouter()
const route = useRoute()

const id = computed(() => route.params.id)

const formData = ref({
  id: 0,
  nama_kelas: '',
  harga_tambahan: 0
})

const loadingData = ref(false)
const loading = ref(false)
const error = ref(null)
const errors = ref([])

const formatRupiah = (amount) => {
  return 'Rp ' + Number(amount).toLocaleString('id-ID')
}

const fetchBusKelas = async () => {
  try {
    loadingData.value = true
    error.value = null

    const response = await api.get(`/bus_kelas/detail.php?id=${id.value}`)

    if (response.success) {
      formData.value = {
        id: response.data.id,
        nama_kelas: response.data.nama_kelas,
        harga_tambahan: response.data.harga_tambahan
      }
    }
  } catch (err) {
    error.value = err.message || 'Gagal memuat data'
    if (err.status === 404) {
      setTimeout(() => router.push('/admin/bus_kelas'), 2000)
    }
  } finally {
    loadingData.value = false
  }
}

const handleSubmit = async () => {
  try {
    loading.value = true
    error.value = null
    errors.value = []

    const response = await api.put('/bus_kelas/update.php', formData.value)

    if (response.success) {
      router.push('/admin/bus_kelas')
    }
  } catch (err) {
    error.value = err.message || 'Gagal menyimpan data'
    if (err.errors) {
      errors.value = err.errors
    }
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchBusKelas()
})
</script>
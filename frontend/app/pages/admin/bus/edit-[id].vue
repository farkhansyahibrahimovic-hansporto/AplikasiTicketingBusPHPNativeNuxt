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
          <h1 class="text-3xl font-bold text-gray-800">Edit Bus</h1>
          <p class="text-gray-500 mt-1">Perbarui informasi bus</p>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loadingData" class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-red-600"></div>
        <p class="text-gray-600 mt-4">Memuat data bus...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="error && loadingData" class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <svg class="w-16 h-16 text-red-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <p class="text-red-600 mb-4">{{ error }}</p>
        <button 
          @click="fetchBus" 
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
                <p class="text-blue-700">ID Bus: #{{ formData.id }}</p>
              </div>
            </div>
          </div>

          <!-- Nama Bus -->
          <div class="form-group">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Nama Bus <span class="text-red-600">*</span>
            </label>
            <input 
              v-model="formData.nama_bus" 
              type="text" 
              class="w-full px-4 py-3 border-2 rounded-lg transition-colors focus:outline-none border-gray-300 focus:border-red-500"
              placeholder="Contoh: Harapan Jaya 01"
              required
            >
          </div>

          <!-- Nomor Polisi -->
          <div class="form-group">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Nomor Polisi <span class="text-red-600">*</span>
            </label>
            <input 
              v-model="formData.nomor_polisi" 
              type="text" 
              class="w-full px-4 py-3 border-2 rounded-lg transition-colors focus:outline-none border-gray-300 focus:border-red-500 font-mono uppercase"
              placeholder="Contoh: B 1234 ABC"
              required
            >
            <p class="mt-2 text-sm text-gray-500">Format: B 1234 ABC</p>
          </div>

          <!-- Kelas Bus -->
          <div class="form-group">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Kelas Bus <span class="text-red-600">*</span>
            </label>
            <select
              v-model="formData.kelas_id"
              class="w-full px-4 py-3 border-2 rounded-lg transition-colors focus:outline-none border-gray-300 focus:border-red-500"
              required
            >
              <option value="">Pilih Kelas Bus</option>
              <option v-for="kelas in busKelasList" :key="kelas.id" :value="kelas.id">
                {{ kelas.nama_kelas }}
              </option>
            </select>
          </div>

          <!-- Kapasitas & Jenis Mesin -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="form-group">
              <label class="block text-sm font-semibold text-gray-700 mb-2">
                Kapasitas <span class="text-red-600">*</span>
              </label>
              <input 
                v-model="formData.kapasitas" 
                type="number" 
                min="1"
                max="100"
                class="w-full px-4 py-3 border-2 rounded-lg transition-colors focus:outline-none border-gray-300 focus:border-red-500"
                placeholder="40"
                required
              >
              <p class="mt-2 text-sm text-gray-500">Maksimal 100 kursi</p>
            </div>

            <div class="form-group">
              <label class="block text-sm font-semibold text-gray-700 mb-2">
                Jenis Mesin <span class="text-red-600">*</span>
              </label>
              <input 
                v-model="formData.jenis_mesin" 
                type="text" 
                class="w-full px-4 py-3 border-2 rounded-lg transition-colors focus:outline-none border-gray-300 focus:border-red-500"
                placeholder="Contoh: Diesel Euro 5"
                required
              >
            </div>
          </div>

          <!-- Deskripsi -->
          <div class="form-group">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Deskripsi
            </label>
            <textarea 
              v-model="formData.deskripsi" 
              rows="3"
              class="w-full px-4 py-3 border-2 rounded-lg transition-colors focus:outline-none border-gray-300 focus:border-red-500"
              placeholder="Deskripsi tambahan tentang bus..."
            ></textarea>
          </div>

          <!-- Foto Upload/Update -->
          <div class="form-group">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Foto Bus <span class="text-gray-500 font-normal">(Opsional)</span>
            </label>
            <div class="space-y-3">
              <!-- Current Photo -->
              <div v-if="currentPhotoUrl && !photoPreview && !removePhoto" class="relative w-full max-w-md">
                <img :src="currentPhotoUrl" alt="Foto Bus" class="w-full h-48 object-cover rounded-lg border-2 border-gray-300">
                <div class="absolute top-2 right-2 flex gap-2">
                  <button 
                    type="button" 
                    @click="$refs.photoInput.click()" 
                    class="p-2 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition-colors shadow-lg"
                    title="Ganti Foto"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                  </button>
                  <button 
                    type="button" 
                    @click="handleRemovePhoto" 
                    class="p-2 bg-red-600 text-white rounded-full hover:bg-red-700 transition-colors shadow-lg"
                    title="Hapus Foto"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                  </button>
                </div>
                <p class="text-xs text-gray-500 mt-2">Foto saat ini</p>
              </div>

              <!-- New Photo Preview -->
              <div v-if="photoPreview" class="relative w-full max-w-md">
                <img :src="photoPreview" alt="Preview" class="w-full h-48 object-cover rounded-lg border-2 border-green-300">
                <button 
                  type="button" 
                  @click="cancelPhotoChange" 
                  class="absolute top-2 right-2 p-2 bg-red-600 text-white rounded-full hover:bg-red-700 transition-colors shadow-lg"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
                <p class="text-xs text-green-600 mt-2">Foto baru (belum disimpan)</p>
              </div>
              
              <!-- Upload Button (when no photo) -->
              <div v-if="!currentPhotoUrl && !photoPreview && !removePhoto" class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-red-400 transition-colors">
                <input 
                  ref="photoInput"
                  type="file" 
                  accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
                  class="hidden"
                  @change="handlePhotoSelect"
                >
                <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <button 
                  type="button"
                  @click="$refs.photoInput.click()" 
                  class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium"
                >
                  Pilih Foto
                </button>
                <p class="text-sm text-gray-500 mt-2">JPG, PNG, GIF, WEBP (Max 5MB)</p>
              </div>

              <!-- Hidden file input -->
              <input 
                ref="photoInput"
                type="file" 
                accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
                class="hidden"
                @change="handlePhotoSelect"
              >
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
              to="/admin/bus" 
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
const config = useRuntimeConfig()

const id = computed(() => route.params.id)

const formData = ref({
  id: 0,
  nama_bus: '',
  nomor_polisi: '',
  kapasitas: '',
  kelas_id: '',
  jenis_mesin: '',
  deskripsi: ''
})

const photoFile = ref(null)
const photoPreview = ref(null)
const photoInput = ref(null)
const currentPhotoUrl = ref(null)
const removePhoto = ref(false)
const busKelasList = ref([])
const loadingData = ref(false)
const loading = ref(false)
const error = ref(null)
const errors = ref([])

const fetchBusKelas = async () => {
  try {
    const response = await api.get('/bus_kelas/list.php')
    if (response.success) {
      busKelasList.value = response.data
    }
  } catch (err) {
    console.error('Error fetching bus kelas:', err)
  }
}

const fetchBus = async () => {
  try {
    loadingData.value = true
    error.value = null

    const response = await api.get(`/bus/detail.php?id=${id.value}`)

    if (response.success) {
      formData.value = {
        id: response.data.id,
        nama_bus: response.data.nama_bus,
        nomor_polisi: response.data.nomor_polisi,
        kapasitas: response.data.kapasitas,
        kelas_id: response.data.kelas_id,
        jenis_mesin: response.data.jenis_mesin,
        deskripsi: response.data.deskripsi
      }
      currentPhotoUrl.value = response.data.foto_url
    }
  } catch (err) {
    error.value = err.message || 'Gagal memuat data'
    if (err.status === 404) {
      setTimeout(() => router.push('/admin/bus'), 2000)
    }
  } finally {
    loadingData.value = false
  }
}

const handlePhotoSelect = (event) => {
  const file = event.target.files[0]
  if (!file) return

  // Validate file type
  const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp']
  if (!validTypes.includes(file.type)) {
    alert('Format foto tidak valid! Gunakan JPG, PNG, GIF, atau WEBP')
    return
  }

  // Validate file size (5MB)
  if (file.size > 5 * 1024 * 1024) {
    alert('Ukuran foto terlalu besar! Maksimal 5MB')
    return
  }

  photoFile.value = file
  removePhoto.value = false

  // Create preview
  const reader = new FileReader()
  reader.onload = (e) => {
    photoPreview.value = e.target.result
  }
  reader.readAsDataURL(file)
}

const handleRemovePhoto = () => {
  removePhoto.value = true
  currentPhotoUrl.value = null
  photoFile.value = null
  photoPreview.value = null
}

const cancelPhotoChange = () => {
  photoFile.value = null
  photoPreview.value = null
  if (photoInput.value) {
    photoInput.value.value = ''
  }
}

const handleSubmit = async () => {
  try {
    loading.value = true
    error.value = null
    errors.value = []

    const baseURL = config.public.apiBase
    const sessionId = api.getSessionId()

    // Use FormData if photo exists or needs to be removed
    if (photoFile.value || removePhoto.value) {
      const formDataToSend = new FormData()
      formDataToSend.append('id', formData.value.id)
      formDataToSend.append('nama_bus', formData.value.nama_bus)
      formDataToSend.append('nomor_polisi', formData.value.nomor_polisi)
      formDataToSend.append('kapasitas', formData.value.kapasitas)
      formDataToSend.append('kelas_id', formData.value.kelas_id)
      formDataToSend.append('jenis_mesin', formData.value.jenis_mesin)
      formDataToSend.append('deskripsi', formData.value.deskripsi)
      
      if (photoFile.value) {
        formDataToSend.append('foto', photoFile.value)
      }
      
      if (removePhoto.value) {
        formDataToSend.append('remove_foto', 'true')
      }

      const response = await fetch(`${baseURL}/bus/update.php`, {
        method: 'POST',
        credentials: 'include',
        headers: {
          ...(sessionId && { 'X-Session-ID': sessionId })
        },
        body: formDataToSend
      })

      const data = await response.json()

      if (data.success) {
        router.push('/admin/bus')
      } else {
        error.value = data.message || 'Gagal menyimpan data'
        if (data.errors) {
          errors.value = data.errors
        }
      }
    } else {
      // Use regular API call without photo changes
      const response = await api.put('/bus/update.php', formData.value)

      if (response.success) {
        router.push('/admin/bus')
      }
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
  fetchBus()
})
</script>
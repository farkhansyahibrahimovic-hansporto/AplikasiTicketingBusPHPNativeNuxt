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
        <h1 class="text-3xl font-bold text-gray-800">🎫 Manajemen Tiket</h1>
        <p class="text-gray-500 mt-1">Kelola dan pantau semua tiket penumpang</p>
      </div>

      <!-- Statistics Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-600 text-sm mb-1">Total Tiket</p>
              <p class="text-3xl font-bold text-gray-800">{{ stats.total_tiket || 0 }}</p>
            </div>
            <div class="text-4xl">🎫</div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-600 text-sm mb-1">Tiket Aktif</p>
              <p class="text-3xl font-bold text-green-600">{{ stats.aktif || 0 }}</p>
            </div>
            <div class="text-4xl">✅</div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-600 text-sm mb-1">Terpakai</p>
              <p class="text-3xl font-bold text-blue-600">{{ stats.digunakan || 0 }}</p>
            </div>
            <div class="text-4xl">🎟️</div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-600 text-sm mb-1">Dibatalkan</p>
              <p class="text-3xl font-bold text-red-600">{{ stats.batal || 0 }}</p>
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
              🔍 Cari Tiket
            </label>
            <div class="relative">
              <input
                v-model="search"
                @input="handleSearchChange"
                type="text"
                placeholder="Cari kode tiket, nama penumpang..."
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
              <option value="aktif">✅ Aktif</option>
              <option value="digunakan">🎟️ Terpakai</option>
              <option value="batal">❌ Dibatalkan</option>
            </select>
          </div>
        </div>

        <!-- Quick Stats -->
        <div class="mt-4 flex items-center justify-between text-sm text-gray-600">
          <span>Menampilkan {{ tiketList.length }} dari {{ totalItems }} tiket</span>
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

      <!-- Error State -->
      <div v-else-if="error" class="bg-white rounded-xl shadow-sm p-8 text-center border border-gray-100 mb-6">
        <div class="text-6xl mb-4">⚠️</div>
        <h3 class="text-2xl font-bold text-red-600 mb-2">Terjadi Kesalahan</h3>
        <p class="text-gray-600 mb-4">{{ error }}</p>
        <button
          @click="fetchTiket"
          class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg transition-colors shadow-sm"
        >
          Coba Lagi
        </button>
      </div>

      <!-- Empty State -->
      <div v-else-if="tiketList.length === 0" class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
        </svg>
        <h3 class="text-2xl font-bold text-gray-800 mb-2">Tidak Ada Data</h3>
        <p class="text-gray-600">Belum ada tiket yang sesuai dengan filter Anda.</p>
      </div>

      <!-- Tiket Table -->
      <div v-else class="bg-white rounded-xl shadow-sm overflow-hidden mb-6 border border-gray-100">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-red-600 text-white">
              <tr>
                <th class="px-6 py-4 text-left text-sm font-semibold">Kode Tiket</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Penumpang</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Rute</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Jadwal</th>
                <th class="px-6 py-4 text-center text-sm font-semibold">Kursi</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Status</th>
                <th class="px-6 py-4 text-center text-sm font-semibold">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <tr 
                v-for="tiket in tiketList"
                :key="tiket.id"
                class="hover:bg-red-50 transition-colors"
              >
                <td class="px-6 py-4">
                  <div class="font-bold text-red-600">{{ tiket.kode_tiket }}</div>
                  <div class="text-xs text-gray-500">ID: #{{ tiket.id }}</div>
                </td>
                <td class="px-6 py-4">
                  <div class="font-semibold text-gray-800">{{ tiket.nama_penumpang }}</div>
                  <div class="text-sm text-gray-500">Pesanan #{{ tiket.pesanan_id }}</div>
                </td>
                <td class="px-6 py-4">
                  <div class="flex items-center gap-2 mb-1">
                    <span class="font-semibold">{{ tiket.rute.kota_asal }}</span>
                    <span class="text-blue-600">→</span>
                    <span class="font-semibold">{{ tiket.rute.kota_tujuan }}</span>
                  </div>
                  <div class="text-sm text-gray-500">{{ tiket.bus.nama }} - {{ tiket.bus.kelas }}</div>
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm">
                    <div class="font-medium">📅 {{ tiket.jadwal.tanggal_formatted }}</div>
                    <div class="text-gray-500">🕐 {{ tiket.jadwal.jam_formatted }} WIB</div>
                  </div>
                </td>
                <td class="px-6 py-4 text-center">
                  <span class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                    {{ tiket.nomor_kursi || '-' }}
                  </span>
                </td>
                <td class="px-6 py-4">
                  <span 
                    :class="[
                      'inline-block px-3 py-1 rounded-full text-xs font-bold',
                      tiket.status === 'aktif' ? 'bg-green-100 text-green-800' :
                      tiket.status === 'digunakan' ? 'bg-blue-100 text-blue-800' :
                      'bg-red-100 text-red-800'
                    ]"
                  >
                    {{ 
                      tiket.status === 'aktif' ? '✅ Aktif' :
                      tiket.status === 'digunakan' ? '🎟️ Terpakai' :
                      '❌ Dibatalkan'
                    }}
                  </span>
                </td>
                <td class="px-6 py-4">
                  <div class="flex gap-2 justify-center">
                    <select
                      v-model="tiket.newStatus"
                      @change="changeStatus(tiket)"
                      :class="[
                        'px-3 py-2 border rounded-lg text-sm font-medium focus:outline-none transition-all',
                        tiket.status === 'digunakan' || tiket.status === 'batal'
                          ? 'border-gray-200 bg-gray-50 text-gray-400 cursor-not-allowed'
                          : 'border-gray-300 bg-white hover:border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-500 cursor-pointer'
                      ]"
                      :disabled="tiket.status === 'digunakan' || tiket.status === 'batal'"
                    >
                      <option value="">
                        {{ tiket.status === 'digunakan' || tiket.status === 'batal' ? '🔒 Terkunci' : '🔄 Ubah Status' }}
                      </option>
                      <option value="aktif" v-if="tiket.status !== 'aktif'">✅ Aktif</option>
                      <option value="digunakan" v-if="tiket.status === 'aktif'">🎟️ Terpakai</option>
                      <option value="batal" v-if="tiket.status === 'aktif'">❌ Batalkan</option>
                    </select>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Footer Info -->
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
          <div class="text-sm text-gray-600">
            Menampilkan {{ tiketList.length }} dari {{ totalItems }} data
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

    <!-- Confirmation Modal -->
    <Teleport to="body">
      <div v-if="showConfirmModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4" @click="cancelAction">
        <div class="bg-white rounded-xl p-6 max-w-md w-full shadow-2xl" @click.stop>
          <div class="text-center">
            <div class="w-12 h-12 rounded-full mx-auto mb-4 flex items-center justify-center bg-red-100">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">{{ confirmModal.title }}</h3>
            <p class="text-gray-600 mb-6">{{ confirmModal.message }}</p>
            <div class="flex gap-3 justify-center">
              <button
                @click="cancelAction"
                :disabled="actionLoading"
                class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium disabled:opacity-50"
              >
                Batal
              </button>
              <button
                @click="confirmAction"
                :disabled="actionLoading"
                class="px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors font-medium shadow-md disabled:opacity-50 disabled:cursor-not-allowed"
              >
                {{ actionLoading ? 'Memproses...' : 'Ya, Lanjutkan' }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </Teleport>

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

const tiketList = ref([])
const loading = ref(false)
const actionLoading = ref(false)
const error = ref(null)
const filterStatus = ref('')
const search = ref('')
const stats = ref({})
const currentPage = ref(1)
const totalPages = ref(1)
const totalItems = ref(0)
const itemsPerPage = 20

// Toast notification
const showToast = ref(false)
const toastMessage = ref('')
const toastType = ref('success')

// Confirmation modal
const showConfirmModal = ref(false)
const confirmModal = ref({})

// Show toast helper
const displayToast = (message, type = 'success') => {
  toastMessage.value = message
  toastType.value = type
  showToast.value = true
  setTimeout(() => {
    showToast.value = false
  }, 3000)
}

// Debounce search
let searchTimeout = null
const handleSearchChange = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    currentPage.value = 1
    fetchTiket()
  }, 500)
}

// Fetch tiket list
const fetchTiket = async () => {
  loading.value = true
  error.value = null

  try {
    const params = new URLSearchParams({
      limit: itemsPerPage.toString(),
      offset: ((currentPage.value - 1) * itemsPerPage).toString()
    })

    if (filterStatus.value) params.append('status', filterStatus.value)
    if (search.value) params.append('search', search.value)

    const url = `${API_URL}/tiket/list.php?${params}`
    console.log('🔍 Fetching tiket from:', url)

    const response = await fetch(url, {
      method: 'GET',
      credentials: 'include',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      }
    })

    console.log('📡 Response status:', response.status)

    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`)
    }

    const result = await response.json()
    console.log('📦 Response data:', result)

    if (result.success) {
      tiketList.value = result.data.map(tiket => ({
        ...tiket,
        newStatus: ''
      }))
      
      if (result.statistics) {
        stats.value = result.statistics
      }
      
      if (result.meta) {
        totalItems.value = result.meta.total
        totalPages.value = Math.ceil(result.meta.total / itemsPerPage)
      }
      
      console.log('✅ Admin - Tiket loaded:', result.data.length, 'items')
    } else {
      throw new Error(result.message || 'Gagal memuat data tiket')
    }
  } catch (err) {
    console.error('❌ Error fetching tiket:', err)
    error.value = err.message
    displayToast('Terjadi kesalahan saat memuat data: ' + err.message, 'error')
  } finally {
    loading.value = false
  }
}

// Watch filter changes
watch(filterStatus, () => {
  currentPage.value = 1
  fetchTiket()
})

// Pagination
const changePage = (page) => {
  if (page < 1 || page > totalPages.value) return
  currentPage.value = page
  fetchTiket()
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
  fetchTiket()
}

// Change status
const changeStatus = (tiket) => {
  if (!tiket.newStatus) return
  
  const statusLabels = {
    aktif: 'Aktif',
    digunakan: 'Terpakai',
    batal: 'Dibatalkan'
  }
  
  confirmModal.value = {
    title: '🔄 Ubah Status Tiket',
    message: `Apakah Anda yakin ingin mengubah status tiket ${tiket.kode_tiket} menjadi "${statusLabels[tiket.newStatus]}"?`,
    tiketId: tiket.id,
    tiketKode: tiket.kode_tiket,
    newStatus: tiket.newStatus
  }
  showConfirmModal.value = true
}

// Confirm action
const confirmAction = async () => {
  const { tiketId, newStatus } = confirmModal.value
  
  actionLoading.value = true
  
  try {
    const url = `${API_URL}/tiket/update-status.php`
    console.log('🔄 Updating tiket status:', { tiketId, newStatus })

    const response = await fetch(url, {
      method: 'POST',
      credentials: 'include',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        tiket_id: tiketId,
        status: newStatus
      })
    })
    
    console.log('📡 Update response status:', response.status)

    const result = await response.json()
    console.log('📦 Update result:', result)
    
    if (!response.ok || !result.success) {
      console.error('❌ Server error details:', result)
      throw new Error(result.message || `HTTP error! status: ${response.status}`)
    }
    
    if (result.success) {
      displayToast(`✅ Status tiket berhasil diubah`, 'success')
      showConfirmModal.value = false
      confirmModal.value = {}
      
      resetAllDropdowns()
      
      await fetchTiket()
    } else {
      throw new Error(result.message || 'Gagal update status')
    }
  } catch (err) {
    console.error('❌ Error updating status:', err)
    displayToast('❌ ' + err.message, 'error')
    
    resetAllDropdowns()
  } finally {
    actionLoading.value = false
  }
}

// Reset all dropdowns
const resetAllDropdowns = () => {
  tiketList.value = tiketList.value.map(tiket => ({
    ...tiket,
    newStatus: ''
  }))
}

// Cancel action
const cancelAction = () => {
  showConfirmModal.value = false
  confirmModal.value = {}
  
  resetAllDropdowns()
}

// Initial load
onMounted(() => {
  fetchTiket()
})
</script>
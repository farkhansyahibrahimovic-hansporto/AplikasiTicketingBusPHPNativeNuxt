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
        <h1 class="text-3xl font-bold text-gray-800">🎫 Manajemen Pesanan</h1>
        <p class="text-gray-500 mt-1">Dashboard Admin - Kelola semua pesanan tiket bus</p>
      </div>

      <!-- Statistics Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-600 text-sm mb-1">Total Pesanan</p>
              <p class="text-3xl font-bold text-gray-800">{{ stats.total_pesanan || 0 }}</p>
            </div>
            <div class="text-4xl">📋</div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-600 text-sm mb-1">Pending</p>
              <p class="text-3xl font-bold text-yellow-600">{{ stats.pending || 0 }}</p>
            </div>
            <div class="text-4xl">⏳</div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-600 text-sm mb-1">Disetujui</p>
              <p class="text-3xl font-bold text-green-600">{{ stats.approved || 0 }}</p>
            </div>
            <div class="text-4xl">✅</div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-600 text-sm mb-1">Total Revenue</p>
              <p class="text-xl font-bold text-purple-600">{{ stats.total_revenue_formatted || 'Rp 0' }}</p>
            </div>
            <div class="text-4xl">💰</div>
          </div>
        </div>
      </div>

      <!-- Filters -->
      <div class="bg-white rounded-xl shadow-sm p-6 mb-6 border border-gray-100">
        <div class="grid md:grid-cols-3 gap-4">
          <!-- Search -->
          <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              🔍 Cari Pesanan
            </label>
            <div class="relative">
              <input
                v-model="search"
                @input="handleSearchChange"
                type="text"
                placeholder="Cari nama, email, bus, rute..."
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
              <option value="pending">⏳ Pending</option>
              <option value="approved">✅ Disetujui</option>
              <option value="rejected">❌ Ditolak</option>
            </select>
          </div>
        </div>

        <!-- Quick Stats -->
        <div class="mt-4 flex items-center justify-between text-sm text-gray-600">
          <span>Menampilkan {{ pesananList.length }} dari {{ totalItems }} pesanan</span>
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
      <div v-else-if="pesananList.length === 0" class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
        </svg>
        <h3 class="text-2xl font-bold text-gray-800 mb-2">Tidak Ada Data</h3>
        <p class="text-gray-600">Belum ada pesanan yang sesuai dengan filter Anda.</p>
      </div>

      <!-- Pesanan Table -->
      <div v-else class="bg-white rounded-xl shadow-sm overflow-hidden mb-6 border border-gray-100">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-red-600 text-white">
              <tr>
                <th class="px-6 py-4 text-center text-sm font-semibold">No</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Pemesan</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Rute</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Jadwal</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Tiket</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Total</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Status</th>
                <th class="px-6 py-4 text-center text-sm font-semibold">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <tr 
                v-for="(pesanan, index) in pesananList"
                :key="pesanan.id"
                class="hover:bg-red-50 transition-colors"
              >
                <td class="px-6 py-4 text-center">
                  <span class="font-bold text-gray-700">{{ (currentPage - 1) * itemsPerPage + index + 1 }}</span>
                </td>
                <td class="px-6 py-4">
                  <div>
                    <div class="font-bold text-gray-900">{{ pesanan.pemesan.nama }}</div>
                    <div class="text-sm text-gray-500">{{ pesanan.pemesan.email }}</div>
                    <div class="text-xs text-gray-400 mt-1">ID: #{{ pesanan.id }} • {{ pesanan.created_at_formatted }}</div>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <div class="flex items-center gap-2 mb-1">
                    <span class="font-semibold">{{ pesanan.rute.kota_asal }}</span>
                    <span class="text-blue-600">→</span>
                    <span class="font-semibold">{{ pesanan.rute.kota_tujuan }}</span>
                  </div>
                  <div class="text-sm text-gray-500">{{ pesanan.bus.nama }}</div>
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm">
                    <div class="font-medium">📅 {{ pesanan.jadwal.tanggal_formatted }}</div>
                    <div class="text-gray-500">🕐 {{ pesanan.jadwal.jam_formatted }} WIB</div>
                  </div>
                </td>
                <td class="px-6 py-4 text-center">
                  <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-700">
                    {{ pesanan.jumlah_tiket }}
                  </span>
                </td>
                <td class="px-6 py-4">
                  <span class="font-bold text-blue-600">{{ pesanan.total_harga_formatted }}</span>
                </td>
                <td class="px-6 py-4">
                  <span 
                    :class="[
                      'inline-block px-3 py-1 rounded-full text-xs font-bold',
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
                  </span>
                  <div v-if="pesanan.status_pembayaran" class="text-xs text-gray-500 mt-1">
                    💳 {{ pesanan.status_pembayaran }}
                  </div>
                </td>
                <td class="px-6 py-4">
                  <div class="flex gap-2 justify-center">
                    <NuxtLink
                      :to="`/admin/pesanan/${pesanan.id}`"
                      class="p-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition-colors"
                      title="Detail"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                      </svg>
                    </NuxtLink>
                    
                    <!-- Quick Actions -->
                    <button
                      v-if="pesanan.status === 'pending'"
                      @click="quickApprove(pesanan.id)"
                      class="p-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors"
                      title="Quick Approve"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                      </svg>
                    </button>
                    <button
                      v-if="pesanan.status === 'pending'"
                      @click="quickReject(pesanan.id)"
                      class="p-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors"
                      title="Quick Reject"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Footer Info -->
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
          <div class="text-sm text-gray-600">
            Menampilkan {{ pesananList.length }} dari {{ totalItems }} data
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

    <!-- Quick Action Modal -->
    <Teleport to="body">
      <div v-if="showConfirmModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4" @click="cancelAction">
        <div class="bg-white rounded-xl p-6 max-w-md w-full shadow-2xl" @click.stop>
          <div class="text-center">
            <div class="w-12 h-12 rounded-full mx-auto mb-4 flex items-center justify-center" :class="confirmModal.action === 'approve' ? 'bg-green-100' : 'bg-red-100'">
              <svg class="w-6 h-6" :class="confirmModal.action === 'approve' ? 'text-green-600' : 'text-red-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path v-if="confirmModal.action === 'approve'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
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
                :class="[
                  'px-5 py-2.5 text-white rounded-lg transition-colors font-medium shadow-md disabled:opacity-50 disabled:cursor-not-allowed',
                  confirmModal.action === 'approve' ? 'bg-green-600 hover:bg-green-700' : 'bg-red-600 hover:bg-red-700'
                ]"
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

const pesananList = ref([])
const loading = ref(false)
const actionLoading = ref(false)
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
    fetchPesanan()
  }, 500)
}

// Fetch pesanan list
const fetchPesanan = async () => {
  loading.value = true

  try {
    const params = new URLSearchParams({
      limit: itemsPerPage.toString(),
      offset: ((currentPage.value - 1) * itemsPerPage).toString()
    })

    if (filterStatus.value) params.append('status', filterStatus.value)
    if (search.value) params.append('search', search.value)

    const response = await fetch(`${API_URL}/pesanan/list.php?${params}`, {
      credentials: 'include'
    })

    const result = await response.json()

    if (result.success) {
      pesananList.value = result.data
      
      if (result.statistics) {
        stats.value = result.statistics
      }
      
      if (result.meta) {
        totalItems.value = result.meta.total
        totalPages.value = Math.ceil(result.meta.total / itemsPerPage)
      }
      
      console.log('✅ Admin - Pesanan loaded:', result.data.length, 'items')
    } else {
      console.error('❌ Error:', result.message)
      displayToast('Error: ' + result.message, 'error')
    }
  } catch (error) {
    console.error('❌ Error fetching pesanan:', error)
    displayToast('Terjadi kesalahan saat memuat data', 'error')
  } finally {
    loading.value = false
  }
}

// Watch filter changes
watch(filterStatus, () => {
  currentPage.value = 1
  fetchPesanan()
})

// Pagination
const changePage = (page) => {
  if (page < 1 || page > totalPages.value) return
  currentPage.value = page
  fetchPesanan()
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
  fetchPesanan()
}

// Quick approve
const quickApprove = (pesananId) => {
  confirmModal.value = {
    title: '✅ Setujui Pesanan',
    message: `Apakah Anda yakin ingin menyetujui pesanan #${pesananId}?`,
    action: 'approve',
    pesananId
  }
  showConfirmModal.value = true
}

// Quick reject
const quickReject = (pesananId) => {
  confirmModal.value = {
    title: '❌ Tolak Pesanan',
    message: `Apakah Anda yakin ingin menolak pesanan #${pesananId}?`,
    action: 'reject',
    pesananId
  }
  showConfirmModal.value = true
}

// Confirm action
const confirmAction = async () => {
  const { action, pesananId } = confirmModal.value
  const newStatus = action === 'approve' ? 'approved' : 'rejected'
  
  actionLoading.value = true
  
  try {
    const response = await fetch(`${API_URL}/pesanan/update-status.php`, {
      method: 'POST',
      credentials: 'include',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        pesanan_id: pesananId,
        status: newStatus
      })
    })
    
    const result = await response.json()
    
    if (result.success) {
      displayToast(`✅ Pesanan #${pesananId} berhasil ${action === 'approve' ? 'disetujui' : 'ditolak'}`, 'success')
      showConfirmModal.value = false
      fetchPesanan() // Refresh data
    } else {
      displayToast('❌ Error: ' + result.message, 'error')
    }
  } catch (error) {
    console.error('Error updating status:', error)
    displayToast('❌ Terjadi kesalahan saat update status', 'error')
  } finally {
    actionLoading.value = false
  }
}

// Cancel action
const cancelAction = () => {
  showConfirmModal.value = false
  confirmModal.value = {}
}

// Initial load
onMounted(() => {
  fetchPesanan()
})
</script>
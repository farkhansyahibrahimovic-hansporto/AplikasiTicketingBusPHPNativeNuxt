<template>
  <div class="min-h-screen relative bg-red-50 p-4 md:p-6 overflow-hidden">
    <!-- Abstract Background Elements -->
    <div class="absolute inset-0">
      <div class="w-full h-full bg-gradient-to-tr from-red-100 via-red-200 to-red-300 opacity-50"></div>
      <div class="absolute -top-20 -left-20 w-96 h-96 bg-red-400 rounded-full opacity-30 mix-blend-multiply"></div>
      <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-red-500 rounded-full opacity-30 mix-blend-multiply"></div>
      <div class="absolute top-1/3 right-1/4 w-80 h-80 bg-red-300 rounded-full opacity-20 mix-blend-multiply"></div>
    </div>

    <div class="max-w-7xl mx-auto space-y-6 relative z-10">
      <!-- Header -->
      <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
          <div>
            <h1 class="text-3xl font-bold text-gray-800">Master Rute</h1>
            <p class="text-gray-500 mt-1">Kelola rute perjalanan bus</p>
          </div>
          <div class="flex flex-wrap gap-2">
            <NuxtLink 
              to="/admin/rute/import" 
              class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-md"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
              </svg>
              <span class="font-medium">Import</span>
            </NuxtLink>
            <button 
              @click="handleExportExcel" 
              :disabled="exporting || rute.length === 0" 
              class="inline-flex items-center gap-2 px-4 py-2.5 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors shadow-md disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              <span class="font-medium">{{ exporting ? 'Exporting...' : 'Excel' }}</span>
            </button>
            <button 
              @click="handleExportPDF" 
              :disabled="exporting || rute.length === 0" 
              class="inline-flex items-center gap-2 px-4 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors shadow-md disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
              </svg>
              <span class="font-medium">{{ exporting ? 'Exporting...' : 'PDF' }}</span>
            </button>
            <NuxtLink 
              to="/admin/rute/create" 
              class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors shadow-md"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
              </svg>
              <span class="font-medium">Tambah Rute</span>
            </NuxtLink>
          </div>
        </div>
      </div>

      <!-- Statistics Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center text-2xl">
              🚏
            </div>
            <div>
              <p class="text-2xl font-bold text-gray-800">{{ statistics.total_rute }}</p>
              <p class="text-sm text-gray-500">Total Rute</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center text-2xl">
              📍
            </div>
            <div>
              <p class="text-2xl font-bold text-gray-800">{{ statistics.total_kota_asal }}</p>
              <p class="text-sm text-gray-500">Kota Asal</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center text-2xl">
              🎯
            </div>
            <div>
              <p class="text-2xl font-bold text-gray-800">{{ statistics.total_kota_tujuan }}</p>
              <p class="text-sm text-gray-500">Kota Tujuan</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center text-2xl">
              📏
            </div>
            <div>
              <p class="text-2xl font-bold text-gray-800">{{ statistics.rata_jarak }}</p>
              <p class="text-sm text-gray-500">Rata-rata (km)</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Search & Filter Bar -->
      <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="space-y-4">
          <!-- Search Bar -->
          <div class="flex gap-3">
            <div class="flex-1 relative">
              <input 
                v-model="searchQuery"
                type="text"
                placeholder="Cari kota asal atau tujuan..."
                class="w-full px-4 py-2.5 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                @keyup.enter="applySearch"
              />
              <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </div>
            <button 
              @click="applySearch" 
              class="px-4 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md"
            >
              🔎︎
            </button>
            <button 
              @click="refreshData" 
              class="px-4 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors shadow-md"
              title="Refresh Data"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
              </svg>
            </button>
            <button 
              @click="showFilters = !showFilters" 
              class="px-4 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors shadow-md"
              :class="{'ring-2 ring-red-300': showFilters}"
              title="Filter"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L15 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 019 21v-7.586L3.293 6.707A1 1 0 013 6V4z" />
              </svg>
            </button>
          </div>

          <!-- Filter Panel -->
          <div v-if="showFilters" class="pt-4 border-t border-gray-200 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
              <!-- Jarak Minimum -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jarak Minimum (km)</label>
                <input 
                  v-model.number="tempFilters.jarak_min" 
                  type="number" 
                  min="0"
                  placeholder="0"
                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                />
              </div>

              <!-- Jarak Maximum -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jarak Maksimum (km)</label>
                <input 
                  v-model.number="tempFilters.jarak_max" 
                  type="number" 
                  min="0"
                  placeholder="1000"
                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                />
              </div>

              <!-- Harga Minimum -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Harga Minimum (Rp)</label>
                <input 
                  v-model.number="tempFilters.harga_min" 
                  type="number" 
                  min="0"
                  step="1000"
                  placeholder="0"
                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                />
              </div>

              <!-- Harga Maximum -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Harga Maksimum (Rp)</label>
                <input 
                  v-model.number="tempFilters.harga_max" 
                  type="number" 
                  min="0"
                  step="1000"
                  placeholder="1000000"
                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                />
              </div>
            </div>

            <!-- Filter Statistics Info -->
            <div v-if="statistics && hasActiveFilters" class="bg-red-50 rounded-lg p-4">
              <p class="text-sm font-medium text-gray-700 mb-2">📊 Statistik Hasil Filter:</p>
              <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
                <div>
                  <span class="text-gray-600">Total Rute:</span>
                  <span class="font-semibold text-gray-900 ml-2">{{ statistics.total_rute }}</span>
                </div>
                <div>
                  <span class="text-gray-600">Jarak Min:</span>
                  <span class="font-semibold text-gray-900 ml-2">{{ statistics.jarak_min }} km</span>
                </div>
                <div>
                  <span class="text-gray-600">Jarak Max:</span>
                  <span class="font-semibold text-gray-900 ml-2">{{ statistics.jarak_max }} km</span>
                </div>
                <div>
                  <span class="text-gray-600">Rata-rata:</span>
                  <span class="font-semibold text-gray-900 ml-2">{{ statistics.rata_jarak }} km</span>
                </div>
              </div>
            </div>

            <!-- Filter Actions -->
            <div class="flex gap-3 justify-end pt-2">
              <button 
                @click="resetFilters" 
                class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium"
              >
                Reset
              </button>
              <button 
                @click="applyFilters" 
                class="px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md"
              >
                Terapkan Filter
              </button>
            </div>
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
        <button 
          @click="refreshData" 
          class="px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md"
        >
          Coba Lagi
        </button>
      </div>

      <!-- Table -->
      <div v-else-if="rute.length > 0" class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-red-600 text-white">
              <tr>
                <th class="px-6 py-4 text-center text-sm font-semibold">ID</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Kota Asal</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Kota Tujuan</th>
                <th class="px-6 py-4 text-center text-sm font-semibold">Jarak</th>
                <th class="px-6 py-4 text-center text-sm font-semibold">Estimasi</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Harga Dasar</th>
                <th class="px-6 py-4 text-center text-sm font-semibold">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <tr v-for="item in rute" :key="item.id" class="hover:bg-red-50 transition-colors">
                <td class="px-6 py-4 text-sm text-center font-medium text-gray-700">{{ item.id }}</td>
                <td class="px-6 py-4">
                  <div class="flex items-center gap-2">
                    <span class="text-2xl">📍</span>
                    <span class="font-bold text-gray-900">{{ item.kota_asal }}</span>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <div class="flex items-center gap-2">
                    <span class="text-2xl">🎯</span>
                    <span class="font-bold text-gray-900">{{ item.kota_tujuan }}</span>
                  </div>
                </td>
                <td class="px-6 py-4 text-center">
                  <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-700">
                    {{ item.jarak_km }} km
                  </span>
                </td>
                <td class="px-6 py-4 text-center text-sm text-gray-600">
                  {{ item.estimasi_waktu }}
                </td>
                <td class="px-6 py-4">
                  <span class="font-bold text-red-600">{{ item.harga_formatted }}</span>
                </td>
                <td class="px-6 py-4">
                  <div class="flex gap-2 justify-center">
                    <NuxtLink 
                      :to="`/admin/rute/edit/${item.id}`" 
                      class="p-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600 transition-colors"
                      title="Edit"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                      </svg>
                    </NuxtLink>
                    
                    <button 
                      @click="confirmDelete(item)" 
                      class="p-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors"
                      title="Hapus"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
          <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="text-sm text-gray-600">
              Menampilkan <strong>{{ meta.count }}</strong> dari <strong>{{ meta.total }}</strong> data
            </div>
            <div class="flex items-center gap-2">
              <button 
                @click="previousPage" 
                :disabled="currentPage === 1"
                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
              >
                ← Sebelumnya
              </button>
              <span class="text-sm text-gray-600">
                Halaman <strong>{{ currentPage }}</strong> dari <strong>{{ totalPages }}</strong>
              </span>
              <button 
                @click="nextPage" 
                :disabled="currentPage >= totalPages"
                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
              >
                Selanjutnya →
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
        </svg>
        <p class="text-gray-600 mb-4">Belum ada data rute</p>
        <NuxtLink 
          to="/admin/rute/create" 
          class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          <span>Tambah Rute</span>
        </NuxtLink>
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
              <p class="text-gray-600 mb-4">Apakah Anda yakin ingin menghapus rute ini?</p>
              
              <div class="bg-gray-50 rounded-lg p-4 mb-4">
                <div class="flex items-center justify-center gap-3 text-lg">
                  <span class="font-bold text-gray-800">{{ selectedRute?.kota_asal }}</span>
                  <span class="text-red-600">→</span>
                  <span class="font-bold text-gray-800">{{ selectedRute?.kota_tujuan }}</span>
                </div>
                <div class="mt-2 text-sm text-gray-600">
                  <span class="font-medium">{{ selectedRute?.jarak_km }} km</span> • 
                  <span class="font-medium">{{ selectedRute?.harga_formatted }}</span>
                </div>
              </div>
              
              <p class="text-sm text-red-600 font-medium mb-6">Tindakan ini tidak dapat dibatalkan!</p>
              
              <div class="flex gap-3 justify-center">
                <button 
                  @click="closeDeleteModal" 
                  class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium"
                >
                  Batal
                </button>
                <button 
                  @click="deleteRute" 
                  :disabled="deleting"
                  class="px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md disabled:opacity-50 disabled:cursor-not-allowed"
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
import { ref, computed, reactive, onMounted } from 'vue'

definePageMeta({
  layout: 'admin',
  middleware: 'admin'
})

const api = useApi()
const config = useRuntimeConfig()

// State
const rute = ref([])
const statistics = ref({
  total_rute: 0,
  total_kota_asal: 0,
  total_kota_tujuan: 0,
  rata_jarak: 0,
  jarak_min: 0,
  jarak_max: 0
})
const loading = ref(false)
const error = ref(null)
const searchQuery = ref('')
const showFilters = ref(false)
const sortField = ref('id')
const sortOrder = ref('DESC')
const currentPage = ref(1)
const perPage = ref(10)
const meta = ref({
  total: 0,
  count: 0,
  limit: 10,
  offset: 0
})
const exporting = ref(false)

// Filters
const appliedFilters = reactive({
  search: '',
  jarak_min: '',
  jarak_max: '',
  harga_min: '',
  harga_max: ''
})

const tempFilters = reactive({
  jarak_min: '',
  jarak_max: '',
  harga_min: '',
  harga_max: ''
})

// Delete modal
const showDeleteModal = ref(false)
const selectedRute = ref(null)
const deleting = ref(false)

// Computed
const totalPages = computed(() => {
  return Math.ceil(meta.value.total / perPage.value) || 1
})

const hasActiveFilters = computed(() => {
  return appliedFilters.search !== '' ||
         appliedFilters.jarak_min !== '' ||
         appliedFilters.jarak_max !== '' ||
         appliedFilters.harga_min !== '' ||
         appliedFilters.harga_max !== ''
})

// Methods
const loadRute = async () => {
  loading.value = true
  error.value = null
  
  try {
    const offset = (currentPage.value - 1) * perPage.value
    const params = new URLSearchParams({
      sort_by: sortField.value,
      sort_order: sortOrder.value,
      limit: perPage.value.toString(),
      offset: offset.toString()
    })
    
    // Add filters
    if (appliedFilters.search) params.append('search', appliedFilters.search)
    if (appliedFilters.jarak_min) params.append('jarak_min', appliedFilters.jarak_min.toString())
    if (appliedFilters.jarak_max) params.append('jarak_max', appliedFilters.jarak_max.toString())
    if (appliedFilters.harga_min) params.append('harga_min', appliedFilters.harga_min.toString())
    if (appliedFilters.harga_max) params.append('harga_max', appliedFilters.harga_max.toString())
    
    const response = await api.get(`/rute/list.php?${params}`)
    
    if (response.success) {
      rute.value = response.data || []
      meta.value = response.meta || { total: 0, count: 0, limit: 10, offset: 0 }
      statistics.value = response.statistics || {
        total_rute: 0,
        total_kota_asal: 0,
        total_kota_tujuan: 0,
        rata_jarak: 0,
        jarak_min: 0,
        jarak_max: 0
      }
    } else {
      error.value = response.message || 'Gagal memuat data'
    }
  } catch (err) {
    console.error('Error loading rute:', err)
    error.value = err.message || 'Terjadi kesalahan saat memuat data'
  } finally {
    loading.value = false
  }
}

const applySearch = () => {
  appliedFilters.search = searchQuery.value
  currentPage.value = 1
  loadRute()
}

const applyFilters = () => {
  appliedFilters.jarak_min = tempFilters.jarak_min
  appliedFilters.jarak_max = tempFilters.jarak_max
  appliedFilters.harga_min = tempFilters.harga_min
  appliedFilters.harga_max = tempFilters.harga_max
  currentPage.value = 1
  loadRute()
}

const resetFilters = () => {
  searchQuery.value = ''
  Object.keys(appliedFilters).forEach(k => appliedFilters[k] = '')
  Object.keys(tempFilters).forEach(k => tempFilters[k] = '')
  currentPage.value = 1
  loadRute()
}

const refreshData = () => {
  resetFilters()
}

const previousPage = () => {
  if (currentPage.value > 1) {
    currentPage.value--
    loadRute()
  }
}

const nextPage = () => {
  if (currentPage.value < totalPages.value) {
    currentPage.value++
    loadRute()
  }
}

const confirmDelete = (item) => {
  selectedRute.value = item
  showDeleteModal.value = true
}

const closeDeleteModal = () => {
  showDeleteModal.value = false
  selectedRute.value = null
}

const deleteRute = async () => {
  if (!selectedRute.value) return
  
  deleting.value = true
  
  try {
    const response = await api.delete(`/rute/delete.php?id=${selectedRute.value.id}`)
    
    if (response.success) {
      alert('✅ Rute berhasil dihapus!')
      closeDeleteModal()
      loadRute()
    } else {
      alert('❌ ' + (response.message || 'Gagal menghapus rute'))
    }
  } catch (err) {
    console.error('Error deleting rute:', err)
    alert('❌ ' + (err.message || 'Terjadi kesalahan saat menghapus rute'))
  } finally {
    deleting.value = false
  }
}

const handleExportExcel = async () => {
  exporting.value = true
  try {
    const baseURL = config.public.apiBase
    const params = new URLSearchParams()
    if (appliedFilters.search) params.append('search', appliedFilters.search)
    if (appliedFilters.jarak_min) params.append('jarak_min', appliedFilters.jarak_min)
    if (appliedFilters.jarak_max) params.append('jarak_max', appliedFilters.jarak_max)
    if (appliedFilters.harga_min) params.append('harga_min', appliedFilters.harga_min)
    if (appliedFilters.harga_max) params.append('harga_max', appliedFilters.harga_max)
    const url = `${baseURL}/rute/export-excel.php?${params}`
    window.open(url, '_blank')
  } catch (err) {
    alert('❌ Gagal export Excel: ' + err.message)
  } finally {
    exporting.value = false
  }
}

const handleExportPDF = async () => {
  exporting.value = true
  try {
    const baseURL = config.public.apiBase
    const params = new URLSearchParams()
    if (appliedFilters.search) params.append('search', appliedFilters.search)
    if (appliedFilters.jarak_min) params.append('jarak_min', appliedFilters.jarak_min)
    if (appliedFilters.jarak_max) params.append('jarak_max', appliedFilters.jarak_max)
    if (appliedFilters.harga_min) params.append('harga_min', appliedFilters.harga_min)
    if (appliedFilters.harga_max) params.append('harga_max', appliedFilters.harga_max)
    const url = `${baseURL}/rute/export-pdf.php?${params}`
    window.open(url, '_blank')
  } catch (err) {
    alert('❌ Gagal export PDF: ' + err.message)
  } finally {
    exporting.value = false
  }
}

// Lifecycle
onMounted(() => {
  loadRute()
})
</script>
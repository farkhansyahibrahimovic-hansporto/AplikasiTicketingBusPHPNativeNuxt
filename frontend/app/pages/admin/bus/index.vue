<template>
  <div class="min-h-screen relative bg-red-50 p-4 md:p-6 overflow-hidden">
    <div class="absolute inset-0">
      <div class="w-full h-full bg-gradient-to-tr from-red-100 via-red-200 to-red-300 opacity-50"></div>
      <div class="absolute -top-20 -left-20 w-96 h-96 bg-red-400 rounded-full opacity-30 mix-blend-multiply"></div>
      <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-red-500 rounded-full opacity-30 mix-blend-multiply"></div>
    </div>

    <div class="max-w-7xl mx-auto space-y-6 relative z-10">
      <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
          <div>
            <h1 class="text-3xl font-bold text-gray-800">Master Bus</h1>
            <p class="text-gray-500 mt-1">Kelola data bus dengan mudah</p>
          </div>
          <div class="flex flex-wrap gap-2">
            <NuxtLink to="/admin/bus/import" class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-md">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" /></svg>
              <span class="font-medium">Import</span>
            </NuxtLink>
            <button @click="handleExportExcel" :disabled="exporting || busList.length === 0" class="inline-flex items-center gap-2 px-4 py-2.5 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors shadow-md disabled:opacity-50">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
              <span class="font-medium">{{ exporting ? 'Exporting...' : 'Excel' }}</span>
            </button>
            <button @click="handleExportPDF" :disabled="exporting || busList.length === 0" class="inline-flex items-center gap-2 px-4 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors shadow-md disabled:opacity-50">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
              <span class="font-medium">{{ exporting ? 'Exporting...' : 'PDF' }}</span>
            </button>
            <NuxtLink to="/admin/bus/create" class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors shadow-md">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
              <span class="font-medium">Tambah Data</span>
            </NuxtLink>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="space-y-4">
          <div class="flex gap-3">
            <div class="flex-1 relative">
              <input v-model="searchQuery" type="text" placeholder="Cari nama bus atau nomor polisi..." class="w-full px-4 py-2.5 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" @keyup.enter="applySearch"/>
              <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </div>
            <button @click="applySearch" class="px-4 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md">🔎︎</button>
            <button @click="refreshData" class="px-4 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors shadow-md" title="Refresh"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg></button>
            <button @click="showFilters = !showFilters" class="px-4 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors shadow-md" :class="{'ring-2 ring-red-300': showFilters}"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L15 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 019 21v-7.586L3.293 6.707A1 1 0 013 6V4z" /></svg></button>
          </div>

          <div v-if="showFilters" class="pt-4 border-t border-gray-200 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kapasitas Minimum</label>
                <input v-model.number="tempFilters.kapasitas_min" type="number" min="0" placeholder="20" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"/>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kapasitas Maximum</label>
                <input v-model.number="tempFilters.kapasitas_max" type="number" min="0" placeholder="60" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"/>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kelas Bus</label>
                <select v-model="tempFilters.kelas_id" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                  <option value="">Semua Kelas</option>
                  <option v-for="kelas in kelasList" :key="kelas.id" :value="kelas.id">{{ kelas.nama_kelas }}</option>
                </select>
              </div>
            </div>

            <div v-if="statistics" class="bg-red-50 rounded-lg p-4">
              <p class="text-sm font-medium text-gray-700 mb-2">📊 Statistik Bus:</p>
              <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
                <div><span class="text-gray-600">Total Bus:</span><span class="font-semibold text-gray-900 ml-2">{{ statistics.total_bus }}</span></div>
                <div><span class="text-gray-600">Kapasitas Min:</span><span class="font-semibold text-gray-900 ml-2">{{ statistics.kapasitas_min }} kursi</span></div>
                <div><span class="text-gray-600">Kapasitas Max:</span><span class="font-semibold text-gray-900 ml-2">{{ statistics.kapasitas_max }} kursi</span></div>
                <div><span class="text-gray-600">Rata-rata:</span><span class="font-semibold text-gray-900 ml-2">{{ Math.round(statistics.kapasitas_avg) }} kursi</span></div>
              </div>
            </div>

            <div class="flex gap-3 justify-end pt-2">
              <button @click="resetFilters" class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium">Reset</button>
              <button @click="applyFilters" class="px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md">Terapkan Filter</button>
            </div>
          </div>
        </div>
      </div>

      <div v-if="loading" class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-red-600"></div>
        <p class="text-gray-600 mt-4">Memuat data...</p>
      </div>

      <div v-else-if="error" class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <svg class="w-16 h-16 text-red-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        <p class="text-red-600 mb-4">{{ error }}</p>
        <button @click="refreshData" class="px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md">Coba Lagi</button>
      </div>

      <div v-else-if="busList.length > 0" class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-red-600 text-white">
              <tr>
                <th class="px-6 py-4 text-center text-sm font-semibold">No</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Nama Bus</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Nomor Polisi</th>
                <th class="px-6 py-4 text-center text-sm font-semibold">Kelas</th>
                <th class="px-6 py-4 text-center text-sm font-semibold">Kapasitas</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Jenis Mesin</th>
                <th class="px-6 py-4 text-center text-sm font-semibold">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <tr v-for="(bus, index) in busList" :key="bus.id" class="hover:bg-red-50 transition-colors">
                <td class="px-6 py-4 text-sm text-center font-medium text-gray-700">{{ index + 1 }}</td>
                <td class="px-6 py-4 text-sm">
                  <div class="flex items-center gap-3">
                    <div v-if="bus.foto_url" class="flex-shrink-0">
                      <img :src="bus.foto_url" :alt="bus.nama_bus" class="w-12 h-12 rounded-lg object-cover border border-gray-200">
                    </div>
                    <div v-else class="flex-shrink-0 w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center">
                      <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                      </svg>
                    </div>
                    <div>
                      <div class="font-bold text-gray-900">{{ bus.nama_bus }}</div>
                      <div class="text-xs text-gray-500">{{ bus.deskripsi || '-' }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4"><span class="inline-flex items-center gap-2 bg-gray-100 text-gray-700 px-3 py-1 rounded-lg font-mono font-semibold text-sm">{{ bus.nomor_polisi }}</span></td>
                <td class="px-6 py-4 text-center"><span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-700">{{ bus.nama_kelas }}</span></td>
                <td class="px-6 py-4 text-center"><span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium" :class="bus.kapasitas >= 40 ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700'">{{ bus.kapasitas }} Kursi</span></td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ bus.jenis_mesin }}</td>
                <td class="px-6 py-4">
                  <div class="flex gap-2 justify-center">
                    <button @click="showDetail(bus.id)" class="p-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition-colors" title="Detail"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg></button>
                    <NuxtLink :to="`/admin/bus/edit-${bus.id}`" class="p-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600 transition-colors" title="Edit"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></NuxtLink>
                    <button @click="confirmDelete(bus)" class="p-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors" title="Hapus"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
          <div class="text-sm text-gray-600">Menampilkan {{ busList.length }} dari {{ meta?.total || busList.length }} data</div>
        </div>
      </div>

      <div v-else class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" /></svg>
        <p class="text-gray-600 mb-4">Belum ada data bus</p>
        <NuxtLink to="/admin/bus/create" class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg><span>Tambah Data</span></NuxtLink>
      </div>
    </div>

    <!-- Detail Modal -->
    <div v-if="showDetailModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50" @click.self="closeDetailModal">
      <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-red-600 text-white p-6 flex justify-between items-center rounded-t-xl">
          <h3 class="text-xl font-bold">Detail Bus</h3>
          <button @click="closeDetailModal" class="p-1 hover:bg-red-700 rounded-lg transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
          </button>
        </div>
        <div v-if="loadingDetail" class="p-12 text-center">
          <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-red-600"></div>
          <p class="text-gray-600 mt-4">Memuat detail...</p>
        </div>
        <div v-else-if="detailError" class="p-12 text-center">
          <svg class="w-16 h-16 text-red-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
          <p class="text-red-600">{{ detailError }}</p>
        </div>
        <div v-else-if="busDetail" class="p-6 space-y-4">
          <div v-if="busDetail.foto_url" class="mb-4">
            <img :src="busDetail.foto_url" :alt="busDetail.nama_bus" class="w-full h-64 object-cover rounded-lg border-2 border-gray-200">
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div><span class="text-sm text-gray-600">ID:</span><p class="font-semibold">#{{ busDetail.id }}</p></div>
            <div><span class="text-sm text-gray-600">Nama Bus:</span><p class="font-semibold">{{ busDetail.nama_bus }}</p></div>
            <div><span class="text-sm text-gray-600">Nomor Polisi:</span><p class="font-mono font-semibold">{{ busDetail.nomor_polisi }}</p></div>
            <div><span class="text-sm text-gray-600">Kelas:</span><p class="font-semibold">{{ busDetail.nama_kelas }}</p></div>
            <div><span class="text-sm text-gray-600">Kapasitas:</span><p class="font-semibold">{{ busDetail.kapasitas }} Kursi</p></div>
            <div><span class="text-sm text-gray-600">Jenis Mesin:</span><p class="font-semibold">{{ busDetail.jenis_mesin }}</p></div>
          </div>
          <div><span class="text-sm text-gray-600">Deskripsi:</span><p class="mt-1">{{ busDetail.deskripsi || '-' }}</p></div>
        </div>
      </div>
    </div>

    <!-- Delete Modal -->
    <div v-if="showDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50" @click.self="closeDeleteModal">
      <div class="bg-white rounded-xl shadow-2xl max-w-md w-full">
        <div class="p-6">
          <div class="flex items-center gap-4 mb-4">
            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-red-100 flex items-center justify-center">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
            </div>
            <div class="flex-1">
              <h3 class="text-lg font-bold text-gray-900">Konfirmasi Hapus</h3>
              <p class="text-sm text-gray-600 mt-1">Apakah Anda yakin ingin menghapus bus ini?</p>
            </div>
          </div>
          <div v-if="busToDelete" class="bg-gray-50 rounded-lg p-4 mb-4">
            <p class="text-sm text-gray-600">Bus yang akan dihapus:</p>
            <p class="font-bold text-gray-900 mt-1">{{ busToDelete.nama_bus }}</p>
            <p class="text-sm text-gray-600 mt-1">{{ busToDelete.nomor_polisi }}</p>
          </div>
          <div class="flex gap-3">
            <button @click="closeDeleteModal" class="flex-1 px-4 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium">Batal</button>
            <button @click="handleDelete" :disabled="deleting" class="flex-1 px-4 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium disabled:opacity-50">{{ deleting ? 'Menghapus...' : 'Ya, Hapus' }}</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
definePageMeta({ layout: 'admin', middleware: 'admin' })

const api = useApi()
const busList = ref([])
const kelasList = ref([])
const loading = ref(false)
const error = ref(null)
const meta = ref(null)
const statistics = ref(null)
const searchQuery = ref('')
const showFilters = ref(false)
const appliedFilters = reactive({ search: '', kapasitas_min: '', kapasitas_max: '', kelas_id: '' })
const tempFilters = reactive({ kapasitas_min: '', kapasitas_max: '', kelas_id: '' })
const exporting = ref(false)
const showDetailModal = ref(false)
const busDetail = ref(null)
const loadingDetail = ref(false)
const detailError = ref(null)
const showDeleteModal = ref(false)
const busToDelete = ref(null)
const deleting = ref(false)

const fetchBusKelas = async () => {
  try {
    const response = await api.get('/bus_kelas/list.php')
    if (response.success) kelasList.value = response.data || []
  } catch (err) {
    console.error('Gagal memuat kelas:', err)
  }
}

const fetchBus = async () => {
  try {
    loading.value = true
    error.value = null
    const params = new URLSearchParams()
    if (appliedFilters.search) params.append('search', appliedFilters.search)
    if (appliedFilters.kapasitas_min) params.append('kapasitas_min', appliedFilters.kapasitas_min)
    if (appliedFilters.kapasitas_max) params.append('kapasitas_max', appliedFilters.kapasitas_max)
    if (appliedFilters.kelas_id) params.append('kelas_id', appliedFilters.kelas_id)
    const url = params.toString() ? `/bus/list.php?${params}` : '/bus/list.php'
    const response = await api.get(url)
    if (response.success) {
      busList.value = response.data || []
      meta.value = response.meta
      statistics.value = response.statistics
    } else {
      error.value = response.message || 'Gagal memuat data'
    }
  } catch (err) {
    error.value = err.message || 'Gagal memuat data'
  } finally {
    loading.value = false
  }
}

const applySearch = () => { appliedFilters.search = searchQuery.value; fetchBus() }
const applyFilters = () => { appliedFilters.kapasitas_min = tempFilters.kapasitas_min; appliedFilters.kapasitas_max = tempFilters.kapasitas_max; appliedFilters.kelas_id = tempFilters.kelas_id; fetchBus() }
const resetFilters = () => { searchQuery.value = ''; Object.keys(appliedFilters).forEach(k => appliedFilters[k] = ''); Object.keys(tempFilters).forEach(k => tempFilters[k] = ''); fetchBus() }
const refreshData = () => resetFilters()

const showDetail = async (busId) => {
  showDetailModal.value = true
  loadingDetail.value = true
  detailError.value = null
  busDetail.value = null
  try {
    const response = await api.get(`/bus/detail.php?id=${busId}`)
    if (response.success) busDetail.value = response.data
    else detailError.value = response.message || 'Gagal memuat detail'
  } catch (err) {
    detailError.value = err.message || 'Terjadi kesalahan'
  } finally {
    loadingDetail.value = false
  }
}

const closeDetailModal = () => { showDetailModal.value = false; busDetail.value = null; detailError.value = null }
const confirmDelete = (bus) => { busToDelete.value = bus; showDeleteModal.value = true }
const closeDeleteModal = () => { showDeleteModal.value = false; busToDelete.value = null }

const handleDelete = async () => {
  if (!busToDelete.value) return
  try {
    deleting.value = true
    const response = await api.delete(`/bus/delete.php`, { id: busToDelete.value.id })
    if (response.success) {
      alert('✅ Bus berhasil dihapus!')
      closeDeleteModal()
      await fetchBus()
    } else {
      alert('❌ ' + (response.message || 'Gagal menghapus'))
    }
  } catch (err) {
    alert('❌ ' + (err.message || 'Terjadi kesalahan'))
  } finally {
    deleting.value = false
  }
}

const handleExportExcel = async () => {
  exporting.value = true
  try {
    const config = useRuntimeConfig()
    const baseURL = config.public.apiBase
    const params = new URLSearchParams()
    if (appliedFilters.search) params.append('search', appliedFilters.search)
    if (appliedFilters.kapasitas_min) params.append('kapasitas_min', appliedFilters.kapasitas_min)
    if (appliedFilters.kapasitas_max) params.append('kapasitas_max', appliedFilters.kapasitas_max)
    if (appliedFilters.kelas_id) params.append('kelas_id', appliedFilters.kelas_id)
    const url = `${baseURL}/bus/export-excel.php?${params}`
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
    const config = useRuntimeConfig()
    const baseURL = config.public.apiBase
    const params = new URLSearchParams()
    if (appliedFilters.search) params.append('search', appliedFilters.search)
    if (appliedFilters.kapasitas_min) params.append('kapasitas_min', appliedFilters.kapasitas_min)
    if (appliedFilters.kapasitas_max) params.append('kapasitas_max', appliedFilters.kapasitas_max)
    if (appliedFilters.kelas_id) params.append('kelas_id', appliedFilters.kelas_id)
    const url = `${baseURL}/bus/export-pdf.php?${params}`
    window.open(url, '_blank')
  } catch (err) {
    alert('❌ Gagal export PDF: ' + err.message)
  } finally {
    exporting.value = false
  }
}

onMounted(() => { fetchBusKelas(); fetchBus() })
</script>
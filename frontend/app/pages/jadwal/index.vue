<template>
  <div class="min-h-screen bg-gray-50 py-8">
    <div class="container mx-auto px-4 max-w-6xl">
      <!-- Header -->
      <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-xl shadow-xl p-8 text-white mb-8">
        <h1 class="text-3xl font-bold mb-2">Cari Jadwal Bus</h1>
        <p class="text-red-100">
          Temukan jadwal keberangkatan bus yang sesuai dengan rencana perjalanan Anda
        </p>
      </div>

      <!-- Search Form -->
      <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
        <form @submit.prevent="searchJadwal" class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Kota Asal
            </label>
            <input
              v-model="search.kota_asal"
              type="text"
              placeholder="Masukkan kota asal"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
            />
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Kota Tujuan
            </label>
            <input
              v-model="search.kota_tujuan"
              type="text"
              placeholder="Masukkan kota tujuan"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
            />
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Tanggal Keberangkatan
            </label>
            <input
              v-model="search.tanggal"
              type="date"
              :min="todayDate"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
            />
          </div>

          <div class="flex items-end">
            <button
              type="submit"
              :disabled="loading"
              class="w-full px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg shadow-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {{ loading ? 'Mencari...' : 'Cari Jadwal' }}
            </button>
          </div>
        </form>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-12">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-red-600"></div>
        <p class="mt-4 text-gray-600">Memuat data jadwal...</p>
      </div>

      <!-- Empty State -->
      <div v-else-if="!loading && jadwalList.length === 0 && hasSearched" class="text-center py-12">
        <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <h3 class="text-2xl font-bold text-gray-800 mb-2">Tidak Ada Jadwal</h3>
        <p class="text-gray-600">
          Tidak ditemukan jadwal bus untuk kriteria pencarian Anda. <br />
          Silakan coba dengan kriteria yang berbeda.
        </p>
      </div>

      <!-- Results -->
      <div v-else-if="jadwalList.length > 0" class="space-y-4">
        <div class="flex justify-between items-center mb-4">
          <p class="text-gray-700">
            Ditemukan <span class="font-bold text-red-600">{{ meta.total }}</span> jadwal
          </p>
        </div>

        <!-- Jadwal Cards -->
        <div
          v-for="jadwal in jadwalList"
          :key="jadwal.id"
          class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all overflow-hidden border border-gray-100"
        >
          <div class="p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
              <!-- Route Info -->
              <div class="flex-1">
                <div class="flex items-center gap-3 mb-4">
                  <div class="text-2xl font-bold text-gray-800">
                    {{ jadwal.rute.kota_asal }}
                  </div>
                  <div class="text-2xl text-red-600">→</div>
                  <div class="text-2xl font-bold text-gray-800">
                    {{ jadwal.rute.kota_tujuan }}
                  </div>
                </div>

                <div class="grid grid-cols-2 gap-4 text-sm">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="text-gray-500">Tanggal:</span>
                    <span class="font-semibold text-gray-900">{{ jadwal.tanggal_berangkat_formatted }}</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-gray-500">Jam:</span>
                    <span class="font-semibold text-gray-900">{{ jadwal.jam_berangkat_formatted }}</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                    <span class="text-gray-500">Bus:</span>
                    <span class="font-semibold text-gray-900">{{ jadwal.bus.nama }}</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                    <span class="text-gray-500">Kelas:</span>
                    <span class="font-semibold text-gray-900">{{ jadwal.bus.kelas }}</span>
                  </div>
                </div>
              </div>

              <!-- Price & Availability -->
              <div class="border-t md:border-t-0 md:border-l border-gray-200 pt-4 md:pt-0 md:pl-6 md:min-w-[200px]">
                <div class="text-center">
                  <div class="text-3xl font-bold text-red-600 mb-3">
                    {{ jadwal.harga_tiket_formatted }}
                  </div>
                  <div class="mb-4">
                    <span
                      :class="[
                        'inline-block px-3 py-1 rounded-full text-xs font-semibold',
                        jadwal.ketersediaan.tersedia
                          ? 'bg-green-100 text-green-800'
                          : 'bg-red-100 text-red-800'
                      ]"
                    >
                      {{ jadwal.ketersediaan.tersedia ? `${jadwal.ketersediaan.kursi_tersisa} Kursi Tersedia` : 'Penuh' }}
                    </span>
                  </div>
                  
                  <!-- Buttons -->
                  <div class="flex gap-2">
                    <NuxtLink
                      :to="`/jadwal/${jadwal.id}`"
                      class="flex-1 px-4 py-3 bg-white border-2 border-red-600 text-red-600 hover:bg-red-50 font-semibold rounded-lg transition-all text-center"
                    >
                      Detail
                    </NuxtLink>
                    
                    <NuxtLink
                      v-if="jadwal.ketersediaan.tersedia"
                      :to="`/pesan/${jadwal.id}`"
                      class="flex-1 px-4 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg shadow-lg transition-all text-center"
                    >
                      Pesan
                    </NuxtLink>
                    <button
                      v-else
                      disabled
                      class="flex-1 px-4 py-3 bg-gray-300 text-gray-500 font-semibold rounded-lg cursor-not-allowed"
                    >
                      Habis
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Pagination -->
        <div v-if="meta.total > meta.limit" class="flex justify-center gap-2 mt-8">
          <button
            @click="prevPage"
            :disabled="meta.offset === 0"
            class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition"
          >
            ← Sebelumnya
          </button>
          <span class="px-4 py-2 bg-red-600 text-white rounded-lg font-semibold">
            Halaman {{ currentPage }} dari {{ totalPages }}
          </span>
          <button
            @click="nextPage"
            :disabled="meta.offset + meta.limit >= meta.total"
            class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition"
          >
            Berikutnya →
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
definePageMeta({
  layout: 'default',
  middleware: 'auth' // Hanya bisa diakses jika sudah login
})

const config = useRuntimeConfig()
const API_URL = config.public.apiBase

const search = ref({
  kota_asal: '',
  kota_tujuan: '',
  tanggal: ''
})

const jadwalList = ref([])
const loading = ref(false)
const hasSearched = ref(false)
const meta = ref({
  total: 0,
  count: 0,
  limit: 10,
  offset: 0
})

// Get today's date for min date in date picker
const todayDate = computed(() => {
  const today = new Date()
  return today.toISOString().split('T')[0]
})

const currentPage = computed(() => Math.floor(meta.value.offset / meta.value.limit) + 1)
const totalPages = computed(() => Math.ceil(meta.value.total / meta.value.limit))

const searchJadwal = async () => {
  loading.value = true
  hasSearched.value = true

  try {
    const params = new URLSearchParams({
      limit: meta.value.limit.toString(),
      offset: meta.value.offset.toString()
    })

    if (search.value.kota_asal) params.append('kota_asal', search.value.kota_asal)
    if (search.value.kota_tujuan) params.append('kota_tujuan', search.value.kota_tujuan)
    if (search.value.tanggal) params.append('tanggal', search.value.tanggal)

    const response = await fetch(`${API_URL}/jadwal/search.php?${params}`, {
      credentials: 'include'
    })

    const result = await response.json()

    if (result.success) {
      jadwalList.value = result.data
      meta.value = result.meta
    } else {
      console.error('Error:', result.message)
    }
  } catch (error) {
    console.error('Error fetching jadwal:', error)
  } finally {
    loading.value = false
  }
}

const nextPage = () => {
  meta.value.offset += meta.value.limit
  searchJadwal()
}

const prevPage = () => {
  meta.value.offset = Math.max(0, meta.value.offset - meta.value.limit)
  searchJadwal()
}

// Auto-search on mount to show available schedules
onMounted(() => {
  searchJadwal()
})
</script>
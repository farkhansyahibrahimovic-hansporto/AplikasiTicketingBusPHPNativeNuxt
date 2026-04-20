<!-- FILE: pages/jadwal/[id].vue -->
<template>
  <div class="min-h-screen bg-gray-50 py-8">
    <div class="container mx-auto px-4 max-w-4xl">
      <!-- Loading State -->
      <div v-if="loadingJadwal" class="text-center py-12">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-red-600"></div>
        <p class="mt-4 text-gray-600">Memuat detail jadwal...</p>
      </div>

      <!-- Main Content -->
      <template v-else-if="jadwal">
        <!-- Header -->
        <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-xl shadow-xl p-8 text-white mb-8">
          <h1 class="text-3xl font-bold mb-2">Detail Jadwal Bus</h1>
          <p class="text-red-100">
            Informasi lengkap tentang jadwal perjalanan yang Anda pilih
          </p>
        </div>

        <!-- Bus Photo Card (New Section) -->
        <div v-if="jadwal.bus.foto_url" class="bg-white rounded-xl shadow-lg p-6 mb-8 border border-gray-100">
          <h2 class="text-xl font-bold text-gray-800 mb-4">Foto Bus</h2>
          <div class="relative rounded-lg overflow-hidden bg-gray-100">
            <img 
              :src="jadwal.bus.foto_url" 
              :alt="jadwal.bus.nama"
              class="w-full h-64 md:h-96 object-cover"
              @error="handleImageError"
            />
            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4">
              <p class="text-white font-semibold text-lg">{{ jadwal.bus.nama }}</p>
              <p class="text-white/90 text-sm">{{ jadwal.bus.kelas }}</p>
            </div>
          </div>
        </div>

        <!-- Bus Seat Layout -->
        <BusSeatLayout
          :capacity="jadwal.bus.kapasitas"
          :booked-seats="jadwal.ketersediaan.kursi_terpesan"
          :is-selectable="false"
          title="Denah Kursi Bus"
          class="mb-8"
        />

        <!-- Route Info Card -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8 border border-gray-100">
          <h2 class="text-xl font-bold text-gray-800 mb-6">Informasi Rute</h2>
          
          <!-- Route -->
          <div class="flex items-center justify-center gap-4 mb-6 pb-6 border-b border-gray-200">
            <div class="text-center">
              <p class="text-sm text-gray-500 mb-2">Kota Asal</p>
              <p class="text-3xl font-bold text-gray-800">{{ jadwal.rute.kota_asal }}</p>
            </div>
            <div class="text-4xl text-red-600 px-4">→</div>
            <div class="text-center">
              <p class="text-sm text-gray-500 mb-2">Kota Tujuan</p>
              <p class="text-3xl font-bold text-gray-800">{{ jadwal.rute.kota_tujuan }}</p>
            </div>
          </div>

          <!-- Route Details -->
          <div class="grid md:grid-cols-2 gap-4">
            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
              <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
              </svg>
              <div>
                <p class="text-sm text-gray-500">Jarak Tempuh</p>
                <p class="font-bold text-gray-800">{{ jadwal.rute.jarak_km }} km</p>
              </div>
            </div>

            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
              <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <div>
                <p class="text-sm text-gray-500">Estimasi Waktu</p>
                <p class="font-bold text-gray-800">{{ jadwal.rute.estimasi_waktu }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Schedule Details -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8 border border-gray-100">
          <h2 class="text-xl font-bold text-gray-800 mb-6">Jadwal Keberangkatan</h2>
          
          <div class="grid md:grid-cols-2 gap-4">
            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
              <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
              <div>
                <p class="text-sm text-gray-500">Tanggal Keberangkatan</p>
                <p class="font-bold text-gray-800">{{ jadwal.tanggal_berangkat_formatted }}</p>
              </div>
            </div>

            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
              <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <div>
                <p class="text-sm text-gray-500">Jam Keberangkatan</p>
                <p class="font-bold text-gray-800">{{ jadwal.jam_berangkat_formatted }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Bus Information -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8 border border-gray-100">
          <h2 class="text-xl font-bold text-gray-800 mb-6">Informasi Bus</h2>
          
          <div class="grid md:grid-cols-2 gap-4">
            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
              <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
              </svg>
              <div>
                <p class="text-sm text-gray-500">Nama Bus</p>
                <p class="font-bold text-gray-800">{{ jadwal.bus.nama }}</p>
              </div>
            </div>

            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
              <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
              </svg>
              <div>
                <p class="text-sm text-gray-500">Kelas Bus</p>
                <p class="font-bold text-gray-800">{{ jadwal.bus.kelas }}</p>
              </div>
            </div>

            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
              <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
              </svg>
              <div>
                <p class="text-sm text-gray-500">Nomor Polisi</p>
                <p class="font-bold text-gray-800">{{ jadwal.bus.nomor_polisi }}</p>
              </div>
            </div>

            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
              <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
              <div>
                <p class="text-sm text-gray-500">Kapasitas</p>
                <p class="font-bold text-gray-800">{{ jadwal.bus.kapasitas }} Kursi</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Price & Availability -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8 border border-gray-100">
          <h2 class="text-xl font-bold text-gray-800 mb-6">Harga & Ketersediaan</h2>
          
          <div class="grid md:grid-cols-2 gap-6">
            <div class="text-center p-6 bg-red-50 rounded-lg border-2 border-red-600">
              <p class="text-sm text-gray-600 mb-2">Harga per Tiket</p>
              <p class="text-4xl font-bold text-red-600">{{ jadwal.harga_tiket_formatted }}</p>
            </div>

            <div class="text-center p-6 bg-green-50 rounded-lg border-2 border-green-600">
              <p class="text-sm text-gray-600 mb-2">Kursi Tersedia</p>
              <p class="text-4xl font-bold text-green-600">
                {{ jadwal.ketersediaan.kursi_tersisa }} / {{ jadwal.ketersediaan.kapasitas }}
              </p>
              <p class="text-xs text-gray-500 mt-2">
                {{ jadwal.ketersediaan.terpesan }} kursi telah dipesan
              </p>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-4">
          <NuxtLink
            to="/jadwal"
            class="flex-1 px-6 py-4 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-xl text-center transition-all"
          >
            ← Kembali
          </NuxtLink>
          <NuxtLink
            v-if="jadwal.ketersediaan.tersedia"
            :to="`/pesan/${jadwal.id}`"
            class="flex-1 px-6 py-4 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-xl text-center shadow-lg transition-all"
          >
            Pesan Tiket Sekarang
          </NuxtLink>
          <button
            v-else
            disabled
            class="flex-1 px-6 py-4 bg-gray-300 text-gray-500 font-semibold rounded-xl cursor-not-allowed"
          >
            Tiket Habis
          </button>
        </div>
      </template>

      <!-- Error State -->
      <div v-else class="text-center py-12">
        <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <h3 class="text-2xl font-bold text-gray-800 mb-2">Jadwal Tidak Ditemukan</h3>
        <p class="text-gray-600 mb-6">Jadwal yang Anda cari tidak tersedia.</p>
        <NuxtLink
          to="/jadwal"
          class="inline-block px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition"
        >
          Kembali ke Pencarian
        </NuxtLink>
      </div>
    </div>
  </div>
</template>

<script setup>
import BusSeatLayout from '~/components/BusSeatLayout.vue'

definePageMeta({
  layout: 'default',
  middleware: 'auth'
})

const route = useRoute()
const config = useRuntimeConfig()
const API_URL = config.public.apiBase

const jadwalId = route.params.id
const jadwal = ref(null)
const loadingJadwal = ref(true)

// Handle image error (fallback)
const handleImageError = (event) => {
  event.target.src = 'https://via.placeholder.com/800x400?text=Foto+Bus+Tidak+Tersedia'
}

// Fetch jadwal detail
const fetchJadwalDetail = async () => {
  try {
    const response = await fetch(`${API_URL}/jadwal/detail.php?id=${jadwalId}`, {
      credentials: 'include'
    })
    const result = await response.json()

    if (result.success) {
      jadwal.value = result.data
    } else {
      console.error('Error:', result.message)
    }
  } catch (error) {
    console.error('Error fetching jadwal:', error)
  } finally {
    loadingJadwal.value = false
  }
}

onMounted(() => {
  fetchJadwalDetail()
})
</script>
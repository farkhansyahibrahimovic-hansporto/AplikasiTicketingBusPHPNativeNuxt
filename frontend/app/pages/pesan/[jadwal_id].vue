<!-- FILE: pages/pesan/[jadwal_id].vue -->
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
          <h1 class="text-3xl font-bold mb-2">Pesan Tiket Bus</h1>
          <p class="text-red-100">
            Lengkapi data penumpang untuk melanjutkan pemesanan
          </p>
        </div>

        <!-- Jadwal Info Card -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8 border border-gray-100">
          <h2 class="text-xl font-bold text-gray-800 mb-4">Detail Perjalanan</h2>
          <div class="grid md:grid-cols-2 gap-4">
            <div>
              <p class="text-sm text-gray-500 mb-1">Rute</p>
              <p class="text-lg font-bold text-gray-800">
                {{ jadwal.rute.kota_asal }} → {{ jadwal.rute.kota_tujuan }}
              </p>
            </div>
            <div>
              <p class="text-sm text-gray-500 mb-1">Bus</p>
              <p class="text-lg font-bold text-gray-800">{{ jadwal.bus.nama }} ({{ jadwal.bus.kelas }})</p>
            </div>
            <div>
              <p class="text-sm text-gray-500 mb-1">Tanggal & Jam</p>
              <p class="text-lg font-bold text-gray-800">
                {{ jadwal.tanggal_berangkat_formatted }}, {{ jadwal.jam_berangkat_formatted }}
              </p>
            </div>
            <div>
              <p class="text-sm text-gray-500 mb-1">Harga per Tiket</p>
              <p class="text-2xl font-bold text-red-600">{{ jadwal.harga_tiket_formatted }}</p>
            </div>
          </div>
        </div>

        <!-- Order Form -->
        <form @submit.prevent="submitPesanan" class="space-y-6">
          <!-- Jumlah Tiket -->
          <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Jumlah Tiket</h2>
            <div class="flex items-center gap-4">
              <button
                type="button"
                @click="decreaseTicket"
                class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg font-bold text-xl transition"
              >
                -
              </button>
              <input
                v-model.number="jumlahTiket"
                type="number"
                min="1"
                :max="jadwal.ketersediaan.kursi_tersisa"
                class="w-24 text-center px-4 py-2 border-2 border-gray-300 rounded-lg text-xl font-bold"
                readonly
              />
              <button
                type="button"
                @click="increaseTicket"
                class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg font-bold text-xl transition"
              >
                +
              </button>
              <span class="text-gray-600 text-sm">
                (Maksimal {{ jadwal.ketersediaan.kursi_tersisa }} tiket)
              </span>
            </div>
            <p class="mt-3 text-sm text-gray-600">
              Pilih {{ jumlahTiket }} kursi dari denah di bawah
            </p>
          </div>

          <!-- Bus Seat Selection -->
          <BusSeatLayout
            v-model="selectedSeats"
            :capacity="jadwal.bus.kapasitas"
            :booked-seats="jadwal.ketersediaan.kursi_terpesan"
            :is-selectable="true"
            :max-seats-selectable="jumlahTiket"
            title="Pilih Kursi Anda"
          />

          <!-- Passenger Data -->
          <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Data Penumpang</h2>
            <div class="space-y-4">
              <div
                v-for="(penumpang, index) in form.penumpang"
                :key="index"
                class="border-2 border-gray-200 rounded-lg p-4"
              >
                <h3 class="font-bold text-base text-gray-700 mb-3">
                  Penumpang {{ index + 1 }}
                  <span v-if="selectedSeats[index]" class="ml-2 text-blue-600">
                    (Kursi: {{ selectedSeats[index] }})
                  </span>
                </h3>
                <div class="grid md:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                      Nama Lengkap *
                    </label>
                    <input
                      v-model="penumpang.nama"
                      type="text"
                      required
                      placeholder="Masukkan nama lengkap"
                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                    />
                  </div>
                  <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                      Nomor Kursi
                    </label>
                    <input
                      :value="selectedSeats[index] || 'Belum dipilih'"
                      type="text"
                      readonly
                      class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-700 font-semibold"
                    />
                  </div>
                </div>
              </div>
            </div>
            <div v-if="selectedSeats.length < jumlahTiket" class="mt-4 p-4 bg-yellow-50 border-2 border-yellow-200 rounded-lg">
              <p class="text-sm text-yellow-800 font-semibold">
                ⚠️ Anda harus memilih {{ jumlahTiket }} kursi dari denah di atas sebelum melanjutkan
              </p>
            </div>
          </div>

         <!-- Total Price -->
<div class="bg-gradient-to-r from-red-600 to-red-700 rounded-xl shadow-lg p-6 text-white mb-6">
  <div class="flex justify-between items-center mb-4 pb-4 border-b border-red-400">
    <div>
      <p class="text-lg mb-1 font-semibold">Total Pembayaran</p>
      <p class="text-sm opacity-90">{{ jumlahTiket }} tiket × {{ jadwal.harga_tiket_formatted }}</p>
    </div>
    <div class="text-4xl font-bold">
      {{ totalHargaFormatted }}
    </div>
  </div>
  
  <!-- Payment Info -->
  <div class="bg-white/10 rounded-lg p-4">
    <p class="text-sm font-semibold mb-3 text-red-100">Informasi Pembayaran</p>
    <p class="text-sm mb-3 leading-relaxed">
      Pembayaran hanya dapat dilakukan melalui transfer bank. Setelah melakukan pemesanan, 
      silakan transfer ke salah satu rekening berikut:
    </p>
    
    <div class="space-y-2 text-sm">
      <div class="bg-white/5 rounded p-3">
        <p class="font-semibold mb-1">Bank BCA</p>
        <p class="font-mono text-base">1234567890</p>
        <p class="text-xs text-red-100 mt-1">a.n. PT Angkutan ABC</p>
      </div>
      
      <div class="bg-white/5 rounded p-3">
        <p class="font-semibold mb-1">Bank Mandiri</p>
        <p class="font-mono text-base">9876543210</p>
        <p class="text-xs text-red-100 mt-1">a.n. PT Angkutan ABC</p>
      </div>
      
      <div class="bg-white/5 rounded p-3">
        <p class="font-semibold mb-1">Bank BNI</p>
        <p class="font-mono text-base">1122334455</p>
        <p class="text-xs text-red-100 mt-1">a.n. PT Angkutan ABC</p>
      </div>
    </div>
    
    <p class="text-xs mt-3 text-red-100 leading-relaxed">
      Setelah transfer, mohon upload bukti pembayaran pada halaman detail pesanan Anda.
    </p>
  </div>
</div>

          <!-- Submit Button -->
          <div class="flex gap-4">
            <NuxtLink
              to="/jadwal"
              class="flex-1 px-6 py-4 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-xl text-center transition-all"
            >
              ← Kembali
            </NuxtLink>
            <button
              type="submit"
              :disabled="loading || selectedSeats.length !== jumlahTiket"
              class="flex-1 px-6 py-4 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-xl shadow-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {{ loading ? 'Memproses...' : selectedSeats.length !== jumlahTiket ? `Pilih ${jumlahTiket - selectedSeats.length} Kursi Lagi` : 'Lanjut ke Pembayaran' }}
            </button>
          </div>
        </form>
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
const router = useRouter()
const { user } = useAuth()
const config = useRuntimeConfig()
const API_URL = config.public.apiBase

// State management
const jadwalId = computed(() => route.params.jadwal_id)
const jadwal = ref(null)
const loadingJadwal = ref(true)
const loading = ref(false)

const jumlahTiket = ref(1)
const selectedSeats = ref([])
const form = ref({
  penumpang: [{ nama: '', nomor_kursi: '' }]
})

// Computed properties
const totalHarga = computed(() => {
  return jadwal.value ? jadwal.value.harga_tiket * jumlahTiket.value : 0
})

const totalHargaFormatted = computed(() => {
  return 'Rp ' + totalHarga.value.toLocaleString('id-ID')
})

// Watch jadwalId for debugging
watch(jadwalId, (newId) => {
  console.log('Jadwal ID dari route:', newId)
  if (!newId) {
    console.error('⚠️ Jadwal ID tidak ditemukan di route params')
  }
}, { immediate: true })

// Watch selected seats and update penumpang nomor_kursi
watch(selectedSeats, (newSeats) => {
  console.log('Kursi terpilih:', newSeats)
  // Update nomor kursi untuk setiap penumpang
  form.value.penumpang.forEach((penumpang, index) => {
    if (newSeats[index]) {
      penumpang.nomor_kursi = String(newSeats[index])
    } else {
      penumpang.nomor_kursi = ''
    }
  })
})

// Fetch jadwal detail
const fetchJadwalDetail = async () => {
  try {
    console.log('📡 Fetching jadwal with ID:', jadwalId.value)
    
    if (!jadwalId.value) {
      console.error('❌ Jadwal ID kosong')
      alert('ID jadwal tidak valid')
      router.push('/jadwal')
      return
    }
    
    const url = `${API_URL}/jadwal/detail.php?id=${jadwalId.value}`
    console.log('🌐 Request URL:', url)
    
    const response = await fetch(url, {
      credentials: 'include'
    })
    
    console.log('📥 Response status:', response.status)
    const result = await response.json()
    console.log('📦 Response data:', result)

    if (result.success) {
      jadwal.value = result.data
      console.log('✅ Jadwal berhasil dimuat:', jadwal.value)
      console.log('🪑 Kursi terpesan:', jadwal.value.ketersediaan.kursi_terpesan)
      
      // Check if seats are still available
      if (!jadwal.value.ketersediaan.tersedia) {
        alert('Maaf, tiket untuk jadwal ini sudah habis')
        router.push('/jadwal')
      }
    } else {
      console.error('❌ Error dari server:', result.message)
      alert('Gagal memuat jadwal: ' + result.message)
      router.push('/jadwal')
    }
  } catch (error) {
    console.error('💥 Error fetching jadwal:', error)
    alert('Terjadi kesalahan saat memuat data jadwal')
    router.push('/jadwal')
  } finally {
    loadingJadwal.value = false
  }
}

// Increase ticket count
const increaseTicket = () => {
  if (jumlahTiket.value < jadwal.value.ketersediaan.kursi_tersisa) {
    jumlahTiket.value++
    form.value.penumpang.push({ nama: '', nomor_kursi: '' })
    console.log('➕ Tiket ditambah:', jumlahTiket.value)
  }
}

// Decrease ticket count
const decreaseTicket = () => {
  if (jumlahTiket.value > 1) {
    jumlahTiket.value--
    form.value.penumpang.pop()
    // Remove last selected seat if any
    if (selectedSeats.value.length >= jumlahTiket.value) {
      selectedSeats.value = selectedSeats.value.slice(0, jumlahTiket.value)
    }
    console.log('➖ Tiket dikurangi:', jumlahTiket.value)
  }
}

// Submit pesanan
const submitPesanan = async () => {
  loading.value = true

  try {
    console.log('🚀 Memulai proses pemesanan...')
    
    // Validasi jadwal ID
    if (!jadwalId.value) {
      console.error('❌ ID Jadwal tidak valid')
      alert('ID Jadwal tidak valid')
      loading.value = false
      return
    }

    // Validasi user
    if (!user.value || !user.value.id) {
      console.error('❌ User tidak valid')
      alert('Sesi login tidak valid. Silakan login kembali.')
      router.push('/login')
      return
    }

    // Validasi kursi terpilih
    if (selectedSeats.value.length !== jumlahTiket.value) {
      alert(`Harap pilih ${jumlahTiket.value} kursi dari denah bus`)
      loading.value = false
      return
    }

    // Filter penumpang yang namanya tidak kosong
    const penumpangValid = form.value.penumpang.filter(p => p.nama.trim() !== '')
    
    if (penumpangValid.length === 0) {
      alert('Harap isi minimal satu data penumpang')
      loading.value = false
      return
    }

    // Konversi jadwal_id ke integer
    const jadwalIdInt = parseInt(jadwalId.value, 10)
    
    if (isNaN(jadwalIdInt)) {
      console.error('❌ Jadwal ID tidak valid setelah parsing:', jadwalId.value)
      alert('ID Jadwal tidak valid')
      loading.value = false
      return
    }

    const requestData = {
      user_id: user.value.id,
      jadwal_id: jadwalIdInt,
      jumlah_tiket: jumlahTiket.value,
      penumpang: penumpangValid
    }
    
    console.log('📤 Data yang akan dikirim:', requestData)
    console.log('📤 JSON String:', JSON.stringify(requestData))
    console.log('🔢 Tipe data jadwal_id:', typeof requestData.jadwal_id)
    console.log('🔢 Nilai jadwal_id:', requestData.jadwal_id)

    const url = `${API_URL}/pesanan/create.php`
    console.log('🌐 Request URL:', url)

    const response = await fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      credentials: 'include',
      body: JSON.stringify(requestData)
    })

    console.log('📥 Response status:', response.status)
    
    const responseText = await response.text()
    console.log('📄 Response text:', responseText)
    
    let result
    try {
      result = JSON.parse(responseText)
      console.log('📦 Response data:', result)
    } catch (parseError) {
      console.error('❌ Error parsing JSON:', parseError)
      console.error('Response text:', responseText)
      alert('Terjadi kesalahan: respons server tidak valid')
      loading.value = false
      return
    }

    if (result.success) {
      console.log('✅ Pesanan berhasil dibuat:', result.data)
      alert('Pesanan berhasil dibuat! Silakan upload bukti pembayaran.')
      router.push(`/pesanan/${result.data.pesanan_id}`)
    } else {
      console.error('❌ Gagal membuat pesanan:', result.message)
      alert('Gagal membuat pesanan: ' + result.message)
    }
  } catch (error) {
    console.error('💥 Error creating pesanan:', error)
    alert('Terjadi kesalahan saat membuat pesanan: ' + error.message)
  } finally {
    loading.value = false
  }
}

// Lifecycle hooks
onMounted(() => {
  console.log('🎬 Component mounted')
  console.log('👤 User:', user.value)
  console.log('🆔 Jadwal ID:', jadwalId.value)
  fetchJadwalDetail()
})
</script>
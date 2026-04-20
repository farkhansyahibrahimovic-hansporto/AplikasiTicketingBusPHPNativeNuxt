<template>
  <div class="space-y-6">
    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-2xl shadow-2xl overflow-hidden">
      <div class="grid md:grid-cols-2 gap-8 items-center">
        <!-- Left Side - Text -->
        <div class="p-8 md:p-12 text-white">
          <h1 class="text-4xl md:text-5xl font-bold mb-4">
            Selamat Datang, <br>
            <span class="text-red-100">{{ user?.nama || 'Administrator' }}</span>! 𝒽𝒶𝒾
          </h1>
          <p class="text-lg text-red-100">
            Kelola sistem pemesanan bus PT Angkutan ABC dengan mudah dan efisien.
          </p>
        </div>

        <!-- Right Side - Image -->
        <div class="hidden md:flex items-center justify-center p-8">
          <img 
            :src="dashboardImage" 
            alt="Admin Dashboard" 
            class="w-full max-w-md object-contain drop-shadow-2xl"
            @error="handleImageError"
          >
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-2xl shadow-lg p-6 md:p-8">
      <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
        <span>Aksi Cepat ᯓ➤</span>
      </h2>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <NuxtLink
          to="/admin/users"
          class="flex flex-col items-center gap-3 p-6 bg-gradient-to-br from-red-500 to-red-600 rounded-xl hover:shadow-lg transform hover:scale-105 transition-all duration-300 group text-white"
        >
          <div class="text-4xl group-hover:scale-110 transition-transform">𐦂𖨆𐀪𖠋</div>
          <span class="text-sm font-semibold text-center">Kelola Pengguna</span>
        </NuxtLink>
        
        <NuxtLink
          to="/admin/bus"
          class="flex flex-col items-center gap-3 p-6 bg-gradient-to-br from-red-500 to-red-600 rounded-xl hover:shadow-lg transform hover:scale-105 transition-all duration-300 group text-white"
        >
          <div class="text-4xl group-hover:scale-110 transition-transform">⛟</div>
          <span class="text-sm font-semibold text-center">Data Bus</span>
        </NuxtLink>
        
        <NuxtLink
          to="/admin/rute"
          class="flex flex-col items-center gap-3 p-6 bg-gradient-to-br from-red-500 to-red-600 rounded-xl hover:shadow-lg transform hover:scale-105 transition-all duration-300 group text-white"
        >
          <div class="text-4xl group-hover:scale-110 transition-transform">⛐</div>
          <span class="text-sm font-semibold text-center">Rute Perjalanan</span>
        </NuxtLink>
        
        <NuxtLink
          to="/admin/jadwal"
          class="flex flex-col items-center gap-3 p-6 bg-gradient-to-br from-red-500 to-red-600 rounded-xl hover:shadow-lg transform hover:scale-105 transition-all duration-300 group text-white"
        >
          <div class="text-4xl group-hover:scale-110 transition-transform">✎ᝰ</div>
          <span class="text-sm font-semibold text-center">Jadwal Keberangkatan</span>
        </NuxtLink>

        <NuxtLink
          to="/admin/bus_kelas"
          class="flex flex-col items-center gap-3 p-6 bg-gradient-to-br from-red-500 to-red-600 rounded-xl hover:shadow-lg transform hover:scale-105 transition-all duration-300 group text-white"
        >
          <div class="text-4xl group-hover:scale-110 transition-transform">𓀻</div>
          <span class="text-sm font-semibold text-center">Kelas Bus</span>
        </NuxtLink>

        <NuxtLink
          to="/admin/pesanan"
          class="flex flex-col items-center gap-3 p-6 bg-gradient-to-br from-red-500 to-red-600 rounded-xl hover:shadow-lg transform hover:scale-105 transition-all duration-300 group text-white"
        >
          <div class="text-4xl group-hover:scale-110 transition-transform">🗐</div>
          <span class="text-sm font-semibold text-center">Pemesanan Tiket</span>
        </NuxtLink>

        <NuxtLink
          to="/admin/tiket"
          class="flex flex-col items-center gap-3 p-6 bg-gradient-to-br from-red-500 to-red-600 rounded-xl hover:shadow-lg transform hover:scale-105 transition-all duration-300 group text-white"
        >
          <div class="text-4xl group-hover:scale-110 transition-transform">⎙</div>
          <span class="text-sm font-semibold text-center">Kelola Tiket</span>
        </NuxtLink>

        <NuxtLink
          to="/admin/pembayaran"
          class="flex flex-col items-center gap-3 p-6 bg-gradient-to-br from-red-500 to-red-600 rounded-xl hover:shadow-lg transform hover:scale-105 transition-all duration-300 group text-white"
        >
          <div class="text-4xl group-hover:scale-110 transition-transform">$</div>
          <span class="text-sm font-semibold text-center">Pembayaran</span>
        </NuxtLink>
      </div>
    </div>
  </div>
</template>

<script setup>
import dashboardImage from '~/assets/admin/Dashboard-admin-assets.jpg'

definePageMeta({
  layout: 'admin',
  middleware: 'admin'
})

const { user } = useAuth()

const handleImageError = (e) => {
  console.error('❌ Dashboard image failed to load:', e.target.src)
  // Fallback: tampilkan emoji jika gambar gagal
  e.target.style.display = 'none'
  e.target.parentElement.innerHTML = '<div class="text-9xl animate-pulse">🚌</div>'
}
</script>
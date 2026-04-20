<template>
  <div class="min-h-screen bg-gray-50 py-8">
    <div class="container mx-auto px-4 max-w-6xl">
      <!-- Header -->
      <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-xl shadow-xl p-8 text-white mb-8">
        <h1 class="text-3xl font-bold mb-2">Fasilitas & Kelas Bus</h1>
        <p class="text-red-100">
          Nikmati berbagai fasilitas modern dan pilihan kelas yang sesuai dengan kebutuhan Anda
        </p>
      </div>

      <!-- Fasilitas Bus -->
      <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Fasilitas Bus</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg">
            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-gray-900 mb-1">AC & Ventilasi</h3>
              <p class="text-sm text-gray-600">Sistem AC berkualitas tinggi untuk perjalanan yang sejuk</p>
            </div>
          </div>

          <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg">
            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-gray-900 mb-1">TV & Entertainment</h3>
              <p class="text-sm text-gray-600">Hiburan selama perjalanan dengan TV dan audio system</p>
            </div>
          </div>

          <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg">
            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-gray-900 mb-1">USB Charging Port</h3>
              <p class="text-sm text-gray-600">Charging port di setiap kursi untuk gadget Anda</p>
            </div>
          </div>

          <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg">
            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9" />
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-gray-900 mb-1">Toilet & Wastafel</h3>
              <p class="text-sm text-gray-600">Toilet bersih dan terawat untuk kenyamanan perjalanan</p>
            </div>
          </div>

          <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg">
            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-gray-900 mb-1">WiFi Gratis</h3>
              <p class="text-sm text-gray-600">Internet gratis untuk browsing selama perjalanan</p>
            </div>
          </div>

          <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg">
            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-gray-900 mb-1">Bagasi Luas</h3>
              <p class="text-sm text-gray-600">Ruang bagasi yang luas dan aman untuk barang bawaan</p>
            </div>
          </div>

          <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg">
            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-gray-900 mb-1">Selimut & Bantal</h3>
              <p class="text-sm text-gray-600">Selimut dan bantal bersih untuk perjalanan malam</p>
            </div>
          </div>

          <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg">
            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-gray-900 mb-1">Reclining Seat</h3>
              <p class="text-sm text-gray-600">Kursi dapat direbahkan untuk kenyamanan maksimal</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Kelas Bus -->
      <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Kelas Bus</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <!-- Ekonomi -->
          <div class="border-2 border-gray-200 rounded-xl p-6 hover:border-red-600 transition">
            <div class="text-center mb-4">
              <h3 class="text-xl font-bold text-gray-900 mb-2">Ekonomi</h3>
              <div class="text-2xl font-bold text-red-600 mb-4">Rp 50.000 - 100.000</div>
            </div>
            <p class="text-gray-600 text-center leading-relaxed">
              Kelas ekonomi memberikan solusi perjalanan hemat dengan fasilitas standar yang nyaman untuk perjalanan Anda. Cocok untuk perjalanan jarak dekat hingga menengah.
            </p>
          </div>

          <!-- Executive -->
          <div class="border-2 border-red-600 rounded-xl p-6 bg-red-50">
            <div class="text-center mb-4">
              <div class="inline-block px-3 py-1 bg-red-600 text-white text-xs font-bold rounded-full mb-3">
                POPULER
              </div>
              <h3 class="text-xl font-bold text-gray-900 mb-2">Executive</h3>
              <div class="text-2xl font-bold text-red-600 mb-4">Rp 100.000 - 200.000</div>
            </div>
            <p class="text-gray-600 text-center leading-relaxed">
              Kelas executive menawarkan kenyamanan lebih dengan kursi yang lebih lebar, fasilitas entertainment, dan AC premium. Pilihan terbaik untuk perjalanan jarak jauh dengan harga terjangkau.
            </p>
          </div>

          <!-- Patas -->
          <div class="border-2 border-gray-200 rounded-xl p-6 hover:border-red-600 transition">
            <div class="text-center mb-4">
              <h3 class="text-xl font-bold text-gray-900 mb-2">Patas (VIP)</h3>
              <div class="text-2xl font-bold text-red-600 mb-4">Rp 200.000+</div>
            </div>
            <p class="text-gray-600 text-center leading-relaxed">
              Kelas VIP dengan layanan premium dan fasilitas terlengkap. Kursi super nyaman, ruang luas, dan pelayanan istimewa untuk pengalaman perjalanan yang tak terlupakan.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
definePageMeta({
  layout: 'default',
  middleware: 'auth'
})
</script>
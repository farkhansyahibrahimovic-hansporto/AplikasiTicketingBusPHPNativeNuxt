<template>
  <div>
    <!-- Hero Slider Section -->
    <section class="bg-red-600 text-white">
      <div class="container mx-auto px-4 py-16">
        <div class="relative max-w-6xl mx-auto">
          <transition name="fade" mode="out-in">
            <div :key="currentSlide" class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center min-h-[350px]">
              <div class="hidden lg:block">
                <div>
                   <h1 class="text-4xl font-bold mb-4 leading-tight truncate">{{ slides[currentSlide].title }}</h1>
                </div>
                <img 
                  :src="slides[currentSlide].image" 
                  :alt="slides[currentSlide].title" 
                  class="rounded-lg shadow-xl w-full h-80 object-contain bg-white p-4"
                />
              </div>
                <div>
               
                <p class="text-lg mb-8 text-red-50 leading-relaxed">{{ slides[currentSlide].description }}</p>
              </div>
            </div>
          </transition>

          <div class="flex justify-center gap-2 mt-8">
            <button
              v-for="(slide, index) in slides"
              :key="index"
              @click="currentSlide = index"
              class="w-3 h-3 rounded-full transition"
              :class="currentSlide === index ? 'bg-white' : 'bg-red-300'"
            ></button>
          </div>
        </div>
      </div>
    </section>

    <!-- Tentang Perusahaan -->
    <section class="py-20 bg-white/30">
      <div class="container mx-auto px-4 max-w-6xl">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-gray-900 mb-4">Tentang PT Angkutan ABC</h2>
          <p class="text-gray-600 max-w-3xl mx-auto">
            Melayani masyarakat Indonesia selama lebih dari 30 tahun dengan dedikasi penuh terhadap keselamatan, kenyamanan, dan kepuasan pelanggan.
          </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-16">
          <div>
            <img 
              :src="tentangImage" 
              alt="Tentang PT Angkutan ABC" 
              class="rounded-xl shadow-lg w-full h-96 object-contain bg-gray-100 p-6"
            />
          </div>
          <div>
            <h3 class="text-2xl font-bold text-red-600 mb-6">Komitmen Kami</h3>
            <p class="text-gray-700 mb-8 leading-relaxed">
              Kami berkomitmen memberikan layanan transportasi terbaik dengan mengutamakan keselamatan, ketepatan waktu, dan kenyamanan setiap penumpang. Setiap perjalanan adalah tanggung jawab kami untuk mengantarkan Anda dengan selamat ke tujuan.
            </p>
            
            <div class="space-y-5">
              <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
                  <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                  </svg>
                </div>
                <div>
                  <h4 class="font-bold text-gray-900 text-lg mb-1">Keselamatan Prioritas Utama</h4>
                  <p class="text-gray-600">Armada terawat secara berkala dan sopir berpengalaman dengan sertifikasi lengkap</p>
                </div>
              </div>

              <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
                  <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <div>
                  <h4 class="font-bold text-gray-900 text-lg mb-1">Tepat Waktu</h4>
                  <p class="text-gray-600">Jadwal keberangkatan pasti dan sistem tracking real-time untuk kenyamanan Anda</p>
                </div>
              </div>

              <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
                  <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <div>
                  <h4 class="font-bold text-gray-900 text-lg mb-1">Harga Terjangkau</h4>
                  <p class="text-gray-600">Tarif kompetitif dengan berbagai promo menarik sepanjang tahun</p>
                </div>
              </div>

              <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
                  <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <div>
                  <h4 class="font-bold text-gray-900 text-lg mb-1">Harga Terjangkau</h4>
                  <p class="text-gray-600">Tarif kompetitif dengan berbagai promo menarik sepanjang tahun</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Visi & Misi -->
    <section class="py-20 bg-gray-50">
      <div class="container mx-auto px-4 max-w-6xl">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-gray-900 mb-4">Visi & Misi Kami</h2>
          <p class="text-gray-600">Arah dan tujuan kami dalam melayani Anda</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <div class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-red-600">
            <div class="flex items-center gap-4 mb-6">
              <div class="w-16 h-16 bg-red-100 rounded-lg flex items-center justify-center">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
              </div>
              <h3 class="text-2xl font-bold text-gray-900">Visi Kami</h3>
            </div>
            <p class="text-gray-700 leading-relaxed">
              Menjadi perusahaan transportasi bus terkemuka di Indonesia yang dikenal dengan pelayanan berkualitas tinggi, armada modern dan terawat, serta komitmen yang kuat terhadap kepuasan dan keselamatan pelanggan di setiap perjalanan.
            </p>
          </div>

          <div class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-red-600">
            <div class="flex items-center gap-4 mb-6">
              <div class="w-16 h-16 bg-red-100 rounded-lg flex items-center justify-center">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
              </div>
              <h3 class="text-2xl font-bold text-gray-900">Misi Kami</h3>
            </div>
            <ul class="space-y-4">
              <li class="flex items-start gap-3 text-gray-700">
                <span class="text-red-600 font-bold mt-1">1.</span>
                <span>Memberikan layanan transportasi yang aman, nyaman, dan tepat waktu untuk setiap pelanggan</span>
              </li>
              <li class="flex items-start gap-3 text-gray-700">
                <span class="text-red-600 font-bold mt-1">2.</span>
                <span>Menjaga dan meningkatkan kepercayaan pelanggan melalui pelayanan terbaik dan profesional</span>
              </li>
              <li class="flex items-start gap-3 text-gray-700">
                <span class="text-red-600 font-bold mt-1">3.</span>
                <span>Terus berinovasi dalam teknologi dan sistem untuk kemudahan dan kenyamanan pelanggan</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- Mengapa Memilih Kami -->
    <section class="py-20 bg-white">
      <div class="container mx-auto px-4 max-w-6xl">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-gray-900 mb-96">Mengapa Memilih Kami?</h2>
          <p class="text-gray-600">Keunggulan yang membuat PT Angkutan ABC menjadi pilihan terbaik</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8"> 
          <div class="bg-gradient-to-br from-red-50 to-white rounded-xl p-8 shadow-lg hover:shadow-xl transition">
            <div class="w-16 h-16 bg-red-600 rounded-xl flex items-center justify-center mx-auto mb-6">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">Harga Terjangkau</h3>
            <p class="text-gray-600 text-center leading-relaxed">
              Tarif mulai dari Rp 50.000 dengan berbagai promo menarik sepanjang tahun. Hemat hingga 30% untuk perjalanan rutin Anda.
            </p>
          </div>

          <div class="bg-gradient-to-br from-red-50 to-white rounded-xl p-8 shadow-lg hover:shadow-xl transition">
            <div class="w-16 h-16 bg-red-600 rounded-xl flex items-center justify-center mx-auto mb-6">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">Armada Modern & Terawat</h3>
            <p class="text-gray-600 text-center leading-relaxed">
              50+ unit bus modern dengan fasilitas lengkap: AC, toilet, kursi reclining, charging port, dan WiFi untuk kenyamanan perjalanan Anda.
            </p>
          </div>

          <div class="bg-gradient-to-br from-red-50 to-white rounded-xl p-8 shadow-lg hover:shadow-xl transition">
            <div class="w-16 h-16 bg-red-600 rounded-xl flex items-center justify-center mx-auto mb-6">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">Pemesanan Online Mudah</h3>
            <p class="text-gray-600 text-center leading-relaxed">
              Pesan tiket kapan saja dan di mana saja melalui website kami. Proses cepat, aman, dengan berbagai metode pembayaran yang fleksibel.
            </p>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>
<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

// Import gambar
import brandImage from '~/assets/pelanggan/Brand-Assets.png'
import togetherImage from '~/assets/pelanggan/Together-Assets.png'
import travelImage from '~/assets/pelanggan/Travel-Assets.png'
import tentangImage from '~/assets/pelanggan/Tentang-Assets.png' // dipakai di kode lain
import gambarBaru from '~/assets/pelanggan/Gambar-Assets.jpg'

definePageMeta({
  layout: 'default',
})

const { user, isLoggedIn } = useAuth()

const currentSlide = ref(0)

const slides = [
  {
    title: 'Perjalanan Nyaman & Aman Antar Kota',
    description: 'PT Angkutan ABC melayani transportasi bus antar kota dengan standar keselamatan tinggi, pengemudi berpengalaman, dan harga yang terjangkau.',
    image: travelImage
  },
  {
    title: 'Armada Bus Modern & Terawat',
    description: 'Didukung lebih dari 5 unit bus terbaru yang rutin diservis, dilengkapi AC, kursi ergonomis, dan ruang bagasi luas.',
    image: togetherImage
  },
  {
    title: 'Pemesanan Tiket Online Cepat & Mudah',
    description: 'Pesan tiket bus secara online dalam hitungan menit, tanpa antre, tersedia 24 jam melalui website resmi kami.',
    image: brandImage
  },
  {
    title: 'Pemesanan Tiket Online Cepat & Mudah',
    description: 'Pesan tiket bus secara online dalam hitungan menit, tanpa antre, tersedia 24 jam melalui website resmi kami.',
    image: gambarBaru
  }
]

let slideInterval

onMounted(() => {
  const { checkAuth } = useAuth()
  checkAuth()
  
  slideInterval = setInterval(() => {
    currentSlide.value = (currentSlide.value + 1) % slides.length
  }, 5000)
})

onUnmounted(() => {
  if (slideInterval) {
    clearInterval(slideInterval)
  }
})
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.5s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>

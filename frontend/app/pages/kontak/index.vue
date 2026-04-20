<!-- FILE: pages/bantuan/index.vue -->
<template>
  <div class="min-h-screen bg-gray-50 py-8">
    <div class="container mx-auto px-4 max-w-6xl">
      <!-- Header -->
      <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-xl shadow-xl p-8 text-white mb-8">
        <h1 class="text-3xl font-bold mb-2">Pusat Bantuan</h1>
        <p class="text-red-100">
          Hubungi kami untuk pertanyaan, keluhan, atau bantuan terkait layanan kami
        </p>
      </div>

      <!-- Contact Information -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
        <!-- Customer Service -->
        <div class="bg-white rounded-xl shadow-lg p-6">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
              </svg>
            </div>
            <h2 class="text-xl font-bold text-gray-900">Customer Service</h2>
          </div>
          
          <div class="space-y-4">
            <div class="flex items-start gap-3">
              <svg class="w-5 h-5 text-gray-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
              </svg>
              <div>
                <p class="text-sm text-gray-500">Telepon</p>
                <a href="tel:08001234567" class="text-lg font-semibold text-red-600 hover:text-red-700">0800-1234-567</a>
                <p class="text-xs text-gray-500 mt-1">Senin - Minggu: 06:00 - 22:00 WIB</p>
              </div>
            </div>

            <div class="flex items-start gap-3">
              <svg class="w-5 h-5 text-gray-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
              </svg>
              <div>
                <p class="text-sm text-gray-500">WhatsApp</p>
                <a href="https://wa.me/628001234567" target="_blank" class="text-lg font-semibold text-red-600 hover:text-red-700">+62 800-1234-567</a>
                <p class="text-xs text-gray-500 mt-1">Respon cepat 24/7</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Email & Social Media -->
        <div class="bg-white rounded-xl shadow-lg p-6">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
            </div>
            <h2 class="text-xl font-bold text-gray-900">Email & Media Sosial</h2>
          </div>
          
          <div class="space-y-4">
            <div class="flex items-start gap-3">
              <svg class="w-5 h-5 text-gray-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
              <div>
                <p class="text-sm text-gray-500">Email</p>
                <a href="mailto:cs@angkutanabc.com" class="text-lg font-semibold text-red-600 hover:text-red-700">cs@angkutanabc.com</a>
                <p class="text-xs text-gray-500 mt-1">Respon dalam 1x24 jam</p>
              </div>
            </div>

            <div class="flex items-start gap-3">
              <svg class="w-5 h-5 text-gray-400 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
              </svg>
              <div>
                <p class="text-sm text-gray-500">Instagram</p>
                <a href="https://instagram.com/angkutanabc" target="_blank" class="text-lg font-semibold text-red-600 hover:text-red-700">@angkutanabc</a>
              </div>
            </div>

            <div class="flex items-start gap-3">
              <svg class="w-5 h-5 text-gray-400 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
              </svg>
              <div>
                <p class="text-sm text-gray-500">Facebook</p>
                <a href="https://facebook.com/angkutanabc" target="_blank" class="text-lg font-semibold text-red-600 hover:text-red-700">PT Angkutan ABC</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Office Location -->
      <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
        <div class="flex items-center gap-3 mb-6">
          <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
          </div>
          <h2 class="text-xl font-bold text-gray-900">Kantor Pusat</h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <h3 class="font-semibold text-gray-900 mb-2">Alamat</h3>
            <p class="text-gray-600 leading-relaxed">
              Jl. Raya Transportasi No. 123<br />
              Jakarta Pusat, DKI Jakarta 10110<br />
              Indonesia
            </p>
          </div>
          <div>
            <h3 class="font-semibold text-gray-900 mb-2">Jam Operasional</h3>
            <p class="text-gray-600 leading-relaxed">
              Senin - Jumat: 24 Jam<br />
              Sabtu: 24 Jam<br />
              Minggu & Libur: 24 Jam
            </p>
          </div>
        </div>
      </div>

      <!-- FAQ Section -->
      <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Pertanyaan yang Sering Diajukan</h2>
        
        <div class="space-y-4">
          <div class="border-b border-gray-200 pb-4">
            <h3 class="font-semibold text-gray-900 mb-2">Bagaimana cara memesan tiket?</h3>
            <p class="text-gray-600 text-sm">
              Anda dapat memesan tiket melalui website kami dengan login terlebih dahulu, pilih jadwal yang tersedia, lalu lakukan pembayaran sesuai instruksi.
            </p>
          </div>

          <div class="border-b border-gray-200 pb-4">
            <h3 class="font-semibold text-gray-900 mb-2">Apakah bisa membatalkan tiket?</h3>
            <p class="text-gray-600 text-sm">
              Pembatalan tiket dapat dilakukan maksimal 24 jam sebelum keberangkatan dengan menghubungi customer service kami. Biaya pembatalan akan dikenakan sesuai ketentuan yang berlaku.
            </p>
          </div>

          <div class="border-b border-gray-200 pb-4">
            <h3 class="font-semibold text-gray-900 mb-2">Bagaimana jika terlambat keberangkatan?</h3>
            <p class="text-gray-600 text-sm">
              Kami menyarankan Anda tiba di terminal minimal 30 menit sebelum keberangkatan. Jika terlambat, tiket hangus dan tidak dapat direfund.
            </p>
          </div>

          <div class="border-b border-gray-200 pb-4">
            <h3 class="font-semibold text-gray-900 mb-2">Apakah ada batasan bagasi?</h3>
            <p class="text-gray-600 text-sm">
              Setiap penumpang dapat membawa 1 bagasi besar (maksimal 20kg) dan 1 tas kecil untuk dibawa ke dalam bus secara gratis.
            </p>
          </div>

          <div class="pb-4">
            <h3 class="font-semibold text-gray-900 mb-2">Metode pembayaran apa saja yang tersedia?</h3>
            <p class="text-gray-600 text-sm">
              Kami menerima pembayaran melalui transfer bank, e-wallet, dan kartu kredit/debit. Detail lengkap akan ditampilkan pada saat proses checkout.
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
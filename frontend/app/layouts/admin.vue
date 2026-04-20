<template>
  <div class="bg-gray-50">
    <!-- Top Navbar -->
    <nav class="bg-gradient-to-r from-red-600 to-red-700 text-white shadow-lg fixed top-0 left-0 right-0 z-50">
      <div class="flex items-center justify-between px-6 py-4">
        <!-- Menu Toggle & Brand -->
        <div class="flex items-center gap-4">
          <button 
            @click="toggleSidebar" 
            class="lg:hidden p-2 hover:bg-red-700 rounded transition"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
          </button>
          <div class="hidden lg:block">
            <h1 class="text-xl font-bold">PT Angkutan ABC</h1>
            <p class="text-xs text-red-100">Admin Panel</p>
          </div>
        </div>

        <!-- Right Menu -->
        <div class="flex items-center gap-4">
          <!-- Logout Button -->
          <button 
            @click="handleLogout"
            class="flex items-center gap-2 px-4 py-2 bg-red-800 hover:bg-red-900 rounded-lg transition"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>
            <span class="text-sm font-semibold hidden sm:block">Logout</span>
          </button>
        </div>
      </div>
    </nav>

    <!-- Sidebar -->
    <aside 
      id="sidebar" 
      :class="[
        'fixed left-0 top-0 h-full w-64 bg-white shadow-2xl transition-transform duration-300 z-40 pt-20',
        isSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
      ]"
    >
      <!-- Logo Section -->
      <div class="p-6 border-b border-gray-200">
        <div class="flex items-center gap-3">
          <img 
            :src="logoImage" 
            alt="Logo" 
            class="w-12 h-12 object-contain rounded-full"
            @error="handleImageError"
          >
          <div>
            <h2 class="font-bold text-gray-800 text-sm">PT Angkutan ABC</h2>
            <p class="text-xs text-gray-500">#TransportApproaches</p>
          </div>
        </div>
      </div>

      <!-- Navigation Menu -->
      <nav class="p-4 overflow-y-auto h-[calc(100vh-180px)]">
        <ul class="space-y-1">
          <!-- Dashboard -->
          <li>
            <NuxtLink 
              to="/admin" 
              class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-red-50 hover:text-red-600 rounded-lg transition group"
              :class="{ 'sidebar-active': isActive('/admin') }"
              @click="closeSidebarOnMobile"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
              </svg>
              <span class="font-medium">Dashboard</span>
            </NuxtLink>
          </li>

          <!-- Kelola Pengguna -->
          <li>
            <NuxtLink 
              to="/admin/users" 
              class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-red-50 hover:text-red-600 rounded-lg transition group"
              :class="{ 'sidebar-active': isActive('/admin/users') }"
              @click="closeSidebarOnMobile"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
              </svg>
              <span class="font-medium">Kelola Pengguna</span>
            </NuxtLink>
          </li>

          <!-- Divider -->
          <li class="pt-4 pb-2">
            <p class="px-4 text-xs font-semibold text-gray-400 uppercase">Kelola Data</p>
          </li>

          <!-- Kelola Kelas Bus -->
          <li>
            <NuxtLink 
              to="/admin/bus_kelas" 
              class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-red-50 hover:text-red-600 rounded-lg transition group"
              :class="{ 'sidebar-active': isActiveExact('/admin/bus_kelas') }"
              @click="closeSidebarOnMobile"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
              </svg>
              <span class="font-medium">Kelas Bus</span>
            </NuxtLink>
          </li>

          <!-- Kelola Bus -->
          <li>
            <NuxtLink 
              to="/admin/bus" 
              class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-red-50 hover:text-red-600 rounded-lg transition group"
              :class="{ 'sidebar-active': isActiveExact('/admin/bus') }"
              @click="closeSidebarOnMobile"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"></path>
              </svg>
              <span class="font-medium">Data Bus</span>
            </NuxtLink>
          </li>

          <!-- Kelola Rute -->
          <li>
            <NuxtLink 
              to="/admin/rute" 
              class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-red-50 hover:text-red-600 rounded-lg transition group"
              :class="{ 'sidebar-active': isActiveExact('/admin/rute') }"
              @click="closeSidebarOnMobile"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
              </svg>
              <span class="font-medium">Rute Perjalanan</span>
            </NuxtLink>
          </li>

          <!-- Kelola Jadwal -->
          <li>
            <NuxtLink 
              to="/admin/jadwal" 
              class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-red-50 hover:text-red-600 rounded-lg transition group"
              :class="{ 'sidebar-active': isActiveExact('/admin/jadwal') }"
              @click="closeSidebarOnMobile"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
              <span class="font-medium">Jadwal Keberangkatan</span>
            </NuxtLink>
          </li>

          <!-- Divider -->
          <li class="pt-4 pb-2">
            <p class="px-4 text-xs font-semibold text-gray-400 uppercase">Transaksi</p>
          </li>

          <!-- Pemesanan Tiket -->
          <li>
            <NuxtLink 
              to="/admin/pesanan" 
              class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-red-50 hover:text-red-600 rounded-lg transition group"
              :class="{ 'sidebar-active': isActiveExact('/admin/pesanan') }"
              @click="closeSidebarOnMobile"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
              </svg>
              <span class="font-medium">Pemesanan Tiket</span>
            </NuxtLink>
          </li>

          <!-- Pembayaran -->
          <li>
            <NuxtLink 
              to="/admin/pembayaran" 
              class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-red-50 hover:text-red-600 rounded-lg transition group"
              :class="{ 'sidebar-active': isActiveExact('/admin/pembayaran') }"
              @click="closeSidebarOnMobile"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
              </svg>
              <span class="font-medium">Pembayaran</span>
            </NuxtLink>
          </li>

          <!-- Kelola Tiket -->
          <li>
            <NuxtLink 
              to="/admin/tiket" 
              class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-red-50 hover:text-red-600 rounded-lg transition group"
              :class="{ 'sidebar-active': isActiveExact('/admin/tiket') }"
              @click="closeSidebarOnMobile"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
              <span class="font-medium">Kelola Tiket</span>
            </NuxtLink>
          </li>
        </ul>
      </nav>
    </aside>

    <!-- Overlay for mobile -->
    <div 
      v-if="isSidebarOpen"
      class="fixed inset-0 bg-black bg-opacity-50 z-30 lg:hidden" 
      @click="toggleSidebar"
    ></div>

    <!-- Main Content Area -->
    <main class="lg:ml-64 pt-20 min-h-screen flex flex-col">
      <div class="p-6 flex-grow">
        <slot />
      </div>
      
      <!-- Footer -->
      <footer class="bg-white border-t border-gray-200 py-6 px-6 mt-12">
        <div class="text-center text-sm text-gray-600">
          © <span class="font-semibold text-red-600">PT Angkutan ABC</span>. All rights reserved.
        </div>
      </footer>
    </main>
  </div>
</template>

<script setup>
import logoImage from '~/assets/admin/Logo-Admin-Assets.jpg'

const { user, logout } = useAuth()
const router = useRouter()
const route = useRoute()

const isSidebarOpen = ref(false)

const toggleSidebar = () => {
  isSidebarOpen.value = !isSidebarOpen.value
}

const closeSidebarOnMobile = () => {
  // Close sidebar on mobile after clicking menu
  if (window.innerWidth < 1024) {
    isSidebarOpen.value = false
  }
}

const isActive = (path) => {
  if (path === '/admin') {
    return route.path === path
  }
  return route.path.startsWith(path)
}

// Function untuk exact match (menghindari konflik bus vs bus_kelas)
const isActiveExact = (path) => {
  // Untuk halaman index
  if (route.path === path) return true
  
  // Untuk halaman dengan sub-routes (create, edit, detail)
  // Misal: /admin/bus/create, /admin/bus/edit-1 akan match dengan /admin/bus
  // Tapi /admin/bus_kelas/create TIDAK akan match dengan /admin/bus
  const pathSegments = path.split('/')
  const routeSegments = route.path.split('/')
  
  // Pastikan panjang path sama atau route lebih panjang (untuk sub-routes)
  if (routeSegments.length < pathSegments.length) return false
  
  // Check setiap segment
  for (let i = 0; i < pathSegments.length; i++) {
    if (pathSegments[i] !== routeSegments[i]) return false
  }
  
  return true
}

const handleLogout = async () => {
  const result = await logout()
  if (result.success) {
    await navigateTo('/admin/login')
  }
}

const handleImageError = (e) => {
  console.error('❌ Logo failed to load:', e.target.src)
  // Fallback: tampilkan emoji jika gambar gagal
  e.target.style.display = 'none'
  e.target.parentElement.innerHTML = '<div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center"><span class="text-2xl">🚌</span></div>'
}
</script>

<style scoped>
.sidebar-active {
  background: linear-gradient(to right, #dc2626, #b91c1c);
  color: white;
  border-left: 4px solid white;
}
</style>
<template>
  <div class="min-h-screen bg-white flex flex-col">
    <!-- Navbar -->
    <nav class="bg-white shadow-sm border-b border-gray-200 fixed top-0 left-0 right-0 z-50">
      <div class="container mx-auto px-4">
        <div class="flex items-center justify-between h-16">
          <!-- Logo -->
          <NuxtLink to="/" class="flex items-center gap-3">
            <img
              src="/assets/pelanggan/Logo-Assets.jpg"
              alt="Logo PT Angkutan ABC"
              class="h-10 w-10 object-cover rounded-full"
            />
            <span class="text-xl font-bold text-red-600">
              PT Angkutan ABC
            </span>
          </NuxtLink>

          <!-- Navigation -->
          <div class="flex items-center gap-2">
           <!-- ✅ SUDAH LOGIN -->
<template v-if="isLoggedIn">
  <NuxtLink
    to="/jadwal"
    class="px-4 py-2 text-gray-700 hover:bg-gray-100 hover:text-red-600 rounded-md font-medium transition-colors"
    :class="{ 'nav-active': isActive('/jadwal') }"
  >
    Jadwal
  </NuxtLink>

  <NuxtLink
    to="/pesanan"
    class="px-4 py-2 text-gray-700 hover:bg-gray-100 hover:text-red-600 rounded-md font-medium transition-colors"
    :class="{ 'nav-active': isActive('/pesanan') }"
  >
    Pesanan Saya
  </NuxtLink>

  <NuxtLink
    to="/fasilitas"
    class="px-4 py-2 text-gray-700 hover:bg-gray-100 hover:text-red-600 rounded-md font-medium transition-colors"
    :class="{ 'nav-active': isActive('/fasilitas') }"
  >
    Fasilitas
  </NuxtLink>

  <NuxtLink
    to="/kontak"
    class="px-4 py-2 text-gray-700 hover:bg-gray-100 hover:text-red-600 rounded-md font-medium transition-colors"
    :class="{ 'nav-active': isActive('/bantuan') }"
  >
    Kontak
  </NuxtLink>

   <span class="text-gray-700 font-medium border-l border-gray-300 pl-6 ml-4">
                {{ user?.nama }}
              </span>

  <!-- Logout -->
  <button
    @click="handleLogout"
    class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 font-medium transition-colors ml-2"
  >
    Logout
  </button>
</template>

            <!-- ❌ BELUM LOGIN (HANYA LOGIN & DAFTAR) -->
            <template v-else>
              <NuxtLink
                to="/login"
                class="px-4 py-2 text-gray-700 hover:bg-gray-100 hover:text-red-600 rounded-md font-medium transition-colors"
                :class="{ 'nav-active': isActive('/login') }"
              >
                Login
              </NuxtLink>

              <NuxtLink
                to="/register"
                class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 font-medium transition-colors"
              >
                Daftar
              </NuxtLink>
            </template>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 pt-16 pb-12">
      <slot />
    </main>

    <!-- Footer (Sederhana) -->
    <footer class="bg-white text-gray-600 border-t border-gray-200 fixed bottom-0 left-0 right-0 z-50">
      <div class="container mx-auto px-4 py-4 text-center text-sm">
        &copy; {{ new Date().getFullYear() }} PT Angkutan ABC. Hak Cipta Dilindungi.
      </div>
    </footer>
  </div>
</template>

<script setup>
const { user, isLoggedIn, logout } = useAuth()
const router = useRouter()
const route = useRoute()

const isActive = (path) => {
  return route.path.startsWith(path)
}

const handleLogout = async () => {
  const result = await logout()
  if (result.success) {
    router.push('/login')
  }
}
</script>

<style scoped>
.nav-active {
  background-color: #fee2e2; /* bg-red-100 */
  color: #dc2626; /* text-red-600 */
}
</style>
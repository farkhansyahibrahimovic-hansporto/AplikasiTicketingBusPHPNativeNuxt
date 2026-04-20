<template>
  <div class="min-h-screen relative bg-red-50 p-4 md:p-6 overflow-hidden">
    <!-- Abstract Background Elements -->
    <div class="absolute inset-0">
      <div class="w-full h-full bg-gradient-to-tr from-red-100 via-red-200 to-red-300 opacity-50"></div>
      <div class="absolute -top-20 -left-20 w-96 h-96 bg-red-400 rounded-full opacity-30 mix-blend-multiply"></div>
      <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-red-500 rounded-full opacity-30 mix-blend-multiply"></div>
      <div class="absolute top-1/3 right-1/4 w-80 h-80 bg-red-300 rounded-full opacity-20 mix-blend-multiply"></div>
    </div>

    <div class="max-w-7xl mx-auto space-y-6 relative z-10">
      <!-- Header -->
      <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
          <div>
            <h1 class="text-3xl font-bold text-gray-800">Kelola Pengguna</h1>
            <p class="text-gray-500 mt-1">Manajemen data pelanggan sistem</p>
          </div>
          <div class="flex flex-wrap gap-2">
            <NuxtLink 
              to="/admin/users/create" 
              class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors shadow-md"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
              </svg>
              <span class="font-medium">Tambah Data</span>
            </NuxtLink>
          </div>
        </div>
      </div>

      <!-- Search Bar -->
      <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex gap-3">
          <div class="flex-1 relative">
            <input 
              v-model="searchQuery"
              type="text"
              placeholder="Cari nama atau email..."
              class="w-full px-4 py-2.5 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
              @keyup.enter="searchUsers"
            />
            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </div>
          <button 
            @click="searchUsers" 
            class="px-4 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md"
          >
            🔎︎
          </button>
          <button 
            @click="loadUsers" 
            class="px-4 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors shadow-md"
            title="Refresh Data"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
          </button>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-red-600"></div>
        <p class="text-gray-600 mt-4">Memuat data...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <svg class="w-16 h-16 text-red-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <p class="text-red-600 mb-4">{{ error }}</p>
        <button 
          @click="loadUsers" 
          class="px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md"
        >
          Coba Lagi
        </button>
      </div>

      <!-- Table -->
      <div v-else-if="users.length > 0" class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-red-600 text-white">
              <tr>
                <th class="px-6 py-4 text-center text-sm font-semibold">No</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Nama</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Email</th>
                <th class="px-6 py-4 text-center text-sm font-semibold">Role</th>
                <th class="px-6 py-4 text-center text-sm font-semibold">Total Pesanan</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Terdaftar</th>
                <th class="px-6 py-4 text-center text-sm font-semibold">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <tr v-for="(user, index) in users" :key="user.id" class="hover:bg-red-50 transition-colors">
                <td class="px-6 py-4 text-sm text-center font-medium text-gray-700">{{ index + 1 + ((currentPage - 1) * perPage) }}</td>
                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ user.nama }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ user.email }}</td>
                <td class="px-6 py-4 text-center">
                  <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                    {{ user.role }}
                  </span>
                </td>
                <td class="px-6 py-4 text-center">
                  <span 
                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium"
                    :class="user.order_count > 0 ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600'"
                  >
                    {{ user.order_count }}
                  </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ user.created_at_formatted }}</td>
                <td class="px-6 py-4">
                  <div class="flex gap-2 justify-center">
                    <button 
                      @click="showDetail(user.id)" 
                      class="p-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition-colors"
                      title="Detail"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                      </svg>
                    </button>

                    <NuxtLink 
                      :to="`/admin/users/edit/${user.id}`" 
                      class="p-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600 transition-colors"
                      title="Edit"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                      </svg>
                    </NuxtLink>
                    
                    <button 
                      @click="confirmDelete(user)" 
                      class="p-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors"
                      title="Hapus"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-600">
              Menampilkan {{ meta.count }} dari {{ meta.total }} data
            </div>
            <div class="flex gap-2">
              <button 
                @click="previousPage" 
                :disabled="currentPage === 1"
                class="px-3 py-2 rounded-lg border transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                :class="currentPage === 1 ? 'border-gray-200 text-gray-400 bg-white' : 'border-gray-300 text-gray-700 bg-white hover:bg-gray-50'"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
              </button>

              <span class="px-4 py-2 text-sm font-medium text-gray-700">
                Halaman {{ currentPage }} dari {{ totalPages }}
              </span>

              <button 
                @click="nextPage" 
                :disabled="currentPage >= totalPages"
                class="px-3 py-2 rounded-lg border transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                :class="currentPage >= totalPages ? 'border-gray-200 text-gray-400 bg-white' : 'border-gray-300 text-gray-700 bg-white hover:bg-gray-50'"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
        <p class="text-gray-600 mb-4">Belum ada data pelanggan</p>
        <NuxtLink 
          to="/admin/users/create" 
          class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          <span>Tambah Data</span>
        </NuxtLink>
      </div>

      <!-- Detail Modal -->
      <Teleport to="body">
        <div v-if="showDetailModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4" @click="closeDetailModal">
          <div class="bg-white rounded-xl p-6 max-w-2xl w-full shadow-2xl max-h-[90vh] overflow-y-auto" @click.stop>
            <div class="flex justify-between items-start mb-6">
              <h3 class="text-2xl font-bold text-gray-900">Detail Pengguna</h3>
              <button @click="closeDetailModal" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>

            <!-- Loading Detail -->
            <div v-if="loadingDetail" class="text-center py-8">
              <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-gray-200 border-t-red-600"></div>
              <p class="text-gray-600 mt-4">Memuat detail...</p>
            </div>

            <!-- Error Detail -->
            <div v-else-if="detailError" class="text-center py-8">
              <svg class="w-12 h-12 text-red-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <p class="text-red-600">{{ detailError }}</p>
            </div>

            <!-- Detail Content -->
            <div v-else-if="userDetail" class="space-y-6">
              <!-- Info Utama -->
              <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-lg p-6">
                <div class="flex items-center gap-4 mb-4">
                  <div class="w-16 h-16 bg-red-600 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                    {{ userDetail.nama.charAt(0).toUpperCase() }}
                  </div>
                  <div>
                    <h4 class="text-xl font-bold text-gray-800">{{ userDetail.nama }}</h4>
                    <p class="text-gray-600">{{ userDetail.email }}</p>
                  </div>
                </div>
                <div class="flex gap-2">
                  <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-700">
                    {{ userDetail.role }}
                  </span>
                  <span 
                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium"
                    :class="userDetail.order_count > 0 ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600'"
                  >
                    {{ userDetail.order_count }} Pesanan
                  </span>
                </div>
              </div>

              <!-- Informasi Detail -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-gray-50 rounded-lg p-4">
                  <p class="text-sm text-gray-600 mb-1">ID Pengguna</p>
                  <p class="text-lg font-semibold text-gray-800">#{{ userDetail.id }}</p>
                </div>
                
                <div class="bg-gray-50 rounded-lg p-4">
                  <p class="text-sm text-gray-600 mb-1">Tanggal Terdaftar</p>
                  <p class="text-lg font-semibold text-gray-800">{{ userDetail.created_at_formatted }}</p>
                </div>
                
                <div class="bg-gray-50 rounded-lg p-4">
                  <p class="text-sm text-gray-600 mb-1">Email</p>
                  <p class="text-lg font-semibold text-gray-800 break-all">{{ userDetail.email }}</p>
                </div>
                
                <div class="bg-gray-50 rounded-lg p-4">
                  <p class="text-sm text-gray-600 mb-1">Total Pesanan</p>
                  <p class="text-lg font-semibold text-gray-800">{{ userDetail.order_count }} pesanan</p>
                </div>
              </div>

              <!-- Aksi -->
              <div class="flex gap-3 justify-end pt-4 border-t">
                <button 
                  @click="closeDetailModal" 
                  class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium"
                >
                  Tutup
                </button>
                <NuxtLink 
                  :to="`/admin/users/edit/${userDetail.id}`"
                  class="px-5 py-2.5 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors font-medium shadow-md"
                >
                  Edit Data
                </NuxtLink>
              </div>
            </div>
          </div>
        </div>
      </Teleport>

      <!-- Delete Confirmation Modal -->
      <Teleport to="body">
        <div v-if="showDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4" @click="closeDeleteModal">
          <div class="bg-white rounded-xl p-6 max-w-md w-full shadow-2xl" @click.stop>
            <div class="text-center">
              <div class="w-12 h-12 rounded-full bg-red-100 mx-auto mb-4 flex items-center justify-center">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
              </div>
              <h3 class="text-xl font-bold text-gray-900 mb-2">Konfirmasi Hapus</h3>
              <p class="text-gray-600 mb-2">Apakah Anda yakin ingin menghapus pengguna berikut?</p>
              
              <div class="bg-gray-50 rounded-lg p-4 mb-4">
                <div class="space-y-2">
                  <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Nama:</span>
                    <span class="font-semibold text-gray-800">{{ selectedUser?.nama }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Email:</span>
                    <span class="font-semibold text-gray-800">{{ selectedUser?.email }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Total Pesanan:</span>
                    <span class="font-semibold text-gray-800">{{ selectedUser?.order_count }} pesanan</span>
                  </div>
                </div>
              </div>
              
              <div v-if="selectedUser?.order_count > 0" class="bg-yellow-50 border-l-4 border-yellow-500 p-3 rounded mb-4">
                <div class="flex gap-2">
                  <svg class="w-5 h-5 text-yellow-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                  </svg>
                  <div class="text-sm text-yellow-800 text-left">
                    <span class="font-semibold">Perhatian:</span> User ini memiliki {{ selectedUser.order_count }} riwayat pesanan. Penghapusan mungkin tidak diizinkan.
                  </div>
                </div>
              </div>
              
              <p class="text-sm text-red-600 font-medium mb-6">Tindakan ini tidak dapat dibatalkan!</p>
              
              <div class="flex gap-3 justify-center">
                <button 
                  @click="closeDeleteModal" 
                  class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium"
                >
                  Batal
                </button>
                <button 
                  @click="deleteUser" 
                  :disabled="deleting"
                  class="px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  {{ deleting ? 'Menghapus...' : 'Hapus' }}
                </button>
              </div>
            </div>
          </div>
        </div>
      </Teleport>
    </div>

    <!-- Toast Notification Container -->
    <Teleport to="body">
      <div class="fixed top-4 right-4 z-[9999] space-y-3 max-w-md">
        <TransitionGroup name="toast">
          <div
            v-for="toast in toasts"
            :key="toast.id"
            class="toast-item rounded-xl shadow-2xl overflow-hidden backdrop-blur-sm border-2"
            :class="getToastClass(toast.type)"
          >
            <div class="relative p-4 pr-12">
              <!-- Background Pattern -->
              <div class="absolute inset-0 opacity-5">
                <div class="absolute inset-0" :class="getPatternClass(toast.type)"></div>
              </div>

              <!-- Content -->
              <div class="relative flex items-start gap-3">
                <!-- Icon -->
                <div 
                  class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center animate-bounce-in"
                  :class="getIconBgClass(toast.type)"
                >
                  <svg 
                    v-if="toast.type === 'success'" 
                    class="w-6 h-6 text-white" 
                    fill="none" 
                    stroke="currentColor" 
                    viewBox="0 0 24 24"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                  </svg>
                  
                  <svg 
                    v-else-if="toast.type === 'error'" 
                    class="w-6 h-6 text-white" 
                    fill="none" 
                    stroke="currentColor" 
                    viewBox="0 0 24 24"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                  
                  <svg 
                    v-else-if="toast.type === 'warning'" 
                    class="w-6 h-6 text-white" 
                    fill="none" 
                    stroke="currentColor" 
                    viewBox="0 0 24 24"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                  </svg>
                  
                  <svg 
                    v-else 
                    class="w-6 h-6 text-white" 
                    fill="none" 
                    stroke="currentColor" 
                    viewBox="0 0 24 24"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>

                <!-- Message -->
                <div class="flex-1 pt-1">
                  <p class="font-bold text-gray-900 mb-0.5" :class="getTitleClass(toast.type)">
                    {{ toast.title }}
                  </p>
                  <p class="text-sm text-gray-700 leading-relaxed">
                    {{ toast.message }}
                  </p>
                </div>
              </div>

              <!-- Close Button -->
              <button
                @click="removeToast(toast.id)"
                class="absolute top-3 right-3 text-gray-400 hover:text-gray-700 transition-colors"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>

              <!-- Progress Bar -->
              <div class="absolute bottom-0 left-0 right-0 h-1 bg-black bg-opacity-10">
                <div 
                  class="h-full transition-all duration-100 ease-linear"
                  :class="getProgressClass(toast.type)"
                  :style="{ width: `${toast.progress}%` }"
                ></div>
              </div>
            </div>
          </div>
        </TransitionGroup>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'

definePageMeta({
  layout: 'admin',
  middleware: 'admin'
})

const api = useApi()

// State
const users = ref([])
const loading = ref(false)
const error = ref(null)
const searchQuery = ref('')
const currentPage = ref(1)
const perPage = ref(10)
const meta = ref({
  total: 0,
  count: 0,
  limit: 10,
  offset: 0
})

// Detail modal
const showDetailModal = ref(false)
const userDetail = ref(null)
const loadingDetail = ref(false)
const detailError = ref(null)

// Delete modal
const showDeleteModal = ref(false)
const selectedUser = ref(null)
const deleting = ref(false)

// Toast notifications
const toasts = ref([])
let toastIdCounter = 0

// Computed
const totalPages = computed(() => {
  return Math.ceil(meta.value.total / perPage.value) || 1
})

// Toast Methods
const showToast = (type, title, message, duration = 5000) => {
  const id = ++toastIdCounter
  const toast = {
    id,
    type,
    title,
    message,
    progress: 100,
    intervalId: null
  }

  toasts.value.push(toast)

  // Animate progress bar
  const step = 100 / (duration / 100)
  toast.intervalId = setInterval(() => {
    toast.progress -= step
    if (toast.progress <= 0) {
      removeToast(id)
    }
  }, 100)

  // Auto remove after duration
  setTimeout(() => {
    removeToast(id)
  }, duration)
}

const removeToast = (id) => {
  const index = toasts.value.findIndex(t => t.id === id)
  if (index !== -1) {
    const toast = toasts.value[index]
    if (toast.intervalId) {
      clearInterval(toast.intervalId)
    }
    toasts.value.splice(index, 1)
  }
}

const getToastClass = (type) => {
  switch (type) {
    case 'success':
      return 'bg-gradient-to-br from-emerald-50 to-green-100 border-emerald-300'
    case 'error':
      return 'bg-gradient-to-br from-red-50 to-rose-100 border-red-300'
    case 'warning':
      return 'bg-gradient-to-br from-amber-50 to-yellow-100 border-amber-300'
    default:
      return 'bg-gradient-to-br from-blue-50 to-cyan-100 border-blue-300'
  }
}

const getIconBgClass = (type) => {
  switch (type) {
    case 'success':
      return 'bg-gradient-to-br from-emerald-500 to-green-600'
    case 'error':
      return 'bg-gradient-to-br from-red-500 to-rose-600'
    case 'warning':
      return 'bg-gradient-to-br from-amber-500 to-yellow-600'
    default:
      return 'bg-gradient-to-br from-blue-500 to-cyan-600'
  }
}

const getProgressClass = (type) => {
  switch (type) {
    case 'success':
      return 'bg-gradient-to-r from-emerald-500 to-green-600'
    case 'error':
      return 'bg-gradient-to-r from-red-500 to-rose-600'
    case 'warning':
      return 'bg-gradient-to-r from-amber-500 to-yellow-600'
    default:
      return 'bg-gradient-to-r from-blue-500 to-cyan-600'
  }
}

const getPatternClass = (type) => {
  switch (type) {
    case 'success':
      return 'bg-[radial-gradient(circle_at_50%_50%,_rgba(16,185,129,0.3)_0%,_transparent_50%)]'
    case 'error':
      return 'bg-[radial-gradient(circle_at_50%_50%,_rgba(239,68,68,0.3)_0%,_transparent_50%)]'
    case 'warning':
      return 'bg-[radial-gradient(circle_at_50%_50%,_rgba(245,158,11,0.3)_0%,_transparent_50%)]'
    default:
      return 'bg-[radial-gradient(circle_at_50%_50%,_rgba(59,130,246,0.3)_0%,_transparent_50%)]'
  }
}

const getTitleClass = (type) => {
  switch (type) {
    case 'success':
      return 'text-emerald-900'
    case 'error':
      return 'text-red-900'
    case 'warning':
      return 'text-amber-900'
    default:
      return 'text-blue-900'
  }
}

// Methods
const loadUsers = async () => {
  loading.value = true
  error.value = null
  
  try {
    const offset = (currentPage.value - 1) * perPage.value
    const params = new URLSearchParams({
      limit: perPage.value.toString(),
      offset: offset.toString()
    })
    
    if (searchQuery.value) {
      params.append('search', searchQuery.value)
    }
    
    const response = await api.get(`/users/list.php?${params}`)
    
    if (response.success) {
      users.value = response.data || []
      meta.value = response.meta || { total: 0, count: 0, limit: 10, offset: 0 }
    } else {
      error.value = response.message || 'Gagal memuat data'
      showToast('error', 'Gagal Memuat Data', error.value)
    }
  } catch (err) {
    console.error('Error loading users:', err)
    error.value = err.message || 'Terjadi kesalahan saat memuat data'
    showToast('error', 'Error', error.value)
  } finally {
    loading.value = false
  }
}

const showDetail = async (userId) => {
  showDetailModal.value = true
  loadingDetail.value = true
  detailError.value = null
  userDetail.value = null
  
  try {
    const response = await api.get(`/users/get.php?id=${userId}`)
    
    if (response.success) {
      userDetail.value = response.data
    } else {
      detailError.value = response.message || 'Gagal memuat detail user'
      showToast('error', 'Gagal', detailError.value)
    }
  } catch (err) {
    console.error('Error loading user detail:', err)
    detailError.value = err.message || 'Terjadi kesalahan saat memuat detail'
    showToast('error', 'Error', detailError.value)
  } finally {
    loadingDetail.value = false
  }
}

const closeDetailModal = () => {
  showDetailModal.value = false
  userDetail.value = null
  detailError.value = null
}

const searchUsers = () => {
  currentPage.value = 1
  loadUsers()
}

const previousPage = () => {
  if (currentPage.value > 1) {
    currentPage.value--
    loadUsers()
  }
}

const nextPage = () => {
  if (currentPage.value < totalPages.value) {
    currentPage.value++
    loadUsers()
  }
}

const confirmDelete = (item) => {
  selectedUser.value = item
  showDeleteModal.value = true
}

const closeDeleteModal = () => {
  showDeleteModal.value = false
  selectedUser.value = null
}

const deleteUser = async () => {
  if (!selectedUser.value) return
  
  deleting.value = true
  
  try {
    const response = await api.delete(`/users/delete.php?id=${selectedUser.value.id}`)
    
    if (response.success) {
      showToast('success', 'Berhasil', `User ${selectedUser.value.nama} berhasil dihapus`)
      closeDeleteModal()
      loadUsers()
    } else {
      showToast('error', 'Gagal', response.message || 'Terjadi kesalahan saat menghapus user')
    }
  } catch (err) {
    console.error('Error deleting user:', err)
    showToast('error', 'Error', err.message || 'Terjadi kesalahan saat menghapus user')
  } finally {
    deleting.value = false
  }
}

// Lifecycle
onMounted(() => {
  loadUsers()
})
</script>

<style scoped>
/* Toast Animations */
.toast-enter-active {
  animation: slideInRight 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.toast-leave-active {
  animation: slideOutRight 0.3s ease-in;
}

@keyframes slideInRight {
  from {
    transform: translateX(400px);
    opacity: 0;
  }
  to {
    transform: translateX(0);
    opacity: 1;
  }
}

@keyframes slideOutRight {
  from {
    transform: translateX(0);
    opacity: 1;
  }
  to {
    transform: translateX(400px);
    opacity: 0;
  }
}

@keyframes bounce-in {
  0% {
    transform: scale(0);
    opacity: 0;
  }
  50% {
    transform: scale(1.2);
  }
  100% {
    transform: scale(1);
    opacity: 1;
  }
}

.animate-bounce-in {
  animation: bounce-in 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.toast-item {
  min-width: 320px;
  max-width: 450px;
}
</style>
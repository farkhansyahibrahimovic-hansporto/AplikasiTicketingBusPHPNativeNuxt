<template>
  <div class="min-h-screen relative bg-red-50 p-4 md:p-6 overflow-hidden">
    <!-- Abstract Background -->
    <div class="absolute inset-0">
      <div class="w-full h-full bg-gradient-to-tr from-red-100 via-red-200 to-red-300 opacity-50"></div>
      <div class="absolute -top-20 -left-20 w-96 h-96 bg-red-400 rounded-full opacity-30 mix-blend-multiply"></div>
      <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-red-500 rounded-full opacity-30 mix-blend-multiply"></div>
    </div>

    <div class="max-w-4xl mx-auto space-y-6 relative z-10">
      <!-- Header -->
      <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center gap-4">
          <NuxtLink 
            to="/admin/rute" 
            class="p-2 hover:bg-gray-100 rounded-lg transition-colors"
          >
            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
          </NuxtLink>
          <div class="flex-1">
            <h1 class="text-3xl font-bold text-gray-800">Import Data Rute</h1>
            <p class="text-gray-500 mt-1">Upload file Excel untuk import data rute secara massal</p>
          </div>
        </div>
      </div>

      <!-- Instructions -->
      <div class="bg-blue-50 rounded-xl p-6 border border-blue-100">
        <div class="flex gap-4">
          <div class="flex-shrink-0">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <div class="flex-1">
            <h3 class="font-bold text-blue-900 mb-2">📋 Panduan Import:</h3>
            <ul class="space-y-1 text-sm text-blue-800">
              <li>• File harus dalam format Excel (.xlsx atau .xls)</li>
              <li>• Kolom yang diperlukan: <strong>Kota Asal</strong>, <strong>Kota Tujuan</strong>, <strong>Jarak KM</strong>, <strong>Harga Dasar</strong></li>
              <li>• Pastikan Kota Asal dan Kota Tujuan tidak sama</li>
              <li>• Jarak KM dan Harga Dasar harus berupa angka positif</li>
              <li>• Rute yang sudah ada di database tidak akan diimport ulang</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Template Download -->
      <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <h3 class="font-bold text-gray-800 mb-4">📄 Download Template</h3>
        <p class="text-sm text-gray-600 mb-4">
          Download template Excel untuk memudahkan proses import data rute
        </p>
        <button 
          @click="downloadTemplate"
          class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors shadow-md"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <span class="font-medium">Download Template Excel</span>
        </button>
      </div>

      <!-- Upload Form -->
      <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <h3 class="font-bold text-gray-800 mb-4">📤 Upload File Excel</h3>
        
        <div class="space-y-4">
          <!-- File Upload Area -->
          <div 
            @dragover.prevent="isDragging = true"
            @dragleave.prevent="isDragging = false"
            @drop.prevent="handleDrop"
            :class="[
              'border-2 border-dashed rounded-xl p-8 text-center transition-colors cursor-pointer',
              isDragging ? 'border-red-500 bg-red-50' : 'border-gray-300 hover:border-red-400 hover:bg-red-50'
            ]"
            @click="$refs.fileInput.click()"
          >
            <input 
              ref="fileInput"
              type="file"
              accept=".xlsx,.xls"
              class="hidden"
              @change="handleFileSelect"
            />
            
            <div v-if="!selectedFile">
              <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
              </svg>
              <p class="text-gray-600 font-medium mb-2">Klik atau drag & drop file Excel di sini</p>
              <p class="text-sm text-gray-500">Format: .xlsx atau .xls</p>
            </div>

            <div v-else class="flex items-center justify-center gap-3">
              <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              <div class="text-left">
                <p class="font-medium text-gray-900">{{ selectedFile.name }}</p>
                <p class="text-sm text-gray-500">{{ formatFileSize(selectedFile.size) }}</p>
              </div>
              <button 
                @click.stop="removeFile"
                class="p-2 hover:bg-red-100 rounded-lg transition-colors"
              >
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>

          <!-- Upload Button -->
          <button 
            @click="handleImport"
            :disabled="!selectedFile || importing"
            class="w-full px-5 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <span v-if="!importing">📥 Import Data Rute</span>
            <span v-else class="flex items-center justify-center gap-2">
              <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              Mengimport...
            </span>
          </button>
        </div>
      </div>

      <!-- Import Result -->
      <div v-if="importResult" class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div :class="[
          'rounded-lg p-6',
          importResult.success ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200'
        ]">
          <div class="flex items-start gap-4">
            <div class="flex-shrink-0">
              <svg 
                v-if="importResult.success" 
                class="w-8 h-8 text-green-600" 
                fill="none" 
                stroke="currentColor" 
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <svg 
                v-else 
                class="w-8 h-8 text-red-600" 
                fill="none" 
                stroke="currentColor" 
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="flex-1">
              <h3 :class="[
                'font-bold text-lg mb-2',
                importResult.success ? 'text-green-900' : 'text-red-900'
              ]">
                {{ importResult.message }}
              </h3>
              
              <div v-if="importResult.data" class="grid grid-cols-2 gap-4 mt-4">
                <div class="bg-white rounded-lg p-4 border border-gray-200">
                  <p class="text-sm text-gray-600">Data Berhasil</p>
                  <p class="text-2xl font-bold text-green-600">{{ importResult.data.imported }}</p>
                </div>
                <div class="bg-white rounded-lg p-4 border border-gray-200">
                  <p class="text-sm text-gray-600">Data Gagal</p>
                  <p class="text-2xl font-bold text-red-600">{{ importResult.data.failed }}</p>
                </div>
              </div>

              <!-- Error Details -->
              <div v-if="importResult.data?.errors && importResult.data.errors.length > 0" class="mt-4">
                <button 
                  @click="showErrors = !showErrors"
                  class="text-sm font-medium text-red-700 hover:text-red-800 flex items-center gap-2"
                >
                  <span>{{ showErrors ? '▼' : '▶' }} Detail Error ({{ importResult.data.errors.length }})</span>
                </button>
                
                <div v-if="showErrors" class="mt-3 max-h-60 overflow-y-auto bg-white rounded-lg border border-red-200 p-4">
                  <div v-for="(err, idx) in importResult.data.errors" :key="idx" class="mb-3 last:mb-0">
                    <p class="text-sm text-red-600">{{ err }}</p>
                  </div>
                </div>
              </div>

              <!-- Success Actions -->
              <div v-if="importResult.success && importResult.data.imported > 0" class="mt-4 flex gap-3">
                <NuxtLink 
                  to="/admin/rute"
                  class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-sm font-medium"
                >
                  Lihat Data Rute
                </NuxtLink>
                <button 
                  @click="resetImport"
                  class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors text-sm font-medium"
                >
                  Import Lagi
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'

definePageMeta({
  layout: 'admin',
  middleware: 'admin'
})

const api = useApi()
const fileInput = ref(null)
const selectedFile = ref(null)
const isDragging = ref(false)
const importing = ref(false)
const importResult = ref(null)
const showErrors = ref(false)

const handleFileSelect = (event) => {
  const file = event.target.files[0]
  if (file) {
    validateAndSetFile(file)
  }
}

const handleDrop = (event) => {
  isDragging.value = false
  const file = event.dataTransfer.files[0]
  if (file) {
    validateAndSetFile(file)
  }
}

const validateAndSetFile = (file) => {
  const validExtensions = ['xlsx', 'xls']
  const extension = file.name.split('.').pop().toLowerCase()
  
  if (!validExtensions.includes(extension)) {
    alert('❌ Format file tidak valid! Harap upload file Excel (.xlsx atau .xls)')
    return
  }
  
  if (file.size > 5 * 1024 * 1024) {
    alert('❌ Ukuran file terlalu besar! Maksimal 5MB')
    return
  }
  
  selectedFile.value = file
  importResult.value = null
}

const removeFile = () => {
  selectedFile.value = null
  if (fileInput.value) {
    fileInput.value.value = ''
  }
  importResult.value = null
}

const formatFileSize = (bytes) => {
  if (bytes === 0) return '0 Bytes'
  const k = 1024
  const sizes = ['Bytes', 'KB', 'MB']
  const i = Math.floor(Math.log(bytes) / Math.log(k))
  return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i]
}

const handleImport = async () => {
  if (!selectedFile.value) return
  
  importing.value = true
  importResult.value = null
  showErrors.value = false
  
  try {
    const config = useRuntimeConfig()
    const baseURL = config.public.apiBase
    
    const formData = new FormData()
    formData.append('file', selectedFile.value)
    
    const sessionId = api.getSessionId()
    
    // ✅ Gunakan native fetch API seperti di import bus
    const response = await fetch(`${baseURL}/rute/import-excel.php`, {
      method: 'POST',
      credentials: 'include',
      headers: {
        ...(sessionId && { 'X-Session-ID': sessionId })
      },
      body: formData
    })
    
    const data = await response.json()
    
    importResult.value = data
    
    if (data.success) {
      selectedFile.value = null
      // Optional: redirect after 3 seconds
      setTimeout(() => {
        // navigateTo('/admin/rute')
      }, 3000)
    }
  } catch (error) {
    console.error('Import error:', error)
    importResult.value = {
      success: false,
      message: 'Terjadi kesalahan saat import: ' + (error.message || 'Tidak dapat terhubung ke server'),
      data: { imported: 0, failed: 0, errors: [] }
    }
  } finally {
    importing.value = false
  }
}

const resetImport = () => {
  selectedFile.value = null
  importResult.value = null
  showErrors.value = false
  if (fileInput.value) {
    fileInput.value.value = ''
  }
}

const downloadTemplate = () => {
  const headers = ['Kota Asal', 'Kota Tujuan', 'Jarak KM', 'Harga Dasar']
  const sampleData = [
    ['Jakarta', 'Bandung', '150', '50000'],
    ['Bandung', 'Yogyakarta', '425', '120000'],
    ['Yogyakarta', 'Surabaya', '325', '100000']
  ]
  
  let csv = headers.join(',') + '\n'
  sampleData.forEach(row => {
    csv += row.map(cell => `"${cell}"`).join(',') + '\n'
  })
  
  const blob = new Blob(['\ufeff' + csv], { type: 'text/csv;charset=utf-8;' })
  const link = document.createElement('a')
  link.href = URL.createObjectURL(blob)
  link.download = 'Template_Import_Rute.csv'
  link.click()
}
</script>
<template>
  <div class="min-h-screen relative bg-red-50 p-4 md:p-6 overflow-hidden">
    <div class="absolute inset-0">
      <div class="w-full h-full bg-gradient-to-tr from-red-100 via-red-200 to-red-300 opacity-50"></div>
    </div>

    <div class="max-w-4xl mx-auto space-y-6 relative z-10">
      <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center gap-3 mb-4">
          <NuxtLink to="/admin/bus_kelas" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
          </NuxtLink>
          <div>
            <h1 class="text-3xl font-bold text-gray-800">Import Data Kelas Bus</h1>
            <p class="text-gray-500 mt-1">Upload file Excel untuk import data</p>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="space-y-6">
          <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h3 class="font-semibold text-blue-900 mb-2">📋 Panduan Import:</h3>
            <ul class="text-sm text-blue-800 space-y-1 list-disc list-inside">
              <li>File harus dalam format Excel (.xlsx atau .xls)</li>
              <li>Baris pertama harus berisi header kolom</li>
              <li>Kolom yang diperlukan: <strong>Nama Kelas Bus, Harga Tambahan</strong></li>
              <li>Header harus sama persis seperti di template (termasuk spasi)</li>
              <li>Harga Tambahan dapat ditulis dengan atau tanpa format Rupiah</li>
              <li>Nama Kelas tidak boleh duplikat</li>
            </ul>
          </div>

          <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-red-400 transition-colors" @dragover.prevent="dragOver = true" @dragleave.prevent="dragOver = false" @drop.prevent="handleDrop" :class="{'border-red-400 bg-red-50': dragOver}">
            <input ref="fileInput" type="file" accept=".xlsx,.xls" class="hidden" @change="handleFileSelect"/>
            
            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
            </svg>
            
            <div v-if="!selectedFile">
              <p class="text-gray-700 font-medium mb-2">Drag & drop file Excel di sini</p>
              <p class="text-gray-500 text-sm mb-4">atau</p>
              <button @click="$refs.fileInput.click()" class="px-6 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md">
                Pilih File
              </button>
            </div>
            
            <div v-else class="space-y-3">
              <div class="flex items-center justify-center gap-3 text-green-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <div class="text-left">
                  <p class="font-semibold">{{ selectedFile.name }}</p>
                  <p class="text-sm text-gray-600">{{ formatFileSize(selectedFile.size) }}</p>
                </div>
              </div>
              <button @click="clearFile" class="text-red-600 hover:text-red-700 text-sm font-medium">
                Hapus File
              </button>
            </div>
          </div>

          <div v-if="importResult" class="rounded-lg p-4" :class="importResult.success ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200'">
            <div class="flex items-start gap-3">
              <svg v-if="importResult.success" class="w-6 h-6 text-green-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <svg v-else class="w-6 h-6 text-red-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <div class="flex-1">
                <h4 class="font-semibold mb-1" :class="importResult.success ? 'text-green-900' : 'text-red-900'">
                  {{ importResult.message }}
                </h4>
                <div v-if="importResult.data" class="text-sm mb-2" :class="importResult.success ? 'text-green-800' : 'text-red-800'">
                  <p>✓ Berhasil: {{ importResult.data.imported }} data</p>
                  <p>✗ Gagal: {{ importResult.data.failed }} data</p>
                </div>
                <div v-if="importResult.data && importResult.data.errors.length > 0" class="mt-3">
                  <button @click="showErrors = !showErrors" class="text-sm font-medium underline" :class="importResult.success ? 'text-green-700' : 'text-red-700'">
                    {{ showErrors ? 'Sembunyikan' : 'Lihat' }} Detail Error ({{ importResult.data.errors.length }})
                  </button>
                  <div v-if="showErrors" class="mt-2 max-h-40 overflow-y-auto bg-white rounded p-3 text-xs space-y-1">
                    <p v-for="(error, index) in importResult.data.errors" :key="index" class="text-red-700">• {{ error }}</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="flex gap-3 justify-end pt-4 border-t">
            <NuxtLink to="/admin/bus_kelas" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium">
              Batal
            </NuxtLink>
            <button @click="handleImport" :disabled="!selectedFile || importing" class="px-6 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium shadow-md disabled:opacity-50 disabled:cursor-not-allowed">
              <span v-if="importing" class="flex items-center gap-2">
                <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Mengimport...
              </span>
              <span v-else>Import Data</span>
            </button>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <h3 class="font-semibold text-gray-800 mb-3">📄 Template Excel</h3>
        <p class="text-sm text-gray-600 mb-4">Download template Excel untuk mempermudah proses import</p>
        <button @click="downloadTemplate" class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium shadow-md">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          Download Template
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
definePageMeta({ layout: 'admin', middleware: 'admin' })

const api = useApi()
const fileInput = ref(null)
const selectedFile = ref(null)
const dragOver = ref(false)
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
  dragOver.value = false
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

const clearFile = () => {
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
    
    // Get session ID dari useApi
    const sessionId = api.getSessionId()
    
    // Manual fetch untuk FormData - ENDPOINT YANG BENAR
    const response = await fetch(`${baseURL}/bus_kelas/import-excel.php`, {
      method: 'POST',
      credentials: 'include',
      headers: {
        ...(sessionId && { 'X-Session-ID': sessionId })
        // JANGAN set Content-Type untuk FormData, biarkan browser yang set otomatis
      },
      body: formData
    })
    
    const data = await response.json()
    
    importResult.value = data
    
    if (data.success) {
      setTimeout(() => {
        navigateTo('/admin/bus_kelas')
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

const downloadTemplate = () => {
  // PENTING: Header harus sama persis dengan yang ada di import-excel.php
  const headers = ['Nama Kelas Bus', 'Harga Tambahan']
  const sampleData = [
    ['Ekonomi', '50000'],
    ['Bisnis', '100000'],
    ['VIP', '200000']
  ]
  
  let csv = headers.join(',') + '\n'
  sampleData.forEach(row => {
    csv += row.join(',') + '\n'
  })
  
  // Generate CSV yang bisa dibuka di Excel dan disave as XLSX
  const blob = new Blob(['\ufeff' + csv], { type: 'text/csv;charset=utf-8;' })
  const link = document.createElement('a')
  link.href = URL.createObjectURL(blob)
  link.download = 'Template_Import_Kelas_Bus.csv'
  link.click()
}
</script>
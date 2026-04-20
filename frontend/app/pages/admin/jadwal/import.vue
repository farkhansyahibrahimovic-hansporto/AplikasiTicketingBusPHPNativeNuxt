<template>
  <div class="min-h-screen relative bg-red-50 p-4 md:p-6 overflow-hidden">
    <div class="absolute inset-0">
      <div class="w-full h-full bg-gradient-to-tr from-red-100 via-red-200 to-red-300 opacity-50"></div>
    </div>

    <div class="max-w-4xl mx-auto space-y-6 relative z-10">
      <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center gap-3 mb-4">
          <NuxtLink to="/admin/jadwal" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
          </NuxtLink>
          <div>
            <h1 class="text-3xl font-bold text-gray-800">Import Data Jadwal</h1>
            <p class="text-gray-500 mt-1">Upload file Excel untuk import jadwal keberangkatan</p>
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
              <li>Kolom yang diperlukan: <strong>Bus ID, Rute ID, Tanggal Berangkat, Jam Berangkat, Harga Tiket</strong></li>
              <li>Header harus sama persis seperti di template</li>
              <li>Bus ID dan Rute ID harus sudah ada di database</li>
              <li>Format tanggal: <strong>YYYY-MM-DD</strong> atau <strong>DD/MM/YYYY</strong></li>
              <li>Format jam: <strong>HH:MM</strong> (contoh: 08:30)</li>
              <li>Tanggal tidak boleh di masa lalu</li>
              <li>Bus tidak boleh bentrok pada tanggal dan jam yang sama</li>
              <li>Harga tiket minimal = Harga Dasar Rute + Harga Tambahan Kelas</li>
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
                <div v-if="importResult.note" class="text-xs text-gray-600 mt-2 bg-white p-2 rounded">
                  ℹ️ {{ importResult.note }}
                </div>
                <div v-if="importResult.data && importResult.data.errors.length > 0" class="mt-3">
                  <button @click="showErrors = !showErrors" class="text-sm font-medium underline" :class="importResult.success ? 'text-green-700' : 'text-red-700'">
                    {{ showErrors ? 'Sembunyikan' : 'Lihat' }} Detail Error ({{ importResult.data.errors.length }})
                  </button>
                  <div v-if="showErrors" class="mt-2 max-h-60 overflow-y-auto bg-white rounded p-3 text-xs space-y-1">
                    <p v-for="(error, index) in importResult.data.errors" :key="index" class="text-red-700">• {{ error }}</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="flex gap-3 justify-end pt-4 border-t">
            <NuxtLink to="/admin/jadwal" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium">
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
        <p class="text-sm text-gray-600 mb-4">Download template Excel untuk mempermudah proses import. Isi Bus ID dan Rute ID sesuai dengan data yang ada di database.</p>
        <button @click="downloadTemplate" class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium shadow-md">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          Download Template
        </button>
      </div>

      <!-- Info Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
          <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Cara Mendapatkan ID
          </h3>
          <div class="text-sm text-gray-600 space-y-2">
            <p><strong>Bus ID:</strong> Lihat di halaman Master Bus, kolom pertama adalah ID</p>
            <p><strong>Rute ID:</strong> Lihat di halaman Master Rute, kolom pertama adalah ID</p>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
          <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            Contoh Format
          </h3>
          <div class="text-sm text-gray-600 space-y-1">
            <p><strong>Tanggal:</strong> 2024-12-25 atau 25/12/2024</p>
            <p><strong>Jam:</strong> 08:30 atau 14:15</p>
            <p><strong>Harga:</strong> 150000 (tanpa titik/koma)</p>
          </div>
        </div>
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
    
    const sessionId = api.getSessionId()
    
    const response = await fetch(`${baseURL}/jadwal/import-excel.php`, {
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
      setTimeout(() => {
        navigateTo('/admin/jadwal')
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
  const headers = ['Bus ID', 'Rute ID', 'Tanggal Berangkat', 'Jam Berangkat', 'Harga Tiket']
  const sampleData = [
    ['1', '1', '2024-12-25', '08:30', '150000'],
    ['2', '2', '2024-12-25', '10:00', '175000'],
    ['3', '1', '25/12/2024', '14:30', '200000']
  ]
  
  let csv = headers.join(',') + '\n'
  sampleData.forEach(row => {
    csv += row.map(cell => `"${cell}"`).join(',') + '\n'
  })
  
  const blob = new Blob(['\ufeff' + csv], { type: 'text/csv;charset=utf-8;' })
  const link = document.createElement('a')
  link.href = URL.createObjectURL(blob)
  link.download = 'Template_Import_Jadwal.csv'
  link.click()
}
</script>
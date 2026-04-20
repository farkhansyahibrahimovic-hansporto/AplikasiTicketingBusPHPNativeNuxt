<template>
  <div class="print-container">
    <!-- Loading -->
    <div v-if="loading" class="loading-state">
      <div class="spinner"></div>
      <p>Memuat tiket...</p>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="error-state">
      <div class="error-icon">⚠️</div>
      <h3>Terjadi Kesalahan</h3>
      <p>{{ error }}</p>
      <button @click="$router.push('/pesanan')" class="btn-back">
        Kembali ke Pesanan
      </button>
    </div>

    <!-- Tiket Content -->
    <div v-else-if="tiketData">
      <!-- Actions - Hanya muncul di screen -->
      <div class="actions-bar no-print">
        <button @click="$router.push('/pesanan')" class="btn btn-back">
          ← Kembali
        </button>
        <button @click="printTickets" class="btn btn-print">
          🖨️ Cetak Tiket
        </button>
      </div>

      <!-- Preview untuk Screen (dengan warna) -->
      <div class="tickets-preview no-print">
        <div
          v-for="(tiket, index) in tiketData.tiket"
          :key="tiket.id"
          class="ticket-card"
        >
          <!-- Header -->
          <div class="ticket-header">
            <div class="ticket-logo">
              <div class="logo-icon">🚌</div>
              <div class="logo-text">
                <div class="logo-title">E-TIKET BUS</div>
                <div class="logo-subtitle">Sistem Pemesanan Tiket</div>
              </div>
            </div>
            <div class="ticket-status">
              {{ tiket.status_badge.text }}
            </div>
          </div>

          <!-- Barcode Section -->
          <div class="ticket-barcode">
            <div class="barcode-label">KODE TIKET</div>
            <div class="barcode-number">{{ tiket.kode_tiket }}</div>
            <div class="barcode-hint">Tunjukkan kode ini saat boarding</div>
          </div>

          <!-- Divider -->
          <div class="divider"></div>

          <!-- Passenger Info -->
          <div class="ticket-section">
            <div class="section-title">INFORMASI PENUMPANG</div>
            <div class="info-row">
              <span class="info-label">Nama</span>
              <span class="info-value">{{ tiket.nama_penumpang }}</span>
            </div>
            <div class="info-row">
              <span class="info-label">No. Kursi</span>
              <span class="info-value">{{ tiket.nomor_kursi || 'Belum ditentukan' }}</span>
            </div>
          </div>

          <!-- Divider -->
          <div class="divider"></div>

          <!-- Route Info -->
          <div class="ticket-section">
            <div class="section-title">RUTE PERJALANAN</div>
            <div class="route-display">
              <div class="route-point">
                <div class="route-label">Dari</div>
                <div class="route-city">{{ tiketData.rute.kota_asal }}</div>
              </div>
              <div class="route-arrow">→</div>
              <div class="route-point">
                <div class="route-label">Ke</div>
                <div class="route-city">{{ tiketData.rute.kota_tujuan }}</div>
              </div>
            </div>
            <div class="info-row">
              <span class="info-label">Jarak</span>
              <span class="info-value">{{ tiketData.rute.jarak }} km</span>
            </div>
          </div>

          <!-- Divider -->
          <div class="divider"></div>

          <!-- Schedule Info -->
          <div class="ticket-section">
            <div class="section-title">JADWAL KEBERANGKATAN</div>
            <div class="info-row">
              <span class="info-label">Tanggal</span>
              <span class="info-value">{{ tiketData.jadwal.tanggal_formatted }}</span>
            </div>
            <div class="info-row">
              <span class="info-label">Hari</span>
              <span class="info-value">{{ tiketData.jadwal.hari_indonesia }}</span>
            </div>
            <div class="info-row">
              <span class="info-label">Jam Berangkat</span>
              <span class="info-value">{{ tiketData.jadwal.jam_formatted }} WIB</span>
            </div>
            <div class="schedule-note">
              ⏰ Harap datang 30 menit sebelum keberangkatan
            </div>
          </div>

          <!-- Divider -->
          <div class="divider"></div>

          <!-- Bus Info -->
          <div class="ticket-section">
            <div class="section-title">DETAIL BUS</div>
            <div class="info-row">
              <span class="info-label">Nama Bus</span>
              <span class="info-value">{{ tiketData.bus.nama }}</span>
            </div>
            <div class="info-row">
              <span class="info-label">Kelas</span>
              <span class="info-value">{{ tiketData.bus.kelas }}</span>
            </div>
            <div class="info-row">
              <span class="info-label">No. Polisi</span>
              <span class="info-value">{{ tiketData.bus.nomor_polisi }}</span>
            </div>
          </div>

          <!-- Divider -->
          <div class="divider"></div>

          <!-- Price -->
          <div class="ticket-section">
            <div class="price-row">
              <span class="price-label">HARGA TIKET</span>
              <span class="price-value">{{ tiketData.jadwal.harga_formatted }}</span>
            </div>
          </div>

          <!-- Divider -->
          <div class="divider-bold"></div>

          <!-- Notes -->
          <div class="ticket-section">
            <div class="section-title">CATATAN PENTING</div>
            <ul class="notes-list">
              <li>Tunjukkan e-tiket saat boarding</li>
              <li>Bawa identitas diri (KTP/SIM/Kartu Pelajar)</li>
              <li>Datang minimal 30 menit sebelum keberangkatan</li>
              <li>Tiket tidak dapat dipindahtangankan</li>
              <li>Simpan tiket hingga perjalanan selesai</li>
            </ul>
          </div>

          <!-- Divider -->
          <div class="divider-bold"></div>

          <!-- Voucher -->
          <div class="ticket-voucher">
            <div class="voucher-header">
              <div class="voucher-icon">🍽️</div>
              <div>
                <div class="voucher-title">VOUCHER MAKAN GRATIS</div>
                <div class="voucher-subtitle">1x Paket Makan di Rest Area</div>
              </div>
            </div>
            <div class="voucher-code">
              <div class="voucher-code-label">Kode Voucher:</div>
              <div class="voucher-code-number">{{ tiket.kode_tiket }}-MEAL</div>
            </div>
            <ul class="voucher-notes">
              <li>Berlaku di rest area yang ditunjuk</li>
              <li>Tunjukkan voucher kepada petugas</li>
              <li>Tidak dapat ditukar uang tunai</li>
            </ul>
          </div>

          <!-- Footer -->
          <div class="ticket-footer">
            <p>Terima kasih telah menggunakan layanan kami</p>
            <p>Selamat berperjalanan! 🚌</p>
            <div class="footer-meta">
              <span>Tiket {{ index + 1 }} dari {{ tiketData.tiket.length }}</span>
              <span>{{ formatPrintDate() }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Struk untuk Print (format thermal) -->
      <div class="print-only">
        <div
          v-for="(tiket, index) in tiketData.tiket"
          :key="'print-' + tiket.id"
          class="struk-page"
        >
          <!-- Header Struk -->
          <div class="struk-header">
            <div class="struk-title">E-TIKET BUS</div>
            <div class="struk-company">SISTEM PEMESANAN TIKET BUS</div>
            <div class="struk-line">========================================</div>
          </div>

          <!-- Kode Tiket -->
          <div class="struk-section">
            <div class="struk-label">KODE TIKET</div>
            <div class="struk-barcode">{{ tiket.kode_tiket }}</div>
            <div class="struk-info-small">Tunjukkan kode ini saat boarding</div>
          </div>

          <div class="struk-line">----------------------------------------</div>

          <!-- Info Penumpang -->
          <div class="struk-section">
            <div class="struk-label">PENUMPANG</div>
            <div class="struk-row">
              <span class="struk-key">Nama</span>
              <span class="struk-value">{{ tiket.nama_penumpang }}</span>
            </div>
            <div class="struk-row">
              <span class="struk-key">No. Kursi</span>
              <span class="struk-value">{{ tiket.nomor_kursi || 'Belum ditentukan' }}</span>
            </div>
            <div class="struk-row">
              <span class="struk-key">Status</span>
              <span class="struk-value">{{ tiket.status_badge.text.toUpperCase() }}</span>
            </div>
          </div>

          <div class="struk-line">----------------------------------------</div>

          <!-- Info Perjalanan -->
          <div class="struk-section">
            <div class="struk-label">RUTE PERJALANAN</div>
            <div class="struk-route">
              <div class="struk-route-point">
                <div class="struk-route-label">DARI:</div>
                <div class="struk-route-city">{{ tiketData.rute.kota_asal }}</div>
              </div>
              <div class="struk-route-arrow">↓</div>
              <div class="struk-route-point">
                <div class="struk-route-label">KE:</div>
                <div class="struk-route-city">{{ tiketData.rute.kota_tujuan }}</div>
              </div>
            </div>
            <div class="struk-row">
              <span class="struk-key">Jarak</span>
              <span class="struk-value">{{ tiketData.rute.jarak }} km</span>
            </div>
          </div>

          <div class="struk-line">----------------------------------------</div>

          <!-- Jadwal -->
          <div class="struk-section">
            <div class="struk-label">JADWAL KEBERANGKATAN</div>
            <div class="struk-row">
              <span class="struk-key">Tanggal</span>
              <span class="struk-value">{{ tiketData.jadwal.tanggal_formatted }}</span>
            </div>
            <div class="struk-row">
              <span class="struk-key">Hari</span>
              <span class="struk-value">{{ tiketData.jadwal.hari_indonesia }}</span>
            </div>
            <div class="struk-row">
              <span class="struk-key">Jam</span>
              <span class="struk-value">{{ tiketData.jadwal.jam_formatted }}</span>
            </div>
            <div class="struk-info-small">* Harap datang 30 menit sebelumnya</div>
          </div>

          <div class="struk-line">----------------------------------------</div>

          <!-- Detail Bus -->
          <div class="struk-section">
            <div class="struk-label">DETAIL BUS</div>
            <div class="struk-row">
              <span class="struk-key">Bus</span>
              <span class="struk-value">{{ tiketData.bus.nama }}</span>
            </div>
            <div class="struk-row">
              <span class="struk-key">Kelas</span>
              <span class="struk-value">{{ tiketData.bus.kelas }}</span>
            </div>
            <div class="struk-row">
              <span class="struk-key">No. Polisi</span>
              <span class="struk-value">{{ tiketData.bus.nomor_polisi }}</span>
            </div>
          </div>

          <div class="struk-line">----------------------------------------</div>

          <!-- Harga -->
          <div class="struk-section">
            <div class="struk-row struk-total">
              <span class="struk-key">HARGA TIKET</span>
              <span class="struk-value">{{ tiketData.jadwal.harga_formatted }}</span>
            </div>
          </div>

          <div class="struk-line">========================================</div>

          <!-- Catatan Penting -->
          <div class="struk-section">
            <div class="struk-label">CATATAN PENTING:</div>
            <div class="struk-notes">
              <div>• Tunjukkan e-tiket saat boarding</div>
              <div>• Bawa identitas diri (KTP/SIM)</div>
              <div>• Datang 30 menit sebelumnya</div>
              <div>• Tiket tidak dapat dipindahtangankan</div>
              <div>• Simpan tiket hingga selesai</div>
            </div>
          </div>

          <div class="struk-line">========================================</div>

          <!-- Voucher Makan -->
          <div class="struk-section struk-voucher">
            <div class="struk-voucher-title">VOUCHER MAKAN GRATIS</div>
            <div class="struk-voucher-subtitle">1x Paket Makan di Rest Area</div>
            <div class="struk-voucher-code">
              <div class="struk-voucher-label">Kode Voucher:</div>
              <div class="struk-voucher-number">{{ tiket.kode_tiket }}-MEAL</div>
            </div>
            <div class="struk-voucher-notes">
              <div>• Berlaku di rest area yang ditunjuk</div>
              <div>• Tunjukkan voucher kepada petugas</div>
              <div>• Tidak dapat ditukar uang tunai</div>
              <div>• Berlaku sampai akhir perjalanan</div>
            </div>
          </div>

          <div class="struk-line">========================================</div>

          <!-- Footer -->
          <div class="struk-footer">
            <div class="struk-footer-text">Terima kasih telah menggunakan</div>
            <div class="struk-footer-text">layanan kami</div>
            <div class="struk-footer-text">Selamat Berperjalanan!</div>
            <div class="struk-line-thin">----------------------------------------</div>
            <div class="struk-timestamp">{{ formatPrintDate() }}</div>
            <div class="struk-info-small">Tiket {{ index + 1 }} dari {{ tiketData.tiket.length }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
definePageMeta({
  middleware: 'auth',
  layout: false // PENTING: Nonaktifkan layout untuk halaman print
})

const route = useRoute()
const config = useRuntimeConfig()
const API_URL = config.public.apiBase

const tiketData = ref(null)
const loading = ref(true)
const error = ref(null)

// Format date for print
const formatPrintDate = () => {
  return new Date().toLocaleString('id-ID', { 
    dateStyle: 'long', 
    timeStyle: 'short' 
  })
}

// Fetch tiket data
const fetchTiketData = async () => {
  loading.value = true
  error.value = null

  try {
    const pesananId = route.query.pesanan_id
    
    if (!pesananId) {
      throw new Error('ID Pesanan tidak ditemukan')
    }

    const url = `${API_URL}/tiket/print.php?pesanan_id=${pesananId}`
    
    const response = await fetch(url, {
      method: 'GET',
      credentials: 'include',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      }
    })

    const result = await response.json()

    if (!response.ok) {
      throw new Error(result.message || `HTTP error! status: ${response.status}`)
    }

    if (result.success) {
      tiketData.value = result.data
    } else {
      throw new Error(result.message || 'Gagal memuat data tiket')
    }
  } catch (err) {
    error.value = err.message
    console.error('Error fetching tiket:', err)
  } finally {
    loading.value = false
  }
}

// Print tickets
const printTickets = () => {
  window.print()
}

// Load data on mount
onMounted(() => {
  fetchTiketData()
})
</script>

<style scoped>
/* ============================================ */
/* GLOBAL RESET */
/* ============================================ */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* ============================================ */
/* SCREEN STYLES */
/* ============================================ */
.print-container {
  min-height: 100vh;
  background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
  padding: 20px;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}

/* Hide print-only content on screen */
.print-only {
  display: none;
}

/* Loading State */
.loading-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: 100vh;
  color: #666;
}

.spinner {
  width: 48px;
  height: 48px;
  border: 4px solid #f3f3f3;
  border-top: 4px solid #dc2626;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin-bottom: 16px;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Error State */
.error-state {
  max-width: 500px;
  margin: 100px auto;
  background: white;
  padding: 40px;
  border-radius: 16px;
  text-align: center;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.error-icon {
  font-size: 64px;
  margin-bottom: 16px;
}

.error-state h3 {
  font-size: 24px;
  color: #dc2626;
  margin-bottom: 12px;
}

.error-state p {
  color: #666;
  margin-bottom: 24px;
}

/* Actions Bar */
.actions-bar {
  max-width: 800px;
  margin: 0 auto 24px;
  display: flex;
  gap: 12px;
}

.btn {
  padding: 14px 24px;
  border: none;
  border-radius: 12px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

.btn-back {
  background: white;
  color: #374151;
  border: 2px solid #e5e7eb;
  min-width: 140px;
}

.btn-back:hover {
  background: #f9fafb;
  border-color: #d1d5db;
}

.btn-print {
  flex: 1;
  background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
  color: white;
}

.btn-print:hover {
  background: linear-gradient(135deg, #b91c1c 0%, #991b1b 100%);
  transform: translateY(-2px);
  box-shadow: 0 8px 16px rgba(220, 38, 38, 0.3);
}

/* Tickets Preview */
.tickets-preview {
  max-width: 800px;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  gap: 24px;
}

/* Ticket Card */
.ticket-card {
  background: white;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

/* Header */
.ticket-header {
  background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
  padding: 24px;
  color: white;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.ticket-logo {
  display: flex;
  align-items: center;
  gap: 16px;
}

.logo-icon {
  font-size: 48px;
  line-height: 1;
}

.logo-title {
  font-size: 24px;
  font-weight: bold;
  letter-spacing: 1px;
}

.logo-subtitle {
  font-size: 14px;
  opacity: 0.9;
  margin-top: 4px;
}

.ticket-status {
  background: rgba(255, 255, 255, 0.2);
  padding: 8px 16px;
  border-radius: 20px;
  font-size: 13px;
  font-weight: 600;
  backdrop-filter: blur(10px);
}

/* Barcode Section */
.ticket-barcode {
  padding: 32px 24px;
  text-align: center;
  background: linear-gradient(180deg, #fef2f2 0%, white 100%);
}

.barcode-label {
  font-size: 12px;
  color: #6b7280;
  font-weight: 600;
  letter-spacing: 1px;
  margin-bottom: 12px;
}

.barcode-number {
  font-size: 32px;
  font-weight: bold;
  color: #dc2626;
  letter-spacing: 4px;
  font-family: 'Courier New', monospace;
  padding: 16px;
  background: white;
  border: 3px dashed #dc2626;
  border-radius: 12px;
  margin-bottom: 12px;
}

.barcode-hint {
  font-size: 13px;
  color: #6b7280;
  font-style: italic;
}

/* Dividers */
.divider {
  height: 1px;
  background: linear-gradient(90deg, transparent 0%, #e5e7eb 50%, transparent 100%);
  margin: 0 24px;
}

.divider-bold {
  height: 2px;
  background: #e5e7eb;
  margin: 0 24px;
}

/* Ticket Section */
.ticket-section {
  padding: 20px 24px;
}

.section-title {
  font-size: 14px;
  font-weight: bold;
  color: #374151;
  margin-bottom: 16px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  border-bottom: 2px solid #dc2626;
  padding-bottom: 8px;
  display: inline-block;
}

/* Info Row */
.info-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 0;
  border-bottom: 1px solid #f3f4f6;
}

.info-row:last-child {
  border-bottom: none;
}

.info-label {
  font-size: 14px;
  color: #6b7280;
  font-weight: 500;
}

.info-value {
  font-size: 15px;
  color: #111827;
  font-weight: 600;
  text-align: right;
}

/* Route Display */
.route-display {
  display: flex;
  align-items: center;
  justify-content: space-around;
  padding: 20px;
  background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
  border-radius: 12px;
  margin-bottom: 16px;
}

.route-point {
  text-align: center;
}

.route-label {
  font-size: 12px;
  color: #6b7280;
  margin-bottom: 8px;
  text-transform: uppercase;
  letter-spacing: 1px;
}

.route-city {
  font-size: 20px;
  font-weight: bold;
  color: #dc2626;
}

.route-arrow {
  font-size: 32px;
  color: #dc2626;
  font-weight: bold;
}

/* Schedule Note */
.schedule-note {
  margin-top: 12px;
  padding: 12px;
  background: #fef3c7;
  border-left: 4px solid #f59e0b;
  border-radius: 6px;
  font-size: 13px;
  color: #92400e;
  font-weight: 500;
}

/* Price Row */
.price-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 16px;
  background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
  border-radius: 12px;
}

.price-label {
  font-size: 16px;
  font-weight: bold;
  color: #374151;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.price-value {
  font-size: 24px;
  font-weight: bold;
  color: #dc2626;
}

/* Notes List */
.notes-list {
  list-style: none;
  padding: 0;
}

.notes-list li {
  padding: 10px 0 10px 28px;
  font-size: 14px;
  color: #4b5563;
  line-height: 1.6;
  position: relative;
}

.notes-list li:before {
  content: "•";
  position: absolute;
  left: 12px;
  color: #dc2626;
  font-weight: bold;
  font-size: 18px;
}

/* Voucher */
.ticket-voucher {
  margin: 20px 24px;
  padding: 20px;
  border: 3px dashed #dc2626;
  border-radius: 12px;
  background: linear-gradient(135deg, #fef2f2 0%, white 100%);
}

.voucher-header {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 16px;
}

.voucher-icon {
  font-size: 36px;
}

.voucher-title {
  font-size: 16px;
  font-weight: bold;
  color: #dc2626;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.voucher-subtitle {
  font-size: 13px;
  color: #6b7280;
  margin-top: 4px;
}

.voucher-code {
  text-align: center;
  padding: 16px;
  background: white;
  border-radius: 8px;
  margin: 16px 0;
  border: 2px solid #fecaca;
}

.voucher-code-label {
  font-size: 12px;
  color: #6b7280;
  margin-bottom: 8px;
}

.voucher-code-number {
  font-size: 20px;
  font-weight: bold;
  color: #dc2626;
  letter-spacing: 2px;
  font-family: 'Courier New', monospace;
}

.voucher-notes {
  list-style: none;
  padding: 0;
  font-size: 12px;
  color: #6b7280;
}

.voucher-notes li {
  padding: 4px 0 4px 20px;
  position: relative;
}

.voucher-notes li:before {
  content: "✓";
  position: absolute;
  left: 0;
  color: #dc2626;
  font-weight: bold;
}

/* Footer */
.ticket-footer {
  padding: 24px;
  text-align: center;
  background: linear-gradient(180deg, white 0%, #f9fafb 100%);
  border-top: 2px solid #f3f4f6;
}

.ticket-footer p {
  font-size: 14px;
  color: #6b7280;
  margin: 4px 0;
}

.footer-meta {
  display: flex;
  justify-content: space-between;
  margin-top: 16px;
  padding-top: 16px;
  border-top: 1px solid #e5e7eb;
  font-size: 12px;
  color: #9ca3af;
}

/* ============================================ */
/* PRINT STYLES - FORMAT STRUK THERMAL */
/* ============================================ */
@media print {
  /* Hide screen elements */
  .no-print,
  .tickets-preview {
    display: none !important;
  }

  /* Show print-only content */
  .print-only {
    display: block !important;
  }

  /* Reset page */
  @page {
    margin: 0;
    size: 80mm auto;
  }

  body {
    background: white !important;
    margin: 0;
    padding: 0;
  }

  .print-container {
    background: white !important;
    padding: 0 !important;
  }

  /* Force black text for print */
  * {
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
    color: #000 !important;
    background: transparent !important;
  }

  /* ========================================== */
  /* STRUK LAYOUT */
  /* ========================================== */
  .struk-page {
    width: 80mm;
    margin: 0 auto;
    padding: 5mm;
    font-family: 'Courier New', monospace;
    font-size: 10pt;
    line-height: 1.4;
    page-break-after: always;
    page-break-inside: avoid;
  }

  .struk-page:last-child {
    page-break-after: auto;
  }

  /* ========================================== */
  /* STRUK COMPONENTS */
  /* ========================================== */
  
  /* Header */
  .struk-header {
    text-align: center;
    margin-bottom: 4mm;
  }

  .struk-title {
    font-size: 14pt;
    font-weight: bold;
    letter-spacing: 1px;
    margin-bottom: 2mm;
  }

  .struk-company {
    font-size: 9pt;
    margin-bottom: 2mm;
  }

  /* Lines */
  .struk-line {
    font-size: 9pt;
    margin: 2mm 0;
    overflow: hidden;
  }

  .struk-line-thin {
    font-size: 8pt;
    margin: 1mm 0;
  }

  /* Sections */
  .struk-section {
    margin: 3mm 0;
  }

  .struk-label {
    font-weight: bold;
    font-size: 10pt;
    margin-bottom: 2mm;
    text-decoration: underline;
  }

  /* Rows */
  .struk-row {
    display: flex;
    justify-content: space-between;
    margin: 1mm 0;
    font-size: 9pt;
  }

  .struk-key {
    flex: 0 0 40%;
  }

  .struk-value {
    flex: 0 0 58%;
    text-align: right;
    font-weight: bold;
  }

  .struk-total {
    font-size: 11pt;
    font-weight: bold;
    margin-top: 2mm;
    padding-top: 2mm;
  }

  /* Barcode Area */
  .struk-barcode {
    text-align: center;
    font-size: 16pt;
    font-weight: bold;
    letter-spacing: 2px;
    margin: 2mm 0;
    padding: 2mm 0;
    border-top: 1px solid #000 !important;
    border-bottom: 1px solid #000 !important;
  }

  /* Route Display */
  .struk-route {
    text-align: center;
    margin: 2mm 0;
  }

  .struk-route-point {
    margin: 2mm 0;
  }

  .struk-route-label {
    font-size: 8pt;
    margin-bottom: 1mm;
  }

  .struk-route-city {
    font-size: 12pt;
    font-weight: bold;
  }

  .struk-route-arrow {
    font-size: 12pt;
    margin: 1mm 0;
  }

  /* Notes */
  .struk-notes {
    font-size: 8pt;
    line-height: 1.6;
    margin-top: 2mm;
  }

  .struk-notes > div {
    margin: 1mm 0;
  }

  .struk-info-small {
    font-size: 8pt;
    text-align: center;
    font-style: italic;
    margin-top: 1mm;
  }

  /* Voucher Section */
  .struk-voucher {
    border: 2px dashed #000 !important;
    padding: 3mm;
    margin: 3mm 0;
    background: white !important;
  }

  .struk-voucher-title {
    text-align: center;
    font-size: 11pt;
    font-weight: bold;
    margin-bottom: 1mm;
  }

  .struk-voucher-subtitle {
    text-align: center;
    font-size: 9pt;
    margin-bottom: 2mm;
  }

  .struk-voucher-code {
    text-align: center;
    margin: 2mm 0;
    padding: 2mm 0;
    border-top: 1px solid #000 !important;
    border-bottom: 1px solid #000 !important;
  }

  .struk-voucher-label {
    font-size: 8pt;
    margin-bottom: 1mm;
  }

  .struk-voucher-number {
    font-size: 11pt;
    font-weight: bold;
    letter-spacing: 1px;
  }

  .struk-voucher-notes {
    font-size: 7pt;
    line-height: 1.5;
    margin-top: 2mm;
  }

  .struk-voucher-notes > div {
    margin: 0.5mm 0;
  }

  /* Footer */
  .struk-footer {
    text-align: center;
    margin-top: 4mm;
  }

  .struk-footer-text {
    font-size: 9pt;
    margin: 1mm 0;
  }

  .struk-timestamp {
    font-size: 8pt;
    margin: 2mm 0 1mm 0;
  }
}

/* ============================================ */
/* RESPONSIVE */
/* ============================================ */
@media (max-width: 768px) {
  .print-container {
    padding: 12px;
  }

  .actions-bar {
    flex-direction: column;
  }

  .btn {
    width: 100%;
  }

  .ticket-header {
    flex-direction: column;
    gap: 16px;
    text-align: center;
  }

  .ticket-logo {
    flex-direction: column;
  }

  .barcode-number {
    font-size: 24px;
    letter-spacing: 2px;
  }

  .route-display {
    flex-direction: column;
    gap: 12px;
  }

  .route-arrow {
    transform: rotate(90deg);
  }
}
</style>
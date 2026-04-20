# Angkutan ABC - Bus Ticket Booking System

Proyek ini merupakan aplikasi pemesanan tiket bus yang dikembangkan dengan pendekatan berbasis web, menggunakan PHP Native sebagai backend dan Nuxt sebagai frontend. Sistem ini dirancang untuk memberikan kemudahan dalam pengelolaan serta pemesanan tiket bus secara digital melalui integrasi REST API.

Aplikasi ini memungkinkan pengguna untuk melakukan proses pemesanan tiket secara lebih efisien, mulai dari melihat jadwal perjalanan, memilih kursi, hingga melakukan transaksi. Di sisi lain, sistem juga mendukung pengelolaan data oleh admin, seperti pengaturan jadwal, armada, dan data pemesanan.

Arsitektur aplikasi memisahkan antara backend dan frontend, di mana backend berperan sebagai penyedia layanan API, sedangkan frontend bertugas sebagai antarmuka pengguna yang interaktif dan responsif.

## Teknologi

* PHP Native sebagai backend
* Nuxt.js sebagai frontend
* REST API sebagai penghubung sistem
* MySQL atau PostgreSQL sebagai database

## Instalasi Singkat

### Backend (PHP Native)

```bash id="o2l7fc"
git clone https://github.com/username/angkutan-abc.git
cd angkutan-abc
```

Konfigurasikan koneksi database pada file konfigurasi yang tersedia, kemudian jalankan server menggunakan Laragon, XAMPP, atau web server lainnya.

### Frontend (Nuxt)

```bash id="h4wsmf"
cd frontend
npm install
npm run dev
```

## Catatan

Pastikan konfigurasi database telah disesuaikan sebelum menjalankan aplikasi. File konfigurasi yang bersifat sensitif tidak disertakan dalam repository. Disarankan menggunakan data dummy untuk keperluan pengujian.

## Penulis

Farkhansyah Ibrahimovic
Email: [farkhansyahibrahimovic@gmail.com](mailto:farkhansyahibrahimovic@gmail.com)

## Penutup

Proyek ini dikembangkan sebagai bagian dari pembelajaran dalam membangun aplikasi berbasis layanan, dengan fokus pada integrasi antara backend dan frontend melalui REST API serta pengelolaan sistem pemesanan secara terstruktur.

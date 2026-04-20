project-angkutan-abc/
│
├── backend-php/
│   │
│   ├── config/
│   │   ├── database.php
│   │   ├── auth.php
│   │   └── constant.php
│   │
│   ├── functions/
│   │   ├── helper.php
│   │   ├── auth_helper.php
│   │   ├── upload.php
│   │   ├── tiket.php
│   │   ├── import.php
│   │   └── export.php
│   │
│   ├── public/
│   │   ├── index.php
│   │   │
│   │   ├── uploads/
│   │   │   ├── pembayaran/
│   │   │   └── tiket/
│   │   │
│   │   └── api/
│   │       ├── auth/
│   │       │   ├── login.php
│   │       │   ├── register.php
│   │       │   └── logout.php
│   │       │
│   │       ├── jadwal/
│   │       │   ├── list.php
│   │       │   └── detail.php
│   │       │
│   │       ├── pesanan/
│   │       │   ├── create.php
│   │       │   ├── history.php
│   │       │   └── detail.php
│   │       │
│   │       ├── pembayaran/
│   │       │   └── upload.php
│   │       │
│   │       └── tiket/
│   │           └── user.php
│   │
│   ├── admin/
│   │   ├── dashboard.php
│   │   │
│   │   ├── master/
│   │   │   ├── bus_kelas/
│   │   │   │   ├── index.php
│   │   │   │   ├── create.php
│   │   │   │   ├── store.php
│   │   │   │   ├── edit.php
│   │   │   │   ├── update.php
│   │   │   │   └── delete.php
│   │   │   │
│   │   │   ├── bus/
│   │   │   │   ├── index.php
│   │   │   │   ├── create.php
│   │   │   │   ├── store.php
│   │   │   │   ├── edit.php
│   │   │   │   ├── update.php
│   │   │   │   └── delete.php
│   │   │   │
│   │   │   ├── rute/
│   │   │   │   ├── index.php
│   │   │   │   ├── create.php
│   │   │   │   ├── store.php
│   │   │   │   ├── edit.php
│   │   │   │   ├── update.php
│   │   │   │   └── delete.php
│   │   │   │
│   │   │   └── jadwal/
│   │   │       ├── index.php
│   │   │       ├── create.php
│   │   │       ├── store.php
│   │   │       ├── edit.php
│   │   │       ├── update.php
│   │   │       └── delete.php
│   │   │
│   │   ├── import/
│   │   │   ├── jadwal.php
│   │   │   └── rute.php
│   │   │
│   │   ├── export/
│   │   │   ├── pesanan.php
│   │   │   ├── tiket.php
│   │   │   └── jadwal.php
│   │   │
│   │   ├── pesanan/
│   │   │   ├── index.php
│   │   │   ├── detail.php
│   │   │   └── verifikasi.php
│   │   │
│   │   └── tiket/
│   │       ├── index.php
│   │       └── generate.php
│   │
│   └── assets/
│       ├── css/
│       │   └── admin.css
│       └── js/
│           └── admin.js
│
└── frontend-nuxt/
    │
    ├── app/
    │   ├── layouts/
    │   │   ├── default.vue
    │   │   └── auth.vue
    │   │
    │   ├── pages/
    │   │   ├── index.vue
    │   │   ├── login.vue
    │   │   ├── register.vue
    │   │   │
    │   │   ├── jadwal/
    │   │   │   ├── index.vue
    │   │   │   └── [id].vue
    │   │   │
    │   │   ├── pesan/
    │   │   │   └── [jadwal_id].vue
    │   │   │
    │   │   ├── pembayaran/
    │   │   │   └── [pesanan_id].vue
    │   │   │
    │   │   └── tiket/
    │   │       └── index.vue
    │   │
    │   ├── components/
    │   │   ├── Navbar.vue
    │   │   ├── JadwalCard.vue
    │   │   └── TiketCard.vue
    │   │
    │   ├── stores/
    │   │   └── auth.js
    │   │
    │   └── middleware/
    │       └── auth.js
    │
    ├── public/
    │   └── favicon.ico
    │
    ├── nuxt.config.ts
    └── package.json
frontend-nuxt/
│
├── app/
│   │
│   ├── layouts/
│   │   ├── default.vue           # Layout untuk END USER
│   │   ├── admin.vue             # Layout untuk ADMIN
│   │   └── auth.vue              # Layout untuk login/register
│   │
│   ├── pages/
│   │   │
│   │   ├── index.vue             # Homepage/Landing page
│   │   │
│   │   ├── register.vue          # ✅ END USER: Register
│   │   ├── login.vue             # ✅ END USER: Login
│   │   │
│   │   ├── jadwal/
│   │   │   ├── index.vue         # ✅ END USER: Cari Jadwal Keberangkatan
│   │   │   └── [id].vue          # Detail jadwal
│   │   │
│   │   ├── pesan/
│   │   │   └── [jadwal_id].vue   # ✅ END USER: Pesan Tiket (form pemesanan)
│   │   │
│   │   ├── pesanan/
│   │   │   ├── index.vue         # ✅ END USER: History pesanan
│   │   │   └── [id].vue          # Detail pesanan + upload bukti bayar
│   │   │
│   │   └── admin/                # ⚠️ SEMUA HALAMAN ADMIN
│   │       │
│   │       ├── login.vue         # ✅ ADMIN: Login (terpisah dari user)
│   │       ├── index.vue         # ✅ ADMIN: Dashboard
│   │       │
│   │       ├── pengguna/
│   │       │   ├── index.vue     # ✅ ADMIN: Kelola Data Pengguna (list)
│   │       │   ├── [id].vue      # ✅ ADMIN: Detail/Edit pengguna
│   │       │
│   │       ├── bus/
│   │       │   ├── index.vue     # ✅ ADMIN: Master Bus (list)
│   │       │   ├── create.vue    # ✅ ADMIN: Tambah bus
│   │       │   └── edit-[id].vue # ✅ ADMIN: Edit bus
│   │       │
│   │       ├── rute/
│   │       │   ├── index.vue     # ✅ ADMIN: Master Rute (list)
│   │       │   ├── create.vue    # ✅ ADMIN: Tambah rute
│   │       │   └── edit-[id].vue # ✅ ADMIN: Edit rute
│   │       │
│   │       ├── jadwal/
│   │       │   ├── index.vue     # ✅ ADMIN: Master Jadwal (list)
│   │       │   ├── create.vue    # ✅ ADMIN: Tambah jadwal
│   │       │   └── edit-[id].vue # ✅ ADMIN: Edit jadwal
│   │       │
│   │       └── pesanan/
│   │           ├── index.vue     # ✅ ADMIN: Transaksi Pemesanan (list)
│   │           └── [id].vue      # ✅ ADMIN: Detail pesanan + verifikasi
│   │
│   ├── components/
│   │   ├── user/
│   │   │   ├── Navbar.vue        # Navbar untuk user
│   │   │   ├── JadwalCard.vue    # Card tampilan jadwal
│   │   │   ├── SearchForm.vue    # Form pencarian jadwal
│   │   │   └── PesananCard.vue   # Card history pesanan
│   │   │
│   │   └── admin/
│   │       ├── Sidebar.vue       # Sidebar admin
│   │       ├── TopBar.vue        # Header admin
│   │       ├── DataTable.vue     # Table reusable
│   │       └── StatsCard.vue     # Card untuk dashboard
│   │
│   ├── composables/
│   │   ├── useApi.js             # Wrapper API call
│   │   ├── useAuth.js            # Handle authentication
│   │   └── useToast.js           # Notifikasi toast
│   │
│   ├── stores/
│   │   ├── auth.js               # State authentication
│   │   └── jadwal.js             # State data jadwal (optional)
│   │
│   └── middleware/
│       ├── auth.js               # Middleware cek user login
│       ├── admin.js              # ✅ RULES 5: Middleware cek admin
│       └── guest.js              # Middleware cek belum login
│
├── nuxt.config.ts
└── package.json

backend-php/
│
├── config/
│   ├── database.php              # Koneksi database
│   ├── auth.php                  # Config session/token
│   └── constant.php              # Konstanta (status, role, dll)
│
├── functions/
│   ├── helper.php                # Format tanggal, rupiah, pagination
│   ├── auth_helper.php           # Validasi token, cek role
│   ├── validation.php            # Validasi input
│   └── tiket.php                 # Generate kode tiket, hitung harga
│
└── public/
    ├── index.php                 # Entry point (optional)
    │
    ├── uploads/
    │   └── pembayaran/           # Foto bukti transfer
    │
    └── api/
        │
        ├── auth/
        │   ├── register.php           # ✅ END USER: Register
        │   ├── login.php              # ✅ END USER: Login (user biasa)
        │   ├── admin-login.php        # ✅ ADMIN: Login (khusus admin)
        │   ├── logout.php             # Logout
        │   └── check.php              # Cek session/token
        │
        ├── jadwal/
        │   ├── search.php             # ✅ END USER: Cari Jadwal Keberangkatan
        │   ├── detail.php             # Detail jadwal
        │   ├── list.php               # ✅ ADMIN: Master Jadwal (list)
        │   ├── create.php             # ✅ ADMIN: Master Jadwal (create)
        │   ├── update.php             # ✅ ADMIN: Master Jadwal (update)
        │   └── delete.php             # ✅ ADMIN: Master Jadwal (delete)
        │
        ├── pesanan/
        │   ├── create.php             # ✅ END USER: Pesan Tiket
        │   ├── history.php            # ✅ END USER: History pesanan
        │   ├── detail.php             # Detail pesanan
        │   ├── list.php               # ✅ ADMIN: Transaksi Pemesanan (list semua)
        │   ├── update-status.php      # ✅ ADMIN: Update status pesanan
        │   └── cancel.php             # Cancel pesanan
        │
        ├── user/
        │   ├── list.php               # ✅ ADMIN: Kelola Data Pengguna (list)
        │   ├── detail.php             # ✅ ADMIN: Kelola Data Pengguna (detail)
        │   ├── update.php             # ✅ ADMIN: Kelola Data Pengguna (update)
        │   ├── delete.php             # ✅ ADMIN: Kelola Data Pengguna (delete)
        │   └── toggle-status.php      # ✅ ADMIN: Aktif/nonaktifkan user
        │
        ├── bus/
        │   ├── list.php               # ✅ ADMIN: Master Bus (list)
        │   ├── create.php             # ✅ ADMIN: Master Bus (create)
        │   ├── update.php             # ✅ ADMIN: Master Bus (update)
        │   └── delete.php             # ✅ ADMIN: Master Bus (delete)
        │
        └── rute/
            ├── list.php               # ✅ ADMIN: Master Rute (list)
            ├── create.php             # ✅ ADMIN: Master Rute (create)
            ├── update.php             # ✅ ADMIN: Master Rute (update)
            └── delete.php             # ✅ ADMIN: Master Rute (delete)

            2. USERS (ADMIN & PELANGGAN)
CREATE TABLE public_transport.users (
    id SERIAL PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL
        CHECK (role IN ('admin', 'pelanggan')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

🚌 3. MASTER BUS KELAS
CREATE TABLE public_transport.bus_kelas (
    id SERIAL PRIMARY KEY,
    nama_kelas VARCHAR(50) NOT NULL,
    harga_tambahan NUMERIC(12,2) NOT NULL DEFAULT 0
);


Contoh data:

INSERT INTO public_transport.bus_kelas (nama_kelas, harga_tambahan) VALUES
('Ekonomi', 0),
('Bisnis', 20000),
('Eksekutif', 50000),
('VIP', 100000);

🚍 4. MASTER BUS
CREATE TABLE public_transport.bus (
    id SERIAL PRIMARY KEY,
    nama_bus VARCHAR(100) NOT NULL,
    nomor_polisi VARCHAR(20) NOT NULL UNIQUE,
    kapasitas INT NOT NULL,
    kelas_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_bus_kelas
        FOREIGN KEY (kelas_id)
        REFERENCES public_transport.bus_kelas(id)
);

🗺️ 5. MASTER RUTE
CREATE TABLE public_transport.rute (
    id SERIAL PRIMARY KEY,
    kota_asal VARCHAR(100) NOT NULL,
    kota_tujuan VARCHAR(100) NOT NULL,
    jarak_km INT NOT NULL,
    harga_dasar NUMERIC(12,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

🕒 6. JADWAL BUS (IMPORT PALING IDEAL)
CREATE TABLE public_transport.jadwal (
    id SERIAL PRIMARY KEY,
    bus_id INT NOT NULL,
    rute_id INT NOT NULL,
    tanggal_berangkat DATE NOT NULL,
    jam_berangkat TIME NOT NULL,
    harga_tiket NUMERIC(12,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_jadwal_bus
        FOREIGN KEY (bus_id)
        REFERENCES public_transport.bus(id),

    CONSTRAINT fk_jadwal_rute
        FOREIGN KEY (rute_id)
        REFERENCES public_transport.rute(id)
);


📌 harga_tiket = harga_dasar + harga_tambahan (dihitung saat input jadwal)

🧾 7. PESANAN (BOOKING)
CREATE TABLE public_transport.pesanan (
    id SERIAL PRIMARY KEY,
    user_id INT NOT NULL,
    jadwal_id INT NOT NULL,
    jumlah_tiket INT NOT NULL,
    total_harga NUMERIC(12,2) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending'
        CHECK (status IN ('pending', 'approved', 'rejected')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_pesanan_user
        FOREIGN KEY (user_id)
        REFERENCES public_transport.users(id),

    CONSTRAINT fk_pesanan_jadwal
        FOREIGN KEY (jadwal_id)
        REFERENCES public_transport.jadwal(id)
);

💰 8. PEMBAYARAN (UPLOAD BUKTI)
CREATE TABLE public_transport.pembayaran (
    id SERIAL PRIMARY KEY,
    pesanan_id INT NOT NULL,
    bukti_pembayaran VARCHAR(255) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'menunggu'
        CHECK (status IN ('menunggu', 'valid', 'tidak_valid')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_pembayaran_pesanan
        FOREIGN KEY (pesanan_id)
        REFERENCES public_transport.pesanan(id)
        ON DELETE CASCADE
);

🎫 9. TIKET (GENERATED SETELAH PEMBAYARAN VALID)
CREATE TABLE public_transport.tiket (
    id SERIAL PRIMARY KEY,
    pesanan_id INT NOT NULL,
    kode_tiket VARCHAR(30) NOT NULL UNIQUE,
    nama_penumpang VARCHAR(100) NOT NULL,
    nomor_kursi VARCHAR(10),
    status VARCHAR(20) NOT NULL DEFAULT 'aktif'
        CHECK (status IN ('aktif', 'digunakan', 'batal')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_tiket_pesanan
        FOREIGN KEY (pesanan_id)
        REFERENCES public_transport.pesanan(id)
        ON DELETE CASCADE
);


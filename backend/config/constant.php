<?php
/**
 * APPLICATION CONSTANTS
 * PT ANGKUTAN ABC
 */

// ==================== USER ROLES ====================
define('ROLE_ADMIN', 'admin');
define('ROLE_PELANGGAN', 'pelanggan');

// ==================== PESANAN STATUS ====================
define('STATUS_PENDING', 'pending');           // Menunggu pembayaran
define('STATUS_PAID', 'paid');                 // Sudah bayar, menunggu verifikasi
define('STATUS_CONFIRMED', 'confirmed');       // Pembayaran dikonfirmasi admin
define('STATUS_CANCELLED', 'cancelled');       // Dibatalkan
define('STATUS_EXPIRED', 'expired');           // Waktu pembayaran habis

// ==================== TIPE BUS ====================
define('BUS_EKONOMI', 'ekonomi');
define('BUS_BISNIS', 'bisnis');
define('BUS_EKSEKUTIF', 'eksekutif');

// ==================== JADWAL STATUS ====================
define('JADWAL_ACTIVE', 'active');
define('JADWAL_INACTIVE', 'inactive');

// ==================== WAKTU EXPIRED PEMBAYARAN ====================
define('PAYMENT_EXPIRY_HOURS', 24);  // 24 jam untuk bayar

// ==================== UPLOAD CONFIG ====================
define('UPLOAD_DIR', __DIR__ . '/../public/uploads/pembayaran/');
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/jpg']);
define('MAX_FILE_SIZE', 2097152); // 2MB dalam bytes

// ==================== PAGINATION ====================
define('ITEMS_PER_PAGE', 10);

// ==================== RESPONSE MESSAGES ====================
define('MSG_SUCCESS', 'Berhasil');
define('MSG_ERROR', 'Terjadi kesalahan');
define('MSG_INVALID_INPUT', 'Data yang dimasukkan tidak valid');
define('MSG_UNAUTHORIZED', 'Anda tidak memiliki akses');
define('MSG_NOT_FOUND', 'Data tidak ditemukan');
define('MSG_ALREADY_EXISTS', 'Data sudah ada');

// ==================== HTTP STATUS CODES ====================
define('HTTP_OK', 200);
define('HTTP_CREATED', 201);
define('HTTP_BAD_REQUEST', 400);
define('HTTP_UNAUTHORIZED', 401);
define('HTTP_FORBIDDEN', 403);
define('HTTP_NOT_FOUND', 404);
define('HTTP_INTERNAL_ERROR', 500);
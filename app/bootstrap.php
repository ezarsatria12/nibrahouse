<?php
// File: app/bootstrap.php
// File ini bertugas untuk memuat semua file inti dan memulai sesi.

// Memulai sesi di titik paling awal.
// Ini memastikan sesi selalu tersedia di semua halaman.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Muat file konfigurasi
require_once __DIR__ . '/config.php';

// 2. Muat file fungsi-fungsi bantuan
require_once __DIR__ . '/functions.php';
<?php
// File: app/auth_check.php
// Skrip ini memulai sesi dan memeriksa apakah user sudah login.

// Mulai sesi jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Periksa apakah 'user_id' ada di dalam sesi.
// Jika tidak ada, artinya user belum login.
if (!isset($_SESSION['user_id'])) {
    // Simpan pesan error untuk ditampilkan di halaman login
    $_SESSION['error_message'] = "Anda harus login terlebih dahulu untuk mengakses halaman ini.";

    // Alihkan (redirect) pengguna ke halaman login
    header('Location: login.php');

    // Hentikan eksekusi skrip selanjutnya
    exit();
}
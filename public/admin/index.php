<?php
// File: public/admin/index.php
// Controller untuk halaman dashboard admin.

// (PENTING: Nantinya di sini akan ada pengecekan sesi login admin)
// session_start();
// if (!isset($_SESSION['user_id'])) {
//     header('Location: login.php');
//     exit();
// }
require_once __DIR__ . '/../../app/auth_check.php';
// Langkah 1: Muat semua file aplikasi inti
require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../app/database.php';

// Langkah 2: Ambil data ringkasan dari database
try {
    // Hitung total produk
    $stmtProducts = $pdo->query("SELECT COUNT(id) as total FROM products");
    $totalProducts = $stmtProducts->fetchColumn();

    // Hitung total artikel
    $stmtBlogs = $pdo->query("SELECT COUNT(id) as total FROM blogs");
    $totalBlogs = $stmtBlogs->fetchColumn();

    // Hitung total komentar (misalnya yang belum disetujui)
    $stmtComments = $pdo->query("SELECT COUNT(id) as total FROM blog_comments WHERE is_approved = 0");
    $totalPendingComments = $stmtComments->fetchColumn();
} catch (PDOException $e) {
    // Jika gagal, gunakan angka 0 agar tidak error
    $totalProducts = 0;
    $totalBlogs = 0;
    $totalPendingComments = 0;
    // die("Error: " . $e->getMessage()); // Aktifkan untuk debugging
}

// Ambil nama admin (untuk saat ini kita gunakan nama statis)
// Nantinya ini akan diambil dari session setelah login
$adminName = 'Ezar Satria'; // $_SESSION['user_full_name'];


// Langkah 3: Siapkan semua variabel yang dibutuhkan oleh template.
$pageTitle = 'Dashboard';
$currentPage = 'dashboard';
$contentView = 'admin/pages/dashboard-content.php';

// Langkah 4: Panggil kerangka utama admin untuk menampilkan halaman.
include __DIR__ . '/../../templates/admin/layouts/admin-layout.php';
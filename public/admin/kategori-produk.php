<?php
// File: public/admin/kategori-produk.php
// Controller untuk halaman manajemen kategori produk.
require_once __DIR__ . '/../../app/auth_check.php';
// (PENTING: Nantinya di sini akan ada pengecekan sesi login)

// Langkah 1: Muat semua file aplikasi inti
require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../app/database.php';

// Langkah 2: Logika Pagination dan Pengambilan Data
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 10; // Jumlah kategori per halaman
$offset = ($page > 1) ? ($page - 1) * $perPage : 0;

try {
    // Hitung total kategori untuk pagination
    $totalCategories = $pdo->query("SELECT COUNT(id) FROM product_categories")->fetchColumn();
    $totalPages = ceil($totalCategories / $perPage);

    // Ambil data kategori untuk halaman saat ini
    $stmt = $pdo->prepare("SELECT * FROM product_categories ORDER BY name ASC LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $categories = $stmt->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    $categories = [];
    $totalPages = 0;
    // die("Error: " . $e->getMessage()); // Aktifkan untuk debugging
}

// Langkah 3: Siapkan semua variabel yang dibutuhkan oleh template.
$pageTitle = 'Manajemen Kategori Produk';
$currentPage = 'product_categories';
$contentView = 'admin/pages/kategori-produk-content.php';

// Langkah 4: Panggil kerangka utama admin untuk menampilkan halaman.
include __DIR__ . '/../../templates/admin/layouts/admin-layout.php';
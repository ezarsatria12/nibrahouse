<?php
// File: public/admin/produk.php
// Controller untuk halaman manajemen produk.

// (PENTING: Nantinya di sini akan ada pengecekan sesi login)
require_once __DIR__ . '/../../app/auth_check.php';
// Langkah 1: Muat semua file aplikasi inti
require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../app/database.php';

// Langkah 2: Logika Pagination dan Pengambilan Data
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 10; // Jumlah produk per halaman
$offset = ($page > 1) ? ($page - 1) * $perPage : 0;

try {
    // Hitung total produk untuk pagination
    $totalProducts = $pdo->query("SELECT COUNT(id) FROM products")->fetchColumn();
    $totalPages = ceil($totalProducts / $perPage);

    // Ambil data produk untuk halaman saat ini, digabungkan dengan nama kategori
    $stmt = $pdo->prepare(
        "SELECT p.*, c.name as category_name 
         FROM products p
         LEFT JOIN product_categories c ON p.category_id = c.id
         ORDER BY p.created_at DESC 
         LIMIT :limit OFFSET :offset"
    );
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    $products = [];
    $totalPages = 0;
    // die("Error: " . $e->getMessage()); // Aktifkan untuk debugging
}


// Langkah 3: Siapkan semua variabel yang dibutuhkan oleh template.
$pageTitle = 'Manajemen Produk';
$currentPage = 'products';
$contentView = 'admin/pages/produk-content.php';

// Langkah 4: Panggil kerangka utama admin untuk menampilkan halaman.
include __DIR__ . '/../../templates/admin/layouts/admin-layout.php';
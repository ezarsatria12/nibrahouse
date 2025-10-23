<?php
// File: public/produk.php
// Controller untuk halaman daftar produk.

// Langkah 1: Muat semua file aplikasi inti
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/database.php';

// Langkah 2: Logika Pagination dan Pengambilan Data
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 8; // Tampilkan 8 produk per halaman
$offset = ($page > 1) ? ($page - 1) * $perPage : 0;

try {
    // Hitung total produk untuk pagination
    $totalProducts = $pdo->query("SELECT COUNT(id) FROM products")->fetchColumn();
    $totalPages = ceil($totalProducts / $perPage);

    // REVISI: Query diganti untuk mengambil gambar utama dari tabel product_images
    $stmt = $pdo->prepare(
        "SELECT p.*, pi.image_path 
         FROM products p
         LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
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
$pageTitle = 'Produk - Koleksi Hijab dan Gamis Terbaru';
$metaDescription = 'Jelajahi semua koleksi hijab, pashmina, bergo, dan gamis terbaru dari yourhijab.';
$metaKeywords = 'koleksi, produk, hijab, gamis, pashmina';
$currentPage = 'produk';
$contentView = 'main/pages/produk-content.php';

// Langkah 4: Panggil kerangka utama untuk menampilkan halaman.
include __DIR__ . '/../templates/main/layouts/main-layout.php';
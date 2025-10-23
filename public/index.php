<?php
// File: public/index.php
// Controller untuk halaman utama (homepage).

// Langkah 1: Muat semua file aplikasi inti
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/database.php';

// Langkah 2: Ambil data dinamis untuk halaman utama
try {
    // Ambil 3 produk terbaru beserta gambar utamanya
    $stmtProducts = $pdo->prepare(
        "SELECT p.*, pi.image_path 
         FROM products p
         LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
         ORDER BY p.created_at DESC 
         LIMIT 3"
    );
    $stmtProducts->execute();
    $newProducts = $stmtProducts->fetchAll(PDO::FETCH_OBJ);

    // Ambil 3 artikel blog terbaru beserta nama penulisnya
    $stmtBlogs = $pdo->prepare(
        "SELECT b.*, u.full_name as author_name
         FROM blogs b
         LEFT JOIN users u ON b.author_id = u.id
         ORDER BY b.published_at DESC
         LIMIT 3"
    );
    $stmtBlogs->execute();
    $latestBlogs = $stmtBlogs->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    $newProducts = [];
    $latestBlogs = [];
    // die("Error: " . $e->getMessage()); // Aktifkan untuk debugging
}

// Langkah 3: Siapkan semua variabel yang dibutuhkan oleh template.
$pageTitle = 'yourhijab - Gaya Hijab Casual dan Modern';
$metaDescription = 'Temukan koleksi hijab dan gamis dengan desain modern dan bahan premium yang nyaman untuk segala aktivitasmu.';
$metaKeywords = 'hijab, gamis, fashion muslim, pashmina, bergo';
$currentPage = 'home';
$contentView = 'main/pages/home-content.php';

// Langkah 4: Panggil kerangka utama untuk menampilkan halaman.
include __DIR__ . '/../templates/main/layouts/main-layout.php';
<?php
// File: public/detail-produk.php
// Controller untuk halaman detail produk tunggal.

// Langkah 1: Muat semua file aplikasi inti
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/database.php';

// Langkah 2: Ambil data berdasarkan slug dari URL
$slug = $_GET['slug'] ?? null;

if (!$slug) {
    // Jika tidak ada slug, alihkan ke halaman produk utama
    header("Location: produk.php");
    exit();
}

try {
    // Ambil data produk utama
    $stmt = $pdo->prepare("SELECT * FROM products WHERE slug = ?");
    $stmt->execute([$slug]);
    $product = $stmt->fetch(PDO::FETCH_OBJ);

    // Jika produk tidak ditemukan, tampilkan pesan error
    if (!$product) {
        // Di aplikasi nyata, ini bisa diarahkan ke halaman 404
        exit('Produk tidak ditemukan!');
    }

    // Ambil semua gambar terkait dengan produk ini
    $stmtImages = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC");
    $stmtImages->execute([$product->id]);
    $productImages = $stmtImages->fetchAll(PDO::FETCH_OBJ);

    // Ambil semua spesifikasi terkait
    $stmtSpecs = $pdo->prepare("SELECT * FROM product_specs WHERE product_id = ?");
    $stmtSpecs->execute([$product->id]);
    $productSpecs = $stmtSpecs->fetchAll(PDO::FETCH_OBJ);

    // Ambil semua link marketplace terkait
    $stmtLinks = $pdo->prepare("SELECT * FROM product_links WHERE product_id = ?");
    $stmtLinks->execute([$product->id]);
    $productLinks = $stmtLinks->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    die("Error mengambil data produk: " . $e->getMessage());
}

// Langkah 3: Siapkan variabel untuk template
$pageTitle = htmlspecialchars($product->name) . ' - yourhijab';
$metaDescription = htmlspecialchars(limit_text($product->description, 20)); // Ambil 20 kata pertama untuk meta
$metaKeywords = 'detail produk, ' . htmlspecialchars($product->name);
$currentPage = 'produk'; // Agar menu produk tetap aktif
$contentView = 'main/pages/detail-produk-content.php';

// Langkah 4: Panggil kerangka utama
include __DIR__ . '/../templates/main/layouts/main-layout.php';
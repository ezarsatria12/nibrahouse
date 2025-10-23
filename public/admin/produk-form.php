<?php
// File: public/admin/produk-form.php
// Controller untuk menampilkan form tambah/edit produk.
require_once __DIR__ . '/../../app/auth_check.php';
// (Nantinya di sini akan ada pengecekan sesi login admin)

require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../app/database.php';

$mode = 'add';
$product = null;
$productImages = [];
$productSpecs = [];

$productId = $_GET['id'] ?? null;

if ($productId) {
    $mode = 'edit';
    try {
        // Ambil data produk utama
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_OBJ);

        if (!$product) {
            // Jika produk tidak ditemukan, bisa redirect atau tampilkan error
            $_SESSION['error_message'] = "Produk tidak ditemukan!";
            header('Location: produk.php');
            exit();
        }

        // Ambil data gambar terkait
        $stmtImages = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ?");
        $stmtImages->execute([$productId]);
        $productImages = $stmtImages->fetchAll(PDO::FETCH_OBJ);

        // Ambil data spesifikasi terkait
        $stmtSpecs = $pdo->prepare("SELECT * FROM product_specs WHERE product_id = ?");
        $stmtSpecs->execute([$productId]);
        $productSpecs = $stmtSpecs->fetchAll(PDO::FETCH_OBJ);
    } catch (PDOException $e) {
        die("Error mengambil data produk: " . $e->getMessage());
    }
}

// Ambil daftar kategori produk untuk dropdown
try {
    $stmtCategories = $pdo->query("SELECT id, name FROM product_categories ORDER BY name ASC");
    $categories = $stmtCategories->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    $categories = [];
}

$pageTitle = ($mode === 'edit') ? 'Edit Produk' : 'Tambah Produk Baru';
$currentPage = 'products';
$contentView = 'admin/pages/form/produk-form-content.php';

include __DIR__ . '/../../templates/admin/layouts/admin-layout.php';
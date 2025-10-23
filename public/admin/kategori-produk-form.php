<?php
// File: public/admin/kategori-produk-form.php
// Controller untuk menampilkan form tambah/edit kategori produk.
require_once __DIR__ . '/../../app/auth_check.php';
session_start();
// (PENTING: Nantinya di sini akan ada pengecekan sesi login)

// Langkah 1: Muat semua file aplikasi inti
require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../app/database.php';

// Langkah 2: Tentukan mode (Tambah atau Edit) dan siapkan data
$mode = 'add';
$category = null;

$categoryId = $_GET['id'] ?? null;

if ($categoryId) {
    $mode = 'edit';
    try {
        $stmt = $pdo->prepare("SELECT * FROM product_categories WHERE id = ?");
        $stmt->execute([$categoryId]);
        $category = $stmt->fetch(PDO::FETCH_OBJ);

        if (!$category) {
            $_SESSION['error_message'] = "Kategori tidak ditemukan!";
            header('Location: kategori-produk.php');
            exit();
        }
    } catch (PDOException $e) {
        die("Error mengambil data kategori: " . $e->getMessage());
    }
}

// Langkah 3: Siapkan variabel untuk template
$pageTitle = ($mode === 'edit') ? 'Edit Kategori Produk' : 'Tambah Kategori Baru';
$currentPage = 'product_categories';
$contentView = 'admin/pages/form/kategori-produk-form-content.php';

// Langkah 4: Panggil kerangka utama admin
include __DIR__ . '/../../templates/admin/layouts/admin-layout.php';
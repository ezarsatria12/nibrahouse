<?php
// File: public/admin/kategori-produk-action.php
// Bertugas memproses data dari form kategori produk (INSERT atau UPDATE)
require_once __DIR__ . '/../../app/auth_check.php';
session_start();
// (Pengecekan login admin)

require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../app/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Jika bukan metode POST, tendang keluar
    header('Location: kategori-produk.php');
    exit();
}

// Ambil data dari form
$mode = $_POST['mode'];
$categoryId = $_POST['category_id'] ?? null;
$name = trim($_POST['name']);
$slug = create_slug($name); // Menggunakan fungsi dari functions.php

// (Tambahkan validasi data di sini jika perlu)

try {
    if ($mode === 'add') {
        // --- LOGIKA TAMBAH KATEGORI ---
        $stmt = $pdo->prepare("INSERT INTO product_categories (name, slug) VALUES (?, ?)");
        $stmt->execute([$name, $slug]);
    } elseif ($mode === 'edit' && $categoryId) {
        // --- LOGIKA EDIT KATEGORI ---
        $stmt = $pdo->prepare("UPDATE product_categories SET name = ?, slug = ? WHERE id = ?");
        $stmt->execute([$name, $slug, $categoryId]);
    }

    $_SESSION['success_message'] = "Data kategori berhasil disimpan!";
} catch (PDOException $e) {
    // Tangani error jika slug sudah ada (UNIQUE constraint)
    if ($e->errorInfo[1] == 1062) {
        $_SESSION['error_message'] = "Gagal menyimpan: Nama kategori atau slug sudah ada.";
    } else {
        $_SESSION['error_message'] = "Gagal menyimpan data kategori: " . $e->getMessage();
    }
}

// Arahkan kembali ke halaman daftar kategori
header('Location: kategori-produk.php');
exit();
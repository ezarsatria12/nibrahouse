<?php
// File: public/admin/kategori-blog-action.php
// Bertugas memproses data dari form kategori blog (INSERT atau UPDATE)
require_once __DIR__ . '/../../app/auth_check.php';
session_start();
// (Pengecekan login admin)

require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../app/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: kategori-blog.php');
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
        $stmt = $pdo->prepare("INSERT INTO blog_categories (name, slug) VALUES (?, ?)");
        $stmt->execute([$name, $slug]);
    } elseif ($mode === 'edit' && $categoryId) {
        $stmt = $pdo->prepare("UPDATE blog_categories SET name = ?, slug = ? WHERE id = ?");
        $stmt->execute([$name, $slug, $categoryId]);
    }

    $_SESSION['success_message'] = "Data kategori blog berhasil disimpan!";
} catch (PDOException $e) {
    if ($e->errorInfo[1] == 1062) {
        $_SESSION['error_message'] = "Gagal menyimpan: Nama kategori atau slug sudah ada.";
    } else {
        $_SESSION['error_message'] = "Gagal menyimpan data kategori: " . $e->getMessage();
    }
}

header('Location: kategori-blog.php');
exit();
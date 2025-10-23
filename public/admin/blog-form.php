<?php
// File: public/admin/blog-form.php
// Controller untuk menampilkan form tambah/edit artikel blog.
require_once __DIR__ . '/../../app/auth_check.php';
session_start();
// (Pengecekan login admin)

require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../app/database.php';

$mode = 'add';
$blog = null;
$blogId = $_GET['id'] ?? null;

if ($blogId) {
    $mode = 'edit';
    try {
        $stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
        $stmt->execute([$blogId]);
        $blog = $stmt->fetch(PDO::FETCH_OBJ);

        if (!$blog) {
            $_SESSION['error_message'] = "Artikel tidak ditemukan!";
            header('Location: blog.php');
            exit();
        }
    } catch (PDOException $e) {
        die("Error mengambil data artikel: " . $e->getMessage());
    }
}

// Ambil daftar kategori blog untuk dropdown
try {
    $stmtCategories = $pdo->query("SELECT id, name FROM blog_categories ORDER BY name ASC");
    $categories = $stmtCategories->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    $categories = [];
}

$pageTitle = ($mode === 'edit') ? 'Edit Artikel Blog' : 'Tulis Artikel Baru';
$currentPage = 'blogs';
$contentView = 'admin/pages/form/blog-form-content.php';

include __DIR__ . '/../../templates/admin/layouts/admin-layout.php';
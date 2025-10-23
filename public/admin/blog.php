<?php
// File: public/admin/blog.php
// Controller untuk halaman manajemen artikel blog.
require_once __DIR__ . '/../../app/auth_check.php';
// (PENTING: Nantinya di sini akan ada pengecekan sesi login)

// Langkah 1: Muat semua file aplikasi inti
require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../app/database.php';

// Langkah 2: Logika Pagination dan Pengambilan Data
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 10;
$offset = ($page > 1) ? ($page - 1) * $perPage : 0;

try {
    $totalBlogs = $pdo->query("SELECT COUNT(id) FROM blogs")->fetchColumn();
    $totalPages = ceil($totalBlogs / $perPage);

    // Ambil data artikel, gabungkan dengan nama kategori dan author
    $stmt = $pdo->prepare(
        "SELECT b.*, bc.name as category_name, u.full_name as author_name
         FROM blogs b
         LEFT JOIN blog_categories bc ON b.category_id = bc.id
         LEFT JOIN users u ON b.author_id = u.id
         ORDER BY b.published_at DESC 
         LIMIT :limit OFFSET :offset"
    );
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $blogs = $stmt->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    $blogs = [];
    $totalPages = 0;
}

// Langkah 3: Siapkan variabel untuk template.
$pageTitle = 'Manajemen Blog';
$currentPage = 'blogs';
$contentView = 'admin/pages/blog-content.php';

// Langkah 4: Panggil kerangka utama admin
include __DIR__ . '/../../templates/admin/layouts/admin-layout.php';
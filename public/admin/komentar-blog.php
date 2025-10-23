<?php
// File: public/admin/komentar-blog.php
// Controller untuk halaman manajemen komentar blog.

require_once __DIR__ . '/../../app/auth_check.php';
require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../app/database.php';

// Logika Pagination dan Pengambilan Data
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 15; // Jumlah komentar per halaman
$offset = ($page > 1) ? ($page - 1) * $perPage : 0;

try {
    // Hitung total komentar untuk pagination
    $totalComments = $pdo->query("SELECT COUNT(id) FROM blog_comments")->fetchColumn();
    $totalPages = ceil($totalComments / $perPage);

    // Ambil data komentar, gabungkan dengan judul artikel
    $stmt = $pdo->prepare(
        "SELECT bc.*, b.title as blog_title 
         FROM blog_comments bc
         LEFT JOIN blogs b ON bc.blog_id = b.id
         ORDER BY bc.created_at DESC 
         LIMIT :limit OFFSET :offset"
    );
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $comments = $stmt->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    $comments = [];
    $totalPages = 0;
}

// Siapkan variabel untuk template
$pageTitle = 'Manajemen Komentar Blog';
$currentPage = 'blog_comments';
$contentView = 'admin/pages/komentar-blog-content.php';

// Panggil kerangka utama admin
include __DIR__ . '/../../templates/admin/layouts/admin-layout.php';